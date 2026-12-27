<?php

namespace Safe;

use Safe\Exceptions\SocketsException;

/**
 * @param \Socket $socket
 * @return \Socket
 * @throws SocketsException
 *
 */
function socket_accept(\Socket $socket): \Socket
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_accept($socket);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \AddressInfo $address
 * @return \Socket
 * @throws SocketsException
 *
 */
function socket_addrinfo_bind(\AddressInfo $address): \Socket
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_addrinfo_bind($address);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \AddressInfo $address
 * @return \Socket
 * @throws SocketsException
 *
 */
function socket_addrinfo_connect(\AddressInfo $address): \Socket
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_addrinfo_connect($address);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $host
 * @param mixed $service
 * @param array $hints
 * @return \AddressInfo[]
 * @throws SocketsException
 *
 */
function socket_addrinfo_lookup(string $host, $service = null, array $hints = []): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($hints !== []) {
            $safeResult = \socket_addrinfo_lookup($host, $service, $hints);
        } elseif ($service !== null) {
            $safeResult = \socket_addrinfo_lookup($host, $service);
        } else {
            $safeResult = \socket_addrinfo_lookup($host);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \Socket $socket
 * @throws SocketsException
 *
 */
function socket_atmark(\Socket $socket): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_atmark($socket);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \Socket $socket
 * @param string $address
 * @param int $port
 * @throws SocketsException
 *
 */
function socket_bind(\Socket $socket, string $address, int $port = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_bind($socket, $address, $port);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \Socket $socket
 * @param string $address
 * @param int|null $port
 * @throws SocketsException
 *
 */
function socket_connect(\Socket $socket, string $address, ?int $port = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($port !== null) {
            $safeResult = \socket_connect($socket, $address, $port);
        } else {
            $safeResult = \socket_connect($socket, $address);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $port
 * @param int $backlog
 * @return \Socket
 * @throws SocketsException
 *
 */
function socket_create_listen(int $port, int $backlog = SOMAXCONN): \Socket
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_create_listen($port, $backlog);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $domain
 * @param int $type
 * @param int $protocol
 * @param \Socket[]|null $pair
 * @throws SocketsException
 *
 */
function socket_create_pair(int $domain, int $type, int $protocol, ?array &$pair): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_create_pair($domain, $type, $protocol, $pair);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $domain
 * @param int $type
 * @param int $protocol
 * @return \Socket
 * @throws SocketsException
 *
 */
function socket_create(int $domain, int $type, int $protocol): \Socket
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_create($domain, $type, $protocol);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \Socket $socket
 * @return resource
 * @throws SocketsException
 *
 */
function socket_export_stream(\Socket $socket)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_export_stream($socket);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \Socket $socket
 * @param int $level
 * @param int $option
 * @return mixed
 * @throws SocketsException
 *
 */
function socket_get_option(\Socket $socket, int $level, int $option)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_get_option($socket, $level, $option);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \Socket $socket
 * @param null|string $address
 * @param int|null $port
 * @throws SocketsException
 *
 */
function socket_getpeername(\Socket $socket, ?string &$address, ?int &$port = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_getpeername($socket, $address, $port);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \Socket $socket
 * @param null|string $address
 * @param int|null $port
 * @throws SocketsException
 *
 */
function socket_getsockname(\Socket $socket, ?string &$address, ?int &$port = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_getsockname($socket, $address, $port);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stream
 * @return \Socket
 * @throws SocketsException
 *
 */
function socket_import_stream($stream): \Socket
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_import_stream($stream);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \Socket $socket
 * @param int $backlog
 * @throws SocketsException
 *
 */
function socket_listen(\Socket $socket, int $backlog = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_listen($socket, $backlog);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \Socket $socket
 * @param int $length
 * @param int $mode
 * @return string
 * @throws SocketsException
 *
 */
function socket_read(\Socket $socket, int $length, int $mode = PHP_BINARY_READ): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_read($socket, $length, $mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \Socket $socket
 * @param string $data
 * @param int $length
 * @param int $flags
 * @return int
 * @throws SocketsException
 *
 */
function socket_send(\Socket $socket, string $data, int $length, int $flags): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_send($socket, $data, $length, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \Socket $socket
 * @param array $message
 * @param int $flags
 * @return int
 * @throws SocketsException
 *
 */
function socket_sendmsg(\Socket $socket, array $message, int $flags = 0): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_sendmsg($socket, $message, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \Socket $socket
 * @param string $data
 * @param int $length
 * @param int $flags
 * @param string $address
 * @param int|null $port
 * @return int
 * @throws SocketsException
 *
 */
function socket_sendto(\Socket $socket, string $data, int $length, int $flags, string $address, ?int $port = null): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($port !== null) {
            $safeResult = \socket_sendto($socket, $data, $length, $flags, $address, $port);
        } else {
            $safeResult = \socket_sendto($socket, $data, $length, $flags, $address);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \Socket $socket
 * @throws SocketsException
 *
 */
function socket_set_block(\Socket $socket): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_set_block($socket);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \Socket $socket
 * @throws SocketsException
 *
 */
function socket_set_nonblock(\Socket $socket): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_set_nonblock($socket);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \Socket $socket
 * @param int $level
 * @param int $option
 * @param array|int|string $value
 * @throws SocketsException
 *
 */
function socket_set_option(\Socket $socket, int $level, int $option, $value): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_set_option($socket, $level, $option, $value);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \Socket $socket
 * @param int $mode
 * @throws SocketsException
 *
 */
function socket_shutdown(\Socket $socket, int $mode = 2): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_shutdown($socket, $mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \Socket $socket
 * @param int $process_id
 * @return string
 * @throws SocketsException
 *
 */
function socket_wsaprotocol_info_export(\Socket $socket, int $process_id): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_wsaprotocol_info_export($socket, $process_id);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $info_id
 * @return \Socket
 * @throws SocketsException
 *
 */
function socket_wsaprotocol_info_import(string $info_id): \Socket
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_wsaprotocol_info_import($info_id);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $info_id
 * @throws SocketsException
 *
 */
function socket_wsaprotocol_info_release(string $info_id): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \socket_wsaprotocol_info_release($info_id);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SocketsException::createFromPhpError($safeErrorCapture->lastError());
    }
}
