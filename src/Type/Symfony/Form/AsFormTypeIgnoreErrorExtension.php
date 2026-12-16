<?php declare(strict_types = 1);

namespace PHPStan\Type\Symfony\Form;

use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PHPStan\Analyser\Error;
use PHPStan\Analyser\IgnoreErrorExtension;
use PHPStan\Analyser\Scope;
use PHPStan\Type\TypeCombinator;
use function strpos;

final class AsFormTypeIgnoreErrorExtension implements IgnoreErrorExtension
{

	private AsFormTypeHelper $helper;

	public function __construct(AsFormTypeHelper $helper)
	{
		$this->helper = $helper;
	}

	public function shouldIgnore(Error $error, Node $node, Scope $scope): bool
	{
		if ($error->getIdentifier() !== 'argument.type' || !$node instanceof MethodCall) {
			return false;
		}

		$dataClassType = $this->helper->findDataClassType($node, $scope);
		if ($dataClassType === null) {
			return false;
		}

		if (TypeCombinator::addNull($dataClassType)->accepts($this->helper->getDataType($node, $scope), true)->no()) {
			return false;
		}

		return strpos($error->getMessage(), '$type of method') !== false;
	}

}
