<?php

declare(strict_types=1);

namespace ZeroToProd\LaravelRector\Rector;

use Symplify\RuleDocGenerator\Contract\DocumentedRuleInterface;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;
use ZeroToProd\LaravelRector\Internal\AbstractNamespaceScopedDependencyRector;

/**
 * A dependency has a direction, and the direction is what a layer, a module or a package is:
 * a domain does not reach for the delivery mechanism that calls it, a host declaring a
 * contract does not know what implements it, and a package's root does not name the
 * directories filed beneath it. PHP says none of that, and every one of those inversions
 * type-checks, passes its tests, and reads as a convenience at the moment it is written.
 *
 * Which directions those are is yours to name, with `dependencies`: a namespace, keyed to the
 * namespaces it must not name. `except` names the classes no direction applies to, which is
 * what a registry is — the one place allowed to know both sides.
 *
 * A name is written plainly, `App\Domain`, to mean itself, or with a trailing `\*`,
 * `App\Domain\*`, to mean everything below it. What "below" counts is what the name is read
 * against: a direction is read against the namespace a file declares, so `App\Domain\*` is
 * every namespace under it and not `App\Domain` itself — which is how a package's root is
 * forbidden its own children while the files sharing that root go on naming each other. An
 * exception is read against a class, so `App\Plugins\*` is every class under `App\Plugins`.
 * Names are compared as PHP compares them, without regard to case or a leading slash.
 *
 * A statement names a namespace however PHP lets it: an import, a parent, an interface, an
 * attribute, a type, a `new`, a static call. The name is read as resolved, so the short name
 * an import brought in and the fully qualified one are the same class. A statement nested in
 * another waits its own turn, so the violation is reported against the line the name is
 * written on.
 *
 * There is nothing to rewrite a forbidden dependency to — the fix is an interface, an
 * inversion or a registry, and which of the three is a decision — so every statement naming
 * one is reported as an error naming both namespaces and the line. Configured with
 * `leave_todo`, the rule leaves that sentence as a comment where it found it instead.
 *
 * A forbidden target here is a namespace: the check is what the used class's own namespace
 * matches. Forbidding a specific class, or a family of classes sharing a name rather than a
 * namespace — PHP's own `Reflection*`, all declared globally — is `ForbidClassDependencyRector`.
 */
final class ForbidNamespaceDependencyRector extends AbstractNamespaceScopedDependencyRector implements DocumentedRuleInterface
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Namespaces must not name a namespace a configured direction forbids them', [
            new ConfiguredCodeSample(
                <<<'CODE_SAMPLE'
                    namespace App\Domain\Billing;

                    use App\Http\Controllers\InvoiceController;

                    final class Invoice
                    {
                        public function url(): string
                        {
                            return InvoiceController::urlFor($this);
                        }
                    }
                    CODE_SAMPLE,
                <<<'CODE_SAMPLE'
                    namespace App\Domain\Billing;

                    final class Invoice
                    {
                        public function url(GeneratesInvoiceUrls $GeneratesInvoiceUrls): string
                        {
                            return $GeneratesInvoiceUrls->for($this);
                        }
                    }
                    CODE_SAMPLE,
                [
                    self::DEPENDENCIES => ['App\Domain\*' => ['App\Http\*']],
                    self::EXCEPT => ['App\Domain\Registry'],
                ],
            ),
        ]);
    }

    protected function isForbidden(string $class): bool
    {
        $namespace = $this->namespaceOf($this->normalize($class));

        return array_any($this->forbidden, fn (string $pattern): bool => $this->matches($namespace, $pattern));
    }
}
