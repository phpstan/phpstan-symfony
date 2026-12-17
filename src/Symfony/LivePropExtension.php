<?php declare(strict_types = 1);

namespace PHPStan\Symfony;

use PHPStan\Reflection\PropertyReflection;
use PHPStan\Rules\Properties\ReadWritePropertiesExtension;

/**
 * Symfony UX Live Components assign public #[LiveProp] properties before any component code runs:
 * from the passed props on the initial render, and through the LiveComponentHydrator on every re-render.
 */
class LivePropExtension implements ReadWritePropertiesExtension
{

	private const LIVE_PROP_ATTRIBUTE = 'Symfony\UX\LiveComponent\Attribute\LiveProp';

	public function isAlwaysRead(PropertyReflection $property, string $propertyName): bool
	{
		return false;
	}

	public function isAlwaysWritten(PropertyReflection $property, string $propertyName): bool
	{
		return false;
	}

	public function isInitialized(PropertyReflection $property, string $propertyName): bool
	{
		// The hydrator writes props through the PropertyAccessor, which cannot write a non-public property without a setter
		if (!$property->isPublic()) {
			return false;
		}

		$nativeClass = $property->getDeclaringClass()->getNativeReflection();
		if (!$nativeClass->hasProperty($propertyName)) {
			return false;
		}

		foreach ($nativeClass->getProperty($propertyName)->getAttributes() as $attribute) {
			if ($attribute->getName() === self::LIVE_PROP_ATTRIBUTE) {
				return true;
			}
		}

		return false;
	}

}
