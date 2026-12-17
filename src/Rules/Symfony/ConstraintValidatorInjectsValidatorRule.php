<?php declare(strict_types = 1);

namespace PHPStan\Rules\Symfony;

use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassMethodNode;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Symfony\RequiredAutowiringExtension;
use PHPStan\Type\ObjectType;
use PHPStan\Type\TypeCombinator;
use function in_array;
use function is_string;
use function sprintf;
use function strtolower;

/**
 * @implements Rule<InClassMethodNode>
 */
final class ConstraintValidatorInjectsValidatorRule implements Rule
{

	private RequiredAutowiringExtension $requiredAutowiringExtension;

	public function __construct(RequiredAutowiringExtension $requiredAutowiringExtension)
	{
		$this->requiredAutowiringExtension = $requiredAutowiringExtension;
	}

	public function getNodeType(): string
	{
		return InClassMethodNode::class;
	}

	public function processNode(Node $node, Scope $scope): array
	{
		$classReflection = $node->getClassReflection();
		if (!$classReflection->implementsInterface('Symfony\Component\Validator\ConstraintValidatorInterface')) {
			return [];
		}

		$methodReflection = $node->getMethodReflection();
		$methodName = $methodReflection->getName();
		if (
			strtolower($methodName) !== '__construct'
			&& !in_array($methodName, $this->requiredAutowiringExtension->getAdditionalConstructors($classReflection), true)
		) {
			return [];
		}

		$validatorType = new ObjectType('Symfony\Component\Validator\Validator\ValidatorInterface');
		$errors = [];
		foreach ($node->getOriginalNode()->getParams() as $param) {
			if (!$param->var instanceof Node\Expr\Variable || !is_string($param->var->name)) {
				continue;
			}

			$paramType = $scope->getFunctionType($param->type, false, false);
			if (!$validatorType->isSuperTypeOf(TypeCombinator::removeNull($paramType))->yes()) {
				continue;
			}

			$errors[] = RuleErrorBuilder::message(sprintf(
				'Constraint validator %s must not inject Symfony\Component\Validator\Validator\ValidatorInterface in parameter $%s of %s(). Use $this->context->getValidator() instead.',
				$classReflection->getDisplayName(),
				$param->var->name,
				$methodName,
			))
				->line($param->getStartLine())
				->identifier('symfonyValidator.validatorInjection')
				->tip('The main validator shares its execution context with all constraint validators, so starting a nested validation from an injected validator breaks the validation in progress.')
				->build();
		}

		return $errors;
	}

}
