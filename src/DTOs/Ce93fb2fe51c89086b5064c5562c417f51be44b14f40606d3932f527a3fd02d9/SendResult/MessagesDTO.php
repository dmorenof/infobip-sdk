<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\Ce93fb2fe51c89086b5064c5562c417f51be44b14f40606d3932f527a3fd02d9\SendResult;

final class MessagesDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1b\MessageResultBcc::class, \InfobipSDK\DTOs\Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1b\MessageResultCc::class, \InfobipSDK\DTOs\Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1b\MessageResultTo::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'members' => [
                'bcc',
                'messageId',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'members' => [
                'cc',
                'messageId',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'members' => [
                'messageId',
                'to',
            ],
        ],
    ];
}
