<?php

namespace Safe;

use Safe\Exceptions\ApcuException;

/**
 * @param bool $limited
 * @return array
 * @throws ApcuException
 *
 */
function apcu_cache_info(bool $limited = false): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \apcu_cache_info($limited);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ApcuException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $key
 * @param int $old
 * @param int $new
 * @throws ApcuException
 *
 */
function apcu_cas(string $key, int $old, int $new): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \apcu_cas($key, $old, $new);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ApcuException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $key
 * @param int $step
 * @param bool|null $success
 * @param int $ttl
 * @return int
 * @throws ApcuException
 *
 */
function apcu_dec(string $key, int $step = 1, ?bool &$success = null, int $ttl = 0): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \apcu_dec($key, $step, $success, $ttl);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ApcuException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $key
 * @param int $step
 * @param bool|null $success
 * @param int $ttl
 * @return int
 * @throws ApcuException
 *
 */
function apcu_inc(string $key, int $step = 1, ?bool &$success = null, int $ttl = 0): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \apcu_inc($key, $step, $success, $ttl);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ApcuException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param bool $limited
 * @return array
 * @throws ApcuException
 *
 */
function apcu_sma_info(bool $limited = false): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \apcu_sma_info($limited);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ApcuException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
