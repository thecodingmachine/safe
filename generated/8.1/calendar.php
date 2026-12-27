<?php

namespace Safe;

use Safe\Exceptions\CalendarException;

/**
 * @param int|null $timestamp
 * @return int
 * @throws CalendarException
 *
 */
function unixtojd(?int $timestamp = null): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($timestamp !== null) {
            $safeResult = \unixtojd($timestamp);
        } else {
            $safeResult = \unixtojd();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw CalendarException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
