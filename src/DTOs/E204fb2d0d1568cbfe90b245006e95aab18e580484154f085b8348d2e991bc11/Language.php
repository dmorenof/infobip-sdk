<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11;

/**
 * Language
 *
 * By setting the `languageCode` parameter you can send your language specific characters
 */
final class Language extends \SDKGenerator\Runtime\DTO
{
    public \InfobipSDK\Enums\E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11\LanguageCode $languageCode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'languageCode' => is_string($value) ? $this->languageCode = \InfobipSDK\Enums\E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11\LanguageCode::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
