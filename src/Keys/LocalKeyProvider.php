<?php

namespace JwtAuth\Keys;

use JwtAuth\Contracts\KeyProviderInterface;

class LocalKeyProvider implements KeyProviderInterface
{
    public function __construct(
        private string $privateKeyPath,
        private string $publicKeyPath
    ) {}

    public function getPrivateKey(): string
    {
        return file_get_contents($this->privateKeyPath);
    }

    public function getPublicKey(): string
    {
        return file_get_contents($this->publicKeyPath);
    }
}
