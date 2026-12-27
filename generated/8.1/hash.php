<?php

namespace Safe;

use Safe\Exceptions\HashException;

/**
 * @param string $algo
 * @param string $key
 * @param int $length
 * @param string $info
 * @param string $salt
 * @return non-falsy-string
 * @throws HashException
 *
 */
function hash_hkdf(string $algo, string $key, int $length = 0, string $info = "", string $salt = ""): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \hash_hkdf($algo, $key, $length, $info, $salt);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw HashException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \HashContext $context
 * @param string $filename
 * @param \HashContext|null $stream_context
 * @throws HashException
 *
 */
function hash_update_file(\HashContext $context, string $filename, ?\HashContext $stream_context = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($stream_context !== null) {
            $safeResult = \hash_update_file($context, $filename, $stream_context);
        } else {
            $safeResult = \hash_update_file($context, $filename);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw HashException::createFromPhpError($safeErrorCapture->lastError());
    }
}
