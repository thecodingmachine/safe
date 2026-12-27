<?php

namespace Safe;

use Safe\Exceptions\OutcontrolException;

/**
 * @throws OutcontrolException
 *
 */
function ob_clean(): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ob_clean();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw OutcontrolException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @throws OutcontrolException
 *
 */
function ob_end_clean(): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ob_end_clean();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw OutcontrolException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @throws OutcontrolException
 *
 */
function ob_end_flush(): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ob_end_flush();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw OutcontrolException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @throws OutcontrolException
 *
 */
function ob_flush(): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ob_flush();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw OutcontrolException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @return string
 * @throws OutcontrolException
 *
 */
function ob_get_clean(): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ob_get_clean();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw OutcontrolException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return string
 * @throws OutcontrolException
 *
 */
function ob_get_flush(): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ob_get_flush();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw OutcontrolException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param array|callable|null|string $callback
 * @param int $chunk_size
 * @param int $flags
 * @throws OutcontrolException
 *
 */
function ob_start($callback = null, int $chunk_size = 0, int $flags = PHP_OUTPUT_HANDLER_STDFLAGS): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($flags !== PHP_OUTPUT_HANDLER_STDFLAGS) {
            $safeResult = \ob_start($callback, $chunk_size, $flags);
        } elseif ($chunk_size !== 0) {
            $safeResult = \ob_start($callback, $chunk_size);
        } elseif ($callback !== null) {
            $safeResult = \ob_start($callback);
        } else {
            $safeResult = \ob_start();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw OutcontrolException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $name
 * @param string $value
 * @throws OutcontrolException
 *
 */
function output_add_rewrite_var(string $name, string $value): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \output_add_rewrite_var($name, $value);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw OutcontrolException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @throws OutcontrolException
 *
 */
function output_reset_rewrite_vars(): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \output_reset_rewrite_vars();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw OutcontrolException::createFromPhpError($safeErrorCapture->lastError());
    }
}
