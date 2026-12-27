<?php

namespace Safe;

use Safe\Exceptions\ShmopException;

/**
 * @param \Shmop $shmop
 * @throws ShmopException
 *
 */
function shmop_delete(\Shmop $shmop): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \shmop_delete($shmop);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ShmopException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \Shmop $shmop
 * @param int $offset
 * @param int $size
 * @return string
 * @throws ShmopException
 *
 */
function shmop_read(\Shmop $shmop, int $offset, int $size): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \shmop_read($shmop, $offset, $size);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ShmopException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
