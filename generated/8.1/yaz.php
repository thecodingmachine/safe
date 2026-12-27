<?php

namespace Safe;

use Safe\Exceptions\YazException;

/**
 * @param resource $id
 * @param string $query
 * @param array|null $result
 * @throws YazException
 *
 */
function yaz_ccl_parse($id, string $query, ?array &$result): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \yaz_ccl_parse($id, $query, $result);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw YazException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $id
 * @throws YazException
 *
 */
function yaz_close($id): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \yaz_close($id);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw YazException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $zurl
 * @param mixed $options
 * @return mixed
 * @throws YazException
 *
 */
function yaz_connect(string $zurl, $options = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($options !== null) {
            $safeResult = \yaz_connect($zurl, $options);
        } else {
            $safeResult = \yaz_connect($zurl);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw YazException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $id
 * @param string $databases
 * @throws YazException
 *
 */
function yaz_database($id, string $databases): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \yaz_database($id, $databases);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw YazException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $id
 * @param string $elementset
 * @throws YazException
 *
 */
function yaz_element($id, string $elementset): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \yaz_element($id, $elementset);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw YazException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $id
 * @throws YazException
 *
 */
function yaz_present($id): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \yaz_present($id);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw YazException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $id
 * @param string $type
 * @param string $query
 * @throws YazException
 *
 */
function yaz_search($id, string $type, string $query): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \yaz_search($id, $type, $query);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw YazException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param array $options
 * @return mixed
 * @throws YazException
 *
 */
function yaz_wait(?array &$options = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \yaz_wait($options);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw YazException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
