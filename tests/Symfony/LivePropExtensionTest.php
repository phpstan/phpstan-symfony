<?php declare(strict_types = 1);

namespace PHPStan\Symfony;

use PHPStan\Testing\PHPStanTestCase;
use const PHP_VERSION_ID;

final class LivePropExtensionTest extends PHPStanTestCase
{

	/**
	 * @return iterable<array{string, bool}>
	 */
	public static function dataIsInitialized(): iterable
	{
		yield 'public #[LiveProp]' => ['product', true];
		yield 'public #[LiveProp] with arguments' => ['query', true];
		yield 'public property without attributes' => ['notALiveProp', false];
		yield 'public property with another attribute' => ['otherAttribute', false];
		yield 'private #[LiveProp]' => ['privateLiveProp', false];
		yield 'public #[LiveProp] declared in a parent class' => ['parentProp', true];
	}

	/**
	 * @dataProvider dataIsInitialized
	 */
	public function testIsInitialized(string $propertyName, bool $expected): void
	{
		if (PHP_VERSION_ID < 80000) {
			self::markTestSkipped('Test requires PHP 8.0.');
		}

		$classReflection = $this->createReflectionProvider()->getClass('LivePropTest\EditProduct');
		$property = $classReflection->getNativeProperty($propertyName);
		$extension = new LivePropExtension();

		self::assertSame($expected, $extension->isInitialized($property, $propertyName));
		self::assertFalse($extension->isAlwaysRead($property, $propertyName));
		self::assertFalse($extension->isAlwaysWritten($property, $propertyName));
	}

}
