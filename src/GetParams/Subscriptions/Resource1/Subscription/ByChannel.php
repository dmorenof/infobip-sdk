<?php

declare(strict_types=1);

namespace InfobipSDK\GetParams\Subscriptions\Resource1\Subscription;

final class ByChannel extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'applicationId' => 'applicationId',
            'callsConfigurationId' => 'callsConfigurationId',
            'channel' => 'channel',
            'entityId' => 'entityId',
            'page' => 'page',
            'resource' => 'resource',
            'size' => 'size',
            'user' => 'user',
        ],
        'header' => [],
    ];

    protected const array VALIDATION = [
        'applicationId' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'minLength' => 0,
                    'maxLength' => 255,
                ],
            ],
        ],
        'callsConfigurationId' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'minLength' => 0,
                    'maxLength' => 128,
                ],
            ],
        ],
        'entityId' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'minLength' => 0,
                    'maxLength' => 255,
                ],
            ],
        ],
        'resource' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'minLength' => 0,
                    'maxLength' => 255,
                ],
            ],
        ],
        'user' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'minLength' => 0,
                    'maxLength' => 255,
                ],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $applicationId;
    /** @var list<string>|null */
    public ?array $callsConfigurationId;
    public ?string $channel;
    /** @var list<string>|null */
    public ?array $entityId;
    public ?string $page;
    /** @var list<string>|null */
    public ?array $resource;
    public ?string $size;
    /** @var list<string>|null */
    public ?array $user;
}
