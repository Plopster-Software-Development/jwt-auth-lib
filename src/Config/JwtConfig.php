<?php

namespace JwtAuth\Config;

class JwtConfig
{
    public function __construct(
        public string $issuer,
        public string $audience,
        public string $algorithm,
        public string $privateKeyPath,
        public string $publicKeyPath,
        public int $ttl = 3600,
    ) {}
}
