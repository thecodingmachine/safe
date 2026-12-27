<?php

namespace Safe;

use Safe\Exceptions\GettextException;

/**
 * @param string $domain
 * @param string $directory
 * @return string
 * @throws GettextException
 *
 */
function bindtextdomain(string $domain, string $directory): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \bindtextdomain($domain, $directory);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw GettextException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
