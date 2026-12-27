<?php

namespace Safe;

use Safe\Exceptions\Oci8Exception;

/**
 * @param resource $statement
 * @param string $param
 * @param array $var
 * @param int $max_array_length
 * @param int $max_item_length
 * @param int $type
 * @throws Oci8Exception
 *
 */
function oci_bind_array_by_name($statement, string $param, array &$var, int $max_array_length, int $max_item_length = -1, int $type = SQLT_AFC): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_bind_array_by_name($statement, $param, $var, $max_array_length, $max_item_length, $type);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $statement
 * @param string $param
 * @param mixed $var
 * @param int $max_length
 * @param int $type
 * @throws Oci8Exception
 *
 */
function oci_bind_by_name($statement, string $param, &$var, int $max_length = -1, int $type = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_bind_by_name($statement, $param, $var, $max_length, $type);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $statement
 * @throws Oci8Exception
 *
 */
function oci_cancel($statement): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_cancel($statement);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $connection
 * @throws Oci8Exception
 *
 */
function oci_commit($connection): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_commit($connection);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $username
 * @param string $password
 * @param null|string $connection_string
 * @param string $encoding
 * @param int $session_mode
 * @return resource
 * @throws Oci8Exception
 *
 */
function oci_connect(string $username, string $password, ?string $connection_string = null, string $encoding = "", int $session_mode = OCI_DEFAULT)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($session_mode !== OCI_DEFAULT) {
            $safeResult = \oci_connect($username, $password, $connection_string, $encoding, $session_mode);
        } elseif ($encoding !== "") {
            $safeResult = \oci_connect($username, $password, $connection_string, $encoding);
        } elseif ($connection_string !== null) {
            $safeResult = \oci_connect($username, $password, $connection_string);
        } else {
            $safeResult = \oci_connect($username, $password);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $statement
 * @param string $column
 * @param mixed $var
 * @param int $type
 * @throws Oci8Exception
 *
 */
function oci_define_by_name($statement, string $column, &$var, int $type = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_define_by_name($statement, $column, $var, $type);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $statement
 * @param int $mode
 * @throws Oci8Exception
 *
 */
function oci_execute($statement, int $mode = OCI_COMMIT_ON_SUCCESS): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_execute($statement, $mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $statement
 * @param mixed $column
 * @return string
 * @throws Oci8Exception
 *
 */
function oci_field_name($statement, $column): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_field_name($statement, $column);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $statement
 * @param mixed $column
 * @return int
 * @throws Oci8Exception
 *
 */
function oci_field_precision($statement, $column): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_field_precision($statement, $column);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $statement
 * @param mixed $column
 * @return int
 * @throws Oci8Exception
 *
 */
function oci_field_scale($statement, $column): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_field_scale($statement, $column);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $statement
 * @param mixed $column
 * @return int
 * @throws Oci8Exception
 *
 */
function oci_field_size($statement, $column): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_field_size($statement, $column);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $statement
 * @param mixed $column
 * @return int
 * @throws Oci8Exception
 *
 */
function oci_field_type_raw($statement, $column): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_field_type_raw($statement, $column);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $statement
 * @param mixed $column
 * @return mixed
 * @throws Oci8Exception
 *
 */
function oci_field_type($statement, $column)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_field_type($statement, $column);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \OCILob $lob
 * @throws Oci8Exception
 *
 */
function oci_free_descriptor(\OCILob $lob): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_free_descriptor($lob);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $statement
 * @throws Oci8Exception
 *
 */
function oci_free_statement($statement): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_free_statement($statement);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $connection
 * @param string $type_name
 * @param null|string $schema
 * @return \OCI-Collection
 * @throws Oci8Exception
 *
 */
function oci_new_collection($connection, string $type_name, ?string $schema = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($schema !== null) {
            $safeResult = \oci_new_collection($connection, $type_name, $schema);
        } else {
            $safeResult = \oci_new_collection($connection, $type_name);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $username
 * @param string $password
 * @param null|string $connection_string
 * @param string $encoding
 * @param int $session_mode
 * @return resource
 * @throws Oci8Exception
 *
 */
function oci_new_connect(string $username, string $password, ?string $connection_string = null, string $encoding = "", int $session_mode = OCI_DEFAULT)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($session_mode !== OCI_DEFAULT) {
            $safeResult = \oci_new_connect($username, $password, $connection_string, $encoding, $session_mode);
        } elseif ($encoding !== "") {
            $safeResult = \oci_new_connect($username, $password, $connection_string, $encoding);
        } elseif ($connection_string !== null) {
            $safeResult = \oci_new_connect($username, $password, $connection_string);
        } else {
            $safeResult = \oci_new_connect($username, $password);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $connection
 * @return resource
 * @throws Oci8Exception
 *
 */
function oci_new_cursor($connection)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_new_cursor($connection);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $connection
 * @param int $type
 * @return \OCI-Lob|false
 * @throws Oci8Exception
 *
 */
function oci_new_descriptor($connection, int $type = OCI_DTYPE_LOB)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_new_descriptor($connection, $type);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === null) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $statement
 * @return 0|positive-int
 * @throws Oci8Exception
 *
 */
function oci_num_rows($statement): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_num_rows($statement);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $connection
 * @param string $sql
 * @return resource
 * @throws Oci8Exception
 *
 */
function oci_parse($connection, string $sql)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_parse($connection, $sql);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $username
 * @param string $password
 * @param null|string $connection_string
 * @param string $encoding
 * @param int $session_mode
 * @return resource
 * @throws Oci8Exception
 *
 */
function oci_pconnect(string $username, string $password, ?string $connection_string = null, string $encoding = "", int $session_mode = OCI_DEFAULT)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($session_mode !== OCI_DEFAULT) {
            $safeResult = \oci_pconnect($username, $password, $connection_string, $encoding, $session_mode);
        } elseif ($encoding !== "") {
            $safeResult = \oci_pconnect($username, $password, $connection_string, $encoding);
        } elseif ($connection_string !== null) {
            $safeResult = \oci_pconnect($username, $password, $connection_string);
        } else {
            $safeResult = \oci_pconnect($username, $password);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $connection
 * @param callable $callback
 * @throws Oci8Exception
 *
 */
function oci_register_taf_callback($connection, callable $callback): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_register_taf_callback($connection, $callback);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $statement
 * @param mixed $column
 * @return string
 * @throws Oci8Exception
 *
 */
function oci_result($statement, $column): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_result($statement, $column);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $connection
 * @throws Oci8Exception
 *
 */
function oci_rollback($connection): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_rollback($connection);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $connection
 * @return string
 * @throws Oci8Exception
 *
 */
function oci_server_version($connection): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_server_version($connection);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $connection
 * @param string $action
 * @throws Oci8Exception
 *
 */
function oci_set_action($connection, string $action): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_set_action($connection, $action);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $connection
 * @param int $timeout
 * @throws Oci8Exception
 *
 */
function oci_set_call_timeout($connection, int $timeout): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_set_call_timeout($connection, $timeout);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $connection
 * @param string $client_id
 * @throws Oci8Exception
 *
 */
function oci_set_client_identifier($connection, string $client_id): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_set_client_identifier($connection, $client_id);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $connection
 * @param string $client_info
 * @throws Oci8Exception
 *
 */
function oci_set_client_info($connection, string $client_info): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_set_client_info($connection, $client_info);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $connection
 * @param string $action
 * @throws Oci8Exception
 *
 */
function oci_set_db_operation($connection, string $action): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_set_db_operation($connection, $action);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $edition
 * @throws Oci8Exception
 *
 */
function oci_set_edition(string $edition): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_set_edition($edition);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $connection
 * @param string $name
 * @throws Oci8Exception
 *
 */
function oci_set_module_name($connection, string $name): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_set_module_name($connection, $name);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $statement
 * @param int $prefetch_lob_size
 * @throws Oci8Exception
 *
 */
function oci_set_prefetch_lob($statement, int $prefetch_lob_size): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_set_prefetch_lob($statement, $prefetch_lob_size);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $statement
 * @param int $rows
 * @throws Oci8Exception
 *
 */
function oci_set_prefetch($statement, int $rows): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_set_prefetch($statement, $rows);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $statement
 * @return string
 * @throws Oci8Exception
 *
 */
function oci_statement_type($statement): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_statement_type($statement);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $connection
 * @throws Oci8Exception
 *
 */
function oci_unregister_taf_callback($connection): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \oci_unregister_taf_callback($connection);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw Oci8Exception::createFromPhpError($safeErrorCapture->lastError());
    }
}
