<?php declare(strict_types = 1);

namespace PHPStan\Symfony;

use PhpParser\Node;
use PhpParser\NodeVisitorAbstract;

/**
 * Marks closures and arrow functions passed directly as an argument of a call,
 * and the ones invoked immediately after their definition.
 */
final class CallArgumentClosureVisitor extends NodeVisitorAbstract
{

	public const CALL_ARGUMENT_ATTRIBUTE_NAME = 'phpstanSymfonyIsCallArgument';
	public const IMMEDIATELY_INVOKED_ATTRIBUTE_NAME = 'phpstanSymfonyIsImmediatelyInvoked';

	public function enterNode(Node $node): ?Node
	{
		if (!$node instanceof Node\Expr\CallLike || $node->isFirstClassCallable()) {
			return null;
		}

		if (
			$node instanceof Node\Expr\FuncCall
			&& ($node->name instanceof Node\Expr\Closure || $node->name instanceof Node\Expr\ArrowFunction)
		) {
			$node->name->setAttribute(self::IMMEDIATELY_INVOKED_ATTRIBUTE_NAME, true);
		}

		foreach ($node->getArgs() as $arg) {
			if (!$arg->value instanceof Node\Expr\Closure && !$arg->value instanceof Node\Expr\ArrowFunction) {
				continue;
			}

			$arg->value->setAttribute(self::CALL_ARGUMENT_ATTRIBUTE_NAME, true);
		}

		return null;
	}

}
