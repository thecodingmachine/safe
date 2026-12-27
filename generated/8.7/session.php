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
 * @return false|int
 *
 */
function session_cache_expire(?int $value = null)
{
    error_clear_last();
    if ($value !== null) {
        $safeResult = \session_cache_expire($value);
    } else {
        $safeResult = \session_cache_expire();
    }
    return $safeResult;
}


/**
 * @param null|string $value
 * @return false|string
 *
 */
function session_cache_limiter(?string $value = null)
{
    error_clear_last();
    if ($value !== null) {
        $safeResult = \session_cache_limiter($value);
    } else {
        $safeResult = \session_cache_limiter();
    }
    return $safeResult;
}


/**
 * @param string $prefix
 * @return false|string
 *
 */
function session_create_id(string $prefix = "")
{
    error_clear_last();
    $safeResult = \session_create_id($prefix);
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
 * @return false|string
 *
 */
function session_id(?string $id = null)
{
    error_clear_last();
    if ($id !== null) {
        $safeResult = \session_id($id);
    } else {
        $safeResult = \session_id();
    }
    return $safeResult;
}


/**
 * @param null|string $module
 * @return false|string
 *
 */
function session_module_name(?string $module = null)
{
    error_clear_last();
    if ($module !== null) {
        $safeResult = \session_module_name($module);
    } else {
        $safeResult = \session_module_name();
    }
    return $safeResult;
}


/**
 * @param null|string $name
 * @return false|non-falsy-string
 *
 */
function session_name(?string $name = null)
{
    error_clear_last();
    if ($name !== null) {
        $safeResult = \session_name($name);
    } else {
        $safeResult = \session_name();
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
 * @return false|string
 *
 */
function session_save_path(?string $path = null)
{
    error_clear_last();
    if ($path !== null) {
        $safeResult = \session_save_path($path);
    } else {
        $safeResult = \session_save_path();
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
 * @return bool
 *
 */
function session_write_close(): bool
{
    error_clear_last();
    $safeResult = \session_write_close();
    return $safeResult;
}
