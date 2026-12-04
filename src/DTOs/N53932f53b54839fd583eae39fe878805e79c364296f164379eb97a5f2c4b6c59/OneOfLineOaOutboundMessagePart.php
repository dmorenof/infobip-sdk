<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59;

final class OneOfLineOaOutboundMessagePart extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\LineOaOutboundTextContent::class, \InfobipSDK\DTOs\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\LineOaOutboundImageContent::class, \InfobipSDK\DTOs\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\LineOaOutboundLocationContent::class, \InfobipSDK\DTOs\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\LineOaOutboundVideoContent::class, \InfobipSDK\DTOs\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\LineOaOutboundAudioContent::class, \InfobipSDK\DTOs\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\LineOaOutboundStickerContent::class, \InfobipSDK\DTOs\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\LineOaOutboundImagemapContent::class, \InfobipSDK\DTOs\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\LineOaOutboundTemplateContent::class, \InfobipSDK\DTOs\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\LineOaOutboundFlexContent::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'type',
            ],
            'enum' => [
                'type' => [
                    'AUDIO',
                    'FLEX',
                    'IMAGE',
                    'IMAGEMAP',
                    'LOCATION',
                    'MULTIPART',
                    'STICKER',
                    'TEMPLATE',
                    'TEXT',
                    'VIDEO',
                ],
            ],
            'members' => [
                'text',
                'type',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'type',
            ],
            'enum' => [
                'type' => [
                    'AUDIO',
                    'FLEX',
                    'IMAGE',
                    'IMAGEMAP',
                    'LOCATION',
                    'MULTIPART',
                    'STICKER',
                    'TEMPLATE',
                    'TEXT',
                    'VIDEO',
                ],
            ],
            'members' => [
                'thumbnailUrl',
                'type',
                'url',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'type',
            ],
            'enum' => [
                'type' => [
                    'AUDIO',
                    'FLEX',
                    'IMAGE',
                    'IMAGEMAP',
                    'LOCATION',
                    'MULTIPART',
                    'STICKER',
                    'TEMPLATE',
                    'TEXT',
                    'VIDEO',
                ],
            ],
            'members' => [
                'address',
                'latitude',
                'longitude',
                'title',
                'type',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'type',
            ],
            'enum' => [
                'type' => [
                    'AUDIO',
                    'FLEX',
                    'IMAGE',
                    'IMAGEMAP',
                    'LOCATION',
                    'MULTIPART',
                    'STICKER',
                    'TEMPLATE',
                    'TEXT',
                    'VIDEO',
                ],
            ],
            'members' => [
                'thumbnailUrl',
                'type',
                'url',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'type',
            ],
            'enum' => [
                'type' => [
                    'AUDIO',
                    'FLEX',
                    'IMAGE',
                    'IMAGEMAP',
                    'LOCATION',
                    'MULTIPART',
                    'STICKER',
                    'TEMPLATE',
                    'TEXT',
                    'VIDEO',
                ],
            ],
            'members' => [
                'duration',
                'type',
                'url',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'type',
            ],
            'enum' => [
                'type' => [
                    'AUDIO',
                    'FLEX',
                    'IMAGE',
                    'IMAGEMAP',
                    'LOCATION',
                    'MULTIPART',
                    'STICKER',
                    'TEMPLATE',
                    'TEXT',
                    'VIDEO',
                ],
            ],
            'members' => [
                'packageId',
                'stickerId',
                'type',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'type',
            ],
            'enum' => [
                'type' => [
                    'AUDIO',
                    'FLEX',
                    'IMAGE',
                    'IMAGEMAP',
                    'LOCATION',
                    'MULTIPART',
                    'STICKER',
                    'TEMPLATE',
                    'TEXT',
                    'VIDEO',
                ],
            ],
            'deep' => [
                'actions' => [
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
                                'MESSAGE',
                                'URI',
                            ],
                        ],
                    ],
                    'rules' => [
                        'minItems' => 1,
                        'maxItems' => 50,
                    ],
                ],
            ],
            'members' => [
                'actions',
                'altText',
                'baseSize',
                'baseUrl',
                'type',
                'video',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'type',
            ],
            'enum' => [
                'type' => [
                    'AUDIO',
                    'FLEX',
                    'IMAGE',
                    'IMAGEMAP',
                    'LOCATION',
                    'MULTIPART',
                    'STICKER',
                    'TEMPLATE',
                    'TEXT',
                    'VIDEO',
                ],
            ],
            'deep' => [
                'template' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'type',
                    ],
                    'enum' => [
                        'type' => [
                            'BUTTONS',
                            'CAROUSEL',
                            'CONFIRM',
                            'IMAGE_CAROUSEL',
                        ],
                    ],
                ],
            ],
            'members' => [
                'altText',
                'template',
                'type',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'type',
            ],
            'enum' => [
                'type' => [
                    'AUDIO',
                    'FLEX',
                    'IMAGE',
                    'IMAGEMAP',
                    'LOCATION',
                    'MULTIPART',
                    'STICKER',
                    'TEMPLATE',
                    'TEXT',
                    'VIDEO',
                ],
            ],
            'deep' => [
                'contents' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'type',
                    ],
                    'enum' => [
                        'type' => [
                            'BUBBLE',
                            'CAROUSEL',
                        ],
                    ],
                ],
            ],
            'members' => [
                'altText',
                'contents',
                'type',
            ],
        ],
    ];
    protected const string FALLBACK = \InfobipSDK\DTOs\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\LineOaOutboundContent::class;
    protected const string DISCRIMINATOR_PROPERTY = 'type';
    protected const array DISCRIMINATOR_MAPPING = [
        '53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.LineOaOutboundAudioContent' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundAudioContent',
        '53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.LineOaOutboundFlexContent' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundFlexContent',
        '53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.LineOaOutboundImageContent' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundImageContent',
        '53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.LineOaOutboundImagemapContent' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundImagemapContent',
        '53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.LineOaOutboundLocationContent' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundLocationContent',
        '53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.LineOaOutboundStickerContent' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundStickerContent',
        '53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.LineOaOutboundTemplateContent' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundTemplateContent',
        '53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.LineOaOutboundTextContent' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundTextContent',
        '53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.LineOaOutboundVideoContent' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundVideoContent',
        'AUDIO' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundAudioContent',
        'FLEX' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundFlexContent',
        'IMAGE' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundImageContent',
        'IMAGEMAP' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundImagemapContent',
        'LOCATION' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundLocationContent',
        'STICKER' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundStickerContent',
        'TEMPLATE' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundTemplateContent',
        'TEXT' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundTextContent',
        'VIDEO' => 'InfobipSDK\\DTOs\\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\\LineOaOutboundVideoContent',
    ];
}
