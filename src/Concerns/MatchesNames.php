<?php

declare(strict_types=1);

namespace ZeroToProd\LaravelRector\Concerns;

/**
 * The pattern language a rule reads a configured name with.
 *
 * A name is written plainly to mean itself, or with a trailing `*` to mean everything it
 * prefixes. What a prefix reaches is exactly what precedes the star, nothing more — so a
 * namespace boundary is only ever respected because the author wrote it into the pattern:
 * `App\Domain\*` prefixes with the trailing backslash included, reaching every namespace
 * below `App\Domain` and not `App\Domain` itself, while `Reflection*` prefixes on the bare
 * name, reaching every one of PHP's own reflection classes even though none of them share a
 * namespace to draw a boundary in. Names are compared as PHP compares them, without regard to
 * case or a leading slash.
 */
trait MatchesNames
{
    /** Whether the name is the one the pattern names. */
    protected function matches(string $name, string $pattern): bool
    {
        return str_ends_with($pattern, '*')
            ? str_starts_with($name, substr($pattern, 0, -1))
            : $name === $pattern;
    }

    /** The namespace the class is declared in, which a global class does not have. */
    protected function namespaceOf(string $class): string
    {
        $position = strrpos($class, '\\');

        return $position === false ? '' : substr($class, 0, $position);
    }

    /** A name as it compares: PHP names a class without regard to case or a leading slash. */
    protected function normalize(string $name): string
    {
        return strtolower(ltrim($name, '\\'));
    }
}
