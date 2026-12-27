<?php

namespace Safe;

use Safe\Exceptions\DirException;

/**
 * @param string $directory
 * @throws DirException
 *
 */
function chdir(string $directory): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \chdir($directory);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw DirException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $directory
 * @throws DirException
 *
 */
function chroot(string $directory): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \chroot($directory);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw DirException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $directory
 * @param null|resource $context
 * @return \Directory
 * @throws DirException
 *
 */
function dir(string $directory, $context = null): \Directory
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($context !== null) {
            $safeResult = \dir($directory, $context);
        } else {
            $safeResult = \dir($directory);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw DirException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return non-empty-string
 * @throws DirException
 *
 */
function getcwd(): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \getcwd();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw DirException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $directory
 * @param null|resource $context
 * @return resource
 * @throws DirException
 *
 */
function opendir(string $directory, $context = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($context !== null) {
            $safeResult = \opendir($directory, $context);
        } else {
            $safeResult = \opendir($directory);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw DirException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $directory
 * @param SCANDIR_SORT_ASCENDING|SCANDIR_SORT_DESCENDING|SCANDIR_SORT_NONE $sorting_order
 * @param null|resource $context
 * @return list
 * @throws DirException
 *
 */
function scandir(string $directory, int $sorting_order = SCANDIR_SORT_ASCENDING, $context = null): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($context !== null) {
            $safeResult = \scandir($directory, $sorting_order, $context);
        } else {
            $safeResult = \scandir($directory, $sorting_order);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw DirException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
