<?php declare(strict_types = 1);

namespace PHPStan\Rules\Symfony;

use PhpParser\Node;
use PhpParser\Node\Expr\Array_;
use PHPStan\Analyser\Scope;
use PHPStan\Node\MethodReturnStatementsNode;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\Constant\ConstantIntegerType;
use PHPStan\Type\Type;
use function array_values;
use function count;
use function sprintf;
use function strtolower;

/**
 * @implements Rule<MethodReturnStatementsNode>
 */
final class EventSubscriberMethodRule implements Rule
{

	public function getNodeType(): string
	{
		return MethodReturnStatementsNode::class;
	}

	public function processNode(Node $node, Scope $scope): array
	{
		if (strtolower($node->getMethodReflection()->getName()) !== 'getsubscribedevents') {
			return [];
		}

		$classReflection = $node->getClassReflection();
		if (!$classReflection->implementsInterface('Symfony\Component\EventDispatcher\EventSubscriberInterface')) {
			return [];
		}

		// with __call, any method name is callable
		if ($classReflection->hasNativeMethod('__call')) {
			return [];
		}

		$errors = [];
		foreach ($node->getReturnStatements() as $returnStatement) {
			$returnNode = $returnStatement->getReturnNode();
			if ($returnNode->expr === null) {
				continue;
			}

			$returnScope = $returnStatement->getScope();

			if ($returnNode->expr instanceof Array_) {
				foreach ($returnNode->expr->items as $item) {
					$eventName = null;
					if ($item->key !== null) {
						$constantStrings = $returnScope->getType($item->key)->getConstantStrings();
						if (count($constantStrings) === 1) {
							$eventName = $constantStrings[0]->getValue();
						}
					}

					foreach ($this->getMethodNames($returnScope->getType($item->value)) as $methodName) {
						$error = $this->checkMethod($node, $methodName, $eventName, $item->getStartLine());
						if ($error === null) {
							continue;
						}

						$errors[] = $error;
					}
				}

				continue;
			}

			$returnedType = $returnScope->getType($returnNode->expr);
			foreach ($returnedType->getConstantArrays() as $constantArray) {
				foreach ($constantArray->getKeyTypes() as $i => $keyType) {
					$constantStrings = $keyType->getConstantStrings();
					$eventName = count($constantStrings) === 1 ? $constantStrings[0]->getValue() : null;

					foreach ($this->getMethodNames($constantArray->getValueTypes()[$i]) as $methodName) {
						$error = $this->checkMethod($node, $methodName, $eventName, $returnNode->getStartLine());
						if ($error === null) {
							continue;
						}

						$errors[] = $error;
					}
				}
			}
		}

		return $errors;
	}

	/**
	 * @return list<string>
	 */
	private function getMethodNames(Type $type): array
	{
		$names = [];

		// 'methodName'
		foreach ($type->getConstantStrings() as $constantString) {
			$names[$constantString->getValue()] = $constantString->getValue();
		}

		foreach ($type->getConstantArrays() as $constantArray) {
			$valueTypes = $constantArray->getValueTypes();

			// ['methodName', $priority]
			$first = $constantArray->getOffsetValueType(new ConstantIntegerType(0));
			foreach ($first->getConstantStrings() as $constantString) {
				$names[$constantString->getValue()] = $constantString->getValue();
			}

			// [['methodName1', $priority], ['methodName2']]
			foreach ($valueTypes as $valueType) {
				foreach ($valueType->getConstantArrays() as $innerArray) {
					$innerFirst = $innerArray->getOffsetValueType(new ConstantIntegerType(0));
					foreach ($innerFirst->getConstantStrings() as $constantString) {
						$names[$constantString->getValue()] = $constantString->getValue();
					}
				}
			}
		}

		return array_values($names);
	}

	private function checkMethod(
		MethodReturnStatementsNode $node,
		string $methodName,
		?string $eventName,
		int $line
	): ?IdentifierRuleError
	{
		$classReflection = $node->getClassReflection();
		$className = $classReflection->getDisplayName();
		$subscription = $eventName !== null
			? sprintf('subscribes event "%s"', $eventName)
			: 'subscribes an event';

		if (!$classReflection->hasNativeMethod($methodName)) {
			if ($classReflection->isAbstract()) {
				return null;
			}

			return RuleErrorBuilder::message(sprintf(
				'Method %s::getSubscribedEvents() %s to non-existent method %s::%s().',
				$className,
				$subscription,
				$className,
				$methodName,
			))->line($line)->identifier('symfonyEventDispatcher.subscriberMethodNotFound')->build();
		}

		$method = $classReflection->getNativeMethod($methodName);
		if ($method->isPublic()) {
			return null;
		}

		return RuleErrorBuilder::message(sprintf(
			'Method %s::getSubscribedEvents() %s to %s method %s::%s().',
			$className,
			$subscription,
			$method->isPrivate() ? 'private' : 'protected',
			$className,
			$method->getName(),
		))->line($line)->identifier('symfonyEventDispatcher.subscriberMethodNotPublic')->build();
	}

}
