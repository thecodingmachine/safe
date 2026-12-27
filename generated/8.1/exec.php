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
 * @param string $cmd
 * @param array $descriptorspec
 * @param null|resource[] $pipes
 * @param null|string $cwd
 * @param array|null $env
 * @param array|null $other_options
 * @return resource
 * @throws ExecException
 *
 */
function proc_open(string $cmd, array $descriptorspec, ?array &$pipes, ?string $cwd = null, ?array $env = null, ?array $other_options = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($other_options !== null) {
            $safeResult = \proc_open($cmd, $descriptorspec, $pipes, $cwd, $env, $other_options);
        } elseif ($env !== null) {
            $safeResult = \proc_open($cmd, $descriptorspec, $pipes, $cwd, $env);
        } elseif ($cwd !== null) {
            $safeResult = \proc_open($cmd, $descriptorspec, $pipes, $cwd);
        } else {
            $safeResult = \proc_open($cmd, $descriptorspec, $pipes);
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
