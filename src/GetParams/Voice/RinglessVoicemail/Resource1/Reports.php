<?php

declare(strict_types=1);

namespace InfobipSDK\GetParams\Voice\RinglessVoicemail\Resource1;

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

    protected const array VALIDATION = [
        'bulkId' => [
            'pattern' => '(?s).*\\S.*',
        ],
        'limit' => [
            'minimum' => 1,
            'maximum' => 1000,
        ],
        'messageId' => [
            'pattern' => '(?s).*\\S.*',
        ],
    ];

    public ?string $bulkId {
        set {
            $this->assigning('bulkId', $value);
            $this->bulkId = $value;
        }
    }
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?string $messageId {
        set {
            $this->assigning('messageId', $value);
            $this->messageId = $value;
        }
    }
}
