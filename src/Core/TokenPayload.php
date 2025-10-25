<?php

namespace JwtAuth\Core;

use JwtAuth\Contracts\TokenPayloadInterface;

class TokenPayload implements TokenPayloadInterface
{
    public function __construct(protected array $claims = [])
    {
    }

    public function toArray(): array
    {
        return $this->claims;
    }

    public static function fromArray(array $data): self
    {
        return new self($data);
    }

    public function getClaim(string $key, $default = null)
    {
        return $this->claims[$key] ?? $default;
    }

    public function getExpiration(): ?int
    {
        return $this->getClaim('exp');
    }

    public function getSubject(): ?string
    {
        return $this->getClaim('sub');
    }
}
