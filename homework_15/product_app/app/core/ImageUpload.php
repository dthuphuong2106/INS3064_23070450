<?php
declare(strict_types=1);

namespace App\Core;

use InvalidArgumentException;
use RuntimeException;

final class ImageUpload
{
    private const MAX_BYTES = 2 * 1024 * 1024;
    private const TYPES = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
    ];

    private const DIRECTORY = __DIR__ . '/../../storage/uploads';

    public static function store(?array $file): ?string
    {
        if ($file === null || ($file['error'] ?? null) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $error = $file['error'] ?? null;
        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            throw new InvalidArgumentException('Image must be 2 MB or smaller.');
        }

        $path = $file['tmp_name'] ?? null;
        $originalName = $file['name'] ?? null;
        if ($error !== UPLOAD_ERR_OK || !is_string($path) ||
            !is_string($originalName) || !is_uploaded_file($path)) {
            throw new InvalidArgumentException('Image upload failed. Choose the image again.');
        }

        $size = filesize($path);
        if ($size === false || $size < 1 || $size > self::MAX_BYTES) {
            throw new InvalidArgumentException('Choose a non-empty image no larger than 2 MB.');
        }

        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $expectedMime = self::TYPES[$extension] ?? null;
        $detectedMime = finfo_file(new \finfo(FILEINFO_MIME_TYPE), $path);
        $image = $expectedMime === $detectedMime ? @getimagesize($path) : false;

        if ($expectedMime === null || $image === false || $image['mime'] !== $expectedMime) {
            throw new InvalidArgumentException('Choose a JPEG, PNG, or GIF with the matching file extension.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extension;
        if (!move_uploaded_file($path, self::DIRECTORY . '/' . $filename)) {
            throw new RuntimeException('Unable to write the product image to the upload directory.');
        }

        return $filename;
    }

    public static function send(?string $filename): bool
    {
        if (!self::validFilename($filename)) {
            return false;
        }

        $path = self::DIRECTORY . '/' . $filename;
        $stream = @fopen($path, 'rb');
        if ($stream === false) {
            return false;
        }

        header('Content-Type: ' . self::TYPES[pathinfo($filename, PATHINFO_EXTENSION)]);
        // Release the session lock so several thumbnails can load together.
        session_write_close();
        fpassthru($stream);
        fclose($stream);
        return true;
    }

    public static function remove(?string $filename): void
    {
        if (!self::validFilename($filename)) {
            return;
        }

        $path = self::DIRECTORY . '/' . $filename;
        if (is_file($path) && !@unlink($path)) {
            error_log('Unable to remove product image: ' . $filename);
        }
    }

    private static function validFilename(?string $filename): bool
    {
        return $filename !== null && preg_match('/\A[a-f0-9]{32}\.(jpe?g|png|gif)\z/', $filename) === 1;
    }
}
