<?php declare(strict_types = 1);

namespace FormFlowReturnType;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Flow\Type\FormFlowType;
use Symfony\Component\Form\FormFactoryInterface;
use function PHPStan\Testing\assertType;

class DataClass
{

}

/**
 * @extends AbstractType<DataClass>
 */
class DataClassType extends AbstractType
{

}

function doFormFactory(FormFactoryInterface $formFactory): void
{
	assertType('Symfony\Component\Form\Flow\FormFlowInterface', $formFactory->create(FormFlowType::class));
	assertType('Symfony\Component\Form\Flow\FormFlowInterface', $formFactory->createNamed('flow', FormFlowType::class));
	assertType('Symfony\Component\Form\Flow\FormFlowBuilderInterface', $formFactory->createBuilder(FormFlowType::class));
	assertType('Symfony\Component\Form\Flow\FormFlowBuilderInterface', $formFactory->createNamedBuilder('flow', FormFlowType::class));

	assertType('Symfony\Component\Form\FormInterface<FormFlowReturnType\DataClass>', $formFactory->create(DataClassType::class, new DataClass()));
	assertType('Symfony\Component\Form\FormInterface<FormFlowReturnType\DataClass|null>', $formFactory->createNamed('data', DataClassType::class));
	assertType('Symfony\Component\Form\FormBuilderInterface<FormFlowReturnType\DataClass>', $formFactory->createBuilder(DataClassType::class, new DataClass()));
	assertType('Symfony\Component\Form\FormBuilderInterface<FormFlowReturnType\DataClass|null>', $formFactory->createNamedBuilder('data', DataClassType::class));
}

class FormController extends AbstractController
{

	public function doSomething(): void
	{
		assertType('Symfony\Component\Form\Flow\FormFlowInterface', $this->createForm(FormFlowType::class));
		assertType('Symfony\Component\Form\FormInterface<FormFlowReturnType\DataClass>', $this->createForm(DataClassType::class, new DataClass()));
		assertType('Symfony\Component\Form\FormInterface<FormFlowReturnType\DataClass|null>', $this->createForm(DataClassType::class));
	}

}
