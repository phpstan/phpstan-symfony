<?php declare(strict_types = 1);

namespace RequestMethodsStub;

use Symfony\Component\HttpFoundation\Request;
use function PHPStan\Testing\assertType;

function doFoo(Request $request): void
{
	assertType('array<string>', Request::getTrustedProxies());
	assertType('array<string>', Request::getTrustedHosts());
	assertType('array<string>', Request::getMimeTypes('json'));
	assertType('array<string>', $request->getLanguages());
	assertType('array<string>', $request->getCharsets());
	assertType('array<string>', $request->getEncodings());
	assertType('array<string>', $request->getAcceptableContentTypes());
}
