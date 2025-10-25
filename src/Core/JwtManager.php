<?php

namespace JwtAuth\Core;

use JwtAuth\Contracts\TokenGeneratorInterface;
use JwtAuth\Contracts\TokenValidatorInterface;
use JwtAuth\Contracts\TokenPayloadInterface;

class JwtManager
{
    public function __construct(
        private TokenGeneratorInterface $generator,
        private TokenValidatorInterface $validator
    ) {}

    public function createToken(array $claims = []): string
    {
        return $this->generator->generate($claims);
    }

    /**
     * @param string $jwt
     * @param string $payloadClass
     */
    public function verifyToken(string $jwt, string $payloadClass = TokenPayload::class): TokenPayloadInterface
    {
        return $this->validator->validate($jwt, $payloadClass);
    }
}
