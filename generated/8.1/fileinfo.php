<?php

namespace Safe;

use Safe\Exceptions\FileinfoException;

/**
 * @param \finfo $finfo
 * @throws FileinfoException
 *
 */
function finfo_close(\finfo $finfo): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \finfo_close($finfo);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FileinfoException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $flags
 * @param null|string $magic_database
 * @return \finfo
 * @throws FileinfoException
 *
 */
function finfo_open(int $flags = FILEINFO_NONE, ?string $magic_database = null): \finfo
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($magic_database !== null) {
            $safeResult = \finfo_open($flags, $magic_database);
        } else {
            $safeResult = \finfo_open($flags);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FileinfoException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource|string $filename
 * @return string
 * @throws FileinfoException
 *
 */
function mime_content_type($filename): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \mime_content_type($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FileinfoException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
