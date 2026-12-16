<?php // lint >= 8.0

namespace Symfony\Component\HttpKernel\Attribute
{

	use Symfony\Component\ExpressionLanguage\Expression;
	use Symfony\Component\HttpFoundation\Request;

	#[\Attribute(\Attribute::IS_REPEATABLE | \Attribute::TARGET_CLASS | \Attribute::TARGET_METHOD | \Attribute::TARGET_FUNCTION)]
	class Cache
	{

		/**
		 * @param \DateTimeInterface|string|Expression|\Closure(array<string, mixed>, Request, ?object):\DateTimeInterface|null $lastModified
		 * @param string|Expression|\Closure(array<string, mixed>, Request, ?object):string|null $etag
		 * @param bool|string|Expression|\Closure(array<string, mixed>, Request, ?object):bool $if
		 */
		public function __construct(
			?string $expires = null,
			int|string|null $maxage = null,
			int|string|null $smaxage = null,
			?bool $public = null,
			bool $mustRevalidate = false,
			array $vary = [],
			\DateTimeInterface|string|Expression|\Closure|null $lastModified = null,
			string|Expression|\Closure|null $etag = null,
			int|string|null $maxStale = null,
			int|string|null $staleWhileRevalidate = null,
			int|string|null $staleIfError = null,
			?bool $noStore = null,
			bool|string|Expression|\Closure $if = true,
			string|array $target = [],
		)
		{
		}

	}

	#[\Attribute(\Attribute::IS_REPEATABLE | \Attribute::TARGET_CLASS | \Attribute::TARGET_METHOD | \Attribute::TARGET_FUNCTION)]
	class Lock
	{

		public function __construct(
			string|Expression|\Closure $key,
			string $factory = 'default',
			?float $ttl = 30.0,
			bool $blocking = false,
			array|string $methods = [],
			bool $read = false,
		)
		{
		}

	}

	#[\Attribute(\Attribute::TARGET_PARAMETER)]
	class MapQueryString
	{

	}

	#[\Attribute(\Attribute::TARGET_PARAMETER)]
	class MapRequestPayload
	{

	}

	#[\Attribute(\Attribute::TARGET_PARAMETER)]
	class MapUploadedFile
	{

	}

	#[\Attribute(\Attribute::IS_REPEATABLE | \Attribute::TARGET_CLASS | \Attribute::TARGET_METHOD | \Attribute::TARGET_FUNCTION)]
	class RateLimit
	{

		public function __construct(
			string $limiter,
			string|Expression|\Closure|null $key = null,
			int $tokens = 1,
			array|string $methods = [],
			bool $exposeHeaders = false,
			bool|Expression|\Closure $if = true,
		)
		{
		}

	}

}

namespace Symfony\Component\Security\Http\Attribute
{

	use Symfony\Component\ExpressionLanguage\Expression;
	use Symfony\Component\HttpFoundation\Request;

	#[\Attribute(\Attribute::IS_REPEATABLE | \Attribute::TARGET_CLASS | \Attribute::TARGET_METHOD | \Attribute::TARGET_FUNCTION)]
	class IsCsrfTokenValid
	{

		/**
		 * @param string|Expression|\Closure(array<string,mixed>, Request, ?object):string $id
		 */
		public function __construct(
			string|Expression|\Closure $id,
			string $tokenKey = '_token',
			array|string $methods = [],
			int $tokenSource = 1,
		)
		{
		}

	}

	#[\Attribute(\Attribute::IS_REPEATABLE | \Attribute::TARGET_CLASS | \Attribute::TARGET_METHOD | \Attribute::TARGET_FUNCTION)]
	class IsGranted
	{

		/**
		 * @param string|Expression|\Closure(IsGrantedContext, mixed $subject):bool $attribute
		 * @param array|string|Expression|\Closure(array<string,mixed>, Request, ?object):mixed|null $subject
		 */
		public function __construct(
			string|Expression|\Closure $attribute,
			array|string|Expression|\Closure|null $subject = null,
			?string $message = null,
			?int $statusCode = null,
			?int $exceptionCode = null,
			array|string $methods = [],
		)
		{
		}

	}

}
