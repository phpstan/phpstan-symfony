<?php declare(strict_types = 1);

namespace PHPStan\Rules\Symfony;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\ArrowFunction;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\Variable;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ExtendedParameterReflection;
use PHPStan\Reflection\FunctionReflection;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Symfony\CallArgumentClosureVisitor;
use PHPStan\Type\ObjectType;
use PHPStan\Type\TypeUtils;
use PHPStan\Type\VerbosityLevel;
use function count;
use function is_string;
use function sprintf;

/**
 * Reports closures capturing the Options object passed to OptionsResolver lazy defaults and normalizers.
 *
 * Reading options from a closure invoked later bypasses the cycle detection of the OptionsResolver.
 *
 * @implements Rule<Expr>
 */
final class OptionsResolverCapturedOptionsRule implements Rule
{

	private const OPTIONS_CLASS = 'Symfony\Component\OptionsResolver\Options';
	private const OPTIONS_RESOLVER_CLASS = 'Symfony\Component\OptionsResolver\OptionsResolver';

	public function getNodeType(): string
	{
		return Expr::class;
	}

	public function processNode(Node $node, Scope $scope): array
	{
		if (!$node instanceof Closure && !$node instanceof ArrowFunction) {
			return [];
		}

		if ($this->isImmediatelyInvoked($node, $scope)) {
			return [];
		}

		$optionsType = new ObjectType(self::OPTIONS_CLASS);
		$optionsResolverType = new ObjectType(self::OPTIONS_RESOLVER_CLASS);

		$errors = [];
		foreach ($this->getCapturedVariables($node) as $name => $variable) {
			if ($scope->hasVariableType($name)->no()) {
				continue;
			}

			$type = $scope->getType($variable);
			if (!$optionsType->isSuperTypeOf($type)->yes() || $optionsResolverType->isSuperTypeOf($type)->yes()) {
				continue;
			}

			$errors[] = RuleErrorBuilder::message(sprintf(
				'Variable $%s of type %s must not be captured by a closure, as reading options lazily bypasses the OptionsResolver cycle detection.',
				$name,
				$type->describe(VerbosityLevel::typeOnly()),
			))
				->line($variable->getStartLine())
				->tip('Read the needed options before defining the closure and capture the resolved values instead.')
				->identifier('symfonyOptionsResolver.optionsCaptured')
				->build();
		}

		return $errors;
	}

	/**
	 * @param Closure|ArrowFunction $node
	 */
	private function isImmediatelyInvoked(Expr $node, Scope $scope): bool
	{
		if ($node->getAttribute(CallArgumentClosureVisitor::IMMEDIATELY_INVOKED_ATTRIBUTE_NAME) === true) {
			return true;
		}

		if ($node->getAttribute(CallArgumentClosureVisitor::CALL_ARGUMENT_ATTRIBUTE_NAME) !== true) {
			return false;
		}

		// The scope of a closure passed as argument knows the parameter receiving it.
		$callStack = $scope->getFunctionCallStackWithParameters();
		if (count($callStack) === 0) {
			return false;
		}

		[$callee, $parameter] = $callStack[count($callStack) - 1];
		if ($parameter === null) {
			return false;
		}

		// Same logic as PHPStan's NodeScopeResolver::callCallbackImmediately()
		if ($parameter instanceof ExtendedParameterReflection) {
			$isImmediatelyInvoked = $parameter->isImmediatelyInvokedCallable();
			if ($isImmediatelyInvoked->yes()) {
				return true;
			}

			if ($isImmediatelyInvoked->no()) {
				return false;
			}
		}

		return $callee instanceof FunctionReflection && TypeUtils::findCallableType($parameter->getType()) !== null;
	}

	/**
	 * @param Closure|ArrowFunction $node
	 * @return array<string, Variable>
	 */
	private function getCapturedVariables(Expr $node): array
	{
		$variables = [];

		if ($node instanceof Closure) {
			foreach ($node->uses as $use) {
				if (!is_string($use->var->name)) {
					continue;
				}

				$variables[$use->var->name] = $use->var;
			}

			return $variables;
		}

		return ArrowFunctionCapturedVariablesVisitor::collect($node);
	}

}
