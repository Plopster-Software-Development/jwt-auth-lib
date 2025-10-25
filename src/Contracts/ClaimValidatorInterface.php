<?php

namespace JwtAuth\Contracts;

interface ClaimValidatorInterface
{
    /**
     * Validate a set of claims. 
     * Throw exceptions if invalid.
     */
    public function validate(array $claims): void;
}
