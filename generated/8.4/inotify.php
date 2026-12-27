<?php

namespace Safe;

use Safe\Exceptions\InotifyException;

/**
 * @param resource $inotify_instance
 * @param string $pathname
 * @param int $mask
 * @return int
 * @throws InotifyException
 *
 */
function inotify_add_watch($inotify_instance, string $pathname, int $mask): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \inotify_add_watch($inotify_instance, $pathname, $mask);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InotifyException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return resource
 * @throws InotifyException
 *
 */
function inotify_init()
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \inotify_init();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InotifyException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $inotify_instance
 * @param int $watch_descriptor
 * @throws InotifyException
 *
 */
function inotify_rm_watch($inotify_instance, int $watch_descriptor): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \inotify_rm_watch($inotify_instance, $watch_descriptor);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw InotifyException::createFromPhpError($safeErrorCapture->lastError());
    }
}
