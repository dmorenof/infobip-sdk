<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2\BillingUsageMetadata;

/**
 * Originally requested time period referenced in the response.
 */
final class RequestedPeriodDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'sentSince',
        'sentUntil',
    ];

    /**
     * Start of the sent traffic date-time period (inclusive).
     * Example: "2023-04-01T00:00:00Z"
     * Format: date-time
     */
    public string $sentSince;
    /**
     * End of the sent traffic date-time period (exclusive).
     * Example: "2023-04-01T00:00:00Z"
     * Format: date-time
     */
    public string $sentUntil;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'sentSince' => is_string($value) ? $this->sentSince = $value : parent::assignMember($name, $value),
            'sentUntil' => is_string($value) ? $this->sentUntil = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
