<?php

namespace Safe;

use Safe\Exceptions\SwooleException;

/**
 * @param string $hostname
 * @param callable $callback
 * @throws SwooleException
 *
 */
function swoole_async_dns_lookup(string $hostname, callable $callback): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \swoole_async_dns_lookup($hostname, $callback);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SwooleException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @param string $callback
 * @throws SwooleException
 *
 */
function swoole_async_readfile(string $filename, string $callback): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \swoole_async_readfile($filename, $callback);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SwooleException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @param string $content
 * @param int $offset
 * @param callable $callback
 * @throws SwooleException
 *
 */
function swoole_async_write(string $filename, string $content, ?int $offset = null, ?callable $callback = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($callback !== null) {
            $safeResult = \swoole_async_write($filename, $content, $offset, $callback);
        } elseif ($offset !== null) {
            $safeResult = \swoole_async_write($filename, $content, $offset);
        } else {
            $safeResult = \swoole_async_write($filename, $content);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SwooleException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @param string $content
 * @param callable $callback
 * @param int $flags
 * @throws SwooleException
 *
 */
function swoole_async_writefile(string $filename, string $content, ?callable $callback = null, int $flags = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($flags !== 0) {
            $safeResult = \swoole_async_writefile($filename, $content, $callback, $flags);
        } elseif ($callback !== null) {
            $safeResult = \swoole_async_writefile($filename, $content, $callback);
        } else {
            $safeResult = \swoole_async_writefile($filename, $content);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SwooleException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param callable $callback
 * @throws SwooleException
 *
 */
function swoole_event_defer(callable $callback): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \swoole_event_defer($callback);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SwooleException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $fd
 * @throws SwooleException
 *
 */
function swoole_event_del(int $fd): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \swoole_event_del($fd);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SwooleException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $fd
 * @param string $data
 * @throws SwooleException
 *
 */
function swoole_event_write(int $fd, string $data): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \swoole_event_write($fd, $data);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SwooleException::createFromPhpError($safeErrorCapture->lastError());
    }
}
