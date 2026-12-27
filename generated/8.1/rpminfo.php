<?php

namespace Safe;

use Safe\Exceptions\RpminfoException;

/**
 * @param int $tag
 * @throws RpminfoException
 *
 */
function rpmaddtag(int $tag): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rpmaddtag($tag);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw RpminfoException::createFromPhpError($safeErrorCapture->lastError());
    }
}
