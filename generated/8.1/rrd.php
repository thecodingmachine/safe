<?php

namespace Safe;

use Safe\Exceptions\RrdException;

/**
 * @param string $filename
 * @param array $options
 * @throws RrdException
 *
 */
function rrd_create(string $filename, array $options): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rrd_create($filename, $options);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RrdException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $file
 * @param int $raaindex
 * @return int
 * @throws RrdException
 *
 */
function rrd_first(string $file, int $raaindex = 0): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rrd_first($file, $raaindex);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RrdException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @param array $options
 * @return array
 * @throws RrdException
 *
 */
function rrd_graph(string $filename, array $options): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rrd_graph($filename, $options);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RrdException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return array
 * @throws RrdException
 *
 */
function rrd_info(string $filename): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rrd_info($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RrdException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return array
 * @throws RrdException
 *
 */
function rrd_lastupdate(string $filename): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rrd_lastupdate($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RrdException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $xml_file
 * @param string $rrd_file
 * @param array $options
 * @throws RrdException
 *
 */
function rrd_restore(string $xml_file, string $rrd_file, ?array $options = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($options !== null) {
            $safeResult = \rrd_restore($xml_file, $rrd_file, $options);
        } else {
            $safeResult = \rrd_restore($xml_file, $rrd_file);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RrdException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @param array $options
 * @throws RrdException
 *
 */
function rrd_tune(string $filename, array $options): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rrd_tune($filename, $options);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RrdException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @param array $options
 * @throws RrdException
 *
 */
function rrd_update(string $filename, array $options): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rrd_update($filename, $options);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RrdException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param array $options
 * @return array
 * @throws RrdException
 *
 */
function rrd_xport(array $options): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rrd_xport($options);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RrdException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
