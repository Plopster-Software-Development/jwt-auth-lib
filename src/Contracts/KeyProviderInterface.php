<?php

namespace JwtAuth\Contracts;

interface KeyProviderInterface
{
    public function getPrivateKey(): string;
    public function getPublicKey(): string;
}
