<?php

namespace Safe;

use Safe\Exceptions\ApacheException;

/**
 * @return string
 * @throws ApacheException
 *
 */
function apache_get_version(): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \apache_get_version();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ApacheException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $variable
 * @param bool $walk_to_top
 * @return string
 * @throws ApacheException
 *
 */
function apache_getenv(string $variable, bool $walk_to_top = false): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \apache_getenv($variable, $walk_to_top);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ApacheException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return object
 * @throws ApacheException
 *
 */
function apache_lookup_uri(string $filename): object
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \apache_lookup_uri($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ApacheException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return array|false
 *
 */
function apache_request_headers()
{
    error_clear_last();
    $safeResult = \apache_request_headers();
    return $safeResult;
}


/**
 * @return array|false
 *
 */
function apache_response_headers()
{
    error_clear_last();
    $safeResult = \apache_response_headers();
    return $safeResult;
}


/**
 * @param string $variable
 * @param string $value
 * @param bool $walk_to_top
 * @throws ApacheException
 *
 */
function apache_setenv(string $variable, string $value, bool $walk_to_top = false): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \apache_setenv($variable, $value, $walk_to_top);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ApacheException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @return array
 *
 */
function getallheaders(): array
{
    error_clear_last();
    $safeResult = \getallheaders();
    return $safeResult;
}


/**
 * @param string $uri
 * @throws ApacheException
 *
 */
function virtual(string $uri): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \virtual($uri);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ApacheException::createFromPhpError($safeErrorCapture->lastError());
    }
}
