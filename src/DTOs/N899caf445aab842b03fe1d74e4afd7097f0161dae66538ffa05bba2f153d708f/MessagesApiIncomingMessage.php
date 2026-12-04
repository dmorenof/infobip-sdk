<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f;

/**
 * MessagesApiIncomingMessage
 */
final class MessagesApiIncomingMessage extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'results',
    ];

    /**
     * Incoming messages
     */
    public \InfobipSDK\Collections\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f\MessagesApiIncomingMessage\ResultsCollection $results;
}
