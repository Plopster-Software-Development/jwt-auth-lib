<?php

namespace JwtAuth\Contracts;

interface ClaimsProviderInterface
{
    public function getDefaultClaims(): array;
}
