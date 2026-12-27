<?php

namespace Safe;

use Safe\Exceptions\PcntlException;

/**
 * @param int|null $pid
 * @return array|bool
 * @throws PcntlException
 *
 */
function pcntl_getcpuaffinity(?int $pid = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($pid !== null) {
            $safeResult = \pcntl_getcpuaffinity($pid);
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
 * @param int|null $pid
 * @param array $hmask
 * @throws PcntlException
 *
 */
function pcntl_setcpuaffinity(?int $pid = null, ?array $hmask = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($hmask !== null) {
            $safeResult = \pcntl_setcpuaffinity($pid, $hmask);
        } elseif ($pid !== null) {
            $safeResult = \pcntl_setcpuaffinity($pid);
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
