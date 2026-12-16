<?php declare(strict_types = 1);

namespace PHPStan\Type\Symfony\Form;

use PhpParser\Node\Arg;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Type\NullType;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;

final class AsFormTypeHelper
{

	public const TYPE_ARGUMENT_POSITIONS = [
		'create' => 0,
		'createNamed' => 1,
		'createBuilder' => 0,
		'createNamedBuilder' => 1,
		'createForm' => 0,
	];

	private ReflectionProvider $reflectionProvider;

	public function __construct(ReflectionProvider $reflectionProvider)
	{
		$this->reflectionProvider = $reflectionProvider;
	}

	public function findDataClassType(MethodCall $methodCall, Scope $scope): ?Type
	{
		$typeArg = $this->findArgument($methodCall, 'type', 0);
		if ($typeArg === null) {
			return null;
		}

		$calledOnType = $scope->getType($methodCall->var);
		if (
			!(new ObjectType('Symfony\Component\Form\FormFactoryInterface'))->isSuperTypeOf($calledOnType)->yes()
			&& !(new ObjectType('Symfony\Bundle\FrameworkBundle\Controller\AbstractController'))->isSuperTypeOf($calledOnType)->yes()
		) {
			return null;
		}

		$dataClassType = $scope->getType($typeArg->value)->getClassStringObjectType();
		$classReflections = $dataClassType->getObjectClassReflections();
		if ($classReflections === []) {
			return null;
		}

		foreach ($classReflections as $classReflection) {
			if (!$this->hasAsFormTypeAttribute($classReflection)) {
				return null;
			}
		}

		return $dataClassType;
	}

	public function getDataType(MethodCall $methodCall, Scope $scope): Type
	{
		$dataArg = $this->findArgument($methodCall, 'data', 1);

		return $dataArg !== null ? $scope->getType($dataArg->value) : new NullType();
	}

	private function findArgument(MethodCall $methodCall, string $name, int $offset): ?Arg
	{
		if (!$methodCall->name instanceof Identifier || !isset(self::TYPE_ARGUMENT_POSITIONS[$methodCall->name->name])) {
			return null;
		}

		$position = self::TYPE_ARGUMENT_POSITIONS[$methodCall->name->name] + $offset;
		foreach ($methodCall->getArgs() as $i => $arg) {
			if ($arg->name !== null ? $arg->name->name === $name : $i === $position) {
				return $arg;
			}
		}

		return null;
	}

	private function hasAsFormTypeAttribute(ClassReflection $classReflection): bool
	{
		foreach ($classReflection->getAttributes() as $attribute) {
			if (!$this->reflectionProvider->hasClass($attribute->getName())) {
				continue;
			}

			if ($this->reflectionProvider->getClass($attribute->getName())->is('Symfony\Component\Form\Attribute\AsFormType')) {
				return true;
			}
		}

		return false;
	}

}
