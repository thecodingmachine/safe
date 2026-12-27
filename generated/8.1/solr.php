<?php

namespace Safe;

use Safe\Exceptions\SolrException;

/**
 * @return string
 * @throws SolrException
 *
 */
function solr_get_version(): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \solr_get_version();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SolrException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
