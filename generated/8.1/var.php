<?php

namespace Safe;

use Safe\Exceptions\VarException;

/**
 * @param mixed $var
 * @param string $type
 * @throws VarException
 *
 */
function settype(&$var, string $type): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \settype($var, $type);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw VarException::createFromPhpError($safeErrorCapture->lastError());
    }
}
