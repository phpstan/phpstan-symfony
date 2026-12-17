<?php declare(strict_types = 1);

namespace ConstraintViolationStub;

use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use function PHPStan\Testing\assertType;

function doFoo(ConstraintViolationInterface $violation, ConstraintViolationListInterface $violations): void
{
	assertType('Symfony\Component\Validator\Constraint|null', $violation->getConstraint());
	assertType('mixed', $violation->getCause());
	assertType('string', $violation->__toString());
	assertType('string', $violations->__toString());

	foreach ($violations as $key => $item) {
		assertType('int', $key);
		assertType('Symfony\Component\Validator\ConstraintViolationInterface', $item);
	}
}
