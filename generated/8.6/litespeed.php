<?php

namespace Safe;

use Safe\Exceptions\LitespeedException;

/**
 * @throws LitespeedException
 *
 */
function litespeed_finish_request(): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \litespeed_finish_request();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw LitespeedException::createFromPhpError($safeErrorCapture->lastError());
    }
}
