<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\D0ee6832b8ae2ba6d1bb41f4a297ed26f313a0be247c3016b7bdbb963195d2de;

/**
 * BatchDeleteResult
 */
final class BatchDeleteResult extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'status' => [
            'format' => 'int32',
        ],
    ];

    /**
     * List of errors
     */
    public \InfobipSDK\Collections\N2a46bdef7a59052adf56f3586860f3d5ab1636f1aff3d3f91907d1203b8dad63\BatchUpdateResult\ErrorsCollection $errors;
    public \InfobipSDK\DTOs\D0ee6832b8ae2ba6d1bb41f4a297ed26f313a0be247c3016b7bdbb963195d2de\BatchDeleteResult\QueryDTO $query;
    /**
     * HTTP status
     * Format: int32
     */
    public int $status {
        set {
            $this->assigning('status', $value);
            $this->status = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'errors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->errors = new \InfobipSDK\Collections\N2a46bdef7a59052adf56f3586860f3d5ab1636f1aff3d3f91907d1203b8dad63\BatchUpdateResult\ErrorsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \InfobipSDK\DTOs\N3206ab1528b990358dc5d8da723b52b5db6e1d582712d39b5ed66ac5c4b1e84f\BatchOperationError::class)) : parent::assignMember($name, $value),
            'status' => is_int($value) ? $this->status = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
