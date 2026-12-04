<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8;

/**
 * AnnouncementCallee
 *
 * Announcement to be played to a callee before connecting them to a caller.
 */
final class AnnouncementCallee extends \SDKGenerator\Runtime\DTO
{
    /**
     * ID of an audio file played to a callee. Required if `fileUrl` is not provided.
     */
    public string $fileId;
    /**
     * URL of an audio file played to a callee. Required if `fileId` is not provided.
     */
    public string $fileUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fileId' => is_string($value) ? $this->fileId = $value : parent::assignMember($name, $value),
            'fileUrl' => is_string($value) ? $this->fileUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
