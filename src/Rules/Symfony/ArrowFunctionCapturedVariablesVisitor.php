<?php declare(strict_types = 1);

namespace PHPStan\Rules\Symfony;

use PhpParser\Node;
use PhpParser\Node\Expr\ArrowFunction;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\Variable;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor;
use PhpParser\NodeVisitorAbstract;
use function in_array;
use function is_string;

/**
 * Collects the variables implicitly captured by an arrow function,
 * including the ones needed by nested closures and arrow functions.
 */
final class ArrowFunctionCapturedVariablesVisitor extends NodeVisitorAbstract
{

	/** @var list<string> */
	private array $excludedNames;

	/** @var array<string, Variable> */
	private array $variables;

	/**
	 * @param list<string> $excludedNames
	 * @param array<string, Variable> $variables
	 */
	private function __construct(array $excludedNames, array &$variables)
	{
		$this->excludedNames = $excludedNames;
		$this->variables = &$variables;
	}

	/**
	 * @return array<string, Variable>
	 */
	public static function collect(ArrowFunction $arrowFunction): array
	{
		$variables = [];
		self::collectInto($arrowFunction, [], $variables);

		return $variables;
	}

	/**
	 * @param list<string> $excludedNames
	 * @param array<string, Variable> $variables
	 */
	private static function collectInto(ArrowFunction $arrowFunction, array $excludedNames, array &$variables): void
	{
		foreach ($arrowFunction->params as $param) {
			if (!$param->var instanceof Variable || !is_string($param->var->name)) {
				continue;
			}

			$excludedNames[] = $param->var->name;
		}

		$traverser = new NodeTraverser();
		$traverser->addVisitor(new self($excludedNames, $variables));
		$traverser->traverse([$arrowFunction->expr]);
	}

	/**
	 * @return NodeVisitor::DONT_TRAVERSE_CHILDREN|null
	 */
	public function enterNode(Node $node)
	{
		if ($node instanceof Variable) {
			$this->addVariable($node);

			return null;
		}

		if ($node instanceof Closure) {
			// Only the variables imported by the closure are needed from the outer scope.
			foreach ($node->uses as $use) {
				$this->addVariable($use->var);
			}

			return NodeVisitor::DONT_TRAVERSE_CHILDREN;
		}

		if ($node instanceof ArrowFunction) {
			self::collectInto($node, $this->excludedNames, $this->variables);

			return NodeVisitor::DONT_TRAVERSE_CHILDREN;
		}

		if ($node instanceof Node\Stmt\ClassLike) {
			return NodeVisitor::DONT_TRAVERSE_CHILDREN;
		}

		return null;
	}

	private function addVariable(Variable $variable): void
	{
		if (!is_string($variable->name) || $variable->name === 'this') {
			return;
		}

		if (in_array($variable->name, $this->excludedNames, true) || isset($this->variables[$variable->name])) {
			return;
		}

		$this->variables[$variable->name] = $variable;
	}

}
