<?php

namespace Safe;

use Safe\Exceptions\MailparseException;

/**
 * @param resource $mimemail
 * @param mixed $filename
 * @param callable $callbackfunc
 * @return string
 * @throws MailparseException
 *
 */
function mailparse_msg_extract_part_file($mimemail, $filename, ?callable $callbackfunc = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($callbackfunc !== null) {
            $safeResult = \mailparse_msg_extract_part_file($mimemail, $filename, $callbackfunc);
        } else {
            $safeResult = \mailparse_msg_extract_part_file($mimemail, $filename);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MailparseException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $mimemail
 * @throws MailparseException
 *
 */
function mailparse_msg_free($mimemail): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \mailparse_msg_free($mimemail);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MailparseException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @return resource
 * @throws MailparseException
 *
 */
function mailparse_msg_parse_file(string $filename)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \mailparse_msg_parse_file($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MailparseException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $mimemail
 * @param string $data
 * @throws MailparseException
 *
 */
function mailparse_msg_parse($mimemail, string $data): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \mailparse_msg_parse($mimemail, $data);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MailparseException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $sourcefp
 * @param resource $destfp
 * @param string $encoding
 * @throws MailparseException
 *
 */
function mailparse_stream_encode($sourcefp, $destfp, string $encoding): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \mailparse_stream_encode($sourcefp, $destfp, $encoding);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MailparseException::createFromPhpError($safeErrorCapture->lastError());
    }
}
