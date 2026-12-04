<?php

declare(strict_types=1);

namespace InfobipSDK\GetParams\Voice\Resource1;

final class Reports extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'bulkId' => 'bulkId',
            'limit' => 'limit',
            'messageId' => 'messageId',
        ],
        'header' => [],
    ];

    public ?string $bulkId;
    public ?int $limit;
    public ?string $messageId;
}
