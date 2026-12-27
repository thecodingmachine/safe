<?php

namespace Safe;

use Safe\Exceptions\GnupgException;

/**
 * @param resource $identifier
 * @param string $fingerprint
 * @param string $passphrase
 * @throws GnupgException
 *
 */
function gnupg_adddecryptkey($identifier, string $fingerprint, string $passphrase): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gnupg_adddecryptkey($identifier, $fingerprint, $passphrase);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw GnupgException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $identifier
 * @param string $fingerprint
 * @throws GnupgException
 *
 */
function gnupg_addencryptkey($identifier, string $fingerprint): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gnupg_addencryptkey($identifier, $fingerprint);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw GnupgException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $identifier
 * @param string $fingerprint
 * @param string $passphrase
 * @throws GnupgException
 *
 */
function gnupg_addsignkey($identifier, string $fingerprint, ?string $passphrase = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($passphrase !== null) {
            $safeResult = \gnupg_addsignkey($identifier, $fingerprint, $passphrase);
        } else {
            $safeResult = \gnupg_addsignkey($identifier, $fingerprint);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw GnupgException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $identifier
 * @throws GnupgException
 *
 */
function gnupg_cleardecryptkeys($identifier): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gnupg_cleardecryptkeys($identifier);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw GnupgException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $identifier
 * @throws GnupgException
 *
 */
function gnupg_clearencryptkeys($identifier): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gnupg_clearencryptkeys($identifier);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw GnupgException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $identifier
 * @throws GnupgException
 *
 */
function gnupg_clearsignkeys($identifier): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gnupg_clearsignkeys($identifier);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw GnupgException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $identifier
 * @param string $key
 * @param bool $allow_secret
 * @throws GnupgException
 *
 */
function gnupg_deletekey($identifier, string $key, bool $allow_secret): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gnupg_deletekey($identifier, $key, $allow_secret);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw GnupgException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $identifier
 * @param int $armor
 * @throws GnupgException
 *
 */
function gnupg_setarmor($identifier, int $armor): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gnupg_setarmor($identifier, $armor);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw GnupgException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $identifier
 * @param int $signmode
 * @throws GnupgException
 *
 */
function gnupg_setsignmode($identifier, int $signmode): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gnupg_setsignmode($identifier, $signmode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw GnupgException::createFromPhpError($safeErrorCapture->lastError());
    }
}
