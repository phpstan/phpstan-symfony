<?php declare(strict_types = 1);

namespace PHPStan\Rules\Symfony;

use ArrayObject;
use Symfony\Component\String\ByteString;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\String\UnicodeString;

final class ExampleString
{

	public function test(UnicodeString $unicode, ByteString $byte, SluggerInterface $slugger): void
	{
		$unicode->lower();
		$byte->lower();
		$unicode->append('suffix');
		$unicode->lower()->trim();
		UnicodeString::fromCodePoints(65);
		$slugger->slug('foo');

		$unicode = $unicode->lower();
		$byte = $byte->trim();

		$unicode->toString();
		$unicode->length();
		$unicode->split('');
		$unicode->startsWith('foo');

		(new ArrayObject())->count();
	}

}
