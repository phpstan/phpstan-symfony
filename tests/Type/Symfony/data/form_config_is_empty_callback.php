<?php declare(strict_types = 1);

namespace FormConfigIsEmptyCallback;

use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormConfigBuilderInterface;
use Symfony\Component\Form\FormConfigInterface;
use function PHPStan\Testing\assertType;

/**
 * @param FormConfigInterface<int> $config
 * @param FormConfigBuilderInterface<int> $configBuilder
 * @param FormBuilderInterface<int> $builder
 */
function doFoo(FormConfigInterface $config, FormConfigBuilderInterface $configBuilder, FormBuilderInterface $builder): void
{
	assertType('(callable(): mixed)|null', $config->getIsEmptyCallback());
	assertType('(callable(): mixed)|null', $builder->getIsEmptyCallback());
	assertType('Symfony\Component\Form\FormConfigBuilderInterface<int>', $configBuilder->setIsEmptyCallback(null));
	assertType('Symfony\Component\Form\FormBuilderInterface<int>', $builder->setIsEmptyCallback(null));
	assertType('int', $config->getData());
}
