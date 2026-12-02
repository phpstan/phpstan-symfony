<?php declare(strict_types = 1);

namespace OptionsResolverCapturedOptions;

use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;
use function array_map;
use function rand;

final class Example
{

	public function configureOptions(OptionsResolver $resolver): void
	{
		$resolver->setDefault('closure_use', function (Options $options) {
			return function () use ($options) {
				return $options['a'];
			};
		});

		$resolver->setDefault('arrow_function', function (Options $options) {
			return fn () => $options['a'];
		});

		$resolver->setDefault('by_reference', function (Options $options) {
			return function () use (&$options) {
				return $options['a'];
			};
		});

		$resolver->setNormalizer('normalizer', fn (Options $options, $value) => fn () => $options['a'] . $value);

		$resolver->setDefault('delayed_method_parameter', function (Options $options) {
			return $this->delayed(fn () => $options['a']);
		});

		$resolver->setDefault('nested_arrow_functions', fn (Options $options) => fn () => fn () => $options['a']);

		$resolver->setDefault('arrow_function_wrapping_immediately_invoked_callback', function (Options $options) {
			return fn (array $keys) => array_map(fn ($key) => $options[$key], $keys);
		});

		$resolver->setDefault('nested_in_argument', function (Options $options) {
			return array_map('strval', [fn () => $options['a']]);
		});

		$resolver->setDefault('maybe_defined', function (Options $options) {
			if (rand(0, 1) === 1) {
				$maybeOptions = $options;
			}

			return function () use ($maybeOptions) {
				return $maybeOptions['a'];
			};
		});

		$resolver->setDefault('explicitly_later_invoked', function (Options $options) {
			return explicitlyDelayed(fn () => $options['a']);
		});

		// No errors below

		$resolver->setDefault('resolved_value', function (Options $options) {
			$a = $options['a'];

			return fn () => $a;
		});

		$resolver->setDefault('nested', function (OptionsResolver $nestedResolver) {
			return fn () => $nestedResolver;
		});

		$resolver->setDefault('array_map', function (Options $options) {
			return array_map(fn ($key) => $options[$key], ['a', 'b']);
		});

		$resolver->setDefault('array_map_closure', function (Options $options) {
			return array_map(function ($key) use ($options) {
				return $options[$key];
			}, ['a', 'b']);
		});

		$resolver->setDefault('immediately_invoked_closure', function (Options $options) {
			return (function () use ($options) {
				return $options['a'];
			})();
		});

		$resolver->setDefault('immediately_invoked_arrow_function', function (Options $options) {
			return (fn () => $options['a'])();
		});

		$resolver->setDefault('immediate_method_parameter', function (Options $options) {
			return $this->immediate(fn () => $options['a']);
		});

		$resolver->setDefault('maybe_immediately_invoked_function', function (Options $options) {
			return callWithoutAnnotation(fn () => $options['a']);
		});

		$resolver->setDefault('shadowing_parameter', function (Options $options) {
			return fn (string $options) => $options;
		});
	}

	/**
	 * @param callable(): mixed $callback
	 */
	private function delayed(callable $callback): callable
	{
		return $callback;
	}

	/**
	 * @param-immediately-invoked-callable $callback
	 * @param callable(): mixed $callback
	 * @return mixed
	 */
	private function immediate(callable $callback)
	{
		return $callback();
	}

}

/**
 * @param callable(): mixed $callback
 * @return mixed
 */
function callWithoutAnnotation(callable $callback)
{
	return $callback();
}

/**
 * @param-later-invoked-callable $callback
 * @param callable(): mixed $callback
 */
function explicitlyDelayed(callable $callback): callable
{
	return $callback;
}
