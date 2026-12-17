<?php declare(strict_types = 1);

namespace ConstraintValidatorInjection;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ConstructorInjection extends ConstraintValidator
{

	public function __construct(ValidatorInterface $validator)
	{
	}

	public function validate($value, Constraint $constraint): void
	{
	}

}

class NullableConstructorInjection extends ConstraintValidator
{

	public function __construct(?ValidatorInterface $validator = null)
	{
	}

	public function validate($value, Constraint $constraint): void
	{
	}

}

class RequiredAnnotationInjection extends ConstraintValidator
{

	/** @required */
	public function setValidator(ValidatorInterface $validator): void
	{
	}

	public function validate($value, Constraint $constraint): void
	{
	}

}

class NotRequiredMethod extends ConstraintValidator
{

	public function setValidator(ValidatorInterface $validator): void
	{
	}

	public function validate($value, Constraint $constraint): void
	{
	}

}

class OtherService extends ConstraintValidator
{

	public function __construct(\stdClass $service)
	{
	}

	public function validate($value, Constraint $constraint): void
	{
	}

}

class NotAConstraintValidator
{

	public function __construct(ValidatorInterface $validator)
	{
	}

}

class SubtypeInjection extends ConstraintValidator
{

	public function __construct(\Symfony\Component\Validator\Validator\RecursiveValidator $validator)
	{
	}

	public function validate($value, Constraint $constraint): void
	{
	}

}

class SupertypeParameter extends ConstraintValidator
{

	public function __construct(object $service)
	{
	}

	public function validate($value, Constraint $constraint): void
	{
	}

}
