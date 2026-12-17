<?php declare(strict_types = 1);

namespace PHPStan\Rules\Symfony;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<UnusedStringMethodResultRule>
 */
final class UnusedStringMethodResultRuleNoDiscardTest extends RuleTestCase
{

	protected function getRule(): Rule
	{
		return new UnusedStringMethodResultRule();
	}

	public function testRule(): void
	{
		$this->analyse(
			[
				__DIR__ . '/ExampleStringNoDiscard.php',
			],
			[
				[
					'Result of method "slug()" is unused. String objects are immutable, use the returned instance.',
					29,
					'Assign the returned value or chain the call.',
				],
			],
		);
	}

}
