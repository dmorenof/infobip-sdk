<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N265dbb28cc1ed1396ae9d1feb97047d1e9ccf99987cba8dbae6c3a765606751c;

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
