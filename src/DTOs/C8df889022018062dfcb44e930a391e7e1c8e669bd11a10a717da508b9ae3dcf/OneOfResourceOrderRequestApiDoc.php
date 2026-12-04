<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf;

final class OneOfResourceOrderRequestApiDoc extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\AlphaResourceOrderRequestApiDoc::class, \InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\NumberResourceOrderRequestApiDoc::class, \InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\RcsSenderResourceOrderRequestApiDoc::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'countryCode',
                'requirements',
                'senderName',
                'type',
            ],
            'enum' => [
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
            'required' => [
                'capabilities',
                'countryCode',
                'numberType',
                'type',
            ],
            'enum' => [
                'clientType' => [
                    'INTERNATIONAL',
                    'LOCAL',
                ],
                'numberType' => [
                    'SHORT_CODE',
                    'TEN_DIGIT_LONG_CODE',
                    'TOLL_FREE_NUMBER',
                    'VIRTUAL_LONG_NUMBER',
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
                'countryCode',
                'requirements',
                'senderName',
                'trafficOrigin',
                'type',
            ],
            'enum' => [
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
        'c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.AlphaResourceOrderRequestApiDoc' => 'InfobipSDK\\DTOs\\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\\AlphaResourceOrderRequestApiDoc',
        'c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.NumberResourceOrderRequestApiDoc' => 'InfobipSDK\\DTOs\\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\\NumberResourceOrderRequestApiDoc',
        'c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.RcsSenderResourceOrderRequestApiDoc' => 'InfobipSDK\\DTOs\\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\\RcsSenderResourceOrderRequestApiDoc',
    ];
}
