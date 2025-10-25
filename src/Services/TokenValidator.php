<?php

namespace JwtAuth\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use JwtAuth\Config\JwtConfig;
use JwtAuth\Contracts\KeyProviderInterface;
use JwtAuth\Contracts\TokenPayloadInterface;
use JwtAuth\Contracts\TokenValidatorInterface;
use JwtAuth\Core\TokenPayload;
use JwtAuth\Exceptions\InvalidTokenException;

class TokenValidator implements TokenValidatorInterface
{
    public function __construct(
        private JwtConfig $config,
        private KeyProviderInterface $keyProvider,
        /** @var ClaimValidatorInterface[] */
        private array $claimValidators = []
    ) {}

    public function validate(string $jwt, string $payloadClass = TokenPayload::class): TokenPayloadInterface
    {
        try {
            $decoded = JWT::decode(
                $jwt,
                new Key($this->keyProvider->getPublicKey(), $this->config->algorithm)
            );

            $data = (array) $decoded;

            // Run all validators
            foreach ($this->claimValidators as $validator) {
                $validator->validate($data);
            }

            return $payloadClass::fromArray($data);
        } catch (\Throwable $e) {
            throw new InvalidTokenException($e->getMessage(), 0, $e);
        }
    }
}
