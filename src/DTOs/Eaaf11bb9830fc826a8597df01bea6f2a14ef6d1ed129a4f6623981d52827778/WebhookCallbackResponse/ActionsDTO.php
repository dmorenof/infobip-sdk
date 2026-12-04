<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\Eaaf11bb9830fc826a8597df01bea6f2a14ef6d1ed129a4f6623981d52827778\WebhookCallbackResponse;

final class ActionsDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\CaptureDtmf::class, \InfobipSDK\DTOs\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\CaptureSpeech::class, \InfobipSDK\DTOs\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\Dial::class, \InfobipSDK\DTOs\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\Fetch::class, \InfobipSDK\DTOs\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\Hangup::class, \InfobipSDK\DTOs\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\Pause::class, \InfobipSDK\DTOs\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\Play::class, \InfobipSDK\DTOs\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\Record::class, \InfobipSDK\DTOs\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\Say::class, \InfobipSDK\DTOs\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\SendDtmf::class, \InfobipSDK\DTOs\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\StartRecording::class, \InfobipSDK\DTOs\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\StopRecording::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'action',
                'callback',
            ],
            'enum' => [
                'action' => [
                    'captureDtmf',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'action',
                'callback',
                'language',
            ],
            'enum' => [
                'action' => [
                    'captureSpeech',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'action',
                'endpoints',
            ],
            'enum' => [
                'action' => [
                    'dial',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'action',
                'url',
            ],
            'enum' => [
                'action' => [
                    'fetch',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'action',
            ],
            'enum' => [
                'action' => [
                    'hangup',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'action',
                'duration',
            ],
            'enum' => [
                'action' => [
                    'pause',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'action',
                'content',
            ],
            'enum' => [
                'action' => [
                    'play',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'action',
                'callback',
            ],
            'enum' => [
                'action' => [
                    'record',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'action',
                'text',
            ],
            'enum' => [
                'action' => [
                    'say',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'action',
                'dtmf',
            ],
            'enum' => [
                'action' => [
                    'sendDtmf',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'action',
            ],
            'enum' => [
                'action' => [
                    'startRecording',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'action',
                'callback',
            ],
            'enum' => [
                'action' => [
                    'stopRecording',
                ],
            ],
        ],
    ];
}
