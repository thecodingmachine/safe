<?php

namespace Safe;

use Safe\Exceptions\PcntlException;

/**
 * @param string $path
 * @param array $args
 * @param array $env_vars
 * @throws PcntlException
 *
 */
function pcntl_exec(string $path, array $args = [], array $env_vars = []): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pcntl_exec($path, $args, $env_vars);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PcntlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int|null $process_id
 * @return array
 * @throws PcntlException
 *
 */
function pcntl_getcpuaffinity(?int $process_id = null): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($process_id !== null) {
            $safeResult = \pcntl_getcpuaffinity($process_id);
        } else {
            $safeResult = \pcntl_getcpuaffinity();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PcntlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int|null $process_id
 * @param int $mode
 * @return int
 * @throws PcntlException
 *
 */
function pcntl_getpriority(?int $process_id = null, int $mode = PRIO_PROCESS): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($mode !== PRIO_PROCESS) {
            $safeResult = \pcntl_getpriority($process_id, $mode);
        } elseif ($process_id !== null) {
            $safeResult = \pcntl_getpriority($process_id);
        } else {
            $safeResult = \pcntl_getpriority();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PcntlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int|null $process_id
 * @param array $cpu_ids
 * @throws PcntlException
 *
 */
function pcntl_setcpuaffinity(?int $process_id = null, array $cpu_ids = []): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($cpu_ids !== []) {
            $safeResult = \pcntl_setcpuaffinity($process_id, $cpu_ids);
        } elseif ($process_id !== null) {
            $safeResult = \pcntl_setcpuaffinity($process_id);
        } else {
            $safeResult = \pcntl_setcpuaffinity();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PcntlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int|null $process_id
 * @param int $nstype
 * @throws PcntlException
 *
 */
function pcntl_setns(?int $process_id = null, int $nstype = CLONE_NEWNET): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($nstype !== CLONE_NEWNET) {
            $safeResult = \pcntl_setns($process_id, $nstype);
        } elseif ($process_id !== null) {
            $safeResult = \pcntl_setns($process_id);
        } else {
            $safeResult = \pcntl_setns();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PcntlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $priority
 * @param int|null $process_id
 * @param int $mode
 * @throws PcntlException
 *
 */
function pcntl_setpriority(int $priority, ?int $process_id = null, int $mode = PRIO_PROCESS): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($mode !== PRIO_PROCESS) {
            $safeResult = \pcntl_setpriority($priority, $process_id, $mode);
        } elseif ($process_id !== null) {
            $safeResult = \pcntl_setpriority($priority, $process_id);
        } else {
            $safeResult = \pcntl_setpriority($priority);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PcntlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @throws PcntlException
 *
 */
function pcntl_signal_dispatch(): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pcntl_signal_dispatch();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PcntlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $signal
 * @param callable|int $handler
 * @param bool $restart_syscalls
 * @throws PcntlException
 *
 */
function pcntl_signal(int $signal, $handler, bool $restart_syscalls = true): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pcntl_signal($signal, $handler, $restart_syscalls);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PcntlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $mode
 * @param array $signals
 * @param array|null $old_signals
 * @throws PcntlException
 *
 */
function pcntl_sigprocmask(int $mode, array $signals, ?array &$old_signals = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pcntl_sigprocmask($mode, $signals, $old_signals);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PcntlException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param array $signals
 * @param array|null $info
 * @param int $seconds
 * @param int $nanoseconds
 * @return int
 * @throws PcntlException
 *
 */
function pcntl_sigtimedwait(array $signals, ?array &$info = [], int $seconds = 0, int $nanoseconds = 0): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pcntl_sigtimedwait($signals, $info, $seconds, $nanoseconds);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PcntlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param array $signals
 * @param array|null $info
 * @return int
 * @throws PcntlException
 *
 */
function pcntl_sigwaitinfo(array $signals, ?array &$info = []): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pcntl_sigwaitinfo($signals, $info);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PcntlException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $flags
 * @throws PcntlException
 *
 */
function pcntl_unshare(int $flags): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pcntl_unshare($flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PcntlException::createFromPhpError($safeErrorCapture->lastError());
    }
}
