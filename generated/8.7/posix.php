<?php

namespace Safe;

use Safe\Exceptions\PosixException;

/**
 * @param string $filename
 * @param int $flags
 * @throws PosixException
 *
 */
function posix_access(string $filename, int $flags = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_access($filename, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @param int $flags
 * @throws PosixException
 *
 */
function posix_eaccess(string $filename, int $flags = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_eaccess($filename, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $group_id
 * @return array{name: string, passwd: string, gid: int, members: list}
 * @throws PosixException
 *
 */
function posix_getgrgid(int $group_id): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_getgrgid($group_id);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $name
 * @return array{name: string, passwd: string, gid: int, members: list}
 * @throws PosixException
 *
 */
function posix_getgrnam(string $name): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_getgrnam($name);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return list
 * @throws PosixException
 *
 */
function posix_getgroups(): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_getgroups();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return string
 * @throws PosixException
 *
 */
function posix_getlogin(): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_getlogin();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $user_id
 * @return array{name: string, passwd: string, uid: int, gid: int, gecos: string, dir: string, shell: string}
 * @throws PosixException
 *
 */
function posix_getpwuid(int $user_id): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_getpwuid($user_id);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int|null $resource
 * @return array
 * @throws PosixException
 *
 */
function posix_getrlimit(?int $resource = null): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($resource !== null) {
            $safeResult = \posix_getrlimit($resource);
        } else {
            $safeResult = \posix_getrlimit();
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $process_id
 * @return int
 * @throws PosixException
 *
 */
function posix_getsid(int $process_id): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_getsid($process_id);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $username
 * @param int $group_id
 * @throws PosixException
 *
 */
function posix_initgroups(string $username, int $group_id): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_initgroups($username, $group_id);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $process_id
 * @param int $signal
 * @throws PosixException
 *
 */
function posix_kill(int $process_id, int $signal): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_kill($process_id, $signal);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @param int $permissions
 * @throws PosixException
 *
 */
function posix_mkfifo(string $filename, int $permissions): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_mkfifo($filename, $permissions);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @param int $flags
 * @param int $major
 * @param int $minor
 * @throws PosixException
 *
 */
function posix_mknod(string $filename, int $flags, int $major = 0, int $minor = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_mknod($filename, $flags, $major, $minor);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $path
 * @param int $name
 * @return int
 * @throws PosixException
 *
 */
function posix_pathconf(string $path, int $name): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_pathconf($path, $name);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $group_id
 * @throws PosixException
 *
 */
function posix_setegid(int $group_id): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_setegid($group_id);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $user_id
 * @throws PosixException
 *
 */
function posix_seteuid(int $user_id): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_seteuid($user_id);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $group_id
 * @throws PosixException
 *
 */
function posix_setgid(int $group_id): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_setgid($group_id);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $process_id
 * @param int $process_group_id
 * @throws PosixException
 *
 */
function posix_setpgid(int $process_id, int $process_group_id): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_setpgid($process_id, $process_group_id);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $resource
 * @param int $soft_limit
 * @param int $hard_limit
 * @throws PosixException
 *
 */
function posix_setrlimit(int $resource, int $soft_limit, int $hard_limit): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_setrlimit($resource, $soft_limit, $hard_limit);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @return int
 * @throws PosixException
 *
 */
function posix_setsid(): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_setsid();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === -1) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $user_id
 * @throws PosixException
 *
 */
function posix_setuid(int $user_id): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_setuid($user_id);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @return array
 * @throws PosixException
 *
 */
function posix_times(): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_times();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return array
 * @throws PosixException
 *
 */
function posix_uname(): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \posix_uname();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw PosixException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
