<?php declare(strict_types = 1);

namespace ConstraintStub;

use Symfony\Component\Validator\Constraint;
use function PHPStan\Testing\assertType;

function doFoo(Constraint $constraint): void
{
	assertType('array<string>', $constraint->getRequiredOptions());
	assertType('array<string>|string', $constraint->getTargets());
}
