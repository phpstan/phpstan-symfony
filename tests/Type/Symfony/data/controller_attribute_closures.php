<?php // lint >= 8.5

declare(strict_types = 1);

namespace ControllerAttributeClosures;

use DateTimeImmutable;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\Cache;
use Symfony\Component\HttpKernel\Attribute\Lock;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\HttpKernel\Attribute\MapUploadedFile;
use Symfony\Component\HttpKernel\Attribute\RateLimit;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use function PHPStan\Testing\assertType;

#[RateLimit('class', key: static function (array $args): string {
	assertType('array', $args);
	return '';
})]
final class Controller
{

	#[RateLimit(
		'action',
		key: static function (array $args, Request $request, object $controller): string {
			assertType('array{date: DateTimeImmutable, count: int|null, tags: list<string>}', $args);
			assertType('Symfony\Component\HttpFoundation\Request', $request);
			assertType('ControllerAttributeClosures\Controller', $controller);
			return '';
		},
		if: static function (array $args): bool {
			assertType('array{date: DateTimeImmutable, count: int|null, tags: list<string>}', $args);
			return true;
		},
	)]
	#[Lock(static function (array $args): string {
		assertType('array{date: DateTimeImmutable, count: int|null, tags: list<string>}', $args);
		return '';
	})]
	#[Cache(
		lastModified: static function (array $args): DateTimeImmutable {
			assertType('array{date: DateTimeImmutable, count: int|null, tags: list<string>}', $args);
			return $args['date'];
		},
		etag: static function (array $args): string {
			assertType('array{date: DateTimeImmutable, count: int|null, tags: list<string>}', $args);
			return '';
		},
		if: static function (array $args): bool {
			assertType('array{date: DateTimeImmutable, count: int|null, tags: list<string>}', $args);
			return true;
		},
	)]
	#[IsGranted('ROLE_USER', static function (array $args): DateTimeImmutable {
		assertType('array{date: DateTimeImmutable, count: int|null, tags: list<string>}', $args);
		return $args['date'];
	})]
	#[IsCsrfTokenValid(static function (array $args): string {
		assertType('array{date: DateTimeImmutable, count: int|null, tags: list<string>}', $args);
		return '';
	})]
	#[PresetRateLimit(static function (array $args): string {
		assertType('array{date: DateTimeImmutable, count: int|null, tags: list<string>}', $args);
		return '';
	})]
	public function action(DateTimeImmutable $date, ?int $count = null, string ...$tags): void
	{
		new RateLimit('body', key: static function (array $args): string {
			assertType('array', $args);
			return '';
		});
	}

	#[RateLimit('payload', key: static function (array $args): string {
		assertType('array{payload: ControllerAttributeClosures\\Payload|Symfony\\Component\\HttpKernel\\Attribute\\MapRequestPayload, query: ControllerAttributeClosures\\Payload|ControllerAttributeClosures\\PresetQuery|null, id: int, files: list<ControllerAttributeClosures\\Payload|Symfony\\Component\\HttpKernel\\Attribute\\MapUploadedFile>}', $args);
		return '';
	})]
	public function payloadAction(
		#[MapRequestPayload] Payload $payload,
		#[PresetQuery] ?Payload $query,
		int $id,
		#[MapUploadedFile] Payload ...$files,
	): void
	{
	}

	#[RateLimit('static', key: static function (array $args, Request $request, ?object $controller): string {
		assertType('array{}', $args);
		assertType('null', $controller);
		return '';
	})]
	public static function staticAction(): void
	{
	}

}

#[\Attribute(\Attribute::TARGET_METHOD)]
final class PresetRateLimit extends RateLimit
{

	public function __construct(string|\Closure|null $key = null)
	{
		parent::__construct('preset', $key);
	}

}

#[\Attribute(\Attribute::TARGET_PARAMETER)]
final class PresetQuery extends MapQueryString
{

}

final class Payload
{

}

trait ActionTrait
{

	#[RateLimit('trait', key: static function (array $args, Request $request, object $controller): string {
		assertType('array{fromTrait: int}', $args);
		assertType('ControllerAttributeClosures\\TraitController', $controller);
		return '';
	})]
	public function action(int $fromTrait): void
	{
	}

}

final class TraitController
{

	use ActionTrait {
		action as traitAction;
	}

	public function action(string $fromClass): void
	{
	}

}
