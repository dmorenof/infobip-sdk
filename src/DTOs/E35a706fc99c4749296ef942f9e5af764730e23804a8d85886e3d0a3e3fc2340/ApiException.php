<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\E35a706fc99c4749296ef942f9e5af764730e23804a8d85886e3d0a3e3fc2340;

/**
 * ApiException
 */
final class ApiException extends \SDKGenerator\Runtime\DTO
{
    public \InfobipSDK\DTOs\Api\RequestError $requestError;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'requestError' => $value instanceof \stdClass ? $this->requestError = new \InfobipSDK\DTOs\Api\RequestError($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
