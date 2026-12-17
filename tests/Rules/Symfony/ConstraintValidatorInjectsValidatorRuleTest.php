<?php declare(strict_types = 1);

namespace PHPStan\Rules\Symfony;

use PHPStan\Rules\Rule;
use PHPStan\Symfony\RequiredAutowiringExtension;
use PHPStan\Testing\RuleTestCase;
use PHPStan\Type\FileTypeMapper;
use Symfony\Contracts\Service\Attribute\Required;
use function class_exists;
use function interface_exists;
use function sprintf;
use const PHP_VERSION_ID;

/**
 * @extends RuleTestCase<ConstraintValidatorInjectsValidatorRule>
 */
final class ConstraintValidatorInjectsValidatorRuleTest extends RuleTestCase
{

	protected function getRule(): Rule
	{
		return new ConstraintValidatorInjectsValidatorRule(
			new RequiredAutowiringExtension(self::getContainer()->getByType(FileTypeMapper::class)),
		);
	}

	public function testRule(): void
	{
		if (!interface_exists('Symfony\Component\Validator\ConstraintValidatorInterface')) {
			self::markTestSkipped('symfony/validator is not installed');
		}

		$tip = 'The main validator shares its execution context with all constraint validators, so starting a nested validation from an injected validator breaks the validation in progress.';
		$message = 'Constraint validator ConstraintValidatorInjection\%s must not inject Symfony\Component\Validator\Validator\ValidatorInterface in parameter $validator of %s(). Use $this->context->getValidator() instead.';

		$this->analyse([__DIR__ . '/data/constraint-validator-injection.php'], [
			[sprintf($message, 'ConstructorInjection', '__construct'), 12, $tip],
			[sprintf($message, 'NullableConstructorInjection', '__construct'), 25, $tip],
			[sprintf($message, 'RequiredAnnotationInjection', 'setValidator'), 39, $tip],
			[sprintf($message, 'SubtypeInjection', '__construct'), 87, $tip],
		]);
	}

	public function testPhp8(): void
	{
		if (PHP_VERSION_ID < 80000) {
			self::markTestSkipped('Test requires PHP 8.0');
		}
		if (!class_exists(Required::class)) {
			self::markTestSkipped('Required symfony/service-contracts@3.2.1 or higher is not installed');
		}
		if (!interface_exists('Symfony\Component\Validator\ConstraintValidatorInterface')) {
			self::markTestSkipped('symfony/validator is not installed');
		}

		$tip = 'The main validator shares its execution context with all constraint validators, so starting a nested validation from an injected validator breaks the validation in progress.';
		$message = 'Constraint validator ConstraintValidatorInjectionPhp8\%s must not inject Symfony\Component\Validator\Validator\ValidatorInterface in parameter $validator of %s(). Use $this->context->getValidator() instead.';

		$this->analyse([__DIR__ . '/data/constraint-validator-injection-php8.php'], [
			[sprintf($message, 'PromotedInjection', '__construct'), 13, $tip],
			[sprintf($message, 'RequiredAttributeInjection', 'setValidator'), 27, $tip],
		]);
	}

}
