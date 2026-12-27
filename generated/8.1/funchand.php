<?php

namespace Safe;

use Safe\Exceptions\FunchandException;

/**
 * @param callable(): void $callback
 * @param mixed $args
 * @throws FunchandException
 *
 */
function register_tick_function(callable $callback, ...$args): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($args !== []) {
            $safeResult = \register_tick_function($callback, ...$args);
        } else {
            $safeResult = \register_tick_function($callback);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FunchandException::createFromPhpError($safeErrorCapture->lastError());
    }
}
