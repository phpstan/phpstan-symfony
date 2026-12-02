<?php declare(strict_types = 1);

namespace PHPStan\Rules\Symfony;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use function interface_exists;

/**
 * @extends RuleTestCase<OptionsResolverCapturedOptionsRule>
 */
final class OptionsResolverCapturedOptionsRuleTest extends RuleTestCase
{

	protected function getRule(): Rule
	{
		return new OptionsResolverCapturedOptionsRule();
	}

	public function testRule(): void
	{
		if (!interface_exists('Symfony\Component\OptionsResolver\Options')) {
			self::markTestSkipped('Symfony OptionsResolver component is not available.');
		}

		$message = 'Variable $options of type Symfony\Component\OptionsResolver\Options must not be captured by a closure, as reading options lazily bypasses the OptionsResolver cycle detection.';
		$tip = 'Read the needed options before defining the closure and capture the resolved values instead.';

		$this->analyse(
			[
				__DIR__ . '/data/options-resolver-captured-options.php',
			],
			[
				[$message, 15, $tip],
				[$message, 21, $tip],
				[$message, 25, $tip],
				[$message, 30, $tip],
				[$message, 33, $tip],
				[$message, 36, $tip],
				[$message, 36, $tip],
				[$message, 39, $tip],
				[$message, 43, $tip],
			],
		);
	}

	public static function getAdditionalConfigFiles(): array
	{
		return [
			__DIR__ . '/options_resolver.neon',
		];
	}

}
