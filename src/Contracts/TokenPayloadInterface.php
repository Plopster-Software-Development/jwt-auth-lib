<?php

namespace JwtAuth\Contracts;

interface TokenPayloadInterface
{
    public function toArray(): array;
    public static function fromArray(array $data): self;
}
