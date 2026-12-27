<?php

namespace Safe;

use Safe\Exceptions\UodbcException;

/**
 * @param resource $odbc
 * @param bool|null $enable
 * @return mixed
 * @throws UodbcException
 *
 */
function odbc_autocommit($odbc, ?bool $enable = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($enable !== null) {
            $safeResult = \odbc_autocommit($odbc, $enable);
        } else {
            $safeResult = \odbc_autocommit($odbc);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $statement
 * @param int $mode
 * @throws UodbcException
 *
 */
function odbc_binmode(int $statement, int $mode): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_binmode($statement, $mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $odbc
 * @param string $catalog
 * @param string $schema
 * @param string $table
 * @param string $column
 * @return resource
 * @throws UodbcException
 *
 */
function odbc_columnprivileges($odbc, string $catalog, string $schema, string $table, string $column)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_columnprivileges($odbc, $catalog, $schema, $table, $column);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $odbc
 * @param null|string $catalog
 * @param null|string $schema
 * @param null|string $table
 * @param null|string $column
 * @return resource
 * @throws UodbcException
 *
 */
function odbc_columns($odbc, ?string $catalog = null, ?string $schema = null, ?string $table = null, ?string $column = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($column !== null) {
            $safeResult = \odbc_columns($odbc, $catalog, $schema, $table, $column);
        } elseif ($table !== null) {
            $safeResult = \odbc_columns($odbc, $catalog, $schema, $table);
        } elseif ($schema !== null) {
            $safeResult = \odbc_columns($odbc, $catalog, $schema);
        } elseif ($catalog !== null) {
            $safeResult = \odbc_columns($odbc, $catalog);
        } else {
            $safeResult = \odbc_columns($odbc);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $odbc
 * @throws UodbcException
 *
 */
function odbc_commit($odbc): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_commit($odbc);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $dsn
 * @param string $user
 * @param string $password
 * @param int $cursor_option
 * @return resource
 * @throws UodbcException
 *
 */
function odbc_connect(string $dsn, string $user, string $password, int $cursor_option = SQL_CUR_USE_DRIVER)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_connect($dsn, $user, $password, $cursor_option);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $statement
 * @return string
 * @throws UodbcException
 *
 */
function odbc_cursor($statement): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_cursor($statement);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $odbc
 * @param int $fetch_type
 * @return array
 * @throws UodbcException
 *
 */
function odbc_data_source($odbc, int $fetch_type): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_data_source($odbc, $fetch_type);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $odbc
 * @param string $query
 * @return resource
 * @throws UodbcException
 *
 */
function odbc_exec($odbc, string $query)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_exec($odbc, $query);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $statement
 * @param array $params
 * @throws UodbcException
 *
 */
function odbc_execute($statement, array $params = []): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_execute($statement, $params);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $statement
 * @param array|null $array
 * @param int $row
 * @return int
 * @throws UodbcException
 *
 */
function odbc_fetch_into($statement, ?array &$array, int $row = 0): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_fetch_into($statement, $array, $row);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $statement
 * @param int $field
 * @return int
 * @throws UodbcException
 *
 */
function odbc_field_len($statement, int $field): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_field_len($statement, $field);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $statement
 * @param int $field
 * @return string
 * @throws UodbcException
 *
 */
function odbc_field_name($statement, int $field): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_field_name($statement, $field);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $statement
 * @param string $field
 * @return int
 * @throws UodbcException
 *
 */
function odbc_field_num($statement, string $field): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_field_num($statement, $field);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $statement
 * @param int $field
 * @return int
 * @throws UodbcException
 *
 */
function odbc_field_scale($statement, int $field): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_field_scale($statement, $field);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $statement
 * @param int $field
 * @return string
 * @throws UodbcException
 *
 */
function odbc_field_type($statement, int $field): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_field_type($statement, $field);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $odbc
 * @param string $pk_catalog
 * @param string $pk_schema
 * @param string $pk_table
 * @param string $fk_catalog
 * @param string $fk_schema
 * @param string $fk_table
 * @return resource
 * @throws UodbcException
 *
 */
function odbc_foreignkeys($odbc, string $pk_catalog, string $pk_schema, string $pk_table, string $fk_catalog, string $fk_schema, string $fk_table)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_foreignkeys($odbc, $pk_catalog, $pk_schema, $pk_table, $fk_catalog, $fk_schema, $fk_table);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $odbc
 * @param int $data_type
 * @return resource
 * @throws UodbcException
 *
 */
function odbc_gettypeinfo($odbc, int $data_type = 0)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_gettypeinfo($odbc, $data_type);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $statement
 * @param int $length
 * @throws UodbcException
 *
 */
function odbc_longreadlen($statement, int $length): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_longreadlen($statement, $length);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $statement
 * @return int
 * @throws UodbcException
 *
 */
function odbc_num_fields($statement): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_num_fields($statement);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === -1) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $dsn
 * @param string $user
 * @param string $password
 * @param int $cursor_option
 * @return resource
 * @throws UodbcException
 *
 */
function odbc_pconnect(string $dsn, string $user, string $password, int $cursor_option = SQL_CUR_USE_DRIVER)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_pconnect($dsn, $user, $password, $cursor_option);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $odbc
 * @param string $query
 * @return resource
 * @throws UodbcException
 *
 */
function odbc_prepare($odbc, string $query)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_prepare($odbc, $query);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $odbc
 * @param string $catalog
 * @param string $schema
 * @param string $table
 * @return resource
 * @throws UodbcException
 *
 */
function odbc_primarykeys($odbc, string $catalog, string $schema, string $table)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_primarykeys($odbc, $catalog, $schema, $table);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param  $odbc
 * @param null|string $catalog
 * @param null|string $schema
 * @param null|string $procedure
 * @param null|string $column
 * @return resource
 * @throws UodbcException
 *
 */
function odbc_procedurecolumns($odbc, ?string $catalog = null, ?string $schema = null, ?string $procedure = null, ?string $column = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($column !== null) {
            $safeResult = \odbc_procedurecolumns($odbc, $catalog, $schema, $procedure, $column);
        } elseif ($procedure !== null) {
            $safeResult = \odbc_procedurecolumns($odbc, $catalog, $schema, $procedure);
        } elseif ($schema !== null) {
            $safeResult = \odbc_procedurecolumns($odbc, $catalog, $schema);
        } elseif ($catalog !== null) {
            $safeResult = \odbc_procedurecolumns($odbc, $catalog);
        } else {
            $safeResult = \odbc_procedurecolumns($odbc);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param  $odbc
 * @param null|string $catalog
 * @param null|string $schema
 * @param null|string $procedure
 * @return resource
 * @throws UodbcException
 *
 */
function odbc_procedures($odbc, ?string $catalog = null, ?string $schema = null, ?string $procedure = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($procedure !== null) {
            $safeResult = \odbc_procedures($odbc, $catalog, $schema, $procedure);
        } elseif ($schema !== null) {
            $safeResult = \odbc_procedures($odbc, $catalog, $schema);
        } elseif ($catalog !== null) {
            $safeResult = \odbc_procedures($odbc, $catalog);
        } else {
            $safeResult = \odbc_procedures($odbc);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $statement
 * @param string $format
 * @return int
 * @throws UodbcException
 *
 */
function odbc_result_all($statement, string $format = ""): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_result_all($statement, $format);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $statement
 * @param mixed $field
 * @return mixed
 * @throws UodbcException
 *
 */
function odbc_result($statement, $field)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_result($statement, $field);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $odbc
 * @throws UodbcException
 *
 */
function odbc_rollback($odbc): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_rollback($odbc);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $odbc
 * @param int $which
 * @param int $option
 * @param int $value
 * @throws UodbcException
 *
 */
function odbc_setoption($odbc, int $which, int $option, int $value): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_setoption($odbc, $which, $option, $value);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $odbc
 * @param int $type
 * @param string $catalog
 * @param string $schema
 * @param string $table
 * @param int $scope
 * @param int $nullable
 * @return resource
 * @throws UodbcException
 *
 */
function odbc_specialcolumns($odbc, int $type, string $catalog, string $schema, string $table, int $scope, int $nullable)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_specialcolumns($odbc, $type, $catalog, $schema, $table, $scope, $nullable);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $odbc
 * @param string $catalog
 * @param string $schema
 * @param string $table
 * @param int $unique
 * @param int $accuracy
 * @return resource
 * @throws UodbcException
 *
 */
function odbc_statistics($odbc, string $catalog, string $schema, string $table, int $unique, int $accuracy)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_statistics($odbc, $catalog, $schema, $table, $unique, $accuracy);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $odbc
 * @param string $catalog
 * @param string $schema
 * @param string $table
 * @return resource
 * @throws UodbcException
 *
 */
function odbc_tableprivileges($odbc, string $catalog, string $schema, string $table)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \odbc_tableprivileges($odbc, $catalog, $schema, $table);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $odbc
 * @param null|string $catalog
 * @param null|string $schema
 * @param null|string $table
 * @param null|string $types
 * @return resource
 * @throws UodbcException
 *
 */
function odbc_tables($odbc, ?string $catalog = null, ?string $schema = null, ?string $table = null, ?string $types = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($types !== null) {
            $safeResult = \odbc_tables($odbc, $catalog, $schema, $table, $types);
        } elseif ($table !== null) {
            $safeResult = \odbc_tables($odbc, $catalog, $schema, $table);
        } elseif ($schema !== null) {
            $safeResult = \odbc_tables($odbc, $catalog, $schema);
        } elseif ($catalog !== null) {
            $safeResult = \odbc_tables($odbc, $catalog);
        } else {
            $safeResult = \odbc_tables($odbc);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UodbcException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
