<?php

namespace JwtAuth\Services;

use JwtAuth\Config\JwtConfig;
use JwtAuth\Contracts\KeyProviderInterface;
use JwtAuth\Contracts\ClaimsProviderInterface;
use JwtAuth\Contracts\TokenGeneratorInterface;
use JwtAuth\Core\TokenPayload;

class TokenRefresher
{
    public function __construct(
        private JwtConfig $config,
        private TokenGeneratorInterface $generator,
        private KeyProviderInterface $keyProvider,
        private ClaimsProviderInterface $claimsProvider
    ) {}

    /**
     * Refresh a token payload (e.g., issue new exp, iat).
     */
    public function refresh(TokenPayload $payload, array $extraClaims = []): string
    {
        $claims = array_merge(
            $payload->toArray(),
            $this->claimsProvider->getDefaultClaims(),
            $extraClaims
        );

        unset($claims['iat']);
        unset($claims['exp']);

        $claims['iat'] = time();
        $claims['exp'] = time() + $this->config->ttl;

        return $this->generator->generate($claims);
    }
}
