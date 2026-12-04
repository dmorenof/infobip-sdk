<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N4d8013f567a19c1659f9fa9ee91385e2997d2edc529631040fb843879960b1b6;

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
