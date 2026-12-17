<?php declare(strict_types = 1);

namespace PHPStan\Rules\Symfony;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<UnusedStringMethodResultRule>
 */
final class UnusedStringMethodResultRuleTest extends RuleTestCase
{

	protected function getRule(): Rule
	{
		return new UnusedStringMethodResultRule();
	}

	public function testRule(): void
	{
		$this->analyse(
			[
				__DIR__ . '/ExampleString.php',
			],
			[
				[
					'Result of method "lower()" is unused. String objects are immutable, use the returned instance.',
					15,
					'Assign the returned value or chain the call.',
				],
				[
					'Result of method "lower()" is unused. String objects are immutable, use the returned instance.',
					16,
					'Assign the returned value or chain the call.',
				],
				[
					'Result of method "append()" is unused. String objects are immutable, use the returned instance.',
					17,
					'Assign the returned value or chain the call.',
				],
				[
					'Result of method "trim()" is unused. String objects are immutable, use the returned instance.',
					18,
					'Assign the returned value or chain the call.',
				],
				[
					'Result of method "fromCodePoints()" is unused. String objects are immutable, use the returned instance.',
					19,
					'Assign the returned value or chain the call.',
				],
				[
					'Result of method "slug()" is unused. String objects are immutable, use the returned instance.',
					20,
					'Assign the returned value or chain the call.',
				],
			],
		);
	}

}
