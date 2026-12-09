<?php declare(strict_types = 1);

namespace NormalizableInterfaceWithArrayObjectStub;

use Symfony\Component\Serializer\Normalizer\NormalizableInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use function PHPStan\Testing\assertType;

function doFoo(NormalizableInterface $normalizable, NormalizerInterface $normalizer): void
{
	assertType('array<mixed>|ArrayObject<(int|string), mixed>|bool|float|int|string|null', $normalizable->normalize($normalizer));
}
