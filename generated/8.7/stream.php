<?php

namespace Safe;

use Safe\Exceptions\StreamException;

/**
 * @param resource $context
 * @param array $options
 * @return true
 * @throws StreamException
 *
 */
function stream_context_set_options($context, array $options): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \stream_context_set_options($context, $options);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $context
 * @param array $params
 * @throws StreamException
 *
 */
function stream_context_set_params($context, array $params): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \stream_context_set_params($context, $params);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $from
 * @param resource $to
 * @param int|null $length
 * @param int $offset
 * @param null|resource $context
 * @return int
 * @throws StreamException
 *
 */
function stream_copy_to_stream($from, $to, ?int $length = null, int $offset = 0, $context = null): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($context !== null) {
            $safeResult = \stream_copy_to_stream($from, $to, $length, $offset, $context);
        } elseif ($offset !== 0) {
            $safeResult = \stream_copy_to_stream($from, $to, $length, $offset);
        } elseif ($length !== null) {
            $safeResult = \stream_copy_to_stream($from, $to, $length);
        } else {
            $safeResult = \stream_copy_to_stream($from, $to);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @param string $filter_name
 * @param int $mode
 * @param mixed $params
 * @return resource
 * @throws StreamException
 *
 */
function stream_filter_append($stream, string $filter_name, ?int $mode = null, $params = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($params !== null) {
            $safeResult = \stream_filter_append($stream, $filter_name, $mode, $params);
        } elseif ($mode !== null) {
            $safeResult = \stream_filter_append($stream, $filter_name, $mode);
        } else {
            $safeResult = \stream_filter_append($stream, $filter_name);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @param string $filter_name
 * @param int $mode
 * @param mixed $params
 * @return resource
 * @throws StreamException
 *
 */
function stream_filter_prepend($stream, string $filter_name, ?int $mode = null, $params = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($params !== null) {
            $safeResult = \stream_filter_prepend($stream, $filter_name, $mode, $params);
        } elseif ($mode !== null) {
            $safeResult = \stream_filter_prepend($stream, $filter_name, $mode);
        } else {
            $safeResult = \stream_filter_prepend($stream, $filter_name);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filter_name
 * @param string $class
 * @throws StreamException
 *
 */
function stream_filter_register(string $filter_name, string $class): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \stream_filter_register($filter_name, $class);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stream_filter
 * @throws StreamException
 *
 */
function stream_filter_remove($stream_filter): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \stream_filter_remove($stream_filter);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stream
 * @param int|null $length
 * @param int $offset
 * @return string
 * @throws StreamException
 *
 */
function stream_get_contents($stream, ?int $length = null, int $offset = -1): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($offset !== -1) {
            $safeResult = \stream_get_contents($stream, $length, $offset);
        } elseif ($length !== null) {
            $safeResult = \stream_get_contents($stream, $length);
        } else {
            $safeResult = \stream_get_contents($stream);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @param int $length
 * @param string $ending
 * @return string
 * @throws StreamException
 *
 */
function stream_get_line($stream, int $length, string $ending = ""): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \stream_get_line($stream, $length, $ending);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @throws StreamException
 *
 */
function stream_isatty($stream): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \stream_isatty($stream);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @return string
 * @throws StreamException
 *
 */
function stream_resolve_include_path(string $filename): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \stream_resolve_include_path($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @param bool $enable
 * @throws StreamException
 *
 */
function stream_set_blocking($stream, bool $enable): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \stream_set_blocking($stream, $enable);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stream
 * @param int $seconds
 * @param int $microseconds
 * @throws StreamException
 *
 */
function stream_set_timeout($stream, int $seconds, int $microseconds = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \stream_set_timeout($stream, $seconds, $microseconds);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $socket
 * @param float|null $timeout
 * @param null|string $peer_name
 * @return resource
 * @throws StreamException
 *
 */
function stream_socket_accept($socket, ?float $timeout = null, ?string &$peer_name = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($peer_name !== null) {
            $safeResult = \stream_socket_accept($socket, $timeout, $peer_name);
        } elseif ($timeout !== null) {
            $safeResult = \stream_socket_accept($socket, $timeout);
        } else {
            $safeResult = \stream_socket_accept($socket);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $address
 * @param int|null $error_code
 * @param null|string $error_message
 * @param float|null $timeout
 * @param int-mask $flags
 * @param null|resource $context
 * @return resource
 * @throws StreamException
 *
 */
function stream_socket_client(string $address, ?int &$error_code = null, ?string &$error_message = null, ?float $timeout = null, int $flags = STREAM_CLIENT_CONNECT, $context = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($context !== null) {
            $safeResult = \stream_socket_client($address, $error_code, $error_message, $timeout, $flags, $context);
        } elseif ($flags !== STREAM_CLIENT_CONNECT) {
            $safeResult = \stream_socket_client($address, $error_code, $error_message, $timeout, $flags);
        } elseif ($timeout !== null) {
            $safeResult = \stream_socket_client($address, $error_code, $error_message, $timeout);
        } else {
            $safeResult = \stream_socket_client($address, $error_code, $error_message);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $socket
 * @param bool $remote
 * @return string
 * @throws StreamException
 *
 */
function stream_socket_get_name($socket, bool $remote): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \stream_socket_get_name($socket, $remote);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $domain
 * @param int $type
 * @param int $protocol
 * @param null|resource $context
 * @return resource[]
 * @throws StreamException
 *
 */
function stream_socket_pair(int $domain, int $type, int $protocol, $context = null): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($context !== null) {
            $safeResult = \stream_socket_pair($domain, $type, $protocol, $context);
        } else {
            $safeResult = \stream_socket_pair($domain, $type, $protocol);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $socket
 * @param int $length
 * @param int $flags
 * @param null|string $address
 * @return string
 * @throws StreamException
 *
 */
function stream_socket_recvfrom($socket, int $length, int $flags = 0, ?string &$address = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \stream_socket_recvfrom($socket, $length, $flags, $address);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $socket
 * @param string $data
 * @param int $flags
 * @param string $address
 * @return int
 * @throws StreamException
 *
 */
function stream_socket_sendto($socket, string $data, int $flags = 0, string $address = ""): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \stream_socket_sendto($socket, $data, $flags, $address);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $address
 * @param int|null $error_code
 * @param null|string $error_message
 * @param int $flags
 * @param null|resource $context
 * @return resource
 * @throws StreamException
 *
 */
function stream_socket_server(string $address, ?int &$error_code = null, ?string &$error_message = null, int $flags = STREAM_SERVER_BIND | STREAM_SERVER_LISTEN, $context = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($context !== null) {
            $safeResult = \stream_socket_server($address, $error_code, $error_message, $flags, $context);
        } else {
            $safeResult = \stream_socket_server($address, $error_code, $error_message, $flags);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @param int $mode
 * @throws StreamException
 *
 */
function stream_socket_shutdown($stream, int $mode): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \stream_socket_shutdown($stream, $mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stream
 * @return bool
 *
 */
function stream_supports_lock($stream): bool
{
    error_clear_last();
    $safeResult = \stream_supports_lock($stream);
    return $safeResult;
}


/**
 * @param string $protocol
 * @param string $class
 * @param int $flags
 * @throws StreamException
 *
 */
function stream_wrapper_register(string $protocol, string $class, int $flags = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \stream_wrapper_register($protocol, $class, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $protocol
 * @throws StreamException
 *
 */
function stream_wrapper_restore(string $protocol): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \stream_wrapper_restore($protocol);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $protocol
 * @throws StreamException
 *
 */
function stream_wrapper_unregister(string $protocol): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \stream_wrapper_unregister($protocol);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StreamException::createFromPhpError($safeErrorCapture->lastError());
    }
}
