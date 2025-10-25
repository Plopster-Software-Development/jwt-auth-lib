<?php

namespace JwtAuth\Core;

class TokenClaims
{
    private array $claims = [];

    public function __construct(array $claims = [])
    {
        $this->claims = $claims;
    }

    public function add(string $key, mixed $value): self
    {
        $this->claims[$key] = $value;
        return $this;
    }

    public function remove(string $key): self
    {
        unset($this->claims[$key]);
        return $this;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->claims);
    }

    public function get(string $key, $default = null): mixed
    {
        return $this->claims[$key] ?? $default;
    }

    public function toArray(): array
    {
        return $this->claims;
    }
}
