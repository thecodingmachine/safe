<?php

namespace Safe;

use Safe\Exceptions\LibxmlException;

/**
 * @param callable $resolver_function
 * @throws LibxmlException
 *
 */
function libxml_set_external_entity_loader(callable $resolver_function): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \libxml_set_external_entity_loader($resolver_function);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw LibxmlException::createFromPhpError($safeErrorCapture->lastError());
    }
}
