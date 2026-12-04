<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0;

final class AnyOfBadRequestResponse extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0\CustomBadRequestResponse::class, \InfobipSDK\DTOs\N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0\ExceptionResponse::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'detail',
                'instance',
                'status',
                'title',
                'type',
            ],
        ],
        [
            'json' => [
                'object',
            ],
        ],
    ];
}
