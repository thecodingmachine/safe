<?php

namespace Safe;

use Safe\Exceptions\MysqliException;

/**
 * @return array
 * @throws MysqliException
 *
 */
function mysqli_get_client_stats(): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \mysqli_get_client_stats();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw MysqliException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
