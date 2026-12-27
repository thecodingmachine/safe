<?php

namespace Safe;

use Safe\Exceptions\MiscException;

/**
 * @param string $constant_name
 * @param mixed $value
 * @param bool $case_insensitive
 * @throws MiscException
 *
 */
function define(string $constant_name, $value, bool $case_insensitive = false): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \define($constant_name, $value, $case_insensitive);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MiscException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @param bool $return
 * @return bool|string
 * @throws MiscException
 *
 */
function highlight_file(string $filename, bool $return = false)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \highlight_file($filename, $return);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MiscException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $string
 * @param bool $return
 * @return bool|string
 * @throws MiscException
 *
 */
function highlight_string(string $string, bool $return = false)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \highlight_string($string, $return);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MiscException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param bool $as_number
 * @return float|int|list{int,int}
 * @throws MiscException
 *
 */
function hrtime(bool $as_number = false)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \hrtime($as_number);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MiscException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $format
 * @param mixed $values
 * @return string
 * @throws MiscException
 *
 */
function pack(string $format, ...$values): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($values !== []) {
            $safeResult = \pack($format, ...$values);
        } else {
            $safeResult = \pack($format);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MiscException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int|string $in_codepage
 * @param int|string $out_codepage
 * @param string $subject
 * @return string
 * @throws MiscException
 *
 */
function sapi_windows_cp_conv($in_codepage, $out_codepage, string $subject): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sapi_windows_cp_conv($in_codepage, $out_codepage, $subject);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === null) {
        throw MiscException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $codepage
 * @throws MiscException
 *
 */
function sapi_windows_cp_set(int $codepage): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sapi_windows_cp_set($codepage);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MiscException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $event
 * @param int $pid
 * @throws MiscException
 *
 */
function sapi_windows_generate_ctrl_event(int $event, int $pid = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sapi_windows_generate_ctrl_event($event, $pid);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MiscException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param callable|null $handler
 * @param bool $add
 * @throws MiscException
 *
 */
function sapi_windows_set_ctrl_handler(?callable $handler, bool $add = true): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sapi_windows_set_ctrl_handler($handler, $add);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MiscException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stream
 * @param bool|null $enable
 * @throws MiscException
 *
 */
function sapi_windows_vt100_support($stream, ?bool $enable = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($enable !== null) {
            $safeResult = \sapi_windows_vt100_support($stream, $enable);
        } else {
            $safeResult = \sapi_windows_vt100_support($stream);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MiscException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $seconds
 * @return int
 * @throws MiscException
 *
 */
function sleep(int $seconds): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sleep($seconds);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MiscException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $seconds
 * @param int $nanoseconds
 * @return array{seconds:0|positive-int,nanoseconds:0|positive-int}|bool
 * @throws MiscException
 *
 */
function time_nanosleep(int $seconds, int $nanoseconds)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \time_nanosleep($seconds, $nanoseconds);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MiscException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param float $timestamp
 * @throws MiscException
 *
 */
function time_sleep_until(float $timestamp): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \time_sleep_until($timestamp);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MiscException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $format
 * @param string $string
 * @param int $offset
 * @return array
 * @throws MiscException
 *
 */
function unpack(string $format, string $string, int $offset = 0): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \unpack($format, $string, $offset);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MiscException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
