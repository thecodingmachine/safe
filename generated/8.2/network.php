<?php

namespace Safe;

use Safe\Exceptions\NetworkException;

/**
 * @throws NetworkException
 *
 */
function closelog(): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \closelog();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw NetworkException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $hostname
 * @param int $type
 * @param array|null $authoritative_name_servers
 * @param array|null $additional_records
 * @param bool $raw
 * @return list
 * @throws NetworkException
 *
 */
function dns_get_record(string $hostname, int $type = DNS_ANY, ?array &$authoritative_name_servers = null, ?array &$additional_records = null, bool $raw = false): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \dns_get_record($hostname, $type, $authoritative_name_servers, $additional_records, $raw);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw NetworkException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $hostname
 * @param int $port
 * @param int|null $error_code
 * @param null|string $error_message
 * @param float|null $timeout
 * @return resource
 * @throws NetworkException
 *
 */
function fsockopen(string $hostname, int $port = -1, ?int &$error_code = null, ?string &$error_message = null, ?float $timeout = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($timeout !== null) {
            $safeResult = \fsockopen($hostname, $port, $error_code, $error_message, $timeout);
        } else {
            $safeResult = \fsockopen($hostname, $port, $error_code, $error_message);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw NetworkException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return string
 * @throws NetworkException
 *
 */
function gethostname(): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gethostname();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw NetworkException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $protocol
 * @return int
 * @throws NetworkException
 *
 */
function getprotobyname(string $protocol): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \getprotobyname($protocol);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw NetworkException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $protocol
 * @return string
 * @throws NetworkException
 *
 */
function getprotobynumber(int $protocol): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \getprotobynumber($protocol);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw NetworkException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $port
 * @param string $protocol
 * @return string
 * @throws NetworkException
 *
 */
function getservbyport(int $port, string $protocol): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \getservbyport($port, $protocol);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw NetworkException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param callable $callback
 * @throws NetworkException
 *
 */
function header_register_callback(callable $callback): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \header_register_callback($callback);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw NetworkException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $ip
 * @return string
 * @throws NetworkException
 *
 */
function inet_ntop(string $ip): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \inet_ntop($ip);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw NetworkException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $ip
 * @return string
 * @throws NetworkException
 *
 */
function inet_pton(string $ip): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \inet_pton($ip);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw NetworkException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $ip
 * @return string
 * @throws NetworkException
 *
 */
function long2ip(int $ip): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \long2ip($ip);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw NetworkException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return array
 * @throws NetworkException
 *
 */
function net_get_interfaces(): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \net_get_interfaces();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw NetworkException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $prefix
 * @param int $flags
 * @param int $facility
 * @throws NetworkException
 *
 */
function openlog(string $prefix, int $flags, int $facility): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \openlog($prefix, $flags, $facility);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw NetworkException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $hostname
 * @param int $port
 * @param int|null $error_code
 * @param null|string $error_message
 * @param float|null $timeout
 * @return resource
 * @throws NetworkException
 *
 */
function pfsockopen(string $hostname, int $port = -1, ?int &$error_code = null, ?string &$error_message = null, ?float $timeout = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($timeout !== null) {
            $safeResult = \pfsockopen($hostname, $port, $error_code, $error_message, $timeout);
        } else {
            $safeResult = \pfsockopen($hostname, $port, $error_code, $error_message);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw NetworkException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $priority
 * @param string $message
 * @throws NetworkException
 *
 */
function syslog(int $priority, string $message): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \syslog($priority, $message);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw NetworkException::createFromPhpError($safeErrorCapture->lastError());
    }
}
