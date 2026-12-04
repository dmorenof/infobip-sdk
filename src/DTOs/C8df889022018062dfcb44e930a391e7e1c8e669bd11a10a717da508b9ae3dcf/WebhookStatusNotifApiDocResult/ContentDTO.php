<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\WebhookStatusNotifApiDocResult;

final class ContentDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\AlphaWebhookStatusNotifApiDoc::class, \InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\NumberWebhookStatusNotifApiDoc::class, \InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\RcsWebhookStatusNotifApiDoc::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'id',
                'status',
            ],
            'enum' => [
                'status' => [
                    'COMPLETED',
                    'EXPIRED',
                    'REJECTED',
                    'UPDATE_REQUESTED',
                    'UPDATE_REQUESTED_BY_INTERNAL_REVIEWER',
                ],
                'type' => [
                    'ALPHANUMERIC_REGISTRATION',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'id',
                'status',
            ],
            'enum' => [
                'status' => [
                    'COMPLETED',
                    'REJECTED',
                    'UPDATE_REQUESTED',
                    'UPDATE_REQUESTED_BY_INTERNAL_REVIEWER',
                ],
                'type' => [
                    'NUMBER_PURCHASE',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'id',
                'status',
            ],
            'enum' => [
                'status' => [
                    'COMPLETED',
                    'EXPIRED',
                    'REJECTED',
                    'UPDATE_REQUESTED',
                    'UPDATE_REQUESTED_BY_INTERNAL_REVIEWER',
                ],
                'type' => [
                    'RCS_SENDER_LAUNCH',
                ],
            ],
        ],
    ];
}
