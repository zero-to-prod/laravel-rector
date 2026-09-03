<?php

declare(strict_types=1);

namespace ZeroToProd\LaravelRector\Rector;

use PhpParser\Node;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\ClassLike;
use PhpParser\Node\Stmt\Namespace_;
use PHPStan\Reflection\AttributeReflection;
use PHPStan\Reflection\ReflectionProvider;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Exception\Configuration\InvalidConfigurationException;
use Rector\Exception\ShouldNotHappenException;
use Rector\PhpParser\Node\FileNode;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\Contract\DocumentedRuleInterface;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;
use ZeroToProd\LaravelRector\Concerns\LeavesTodo;
use ZeroToProd\LaravelRector\Concerns\MatchesNames;
use ZeroToProd\LaravelRector\Concerns\NamesClasses;

/**
 * Some kinds of class are defined by being flat. An effect that performs exactly one side
 * effect stops being atomic the moment it calls another effect; an action that orchestrates
 * effects stops being the single place branching lives the moment it calls another action.
 * Both read as a convenience at the moment they are written, both type-check, and neither is
 * caught by anything but review.
 *
 * Which kinds those are is yours to name, with `attributes`: a list of the attributes that
 * mark a class as one of them. A class carrying a configured attribute must not name another
 * class carrying that same attribute. The check is pairwise and per attribute, never across
 * two of them, so an `#[Action]` naming an `#[Effect]` is the direction the layering is for
 * and is left alone. A configuration naming no attribute is refused as it is read.
 *
 * Membership is the attribute, not the namespace, which is the whole reason this rule exists
 * rather than a direction on `ForbidNamespaceDependencyRector`: an effect, the effects it may
 * not name and the `#[Effect]` attribute marking all of them are filed under one namespace,
 * so forbidding that namespace itself would forbid every effect from naming the attribute
 * that makes it one. Here the attribute class is simply never a match — what marks a class
 * `#[Effect]` is not itself marked `#[Effect]`.
 *
 * What a class declares is read from the declaration, so an attribute it inherits from a
 * parent does not make it one of the kind. The declaration a statement is written in is the
 * one it is read against, and a statement written before any of them — an import — is read
 * against the first declaration the file carries one on. What a named class declares is read by reflection,
 * so a class the analysis cannot resolve — unautoloadable, or not there at all — carries
 * nothing and is left alone. Only a file whose class carries a configured attribute is
 * reflected against at all.
 *
 * A statement names a class however PHP lets it: an import, a parent, an interface, an
 * attribute, a type, a `new`, a static call. The name is read as resolved, so the short name
 * an import brought in and the fully qualified one are the same class. A class naming itself
 * — `self`, `static`, or its own name written out — names nothing new.
 *
 * There is nothing to rewrite a forbidden dependency to — the fix is to hoist the call into
 * the layer that orchestrates, which is a decision — so every statement naming one is
 * reported as an error naming both classes, the attribute they share and the line. Configured
 * with `leave_todo`, the rule leaves that sentence as a comment where it found it instead.
 */
final class ForbidAttributedClassDependencyRector extends AbstractRector implements ConfigurableRectorInterface, DocumentedRuleInterface
{
    use LeavesTodo {
        configure as private configureLeavesTodo;
    }
    use MatchesNames;
    use NamesClasses;

    public const string ATTRIBUTES = 'attributes';

    /** @var list<string> The attributes a class is held flat by, as they were configured */
    private array $attributes = [];

    /** @var array<string, list<string>> What a named class carries, read once per class */
    private array $carries = [];

    /** The file the state below was read from, so a new one starts over */
    private string $filePath = '';

    /** The class the current file declares, and the configured attributes it declares itself */
    private string $source = '';

    /** @var list<string> */
    private array $carried = [];

    public function __construct(private readonly ReflectionProvider $reflectionProvider) {}

    /** @param  mixed[]  $configuration */
    public function configure(array $configuration): void
    {
        $this->configureLeavesTodo($configuration);

        $attributes = $configuration[self::ATTRIBUTES] ?? [];

        if (! is_array($attributes)) {
            throw new InvalidConfigurationException(sprintf('The "%s" configuration must be an array.', self::ATTRIBUTES));
        }

        $this->attributes = array_values(array_filter($attributes, is_string(...)));

        if ($this->attributes === []) {
            throw new InvalidConfigurationException(sprintf(
                'The "%s" configuration must name at least one attribute a class is held flat by.',
                self::ATTRIBUTES,
            ));
        }
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Classes carrying a configured attribute must not name another class carrying it', [
            new ConfiguredCodeSample(
                <<<'CODE_SAMPLE'
                    namespace App\Domain\Effect;

                    #[Effect]
                    final readonly class ChargeCard
                    {
                        public function __invoke(Order $Order): void
                        {
                            new SendReceipt()($Order);
                        }
                    }
                    CODE_SAMPLE,
                <<<'CODE_SAMPLE'
                    namespace App\Domain\Effect;

                    #[Effect]
                    final readonly class ChargeCard
                    {
                        public function __invoke(Order $Order): void
                        {
                        }
                    }
                    CODE_SAMPLE,
                [
                    self::ATTRIBUTES => ['App\Domain\Effect\Effect', 'App\Domain\Action\Action'],
                ],
            ),
        ]);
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
            [$this->source, $this->carried] = $this->declaration($this->file->getNewStmts());
        }

        if ($node instanceof ClassLike) {
            $this->source = (string) $this->getName($node);
            $this->carried = $this->declared($node);
        }

        foreach ($this->carried as $attribute) {
            $class = $this->namedClass($node, fn (string $class): bool => ! $this->itself($class) && $this->carries($class, $attribute));

            if ($class === null) {
                continue;
            }

            $violation = sprintf('%s must not name %s: both carry %s', $this->source, $class, $attribute);

            if (! $this->leavesTodo()) {
                throw new ShouldNotHappenException(sprintf('%s. See %s:%d', $violation, $this->filePath, $node->getStartLine()));
            }

            return $this->annotate($node, $violation);
        }

        return null;
    }

    /**
     * The class the file declares and the configured attributes it declares itself, which is
     * the first such class the file holds. Reading it from the file up front is what lets an
     * import — written before any declaration — be read against the class it was written for;
     * a declaration reached later replaces it with its own.
     *
     * @param  Stmt[]  $stmts
     * @return array{string, list<string>}
     */
    private function declaration(array $stmts): array
    {
        foreach ($stmts as $Stmt) {
            if ($Stmt instanceof FileNode || $Stmt instanceof Namespace_) {
                $declaration = $this->declaration($Stmt->stmts);

                if ($declaration[1] !== []) {
                    return $declaration;
                }

                continue;
            }

            if ($Stmt instanceof ClassLike && ($carried = $this->declared($Stmt)) !== []) {
                return [(string) $this->getName($Stmt), $carried];
            }
        }

        return ['', []];
    }

    /**
     * The configured attributes the declaration itself carries, which is what a parent
     * carrying one does not give it.
     *
     * @return list<string>
     */
    private function declared(ClassLike $ClassLike): array
    {
        $names = [];

        foreach ($ClassLike->attrGroups as $AttributeGroup) {
            foreach ($AttributeGroup->attrs as $Attribute) {
                $names[] = $this->normalize((string) $this->getName($Attribute->name));
            }
        }

        return array_values(array_filter(
            $this->attributes,
            fn (string $attribute): bool => in_array($this->normalize($attribute), $names, true),
        ));
    }

    /** Whether the name is the declaring class itself, which names nothing new. */
    private function itself(string $class): bool
    {
        $name = $this->normalize($class);

        return in_array($name, ['self', 'static', 'parent'], true) || $name === $this->normalize($this->source);
    }

    /** Whether the named class declares the attribute, as reflection finds it. */
    private function carries(string $class, string $attribute): bool
    {
        return in_array($this->normalize($attribute), $this->carriedBy($class), true);
    }

    /**
     * The attributes the named class declares, read once and kept. A class the analysis
     * cannot resolve carries nothing rather than raising.
     *
     * @return list<string>
     */
    private function carriedBy(string $class): array
    {
        $name = $this->normalize($class);

        if (! isset($this->carries[$name])) {
            $this->carries[$name] = $this->reflectionProvider->hasClass($class)
                ? array_map(
                    fn (AttributeReflection $AttributeReflection): string => $this->normalize($AttributeReflection->getName()),
                    $this->reflectionProvider->getClass($class)->getAttributes(),
                )
                : [];
        }

        return $this->carries[$name];
    }
}
