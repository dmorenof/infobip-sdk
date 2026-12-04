<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Zalo\Resource2\Sender\BySender\Templates;

final class ByTemplateName extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'sender',
        'templateName',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'sender' => 'sender',
            'templateName' => 'templateName',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $sender;
    public int $templateName;
}
