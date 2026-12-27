<?php

namespace Safe;

use Safe\Exceptions\GmpException;

/**
 * @param \GMP|int|string $seed
 * @throws GmpException
 *
 */
function gmp_random_seed($seed): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \gmp_random_seed($seed);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw GmpException::createFromPhpError($safeErrorCapture->lastError());
    }
}
