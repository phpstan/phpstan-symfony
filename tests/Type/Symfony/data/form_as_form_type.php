<?php // lint >= 8.0

namespace Symfony\Component\Form\Attribute {

	use Attribute;

	#[Attribute(Attribute::TARGET_CLASS)]
	class AsFormType
	{

	}

}

namespace FormAsFormType {

	use Attribute;
	use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
	use Symfony\Component\Form\AbstractType;
	use Symfony\Component\Form\Attribute\AsFormType;
	use Symfony\Component\Form\FormFactory;
	use Symfony\Component\Form\FormFactoryInterface;
	use Symfony\Component\Form\FormTypeInterface;
	use function PHPStan\Testing\assertType;

	class Data
	{

	}

	/**
	 * @extends AbstractType<Data>
	 */
	class DataType extends AbstractType
	{

	}

	#[AsFormType]
	final class ContactDto
	{

	}

	#[AsFormType]
	class OpenDto
	{

	}

	class ChildOfOpenDto extends OpenDto
	{

	}

	#[Attribute(Attribute::TARGET_CLASS)]
	class CustomAsFormType extends AsFormType
	{

	}

	#[CustomAsFormType]
	final class CustomAttributeDto
	{

	}

	#[Attribute(Attribute::TARGET_CLASS)]
	class OtherAttribute
	{

	}

	#[OtherAttribute]
	final class OtherAttributeDto
	{

	}

	#[UnknownAttribute]
	final class UnknownAttributeDto
	{

	}

	class NotAFormType
	{

	}

	interface OtherFactory
	{

		/**
		 * @param class-string<FormTypeInterface<mixed>> $type
		 */
		public function create(string $type): string;

	}

	class FormFactoryAwareClass
	{

		/**
		 * @param class-string<OpenDto> $openDtoClass
		 */
		public function doFoo(
			FormFactoryInterface $formFactory,
			FormFactory $concreteFormFactory,
			OtherFactory $otherFactory,
			string $openDtoClass,
			?ContactDto $nullableDto,
			object $object,
			mixed $mixed,
			bool $bool
		): void
		{
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\ContactDto|null>', $formFactory->create(ContactDto::class));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\ContactDto|null>', $formFactory->create(ContactDto::class, null));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\ContactDto>', $formFactory->create(ContactDto::class, new ContactDto()));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\ContactDto|null>', $formFactory->create(ContactDto::class, $nullableDto));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\ContactDto>', $formFactory->create(ContactDto::class, $object));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\ContactDto|null>', $formFactory->create(ContactDto::class, $mixed));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\ContactDto|null>', $formFactory->create(type: ContactDto::class));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\ContactDto>', $formFactory->create(data: new ContactDto(), type: ContactDto::class));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\ContactDto|null>', $formFactory->createNamed('name', ContactDto::class));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\ContactDto>', $formFactory->createNamed('name', ContactDto::class, new ContactDto()));
			assertType('Symfony\Component\Form\FormBuilderInterface<FormAsFormType\ContactDto|null>', $formFactory->createBuilder(ContactDto::class));
			assertType('Symfony\Component\Form\FormBuilderInterface<FormAsFormType\ContactDto>', $formFactory->createBuilder(ContactDto::class, new ContactDto()));
			assertType('Symfony\Component\Form\FormBuilderInterface<FormAsFormType\ContactDto|null>', $formFactory->createNamedBuilder('name', ContactDto::class));
			assertType('Symfony\Component\Form\FormBuilderInterface<FormAsFormType\ContactDto>', $formFactory->createNamedBuilder('name', ContactDto::class, new ContactDto()));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\ContactDto|null>', $concreteFormFactory->create(ContactDto::class));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\OpenDto|null>', $formFactory->create(OpenDto::class));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\OpenDto>', $formFactory->create(OpenDto::class, new ChildOfOpenDto()));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\OpenDto|null>', $formFactory->create($openDtoClass));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\ContactDto|FormAsFormType\OpenDto|null>', $formFactory->create($bool ? ContactDto::class : OpenDto::class));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\CustomAttributeDto|null>', $formFactory->create(CustomAttributeDto::class));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\Data|null>', $formFactory->create(DataType::class));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\Data>', $formFactory->create(DataType::class, new Data()));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\ContactDto>', $formFactory->create(ContactDto::class, new Data()));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\ContactDto|null>', $formFactory->create(ContactDto::class, null, 'options'));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\ContactDto|null>', $formFactory->createNamed([], ContactDto::class));
			assertType('Symfony\Component\Form\FormInterface<mixed>', $formFactory->create(ChildOfOpenDto::class));
			assertType('Symfony\Component\Form\FormInterface<mixed>', $formFactory->create(OtherAttributeDto::class));
			assertType('Symfony\Component\Form\FormInterface<mixed>', $formFactory->create(UnknownAttributeDto::class));
			assertType('Symfony\Component\Form\FormInterface<mixed>', $formFactory->create(NotAFormType::class));
			assertType('Symfony\Component\Form\FormInterface<mixed>', $formFactory->create($bool ? ContactDto::class : NotAFormType::class));
			assertType('string', $otherFactory->create(ContactDto::class));
		}

	}

	class FormController extends AbstractController
	{

		public function doFoo(): void
		{
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\ContactDto|null>', $this->createForm(ContactDto::class));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\ContactDto>', $this->createForm(ContactDto::class, new ContactDto()));
			assertType('Symfony\Component\Form\FormInterface<FormAsFormType\Data|null>', $this->createForm(DataType::class));
			assertType('Symfony\Component\Form\FormInterface<mixed>', $this->createForm(NotAFormType::class));
		}

		public function doBar(FormFactoryInterface $formFactory, ?ContactDto $nullableDto): void
		{
			$formFactory->create(ContactDto::class, $nullableDto)->getData()->undefinedMethod();
		}

	}

}
