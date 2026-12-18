<?php

namespace Medusa\Storage;

use Imagick;
use LogicException;
use RuntimeException;
use Throwable;

class Image
{
    protected Directory $directory;

    protected File $file;

    protected Imagick $imagick;

    public function __construct(string $directoryName, string $fileName)
    {
        $this->directory = new Directory($directoryName);
        $this->file = new File($directoryName, $fileName);
        $this->imagick = new Imagick($this->file->path());
    }

    public function crop(int $width, int $height, int $x = 0, int $y = 0): bool
    {
        return $this->applyToImages(function (Imagick $imagick) use ($width, $height, $x, $y): bool {
            $result = $imagick->cropImage($width, $height, $x, $y);

            if ($result) {
                $imagick->setImagePage(0, 0, 0, 0);
            } else {
                throw new RuntimeException('Image crop error: ' . $this->file->path());
            }

            return $result;
        });
    }

    public function resize(int $width, int $height, float $blur = 1, bool $bestFit = false): bool
    {
        return $this->applyToImages(function (Imagick $imagick) use ($width, $height, $blur, $bestFit): bool {
            $result = $imagick->resizeImage($width, $height, Imagick::FILTER_UNDEFINED, $blur, $bestFit);

            if ($result) {
                $imagick->setImagePage(0, 0, 0, 0);
            } else {
                throw new RuntimeException('Image resize error: ' . $this->file->path());
            }

            return $result;
        });
    }

    public function save(): bool
    {
        $tempPath = tempnam($this->directory->path(), 'image-');
        if ($tempPath === false) {
            throw new RuntimeException('Temporary image file create error: ' . $this->file->path());
        }

        try {
            $saved = $this->isSequence()
                ? $this->imagick->writeImages($tempPath, true)
                : $this->imagick->writeImage($tempPath);
        } catch (Throwable $throwable) {
            unlink($tempPath);

            throw $throwable;
        }

        if (!$saved) {
            unlink($tempPath);

            return false;
        }

        $path = $this->file->path();

        if (!rename($tempPath, $path)) {
            unlink($tempPath);

            return false;
        }

        if (!chmod($path, normalize_permission_mode(env('STORAGE_FILE_PERMISSIONS')))) {
            throw new RuntimeException('Image permission set error: ' . $path);
        }

        return true;
    }

    public function render(): void
    {
        if (headers_sent($file, $line)) {
            throw new LogicException("Headers already sent in {$file}:{$line}");
        }

        header('Content-Type: ' . $this->imagick->getImageMimeType());

        echo $this->isSequence()
            ? $this->imagick->getImagesBlob()
            : $this->imagick->getImageBlob();
    }

    protected function applyToImages(callable $callback): bool
    {
        if (!$this->isSequence()) {
            return $callback($this->imagick);
        }

        $coalesced = $this->imagick->coalesceImages();
        $result = true;

        foreach ($coalesced as $frame) {
            if (!$callback($frame)) {
                $result = false;

                break;
            }
        }

        if (!$result) {
            $coalesced->clear();

            return false;
        }

        $this->imagick = $coalesced;

        return true;
    }

    protected function isSequence(): bool
    {
        return $this->imagick->getNumberImages() > 1;
    }

    public function __destruct()
    {
        $this->imagick->clear();

        unset($this->directory, $this->file);
        unset($this->imagick);
    }
}
