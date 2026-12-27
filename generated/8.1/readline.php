<?php

namespace Safe;

use Safe\Exceptions\ReadlineException;

/**
 * @param string $prompt
 * @throws ReadlineException
 *
 */
function readline_add_history(string $prompt): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \readline_add_history($prompt);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ReadlineException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $prompt
 * @param callable $callback
 * @throws ReadlineException
 *
 */
function readline_callback_handler_install(string $prompt, callable $callback): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \readline_callback_handler_install($prompt, $callback);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ReadlineException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @throws ReadlineException
 *
 */
function readline_clear_history(): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \readline_clear_history();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ReadlineException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param callable $callback
 * @throws ReadlineException
 *
 */
function readline_completion_function(callable $callback): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \readline_completion_function($callback);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ReadlineException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param null|string $filename
 * @throws ReadlineException
 *
 */
function readline_read_history(?string $filename = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($filename !== null) {
            $safeResult = \readline_read_history($filename);
        } else {
            $safeResult = \readline_read_history();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ReadlineException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param null|string $filename
 * @throws ReadlineException
 *
 */
function readline_write_history(?string $filename = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($filename !== null) {
            $safeResult = \readline_write_history($filename);
        } else {
            $safeResult = \readline_write_history();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ReadlineException::createFromPhpError($safeErrorCapture->lastError());
    }
}
