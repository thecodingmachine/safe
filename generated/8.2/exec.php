<?php

namespace Safe;

use Safe\Exceptions\ExecException;

/**
 * @param string $command
 * @param array|null $output
 * @param int|null $result_code
 * @return string
 * @throws ExecException
 *
 */
function exec(string $command, ?array &$output = null, ?int &$result_code = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \exec($command, $output, $result_code);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ExecException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $process
 * @return int
 * @throws ExecException
 *
 */
function proc_close($process): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \proc_close($process);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === -1) {
        throw ExecException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $priority
 * @throws ExecException
 *
 */
function proc_nice(int $priority): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \proc_nice($priority);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ExecException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $command
 * @param array $descriptor_spec
 * @param null|resource[] $pipes
 * @param null|string $cwd
 * @param array|null $env_vars
 * @param array|null $options
 * @return resource
 * @throws ExecException
 *
 */
function proc_open(string $command, array $descriptor_spec, ?array &$pipes, ?string $cwd = null, ?array $env_vars = null, ?array $options = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($options !== null) {
            $safeResult = \proc_open($command, $descriptor_spec, $pipes, $cwd, $env_vars, $options);
        } elseif ($env_vars !== null) {
            $safeResult = \proc_open($command, $descriptor_spec, $pipes, $cwd, $env_vars);
        } elseif ($cwd !== null) {
            $safeResult = \proc_open($command, $descriptor_spec, $pipes, $cwd);
        } else {
            $safeResult = \proc_open($command, $descriptor_spec, $pipes);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ExecException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $command
 * @return null|string
 * @throws ExecException
 *
 */
function shell_exec(string $command): ?string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \shell_exec($command);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ExecException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $command
 * @param int|null $result_code
 * @return string
 * @throws ExecException
 *
 */
function system(string $command, ?int &$result_code = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \system($command, $result_code);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ExecException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
