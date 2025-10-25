<?php

namespace JwtAuth\Claims;

use JwtAuth\Contracts\ClaimsProviderInterface;

class DefaultClaimsProvider implements ClaimsProviderInterface
{
    public function __construct(
        private string $issuer,
        private string $audience,
        private int $ttl
    ) {}

    public function getDefaultClaims(): array
    {
        $now = time();

        return [
            'iss' => $this->issuer,
            'aud' => $this->audience,
            'iat' => $now,
            'exp' => $now + $this->ttl,
        ];
    }
}
