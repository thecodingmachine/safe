<?php

namespace Safe;

use Safe\Exceptions\PspellException;

/**
 * @param int $dictionary
 * @param string $word
 * @throws PspellException
 *
 */
function pspell_add_to_personal(int $dictionary, string $word): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pspell_add_to_personal($dictionary, $word);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PspellException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $dictionary
 * @param string $word
 * @throws PspellException
 *
 */
function pspell_add_to_session(int $dictionary, string $word): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pspell_add_to_session($dictionary, $word);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PspellException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $dictionary
 * @throws PspellException
 *
 */
function pspell_clear_session(int $dictionary): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pspell_clear_session($dictionary);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PspellException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $language
 * @param string $spelling
 * @param string $jargon
 * @param string $encoding
 * @return int
 * @throws PspellException
 *
 */
function pspell_config_create(string $language, string $spelling = "", string $jargon = "", string $encoding = ""): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pspell_config_create($language, $spelling, $jargon, $encoding);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PspellException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $config
 * @param string $directory
 * @throws PspellException
 *
 */
function pspell_config_data_dir(int $config, string $directory): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pspell_config_data_dir($config, $directory);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PspellException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $config
 * @param string $directory
 * @throws PspellException
 *
 */
function pspell_config_dict_dir(int $config, string $directory): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pspell_config_dict_dir($config, $directory);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PspellException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $config
 * @param int $min_length
 * @throws PspellException
 *
 */
function pspell_config_ignore(int $config, int $min_length): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pspell_config_ignore($config, $min_length);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PspellException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $config
 * @param int $mode
 * @throws PspellException
 *
 */
function pspell_config_mode(int $config, int $mode): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pspell_config_mode($config, $mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PspellException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $config
 * @param string $filename
 * @throws PspellException
 *
 */
function pspell_config_personal(int $config, string $filename): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pspell_config_personal($config, $filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PspellException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $config
 * @param string $filename
 * @throws PspellException
 *
 */
function pspell_config_repl(int $config, string $filename): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pspell_config_repl($config, $filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PspellException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $config
 * @param bool $allow
 * @throws PspellException
 *
 */
function pspell_config_runtogether(int $config, bool $allow): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pspell_config_runtogether($config, $allow);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PspellException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $config
 * @param bool $save
 * @throws PspellException
 *
 */
function pspell_config_save_repl(int $config, bool $save): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pspell_config_save_repl($config, $save);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PspellException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $config
 * @return int
 * @throws PspellException
 *
 */
function pspell_new_config(int $config): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pspell_new_config($config);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PspellException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @param string $language
 * @param string $spelling
 * @param string $jargon
 * @param string $encoding
 * @param int $mode
 * @return int
 * @throws PspellException
 *
 */
function pspell_new_personal(string $filename, string $language, string $spelling = "", string $jargon = "", string $encoding = "", int $mode = 0): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pspell_new_personal($filename, $language, $spelling, $jargon, $encoding, $mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PspellException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $language
 * @param string $spelling
 * @param string $jargon
 * @param string $encoding
 * @param int $mode
 * @return int
 * @throws PspellException
 *
 */
function pspell_new(string $language, string $spelling = "", string $jargon = "", string $encoding = "", int $mode = 0): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pspell_new($language, $spelling, $jargon, $encoding, $mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PspellException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $dictionary
 * @throws PspellException
 *
 */
function pspell_save_wordlist(int $dictionary): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pspell_save_wordlist($dictionary);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PspellException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $dictionary
 * @param string $misspelled
 * @param string $correct
 * @throws PspellException
 *
 */
function pspell_store_replacement(int $dictionary, string $misspelled, string $correct): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pspell_store_replacement($dictionary, $misspelled, $correct);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PspellException::createFromPhpError($safeErrorCapture->lastError());
    }
}
