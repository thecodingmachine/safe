<?php

namespace Safe;

use Safe\Exceptions\PgsqlException;

/**
 * @param \PgSql\Connection $connection
 * @throws PgsqlException
 *
 */
function pg_cancel_query(\PgSql\Connection $connection): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_cancel_query($connection);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $connection_string
 * @param int $flags
 * @return \PgSql\Connection
 * @throws PgsqlException
 *
 */
function pg_connect(string $connection_string, int $flags = 0): \PgSql\Connection
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_connect($connection_string, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Connection $connection
 * @throws PgsqlException
 *
 */
function pg_connection_reset(\PgSql\Connection $connection): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_connection_reset($connection);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \PgSql\Connection $connection
 * @param string $table_name
 * @param array $values
 * @param int $flags
 * @return array
 * @throws PgsqlException
 *
 */
function pg_convert(\PgSql\Connection $connection, string $table_name, array $values, int $flags = 0): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_convert($connection, $table_name, $values, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Connection $connection
 * @param string $table_name
 * @param array $rows
 * @param string $separator
 * @param string $null_as
 * @throws PgsqlException
 *
 */
function pg_copy_from(\PgSql\Connection $connection, string $table_name, array $rows, string $separator = "\t", string $null_as = "\\\\N"): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_copy_from($connection, $table_name, $rows, $separator, $null_as);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \PgSql\Connection $connection
 * @param string $table_name
 * @param string $separator
 * @param string $null_as
 * @return array
 * @throws PgsqlException
 *
 */
function pg_copy_to(\PgSql\Connection $connection, string $table_name, string $separator = "\t", string $null_as = "\\\\N"): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_copy_to($connection, $table_name, $separator, $null_as);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Connection $connection
 * @param string $table_name
 * @param array $conditions
 * @param int $flags
 * @return bool|string
 * @throws PgsqlException
 *
 */
function pg_delete(\PgSql\Connection $connection, string $table_name, array $conditions, int $flags = PGSQL_DML_EXEC)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_delete($connection, $table_name, $conditions, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Connection|null $connection
 * @throws PgsqlException
 *
 */
function pg_end_copy(?\PgSql\Connection $connection = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($connection !== null) {
            $safeResult = \pg_end_copy($connection);
        } else {
            $safeResult = \pg_end_copy();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \PgSql\Connection $connection
 * @param string $stmtname
 * @param array $params
 * @return \PgSql\Result
 * @throws PgsqlException
 *
 */
function pg_execute(?\PgSql\Connection $connection = null, ?string $stmtname = null, ?array $params = null): \PgSql\Result
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($params !== null) {
            $safeResult = \pg_execute($connection, $stmtname, $params);
        } elseif ($stmtname !== null) {
            $safeResult = \pg_execute($connection, $stmtname);
        } elseif ($connection !== null) {
            $safeResult = \pg_execute($connection);
        } else {
            $safeResult = \pg_execute();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Result $result
 * @param string $field
 * @return int
 * @throws PgsqlException
 *
 */
function pg_field_num(\PgSql\Result $result, string $field): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_field_num($result, $field);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === -1) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Result $result
 * @param int $field
 * @param bool $oid_only
 * @return mixed
 * @throws PgsqlException
 *
 */
function pg_field_table(\PgSql\Result $result, int $field, bool $oid_only = false)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_field_table($result, $field, $oid_only);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Connection $connection
 * @return mixed
 * @throws PgsqlException
 *
 */
function pg_flush(\PgSql\Connection $connection)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_flush($connection);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Result $result
 * @throws PgsqlException
 *
 */
function pg_free_result(\PgSql\Result $result): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_free_result($result);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \PgSql\Connection|null $connection
 * @return string
 * @throws PgsqlException
 *
 */
function pg_host(?\PgSql\Connection $connection = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($connection !== null) {
            $safeResult = \pg_host($connection);
        } else {
            $safeResult = \pg_host();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === '') {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Connection $connection
 * @param string $table_name
 * @param array $values
 * @param int $flags
 * @return bool|resource|string
 * @throws PgsqlException
 *
 */
function pg_insert(\PgSql\Connection $connection, string $table_name, array $values, int $flags = PGSQL_DML_EXEC)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_insert($connection, $table_name, $values, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Result $result
 * @return string
 * @throws PgsqlException
 *
 */
function pg_last_oid(\PgSql\Result $result): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_last_oid($result);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Lob $lob
 * @throws PgsqlException
 *
 */
function pg_lo_close(\PgSql\Lob $lob): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_lo_close($lob);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \PgSql\Connection $connection
 * @param int $oid
 * @param string $pathname
 * @throws PgsqlException
 *
 */
function pg_lo_export(?\PgSql\Connection $connection = null, ?int $oid = null, ?string $pathname = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($pathname !== null) {
            $safeResult = \pg_lo_export($connection, $oid, $pathname);
        } elseif ($oid !== null) {
            $safeResult = \pg_lo_export($connection, $oid);
        } elseif ($connection !== null) {
            $safeResult = \pg_lo_export($connection);
        } else {
            $safeResult = \pg_lo_export();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \PgSql\Connection $connection
 * @param string $pathname
 * @param  $object_id
 * @return int|string
 * @throws PgsqlException
 *
 */
function pg_lo_import(?\PgSql\Connection $connection = null, ?string $pathname = null, $object_id = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($object_id !== null) {
            $safeResult = \pg_lo_import($connection, $pathname, $object_id);
        } elseif ($pathname !== null) {
            $safeResult = \pg_lo_import($connection, $pathname);
        } elseif ($connection !== null) {
            $safeResult = \pg_lo_import($connection);
        } else {
            $safeResult = \pg_lo_import();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Connection $connection
 * @param int $oid
 * @param string $mode
 * @return \PgSql\Lob
 * @throws PgsqlException
 *
 */
function pg_lo_open(\PgSql\Connection $connection, int $oid, string $mode): \PgSql\Lob
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_lo_open($connection, $oid, $mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Lob $lob
 * @param int $length
 * @return string
 * @throws PgsqlException
 *
 */
function pg_lo_read(\PgSql\Lob $lob, int $length = 8192): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_lo_read($lob, $length);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Lob $lob
 * @param int $offset
 * @param int $whence
 * @throws PgsqlException
 *
 */
function pg_lo_seek(\PgSql\Lob $lob, int $offset, int $whence = SEEK_CUR): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_lo_seek($lob, $offset, $whence);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \PgSql\Lob $lob
 * @param int $size
 * @throws PgsqlException
 *
 */
function pg_lo_truncate(\PgSql\Lob $lob, int $size): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_lo_truncate($lob, $size);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \PgSql\Connection $connection
 * @param int $oid
 * @throws PgsqlException
 *
 */
function pg_lo_unlink(\PgSql\Connection $connection, int $oid): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_lo_unlink($connection, $oid);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \PgSql\Lob $lob
 * @param string $data
 * @param int|null $length
 * @return int
 * @throws PgsqlException
 *
 */
function pg_lo_write(\PgSql\Lob $lob, string $data, ?int $length = null): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($length !== null) {
            $safeResult = \pg_lo_write($lob, $data, $length);
        } else {
            $safeResult = \pg_lo_write($lob, $data);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Connection $connection
 * @param string $table_name
 * @param bool $extended
 * @return array
 * @throws PgsqlException
 *
 */
function pg_meta_data(\PgSql\Connection $connection, string $table_name, bool $extended = false): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_meta_data($connection, $table_name, $extended);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Connection $connection
 * @param string $param_name
 * @return string
 * @throws PgsqlException
 *
 */
function pg_parameter_status(?\PgSql\Connection $connection = null, ?string $param_name = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($param_name !== null) {
            $safeResult = \pg_parameter_status($connection, $param_name);
        } elseif ($connection !== null) {
            $safeResult = \pg_parameter_status($connection);
        } else {
            $safeResult = \pg_parameter_status();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $connection_string
 * @param int $flags
 * @return \PgSql\Connection
 * @throws PgsqlException
 *
 */
function pg_pconnect(string $connection_string, int $flags = 0): \PgSql\Connection
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_pconnect($connection_string, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Connection|null $connection
 * @throws PgsqlException
 *
 */
function pg_ping(?\PgSql\Connection $connection = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($connection !== null) {
            $safeResult = \pg_ping($connection);
        } else {
            $safeResult = \pg_ping();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \PgSql\Connection $connection
 * @param string $stmtname
 * @param string $query
 * @return \PgSql\Result
 * @throws PgsqlException
 *
 */
function pg_prepare(?\PgSql\Connection $connection = null, ?string $stmtname = null, ?string $query = null): \PgSql\Result
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($query !== null) {
            $safeResult = \pg_prepare($connection, $stmtname, $query);
        } elseif ($stmtname !== null) {
            $safeResult = \pg_prepare($connection, $stmtname);
        } elseif ($connection !== null) {
            $safeResult = \pg_prepare($connection);
        } else {
            $safeResult = \pg_prepare();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Connection $connection
 * @param string $data
 * @throws PgsqlException
 *
 */
function pg_put_line(?\PgSql\Connection $connection = null, ?string $data = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($data !== null) {
            $safeResult = \pg_put_line($connection, $data);
        } elseif ($connection !== null) {
            $safeResult = \pg_put_line($connection);
        } else {
            $safeResult = \pg_put_line();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \PgSql\Connection $connection
 * @param string $query
 * @param array $params
 * @return \PgSql\Result
 * @throws PgsqlException
 *
 */
function pg_query_params(?\PgSql\Connection $connection = null, ?string $query = null, ?array $params = null): \PgSql\Result
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($params !== null) {
            $safeResult = \pg_query_params($connection, $query, $params);
        } elseif ($query !== null) {
            $safeResult = \pg_query_params($connection, $query);
        } elseif ($connection !== null) {
            $safeResult = \pg_query_params($connection);
        } else {
            $safeResult = \pg_query_params();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Connection $connection
 * @param string $query
 * @return \PgSql\Result
 * @throws PgsqlException
 *
 */
function pg_query(?\PgSql\Connection $connection = null, ?string $query = null): \PgSql\Result
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($query !== null) {
            $safeResult = \pg_query($connection, $query);
        } elseif ($connection !== null) {
            $safeResult = \pg_query($connection);
        } else {
            $safeResult = \pg_query();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Result $result
 * @param int $field_code
 * @return null|string
 * @throws PgsqlException
 *
 */
function pg_result_error_field(\PgSql\Result $result, int $field_code): ?string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_result_error_field($result, $field_code);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Result $result
 * @param int $row
 * @throws PgsqlException
 *
 */
function pg_result_seek(\PgSql\Result $result, int $row): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_result_seek($result, $row);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \PgSql\Connection $connection
 * @param string $table_name
 * @param array $conditions
 * @param int $flags
 * @param int $mode
 * @return array|string
 * @throws PgsqlException
 *
 */
function pg_select(\PgSql\Connection $connection, string $table_name, array $conditions = [], int $flags = PGSQL_DML_EXEC, int $mode = PGSQL_ASSOC)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_select($connection, $table_name, $conditions, $flags, $mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \PgSql\Connection $connection
 * @param int $size
 * @throws PgsqlException
 *
 */
function pg_set_chunked_rows_size(\PgSql\Connection $connection, int $size): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_set_chunked_rows_size($connection, $size);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \PgSql\Connection $connection
 * @return resource
 * @throws PgsqlException
 *
 */
function pg_socket(\PgSql\Connection $connection)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_socket($connection);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @param string $mode
 * @param \PgSql\Connection|null $connection
 * @param int $trace_mode
 * @throws PgsqlException
 *
 */
function pg_trace(string $filename, string $mode = "w", ?\PgSql\Connection $connection = null, int $trace_mode = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($trace_mode !== 0) {
            $safeResult = \pg_trace($filename, $mode, $connection, $trace_mode);
        } elseif ($connection !== null) {
            $safeResult = \pg_trace($filename, $mode, $connection);
        } else {
            $safeResult = \pg_trace($filename, $mode);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \PgSql\Connection $connection
 * @param string $table_name
 * @param array $values
 * @param array $conditions
 * @param int $flags
 * @return bool|string
 * @throws PgsqlException
 *
 */
function pg_update(\PgSql\Connection $connection, string $table_name, array $values, array $conditions, int $flags = PGSQL_DML_EXEC)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pg_update($connection, $table_name, $values, $conditions, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PgsqlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
