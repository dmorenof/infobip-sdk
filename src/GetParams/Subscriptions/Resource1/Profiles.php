<?php

declare(strict_types=1);

namespace InfobipSDK\GetParams\Subscriptions\Resource1;

final class Profiles extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'page' => 'page',
            'size' => 'size',
        ],
        'header' => [],
    ];

    public ?string $page;
    public ?string $size;
}
