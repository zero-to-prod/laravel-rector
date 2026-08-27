<?php

declare(strict_types=1);

namespace ZeroToProd\LaravelRector\Rector;

use Symplify\RuleDocGenerator\Contract\DocumentedRuleInterface;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;
use ZeroToProd\LaravelRector\Internal\AbstractNamespaceScopedDependencyRector;

/**
 * A mechanism a project has centralized — reflection, direct file access, a raw HTTP client —
 * is a mechanism only the code that owns it should reach for. Everywhere else, reaching for it
 * directly is a shortcut around whatever the owner enforces on the way: a plugin doing its own
 * reflection instead of asking the host that already swept it, a domain object opening a file
 * instead of asking the disk abstraction the rest of the codebase agreed on. It type-checks
 * and it works, which is exactly why nothing but a rule catches it.
 *
 * This is `ForbidNamespaceDependencyRector`'s sibling, forbidding by the same shape and the
 * same `dependencies`/`except` configuration, but at a different granularity: there, a
 * forbidden target is a namespace, and a used class violates it by where it is declared. Here,
 * a forbidden target is the class itself — named exactly, or by a trailing `*` naming a family
 * that shares no namespace to forbid instead. PHP's own reflection classes are the case this
 * exists for: `ReflectionClass`, `ReflectionMethod`, `ReflectionEnumBackedCase` and the rest
 * are all declared globally, so no namespace pattern reaches them, and `Reflection*` does —
 * matched, like every pattern here, against the used class's own full, resolved name.
 *
 * Read `ForbidNamespaceDependencyRector` for what `dependencies` and `except` mean, how a
 * statement is found to name a class, and what happens when it does. The one difference is
 * this: there, `App\Http\*` is read against a used class's namespace; here, the identical
 * pattern is read against the used class's full name instead — which still means "every class
 * under `App\Http`," since every one of them has a full name starting with `App\Http\`, and
 * additionally lets a bare prefix with no namespace separator, `Reflection*`, reach a family
 * that was never inside a namespace to begin with.
 */
final class ForbidClassDependencyRector extends AbstractNamespaceScopedDependencyRector implements DocumentedRuleInterface
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Namespaces must not name a class a configured direction forbids them', [
            new ConfiguredCodeSample(
                <<<'CODE_SAMPLE'
                    namespace App\Plugins\AdminLink;

                    final class AdminLinkPlugin
                    {
                        public function tagged(string $enum, string $case): array
                        {
                            return new ReflectionEnumBackedCase($enum, $case)->getAttributes();
                        }
                    }
                    CODE_SAMPLE,
                <<<'CODE_SAMPLE'
                    namespace App\Plugins\AdminLink;

                    final class AdminLinkPlugin
                    {
                        public function tagged(TaggedRoute $TaggedRoute): array
                        {
                            return $TaggedRoute->attributes;
                        }
                    }
                    CODE_SAMPLE,
                [
                    self::DEPENDENCIES => ['App\Plugins\*' => ['Reflection*']],
                    self::EXCEPT => ['App\Plugins\RouteTags\LegacyBridge'],
                ],
            ),
        ]);
    }

    protected function isForbidden(string $class): bool
    {
        $class = $this->normalize($class);

        return array_any($this->forbidden, fn (string $pattern): bool => $this->matches($class, $pattern));
    }
}
