<?php

namespace Safe\Internal;

/**
 * Records the last PHP error raised while it is active and passes every error on to the
 * handler that was active before, so an application's global handler still sees them.
 * That handler is called for every error level, whatever mask it was registered with.
 *
 * Code running during the native call (callbacks, stream wrappers, other fibers) can leave
 * its own handler on top of the capture. PHP can only remove the topmost handler, so a
 * released capture stays below it, only passing errors on, until a later capture finds it
 * on top and removes it.
 *
 * @internal
 */
final class ErrorCapture
{
    /** @var array{type?: int, message?: string, file?: string, line?: int} */
    private array $lastError = [];

    /** @var callable|null */
    private $previous;

    private bool $released = false;

    public function __construct()
    {
        self::removeReleasedFromTop();
        $this->previous = \set_error_handler($this);
    }

    public function __invoke(int $type, string $message, string $file, int $line): bool
    {
        if (!$this->released) {
            $this->lastError = ['type' => $type, 'message' => $message, 'file' => $file, 'line' => $line];
        }
        return $this->previous !== null && ($this->previous)($type, $message, $file, $line) !== false;
    }

    public function release(): void
    {
        $this->released = true;
        self::removeReleasedFromTop();
    }

    /**
     * @return array{type?: int, message?: string, file?: string, line?: int} empty when no error was raised
     */
    public function lastError(): array
    {
        return $this->lastError;
    }

    private static function removeReleasedFromTop(): void
    {
        while (($active = self::activeHandler()) instanceof self && $active->released) {
            \restore_error_handler();
        }
    }

    private static function activeHandler(): ?callable
    {
        $handler = \set_error_handler(null);
        \restore_error_handler();
        return $handler;
    }
}
