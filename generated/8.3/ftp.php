<?php

namespace Safe;

use Safe\Exceptions\FtpException;

/**
 * @param \FTP\Connection $ftp
 * @param int $size
 * @param null|string $response
 * @throws FtpException
 *
 */
function ftp_alloc(\FTP\Connection $ftp, int $size, ?string &$response = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_alloc($ftp, $size, $response);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \FTP\Connection $ftp
 * @param string $remote_filename
 * @param string $local_filename
 * @param FTP_ASCII|FTP_BINARY $mode
 * @throws FtpException
 *
 */
function ftp_append(\FTP\Connection $ftp, string $remote_filename, string $local_filename, int $mode = FTP_BINARY): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_append($ftp, $remote_filename, $local_filename, $mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \FTP\Connection $ftp
 * @throws FtpException
 *
 */
function ftp_cdup(\FTP\Connection $ftp): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_cdup($ftp);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \FTP\Connection $ftp
 * @param string $directory
 * @throws FtpException
 *
 */
function ftp_chdir(\FTP\Connection $ftp, string $directory): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_chdir($ftp, $directory);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \FTP\Connection $ftp
 * @param int $permissions
 * @param string $filename
 * @return int
 * @throws FtpException
 *
 */
function ftp_chmod(\FTP\Connection $ftp, int $permissions, string $filename): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_chmod($ftp, $permissions, $filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \FTP\Connection $ftp
 * @throws FtpException
 *
 */
function ftp_close(\FTP\Connection $ftp): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_close($ftp);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $hostname
 * @param int $port
 * @param int $timeout
 * @return \FTP\Connection
 * @throws FtpException
 *
 */
function ftp_connect(string $hostname, int $port = 21, int $timeout = 90): \FTP\Connection
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_connect($hostname, $port, $timeout);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \FTP\Connection $ftp
 * @param string $filename
 * @throws FtpException
 *
 */
function ftp_delete(\FTP\Connection $ftp, string $filename): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_delete($ftp, $filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \FTP\Connection $ftp
 * @param resource $stream
 * @param string $remote_filename
 * @param FTP_ASCII|FTP_BINARY $mode
 * @param int $offset
 * @throws FtpException
 *
 */
function ftp_fget(\FTP\Connection $ftp, $stream, string $remote_filename, int $mode = FTP_BINARY, int $offset = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_fget($ftp, $stream, $remote_filename, $mode, $offset);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \FTP\Connection $ftp
 * @param string $remote_filename
 * @param resource $stream
 * @param FTP_ASCII|FTP_BINARY $mode
 * @param int $offset
 * @throws FtpException
 *
 */
function ftp_fput(\FTP\Connection $ftp, string $remote_filename, $stream, int $mode = FTP_BINARY, int $offset = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_fput($ftp, $remote_filename, $stream, $mode, $offset);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \FTP\Connection $ftp
 * @param string $local_filename
 * @param string $remote_filename
 * @param FTP_ASCII|FTP_BINARY $mode
 * @param int $offset
 * @throws FtpException
 *
 */
function ftp_get(\FTP\Connection $ftp, string $local_filename, string $remote_filename, int $mode = FTP_BINARY, int $offset = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_get($ftp, $local_filename, $remote_filename, $mode, $offset);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \FTP\Connection $ftp
 * @param string $username
 * @param string $password
 * @throws FtpException
 *
 */
function ftp_login(\FTP\Connection $ftp, string $username, string $password): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_login($ftp, $username, $password);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \FTP\Connection $ftp
 * @param string $directory
 * @return string
 * @throws FtpException
 *
 */
function ftp_mkdir(\FTP\Connection $ftp, string $directory): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_mkdir($ftp, $directory);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \FTP\Connection $ftp
 * @param string $directory
 * @return array
 * @throws FtpException
 *
 */
function ftp_mlsd(\FTP\Connection $ftp, string $directory): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_mlsd($ftp, $directory);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \FTP\Connection $ftp
 * @param string $local_filename
 * @param string $remote_filename
 * @param FTP_ASCII|FTP_BINARY $mode
 * @param int $offset
 * @return int
 * @throws FtpException
 *
 */
function ftp_nb_get(\FTP\Connection $ftp, string $local_filename, string $remote_filename, int $mode = FTP_BINARY, int $offset = 0): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_nb_get($ftp, $local_filename, $remote_filename, $mode, $offset);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \FTP\Connection $ftp
 * @param string $remote_filename
 * @param string $local_filename
 * @param FTP_ASCII|FTP_BINARY $mode
 * @param int $offset
 * @return int
 * @throws FtpException
 *
 */
function ftp_nb_put(\FTP\Connection $ftp, string $remote_filename, string $local_filename, int $mode = FTP_BINARY, int $offset = 0): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_nb_put($ftp, $remote_filename, $local_filename, $mode, $offset);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \FTP\Connection $ftp
 * @param string $directory
 * @return array
 * @throws FtpException
 *
 */
function ftp_nlist(\FTP\Connection $ftp, string $directory): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_nlist($ftp, $directory);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \FTP\Connection $ftp
 * @param bool $enable
 * @throws FtpException
 *
 */
function ftp_pasv(\FTP\Connection $ftp, bool $enable): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_pasv($ftp, $enable);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \FTP\Connection $ftp
 * @param string $remote_filename
 * @param string $local_filename
 * @param FTP_ASCII|FTP_BINARY $mode
 * @param int $offset
 * @throws FtpException
 *
 */
function ftp_put(\FTP\Connection $ftp, string $remote_filename, string $local_filename, int $mode = FTP_BINARY, int $offset = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_put($ftp, $remote_filename, $local_filename, $mode, $offset);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \FTP\Connection $ftp
 * @return string
 * @throws FtpException
 *
 */
function ftp_pwd(\FTP\Connection $ftp): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_pwd($ftp);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \FTP\Connection $ftp
 * @param string $from
 * @param string $to
 * @throws FtpException
 *
 */
function ftp_rename(\FTP\Connection $ftp, string $from, string $to): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_rename($ftp, $from, $to);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \FTP\Connection $ftp
 * @param string $directory
 * @throws FtpException
 *
 */
function ftp_rmdir(\FTP\Connection $ftp, string $directory): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_rmdir($ftp, $directory);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \FTP\Connection $ftp
 * @param string $command
 * @throws FtpException
 *
 */
function ftp_site(\FTP\Connection $ftp, string $command): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_site($ftp, $command);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \FTP\Connection $ftp
 * @param string $filename
 * @return int
 * @throws FtpException
 *
 */
function ftp_size(\FTP\Connection $ftp, string $filename): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_size($ftp, $filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === -1) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $hostname
 * @param int $port
 * @param int $timeout
 * @return \FTP\Connection
 * @throws FtpException
 *
 */
function ftp_ssl_connect(string $hostname, int $port = 21, int $timeout = 90): \FTP\Connection
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_ssl_connect($hostname, $port, $timeout);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \FTP\Connection $ftp
 * @return string
 * @throws FtpException
 *
 */
function ftp_systype(\FTP\Connection $ftp): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftp_systype($ftp);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FtpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
