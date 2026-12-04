<?php

declare(strict_types=1);

namespace InfobipSDK\DeleteParams\Biometrics\Resource1\Verification;

final class Sessions extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'XSessionId',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [],
        'header' => [
            'X-Session-Id' => 'XSessionId',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'X-Session-Id' => 'XSessionId',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'XSessionId' => 'X-Session-Id',
    ];

    public string $XSessionId;
}
