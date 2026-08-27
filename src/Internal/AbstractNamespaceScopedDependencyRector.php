<?php

declare(strict_types=1);

namespace ZeroToProd\LaravelRector\Internal;

use PhpParser\Node;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\ClassLike;
use PhpParser\Node\Stmt\Namespace_;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Exception\Configuration\InvalidConfigurationException;
use Rector\Exception\ShouldNotHappenException;
use Rector\Rector\AbstractRector;
use ZeroToProd\LaravelRector\Concerns\LeavesTodo;
use ZeroToProd\LaravelRector\Concerns\MatchesNames;

/**
 * The shape behind every "a namespace must not reach for a forbidden target" rule: a source
 * namespace, matched by a pattern, forbidden from naming a target another pattern describes.
 * What differs from one such rule to the next is only what a target pattern is compared
 * against — a used class's namespace, its full name, whatever granularity the rule wants — so
 * that comparison, `isForbidden()`, is the one thing left for a rule extending this class to
 * supply. Everything else — reading the configuration, tracking which namespace a statement
 * is currently inside, walking a statement for the names it resolves, deciding whether to
 * throw or to leave a comment — is the same regardless of that granularity, and is written
 * once here.
 *
 * @internal
 */
abstract class AbstractNamespaceScopedDependencyRector extends AbstractRector implements ConfigurableRectorInterface
{
    use LeavesTodo {
        configure as private configureLeavesTodo;
    }
    use MatchesNames;

    public const string DEPENDENCIES = 'dependencies';

    public const string EXCEPT = 'except';

    /** @var array<string, list<string>> Forbidden target patterns, keyed by the source namespace pattern forbidden them */
    private array $dependencies = [];

    /** @var list<string> Classes no direction applies to */
    private array $except = [];

    /** The file the state below was read from, so a new one starts over */
    private string $filePath = '';

    /** The namespace the current file declares */
    protected string $namespace = '';

    /** @var list<string> The target patterns the current file's namespace is forbidden */
    protected array $forbidden = [];

    /** Whether the current file declares a class every direction excepts */
    private bool $exempt = false;

    /** @param  mixed[]  $configuration */
    public function configure(array $configuration): void
    {
        $this->configureLeavesTodo($configuration);

        $dependencies = $configuration[self::DEPENDENCIES] ?? [];
        $except = $configuration[self::EXCEPT] ?? [];

        if (! is_array($dependencies)) {
            throw new InvalidConfigurationException(sprintf('The "%s" configuration must be an array.', self::DEPENDENCIES));
        }

        foreach ($dependencies as $namespace => $forbidden) {
            if (! is_string($namespace) || ! is_array($forbidden)) {
                throw new InvalidConfigurationException(sprintf(
                    'The "%s" configuration must be a list of namespaces, keyed by the namespace forbidden them.',
                    self::DEPENDENCIES,
                ));
            }

            $this->dependencies[$this->normalize($namespace)] = $this->normalized($forbidden);
        }

        $this->except = $this->normalized(is_array($except) ? $except : []);
    }

    /** @return array<class-string<Node>> */
    public function getNodeTypes(): array
    {
        // Every statement, so the violation is reported against the one the name is written on
        return [Stmt::class];
    }

    /**
     * @param  Stmt  $node
     *
     * @throws ShouldNotHappenException
     */
    public function refactor(Node $node): ?Node
    {
        if ($this->filePath !== $this->file->getFilePath()) {
            $this->filePath = $this->file->getFilePath();
            $this->namespace = '';
            $this->forbidden = [];
            $this->exempt = false;
        }

        if ($node instanceof Namespace_) {
            $this->namespace = $node->name instanceof Name ? $node->name->toString() : '';
            $this->forbidden = $this->forbiddenFor($this->namespace);
            $this->exempt = $this->declaresExceptedClass($node);

            return null;
        }

        if ($this->forbidden === [] || $this->exempt) {
            return null;
        }

        $class = $this->forbiddenClass($node);

        if ($class === null) {
            return null;
        }

        $violation = sprintf('%s must not name %s', $this->namespace, $class);

        if (! $this->leavesTodo()) {
            throw new ShouldNotHappenException(sprintf('%s. See %s:%d', $violation, $this->filePath, $node->getStartLine()));
        }

        return $this->annotate($node, $violation);
    }

    /**
     * The target patterns the given namespace is forbidden, gathered from every direction
     * naming it.
     *
     * @return list<string>
     */
    private function forbiddenFor(string $namespace): array
    {
        $forbidden = [];

        foreach ($this->dependencies as $source => $targets) {
            if ($this->matches($this->normalize($namespace), $source)) {
                $forbidden = [...$forbidden, ...$targets];
            }
        }

        return $forbidden;
    }

    /** Whether the file declares a class every direction excepts, which is what a registry is. */
    private function declaresExceptedClass(Namespace_ $Namespace): bool
    {
        foreach ($Namespace->stmts as $Stmt) {
            if ($Stmt instanceof ClassLike && $Stmt->name instanceof Identifier && $this->excepted($this->namespace.'\\'.$Stmt->name->toString())) {
                return true;
            }
        }

        return false;
    }

    /** Whether every direction excepts the given class. */
    private function excepted(string $class): bool
    {
        return array_any($this->except, fn (string $pattern): bool => $this->matches($this->normalize($class), $pattern));
    }

    /**
     * The forbidden class the node names, as the file resolves it, looking past the statements
     * nested in it: those arrive as statements of their own.
     */
    private function forbiddenClass(Node $Node): ?string
    {
        foreach ($Node->getSubNodeNames() as $subNodeName) {
            /** @var mixed $subNode */
            $subNode = $Node->{$subNodeName};

            /** @var mixed $child */
            foreach (is_array($subNode) ? $subNode : [$subNode] as $child) {
                if (! $child instanceof Node || $child instanceof Stmt) {
                    continue;
                }

                if ($child instanceof Name) {
                    $class = (string) $this->getName($child);

                    if ($this->isForbidden($class)) {
                        return $class;
                    }

                    continue;
                }

                $found = $this->forbiddenClass($child);

                if ($found !== null) {
                    return $found;
                }
            }
        }

        return null;
    }

    /**
     * Whether the class is one the current namespace must not name — the one granularity a
     * concrete rule decides, by what it compares a forbidden pattern against.
     */
    abstract protected function isForbidden(string $class): bool;

    /**
     * @param  mixed[]  $names
     * @return list<string>
     */
    private function normalized(array $names): array
    {
        return array_values(array_map($this->normalize(...), array_filter($names, is_string(...))));
    }
}
