<?php

namespace Safe;

use Safe\Exceptions\InfoException;

/**
 * @param int $what
 * @param mixed $value
 * @return mixed
 * @throws InfoException
 *
 */
function assert_options(int $what, $value = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($value !== null) {
            $safeResult = \assert_options($what, $value);
        } else {
            $safeResult = \assert_options($what);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $title
 * @throws InfoException
 *
 */
function cli_set_process_title(string $title): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \cli_set_process_title($title);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $extension_filename
 * @throws InfoException
 *
 */
function dl(string $extension_filename): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \dl($extension_filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $option
 * @return mixed
 * @throws InfoException
 *
 */
function get_cfg_var(string $option)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \get_cfg_var($option);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return string
 * @throws InfoException
 *
 */
function get_include_path(): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \get_include_path();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return int
 * @throws InfoException
 *
 */
function getlastmod(): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \getlastmod();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return int
 * @throws InfoException
 *
 */
function getmygid(): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \getmygid();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return int
 * @throws InfoException
 *
 */
function getmyinode(): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \getmyinode();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return int
 * @throws InfoException
 *
 */
function getmypid(): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \getmypid();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return int
 * @throws InfoException
 *
 */
function getmyuid(): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \getmyuid();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $short_options
 * @param array $long_options
 * @param int|null $rest_index
 * @return array|array|array
 * @throws InfoException
 *
 */
function getopt(string $short_options, array $long_options = [], ?int &$rest_index = null): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \getopt($short_options, $long_options, $rest_index);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $mode
 * @return array
 * @throws InfoException
 *
 */
function getrusage(int $mode = 0): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \getrusage($mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $option
 * @return string
 * @throws InfoException
 *
 */
function ini_get(string $option): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ini_get($option);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $option
 * @param bool|float|int|null|string $value
 * @return string
 * @throws InfoException
 *
 */
function ini_set(string $option, $value): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ini_set($option, $value);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return non-empty-string
 * @throws InfoException
 *
 */
function php_sapi_name(): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \php_sapi_name();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $flags
 * @throws InfoException
 *
 */
function phpcredits(int $flags = CREDITS_ALL): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \phpcredits($flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $flags
 * @throws InfoException
 *
 */
function phpinfo(int $flags = INFO_ALL): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \phpinfo($flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $assignment
 * @throws InfoException
 *
 */
function putenv(string $assignment): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \putenv($assignment);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $include_path
 * @return string
 * @throws InfoException
 *
 */
function set_include_path(string $include_path): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \set_include_path($include_path);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $seconds
 * @throws InfoException
 *
 */
function set_time_limit(int $seconds): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \set_time_limit($seconds);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InfoException::createFromPhpError($safeErrorCapture->lastError());
    }
}
