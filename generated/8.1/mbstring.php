<?php

namespace Safe;

use Safe\Exceptions\MbstringException;

/**
 * @param int $codepoint
 * @param null|string $encoding
 * @return string
 * @throws MbstringException
 *
 */
function mb_chr(int $codepoint, ?string $encoding = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($encoding !== null) {
            $safeResult = \mb_chr($codepoint, $encoding);
        } else {
            $safeResult = \mb_chr($codepoint);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param array|string $string
 * @param string $to_encoding
 * @param mixed $from_encoding
 * @return array|string
 * @throws MbstringException
 *
 */
function mb_convert_encoding($string, string $to_encoding, $from_encoding = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($from_encoding !== null) {
            $safeResult = \mb_convert_encoding($string, $to_encoding, $from_encoding);
        } else {
            $safeResult = \mb_convert_encoding($string, $to_encoding);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $to_encoding
 * @param array|string $from_encoding
 * @param array|object|string $var
 * @param array|object|string $vars
 * @return string
 * @throws MbstringException
 *
 */
function mb_convert_variables(string $to_encoding, $from_encoding, &$var, ...$vars): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \mb_convert_variables($to_encoding, $from_encoding, $var, ...$vars);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param non-empty-list|non-falsy-string|null $encoding
 * @throws MbstringException
 *
 */
function mb_detect_order($encoding = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($encoding !== null) {
            $safeResult = \mb_detect_order($encoding);
        } else {
            $safeResult = \mb_detect_order();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $encoding
 * @return list
 * @throws MbstringException
 *
 */
function mb_encoding_aliases(string $encoding): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \mb_encoding_aliases($encoding);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $pattern
 * @param callable(array):string $callback
 * @param string $string
 * @param null|string $options
 * @return null|string
 * @throws MbstringException
 *
 */
function mb_ereg_replace_callback(string $pattern, callable $callback, string $string, ?string $options = null): ?string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($options !== null) {
            $safeResult = \mb_ereg_replace_callback($pattern, $callback, $string, $options);
        } else {
            $safeResult = \mb_ereg_replace_callback($pattern, $callback, $string);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $pattern
 * @param string $replacement
 * @param string $string
 * @param null|string $options
 * @return null|string
 * @throws MbstringException
 *
 */
function mb_ereg_replace(string $pattern, string $replacement, string $string, ?string $options = null): ?string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($options !== null) {
            $safeResult = \mb_ereg_replace($pattern, $replacement, $string, $options);
        } else {
            $safeResult = \mb_ereg_replace($pattern, $replacement, $string);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return array
 * @throws MbstringException
 *
 */
function mb_ereg_search_getregs(): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \mb_ereg_search_getregs();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $string
 * @param null|string $pattern
 * @param null|string $options
 * @throws MbstringException
 *
 */
function mb_ereg_search_init(string $string, ?string $pattern = null, ?string $options = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($options !== null) {
            $safeResult = \mb_ereg_search_init($string, $pattern, $options);
        } elseif ($pattern !== null) {
            $safeResult = \mb_ereg_search_init($string, $pattern);
        } else {
            $safeResult = \mb_ereg_search_init($string);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param null|string $pattern
 * @param null|string $options
 * @return array
 * @throws MbstringException
 *
 */
function mb_ereg_search_regs(?string $pattern = null, ?string $options = null): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($options !== null) {
            $safeResult = \mb_ereg_search_regs($pattern, $options);
        } elseif ($pattern !== null) {
            $safeResult = \mb_ereg_search_regs($pattern);
        } else {
            $safeResult = \mb_ereg_search_regs();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $offset
 * @throws MbstringException
 *
 */
function mb_ereg_search_setpos(int $offset): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \mb_ereg_search_setpos($offset);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $pattern
 * @param string $replacement
 * @param string $string
 * @param null|string $options
 * @return string
 * @throws MbstringException
 *
 */
function mb_eregi_replace(string $pattern, string $replacement, string $string, ?string $options = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($options !== null) {
            $safeResult = \mb_eregi_replace($pattern, $replacement, $string, $options);
        } else {
            $safeResult = \mb_eregi_replace($pattern, $replacement, $string);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $type
 * @return mixed
 * @throws MbstringException
 *
 */
function mb_get_info(string $type = "all")
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \mb_get_info($type);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param null|string $encoding
 * @return bool|string
 * @throws MbstringException
 *
 */
function mb_http_output(?string $encoding = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($encoding !== null) {
            $safeResult = \mb_http_output($encoding);
        } else {
            $safeResult = \mb_http_output();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param null|string $encoding
 * @return bool|string
 * @throws MbstringException
 *
 */
function mb_internal_encoding(?string $encoding = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($encoding !== null) {
            $safeResult = \mb_internal_encoding($encoding);
        } else {
            $safeResult = \mb_internal_encoding();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $string
 * @param null|string $encoding
 * @return int
 * @throws MbstringException
 *
 */
function mb_ord(string $string, ?string $encoding = null): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($encoding !== null) {
            $safeResult = \mb_ord($string, $encoding);
        } else {
            $safeResult = \mb_ord($string);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $string
 * @param array|null $result
 * @throws MbstringException
 *
 */
function mb_parse_str(string $string, ?array &$result): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \mb_parse_str($string, $result);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param null|string $encoding
 * @return bool|string
 * @throws MbstringException
 *
 */
function mb_regex_encoding(?string $encoding = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($encoding !== null) {
            $safeResult = \mb_regex_encoding($encoding);
        } else {
            $safeResult = \mb_regex_encoding();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $to
 * @param string $subject
 * @param string $message
 * @param array|null|string $additional_headers
 * @param null|string $additional_params
 * @throws MbstringException
 *
 */
function mb_send_mail(string $to, string $subject, string $message, $additional_headers = [], ?string $additional_params = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($additional_params !== null) {
            $safeResult = \mb_send_mail($to, $subject, $message, $additional_headers, $additional_params);
        } else {
            $safeResult = \mb_send_mail($to, $subject, $message, $additional_headers);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $pattern
 * @param string $string
 * @param int $limit
 * @return list
 * @throws MbstringException
 *
 */
function mb_split(string $pattern, string $string, int $limit = -1): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \mb_split($pattern, $string, $limit);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MbstringException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
