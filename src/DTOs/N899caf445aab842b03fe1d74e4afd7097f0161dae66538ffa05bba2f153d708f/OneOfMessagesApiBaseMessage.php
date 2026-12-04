<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f;

final class OneOfMessagesApiBaseMessage extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f\MessagesApiMessage::class, \InfobipSDK\DTOs\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f\MessagesApiTemplateMessage::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'channel',
                'content',
                'destinations',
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
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'channel',
                'destinations',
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
        ],
    ];
}
