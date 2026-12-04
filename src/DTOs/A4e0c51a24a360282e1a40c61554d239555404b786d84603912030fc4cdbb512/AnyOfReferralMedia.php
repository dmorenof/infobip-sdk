<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\A4e0c51a24a360282e1a40c61554d239555404b786d84603912030fc4cdbb512;

final class AnyOfReferralMedia extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\A4e0c51a24a360282e1a40c61554d239555404b786d84603912030fc4cdbb512\ReferralMediaImage::class, \InfobipSDK\DTOs\A4e0c51a24a360282e1a40c61554d239555404b786d84603912030fc4cdbb512\ReferralMediaVideo::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'type' => [
                    'IMAGE',
                    'VIDEO',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'type' => [
                    'IMAGE',
                    'VIDEO',
                ],
            ],
        ],
    ];
    protected const string DISCRIMINATOR_PROPERTY = 'type';
    protected const array DISCRIMINATOR_MAPPING = [
        'IMAGE' => 'InfobipSDK\\DTOs\\A4e0c51a24a360282e1a40c61554d239555404b786d84603912030fc4cdbb512\\ReferralMediaImage',
        'VIDEO' => 'InfobipSDK\\DTOs\\A4e0c51a24a360282e1a40c61554d239555404b786d84603912030fc4cdbb512\\ReferralMediaVideo',
        'a4e0c51a24a360282e1a40c61554d239555404b786d84603912030fc4cdbb512.ReferralMediaImage' => 'InfobipSDK\\DTOs\\A4e0c51a24a360282e1a40c61554d239555404b786d84603912030fc4cdbb512\\ReferralMediaImage',
        'a4e0c51a24a360282e1a40c61554d239555404b786d84603912030fc4cdbb512.ReferralMediaVideo' => 'InfobipSDK\\DTOs\\A4e0c51a24a360282e1a40c61554d239555404b786d84603912030fc4cdbb512\\ReferralMediaVideo',
    ];
}
