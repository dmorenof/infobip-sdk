<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181\InstagramDmInboundTextContent;

final class ReplyToDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181\InlineMessageReplyInstagramDmInboundContent::class, \InfobipSDK\DTOs\N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181\StoryReplyInstagramDmInboundContent::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'members' => [
                'mid',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'members' => [
                'story',
            ],
        ],
    ];
    protected const string FALLBACK = \InfobipSDK\DTOs\N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181\ReplyToInstagramDmInboundContent::class;
}
