<?php

namespace Safe;

use Safe\Exceptions\UopzException;

/**
 * @param string $class
 * @param string $parent
 * @throws UopzException
 *
 */
function uopz_extend(string $class, string $parent): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \uopz_extend($class, $parent);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UopzException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $class
 * @param string $interface
 * @throws UopzException
 *
 */
function uopz_implement(string $class, string $interface): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \uopz_implement($class, $interface);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw UopzException::createFromPhpError($safeErrorCapture->lastError());
    }
}
