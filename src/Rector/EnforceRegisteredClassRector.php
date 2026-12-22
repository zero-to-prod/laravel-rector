<?php

declare(strict_types=1);

namespace ZeroToProd\LaravelRector\Rector;

use BackedEnum;
use PhpParser\Node;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassLike;
use PhpParser\Node\Stmt\Enum_;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Exception\Configuration\InvalidConfigurationException;
use Rector\Exception\ShouldNotHappenException;
use Rector\Rector\AbstractRector;
use ReflectionClass;
use Symplify\RuleDocGenerator\Contract\DocumentedRuleInterface;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;
use ZeroToProd\LaravelRector\Concerns\LeavesTodo;
use ZeroToProd\LaravelRector\Concerns\MatchesNames;

/**
 * A registry is a promise that everything of a kind is named in one place: the plugins the
 * application installs, the handlers a dispatcher reaches, the indexes a page reads. What
 * breaks the promise is never the registry — it is the class written to be registered and
 * left out, which compiles, tests green from its own test, and is simply never reached.
 *
 * Which kinds those are is yours to name, with `registries`: the class registration is
 * declared on, and what it registers — a contract the class declares with `implements`, a
 * `namespace` it is filed under, a `suffix` it is named with. A class is held to being
 * registered when every criterion given holds for it, so one criterion is a wide net and
 * three is a narrow one, and an entry giving none is refused as the configuration is read.
 *
 * A namespace is written plainly to mean itself, or with a trailing `\*` to mean everything
 * below it. Names are compared as PHP compares them, without regard to case or a leading
 * slash. What a class declares is read from the declaration, so a contract it reaches through
 * a parent is seen only where the parent itself is what `implements` names.
 *
 * The registry is read by reflection, which is what lets one file answer for another: its
 * enum cases, its constants and its default property values are gathered, arrays among them
 * flattened, and every string found is a registration. So a registry declares what it holds
 * however it likes — a backed enum of class strings, a `const` array, the property a server
 * lists its tools on — and a class named anywhere among them is registered.
 *
 * There is nothing to rewrite an unregistered class to, since where it belongs on the
 * registry is the registry's business, so every one is reported as an error naming the class,
 * the registry and the line. Configured with `leave_todo`, the rule leaves that sentence as a
 * comment on the class instead.
 */
final class EnforceRegisteredClassRector extends AbstractRector implements ConfigurableRectorInterface, DocumentedRuleInterface
{
    use LeavesTodo {
        configure as private configureLeavesTodo;
    }
    use MatchesNames;

    public const string REGISTRIES = 'registries';

    public const string REGISTRY = 'registry';

    public const string IMPLEMENTS = 'implements';

    public const string NAMESPACE = 'namespace';

    public const string SUFFIX = 'suffix';

    /** @var list<array{registry: class-string, implements: ?string, namespace: ?string, suffix: ?string}> */
    private array $registries = [];

    /** @var array<class-string, list<string>> What a registry names, read once per registry */
    private array $registered = [];

    /** @param  mixed[]  $configuration */
    public function configure(array $configuration): void
    {
        $this->configureLeavesTodo($configuration);

        $registries = $configuration[self::REGISTRIES] ?? [];

        if (! is_array($registries)) {
            throw new InvalidConfigurationException(sprintf('The "%s" configuration must be an array.', self::REGISTRIES));
        }

        foreach ($registries as $registry) {
            $this->registries[] = $this->entry(is_array($registry) ? $registry : []);
        }
    }

    /**
     * One configured registry, as the rule reads it.
     *
     * @param  mixed[]  $registry
     * @return array{registry: class-string, implements: ?string, namespace: ?string, suffix: ?string}
     */
    private function entry(array $registry): array
    {
        $name = $registry[self::REGISTRY] ?? null;

        if (! is_string($name) || ! class_exists($name)) {
            throw new InvalidConfigurationException(sprintf(
                'Every "%s" entry must name the class registration is declared on, with "%s".',
                self::REGISTRIES,
                self::REGISTRY,
            ));
        }

        $criteria = array_map(
            static fn (string $key): ?string => is_string($registry[$key] ?? null) ? $registry[$key] : null,
            [self::IMPLEMENTS => self::IMPLEMENTS, self::NAMESPACE => self::NAMESPACE, self::SUFFIX => self::SUFFIX],
        );

        if ($criteria === [self::IMPLEMENTS => null, self::NAMESPACE => null, self::SUFFIX => null]) {
            throw new InvalidConfigurationException(sprintf(
                'The "%s" entry for %s must name what it registers, with "%s", "%s" or "%s".',
                self::REGISTRIES,
                $name,
                self::IMPLEMENTS,
                self::NAMESPACE,
                self::SUFFIX,
            ));
        }

        return [
            self::REGISTRY => $name,
            self::IMPLEMENTS => $this->normalized($criteria[self::IMPLEMENTS]),
            self::NAMESPACE => $this->normalized($criteria[self::NAMESPACE]),
            self::SUFFIX => $this->normalized($criteria[self::SUFFIX]),
        ];
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Classes of a registered kind must be named by their registry', [
            new ConfiguredCodeSample(
                <<<'CODE_SAMPLE'
                    enum PluginIndex: string
                    {
                        case adminLink = AdminLinkPlugin::class;
                    }

                    final readonly class SitemapPlugin implements DescribesPlugin
                    {
                    }
                    CODE_SAMPLE,
                <<<'CODE_SAMPLE'
                    enum PluginIndex: string
                    {
                        case adminLink = AdminLinkPlugin::class;
                        case sitemap = SitemapPlugin::class;
                    }

                    final readonly class SitemapPlugin implements DescribesPlugin
                    {
                    }
                    CODE_SAMPLE,
                [
                    self::REGISTRIES => [
                        [
                            self::REGISTRY => 'App\Plugins\PluginIndex',
                            self::IMPLEMENTS => 'App\Plugins\DescribesPlugin',
                            self::NAMESPACE => 'App\Plugins\*',
                        ],
                    ],
                ],
            ),
        ]);
    }

    /** @return array<class-string<Node>> */
    public function getNodeTypes(): array
    {
        return [ClassLike::class];
    }

    /**
     * @param  ClassLike  $node
     *
     * @throws ShouldNotHappenException
     */
    public function refactor(Node $node): ?Node
    {
        $class = (string) $this->getName($node);

        foreach ($this->registries as $registry) {
            if (! $this->holds($class, $node, $registry) || $this->isRegistered($class, $registry[self::REGISTRY])) {
                continue;
            }

            $violation = sprintf('%s is not registered on %s', $class, $registry[self::REGISTRY]);

            if (! $this->leavesTodo()) {
                throw new ShouldNotHappenException(sprintf('%s. See %s:%d', $violation, $this->getFile()->getFilePath(), $node->getStartLine()));
            }

            return $this->annotate($node, $violation);
        }

        return null;
    }

    /**
     * Whether every criterion the entry gives holds for the class.
     *
     * @param  array{registry: class-string, implements: ?string, namespace: ?string, suffix: ?string}  $registry
     */
    private function holds(string $class, ClassLike $ClassLike, array $registry): bool
    {
        $class = $this->normalize($class);

        return ($registry[self::IMPLEMENTS] === null || in_array($registry[self::IMPLEMENTS], $this->contracts($ClassLike), true))
            && ($registry[self::NAMESPACE] === null || $this->matches($this->namespaceOf($class), $registry[self::NAMESPACE]))
            && ($registry[self::SUFFIX] === null || str_ends_with($class, $registry[self::SUFFIX]));
    }

    /**
     * The contracts the declaration itself names: what a class extends and implements, and
     * what an enum implements.
     *
     * @return list<string>
     */
    private function contracts(ClassLike $ClassLike): array
    {
        $names = [];

        if ($ClassLike instanceof Class_ && $ClassLike->extends instanceof Name) {
            $names[] = $ClassLike->extends;
        }

        if ($ClassLike instanceof Class_ || $ClassLike instanceof Enum_) {
            $names = [...$names, ...$ClassLike->implements];
        }

        return array_values(array_map(fn (Name $Name): string => $this->normalize((string) $this->getName($Name)), $names));
    }

    /**
     * Whether the registry names the class anywhere among what it declares.
     *
     * @param  class-string  $registry
     */
    private function isRegistered(string $class, string $registry): bool
    {
        return in_array($this->normalize($class), $this->registeredIn($registry), true);
    }

    /**
     * Every string the registry declares: its cases, its constants and its property defaults,
     * arrays among them flattened, read once and kept.
     *
     * @param  class-string  $registry
     * @return list<string>
     */
    private function registeredIn(string $registry): array
    {
        if (! isset($this->registered[$registry])) {
            $ReflectionClass = new ReflectionClass($registry);

            $this->registered[$registry] = $this->strings([
                ...array_values($ReflectionClass->getConstants()),
                ...array_values($ReflectionClass->getDefaultProperties()),
            ]);
        }

        return $this->registered[$registry];
    }

    /**
     * @param  mixed[]  $values
     * @return list<string>
     */
    private function strings(array $values): array
    {
        $strings = [];

        /** @var mixed $value */
        foreach ($values as $value) {
            $value = $value instanceof BackedEnum ? $value->value : $value;

            if (is_array($value)) {
                $strings = [...$strings, ...$this->strings($value)];
            }

            if (is_string($value)) {
                $strings[] = $this->normalize($value);
            }
        }

        return $strings;
    }

    private function normalized(?string $name): ?string
    {
        return $name === null ? null : $this->normalize($name);
    }
}
