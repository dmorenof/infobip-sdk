<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N46339420b556d1893a150250c0e3220eb8057cd2fc4110e601753f705fc1f8c4;

final class OneOfMoReport extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99\InboundMessageData::class, \InfobipSDK\DTOs\N477ea179b1fa759a5e4ddd5edaa6af94d896d40bcb5c4181a042ac252296aece\MoReport::class, \InfobipSDK\DTOs\N46339420b556d1893a150250c0e3220eb8057cd2fc4110e601753f705fc1f8c4\SimpleReport::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'deep' => [
                'message' => [
                    'json' => [
                        'object',
                    ],
                    'enum' => [
                        'type' => [
                            'AUDIO',
                            'BUTTON',
                            'CONTACT',
                            'DOCUMENT',
                            'IMAGE',
                            'INTERACTIVE_BUTTON_REPLY',
                            'INTERACTIVE_LIST_REPLY',
                            'INTERACTIVE_PAYMENT_CONFIRMATION',
                            'LOCATION',
                            'ORDER',
                            'STICKER',
                            'TEXT',
                            'UNSUPPORTED',
                            'VIDEO',
                            'VOICE',
                        ],
                    ],
                    'deep' => [
                        'referral' => [
                            'json' => [
                                'object',
                            ],
                            'enum' => [
                                'sourceType' => [
                                    'AD',
                                    'POST',
                                    'UNKNOWN',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'contact',
                'from',
                'message',
                'messageId',
                'price',
                'receivedAt',
                'to',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'integrationType' => [
                    'VIBER',
                ],
            ],
            'deep' => [
                'message' => [
                    'json' => [
                        'object',
                    ],
                    'enum' => [
                        'type' => [
                            'FILE',
                            'TEXT',
                        ],
                    ],
                ],
            ],
            'members' => [
                'callbackData',
                'from',
                'integrationType',
                'message',
                'messageId',
                'pairedMessageId',
                'price',
                'receivedAt',
                'to',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'integrationType' => [
                    'FACEBOOK',
                    'VIBER',
                    'WHATSAPP',
                ],
            ],
            'deep' => [
                'message' => [
                    'json' => [
                        'object',
                    ],
                    'enum' => [
                        'type' => [
                            'TEXT',
                        ],
                    ],
                ],
            ],
            'members' => [
                'callbackData',
                'from',
                'integrationType',
                'message',
                'messageId',
                'pairedMessageId',
                'price',
                'receivedAt',
                'to',
            ],
        ],
    ];
}
