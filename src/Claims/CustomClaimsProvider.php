<?php

namespace JwtAuth\Claims;

use JwtAuth\Contracts\ClaimsProviderInterface;

class CustomClaimsProvider implements ClaimsProviderInterface
{
    public function __construct(
        private array $customClaims = []
    ) {}

    public function getDefaultClaims(): array
    {
        return $this->customClaims;
    }
}
