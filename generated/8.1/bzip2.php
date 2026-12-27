<?php

namespace Safe;

use Safe\Exceptions\Bzip2Exception;

/**
 * @param resource $bz
 * @throws Bzip2Exception
 *
 */
function bzclose($bz): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \bzclose($bz);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Bzip2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $bz
 * @throws Bzip2Exception
 *
 */
function bzflush($bz): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \bzflush($bz);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Bzip2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource|string $file
 * @param string $mode
 * @return resource
 * @throws Bzip2Exception
 *
 */
function bzopen($file, string $mode)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \bzopen($file, $mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Bzip2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $bz
 * @param int $length
 * @return string
 * @throws Bzip2Exception
 *
 */
function bzread($bz, int $length = 1024): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \bzread($bz, $length);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Bzip2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $bz
 * @param string $data
 * @param int|null $length
 * @return int
 * @throws Bzip2Exception
 *
 */
function bzwrite($bz, string $data, ?int $length = null): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($length !== null) {
            $safeResult = \bzwrite($bz, $data, $length);
        } else {
            $safeResult = \bzwrite($bz, $data);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Bzip2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
