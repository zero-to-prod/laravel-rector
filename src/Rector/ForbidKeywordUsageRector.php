<?php

declare(strict_types=1);

namespace ZeroToProd\LaravelRector\Rector;

use PhpParser\Node;
use PhpParser\Node\Stmt;
use PhpParser\NodeFinder;
use PhpParser\Token;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Exception\Configuration\InvalidConfigurationException;
use Rector\Exception\ShouldNotHappenException;
use Rector\PhpParser\Node\FileNode;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\Contract\DocumentedRuleInterface;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;
use ZeroToProd\LaravelRector\Concerns\LeavesTodo;

/**
 * A PHP keyword a project has decided against is a language construct no file should use: a
 * `switch` whose cases should be behavior, a `match` whose branches should be named decisions.
 *
 * Which keywords those are is yours to name, with `keywords`. They are matched the way PHP
 * reads them, without regard to case, and only as PHP tokens, so a word in a comment, string,
 * heredoc or identifier is not a violation. A configured word PHP does not reserve as a
 * keyword is refused rather than quietly matching nothing.
 *
 * There is no generally correct rewrite for a forbidden language construct, so every use is
 * reported as an error naming the keyword and the line it is written on.
 *
 * Configured with `leave_todo`, the rule leaves a comment on the closest statement carrying the
 * keyword instead of reporting an error. Set `todo_comment` to replace the complete comment,
 * including its `TODO` keyword. Running twice leaves one comment rather than two.
 */
final class ForbidKeywordUsageRector extends AbstractRector implements ConfigurableRectorInterface, DocumentedRuleInterface
{
    use LeavesTodo {
        configure as private configureLeavesTodo;
    }

    public const string KEYWORDS = 'keywords';

    public const string TODO_COMMENT = 'todo_comment';

    /** @var array<string, int> PHP keywords and the tokenizer tokens that name them */
    private const array TOKENS = [
        '__halt_compiler' => T_HALT_COMPILER,
        'abstract' => T_ABSTRACT,
        'and' => T_LOGICAL_AND,
        'array' => T_ARRAY,
        'as' => T_AS,
        'break' => T_BREAK,
        'callable' => T_CALLABLE,
        'case' => T_CASE,
        'catch' => T_CATCH,
        'class' => T_CLASS,
        'clone' => T_CLONE,
        'const' => T_CONST,
        'continue' => T_CONTINUE,
        'declare' => T_DECLARE,
        'default' => T_DEFAULT,
        'die' => T_EXIT,
        'do' => T_DO,
        'echo' => T_ECHO,
        'else' => T_ELSE,
        'elseif' => T_ELSEIF,
        'empty' => T_EMPTY,
        'enddeclare' => T_ENDDECLARE,
        'endfor' => T_ENDFOR,
        'endforeach' => T_ENDFOREACH,
        'endif' => T_ENDIF,
        'endswitch' => T_ENDSWITCH,
        'endwhile' => T_ENDWHILE,
        'enum' => T_ENUM,
        'eval' => T_EVAL,
        'exit' => T_EXIT,
        'extends' => T_EXTENDS,
        'false' => T_STRING,
        'final' => T_FINAL,
        'finally' => T_FINALLY,
        'fn' => T_FN,
        'for' => T_FOR,
        'foreach' => T_FOREACH,
        'function' => T_FUNCTION,
        'global' => T_GLOBAL,
        'goto' => T_GOTO,
        'if' => T_IF,
        'implements' => T_IMPLEMENTS,
        'include' => T_INCLUDE,
        'include_once' => T_INCLUDE_ONCE,
        'instanceof' => T_INSTANCEOF,
        'insteadof' => T_INSTEADOF,
        'interface' => T_INTERFACE,
        'isset' => T_ISSET,
        'list' => T_LIST,
        'match' => T_MATCH,
        'namespace' => T_NAMESPACE,
        'new' => T_NEW,
        'null' => T_STRING,
        'or' => T_LOGICAL_OR,
        'parent' => T_STRING,
        'print' => T_PRINT,
        'private' => T_PRIVATE,
        'protected' => T_PROTECTED,
        'public' => T_PUBLIC,
        'readonly' => T_READONLY,
        'require' => T_REQUIRE,
        'require_once' => T_REQUIRE_ONCE,
        'return' => T_RETURN,
        'self' => T_STRING,
        'static' => T_STATIC,
        'switch' => T_SWITCH,
        'throw' => T_THROW,
        'trait' => T_TRAIT,
        'true' => T_STRING,
        'try' => T_TRY,
        'unset' => T_UNSET,
        'use' => T_USE,
        'var' => T_VAR,
        'while' => T_WHILE,
        'xor' => T_LOGICAL_XOR,
        'yield' => T_YIELD,
        'yield from' => T_YIELD_FROM,
    ];

    /** @var array<string, int> Configured keywords and the tokenizer tokens that name them */
    private array $keywords = [];

    private ?string $todoComment = null;

    /** @param  mixed[]  $configuration */
    public function configure(array $configuration): void
    {
        $this->configureLeavesTodo($configuration);
        $todoComment = $configuration[self::TODO_COMMENT] ?? null;

        if ($todoComment !== null && ! is_string($todoComment)) {
            throw new InvalidConfigurationException('The "todo_comment" configuration must be a string.');
        }

        $this->todoComment = $todoComment;

        $keywords = $configuration[self::KEYWORDS] ?? [];
        $this->keywords = [];

        foreach (array_filter(is_array($keywords) ? $keywords : [], is_string(...)) as $keyword) {
            $keyword = $this->normalize($keyword);

            if (! array_key_exists($keyword, self::TOKENS)) {
                throw new InvalidConfigurationException(sprintf(
                    'The word "%s" is not a supported PHP keyword. Configure a reserved language keyword such as "switch" or "match".',
                    $keyword,
                ));
            }

            $this->keywords[$keyword] = self::TOKENS[$keyword];
        }
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('PHP files must not use a configured keyword', [
            new ConfiguredCodeSample(
                <<<'CODE_SAMPLE'
                    switch ($status) {
                        case 'paid':
                            return true;
                        default:
                            return false;
                    }
                    CODE_SAMPLE,
                <<<'CODE_SAMPLE'
                    return $status === 'paid';
                    CODE_SAMPLE,
                [self::KEYWORDS => ['switch']],
            ),
            new ConfiguredCodeSample(
                <<<'CODE_SAMPLE'
                    return match ($status) {
                        'paid' => true,
                        default => false,
                    };
                    CODE_SAMPLE,
                <<<'CODE_SAMPLE'
                    // FIXME: replace this match expression
                    return match ($status) {
                        'paid' => true,
                        default => false,
                    };
                    CODE_SAMPLE,
                [
                    self::KEYWORDS => ['match'],
                    self::LEAVE_TODO => true,
                    self::TODO_COMMENT => '// FIXME: replace this match expression',
                ],
            ),
        ]);
    }

    /** @return array<class-string<Node>> */
    public function getNodeTypes(): array
    {
        // The node every file arrives as, so its PHP tokens are read once
        return [FileNode::class];
    }

    /**
     * @param  FileNode  $node
     *
     * @throws ShouldNotHappenException
     */
    public function refactor(Node $node): ?Node
    {
        $Tokens = $this->forbiddenTokens();

        if ($Tokens === []) {
            return null;
        }

        if (! $this->leavesTodo()) {
            $Token = $Tokens[0];
            $keyword = $this->normalize($Token->text);

            throw new ShouldNotHappenException(sprintf(
                'PHP keyword "%s" is forbidden. Rewrite the code without it. See %s:%d',
                $keyword,
                $this->getFile()->getFilePath(),
                $Token->line,
            ));
        }

        /** @var list<Stmt> $Statements */
        $Statements = new NodeFinder()->findInstanceOf($node, Stmt::class);
        $changed = false;

        foreach ($Tokens as $Token) {
            $Statement = $this->closestStatement($Statements, $Token);

            assert($Statement instanceof Stmt);

            $comment = $this->todoComment;
            $annotated = $comment === null
                ? $this->annotate($Statement, sprintf('do not use PHP keyword %s', $this->normalize($Token->text)))
                : $this->annotateWithComment($Statement, $comment);

            if ($annotated instanceof Node) {
                $changed = true;
            }
        }

        return $changed ? $node : null;
    }

    /** @return list<Token> */
    private function forbiddenTokens(): array
    {
        $Tokens = [];

        foreach ($this->getFile()->getOldTokens() as $Token) {
            $keyword = $this->normalize($Token->text);

            if (isset($this->keywords[$keyword]) && $Token->is($this->keywords[$keyword])) {
                $Tokens[] = $Token;
            }
        }

        return $Tokens;
    }

    /**
     * The smallest statement whose source range carries the token.
     *
     * @param  list<Stmt>  $Statements
     */
    private function closestStatement(array $Statements, Token $Token): ?Stmt
    {
        $closest = null;

        foreach ($Statements as $Statement) {
            if ($Statement->getStartFilePos() > $Token->pos || $Statement->getEndFilePos() < $Token->pos) {
                continue;
            }

            if ($closest === null || $Statement->getEndFilePos() - $Statement->getStartFilePos() < $closest->getEndFilePos() - $closest->getStartFilePos()) {
                $closest = $Statement;
            }
        }

        return $closest;
    }

    /** A keyword as PHP compares it, with insignificant casing and whitespace removed. */
    private function normalize(string $keyword): string
    {
        return strtolower((string) preg_replace('/\s+/', ' ', trim($keyword)));
    }
}
