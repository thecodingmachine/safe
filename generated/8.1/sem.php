<?php

namespace Safe;

use Safe\Exceptions\SemException;

/**
 * @param int $key
 * @param int $permissions
 * @return \SysvMessageQueue
 * @throws SemException
 *
 */
function msg_get_queue(int $key, int $permissions = 0666): \SysvMessageQueue
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \msg_get_queue($key, $permissions);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $key
 * @throws SemException
 *
 */
function msg_queue_exists(int $key): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \msg_queue_exists($key);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \SysvMessageQueue $queue
 * @param int $desired_message_type
 * @param int|null $received_message_type
 * @param int $max_message_size
 * @param mixed $message
 * @param bool $unserialize
 * @param int $flags
 * @param int|null $error_code
 * @throws SemException
 *
 */
function msg_receive(\SysvMessageQueue $queue, int $desired_message_type, ?int &$received_message_type, int $max_message_size, &$message, bool $unserialize = true, int $flags = 0, ?int &$error_code = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \msg_receive($queue, $desired_message_type, $received_message_type, $max_message_size, $message, $unserialize, $flags, $error_code);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \SysvMessageQueue $queue
 * @throws SemException
 *
 */
function msg_remove_queue(\SysvMessageQueue $queue): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \msg_remove_queue($queue);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \SysvMessageQueue $queue
 * @param int $message_type
 * @param mixed $message
 * @param bool $serialize
 * @param bool $blocking
 * @param int|null $error_code
 * @throws SemException
 *
 */
function msg_send(\SysvMessageQueue $queue, int $message_type, $message, bool $serialize = true, bool $blocking = true, ?int &$error_code = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \msg_send($queue, $message_type, $message, $serialize, $blocking, $error_code);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \SysvMessageQueue $queue
 * @param array $data
 * @throws SemException
 *
 */
function msg_set_queue(\SysvMessageQueue $queue, array $data): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \msg_set_queue($queue, $data);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \SysvMessageQueue $queue
 * @return array
 * @throws SemException
 *
 */
function msg_stat_queue(\SysvMessageQueue $queue): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \msg_stat_queue($queue);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \SysvSemaphore $semaphore
 * @param bool $non_blocking
 * @throws SemException
 *
 */
function sem_acquire(\SysvSemaphore $semaphore, bool $non_blocking = false): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sem_acquire($semaphore, $non_blocking);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $key
 * @param int $max_acquire
 * @param int $permissions
 * @param bool $auto_release
 * @return \SysvSemaphore
 * @throws SemException
 *
 */
function sem_get(int $key, int $max_acquire = 1, int $permissions = 0666, bool $auto_release = true): \SysvSemaphore
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sem_get($key, $max_acquire, $permissions, $auto_release);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \SysvSemaphore $semaphore
 * @throws SemException
 *
 */
function sem_release(\SysvSemaphore $semaphore): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sem_release($semaphore);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \SysvSemaphore $semaphore
 * @throws SemException
 *
 */
function sem_remove(\SysvSemaphore $semaphore): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \sem_remove($semaphore);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $key
 * @param int|null $size
 * @param int $permissions
 * @return \SysvSharedMemory
 * @throws SemException
 *
 */
function shm_attach(int $key, ?int $size = null, int $permissions = 0666): \SysvSharedMemory
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($permissions !== 0666) {
            $safeResult = \shm_attach($key, $size, $permissions);
        } elseif ($size !== null) {
            $safeResult = \shm_attach($key, $size);
        } else {
            $safeResult = \shm_attach($key);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \SysvSharedMemory $shm
 * @throws SemException
 *
 */
function shm_detach(\SysvSharedMemory $shm): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \shm_detach($shm);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \SysvSharedMemory $shm
 * @param int $key
 * @param mixed $value
 * @throws SemException
 *
 */
function shm_put_var(\SysvSharedMemory $shm, int $key, $value): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \shm_put_var($shm, $key, $value);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \SysvSharedMemory $shm
 * @param int $key
 * @throws SemException
 *
 */
function shm_remove_var(\SysvSharedMemory $shm, int $key): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \shm_remove_var($shm, $key);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \SysvSharedMemory $shm
 * @throws SemException
 *
 */
function shm_remove(\SysvSharedMemory $shm): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \shm_remove($shm);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw SemException::createFromPhpError($safeErrorCapture->lastError());
    }
}
