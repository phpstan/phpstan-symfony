<?php declare(strict_types = 1);

namespace PHPStan\Rules\Symfony;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use function interface_exists;
use function str_replace;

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
		$maybeMessage = str_replace('$options', '$maybeOptions', $message);
		$tip = 'Read the needed options before defining the closure and capture the resolved values instead.';

		$this->analyse(
			[
				__DIR__ . '/data/options-resolver-captured-options.php',
			],
			[
				[$message, 16, $tip],
				[$message, 22, $tip],
				[$message, 26, $tip],
				[$message, 31, $tip],
				[$message, 34, $tip],
				[$message, 37, $tip],
				[$message, 37, $tip],
				[$message, 40, $tip],
				[$message, 44, $tip],
				[$maybeMessage, 52, $tip],
				[$message, 58, $tip],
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
