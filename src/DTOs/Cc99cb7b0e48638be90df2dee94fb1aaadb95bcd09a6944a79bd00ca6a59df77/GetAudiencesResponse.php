<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77;

/**
 * GetAudiencesResponse
 */
final class GetAudiencesResponse extends \SDKGenerator\Runtime\DTO
{
    /**
     * List of custom audiences.
     */
    public \InfobipSDK\Collections\Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77\GetAudiencesResponse\AudiencesCollection $audiences;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'audiences' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->audiences = new \InfobipSDK\Collections\Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77\GetAudiencesResponse\AudiencesCollection(\SDKGenerator\Runtime\Hydrator::models($value, \InfobipSDK\DTOs\Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77\GetAudienceResponse::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
