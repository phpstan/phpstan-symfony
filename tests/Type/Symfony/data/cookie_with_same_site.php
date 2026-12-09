<?php declare(strict_types = 1);

namespace CookieWithSameSite;

use Symfony\Component\HttpFoundation\Cookie;
use function PHPStan\Testing\assertType;

class MyCookie extends Cookie
{

}

function doFoo(MyCookie $cookie): void
{
	assertType('CookieWithSameSite\MyCookie', $cookie->withSameSite(Cookie::SAMESITE_LAX));
}
