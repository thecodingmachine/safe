<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Safe\Exceptions\FilesystemException;

class ErrorHandlingTest extends TestCase
{
    private const MISSING_FILE = __DIR__ . '/does-not-exist.txt';

    public function testMessageIsKeptWhenGlobalHandlerSwallowsTheError(): void
    {
        $seen = [];
        set_error_handler(function (int $type, string $message) use (&$seen): bool {
            $seen[] = $message;
            return true;
        });
        try {
            \Safe\file_get_contents(self::MISSING_FILE);
            $this->fail('Expected a FilesystemException');
        } catch (FilesystemException $e) {
            $this->assertStringContainsString('Failed to open stream', $e->getMessage());
            $this->assertSame(E_WARNING, $e->getSeverity());
            $this->assertCount(1, $seen, 'The global handler must still see the warning');
            $this->assertSame($e->getMessage(), $seen[0]);
        } finally {
            restore_error_handler();
        }
    }

    public function testExceptionThrownByGlobalHandlerPropagates(): void
    {
        $this->expectException(\DomainException::class);
        $this->expectExceptionMessageMatches('/Failed to open stream/');
        set_error_handler(function (int $type, string $message): bool {
            throw new \DomainException($message);
        });
        try {
            \Safe\file_get_contents(self::MISSING_FILE);
        } finally {
            restore_error_handler();
        }
    }

    public function testGlobalHandlerIsActiveAgainAfterTheCall(): void
    {
        $handler = static fn (): bool => true;
        set_error_handler($handler);
        try {
            try {
                \Safe\file_get_contents(self::MISSING_FILE);
            } catch (FilesystemException) {
            }
            \Safe\file_get_contents(__FILE__);

            $this->assertSame($handler, set_error_handler(null));
        } finally {
            restore_error_handler();
            restore_error_handler();
        }
    }

    public function testWarningStillReachesPhpWithoutGlobalHandler(): void
    {
        set_error_handler(null);
        try {
            error_clear_last();
            try {
                @\Safe\file_get_contents(self::MISSING_FILE);
                $this->fail('Expected a FilesystemException');
            } catch (FilesystemException $e) {
                $this->assertSame($e->getMessage(), error_get_last()['message'] ?? null);
            }
        } finally {
            restore_error_handler();
        }
    }
}
