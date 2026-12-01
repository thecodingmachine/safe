<?php

namespace Safe;

use Safe\Exceptions\FunchandException;

/**
 * @param callable(): void $callback
 * @param mixed $args
 * @return bool
 *
 */
function register_tick_function(callable $callback, ...$args): bool
{
    error_clear_last();
    if ($args !== []) {
        $safeResult = \register_tick_function($callback, ...$args);
    } else {
        $safeResult = \register_tick_function($callback);
    }
    return $safeResult;
}
