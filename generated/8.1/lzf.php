<?php

namespace Safe;

use Safe\Exceptions\LzfException;

/**
 * @param string $data
 * @return string
 * @throws LzfException
 *
 */
function lzf_compress(string $data): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \lzf_compress($data);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw LzfException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $data
 * @return string
 * @throws LzfException
 *
 */
function lzf_decompress(string $data): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \lzf_decompress($data);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw LzfException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
