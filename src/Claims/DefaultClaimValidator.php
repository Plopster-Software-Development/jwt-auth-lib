<?php

namespace JwtAuth\Claims;

use JwtAuth\Contracts\ClaimValidatorInterface;
use JwtAuth\Exceptions\ExpiredTokenException;
use JwtAuth\Exceptions\InvalidTokenException;

class DefaultClaimValidator implements ClaimValidatorInterface
{
    public function __construct(
        private string $expectedIssuer,
        private string $expectedAudience
    ) {}

    public function validate(array $claims): void
    {
        $now = time();

        if (!isset($claims['exp']) || $claims['exp'] < $now) {
            throw new ExpiredTokenException('Token expired.');
        }

        if (isset($claims['iss']) && $claims['iss'] !== $this->expectedIssuer) {
            throw new InvalidTokenException('Invalid issuer.');
        }

        if (isset($claims['aud']) && $claims['aud'] !== $this->expectedAudience) {
            throw new InvalidTokenException('Invalid audience.');
        }
    }
}
