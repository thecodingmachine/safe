<?php

namespace Safe;

use Safe\Exceptions\StringsException;

/**
 * @param string $string
 * @return string
 * @throws StringsException
 *
 */
function convert_uudecode(string $string): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \convert_uudecode($string);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StringsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $string
 * @return string
 * @throws StringsException
 *
 */
function hex2bin(string $string): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \hex2bin($string);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StringsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @param bool $binary
 * @return non-falsy-string&lowercase-string
 * @throws StringsException
 *
 */
function md5_file(string $filename, bool $binary = false): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \md5_file($filename, $binary);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StringsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @param bool $binary
 * @return non-falsy-string&lowercase-string
 * @throws StringsException
 *
 */
function sha1_file(string $filename, bool $binary = false): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sha1_file($filename, $binary);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw StringsException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
