<?php declare(strict_types = 1);

namespace NormalizableInterfaceStub;

use Symfony\Component\Serializer\Normalizer\NormalizableInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use function PHPStan\Testing\assertType;

function doFoo(NormalizableInterface $normalizable, NormalizerInterface $normalizer): void
{
	assertType('array<mixed>|bool|float|int|string', $normalizable->normalize($normalizer));
}
