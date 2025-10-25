<?php

namespace JwtAuth\Services;

use Firebase\JWT\JWT;
use JwtAuth\Config\JwtConfig;
use JwtAuth\Contracts\ClaimsProviderInterface;
use JwtAuth\Contracts\KeyProviderInterface;
use JwtAuth\Contracts\TokenGeneratorInterface;

class TokenGenerator implements TokenGeneratorInterface
{
    public function __construct(
        private JwtConfig $config,
        private ClaimsProviderInterface $claimsProvider,
        private KeyProviderInterface $keyProvider
    ) {}

    public function generate(array $extraClaims = []): string
    {
        $claims = array_merge(
            $this->claimsProvider->getDefaultClaims(),
            $extraClaims
        );

        $privateKey = $this->keyProvider->getPrivateKey();

        return JWT::encode(
            $claims,
            $privateKey,
            $this->config->algorithm
        );
    }
}
