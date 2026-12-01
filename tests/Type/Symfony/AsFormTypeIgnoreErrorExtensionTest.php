<?php declare(strict_types = 1);

namespace PHPStan\Type\Symfony;

use PHPStan\Rules\Methods\CallMethodsRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use const PHP_VERSION_ID;

/**
 * @extends RuleTestCase<CallMethodsRule>
 */
class AsFormTypeIgnoreErrorExtensionTest extends RuleTestCase
{

	protected function getRule(): Rule
	{
		return self::getContainer()->getByType(CallMethodsRule::class);
	}

	public function testRule(): void
	{
		if (PHP_VERSION_ID < 80000) {
			self::markTestSkipped('Test requires PHP 8.0.');
		}

		$this->analyse([__DIR__ . '/data/form_as_form_type.php'], [
			[
				'Parameter #1 $type of method Symfony\Component\Form\FormFactoryInterface::create() expects class-string<Symfony\Component\Form\FormTypeInterface<FormAsFormType\Data>>, \'FormAsFormType\\\\ContactDto\' given.',
				140,
			],
			[
				'Parameter #3 $options of method Symfony\Component\Form\FormFactoryInterface::create() expects array<string, mixed>, string given.',
				141,
			],
			[
				'Parameter #1 $name of method Symfony\Component\Form\FormFactoryInterface::createNamed() expects string, array given.',
				142,
			],
			[
				'Parameter #1 $type of method Symfony\Component\Form\FormFactoryInterface::create() expects class-string<Symfony\Component\Form\FormTypeInterface<mixed>>, \'FormAsFormType\\\\ChildOfOpenDto\' given.',
				143,
			],
			[
				'Parameter #1 $type of method Symfony\Component\Form\FormFactoryInterface::create() expects class-string<Symfony\Component\Form\FormTypeInterface<mixed>>, \'FormAsFormType\\\\OtherAttributeDto\' given.',
				144,
			],
			[
				'Parameter #1 $type of method Symfony\Component\Form\FormFactoryInterface::create() expects class-string<Symfony\Component\Form\FormTypeInterface<mixed>>, \'FormAsFormType\\\\UnknownAttributeDto\' given.',
				145,
			],
			[
				'Parameter #1 $type of method Symfony\Component\Form\FormFactoryInterface::create() expects class-string<Symfony\Component\Form\FormTypeInterface<mixed>>, \'FormAsFormType\\\\NotAFormType\' given.',
				146,
			],
			[
				'Parameter #1 $type of method Symfony\Component\Form\FormFactoryInterface::create() expects class-string<Symfony\Component\Form\FormTypeInterface<mixed>>, \'FormAsFormType\\\\ContactDto\'|\'FormAsFormType\\\\NotAFormType\' given.',
				147,
			],
			[
				'Parameter #1 $type of method FormAsFormType\OtherFactory::create() expects class-string<Symfony\Component\Form\FormTypeInterface<mixed>>, \'FormAsFormType\\\\ContactDto\' given.',
				148,
			],
			[
				'Parameter #1 $type of method Symfony\Bundle\FrameworkBundle\Controller\AbstractController::createForm() expects class-string<Symfony\Component\Form\FormTypeInterface<mixed>>, \'FormAsFormType\\\\NotAFormType\' given.',
				161,
			],
			[
				'Cannot call method undefinedMethod() on FormAsFormType\ContactDto|null.',
				166,
			],
		]);
	}

	public static function getAdditionalConfigFiles(): array
	{
		return [
			__DIR__ . '/../../../extension.neon',
		];
	}

}
