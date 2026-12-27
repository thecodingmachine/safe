<?php

namespace Safe;

use Safe\Exceptions\FilesystemException;

/**
 * @param string $filename
 * @param int|string $group
 * @throws FilesystemException
 *
 */
function chgrp(string $filename, $group): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \chgrp($filename, $group);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @param int $permissions
 * @throws FilesystemException
 *
 */
function chmod(string $filename, int $permissions): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \chmod($filename, $permissions);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @param int|string $user
 * @throws FilesystemException
 *
 */
function chown(string $filename, $user): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \chown($filename, $user);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $from
 * @param string $to
 * @param null|resource $context
 * @throws FilesystemException
 *
 */
function copy(string $from, string $to, $context = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($context !== null) {
            $safeResult = \copy($from, $to, $context);
        } else {
            $safeResult = \copy($from, $to);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $directory
 * @return float
 * @throws FilesystemException
 *
 */
function disk_free_space(string $directory): float
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \disk_free_space($directory);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $directory
 * @return float
 * @throws FilesystemException
 *
 */
function disk_total_space(string $directory): float
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \disk_total_space($directory);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @throws FilesystemException
 *
 */
function fclose($stream): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \fclose($stream);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stream
 * @throws FilesystemException
 *
 */
function fdatasync($stream): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \fdatasync($stream);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stream
 * @throws FilesystemException
 *
 */
function fflush($stream): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \fflush($stream);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @param bool $use_include_path
 * @param null|resource $context
 * @param int $offset
 * @param 0|null|positive-int $length
 * @return string
 * @throws FilesystemException
 *
 */
function file_get_contents(string $filename, bool $use_include_path = false, $context = null, int $offset = 0, ?int $length = null): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($length !== null) {
            $safeResult = \file_get_contents($filename, $use_include_path, $context, $offset, $length);
        } elseif ($offset !== 0) {
            $safeResult = \file_get_contents($filename, $use_include_path, $context, $offset);
        } elseif ($context !== null) {
            $safeResult = \file_get_contents($filename, $use_include_path, $context);
        } else {
            $safeResult = \file_get_contents($filename, $use_include_path);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @param mixed $data
 * @param int $flags
 * @param null|resource $context
 * @return 0|positive-int
 * @throws FilesystemException
 *
 */
function file_put_contents(string $filename, $data, int $flags = 0, $context = null): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($context !== null) {
            $safeResult = \file_put_contents($filename, $data, $flags, $context);
        } else {
            $safeResult = \file_put_contents($filename, $data, $flags);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @param int-mask $flags
 * @param null|resource $context
 * @return list
 * @throws FilesystemException
 *
 */
function file(string $filename, int $flags = 0, $context = null): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($context !== null) {
            $safeResult = \file($filename, $flags, $context);
        } else {
            $safeResult = \file($filename, $flags);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return int
 * @throws FilesystemException
 *
 */
function fileatime(string $filename): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \fileatime($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return int
 * @throws FilesystemException
 *
 */
function filectime(string $filename): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \filectime($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return int
 * @throws FilesystemException
 *
 */
function fileinode(string $filename): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \fileinode($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return int
 * @throws FilesystemException
 *
 */
function filemtime(string $filename): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \filemtime($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return int
 * @throws FilesystemException
 *
 */
function fileowner(string $filename): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \fileowner($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return int
 * @throws FilesystemException
 *
 */
function fileperms(string $filename): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \fileperms($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return 0|positive-int
 * @throws FilesystemException
 *
 */
function filesize(string $filename): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \filesize($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return string
 * @throws FilesystemException
 *
 */
function filetype(string $filename): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \filetype($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @param int-mask $operation
 * @param 0|1|null $would_block
 * @throws FilesystemException
 *
 */
function flock($stream, int $operation, ?int &$would_block = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \flock($stream, $operation, $would_block);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @param string $mode
 * @param bool $use_include_path
 * @param null|resource $context
 * @return resource
 * @throws FilesystemException
 *
 */
function fopen(string $filename, string $mode, bool $use_include_path = false, $context = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($context !== null) {
            $safeResult = \fopen($filename, $mode, $use_include_path, $context);
        } else {
            $safeResult = \fopen($filename, $mode, $use_include_path);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @param positive-int $length
 * @return string
 * @throws FilesystemException
 *
 */
function fread($stream, int $length): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \fread($stream, $length);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @return array
 * @throws FilesystemException
 *
 */
function fstat($stream): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \fstat($stream);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @throws FilesystemException
 *
 */
function fsync($stream): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \fsync($stream);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stream
 * @return int
 * @throws FilesystemException
 *
 */
function ftell($stream): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftell($stream);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $stream
 * @param 0|positive-int $size
 * @throws FilesystemException
 *
 */
function ftruncate($stream, int $size): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \ftruncate($stream, $size);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stream
 * @param string $data
 * @param 0|null|positive-int $length
 * @return 0|positive-int
 * @throws FilesystemException
 *
 */
function fwrite($stream, string $data, ?int $length = null): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($length !== null) {
            $safeResult = \fwrite($stream, $data, $length);
        } else {
            $safeResult = \fwrite($stream, $data);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $pattern
 * @param int $flags
 * @return list
 * @throws FilesystemException
 *
 */
function glob(string $pattern, int $flags = 0): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \glob($pattern, $flags);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @param int|string $group
 * @throws FilesystemException
 *
 */
function lchgrp(string $filename, $group): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \lchgrp($filename, $group);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @param int|string $user
 * @throws FilesystemException
 *
 */
function lchown(string $filename, $user): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \lchown($filename, $user);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $target
 * @param string $link
 * @throws FilesystemException
 *
 */
function link(string $target, string $link): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \link($target, $link);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @return array
 * @throws FilesystemException
 *
 */
function lstat(string $filename): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \lstat($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $directory
 * @param int $permissions
 * @param bool $recursive
 * @param null|resource $context
 * @throws FilesystemException
 *
 */
function mkdir(string $directory, int $permissions = 0777, bool $recursive = false, $context = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($context !== null) {
            $safeResult = \mkdir($directory, $permissions, $recursive, $context);
        } else {
            $safeResult = \mkdir($directory, $permissions, $recursive);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @param bool $process_sections
 * @param int $scanner_mode
 * @return array
 * @throws FilesystemException
 *
 */
function parse_ini_file(string $filename, bool $process_sections = false, int $scanner_mode = INI_SCANNER_NORMAL): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \parse_ini_file($filename, $process_sections, $scanner_mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $ini_string
 * @param bool $process_sections
 * @param int $scanner_mode
 * @return array
 * @throws FilesystemException
 *
 */
function parse_ini_string(string $ini_string, bool $process_sections = false, int $scanner_mode = INI_SCANNER_NORMAL): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \parse_ini_string($ini_string, $process_sections, $scanner_mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param resource $handle
 * @return int
 * @throws FilesystemException
 *
 */
function pclose($handle): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \pclose($handle);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === -1) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $command
 * @param string $mode
 * @return resource
 * @throws FilesystemException
 *
 */
function popen(string $command, string $mode)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \popen($command, $mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @param bool $use_include_path
 * @param null|resource $context
 * @return 0|positive-int
 * @throws FilesystemException
 *
 */
function readfile(string $filename, bool $use_include_path = false, $context = null): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($context !== null) {
            $safeResult = \readfile($filename, $use_include_path, $context);
        } else {
            $safeResult = \readfile($filename, $use_include_path);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $path
 * @return string
 * @throws FilesystemException
 *
 */
function readlink(string $path): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \readlink($path);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $path
 * @return non-empty-string
 * @throws FilesystemException
 *
 */
function realpath(string $path): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \realpath($path);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $from
 * @param string $to
 * @param null|resource $context
 * @throws FilesystemException
 *
 */
function rename(string $from, string $to, $context = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($context !== null) {
            $safeResult = \rename($from, $to, $context);
        } else {
            $safeResult = \rename($from, $to);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param resource $stream
 * @throws FilesystemException
 *
 */
function rewind($stream): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \rewind($stream);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $directory
 * @param null|resource $context
 * @throws FilesystemException
 *
 */
function rmdir(string $directory, $context = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($context !== null) {
            $safeResult = \rmdir($directory, $context);
        } else {
            $safeResult = \rmdir($directory);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $target
 * @param string $link
 * @throws FilesystemException
 *
 */
function symlink(string $target, string $link): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \symlink($target, $link);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $directory
 * @param string $prefix
 * @return non-falsy-string
 * @throws FilesystemException
 *
 */
function tempnam(string $directory, string $prefix): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \tempnam($directory, $prefix);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @return resource
 * @throws FilesystemException
 *
 */
function tmpfile()
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \tmpfile();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @param int|null $mtime
 * @param int|null $atime
 * @throws FilesystemException
 *
 */
function touch(string $filename, ?int $mtime = null, ?int $atime = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($atime !== null) {
            $safeResult = \touch($filename, $mtime, $atime);
        } elseif ($mtime !== null) {
            $safeResult = \touch($filename, $mtime);
        } else {
            $safeResult = \touch($filename);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @param null|resource $context
 * @throws FilesystemException
 *
 */
function unlink(string $filename, $context = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($context !== null) {
            $safeResult = \unlink($filename, $context);
        } else {
            $safeResult = \unlink($filename);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
}
