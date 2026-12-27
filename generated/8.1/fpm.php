<?php

namespace Safe;

use Safe\Exceptions\FpmException;

/**
 * @throws FpmException
 *
 */
function fastcgi_finish_request(): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \fastcgi_finish_request();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FpmException::createFromPhpError($safeErrorCapture->lastError());
    }
}
