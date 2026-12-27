<?php

namespace Safe;

use Safe\Exceptions\ImageException;

/**
 * @param string $filename
 * @param array|null $image_info
 * @return array{0: 0|positive-int, 1: 0|positive-int, 2: int, 3: string, mime: string, channels: int, bits: int}|null
 * @throws ImageException
 *
 */
function getimagesize(string $filename, ?array &$image_info = null): ?array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \getimagesize($filename, $image_info);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $string
 * @param array|null $image_info
 * @return array{0: 0|positive-int, 1: 0|positive-int, 2: int, 3: string, mime: string, channels: int, bits: int}|null
 * @throws ImageException
 *
 */
function getimagesizefromstring(string $string, ?array &$image_info = null): ?array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \getimagesizefromstring($string, $image_info);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $image_type
 * @param bool $include_dot
 * @return string
 * @throws ImageException
 *
 */
function image_type_to_extension(int $image_type, bool $include_dot = true): string
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \image_type_to_extension($image_type, $include_dot);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param array $affine
 * @param array|null $clip
 * @return \GdImage
 * @throws ImageException
 *
 */
function imageaffine(\GdImage $image, array $affine, ?array $clip = null): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($clip !== null) {
            $safeResult = \imageaffine($image, $affine, $clip);
        } else {
            $safeResult = \imageaffine($image, $affine);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param array $matrix1
 * @param array $matrix2
 * @return list{float,float,float,float,float,float}
 * @throws ImageException
 *
 */
function imageaffinematrixconcat(array $matrix1, array $matrix2): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imageaffinematrixconcat($matrix1, $matrix2);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $type
 * @param array|float $options
 * @return list{float,float,float,float,float,float}
 * @throws ImageException
 *
 */
function imageaffinematrixget(int $type, $options): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imageaffinematrixget($type, $options);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param bool $enable
 * @throws ImageException
 *
 */
function imagealphablending(\GdImage $image, bool $enable): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagealphablending($image, $enable);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param bool $enable
 * @throws ImageException
 *
 */
function imageantialias(\GdImage $image, bool $enable): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imageantialias($image, $enable);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $center_x
 * @param int $center_y
 * @param int $width
 * @param int $height
 * @param int $start_angle
 * @param int $end_angle
 * @param int $color
 * @throws ImageException
 *
 */
function imagearc(\GdImage $image, int $center_x, int $center_y, int $width, int $height, int $start_angle, int $end_angle, int $color): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagearc($image, $center_x, $center_y, $width, $height, $start_angle, $end_angle, $color);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param null|resource|string $file
 * @param int $quality
 * @param int $speed
 * @throws ImageException
 *
 */
function imageavif(\GdImage $image, $file = null, int $quality = -1, int $speed = -1): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($speed !== -1) {
            $safeResult = \imageavif($image, $file, $quality, $speed);
        } elseif ($quality !== -1) {
            $safeResult = \imageavif($image, $file, $quality);
        } elseif ($file !== null) {
            $safeResult = \imageavif($image, $file);
        } else {
            $safeResult = \imageavif($image);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param null|resource|string $file
 * @param bool $compressed
 * @throws ImageException
 *
 */
function imagebmp(\GdImage $image, $file = null, bool $compressed = true): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($compressed !== true) {
            $safeResult = \imagebmp($image, $file, $compressed);
        } elseif ($file !== null) {
            $safeResult = \imagebmp($image, $file);
        } else {
            $safeResult = \imagebmp($image);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $font
 * @param int $x
 * @param int $y
 * @param string $char
 * @param int $color
 * @throws ImageException
 *
 */
function imagechar(\GdImage $image, int $font, int $x, int $y, string $char, int $color): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagechar($image, $font, $x, $y, $char, $color);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $font
 * @param int $x
 * @param int $y
 * @param string $char
 * @param int $color
 * @throws ImageException
 *
 */
function imagecharup(\GdImage $image, int $font, int $x, int $y, string $char, int $color): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecharup($image, $font, $x, $y, $char, $color);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $red
 * @param int $green
 * @param int $blue
 * @return int
 * @throws ImageException
 *
 */
function imagecolorallocate(\GdImage $image, int $red, int $green, int $blue): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecolorallocate($image, $red, $green, $blue);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param int $red
 * @param int $green
 * @param int $blue
 * @param int $alpha
 * @return int
 * @throws ImageException
 *
 */
function imagecolorallocatealpha(\GdImage $image, int $red, int $green, int $blue, int $alpha): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecolorallocatealpha($image, $red, $green, $blue, $alpha);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param int $x
 * @param int $y
 * @return int
 * @throws ImageException
 *
 */
function imagecolorat(\GdImage $image, int $x, int $y): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecolorat($image, $x, $y);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param int $color
 * @throws ImageException
 *
 */
function imagecolordeallocate(\GdImage $image, int $color): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecolordeallocate($image, $color);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image1
 * @param \GdImage $image2
 * @throws ImageException
 *
 */
function imagecolormatch(\GdImage $image1, \GdImage $image2): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecolormatch($image1, $image2);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $color
 * @param int $red
 * @param int $green
 * @param int $blue
 * @param int $alpha
 * @throws ImageException
 *
 */
function imagecolorset(\GdImage $image, int $color, int $red, int $green, int $blue, int $alpha = 0): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecolorset($image, $color, $red, $green, $blue, $alpha);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $color
 * @return array{red: int, green: int, blue: int, alpha: int}
 * @throws ImageException
 *
 */
function imagecolorsforindex(\GdImage $image, int $color): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecolorsforindex($image, $color);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param array $matrix
 * @param float $divisor
 * @param float $offset
 * @throws ImageException
 *
 */
function imageconvolution(\GdImage $image, array $matrix, float $divisor, float $offset): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imageconvolution($image, $matrix, $divisor, $offset);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $dst_image
 * @param \GdImage $src_image
 * @param int $dst_x
 * @param int $dst_y
 * @param int $src_x
 * @param int $src_y
 * @param int $src_width
 * @param int $src_height
 * @throws ImageException
 *
 */
function imagecopy(\GdImage $dst_image, \GdImage $src_image, int $dst_x, int $dst_y, int $src_x, int $src_y, int $src_width, int $src_height): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecopy($dst_image, $src_image, $dst_x, $dst_y, $src_x, $src_y, $src_width, $src_height);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $dst_image
 * @param \GdImage $src_image
 * @param int $dst_x
 * @param int $dst_y
 * @param int $src_x
 * @param int $src_y
 * @param int $src_width
 * @param int $src_height
 * @param int $pct
 * @throws ImageException
 *
 */
function imagecopymerge(\GdImage $dst_image, \GdImage $src_image, int $dst_x, int $dst_y, int $src_x, int $src_y, int $src_width, int $src_height, int $pct): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecopymerge($dst_image, $src_image, $dst_x, $dst_y, $src_x, $src_y, $src_width, $src_height, $pct);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $dst_image
 * @param \GdImage $src_image
 * @param int $dst_x
 * @param int $dst_y
 * @param int $src_x
 * @param int $src_y
 * @param int $src_width
 * @param int $src_height
 * @param int $pct
 * @throws ImageException
 *
 */
function imagecopymergegray(\GdImage $dst_image, \GdImage $src_image, int $dst_x, int $dst_y, int $src_x, int $src_y, int $src_width, int $src_height, int $pct): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecopymergegray($dst_image, $src_image, $dst_x, $dst_y, $src_x, $src_y, $src_width, $src_height, $pct);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $dst_image
 * @param \GdImage $src_image
 * @param int $dst_x
 * @param int $dst_y
 * @param int $src_x
 * @param int $src_y
 * @param int $dst_width
 * @param int $dst_height
 * @param int $src_width
 * @param int $src_height
 * @throws ImageException
 *
 */
function imagecopyresampled(\GdImage $dst_image, \GdImage $src_image, int $dst_x, int $dst_y, int $src_x, int $src_y, int $dst_width, int $dst_height, int $src_width, int $src_height): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecopyresampled($dst_image, $src_image, $dst_x, $dst_y, $src_x, $src_y, $dst_width, $dst_height, $src_width, $src_height);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $dst_image
 * @param \GdImage $src_image
 * @param int $dst_x
 * @param int $dst_y
 * @param int $src_x
 * @param int $src_y
 * @param int $dst_width
 * @param int $dst_height
 * @param int $src_width
 * @param int $src_height
 * @throws ImageException
 *
 */
function imagecopyresized(\GdImage $dst_image, \GdImage $src_image, int $dst_x, int $dst_y, int $src_x, int $src_y, int $dst_width, int $dst_height, int $src_width, int $src_height): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecopyresized($dst_image, $src_image, $dst_x, $dst_y, $src_x, $src_y, $dst_width, $dst_height, $src_width, $src_height);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param int $width
 * @param int $height
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecreate(int $width, int $height): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecreate($width, $height);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecreatefromavif(string $filename): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecreatefromavif($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecreatefrombmp(string $filename): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecreatefrombmp($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecreatefromgd(string $filename): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecreatefromgd($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecreatefromgd2(string $filename): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecreatefromgd2($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @param int $x
 * @param int $y
 * @param int $width
 * @param int $height
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecreatefromgd2part(string $filename, int $x, int $y, int $width, int $height): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecreatefromgd2part($filename, $x, $y, $width, $height);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecreatefromgif(string $filename): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecreatefromgif($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecreatefromjpeg(string $filename): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecreatefromjpeg($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecreatefrompng(string $filename): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecreatefrompng($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $data
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecreatefromstring(string $data): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecreatefromstring($data);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecreatefromtga(string $filename): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecreatefromtga($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecreatefromwbmp(string $filename): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecreatefromwbmp($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecreatefromwebp(string $filename): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecreatefromwebp($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecreatefromxbm(string $filename): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecreatefromxbm($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $filename
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecreatefromxpm(string $filename): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecreatefromxpm($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $width
 * @param int $height
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecreatetruecolor(int $width, int $height): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecreatetruecolor($width, $height);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param array $rectangle
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecrop(\GdImage $image, array $rectangle): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecrop($image, $rectangle);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param int $mode
 * @param float $threshold
 * @param int $color
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagecropauto(\GdImage $image, int $mode = IMG_CROP_DEFAULT, float $threshold = 0.5, int $color = -1): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagecropauto($image, $mode, $threshold, $color);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param int $x1
 * @param int $y1
 * @param int $x2
 * @param int $y2
 * @param int $color
 * @throws ImageException
 *
 */
function imagedashedline(\GdImage $image, int $x1, int $y1, int $x2, int $y2, int $color): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagedashedline($image, $x1, $y1, $x2, $y2, $color);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @throws ImageException
 *
 */
function imagedestroy(\GdImage $image): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagedestroy($image);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $center_x
 * @param int $center_y
 * @param int $width
 * @param int $height
 * @param int $color
 * @throws ImageException
 *
 */
function imageellipse(\GdImage $image, int $center_x, int $center_y, int $width, int $height, int $color): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imageellipse($image, $center_x, $center_y, $width, $height, $color);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $x
 * @param int $y
 * @param int $color
 * @throws ImageException
 *
 */
function imagefill(\GdImage $image, int $x, int $y, int $color): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagefill($image, $x, $y, $color);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $center_x
 * @param int $center_y
 * @param int $width
 * @param int $height
 * @param int $start_angle
 * @param int $end_angle
 * @param int $color
 * @param int $style
 * @throws ImageException
 *
 */
function imagefilledarc(\GdImage $image, int $center_x, int $center_y, int $width, int $height, int $start_angle, int $end_angle, int $color, int $style): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagefilledarc($image, $center_x, $center_y, $width, $height, $start_angle, $end_angle, $color, $style);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $center_x
 * @param int $center_y
 * @param int $width
 * @param int $height
 * @param int $color
 * @throws ImageException
 *
 */
function imagefilledellipse(\GdImage $image, int $center_x, int $center_y, int $width, int $height, int $color): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagefilledellipse($image, $center_x, $center_y, $width, $height, $color);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $x1
 * @param int $y1
 * @param int $x2
 * @param int $y2
 * @param int $color
 * @throws ImageException
 *
 */
function imagefilledrectangle(\GdImage $image, int $x1, int $y1, int $x2, int $y2, int $color): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagefilledrectangle($image, $x1, $y1, $x2, $y2, $color);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $x
 * @param int $y
 * @param int $border_color
 * @param int $color
 * @throws ImageException
 *
 */
function imagefilltoborder(\GdImage $image, int $x, int $y, int $border_color, int $color): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagefilltoborder($image, $x, $y, $border_color, $color);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $filter
 * @param int $args
 * @throws ImageException
 *
 */
function imagefilter(\GdImage $image, int $filter, int ...$args): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($args !== []) {
            $safeResult = \imagefilter($image, $filter, ...$args);
        } else {
            $safeResult = \imagefilter($image, $filter);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $mode
 * @throws ImageException
 *
 */
function imageflip(\GdImage $image, int $mode): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imageflip($image, $mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param float $size
 * @param float $angle
 * @param string $font_filename
 * @param string $string
 * @param array $options
 * @return array
 * @throws ImageException
 *
 */
function imageftbbox(float $size, float $angle, string $font_filename, string $string, array $options = []): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imageftbbox($size, $angle, $font_filename, $string, $options);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param float $size
 * @param float $angle
 * @param int $x
 * @param int $y
 * @param int $color
 * @param string $font_filename
 * @param string $text
 * @param array $options
 * @return array
 * @throws ImageException
 *
 */
function imagefttext(\GdImage $image, float $size, float $angle, int $x, int $y, int $color, string $font_filename, string $text, array $options = []): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagefttext($image, $size, $angle, $x, $y, $color, $font_filename, $text, $options);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param float $input_gamma
 * @param float $output_gamma
 * @throws ImageException
 *
 */
function imagegammacorrect(\GdImage $image, float $input_gamma, float $output_gamma): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagegammacorrect($image, $input_gamma, $output_gamma);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param null|resource|string $file
 * @throws ImageException
 *
 */
function imagegd(\GdImage $image, $file = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($file !== null) {
            $safeResult = \imagegd($image, $file);
        } else {
            $safeResult = \imagegd($image);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param null|resource|string $file
 * @param int $chunk_size
 * @param int $mode
 * @throws ImageException
 *
 */
function imagegd2(\GdImage $image, $file = null, int $chunk_size = 128, int $mode = IMG_GD2_RAW): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($mode !== IMG_GD2_RAW) {
            $safeResult = \imagegd2($image, $file, $chunk_size, $mode);
        } elseif ($chunk_size !== 128) {
            $safeResult = \imagegd2($image, $file, $chunk_size);
        } elseif ($file !== null) {
            $safeResult = \imagegd2($image, $file);
        } else {
            $safeResult = \imagegd2($image);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param null|resource|string $file
 * @throws ImageException
 *
 */
function imagegif(\GdImage $image, $file = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($file !== null) {
            $safeResult = \imagegif($image, $file);
        } else {
            $safeResult = \imagegif($image);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagegrabscreen(): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagegrabscreen();
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param int $handle
 * @param bool $client_area
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagegrabwindow(int $handle, bool $client_area = false): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagegrabwindow($handle, $client_area);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param null|resource|string $file
 * @param int $quality
 * @throws ImageException
 *
 */
function imagejpeg(\GdImage $image, $file = null, int $quality = -1): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($quality !== -1) {
            $safeResult = \imagejpeg($image, $file, $quality);
        } elseif ($file !== null) {
            $safeResult = \imagejpeg($image, $file);
        } else {
            $safeResult = \imagejpeg($image);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $effect
 * @throws ImageException
 *
 */
function imagelayereffect(\GdImage $image, int $effect): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagelayereffect($image, $effect);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $x1
 * @param int $y1
 * @param int $x2
 * @param int $y2
 * @param int $color
 * @throws ImageException
 *
 */
function imageline(\GdImage $image, int $x1, int $y1, int $x2, int $y2, int $color): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imageline($image, $x1, $y1, $x2, $y2, $color);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $filename
 * @return int
 * @throws ImageException
 *
 */
function imageloadfont(string $filename): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imageloadfont($filename);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param null|resource|string $file
 * @param int $quality
 * @param int $filters
 * @throws ImageException
 *
 */
function imagepng(\GdImage $image, $file = null, int $quality = -1, int $filters = -1): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($filters !== -1) {
            $safeResult = \imagepng($image, $file, $quality, $filters);
        } elseif ($quality !== -1) {
            $safeResult = \imagepng($image, $file, $quality);
        } elseif ($file !== null) {
            $safeResult = \imagepng($image, $file);
        } else {
            $safeResult = \imagepng($image);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $x1
 * @param int $y1
 * @param int $x2
 * @param int $y2
 * @param int $color
 * @throws ImageException
 *
 */
function imagerectangle(\GdImage $image, int $x1, int $y1, int $x2, int $y2, int $color): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagerectangle($image, $x1, $y1, $x2, $y2, $color);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int|null $resolution_x
 * @param int|null $resolution_y
 * @return mixed
 * @throws ImageException
 *
 */
function imageresolution(\GdImage $image, ?int $resolution_x = null, ?int $resolution_y = null)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($resolution_y !== null) {
            $safeResult = \imageresolution($image, $resolution_x, $resolution_y);
        } elseif ($resolution_x !== null) {
            $safeResult = \imageresolution($image, $resolution_x);
        } else {
            $safeResult = \imageresolution($image);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param float $angle
 * @param int $background_color
 * @param bool $ignore_transparent
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagerotate(\GdImage $image, float $angle, int $background_color, bool $ignore_transparent = false): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagerotate($image, $angle, $background_color, $ignore_transparent);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param bool $enable
 * @throws ImageException
 *
 */
function imagesavealpha(\GdImage $image, bool $enable): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagesavealpha($image, $enable);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $width
 * @param int $height
 * @param int $mode
 * @return \GdImage
 * @throws ImageException
 *
 */
function imagescale(\GdImage $image, int $width, int $height = -1, int $mode = IMG_BILINEAR_FIXED): \GdImage
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagescale($image, $width, $height, $mode);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param \GdImage $brush
 * @throws ImageException
 *
 */
function imagesetbrush(\GdImage $image, \GdImage $brush): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagesetbrush($image, $brush);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $x1
 * @param int $y1
 * @param int $x2
 * @param int $y2
 * @throws ImageException
 *
 */
function imagesetclip(\GdImage $image, int $x1, int $y1, int $x2, int $y2): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagesetclip($image, $x1, $y1, $x2, $y2);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $method
 * @throws ImageException
 *
 */
function imagesetinterpolation(\GdImage $image, int $method = IMG_BILINEAR_FIXED): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagesetinterpolation($image, $method);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $x
 * @param int $y
 * @param int $color
 * @throws ImageException
 *
 */
function imagesetpixel(\GdImage $image, int $x, int $y, int $color): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagesetpixel($image, $x, $y, $color);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param array $style
 * @throws ImageException
 *
 */
function imagesetstyle(\GdImage $image, array $style): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagesetstyle($image, $style);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $thickness
 * @throws ImageException
 *
 */
function imagesetthickness(\GdImage $image, int $thickness): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagesetthickness($image, $thickness);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param \GdImage $tile
 * @throws ImageException
 *
 */
function imagesettile(\GdImage $image, \GdImage $tile): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagesettile($image, $tile);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $font
 * @param int $x
 * @param int $y
 * @param string $string
 * @param int $color
 * @throws ImageException
 *
 */
function imagestring(\GdImage $image, int $font, int $x, int $y, string $string, int $color): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagestring($image, $font, $x, $y, $string, $color);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param int $font
 * @param int $x
 * @param int $y
 * @param string $string
 * @param int $color
 * @throws ImageException
 *
 */
function imagestringup(\GdImage $image, int $font, int $x, int $y, string $string, int $color): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagestringup($image, $font, $x, $y, $string, $color);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @return int
 * @throws ImageException
 *
 */
function imagesx(\GdImage $image): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagesx($image);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @return int
 * @throws ImageException
 *
 */
function imagesy(\GdImage $image): int
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagesy($image);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param bool $dither
 * @param int $num_colors
 * @throws ImageException
 *
 */
function imagetruecolortopalette(\GdImage $image, bool $dither, int $num_colors): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagetruecolortopalette($image, $dither, $num_colors);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param float $size
 * @param float $angle
 * @param string $font_filename
 * @param string $string
 * @param array $options
 * @return array
 * @throws ImageException
 *
 */
function imagettfbbox(float $size, float $angle, string $font_filename, string $string, array $options = []): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagettfbbox($size, $angle, $font_filename, $string, $options);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param float $size
 * @param float $angle
 * @param int $x
 * @param int $y
 * @param int $color
 * @param string $font_filename
 * @param string $text
 * @param array $options
 * @return array
 * @throws ImageException
 *
 */
function imagettftext(\GdImage $image, float $size, float $angle, int $x, int $y, int $color, string $font_filename, string $text, array $options = []): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \imagettftext($image, $size, $angle, $x, $y, $color, $font_filename, $text, $options);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param \GdImage $image
 * @param null|resource|string $file
 * @param int|null $foreground_color
 * @throws ImageException
 *
 */
function imagewbmp(\GdImage $image, $file = null, ?int $foreground_color = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($foreground_color !== null) {
            $safeResult = \imagewbmp($image, $file, $foreground_color);
        } elseif ($file !== null) {
            $safeResult = \imagewbmp($image, $file);
        } else {
            $safeResult = \imagewbmp($image);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param null|resource|string $file
 * @param int $quality
 * @throws ImageException
 *
 */
function imagewebp(\GdImage $image, $file = null, int $quality = -1): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($quality !== -1) {
            $safeResult = \imagewebp($image, $file, $quality);
        } elseif ($file !== null) {
            $safeResult = \imagewebp($image, $file);
        } else {
            $safeResult = \imagewebp($image);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param \GdImage $image
 * @param null|resource|string $filename
 * @param int|null $foreground_color
 * @throws ImageException
 *
 */
function imagexbm(\GdImage $image, $filename, ?int $foreground_color = null): void
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        if ($foreground_color !== null) {
            $safeResult = \imagexbm($image, $filename, $foreground_color);
        } else {
            $safeResult = \imagexbm($image, $filename);
        }
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
}


/**
 * @param string $iptc_data
 * @param string $filename
 * @param int $spool
 * @return bool|string
 * @throws ImageException
 *
 */
function iptcembed(string $iptc_data, string $filename, int $spool = 0)
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \iptcembed($iptc_data, $filename, $spool);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}


/**
 * @param string $iptc_block
 * @return array
 * @throws ImageException
 *
 */
function iptcparse(string $iptc_block): array
{
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \iptcparse($iptc_block);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw ImageException::createFromPhpError($safeErrorCapture->lastError());
    }
    return $safeResult;
}
