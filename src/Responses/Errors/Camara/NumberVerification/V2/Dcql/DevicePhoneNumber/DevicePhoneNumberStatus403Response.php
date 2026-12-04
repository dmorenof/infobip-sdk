<?php

declare(strict_types=1);

namespace InfobipSDK\Responses\Errors\Camara\NumberVerification\V2\Dcql\DevicePhoneNumber;

final class DevicePhoneNumberStatus403Response extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17ae\CamaraPermissionDeniedErrorResponse::class, \InfobipSDK\DTOs\C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17ae\PlatformErrorResponse::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'members' => [
                'code',
                'message',
                'status',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'members' => [
                'requestError',
            ],
        ],
    ];
}
