<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Numbers\Resource2\Numbers\ByNumberKey\Mms;

final class ByConfigurationKey extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'configurationKey',
        'numberKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'configurationKey' => 'configurationKey',
            'numberKey' => 'numberKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $configurationKey;
    public string $numberKey;
}
