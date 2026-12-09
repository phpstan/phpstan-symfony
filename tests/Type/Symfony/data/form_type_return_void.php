<?php declare(strict_types = 1);

namespace FormTypeReturnVoid;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormTypeExtensionInterface;
use Symfony\Component\Form\FormTypeInterface;
use Symfony\Component\Form\FormView;
use function PHPStan\Testing\assertType;

/**
 * @extends AbstractType<int>
 */
class TypeWithoutReturnType extends AbstractType
{

	public function buildForm(FormBuilderInterface $builder, array $options)
	{
	}

}

/**
 * @param FormTypeInterface<int> $formType
 * @param FormTypeExtensionInterface<int> $formTypeExtension
 * @param FormBuilderInterface<int|null> $builder
 * @param FormInterface<int> $form
 */
function doFoo(
	FormTypeInterface $formType,
	FormTypeExtensionInterface $formTypeExtension,
	AbstractType $abstractType,
	TypeWithoutReturnType $typeWithoutReturnType,
	FormBuilderInterface $builder,
	FormView $view,
	FormInterface $form
): void
{
	assertType('null', $formType->buildForm($builder, []));
	assertType('null', $formType->buildView($view, $form, []));
	assertType('null', $formType->finishView($view, $form, []));
	assertType('null', $formTypeExtension->buildForm($builder, []));
	assertType('null', $formTypeExtension->buildView($view, $form, []));
	assertType('null', $formTypeExtension->finishView($view, $form, []));
	assertType('null', $abstractType->buildForm($builder, []));
	assertType('null', $abstractType->buildView($view, $form, []));
	assertType('null', $abstractType->finishView($view, $form, []));
	assertType('null', $typeWithoutReturnType->buildForm($builder, []));
}
