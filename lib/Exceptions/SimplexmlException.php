<?php

namespace Safe\Exceptions;

class SimplexmlException extends \ErrorException implements SafeExceptionInterface
{
    /**
     * @param array{type?: int, message?: string, file?: string, line?: int}|null $error defaults to error_get_last()
     */
    public static function createFromPhpError(?array $error = null): self
    {
        $error ??= \error_get_last();
        return new self(
            $error['message'] ?? 'An error occurred',
            0,
            $error['type'] ?? 1,
            $error['file'] ?? null,
            $error['line'] ?? null,
        );
    }
}
