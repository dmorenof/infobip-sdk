<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553;

final class OneOfIbResourceInfo extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553\NumberResourceInfo::class, \InfobipSDK\DTOs\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553\AlphaResourceInfo::class, \InfobipSDK\DTOs\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553\RcsResourceInfo::class, \InfobipSDK\DTOs\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553\ViberResourceInfo::class, \InfobipSDK\DTOs\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553\AppleResourceInfo::class, \InfobipSDK\DTOs\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553\OpenChannelResourceInfo::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'numberType' => [
                    'SHORT_CODE',
                    'VIRTUAL_LONG_NUMBER',
                ],
                'resourceType' => [
                    'ALPHANUMERIC',
                    'APPLE_RESOURCE',
                    'FACEBOOK_RESOURCE',
                    'KAKAO_RESOURCE',
                    'NUMBER',
                    'OPEN_CHANNEL_RESOURCE',
                    'RCS_RESOURCE',
                    'VIBER_RESOURCE',
                ],
            ],
            'deep' => [
                'capabilities' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'APPLE_MB',
                                'FACEBOOK_POSTS',
                                'KAKAO_ALIM',
                                'KAKAO_CHINGU',
                                'KAKAO_SANGDAM',
                                'MESSENGER',
                                'MMS',
                                'OPEN_CHANNEL',
                                'RCS',
                                'SMS',
                                'VIBER_BM',
                                'VIBER_BOT',
                            ],
                        ],
                    ],
                    'rules' => [
                        'uniqueItems' => true,
                    ],
                ],
            ],
            'members' => [
                'capabilities',
                'countryCode',
                'countryName',
                'number',
                'numberKey',
                'numberType',
                'platform',
                'resourceType',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'resourceType' => [
                    'ALPHANUMERIC',
                    'APPLE_RESOURCE',
                    'FACEBOOK_RESOURCE',
                    'KAKAO_RESOURCE',
                    'NUMBER',
                    'OPEN_CHANNEL_RESOURCE',
                    'RCS_RESOURCE',
                    'VIBER_RESOURCE',
                ],
            ],
            'deep' => [
                'capabilities' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'APPLE_MB',
                                'FACEBOOK_POSTS',
                                'KAKAO_ALIM',
                                'KAKAO_CHINGU',
                                'KAKAO_SANGDAM',
                                'MESSENGER',
                                'MMS',
                                'OPEN_CHANNEL',
                                'RCS',
                                'SMS',
                                'VIBER_BM',
                                'VIBER_BOT',
                            ],
                        ],
                    ],
                    'rules' => [
                        'uniqueItems' => true,
                    ],
                ],
            ],
            'members' => [
                'capabilities',
                'countryCode',
                'countryName',
                'resourceType',
                'senderName',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'resourceType' => [
                    'ALPHANUMERIC',
                    'APPLE_RESOURCE',
                    'FACEBOOK_RESOURCE',
                    'KAKAO_RESOURCE',
                    'NUMBER',
                    'OPEN_CHANNEL_RESOURCE',
                    'RCS_RESOURCE',
                    'VIBER_RESOURCE',
                ],
            ],
            'deep' => [
                'capabilities' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'APPLE_MB',
                                'FACEBOOK_POSTS',
                                'KAKAO_ALIM',
                                'KAKAO_CHINGU',
                                'KAKAO_SANGDAM',
                                'MESSENGER',
                                'MMS',
                                'OPEN_CHANNEL',
                                'RCS',
                                'SMS',
                                'VIBER_BM',
                                'VIBER_BOT',
                            ],
                        ],
                    ],
                    'rules' => [
                        'uniqueItems' => true,
                    ],
                ],
            ],
            'members' => [
                'capabilities',
                'countryCode',
                'countryName',
                'resourceType',
                'senderName',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'resourceType' => [
                    'ALPHANUMERIC',
                    'APPLE_RESOURCE',
                    'FACEBOOK_RESOURCE',
                    'KAKAO_RESOURCE',
                    'NUMBER',
                    'OPEN_CHANNEL_RESOURCE',
                    'RCS_RESOURCE',
                    'VIBER_RESOURCE',
                ],
            ],
            'deep' => [
                'capabilities' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'APPLE_MB',
                                'FACEBOOK_POSTS',
                                'KAKAO_ALIM',
                                'KAKAO_CHINGU',
                                'KAKAO_SANGDAM',
                                'MESSENGER',
                                'MMS',
                                'OPEN_CHANNEL',
                                'RCS',
                                'SMS',
                                'VIBER_BM',
                                'VIBER_BOT',
                            ],
                        ],
                    ],
                    'rules' => [
                        'uniqueItems' => true,
                    ],
                ],
            ],
            'members' => [
                'capabilities',
                'countryCode',
                'countryName',
                'originalResourceName',
                'resource',
                'resourceType',
                'shared',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'resourceType' => [
                    'ALPHANUMERIC',
                    'APPLE_RESOURCE',
                    'FACEBOOK_RESOURCE',
                    'KAKAO_RESOURCE',
                    'NUMBER',
                    'OPEN_CHANNEL_RESOURCE',
                    'RCS_RESOURCE',
                    'VIBER_RESOURCE',
                ],
            ],
            'deep' => [
                'capabilities' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'APPLE_MB',
                                'FACEBOOK_POSTS',
                                'KAKAO_ALIM',
                                'KAKAO_CHINGU',
                                'KAKAO_SANGDAM',
                                'MESSENGER',
                                'MMS',
                                'OPEN_CHANNEL',
                                'RCS',
                                'SMS',
                                'VIBER_BM',
                                'VIBER_BOT',
                            ],
                        ],
                    ],
                    'rules' => [
                        'uniqueItems' => true,
                    ],
                ],
            ],
            'members' => [
                'capabilities',
                'countryCode',
                'countryName',
                'displayName',
                'resource',
                'resourceType',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'resourceType' => [
                    'ALPHANUMERIC',
                    'APPLE_RESOURCE',
                    'FACEBOOK_RESOURCE',
                    'KAKAO_RESOURCE',
                    'NUMBER',
                    'OPEN_CHANNEL_RESOURCE',
                    'RCS_RESOURCE',
                    'VIBER_RESOURCE',
                ],
            ],
            'deep' => [
                'capabilities' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'APPLE_MB',
                                'FACEBOOK_POSTS',
                                'KAKAO_ALIM',
                                'KAKAO_CHINGU',
                                'KAKAO_SANGDAM',
                                'MESSENGER',
                                'MMS',
                                'OPEN_CHANNEL',
                                'RCS',
                                'SMS',
                                'VIBER_BM',
                                'VIBER_BOT',
                            ],
                        ],
                    ],
                    'rules' => [
                        'uniqueItems' => true,
                    ],
                ],
            ],
            'members' => [
                'capabilities',
                'resource',
                'resourceType',
            ],
        ],
    ];
}
