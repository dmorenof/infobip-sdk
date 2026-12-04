<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8;

final class OneOfPlayContent extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\FilePlayContent::class, \InfobipSDK\DTOs\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\UrlPlayContent::class, \InfobipSDK\DTOs\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\RecordingPlayContent::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'fileId',
                'type',
            ],
            'enum' => [
                'type' => [
                    'FILE',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'fileUrl',
                'type',
            ],
            'enum' => [
                'type' => [
                    'URL',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'fileId',
                'type',
            ],
            'enum' => [
                'type' => [
                    'RECORDING',
                ],
            ],
        ],
    ];
}
