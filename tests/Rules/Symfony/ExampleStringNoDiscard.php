<?php declare(strict_types = 1);

namespace PHPStan\Rules\Symfony;

use NoDiscard;
use RuntimeException;
use Symfony\Component\String\AbstractUnicodeString;
use Symfony\Component\String\Slugger\AsciiSlugger;
use Symfony\Component\String\Slugger\SluggerInterface;

final class ExampleStringNoDiscard implements SluggerInterface
{

	#[NoDiscard]
	public function slug(string $string, string $separator = '-', ?string $locale = null): AbstractUnicodeString
	{
		throw new RuntimeException('Not implemented');
	}

	/**
	 * @param ExampleStringNoDiscard|AsciiSlugger $maybeNoDiscard
	 */
	public function test(self $noDiscard, $maybeNoDiscard): void
	{
		// mustUseReturnValue() is "yes": use to PHPStan's own #[\NoDiscard] check
		$noDiscard->slug('foo');

		// mustUseReturnValue() is "maybe": only one union member has #[\NoDiscard], error reported by this rule
		$maybeNoDiscard->slug('foo');
	}

}
