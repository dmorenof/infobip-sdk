<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698ab;

/**
 * UpdateFormFieldApiRequest
 *
 * Fields attached to a form.
 */
final class UpdateFormFieldApiRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'fieldId',
        'isRequired',
    ];

    public \InfobipSDK\Collections\N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698ab\UpdateFormFieldApiRequest\ConditionsCollection $conditions;
    public string $fieldId;
    public bool $isRequired;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'conditions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->conditions = new \InfobipSDK\Collections\N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698ab\UpdateFormFieldApiRequest\ConditionsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \InfobipSDK\DTOs\N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698ab\UpdateFieldConditionApiRequest::class)) : parent::assignMember($name, $value),
            'fieldId' => is_string($value) ? $this->fieldId = $value : parent::assignMember($name, $value),
            'isRequired' => is_bool($value) ? $this->isRequired = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
