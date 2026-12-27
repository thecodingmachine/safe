<?php

namespace Safe;

use Safe\Exceptions\ZlibException;

/**
 * @param \DeflateContext $context
 * @param string $data
 * @param int $flush_mode
 * @return string
 * @throws ZlibException
 *
 */
function deflate_add(\DeflateContext $context, string $data, int $flush_mode = ZLIB_SYNC_FLUSH): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \deflate_add($context, $data, $flush_mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $encoding
 * @param array|object $options
 * @return \DeflateContext
 * @throws ZlibException
 *
 */
function deflate_init(int $encoding, $options = []): \DeflateContext
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \deflate_init($encoding, $options);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @throws ZlibException
 *
 */
function gzclose($stream): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gzclose($stream);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $data
 * @param int $level
 * @param int $encoding
 * @return string
 * @throws ZlibException
 *
 */
function gzcompress(string $data, int $level = -1, int $encoding = ZLIB_ENCODING_DEFLATE): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gzcompress($data, $level, $encoding);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $data
 * @param int $max_length
 * @return string
 * @throws ZlibException
 *
 */
function gzdecode(string $data, int $max_length = 0): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gzdecode($data, $max_length);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $data
 * @param int $level
 * @param int $encoding
 * @return string
 * @throws ZlibException
 *
 */
function gzdeflate(string $data, int $level = -1, int $encoding = ZLIB_ENCODING_RAW): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gzdeflate($data, $level, $encoding);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $data
 * @param int $level
 * @param int $encoding
 * @return string
 * @throws ZlibException
 *
 */
function gzencode(string $data, int $level = -1, int $encoding = ZLIB_ENCODING_GZIP): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gzencode($data, $level, $encoding);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @param  $use_include_path
 * @return list
 * @throws ZlibException
 *
 */
function gzfile(string $filename, $use_include_path = 0): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gzfile($filename, $use_include_path);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @param int|null $length
 * @return string
 * @throws ZlibException
 *
 */
function gzgets($stream, ?int $length = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($length !== null) {
            $safeResult = \gzgets($stream, $length);
        } else {
            $safeResult = \gzgets($stream);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $data
 * @param int $max_length
 * @return string
 * @throws ZlibException
 *
 */
function gzinflate(string $data, int $max_length = 0): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gzinflate($data, $max_length);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @param string $mode
 * @param  $use_include_path
 * @return resource
 * @throws ZlibException
 *
 */
function gzopen(string $filename, string $mode, $use_include_path = 0)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gzopen($filename, $mode, $use_include_path);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @return int
 * @throws ZlibException
 *
 */
function gzpassthru($stream): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gzpassthru($stream);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @param int $length
 * @return string
 * @throws ZlibException
 *
 */
function gzread($stream, int $length): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gzread($stream, $length);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @throws ZlibException
 *
 */
function gzrewind($stream): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gzrewind($stream);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stream
 * @return int
 * @throws ZlibException
 *
 */
function gztell($stream): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gztell($stream);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $data
 * @param int $max_length
 * @return string
 * @throws ZlibException
 *
 */
function gzuncompress(string $data, int $max_length = 0): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gzuncompress($data, $max_length);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @param string $data
 * @param int|null $length
 * @return int
 * @throws ZlibException
 *
 */
function gzwrite($stream, string $data, ?int $length = null): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($length !== null) {
            $safeResult = \gzwrite($stream, $data, $length);
        } else {
            $safeResult = \gzwrite($stream, $data);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \InflateContext $context
 * @return int
 * @throws ZlibException
 *
 */
function inflate_get_read_len(\InflateContext $context): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \inflate_get_read_len($context);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \InflateContext $context
 * @return int
 * @throws ZlibException
 *
 */
function inflate_get_status(\InflateContext $context): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \inflate_get_status($context);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \InflateContext $context
 * @param string $data
 * @param int $flush_mode
 * @return string
 * @throws ZlibException
 *
 */
function inflate_add(\InflateContext $context, string $data, int $flush_mode = ZLIB_SYNC_FLUSH): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \inflate_add($context, $data, $flush_mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $encoding
 * @param array|object $options
 * @return \InflateContext
 * @throws ZlibException
 *
 */
function inflate_init(int $encoding, $options = []): \InflateContext
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \inflate_init($encoding, $options);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @param  $use_include_path
 * @return 0|positive-int
 * @throws ZlibException
 *
 */
function readgzfile(string $filename, $use_include_path = 0): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \readgzfile($filename, $use_include_path);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $data
 * @param int $max_length
 * @return string
 * @throws ZlibException
 *
 */
function zlib_decode(string $data, int $max_length = 0): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \zlib_decode($data, $max_length);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZlibException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
