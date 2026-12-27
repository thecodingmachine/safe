<?php

namespace Safe;

use Safe\Exceptions\ZipException;

/**
 * @param resource $zip_entry
 * @throws ZipException
 *
 */
function zip_entry_close($zip_entry): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \zip_entry_close($zip_entry);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZipException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $zip_entry
 * @return int
 * @throws ZipException
 *
 */
function zip_entry_compressedsize($zip_entry): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \zip_entry_compressedsize($zip_entry);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZipException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $zip_entry
 * @return string
 * @throws ZipException
 *
 */
function zip_entry_compressionmethod($zip_entry): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \zip_entry_compressionmethod($zip_entry);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZipException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $zip_entry
 * @return int
 * @throws ZipException
 *
 */
function zip_entry_filesize($zip_entry): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \zip_entry_filesize($zip_entry);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZipException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $zip_entry
 * @return string
 * @throws ZipException
 *
 */
function zip_entry_name($zip_entry): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \zip_entry_name($zip_entry);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZipException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $zip_dp
 * @param resource $zip_entry
 * @param string $mode
 * @throws ZipException
 *
 */
function zip_entry_open($zip_dp, $zip_entry, string $mode = "rb"): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \zip_entry_open($zip_dp, $zip_entry, $mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZipException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $zip_entry
 * @param int $len
 * @return string
 * @throws ZipException
 *
 */
function zip_entry_read($zip_entry, int $len = 1024): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \zip_entry_read($zip_entry, $len);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ZipException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
