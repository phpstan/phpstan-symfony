<?php // lint >= 8.0

namespace ConstraintValidatorInjectionPhp8;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Contracts\Service\Attribute\Required;

class PromotedInjection extends ConstraintValidator
{

	public function __construct(private ValidatorInterface $validator)
	{
	}

	public function validate($value, Constraint $constraint): void
	{
	}

}

class RequiredAttributeInjection extends ConstraintValidator
{

	#[Required]
	public function setValidator(ValidatorInterface $validator): void
	{
	}

	public function validate($value, Constraint $constraint): void
	{
	}

}
