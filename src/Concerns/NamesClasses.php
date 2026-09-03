<?php

declare(strict_types=1);

namespace ZeroToProd\LaravelRector\Concerns;

use PhpParser\Node;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt;

/**
 * How a rule finds the classes a statement names.
 *
 * A statement names a class however PHP lets it: an import, a parent, an interface, an
 * attribute, a type, a `new`, a static call. The name is read as resolved, so the short name
 * an import brought in and the fully qualified one are the same class. A statement nested in
 * another waits its own turn, so the name is found against the statement it is written on and
 * not against the one wrapping it.
 */
trait NamesClasses
{
    /**
     * The first class the node names that the predicate accepts, as the file resolves it,
     * looking past the statements nested in it: those arrive as statements of their own.
     *
     * @param  callable(string): bool  $accepts
     */
    private function namedClass(Node $Node, callable $accepts): ?string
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

                    if ($accepts($class)) {
                        return $class;
                    }

                    continue;
                }

                $found = $this->namedClass($child, $accepts);

                if ($found !== null) {
                    return $found;
                }
            }
        }

        return null;
    }
}
