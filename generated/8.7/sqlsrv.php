<?php

namespace Safe;

use Safe\Exceptions\SqlsrvException;

/**
 * @param resource $conn
 * @throws SqlsrvException
 *
 */
function sqlsrv_begin_transaction($conn): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sqlsrv_begin_transaction($conn);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stmt
 * @throws SqlsrvException
 *
 */
function sqlsrv_cancel($stmt): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sqlsrv_cancel($stmt);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $conn
 * @return array
 * @throws SqlsrvException
 *
 */
function sqlsrv_client_info($conn): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sqlsrv_client_info($conn);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $conn
 * @throws SqlsrvException
 *
 */
function sqlsrv_close($conn): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sqlsrv_close($conn);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $conn
 * @throws SqlsrvException
 *
 */
function sqlsrv_commit($conn): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sqlsrv_commit($conn);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $setting
 * @param mixed $value
 * @throws SqlsrvException
 *
 */
function sqlsrv_configure(string $setting, $value): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sqlsrv_configure($setting, $value);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stmt
 * @throws SqlsrvException
 *
 */
function sqlsrv_execute($stmt): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sqlsrv_execute($stmt);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stmt
 * @param int $fetchType
 * @param int $row
 * @param int $offset
 * @return array|null
 * @throws SqlsrvException
 *
 */
function sqlsrv_fetch_array($stmt, ?int $fetchType = null, ?int $row = null, ?int $offset = null): ?array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($offset !== null) {
            $safeResult = \sqlsrv_fetch_array($stmt, $fetchType, $row, $offset);
        } elseif ($row !== null) {
            $safeResult = \sqlsrv_fetch_array($stmt, $fetchType, $row);
        } elseif ($fetchType !== null) {
            $safeResult = \sqlsrv_fetch_array($stmt, $fetchType);
        } else {
            $safeResult = \sqlsrv_fetch_array($stmt);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stmt
 * @param string $className
 * @param array $ctorParams
 * @param int $row
 * @param int $offset
 * @return null|object
 * @throws SqlsrvException
 *
 */
function sqlsrv_fetch_object($stmt, ?string $className = null, ?array $ctorParams = null, ?int $row = null, ?int $offset = null): ?object
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($offset !== null) {
            $safeResult = \sqlsrv_fetch_object($stmt, $className, $ctorParams, $row, $offset);
        } elseif ($row !== null) {
            $safeResult = \sqlsrv_fetch_object($stmt, $className, $ctorParams, $row);
        } elseif ($ctorParams !== null) {
            $safeResult = \sqlsrv_fetch_object($stmt, $className, $ctorParams);
        } elseif ($className !== null) {
            $safeResult = \sqlsrv_fetch_object($stmt, $className);
        } else {
            $safeResult = \sqlsrv_fetch_object($stmt);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stmt
 * @param int $row
 * @param int $offset
 * @return bool|null
 * @throws SqlsrvException
 *
 */
function sqlsrv_fetch($stmt, ?int $row = null, ?int $offset = null): ?bool
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($offset !== null) {
            $safeResult = \sqlsrv_fetch($stmt, $row, $offset);
        } elseif ($row !== null) {
            $safeResult = \sqlsrv_fetch($stmt, $row);
        } else {
            $safeResult = \sqlsrv_fetch($stmt);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stmt
 * @throws SqlsrvException
 *
 */
function sqlsrv_free_stmt($stmt): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sqlsrv_free_stmt($stmt);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stmt
 * @param int $fieldIndex
 * @param int $getAsType
 * @return mixed
 * @throws SqlsrvException
 *
 */
function sqlsrv_get_field($stmt, int $fieldIndex, ?int $getAsType = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($getAsType !== null) {
            $safeResult = \sqlsrv_get_field($stmt, $fieldIndex, $getAsType);
        } else {
            $safeResult = \sqlsrv_get_field($stmt, $fieldIndex);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stmt
 * @return bool|null
 * @throws SqlsrvException
 *
 */
function sqlsrv_next_result($stmt): ?bool
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sqlsrv_next_result($stmt);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stmt
 * @return int
 * @throws SqlsrvException
 *
 */
function sqlsrv_num_fields($stmt): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sqlsrv_num_fields($stmt);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stmt
 * @return int
 * @throws SqlsrvException
 *
 */
function sqlsrv_num_rows($stmt): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sqlsrv_num_rows($stmt);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $conn
 * @param string $sql
 * @param array $params
 * @param array $options
 * @return resource
 * @throws SqlsrvException
 *
 */
function sqlsrv_prepare($conn, string $sql, ?array $params = null, ?array $options = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($options !== null) {
            $safeResult = \sqlsrv_prepare($conn, $sql, $params, $options);
        } elseif ($params !== null) {
            $safeResult = \sqlsrv_prepare($conn, $sql, $params);
        } else {
            $safeResult = \sqlsrv_prepare($conn, $sql);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $conn
 * @param string $sql
 * @param array $params
 * @param array $options
 * @return resource
 * @throws SqlsrvException
 *
 */
function sqlsrv_query($conn, string $sql, ?array $params = null, ?array $options = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($options !== null) {
            $safeResult = \sqlsrv_query($conn, $sql, $params, $options);
        } elseif ($params !== null) {
            $safeResult = \sqlsrv_query($conn, $sql, $params);
        } else {
            $safeResult = \sqlsrv_query($conn, $sql);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $conn
 * @throws SqlsrvException
 *
 */
function sqlsrv_rollback($conn): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sqlsrv_rollback($conn);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stmt
 * @throws SqlsrvException
 *
 */
function sqlsrv_send_stream_data($stmt): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sqlsrv_send_stream_data($stmt);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $conn
 * @return array
 * @throws SqlsrvException
 *
 */
function sqlsrv_server_info($conn): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sqlsrv_server_info($conn);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SqlsrvException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
