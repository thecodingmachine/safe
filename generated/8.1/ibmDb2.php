<?php

namespace Safe;

use Safe\Exceptions\IbmDb2Exception;

/**
 * @param resource $connection
 * @param \DB2_AUTOCOMMIT_OFF|\DB2_AUTOCOMMIT_ON $value
 * @return \DB2_AUTOCOMMIT_OFF|\DB2_AUTOCOMMIT_ON|bool
 * @throws IbmDb2Exception
 *
 */
function db2_autocommit($connection, $value = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($value !== null) {
            $safeResult = \db2_autocommit($connection, $value);
        } else {
            $safeResult = \db2_autocommit($connection);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IbmDb2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stmt
 * @param int $parameter_number
 * @param string $variable_name
 * @param int $parameter_type
 * @param int $data_type
 * @param int $precision
 * @param int $scale
 * @throws IbmDb2Exception
 *
 */
function db2_bind_param($stmt, int $parameter_number, string $variable_name, ?int $parameter_type = null, int $data_type = 0, int $precision = -1, int $scale = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($scale !== 0) {
            $safeResult = \db2_bind_param($stmt, $parameter_number, $variable_name, $parameter_type, $data_type, $precision, $scale);
        } elseif ($precision !== -1) {
            $safeResult = \db2_bind_param($stmt, $parameter_number, $variable_name, $parameter_type, $data_type, $precision);
        } elseif ($data_type !== 0) {
            $safeResult = \db2_bind_param($stmt, $parameter_number, $variable_name, $parameter_type, $data_type);
        } elseif ($parameter_type !== null) {
            $safeResult = \db2_bind_param($stmt, $parameter_number, $variable_name, $parameter_type);
        } else {
            $safeResult = \db2_bind_param($stmt, $parameter_number, $variable_name);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IbmDb2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $connection
 * @return \stdClass
 * @throws IbmDb2Exception
 *
 */
function db2_client_info($connection): \stdClass
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \db2_client_info($connection);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IbmDb2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $connection
 * @throws IbmDb2Exception
 *
 */
function db2_close($connection): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \db2_close($connection);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IbmDb2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $connection
 * @throws IbmDb2Exception
 *
 */
function db2_commit($connection): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \db2_commit($connection);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IbmDb2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stmt
 * @param array $parameters
 * @throws IbmDb2Exception
 *
 */
function db2_execute($stmt, ?array $parameters = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($parameters !== null) {
            $safeResult = \db2_execute($stmt, $parameters);
        } else {
            $safeResult = \db2_execute($stmt);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IbmDb2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stmt
 * @throws IbmDb2Exception
 *
 */
function db2_free_result($stmt): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \db2_free_result($stmt);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IbmDb2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stmt
 * @throws IbmDb2Exception
 *
 */
function db2_free_stmt($stmt): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \db2_free_stmt($stmt);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IbmDb2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $resource
 * @param string $option
 * @return string
 * @throws IbmDb2Exception
 *
 */
function db2_get_option($resource, string $option): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \db2_get_option($resource, $option);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IbmDb2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $resource
 * @throws IbmDb2Exception
 *
 */
function db2_pclose($resource): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \db2_pclose($resource);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IbmDb2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $connection
 * @throws IbmDb2Exception
 *
 */
function db2_rollback($connection): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \db2_rollback($connection);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IbmDb2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $connection
 * @return \stdClass
 * @throws IbmDb2Exception
 *
 */
function db2_server_info($connection): \stdClass
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \db2_server_info($connection);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IbmDb2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $resource
 * @param array $options
 * @param int $type
 * @throws IbmDb2Exception
 *
 */
function db2_set_option($resource, array $options, int $type): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \db2_set_option($resource, $options, $type);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw IbmDb2Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}
