<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553;

final class OneOfIbResourceCoverageInfo extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553\AlphaCoverageInfo::class, \InfobipSDK\DTOs\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553\NumberCoverageInfo::class, \InfobipSDK\DTOs\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553\RcsCoverageInfo::class, \InfobipSDK\DTOs\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553\ViberCoverageInfo::class, \InfobipSDK\DTOs\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553\AppleCoverageInfo::class, \InfobipSDK\DTOs\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553\OpenChannelCoverageInfo::class, \InfobipSDK\DTOs\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553\KakaoCoverageInfo::class, \InfobipSDK\DTOs\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553\FacebookCoverageInfo::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'countryCode',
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
                            'object',
                        ],
                        'enum' => [
                            'channel' => [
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
                'numberType' => [
                    'FACEBOOK',
                    'KAKAO_SANGDAM',
                    'OPEN_CHANNEL',
                    'RCS',
                    'SHORT_CODE',
                    'SHORT_CODE_USSD',
                    'SIM_HOSTING',
                    'TELEGRAM',
                    'VIBER',
                    'VIBER_VOICE',
                    'VIRTUAL_LONG_NUMBER',
                    'VIRTUAL_LONG_NUMBER_CALL_TRIGGER',
                    'VIRTUAL_SIM_HOSTING',
                    'WHATSAPP',
                    'ZALO_FOLLOWER',
                    'ZALO_ZMS',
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
                            'object',
                        ],
                        'enum' => [
                            'channel' => [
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
                            'object',
                        ],
                        'enum' => [
                            'channel' => [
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
                            'object',
                        ],
                        'enum' => [
                            'channel' => [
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
                            'object',
                        ],
                        'enum' => [
                            'channel' => [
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
                            'object',
                        ],
                        'enum' => [
                            'channel' => [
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
                            'object',
                        ],
                        'enum' => [
                            'channel' => [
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
                            'object',
                        ],
                        'enum' => [
                            'channel' => [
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
    ];
}
