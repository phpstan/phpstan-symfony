<?php declare(strict_types = 1);

namespace PHPStan\Type\Symfony;

use PHPStan\Reflection\ParameterReflection;
use PHPStan\Reflection\PassedByReference;
use PHPStan\Type\Type;

final class ClosureParameter implements ParameterReflection
{

	private string $name;

	private Type $type;

	public function __construct(string $name, Type $type)
	{
		$this->name = $name;
		$this->type = $type;
	}

	public function getName(): string
	{
		return $this->name;
	}

	public function isOptional(): bool
	{
		return false;
	}

	public function getType(): Type
	{
		return $this->type;
	}

	public function passedByReference(): PassedByReference
	{
		return PassedByReference::createNo();
	}

	public function isVariadic(): bool
	{
		return false;
	}

	public function getDefaultValue(): ?Type
	{
		return null;
	}

}
