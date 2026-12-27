<?php

namespace Safe;

use Safe\Exceptions\IconvException;

/**
 * @param string $type
 * @return mixed
 * @throws IconvException
 *
 */
function iconv_get_encoding(string $type = "all")
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \iconv_get_encoding($type);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IconvException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $string
 * @param int $mode
 * @param null|string $encoding
 * @return string
 * @throws IconvException
 *
 */
function iconv_mime_decode(string $string, int $mode = 0, ?string $encoding = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($encoding !== null) {
            $safeResult = \iconv_mime_decode($string, $mode, $encoding);
        } else {
            $safeResult = \iconv_mime_decode($string, $mode);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IconvException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $field_name
 * @param string $field_value
 * @param array $options
 * @return string
 * @throws IconvException
 *
 */
function iconv_mime_encode(string $field_name, string $field_value, array $options = []): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \iconv_mime_encode($field_name, $field_value, $options);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IconvException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $type
 * @param string $encoding
 * @throws IconvException
 *
 */
function iconv_set_encoding(string $type, string $encoding): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \iconv_set_encoding($type, $encoding);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IconvException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $string
 * @param null|string $encoding
 * @return 0|positive-int
 * @throws IconvException
 *
 */
function iconv_strlen(string $string, ?string $encoding = null): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($encoding !== null) {
            $safeResult = \iconv_strlen($string, $encoding);
        } else {
            $safeResult = \iconv_strlen($string);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IconvException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $string
 * @param int $offset
 * @param int|null $length
 * @param null|string $encoding
 * @return string
 * @throws IconvException
 *
 */
function iconv_substr(string $string, int $offset, ?int $length = null, ?string $encoding = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($encoding !== null) {
            $safeResult = \iconv_substr($string, $offset, $length, $encoding);
        } elseif ($length !== null) {
            $safeResult = \iconv_substr($string, $offset, $length);
        } else {
            $safeResult = \iconv_substr($string, $offset);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IconvException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $from_encoding
 * @param string $to_encoding
 * @param string $string
 * @return string
 * @throws IconvException
 *
 */
function iconv(string $from_encoding, string $to_encoding, string $string): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \iconv($from_encoding, $to_encoding, $string);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IconvException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
