<?php

namespace Safe;

use Safe\Exceptions\XmlrpcException;

/**
 * @param \DateTime|string $value
 * @param string $type
 * @throws XmlrpcException
 *
 */
function xmlrpc_set_type(&$value, string $type): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \xmlrpc_set_type($value, $type);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw XmlrpcException::createFromPhpError($safeErrorCapture->lastError());
    }
}
