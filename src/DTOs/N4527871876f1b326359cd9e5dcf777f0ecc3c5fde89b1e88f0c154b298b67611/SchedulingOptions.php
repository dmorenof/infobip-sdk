<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611;

/**
 * SchedulingOptions
 *
 * Scheduling object that allows setting up detailed time windows within which calls can be established. Note that calling time window is set in UTC timezone.
 */
final class SchedulingOptions extends \SDKGenerator\Runtime\DTO
{
    public \InfobipSDK\DTOs\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\TimeWindow $callingTimeWindow;
    /**
     * Scheduling start date and time.
     * Format: date-time
     */
    public string $startTime;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'callingTimeWindow' => $value instanceof \stdClass ? $this->callingTimeWindow = new \InfobipSDK\DTOs\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\TimeWindow($value) : parent::assignMember($name, $value),
            'startTime' => is_string($value) ? $this->startTime = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
