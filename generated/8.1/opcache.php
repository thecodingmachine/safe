<?php

namespace Safe;

use Safe\Exceptions\OpcacheException;

/**
 * @param string $filename
 * @throws OpcacheException
 *
 */
function opcache_compile_file(string $filename): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \opcache_compile_file($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw OpcacheException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param bool $include_scripts
 * @return array
 * @throws OpcacheException
 *
 */
function opcache_get_status(bool $include_scripts = true): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \opcache_get_status($include_scripts);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw OpcacheException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
