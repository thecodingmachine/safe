<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

class ErrorHandlerStackTest extends TestCase
{
    private const SCHEME = 'safe-hook';

    /** @var \Closure(\Closure(): void): void */
    private \Closure $setHook;

    private int $initialDepth;

    protected function setUp(): void
    {
        $this->initialDepth = count(self::handlerStack());
        $wrapper = new class {
            /** @var \Closure(): void */
            public static \Closure $onOpen;

            /** @var resource|null */
            public $context;

            public function stream_open(): bool
            {
                (self::$onOpen)();
                return true;
            }

            public function stream_read(): string
            {
                return '';
            }

            public function stream_eof(): bool
            {
                return true;
            }

            /** @return array<string, int> */
            public function stream_stat(): array
            {
                return [];
            }
        };
        stream_wrapper_register(self::SCHEME, $wrapper::class);
        $this->setHook = static function (\Closure $hook) use ($wrapper): void {
            $wrapper::$onOpen = $hook;
        };
    }

    protected function tearDown(): void
    {
        stream_wrapper_unregister(self::SCHEME);
        while (count(self::handlerStack()) > $this->initialDepth) {
            restore_error_handler();
        }
    }

    public function testHandlerInstalledDuringTheCallStaysActive(): void
    {
        $inner = static fn (): bool => true;

        $this->callWithHook(static function () use ($inner): void {
            set_error_handler($inner);
        });

        $this->assertSame($inner, self::activeHandler());
    }

    public function testErrorsReachTheOuterHandlerOnceTheInnerOneIsRestored(): void
    {
        $seen = [];
        set_error_handler(static function (int $type, string $message) use (&$seen): bool {
            $seen[] = $message;
            return true;
        });
        $this->callWithHook(static function (): void {
            set_error_handler(static fn (): bool => true);
        });

        restore_error_handler();
        trigger_error('after the call', E_USER_WARNING);

        $this->assertSame(['after the call'], $seen);
    }

    public function testBuriedCaptureIsRemovedByTheNextCall(): void
    {
        $outer = static fn (): bool => true;
        set_error_handler($outer);
        $this->callWithHook(static function (): void {
            set_error_handler(static fn (): bool => true);
        });

        restore_error_handler();
        \Safe\file_get_contents(__FILE__);

        $this->assertSame($outer, self::activeHandler());
        $this->assertCount($this->initialDepth + 1, self::handlerStack());
    }

    public function testOuterHandlerSurvivesARestoreDuringTheCall(): void
    {
        $outer = static fn (): bool => true;
        set_error_handler($outer);

        $this->callWithHook(static function (): void {
            restore_error_handler();
        });

        $this->assertSame($outer, self::activeHandler());
    }

    public function testHandlerInstalledWhileAFiberIsSuspendedStaysActive(): void
    {
        $handler = static fn (): bool => true;
        $fiber = new \Fiber(function (): void {
            $this->callWithHook(static function (): void {
                \Fiber::suspend();
            });
        });
        $fiber->start();
        set_error_handler($handler);
        $fiber->resume();

        $this->assertSame($handler, self::activeHandler());
    }

    public function testOverlappingFibersLeaveNoHandlerBehind(): void
    {
        $handler = static fn (): bool => true;
        set_error_handler($handler);
        $call = function (): void {
            $this->callWithHook(static function (): void {
                \Fiber::suspend();
            });
        };
        $first = new \Fiber($call);
        $second = new \Fiber($call);
        $first->start();
        $second->start();
        $first->resume();
        $second->resume();

        $this->assertSame($handler, self::activeHandler());
        $this->assertCount($this->initialDepth + 1, self::handlerStack());
    }

    /** @param \Closure(): void $hook */
    private function callWithHook(\Closure $hook): void
    {
        ($this->setHook)($hook);
        // PHP refuses to open the same user stream URL twice at once
        \Safe\file_get_contents(self::SCHEME . '://' . spl_object_id($hook));
    }

    private static function activeHandler(): ?callable
    {
        $handler = set_error_handler(null);
        restore_error_handler();
        return $handler;
    }

    /**
     * Unwinds the stack to read it and rebuilds it afterwards.
     *
     * @return list<callable>
     */
    private static function handlerStack(): array
    {
        $handlers = [];
        while (($handler = self::activeHandler()) !== null) {
            $handlers[] = $handler;
            restore_error_handler();
        }
        foreach (array_reverse($handlers) as $handler) {
            set_error_handler($handler);
        }
        return $handlers;
    }
}
