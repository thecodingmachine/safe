<?php

namespace Safe;

use Safe\Exceptions\ClassobjException;

/**
 * @param string $class
 * @param string $alias
 * @param bool $autoload
 * @throws ClassobjException
 *
 */
function class_alias(string $class, string $alias, bool $autoload = true): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \class_alias($class, $alias, $autoload);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ClassobjException::createFromPhpError($safeErrorCapture->lastError());
    }
}
