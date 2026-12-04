<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5;

/**
 * Paragraph
 *
 * Paragraph component.
 */
final class Paragraph extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'value',
    ];

    protected const array VALIDATION = [
        'value' => [
            'minLength' => 9,
            'maxLength' => 400,
        ],
    ];

    /**
     * Paragraph text.
     */
    public string $value {
        set {
            $this->assigning('value', $value);
            $this->value = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'value' => is_string($value) ? $this->value = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
