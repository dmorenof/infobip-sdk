<?php

declare(strict_types=1);

namespace SdkTests;

use InfobipSDK\Calls\Resource1\Files;
use InfobipSDK\Resources\Calls\Resource1\Files as FilesResource;
use InfobipSDK\Voice\Ivr\Resource1\Uploads;
use InfobipSDK\Voice\Masking\Resource1\Upload;
use PHPUnit\Framework\TestCase;

final class CallsFilesMigrationTest extends TestCase
{
    public function testTheDocumentedSuccessorsRemainCallableWithoutLegacyFacades(): void
    {
        self::assertTrue(method_exists(Files::class, 'get'));
        self::assertTrue(method_exists(Files::class, 'post'));
        $resource = new \ReflectionClass(FilesResource::class);
        foreach (['GET', 'POST'] as $method) {
            $operation = $resource->getConstant($method);
            self::assertIsArray($operation);
            self::assertSame($method, $operation['method']);
            self::assertSame('/calls/1/files', $operation['path']);
        }

        self::assertFalse(class_exists(Uploads::class));
        self::assertFalse(class_exists(Upload::class));
    }
}
