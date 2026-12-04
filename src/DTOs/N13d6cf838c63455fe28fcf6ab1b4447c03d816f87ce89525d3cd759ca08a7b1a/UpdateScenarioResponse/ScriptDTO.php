<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\UpdateScenarioResponse;

final class ScriptDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\CallApi::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\Capture::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\Collect::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\Dial::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\DialToMany::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\DialToConversations::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\ForEachN13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\GoToN13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a::class, \InfobipSDK\Enums\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\Hangup::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\IfThenElse::class, \InfobipSDK\Enums\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\MachineDetection::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\AnsweringMachineDetection::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\Pause::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\Play::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\PlayFromRecording::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\PlayFromUpload::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\PlayTty::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\Record::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\RepeatWhile::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\Say::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\SendSms::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\SetVariable::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\SwitchCase::class, \InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\WhileDo::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'options',
                'request',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'capture',
                'speechOptions',
                'timeout',
            ],
            'enum' => [
                'sendToReports' => [
                    'ALWAYS',
                    'MASKED',
                    'NEVER',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'collectInto',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'dial',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'dialToMany',
                'options',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'dialToConversations',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'do',
                'for-each',
                'in',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'goTo',
            ],
        ],
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'enum' => [
                    'hangup',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'if',
            ],
        ],
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'enum' => [
                    'machineDetection',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'answeringMachineDetection',
                'onMachineDetected',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'pause',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'playFromUrl',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'playFromRecording',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'playFromUpload',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'playTty',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'record',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'repeat',
                'while',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'say',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'sendSms',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'setVariable',
                'value',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'case',
                'switch',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'do',
                'while',
            ],
        ],
    ];
}
