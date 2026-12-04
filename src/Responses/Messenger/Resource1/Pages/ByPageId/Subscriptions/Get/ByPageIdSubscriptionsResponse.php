<?php

declare(strict_types=1);

namespace InfobipSDK\Responses\Messenger\Resource1\Pages\ByPageId\Subscriptions\Get;

final class ByPageIdSubscriptionsResponse extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\Collections\Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77\PagedMarketingSubscriptionsResponse\ResultsCollection::class, \InfobipSDK\DTOs\Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77\PagedMarketingSubscriptionsResponse::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
            ],
            'items' => [
                'json' => [
                    'object',
                ],
                'required' => [
                    'notificationMessagesToken',
                ],
                'enum' => [
                    'notificationMessagesReoptin' => [
                        'DISABLED',
                        'ENABLED',
                        'UNKNOWN',
                    ],
                    'userTokenStatus' => [
                        'NOT_REFRESHED',
                        'REFRESHED',
                        'UNKNOWN',
                    ],
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'cursor',
                'results',
            ],
        ],
    ];
}
