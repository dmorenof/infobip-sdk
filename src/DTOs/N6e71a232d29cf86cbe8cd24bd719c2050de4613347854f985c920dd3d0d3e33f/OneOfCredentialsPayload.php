<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f;

final class OneOfCredentialsPayload extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\BasicCredentialsPayload::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\HmacCredentialsPayload::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\OauthCredentialsPayload::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'password',
                'username',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'algorithm',
                'secretKey',
            ],
            'enum' => [
                'algorithm' => [
                    'HMAC_MD5',
                    'HMAC_SHA_1',
                    'HMAC_SHA_224',
                    'HMAC_SHA_256',
                    'HMAC_SHA_384',
                    'HMAC_SHA_512',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'grantType',
                'tokenUrl',
            ],
        ],
    ];
}
