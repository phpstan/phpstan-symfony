<?php declare(strict_types = 1);

namespace PHPStan\Rules\Symfony;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use function interface_exists;

/**
 * @extends RuleTestCase<EventSubscriberMethodRule>
 */
final class EventSubscriberMethodRuleTest extends RuleTestCase
{

	protected function getRule(): Rule
	{
		return new EventSubscriberMethodRule();
	}

	public function testRule(): void
	{
		if (!interface_exists('Symfony\Component\EventDispatcher\EventSubscriberInterface')) {
			self::markTestSkipped('Symfony event-dispatcher is not installed.');
		}

		$this->analyse(
			[
				__DIR__ . '/../data/event-subscriber.php',
			],
			[
				[
					'Method PHPStan\Rules\Symfony\EventSubscriber\InvalidSubscriber::getSubscribedEvents() subscribes event "first_event" to non-existent method PHPStan\Rules\Symfony\EventSubscriber\InvalidSubscriber::nonExistentMethod().',
					60,
				],
				[
					'Method PHPStan\Rules\Symfony\EventSubscriber\InvalidSubscriber::getSubscribedEvents() subscribes event "second_event" to protected method PHPStan\Rules\Symfony\EventSubscriber\InvalidSubscriber::protectedHandler().',
					61,
				],
				[
					'Method PHPStan\Rules\Symfony\EventSubscriber\InvalidSubscriber::getSubscribedEvents() subscribes event "third_event" to non-existent method PHPStan\Rules\Symfony\EventSubscriber\InvalidSubscriber::missing().',
					62,
				],
				[
					'Method PHPStan\Rules\Symfony\EventSubscriber\InvalidSubscriber::getSubscribedEvents() subscribes event "third_event" to private method PHPStan\Rules\Symfony\EventSubscriber\InvalidSubscriber::privateHandler().',
					62,
				],
				[
					'Method PHPStan\Rules\Symfony\EventSubscriber\InvalidSubscriber::getSubscribedEvents() subscribes event "const_event" to non-existent method PHPStan\Rules\Symfony\EventSubscriber\InvalidSubscriber::constMissing().',
					63,
				],
				[
					'Method PHPStan\Rules\Symfony\EventSubscriber\FallbackSubscriber::getSubscribedEvents() subscribes event "fallback_event" to non-existent method PHPStan\Rules\Symfony\EventSubscriber\FallbackSubscriber::missingFallback().',
					88,
				],
				[
					'Method PHPStan\Rules\Symfony\EventSubscriber\AbstractSubscriber::getSubscribedEvents() subscribes event "b" to private method PHPStan\Rules\Symfony\EventSubscriber\AbstractSubscriber::abstractPrivate().',
					114,
				],
			],
		);
	}

}
