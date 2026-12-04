<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\FacebookNoIdSubscriptionRequest;

final class EventsDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\Enums\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\SimpleFacebookEvents::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\FormatAwareFacebookEvents::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'enum' => [
                    'AUDIENCE_UPLOAD_STATUS',
                    'CLICK',
                    'CONSENT_UPDATE',
                    'DELIVERY',
                    'INBOUND_MESSAGE',
                    'SEEN',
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
                    'AUDIENCE_UPLOAD_STATUS',
                    'CLICK',
                    'CONSENT_UPDATE',
                    'DELIVERY',
                    'INBOUND_MESSAGE',
                    'SEEN',
                ],
            ],
        ],
    ];
}
