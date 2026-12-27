<?php

namespace Safe;

use Safe\Exceptions\GettextException;

/**
 * @param string $domain
 * @param null|string $directory
 * @return string
 * @throws GettextException
 *
 */
function bindtextdomain(string $domain, ?string $directory = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($directory !== null) {
            $safeResult = \bindtextdomain($domain, $directory);
        } else {
            $safeResult = \bindtextdomain($domain);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw GettextException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
