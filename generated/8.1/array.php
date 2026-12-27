<?php

namespace Safe;

use Safe\Exceptions\ArrayException;

/**
 * @param array $keys
 * @param array $values
 * @return array
 * @throws ArrayException
 *
 */
function array_combine(array $keys, array $values): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \array_combine($keys, $values);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ArrayException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param array $array
 * @return array
 * @throws ArrayException
 *
 */
function array_flip(array $array): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \array_flip($array);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === null) {
        throw ArrayException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param array $array
 * @param array $replacements
 * @return array
 * @throws ArrayException
 *
 */
function array_replace_recursive(array $array, array ...$replacements): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($replacements !== []) {
            $safeResult = \array_replace_recursive($array, ...$replacements);
        } else {
            $safeResult = \array_replace_recursive($array);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === null) {
        throw ArrayException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param array $array
 * @param array $replacements
 * @return array
 * @throws ArrayException
 *
 */
function array_replace(array $array, array ...$replacements): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($replacements !== []) {
            $safeResult = \array_replace($array, ...$replacements);
        } else {
            $safeResult = \array_replace($array);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === null) {
        throw ArrayException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param array|object $array
 * @param callable $callback
 * @param mixed $arg
 * @throws ArrayException
 *
 */
function array_walk_recursive(&$array, callable $callback, $arg = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($arg !== null) {
            $safeResult = \array_walk_recursive($array, $callback, $arg);
        } else {
            $safeResult = \array_walk_recursive($array, $callback);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ArrayException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param array $array
 * @throws ArrayException
 *
 */
function shuffle(array &$array): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \shuffle($array);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ArrayException::createFromPhpError($safeErrorCapture->lastError());
    }
}
