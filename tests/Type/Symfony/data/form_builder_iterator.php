<?php declare(strict_types = 1);

namespace FormBuilderIterator;

use Symfony\Component\Form\FormBuilderInterface;
use function PHPStan\Testing\assertType;

/**
 * @param FormBuilderInterface<int> $builder
 */
function doFoo(FormBuilderInterface $builder): void
{
	foreach ($builder as $name => $child) {
		assertType('string', $name);
		assertType('Symfony\Component\Form\FormBuilderInterface<mixed>', $child);
	}
}
