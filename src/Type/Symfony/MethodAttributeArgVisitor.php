<?php declare(strict_types = 1);

namespace PHPStan\Type\Symfony;

use PhpParser\Node;
use PhpParser\NodeVisitorAbstract;

final class MethodAttributeArgVisitor extends NodeVisitorAbstract
{

	public const ATTRIBUTE_NAME = 'symfonyAttributedMethodName';

	public function enterNode(Node $node): ?Node
	{
		if (!$node instanceof Node\Stmt\ClassMethod) {
			return null;
		}

		foreach ($node->attrGroups as $attrGroup) {
			foreach ($attrGroup->attrs as $attr) {
				foreach ($attr->args as $arg) {
					$arg->value->setAttribute(self::ATTRIBUTE_NAME, $node->name->toString());
				}
			}
		}

		return null;
	}

}
