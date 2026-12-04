<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf;

final class OneOfResourceOrderApiDoc extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\AlphaResourceOrderApiDoc::class, \InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\NumberResourceOrderApiDoc::class, \InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\RcsSenderResourceOrderApiDoc::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'status' => [
                    'AUTOMATIC_VALIDATION',
                    'CANCELED',
                    'COMPLETED',
                    'EXPIRED',
                    'IN_PROGRESS',
                    'IN_REVIEW',
                    'PENDING',
                    'PENDING_REVIEW',
                    'REJECTED',
                    'UPDATE_REQUESTED',
                    'UPDATE_REQUESTED_BY_INTERNAL_REVIEWER',
                ],
                'trafficOrigin' => [
                    'INTERNATIONAL',
                    'LOCAL',
                ],
                'trafficType' => [
                    'PROMOTIONAL',
                    'TRANSACTIONAL',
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
            'enum' => [
                'numberType' => [
                    'SHORT_CODE',
                    'TEN_DIGIT_LONG_CODE',
                    'TOLL_FREE_NUMBER',
                    'VIRTUAL_LONG_NUMBER',
                ],
                'status' => [
                    'AUTOMATIC_VALIDATION',
                    'CANCELED',
                    'COMPLETED',
                    'IN_PROGRESS',
                    'IN_REVIEW',
                    'PENDING',
                    'PENDING_REVIEW',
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
            'enum' => [
                'status' => [
                    'AUTOMATIC_VALIDATION',
                    'CANCELED',
                    'COMPLETED',
                    'EXPIRED',
                    'IN_PROGRESS',
                    'IN_REVIEW',
                    'PENDING',
                    'PENDING_REVIEW',
                    'REJECTED',
                    'UPDATE_REQUESTED',
                    'UPDATE_REQUESTED_BY_INTERNAL_REVIEWER',
                ],
                'trafficOrigin' => [
                    'INTERNATIONAL',
                    'LOCAL',
                ],
                'type' => [
                    'RCS_SENDER_LAUNCH',
                ],
            ],
        ],
    ];
    protected const string DISCRIMINATOR_PROPERTY = 'type';
    protected const array DISCRIMINATOR_MAPPING = [
        'c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.AlphaResourceOrderApiDoc' => 'InfobipSDK\\DTOs\\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\\AlphaResourceOrderApiDoc',
        'c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.NumberResourceOrderApiDoc' => 'InfobipSDK\\DTOs\\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\\NumberResourceOrderApiDoc',
        'c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.RcsSenderResourceOrderApiDoc' => 'InfobipSDK\\DTOs\\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\\RcsSenderResourceOrderApiDoc',
    ];
}
