<?php

declare(strict_types=1);

namespace InfobipSDK\GetParams\Subscriptions\Resource1\Certificates;

final class Status extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'direction' => 'direction',
            'page' => 'page',
            'search' => 'search',
            'size' => 'size',
            'sortBy' => 'sortBy',
        ],
        'header' => [],
    ];

    public ?\InfobipSDK\Enums\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\SortDirection $direction;
    public ?string $page;
    public ?string $search;
    public ?string $size;
    public ?\InfobipSDK\Enums\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\CertificatesSortType $sortBy;
}
