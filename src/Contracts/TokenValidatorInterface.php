<?php

namespace JwtAuth\Contracts;

use JwtAuth\Contracts\TokenPayloadInterface;

interface TokenValidatorInterface
{
    public function validate(string $jwt, string $payloadClass): TokenPayloadInterface;
}
