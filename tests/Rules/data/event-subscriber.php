<?php declare(strict_types = 1);

namespace PHPStan\Rules\Symfony\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

trait ListenerTrait
{

	public function fromTrait(): void
	{
	}

}

class ParentListener
{

	public function inherited(): void
	{
	}

}

class ValidSubscriber extends ParentListener implements EventSubscriberInterface
{

	use ListenerTrait;

	public static function getSubscribedEvents(): array
	{
		return [
			'a' => 'handle',
			'b' => ['handle', 10],
			'c' => [['handle', 5], ['inherited']],
			'd' => 'fromTrait',
			'e' => 'staticHandler',
			'f' => 'HANDLE',
		];
	}

	public function handle(): void
	{
	}

	public static function staticHandler(): void
	{
	}

}

class InvalidSubscriber implements EventSubscriberInterface
{

	public const EVENT = 'const_event';

	public static function getSubscribedEvents(): array
	{
		return [
			'first_event' => 'nonExistentMethod',
			'second_event' => ['protectedHandler', 12],
			'third_event' => [['handle'], ['privateHandler', 3], ['missing', 1]],
			self::EVENT => 'constMissing',
		];
	}

	public function handle(): void
	{
	}

	protected function protectedHandler(): void
	{
	}

	private function privateHandler(): void
	{
	}

}

class FallbackSubscriber implements EventSubscriberInterface
{

	public static function getSubscribedEvents(): array
	{
		$events = ['fallback_event' => 'missingFallback'];

		return $events;
	}

}

class MagicCallSubscriber implements EventSubscriberInterface
{

	public static function getSubscribedEvents(): array
	{
		return ['a' => 'anything'];
	}

	public function __call(string $name, array $arguments)
	{
	}

}

abstract class AbstractSubscriber implements EventSubscriberInterface
{

	public static function getSubscribedEvents(): array
	{
		return [
			'a' => 'definedInSubclass',
			'b' => 'abstractPrivate',
		];
	}

	private function abstractPrivate(): void
	{
	}

}

class NotASubscriber
{

	public static function getSubscribedEvents(): array
	{
		return ['a' => 'missing'];
	}

}
