<?php declare(strict_types = 1);

namespace PHPStan\Rules\Symfony;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt\Expression;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ParametersAcceptorSelector;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\Type;
use function sprintf;

/**
 * @implements Rule<Expression>
 */
final class UnusedStringMethodResultRule implements Rule
{

	private const ABSTRACT_STRING = 'Symfony\Component\String\AbstractString';

	private const SLUGGER_INTERFACE = 'Symfony\Component\String\Slugger\SluggerInterface';

	public function getNodeType(): string
	{
		return Expression::class;
	}

	public function processNode(Node $node, Scope $scope): array
	{
		$call = $node->expr;
		if (
			!$call instanceof MethodCall
			&& !$call instanceof NullsafeMethodCall
			&& !$call instanceof StaticCall
		) {
			return [];
		}

		if (!$call->name instanceof Identifier) {
			return [];
		}

		$calledOnType = $this->getCalledOnType($call, $scope);
		if (!$this->isStringComponent($calledOnType)) {
			return [];
		}

		$methodName = $call->name->name;
		$methodReflection = $scope->getMethodReflection($calledOnType, $methodName);
		if ($methodReflection === null) {
			return [];
		}

		// PHPStan already reports methods marked with #[\NoDiscard] (or equivalent).
		if ($methodReflection->mustUseReturnValue()->yes()) {
			return [];
		}

		$returnType = ParametersAcceptorSelector::selectFromArgs(
			$scope,
			$call->getArgs(),
			$methodReflection->getVariants(),
		)->getReturnType();

		if (!$this->returnsString($returnType)) {
			return [];
		}

		return [
			RuleErrorBuilder::message(sprintf(
				'Result of method "%s()" is unused. String objects are immutable, use the returned instance.',
				$methodName,
			))
				->identifier('symfony.string.unusedResult')
				->tip('Assign the returned value or chain the call.')
				->build(),
		];
	}

	/**
	 * @param MethodCall|NullsafeMethodCall|StaticCall $call
	 */
	private function getCalledOnType(Expr $call, Scope $scope): Type
	{
		if ($call instanceof StaticCall) {
			if ($call->class instanceof Name) {
				return $scope->resolveTypeByName($call->class);
			}

			return $scope->getType($call->class);
		}

		return $scope->getType($call->var);
	}

	private function isStringComponent(Type $type): bool
	{
		foreach ($type->getObjectClassReflections() as $classReflection) {
			if ($classReflection->is(self::ABSTRACT_STRING) || $classReflection->is(self::SLUGGER_INTERFACE)) {
				return true;
			}
		}

		return false;
	}

	private function returnsString(Type $type): bool
	{
		foreach ($type->getObjectClassReflections() as $classReflection) {
			if ($classReflection->is(self::ABSTRACT_STRING)) {
				return true;
			}
		}

		return false;
	}

}
