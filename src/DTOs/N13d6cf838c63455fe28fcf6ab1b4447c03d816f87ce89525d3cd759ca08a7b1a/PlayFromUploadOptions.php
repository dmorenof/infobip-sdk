<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a;

/**
 * PlayFromUploadOptions
 */
final class PlayFromUploadOptions extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'loopCount' => [
            'minimum' => 1,
            'maximum' => 10,
            'format' => 'int32',
        ],
    ];

    /**
     * Number of times the file will be played. Valid values are from 1 to 10.
     * Format: int32
     */
    public int $loopCount {
        set {
            $this->assigning('loopCount', $value);
            $this->loopCount = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'loopCount' => is_int($value) ? $this->loopCount = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
