<?php

declare(strict_types=1);

namespace InfobipSDK\DeleteParams\Calls\Resource1\Recordings\Conferences;

final class ByConferenceId extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'location' => 'location',
        ],
        'header' => [],
    ];

    public ?\InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\RecordingLocation $location;
}
