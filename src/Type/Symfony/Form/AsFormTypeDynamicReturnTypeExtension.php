<?php declare(strict_types = 1);

namespace PHPStan\Type\Symfony\Form;

use PhpParser\Node\Expr\MethodCall;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Type\DynamicMethodReturnTypeExtension;
use PHPStan\Type\Generic\GenericObjectType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;
use function strpos;

final class AsFormTypeDynamicReturnTypeExtension implements DynamicMethodReturnTypeExtension
{

	/** @var class-string */
	private string $className;

	private AsFormTypeHelper $helper;

	/**
	 * @param class-string $className
	 */
	public function __construct(string $className, AsFormTypeHelper $helper)
	{
		$this->className = $className;
		$this->helper = $helper;
	}

	public function getClass(): string
	{
		return $this->className;
	}

	public function isMethodSupported(MethodReflection $methodReflection): bool
	{
		return isset(AsFormTypeHelper::TYPE_ARGUMENT_POSITIONS[$methodReflection->getName()]);
	}

	public function getTypeFromMethodCall(MethodReflection $methodReflection, MethodCall $methodCall, Scope $scope): ?Type
	{
		$dataClassType = $this->helper->findDataClassType($methodCall, $scope);
		if ($dataClassType === null) {
			return null;
		}

		$returnClass = strpos($methodReflection->getName(), 'Builder') !== false
			? 'Symfony\Component\Form\FormBuilderInterface'
			: 'Symfony\Component\Form\FormInterface';

		if (!$this->helper->getDataType($methodCall, $scope)->isNull()->no()) {
			$dataClassType = TypeCombinator::addNull($dataClassType);
		}

		return new GenericObjectType($returnClass, [$dataClassType]);
	}

}
