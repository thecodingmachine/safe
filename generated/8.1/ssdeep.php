<?php

namespace Safe;

use Safe\Exceptions\SsdeepException;

/**
 * @param string $signature1
 * @param string $signature2
 * @return int
 * @throws SsdeepException
 *
 */
function ssdeep_fuzzy_compare(string $signature1, string $signature2): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ssdeep_fuzzy_compare($signature1, $signature2);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SsdeepException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $file_name
 * @return string
 * @throws SsdeepException
 *
 */
function ssdeep_fuzzy_hash_filename(string $file_name): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ssdeep_fuzzy_hash_filename($file_name);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SsdeepException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $to_hash
 * @return string
 * @throws SsdeepException
 *
 */
function ssdeep_fuzzy_hash(string $to_hash): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ssdeep_fuzzy_hash($to_hash);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SsdeepException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
