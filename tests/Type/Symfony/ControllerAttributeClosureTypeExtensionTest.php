<?php declare(strict_types = 1);

namespace PHPStan\Type\Symfony;

use PHPStan\Testing\PHPStanTestCase;
use PHPStan\Type\StringType;

final class ControllerAttributeClosureTypeExtensionTest extends PHPStanTestCase
{

	public function testSkipsAParameterThatDoesNotAcceptAClosure(): void
	{
		$reflectionProvider = $this->createReflectionProvider();
		$constructor = $reflectionProvider->getClass('Symfony\Component\HttpKernel\Attribute\RateLimit')->getConstructor();
		$extension = new ControllerAttributeClosureTypeExtension($reflectionProvider);

		self::assertTrue($extension->isStaticMethodSupported($constructor, $constructor->getVariants()[0]->getParameters()[1]));
		self::assertFalse($extension->isStaticMethodSupported($constructor, new ClosureParameter('key', new StringType())));
	}

}
