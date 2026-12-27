<?php

namespace Safe;

use Safe\Exceptions\RnpException;

/**
 * @param \RnpFFI $ffi
 * @param string $input
 * @return string
 * @throws RnpException
 *
 */
function rnp_decrypt(\RnpFFI $ffi, string $input): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_decrypt($ffi, $input);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $input
 * @param int $flags
 * @return string
 * @throws RnpException
 *
 */
function rnp_dump_packets_to_json(string $input, int $flags): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_dump_packets_to_json($input, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $input
 * @param int $flags
 * @return string
 * @throws RnpException
 *
 */
function rnp_dump_packets(string $input, int $flags): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_dump_packets($input, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $pub_format
 * @param string $sec_format
 * @return \RnpFFI
 * @throws RnpException
 *
 */
function rnp_ffi_create(string $pub_format, string $sec_format): \RnpFFI
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_ffi_create($pub_format, $sec_format);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \RnpFFI $ffi
 * @param callable $password_callback
 * @throws RnpException
 *
 */
function rnp_ffi_set_pass_provider(\RnpFFI $ffi, callable $password_callback): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_ffi_set_pass_provider($ffi, $password_callback);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \RnpFFI $ffi
 * @param string $input
 * @param int $flags
 * @return string
 * @throws RnpException
 *
 */
function rnp_import_keys(\RnpFFI $ffi, string $input, int $flags): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_import_keys($ffi, $input, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \RnpFFI $ffi
 * @param string $input
 * @param int $flags
 * @return string
 * @throws RnpException
 *
 */
function rnp_import_signatures(\RnpFFI $ffi, string $input, int $flags): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_import_signatures($ffi, $input, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \RnpFFI $ffi
 * @param string $key_fp
 * @param string $subkey_fp
 * @param string $uid
 * @param int $flags
 * @return string
 * @throws RnpException
 *
 */
function rnp_key_export_autocrypt(\RnpFFI $ffi, string $key_fp, string $subkey_fp, string $uid, int $flags): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_key_export_autocrypt($ffi, $key_fp, $subkey_fp, $uid, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \RnpFFI $ffi
 * @param string $key_fp
 * @param int $flags
 * @param array $options
 * @return string
 * @throws RnpException
 *
 */
function rnp_key_export_revocation(\RnpFFI $ffi, string $key_fp, int $flags, ?array $options = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($options !== null) {
            $safeResult = \rnp_key_export_revocation($ffi, $key_fp, $flags, $options);
        } else {
            $safeResult = \rnp_key_export_revocation($ffi, $key_fp, $flags);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \RnpFFI $ffi
 * @param string $key_fp
 * @param int $flags
 * @return string
 * @throws RnpException
 *
 */
function rnp_key_export(\RnpFFI $ffi, string $key_fp, int $flags): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_key_export($ffi, $key_fp, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \RnpFFI $ffi
 * @param string $key_fp
 * @return array
 * @throws RnpException
 *
 */
function rnp_key_get_info(\RnpFFI $ffi, string $key_fp): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_key_get_info($ffi, $key_fp);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \RnpFFI $ffi
 * @param string $key_fp
 * @param int $flags
 * @throws RnpException
 *
 */
function rnp_key_remove(\RnpFFI $ffi, string $key_fp, int $flags): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_key_remove($ffi, $key_fp, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \RnpFFI $ffi
 * @param string $key_fp
 * @param int $flags
 * @param array $options
 * @throws RnpException
 *
 */
function rnp_key_revoke(\RnpFFI $ffi, string $key_fp, int $flags, ?array $options = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($options !== null) {
            $safeResult = \rnp_key_revoke($ffi, $key_fp, $flags, $options);
        } else {
            $safeResult = \rnp_key_revoke($ffi, $key_fp, $flags);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \RnpFFI $ffi
 * @param string $identifier_type
 * @return array
 * @throws RnpException
 *
 */
function rnp_list_keys(\RnpFFI $ffi, string $identifier_type): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_list_keys($ffi, $identifier_type);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \RnpFFI $ffi
 * @param string $format
 * @param string $input_path
 * @param int $flags
 * @throws RnpException
 *
 */
function rnp_load_keys_from_path(\RnpFFI $ffi, string $format, string $input_path, int $flags): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_load_keys_from_path($ffi, $format, $input_path, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \RnpFFI $ffi
 * @param string $format
 * @param string $input
 * @param int $flags
 * @throws RnpException
 *
 */
function rnp_load_keys(\RnpFFI $ffi, string $format, string $input, int $flags): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_load_keys($ffi, $format, $input, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \RnpFFI $ffi
 * @param string $identifier_type
 * @param string $identifier
 * @return string
 * @throws RnpException
 *
 */
function rnp_locate_key(\RnpFFI $ffi, string $identifier_type, string $identifier): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_locate_key($ffi, $identifier_type, $identifier);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \RnpFFI $ffi
 * @param string $message
 * @param array $recipient_keys_fp
 * @param array $options
 * @return string
 * @throws RnpException
 *
 */
function rnp_op_encrypt(\RnpFFI $ffi, string $message, array $recipient_keys_fp, ?array $options = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($options !== null) {
            $safeResult = \rnp_op_encrypt($ffi, $message, $recipient_keys_fp, $options);
        } else {
            $safeResult = \rnp_op_encrypt($ffi, $message, $recipient_keys_fp);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \RnpFFI $ffi
 * @param string $userid
 * @param string $key_alg
 * @param string $sub_alg
 * @param array $options
 * @return string
 * @throws RnpException
 *
 */
function rnp_op_generate_key(\RnpFFI $ffi, string $userid, string $key_alg, ?string $sub_alg = null, ?array $options = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($options !== null) {
            $safeResult = \rnp_op_generate_key($ffi, $userid, $key_alg, $sub_alg, $options);
        } elseif ($sub_alg !== null) {
            $safeResult = \rnp_op_generate_key($ffi, $userid, $key_alg, $sub_alg);
        } else {
            $safeResult = \rnp_op_generate_key($ffi, $userid, $key_alg);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \RnpFFI $ffi
 * @param string $data
 * @param array $keys_fp
 * @param array $options
 * @return string
 * @throws RnpException
 *
 */
function rnp_op_sign_cleartext(\RnpFFI $ffi, string $data, array $keys_fp, ?array $options = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($options !== null) {
            $safeResult = \rnp_op_sign_cleartext($ffi, $data, $keys_fp, $options);
        } else {
            $safeResult = \rnp_op_sign_cleartext($ffi, $data, $keys_fp);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \RnpFFI $ffi
 * @param string $data
 * @param array $keys_fp
 * @param array $options
 * @return string
 * @throws RnpException
 *
 */
function rnp_op_sign_detached(\RnpFFI $ffi, string $data, array $keys_fp, ?array $options = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($options !== null) {
            $safeResult = \rnp_op_sign_detached($ffi, $data, $keys_fp, $options);
        } else {
            $safeResult = \rnp_op_sign_detached($ffi, $data, $keys_fp);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \RnpFFI $ffi
 * @param string $data
 * @param array $keys_fp
 * @param array $options
 * @return string
 * @throws RnpException
 *
 */
function rnp_op_sign(\RnpFFI $ffi, string $data, array $keys_fp, ?array $options = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($options !== null) {
            $safeResult = \rnp_op_sign($ffi, $data, $keys_fp, $options);
        } else {
            $safeResult = \rnp_op_sign($ffi, $data, $keys_fp);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \RnpFFI $ffi
 * @param string $data
 * @param string $signature
 * @return array
 * @throws RnpException
 *
 */
function rnp_op_verify_detached(\RnpFFI $ffi, string $data, string $signature): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_op_verify_detached($ffi, $data, $signature);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \RnpFFI $ffi
 * @param string $data
 * @return array
 * @throws RnpException
 *
 */
function rnp_op_verify(\RnpFFI $ffi, string $data): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_op_verify($ffi, $data);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \RnpFFI $ffi
 * @param string $format
 * @param string $output_path
 * @param int $flags
 * @throws RnpException
 *
 */
function rnp_save_keys_to_path(\RnpFFI $ffi, string $format, string $output_path, int $flags): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_save_keys_to_path($ffi, $format, $output_path, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \RnpFFI $ffi
 * @param string $format
 * @param string $output
 * @param int $flags
 * @throws RnpException
 *
 */
function rnp_save_keys(\RnpFFI $ffi, string $format, string &$output, int $flags): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_save_keys($ffi, $format, $output, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $type
 * @return string
 * @throws RnpException
 *
 */
function rnp_supported_features(string $type): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rnp_supported_features($type);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RnpException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
