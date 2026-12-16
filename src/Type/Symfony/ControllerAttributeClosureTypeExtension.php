<?php declare(strict_types = 1);

namespace PHPStan\Type\Symfony;

use PhpParser\Node\Expr\StaticCall;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ExtendedParameterReflection;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Reflection\ParameterReflection;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Type\Accessory\AccessoryArrayListType;
use PHPStan\Type\ArrayType;
use PHPStan\Type\ClosureType;
use PHPStan\Type\Constant\ConstantArrayTypeBuilder;
use PHPStan\Type\Constant\ConstantStringType;
use PHPStan\Type\IntegerType;
use PHPStan\Type\MixedType;
use PHPStan\Type\NullType;
use PHPStan\Type\ObjectType;
use PHPStan\Type\StaticMethodParameterClosureTypeExtension;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;
use PHPStan\Type\TypeUtils;
use function count;
use function in_array;
use function is_string;

/**
 * Symfony calls these closures in controller attributes with the action's arguments by name, the request and the controller.
 */
final class ControllerAttributeClosureTypeExtension implements StaticMethodParameterClosureTypeExtension
{

	private const CLOSURE_PARAMETERS = [
		'Symfony\Component\HttpKernel\Attribute\Cache' => ['lastModified', 'etag', 'if'],
		'Symfony\Component\HttpKernel\Attribute\Lock' => ['key'],
		'Symfony\Component\HttpKernel\Attribute\RateLimit' => ['key', 'if'],
		'Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid' => ['id'],
		'Symfony\Component\Security\Http\Attribute\IsGranted' => ['subject'],
	];

	private const DEFERRED_MAPPING_ATTRIBUTES = [
		'Symfony\Component\HttpKernel\Attribute\MapQueryString',
		'Symfony\Component\HttpKernel\Attribute\MapRequestPayload',
		'Symfony\Component\HttpKernel\Attribute\MapUploadedFile',
	];

	private ReflectionProvider $reflectionProvider;

	public function __construct(ReflectionProvider $reflectionProvider)
	{
		$this->reflectionProvider = $reflectionProvider;
	}

	public function isStaticMethodSupported(MethodReflection $methodReflection, ParameterReflection $parameter): bool
	{
		if ($methodReflection->getName() !== '__construct') {
			return false;
		}

		foreach (self::CLOSURE_PARAMETERS as $className => $parameterNames) {
			if ($methodReflection->getDeclaringClass()->is($className) && in_array($parameter->getName(), $parameterNames, true)) {
				return self::acceptsClosure($parameter->getType());
			}
		}

		return false;
	}

	public function getTypeFromStaticMethodCall(MethodReflection $methodReflection, StaticCall $methodCall, ParameterReflection $parameter, Scope $scope): ?Type
	{
		$classReflection = $scope->getClassReflection();
		$actionName = $this->findActionName($methodCall);
		if ($classReflection === null || $actionName === null) {
			return null;
		}

		// The class can override a trait's method under the same name, and the attribute stays with the trait's.
		$declaringReflection = $scope->getTraitReflection() ?? $classReflection;
		if (!$declaringReflection->hasNativeMethod($actionName)) {
			return null;
		}

		$action = $declaringReflection->getNativeMethod($actionName);
		$variants = $action->getVariants();
		if (count($variants) !== 1) {
			return null;
		}

		$argsType = ConstantArrayTypeBuilder::createEmpty();
		foreach ($variants[0]->getParameters() as $actionParameter) {
			$type = TypeCombinator::union($actionParameter->getType(), ...$this->getUnmappedTypes($actionParameter));
			$argsType->setOffsetValueType(
				new ConstantStringType($actionParameter->getName()),
				$actionParameter->isVariadic()
					? TypeCombinator::intersect(new ArrayType(new IntegerType(), $type), new AccessoryArrayListType())
					: $type,
			);
		}

		return new ClosureType(
			[
				new ClosureParameter('args', $argsType->getArray()),
				new ClosureParameter('request', new ObjectType('Symfony\Component\HttpFoundation\Request')),
				// Symfony passes no controller to a static action.
				new ClosureParameter('controller', $action->isStatic() ? new NullType() : new ObjectType($classReflection->getName())),
			],
			new MixedType(),
		);
	}

	/**
	 * Symfony maps these arguments after the attribute listeners run, so a closure can still get the attribute itself.
	 *
	 * @return list<Type>
	 */
	private function getUnmappedTypes(ExtendedParameterReflection $parameter): array
	{
		$types = [];
		foreach ($parameter->getAttributes() as $attribute) {
			if (!$this->reflectionProvider->hasClass($attribute->getName())) {
				continue;
			}

			$attributeReflection = $this->reflectionProvider->getClass($attribute->getName());
			foreach (self::DEFERRED_MAPPING_ATTRIBUTES as $className) {
				if (!$attributeReflection->is($className)) {
					continue;
				}

				$types[] = new ObjectType($attribute->getName());
			}
		}

		return $types;
	}

	/**
	 * Older Symfony versions don't accept a closure here, and typing one would hide that error.
	 */
	private static function acceptsClosure(Type $type): bool
	{
		foreach (TypeUtils::flattenTypes($type) as $innerType) {
			if (in_array('Closure', $innerType->getObjectClassNames(), true)) {
				return true;
			}
		}

		return false;
	}

	private function findActionName(StaticCall $methodCall): ?string
	{
		foreach ($methodCall->getArgs() as $arg) {
			$actionName = $arg->value->getAttribute(MethodAttributeArgVisitor::ATTRIBUTE_NAME);
			if (is_string($actionName)) {
				return $actionName;
			}
		}

		return null;
	}

}
