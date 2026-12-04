<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630;

final class OneOfSmsMessageContent extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630\SmsTextMessageContent::class, \InfobipSDK\DTOs\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630\SmsBinaryMessageContent::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'transliteration' => [
                    'ALL',
                    'BALTIC',
                    'BULGARIAN_CYRILLIC',
                    'CENTRAL_EUROPEAN',
                    'COLOMBIAN',
                    'CYRILLIC',
                    'GREEK',
                    'NONE',
                    'NON_UNICODE',
                    'PORTUGUESE',
                    'SERBIAN_CYRILLIC',
                    'TURKISH',
                ],
            ],
            'deep' => [
                'language' => [
                    'json' => [
                        'object',
                    ],
                    'enum' => [
                        'languageCode' => [
                            'AUTODETECT',
                            'ES',
                            'NONE',
                            'PT',
                            'TR',
                        ],
                    ],
                ],
            ],
            'members' => [
                'language',
                'text',
                'transliteration',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'members' => [
                'dataCoding',
                'esmClass',
                'hex',
            ],
        ],
    ];
}
