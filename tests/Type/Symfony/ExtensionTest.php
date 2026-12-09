<?php declare(strict_types = 1);

namespace PHPStan\Type\Symfony;

use Composer\InstalledVersions;
use PHPStan\Testing\TypeInferenceTestCase;
use ReflectionClass;
use ReflectionMethod;
use Symfony\Component\Form\FormConfigInterface;
use Symfony\Component\HttpFoundation\Request;
use function class_exists;
use function interface_exists;
use function strpos;
use function version_compare;

class ExtensionTest extends TypeInferenceTestCase
{

	public function dataFileAsserts(): iterable
	{
		yield from $this->gatherAssertTypes(__DIR__ . '/data/browserkit_assertion_trait.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/messenger_handle_trait.php');

		if (interface_exists('Symfony\Component\Messenger\Handler\MessageSubscriberInterface')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/messenger_handle_trait_with_subscriber.php');
		}

		yield from $this->gatherAssertTypes(__DIR__ . '/data/envelope_all.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/traceable_message_bus.php');

		yield from $this->gatherAssertTypes(__DIR__ . '/data/header_bag_get.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/parameter_bag.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/response_header_bag_get_cookies.php');

		// Cookie::withSameSite() exists from symfony/http-foundation 5.1
		$httpFoundationVersion = InstalledVersions::getVersion('symfony/http-foundation');
		if ($httpFoundationVersion !== null && version_compare($httpFoundationVersion, '5.1.0.0', '>=')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/cookie_with_same_site.php');
		}

		if (class_exists('Symfony\Component\HttpFoundation\InputBag')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/input_bag.php');
		}

		yield from $this->gatherAssertTypes(__DIR__ . '/data/tree_builder.php');

		yield from $this->gatherAssertTypes(__DIR__ . '/data/ExampleBaseCommand.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/ExampleOptionCommand.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/ExampleOptionLazyCommand.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/kernel_interface.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/property_accessor.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/request_get_content.php');

		$ref = new ReflectionMethod(Request::class, 'getSession');
		$doc = (string) $ref->getDocComment();
		if (strpos($doc, '@return SessionInterface|null') !== false) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/request_get_session_null.php');
		} else {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/request_get_session.php');
		}

		if (class_exists('Symfony\Bundle\FrameworkBundle\Controller\Controller')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/ExampleController.php');
		}

		if (class_exists('Symfony\Bundle\FrameworkBundle\Controller\AbstractController')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/ExampleAbstractController.php');
		}

		yield from $this->gatherAssertTypes(__DIR__ . '/data/serializer.php');

		if (class_exists('Symfony\Component\HttpFoundation\InputBag')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/input_bag_from_request.php');
			yield from $this->gatherAssertTypes(__DIR__ . '/data/request_methods.php');
		}

		yield from $this->gatherAssertTypes(__DIR__ . '/data/denormalizer.php');

		$serializerVersion = InstalledVersions::getVersion('symfony/serializer');
		if ($serializerVersion !== null && version_compare($serializerVersion, '6.4.0.0', '<')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/normalizable_interface.php');
		} elseif ($serializerVersion !== null && version_compare($serializerVersion, '8.1.0.0', '<')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/normalizable_interface_array_object.php');
		}

		if (interface_exists('Symfony\Component\Security\Core\Authorization\Voter\VoterInterface')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/voter_interface.php');
		}

		$validatorVersion = InstalledVersions::getVersion('symfony/validator');
		if ($validatorVersion !== null && version_compare($validatorVersion, '7.1.0.0', '<')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/constraint.php');
		}

		yield from $this->gatherAssertTypes(__DIR__ . '/data/constraint_violation.php');

		yield from $this->gatherAssertTypes(__DIR__ . '/data/FormInterface_getErrors.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/cache.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/form_data_type.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/form_builder_iterator.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/form_view.php');

		$formConfig = new ReflectionClass(FormConfigInterface::class);
		if ($formConfig->hasMethod('getIsEmptyCallback') || strpos((string) $formConfig->getDocComment(), 'getIsEmptyCallback()') !== false) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/form_config_is_empty_callback.php');
		}

		// symfony/form documents @return void on the form type methods from 6.3
		$formVersion = InstalledVersions::getVersion('symfony/form');
		if ($formVersion !== null && version_compare($formVersion, '6.3.0.0', '>=')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/form_type_return_void.php');
		}

		if (interface_exists('Symfony\Component\Form\Flow\FormFlowTypeInterface')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/form_flow.php');
		}

		yield from $this->gatherAssertTypes(__DIR__ . '/data/extension/with-configuration/WithConfigurationExtension.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/extension/without-configuration/WithoutConfigurationExtension.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/extension/anonymous/AnonymousExtension.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/extension/ignore-implemented/IgnoreImplementedExtension.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/extension/multiple-types/MultipleTypes.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/extension/with-configuration-with-constructor/WithConfigurationWithConstructorExtension.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/extension/with-configuration-with-constructor-optional-params/WithConfigurationWithConstructorOptionalParamsExtension.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/extension/with-configuration-with-constructor-required-params/WithConfigurationWithConstructorRequiredParamsExtension.php');
	}

	/**
	 * @dataProvider dataFileAsserts
	 * @param mixed ...$args
	 */
	public function testFileAsserts(
		string $assertType,
		string $file,
		...$args
	): void
	{
		$this->assertFileAsserts($assertType, $file, ...$args);
	}

	public static function getAdditionalConfigFiles(): array
	{
		return [
			__DIR__ . '/../../../extension.neon',
			__DIR__ . '/extension-test.neon',
			'phar://' . __DIR__ . '/../../../vendor/phpstan/phpstan/phpstan.phar/conf/bleedingEdge.neon',
		];
	}

}
