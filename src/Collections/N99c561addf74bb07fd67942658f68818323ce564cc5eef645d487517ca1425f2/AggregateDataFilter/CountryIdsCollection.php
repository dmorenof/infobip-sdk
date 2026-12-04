<?php

declare(strict_types=1);

namespace InfobipSDK\Collections\N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2\AggregateDataFilter;

/** @extends \SDKGenerator\Runtime\TypedArray<int> */
final class CountryIdsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = 'integer';
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
    protected const array ITEM_VALIDATION = [
        'format' => 'int32',
    ];
}
