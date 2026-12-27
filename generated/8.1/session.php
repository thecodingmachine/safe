<?php

namespace Safe;

use Safe\Exceptions\SessionException;

/**
 * @throws SessionException
 *
 */
function session_abort(): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \session_abort();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SessionException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int|null $value
 * @return int
 * @throws SessionException
 *
 */
function session_cache_expire(?int $value = null): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($value !== null) {
            $safeResult = \session_cache_expire($value);
        } else {
            $safeResult = \session_cache_expire();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SessionException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param null|string $value
 * @return string
 * @throws SessionException
 *
 */
function session_cache_limiter(?string $value = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($value !== null) {
            $safeResult = \session_cache_limiter($value);
        } else {
            $safeResult = \session_cache_limiter();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SessionException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $prefix
 * @return string
 * @throws SessionException
 *
 */
function session_create_id(string $prefix = ""): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \session_create_id($prefix);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SessionException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $data
 * @throws SessionException
 *
 */
function session_decode(string $data): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \session_decode($data);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SessionException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @throws SessionException
 *
 */
function session_destroy(): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \session_destroy();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SessionException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @return string
 * @throws SessionException
 *
 */
function session_encode(): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \session_encode();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SessionException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return int
 * @throws SessionException
 *
 */
function session_gc(): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \session_gc();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SessionException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param null|string $id
 * @return string
 * @throws SessionException
 *
 */
function session_id(?string $id = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($id !== null) {
            $safeResult = \session_id($id);
        } else {
            $safeResult = \session_id();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SessionException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param null|string $module
 * @return string
 * @throws SessionException
 *
 */
function session_module_name(?string $module = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($module !== null) {
            $safeResult = \session_module_name($module);
        } else {
            $safeResult = \session_module_name();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SessionException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param null|string $name
 * @return non-falsy-string
 * @throws SessionException
 *
 */
function session_name(?string $name = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($name !== null) {
            $safeResult = \session_name($name);
        } else {
            $safeResult = \session_name();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SessionException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param bool $delete_old_session
 * @throws SessionException
 *
 */
function session_regenerate_id(bool $delete_old_session = false): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \session_regenerate_id($delete_old_session);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SessionException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @throws SessionException
 *
 */
function session_reset(): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \session_reset();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SessionException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param null|string $path
 * @return string
 * @throws SessionException
 *
 */
function session_save_path(?string $path = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($path !== null) {
            $safeResult = \session_save_path($path);
        } else {
            $safeResult = \session_save_path();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SessionException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param array $options
 * @throws SessionException
 *
 */
function session_start(array $options = []): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \session_start($options);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SessionException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @throws SessionException
 *
 */
function session_unset(): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \session_unset();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SessionException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @throws SessionException
 *
 */
function session_write_close(): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \session_write_close();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SessionException::createFromPhpError($safeErrorCapture->lastError());
    }
}
