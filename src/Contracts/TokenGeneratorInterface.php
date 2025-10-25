<?php

namespace JwtAuth\Contracts;

interface TokenGeneratorInterface
{
    public function generate(array $claims = []): string;
}
