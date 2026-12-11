<?php declare(strict_types = 1);

namespace FormViewStub;

use Symfony\Component\Form\FormView;
use function PHPStan\Testing\assertType;

function doFoo(FormView $view): void
{
	foreach ($view as $name => $child) {
		assertType('int|string', $name);
		assertType('Symfony\Component\Form\FormView', $child);
	}

	assertType('ArrayIterator<int|string, Symfony\Component\Form\FormView>', $view->getIterator());
	assertType('int<0, max>', count($view));
}
