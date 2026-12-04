<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9;

final class OneOfBiometricData extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9\BiometricReference::class, \InfobipSDK\DTOs\N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9\BiometricVector::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'members' => [
                'reference',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'members' => [
                'vector',
            ],
        ],
    ];
}
