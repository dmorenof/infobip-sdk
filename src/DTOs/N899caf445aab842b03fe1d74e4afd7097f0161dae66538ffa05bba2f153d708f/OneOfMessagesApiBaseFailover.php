<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f;

final class OneOfMessagesApiBaseFailover extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f\MessagesApiFailover::class, \InfobipSDK\DTOs\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f\MessagesApiTemplateFailover::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'channel',
            ],
            'enum' => [
                'channel' => [
                    'APPLE_MB',
                    'INSTAGRAM_DM',
                    'LINE_ON',
                    'MESSENGER',
                    'MMS',
                    'RCS',
                    'SMS',
                    'VIBER_BM',
                    'VIBER_BOT',
                    'WHATSAPP',
                ],
            ],
            'deep' => [
                'content' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'body',
                    ],
                    'deep' => [
                        'body' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'type',
                            ],
                            'enum' => [
                                'type' => [
                                    'AUTHENTICATION_REQUEST',
                                    'CAROUSEL',
                                    'CONTACT',
                                    'DOCUMENT',
                                    'FLOW',
                                    'FORM',
                                    'IMAGE',
                                    'LIST',
                                    'LOCATION',
                                    'MIXED',
                                    'ORDER_REQUEST',
                                    'ORDER_STATUS',
                                    'PRODUCT',
                                    'RICH_LINK',
                                    'STICKER',
                                    'TEXT',
                                    'TIME_PICKER',
                                    'VIDEO',
                                ],
                            ],
                        ],
                        'buttons' => [
                            'json' => [
                                'array',
                            ],
                            'items' => [
                                'json' => [
                                    'object',
                                ],
                                'required' => [
                                    'type',
                                ],
                                'enum' => [
                                    'type' => [
                                        'ADD_CALENDAR_EVENT',
                                        'DIAL_PHONE',
                                        'OPEN_URL',
                                        'REPLY',
                                        'REQUEST_LOCATION',
                                        'SHOW_LOCATION',
                                    ],
                                ],
                            ],
                        ],
                        'header' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'type',
                            ],
                            'enum' => [
                                'type' => [
                                    'TEXT',
                                ],
                            ],
                        ],
                    ],
                ],
                'validityPeriod' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'amount',
                    ],
                    'enum' => [
                        'timeUnit' => [
                            'HOURS',
                            'MINUTES',
                            'SECONDS',
                        ],
                    ],
                ],
            ],
            'members' => [
                'channel',
                'content',
                'sender',
                'validityPeriod',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'channel',
                'template',
            ],
            'enum' => [
                'channel' => [
                    'APPLE_MB',
                    'KAKAO_ALIM',
                    'RCS',
                    'VIBER_BM',
                    'WHATSAPP',
                ],
            ],
            'deep' => [
                'content' => [
                    'json' => [
                        'object',
                    ],
                    'deep' => [
                        'body' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'type',
                            ],
                            'enum' => [
                                'type' => [
                                    'CAROUSEL',
                                    'TEXT',
                                ],
                            ],
                        ],
                        'buttons' => [
                            'json' => [
                                'array',
                            ],
                            'items' => [
                                'json' => [
                                    'object',
                                ],
                                'required' => [
                                    'type',
                                ],
                                'enum' => [
                                    'type' => [
                                        'ADD_CHANNEL',
                                        'APP_LINK',
                                        'BOT_KEYWORD',
                                        'CATALOG',
                                        'CHATBOT_SWITCH',
                                        'COPY_CODE',
                                        'DELIVERY_TRACKING',
                                        'FLOW',
                                        'MESSAGE_DELIVERY',
                                        'MULTI_PRODUCT',
                                        'OPEN_URL',
                                        'PHONE_NUMBER',
                                        'QUICK_REPLY',
                                        'URL_WITH_TEXT',
                                    ],
                                ],
                            ],
                        ],
                        'header' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'type',
                            ],
                            'enum' => [
                                'type' => [
                                    'DOCUMENT',
                                    'IMAGE',
                                    'LOCATION',
                                    'TEXT',
                                    'VIDEO',
                                ],
                            ],
                        ],
                    ],
                ],
                'validityPeriod' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'amount',
                    ],
                    'enum' => [
                        'timeUnit' => [
                            'HOURS',
                            'MINUTES',
                            'SECONDS',
                        ],
                    ],
                ],
            ],
            'members' => [
                'channel',
                'content',
                'sender',
                'template',
                'validityPeriod',
            ],
        ],
    ];
}
