<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\AppleMessagesForBusinessNoIdSubscriptionRequest;

final class EventsDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\Enums\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\SimpleAppleMessagesForBusinessEvents::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\FormatAwareAppleMessagesForBusinessEvents::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'enum' => [
                    'DELIVERY',
                    'INBOUND_MESSAGE',
                    'TYPING_INDICATOR',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'event',
                'format',
            ],
            'enum' => [
                'event' => [
                    'DELIVERY',
                    'INBOUND_MESSAGE',
                    'TYPING_INDICATOR',
                ],
            ],
        ],
    ];
}
