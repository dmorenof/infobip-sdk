<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f;

final class OneOfSubscriptionRequest extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\AgentOsSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\AppleMessagesForBusinessSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\BlocklistSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\CustomerEngagementSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\EmailSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\FacebookSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\InstagramSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\KakaoAlimSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\KakaoBrandMessageSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\LineSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\MmsSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\MobileIdentitySubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\MobilePushSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\NumberLookupSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\OpenChannelSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\RcsSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\RegistrationSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\SmsSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\ViberSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\VoiceVideoSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\WebPushSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\WhatsappSubscriptionRequest::class, \InfobipSDK\DTOs\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f\ZaloSubscriptionRequest::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'events' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'CONTEXT_MEMORY_FACTS_UPDATED',
                                'CONTEXT_MEMORY_SENTIMENT_UPDATED',
                                'CONTEXT_MEMORY_SUMMARY_UPDATED',
                                'CONTEXT_MEMORY_TOPIC_UPDATED',
                                'CONTEXT_PERSON_SUMMARY_UPDATED',
                                'CONVERSATION_AGENT_STATUS_UPDATED',
                                'CONVERSATION_ASSIGNMENT_UPDATED',
                                'CONVERSATION_CREATED',
                                'CONVERSATION_CUSTOMER_UPDATED',
                                'CONVERSATION_FORM_FIELD_UPDATED',
                                'CONVERSATION_FORM_UPDATED',
                                'CONVERSATION_MESSAGE_DELETED',
                                'CONVERSATION_MESSAGE_RECEIVED',
                                'CONVERSATION_MESSAGE_SENT',
                                'CONVERSATION_MESSAGE_UPDATED',
                                'CONVERSATION_NOTE_ADDED',
                                'CONVERSATION_NOTE_REMOVED',
                                'CONVERSATION_NOTE_UPDATED',
                                'CONVERSATION_PRIORITY_UPDATED',
                                'CONVERSATION_QUEUE_UPDATED',
                                'CONVERSATION_SLA_POLICY_UPDATED',
                                'CONVERSATION_STATUS_UPDATED',
                                'CONVERSATION_SUMMARY_UPDATED',
                                'CONVERSATION_TAG_ADDED',
                                'CONVERSATION_TAG_REMOVED',
                                'CONVERSATION_TOPIC_UPDATED',
                                'MOBILE_APP_APP_LAUNCH',
                                'MOBILE_APP_DEPERSONALIZE',
                                'MOBILE_APP_INSTALL',
                                'MOBILE_APP_PERSONALIZE',
                                'MOBILE_APP_UNINSTALL',
                                'PEOPLE_CUSTOM_AND_TEMPLATE_EVENTS',
                                'PERSON_ATTRIBUTE_CHANGED',
                                'PERSON_CONTACT_INFORMATION_CREATED',
                                'PERSON_CONTACT_INFORMATION_DELETED',
                                'PERSON_CONTACT_INFORMATION_UPDATED',
                                'PERSON_CREATED',
                                'PERSON_DELETED',
                                'PERSON_MERGED',
                                'PERSON_TAG_ADDED',
                                'PERSON_TAG_DELETED',
                                'WEB_SDK_PAGE_VIEW',
                                'WEB_SDK_SESSION_ENDED',
                                'WEB_SDK_SESSION_STARTED',
                            ],
                        ],
                    ],
                    'rules' => [
                        'minItems' => 0,
                        'maxItems' => 255,
                    ],
                ],
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'events' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'CONTEXT_MEMORY_FACTS_UPDATED',
                                'CONTEXT_MEMORY_SENTIMENT_UPDATED',
                                'CONTEXT_MEMORY_SUMMARY_UPDATED',
                                'CONTEXT_MEMORY_TOPIC_UPDATED',
                                'CONTEXT_PERSON_SUMMARY_UPDATED',
                                'CONVERSATION_AGENT_STATUS_UPDATED',
                                'CONVERSATION_ASSIGNMENT_UPDATED',
                                'CONVERSATION_CREATED',
                                'CONVERSATION_CUSTOMER_UPDATED',
                                'CONVERSATION_FORM_FIELD_UPDATED',
                                'CONVERSATION_FORM_UPDATED',
                                'CONVERSATION_MESSAGE_DELETED',
                                'CONVERSATION_MESSAGE_RECEIVED',
                                'CONVERSATION_MESSAGE_SENT',
                                'CONVERSATION_MESSAGE_UPDATED',
                                'CONVERSATION_NOTE_ADDED',
                                'CONVERSATION_NOTE_REMOVED',
                                'CONVERSATION_NOTE_UPDATED',
                                'CONVERSATION_PRIORITY_UPDATED',
                                'CONVERSATION_QUEUE_UPDATED',
                                'CONVERSATION_SLA_POLICY_UPDATED',
                                'CONVERSATION_STATUS_UPDATED',
                                'CONVERSATION_SUMMARY_UPDATED',
                                'CONVERSATION_TAG_ADDED',
                                'CONVERSATION_TAG_REMOVED',
                                'CONVERSATION_TOPIC_UPDATED',
                                'MOBILE_APP_APP_LAUNCH',
                                'MOBILE_APP_DEPERSONALIZE',
                                'MOBILE_APP_INSTALL',
                                'MOBILE_APP_PERSONALIZE',
                                'MOBILE_APP_UNINSTALL',
                                'PEOPLE_CUSTOM_AND_TEMPLATE_EVENTS',
                                'PERSON_ATTRIBUTE_CHANGED',
                                'PERSON_CONTACT_INFORMATION_CREATED',
                                'PERSON_CONTACT_INFORMATION_DELETED',
                                'PERSON_CONTACT_INFORMATION_UPDATED',
                                'PERSON_CREATED',
                                'PERSON_DELETED',
                                'PERSON_MERGED',
                                'PERSON_TAG_ADDED',
                                'PERSON_TAG_DELETED',
                                'WEB_SDK_PAGE_VIEW',
                                'WEB_SDK_SESSION_ENDED',
                                'WEB_SDK_SESSION_STARTED',
                            ],
                        ],
                    ],
                    'rules' => [
                        'minItems' => 0,
                        'maxItems' => 255,
                    ],
                ],
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'events' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'ARTIFICIAL_CLICK',
                                'CLICK',
                                'COMPLAINT',
                                'DELIVERY',
                                'HIGH_BOUNCE_RATE_BLOCKED',
                                'HIGH_BOUNCE_RATE_WARNING',
                                'LATE_BOUNCE',
                                'OPEN',
                                'UNSUBSCRIBE',
                            ],
                        ],
                    ],
                    'rules' => [
                        'minItems' => 0,
                        'maxItems' => 255,
                    ],
                ],
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'events' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'DELIVERY',
                                'INBOUND_MESSAGE',
                            ],
                        ],
                    ],
                    'rules' => [
                        'minItems' => 0,
                        'maxItems' => 255,
                    ],
                ],
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'events' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'DELIVERY',
                            ],
                        ],
                    ],
                    'rules' => [
                        'minItems' => 0,
                        'maxItems' => 255,
                    ],
                ],
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'events' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'CLICK',
                                'DELIVERY',
                            ],
                        ],
                    ],
                    'rules' => [
                        'minItems' => 0,
                        'maxItems' => 255,
                    ],
                ],
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'events' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'DELIVERY',
                                'INBOUND_MESSAGE',
                            ],
                        ],
                    ],
                    'rules' => [
                        'minItems' => 0,
                        'maxItems' => 255,
                    ],
                ],
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'events' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'DELIVERY',
                                'SEEN',
                                'SENT',
                            ],
                        ],
                    ],
                    'rules' => [
                        'minItems' => 0,
                        'maxItems' => 255,
                    ],
                ],
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'events' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'NUMBER_LOOKUP',
                            ],
                        ],
                    ],
                    'rules' => [
                        'minItems' => 0,
                        'maxItems' => 255,
                    ],
                ],
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'events' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'CAP_CHECK',
                                'CLICK',
                                'CONVERSATION_STARTED',
                                'DELIVERY',
                                'INBOUND_MESSAGE',
                                'PROVIDER_UPDATE',
                                'SEEN',
                                'SENDER_LAUNCH_UPDATE',
                                'SENDER_UPDATE',
                                'SUGGESTION',
                                'TEMPLATE_UPDATE',
                                'TEST_NUMBER_UPDATE',
                                'TYPING_INDICATOR',
                            ],
                        ],
                    ],
                    'rules' => [
                        'minItems' => 0,
                        'maxItems' => 255,
                    ],
                ],
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'events' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'AI_CAMPAIGN_BUILDER',
                                'AI_CAMPAIGN_FEEDBACK',
                                'BRAND_AUTH_UPDATE',
                                'BRAND_STATUS_UPDATE',
                                'BRAND_VET_UPDATE',
                                'CAMPAIGN_NETWORK_STATUS_UPDATE',
                                'CAMPAIGN_STATUS_UPDATE',
                                'RESOURCE_REQUEST_FOC_DATE_CHANGE',
                                'RESOURCE_REQUEST_REMINDER',
                                'RESOURCE_REQUEST_STATUS_UPDATE',
                            ],
                        ],
                    ],
                    'rules' => [
                        'minItems' => 0,
                        'maxItems' => 255,
                    ],
                ],
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'events' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'CLICK',
                                'CONSENT_UPDATE',
                                'DELIVERY',
                                'INBOUND_MESSAGE',
                                'SEEN',
                                'TEMPLATE_UPDATE',
                            ],
                        ],
                    ],
                    'rules' => [
                        'minItems' => 0,
                        'maxItems' => 255,
                    ],
                ],
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'events' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'APPLICATION_TRANSFER_FAILED',
                                'APPLICATION_TRANSFER_FINISHED',
                                'APPLICATION_TRANSFER_REQUESTED',
                                'BULK_CALL_STATUS',
                                'CALL_DISCONNECTED',
                                'CALL_ESTABLISHED',
                                'CALL_FAILED',
                                'CALL_FINISHED',
                                'CALL_MEDIA_CHANGED',
                                'CALL_PRE_ESTABLISHED',
                                'CALL_RECEIVED',
                                'CALL_RECONNECTED',
                                'CALL_RECORDING_DELETED',
                                'CALL_RECORDING_FAILED',
                                'CALL_RECORDING_READY',
                                'CALL_RECORDING_STARTED',
                                'CALL_RECORDING_STOPPED',
                                'CALL_RINGING',
                                'CALL_STARTED',
                                'CONFERENCE_COMPOSITION_FAILED',
                                'CONFERENCE_COMPOSITION_FINISHED',
                                'CONFERENCE_CREATED',
                                'CONFERENCE_FINISHED',
                                'CONFERENCE_RECORDING_DELETED',
                                'CONFERENCE_RECORDING_FAILED',
                                'CONFERENCE_RECORDING_READY',
                                'CONFERENCE_RECORDING_STARTED',
                                'CONFERENCE_RECORDING_STOPPED',
                                'DELIVERY',
                                'DIALOG_COMPOSITION_FAILED',
                                'DIALOG_COMPOSITION_FINISHED',
                                'DIALOG_CREATED',
                                'DIALOG_ESTABLISHED',
                                'DIALOG_FAILED',
                                'DIALOG_FINISHED',
                                'DIALOG_RECORDING_DELETED',
                                'DIALOG_RECORDING_FAILED',
                                'DIALOG_RECORDING_READY',
                                'DIALOG_RECORDING_STARTED',
                                'DIALOG_RECORDING_STOPPED',
                                'DIALOG_TRANSFER_FAILED',
                                'DIALOG_TRANSFER_FINISHED',
                                'DIALOG_TRANSFER_REQUESTED',
                                'DTMF_CAPTURED',
                                'ERROR',
                                'MACHINE_DETECTION_FAILED',
                                'MACHINE_DETECTION_FINISHED',
                                'MACHINE_MESSAGE_DETECTION_FAILED',
                                'MACHINE_MESSAGE_DETECTION_FINISHED',
                                'MEDIA_STREAM_FAILED',
                                'MEDIA_STREAM_FINISHED',
                                'MEDIA_STREAM_STARTED',
                                'MISSED_CALL',
                                'NUMBER_MASKING',
                                'PARTICIPANT_JOINED',
                                'PARTICIPANT_JOINING',
                                'PARTICIPANT_JOIN_FAILED',
                                'PARTICIPANT_MEDIA_CHANGED',
                                'PARTICIPANT_RECORDING_FAILED',
                                'PARTICIPANT_REMOVED',
                                'PARTICIPANT_ROLE_CHANGED',
                                'PARTICIPANT_ROLE_CHANGE_FAILED',
                                'PARTICIPANT_STARTED_TALKING',
                                'PARTICIPANT_STOPPED_TALKING',
                                'PLAY_FINISHED',
                                'SAY_FINISHED',
                                'SILENT_VERIFICATION_DELIVERY',
                                'SPEECH_CAPTURED',
                                'TRANSCRIPTION',
                            ],
                        ],
                    ],
                    'rules' => [
                        'minItems' => 0,
                        'maxItems' => 255,
                    ],
                ],
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'events' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'DELIVERY',
                            ],
                        ],
                    ],
                    'rules' => [
                        'minItems' => 0,
                        'maxItems' => 255,
                    ],
                ],
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'events' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'ACCOUNT_REGISTRATION',
                                'ACCOUNT_UPDATE_NOTIFICATION',
                                'BILLING',
                                'BUSINESS_APP_CONTACT_SYNC',
                                'BUSINESS_APP_MESSAGE_ECHO',
                                'BUSINESS_APP_MESSAGE_HISTORY',
                                'CLICK',
                                'DELIVERY',
                                'IDENTITY_CHANGE',
                                'INBOUND_MESSAGE',
                                'MARKETING_SUBSCRIPTION_UPDATE',
                                'PAYMENT_STATUS',
                                'SEEN',
                                'TEMPLATE_UPDATE',
                            ],
                        ],
                    ],
                    'rules' => [
                        'minItems' => 0,
                        'maxItems' => 255,
                    ],
                ],
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'events',
                'profile',
                'subscriptionId',
            ],
            'deep' => [
                'events' => [
                    'json' => [
                        'array',
                    ],
                    'items' => [
                        'json' => [
                            'string',
                        ],
                        'rules' => [
                            'enum' => [
                                'CLICK',
                                'DELIVERY',
                                'INBOUND_MESSAGE',
                                'TEMPLATE_UPDATE',
                            ],
                        ],
                    ],
                    'rules' => [
                        'minItems' => 0,
                        'maxItems' => 255,
                    ],
                ],
                'profile' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'profileId',
                    ],
                    'enum' => [
                        'enabledSSLProtocols' => [
                            'TLSv1.2',
                            'TLSv1.3',
                        ],
                    ],
                    'deep' => [
                        'security' => [
                            'json' => [
                                'object',
                            ],
                            'required' => [
                                'authId',
                            ],
                            'enum' => [
                                'type' => [
                                    'BASIC',
                                    'HMAC',
                                    'OAUTH',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'criteria',
                'events',
                'keywords',
                'name',
                'profile',
                'resources',
                'subscriptionGroupId',
                'subscriptionId',
                'users',
            ],
        ],
    ];
}
