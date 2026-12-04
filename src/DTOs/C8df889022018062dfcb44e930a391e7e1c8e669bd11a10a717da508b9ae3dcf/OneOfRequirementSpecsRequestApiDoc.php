<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf;

final class OneOfRequirementSpecsRequestApiDoc extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\AlphaRequirementSpecsRequestApiDoc::class, \InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\NumberRequirementSpecsRequestApiDoc::class, \InfobipSDK\DTOs\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\RcsRequirementSpecsRequestApiDoc::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'countryCode',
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
        'c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.AlphaRequirementSpecsRequestApiDoc' => 'InfobipSDK\\DTOs\\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\\AlphaRequirementSpecsRequestApiDoc',
        'c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.NumberRequirementSpecsRequestApiDoc' => 'InfobipSDK\\DTOs\\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\\NumberRequirementSpecsRequestApiDoc',
        'c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.RcsRequirementSpecsRequestApiDoc' => 'InfobipSDK\\DTOs\\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf\\RcsRequirementSpecsRequestApiDoc',
    ];
}
