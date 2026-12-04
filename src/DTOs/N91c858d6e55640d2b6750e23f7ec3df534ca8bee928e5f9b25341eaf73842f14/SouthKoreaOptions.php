<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14;

/**
 * SouthKoreaOptions
 *
 * Use case dependent parameters for sending SMS to phone numbers registered in South Korea.
 */
final class SouthKoreaOptions extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'resellerCode' => [
            'format' => 'int32',
        ],
        'title' => [
            'minLength' => 0,
            'maxLength' => 66,
        ],
    ];

    /**
     * Reseller identification code: 9-digit registration number in the business registration certificate for South Korea. Resellers should submit this when sending.
     * Format: int32
     */
    public int $resellerCode {
        set {
            $this->assigning('resellerCode', $value);
            $this->resellerCode = $value;
        }
    }
    /**
     * Title of the message.
     */
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'resellerCode' => is_int($value) ? $this->resellerCode = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
