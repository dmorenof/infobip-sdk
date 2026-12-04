<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\MmsNoIdSubscriptionRequest;

final class EventsDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\Enums\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\SimpleMmsEvents::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\FormatAwareMmsEvents::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'enum' => [
                    'CLICK',
                    'DELIVERY',
                    'INBOUND_MESSAGE',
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
                    'CLICK',
                    'DELIVERY',
                    'INBOUND_MESSAGE',
                ],
            ],
        ],
    ];
}
