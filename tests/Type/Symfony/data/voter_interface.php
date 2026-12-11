<?php declare(strict_types = 1);

namespace VoterInterfaceStub;

use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\VoterInterface;
use function PHPStan\Testing\assertType;

function doFoo(VoterInterface $voter, TokenInterface $token): void
{
	assertType('-1|0|1', $voter->vote($token, null, ['ROLE_USER']));
}
