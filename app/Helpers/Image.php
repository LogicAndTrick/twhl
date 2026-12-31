<?php

namespace App\Helpers;

/**
 * @phpstan-type ImageSize array{ width: positive-int, height: positive-int, prefix?: string, suffix?: string, force?: bool, 'force-size'?: bool }
 */
class Image
{
    /**
     * @var array<int, string>
     */
    const array OUTPUT_FILE_EXTENSIONS = array(
        \IMAGETYPE_JPEG => 'jpg',
        \IMAGETYPE_PNG => 'png',
    );

    /**
     * @var array<mixed>
     */
    private array $_info = [0, 0, 0];

    private \GdImage|false $_image;

    private string $_image_location;

    public function __construct(string $image_location)
    {
        $this->_image_location = $image_location;
        $size = getimagesize($image_location);
        if ($size === false) {
            $size = [0, 0, 0];
        }
        $this->_info = $size;
        $this->_image = match ($this->_info[2]) {
            \IMAGETYPE_AVIF => imagecreatefromavif($image_location),
            \IMAGETYPE_GIF => imagecreatefromgif($image_location),
            \IMAGETYPE_JPEG => imagecreatefromjpeg($image_location),
            \IMAGETYPE_PNG => imagecreatefrompng($image_location),
            \IMAGETYPE_WEBP => imagecreatefromwebp($image_location),
            default => false
        };
        if ($this->_image) {
            imagealphablending($this->_image, true);
        }
    }

    /**
     * @return positive-int
     */
    public function Width(): int
    {
        return max(1, $this->_info[0]);
    }

    /**
     * @return positive-int
     */
    public function Height(): int
    {
        return max(1, $this->_info[1]);
    }

    private function PickOutputFormat(): int
    {
        $inputFormat = $this->_info[2];
        if ($inputFormat === \IMAGETYPE_AVIF) {
            // AVIFs are usually lossily compressed, so just check if there's an alpha channel.
            // `getimagesize()`'s `channels` element can be used for this (only for AVIFs, as of PHP 8.6)
            $hasAlpha = in_array($this->_info['channels'] ?? 4, [2, 4], true);

            return $hasAlpha ? \IMAGETYPE_PNG : \IMAGETYPE_JPEG;
        }
        if ($inputFormat === \IMAGETYPE_GIF) {
            // GIFs are often graphics that would be ruined by JPEG artifacts
            return \IMAGETYPE_PNG;
        }
        if ($inputFormat === \IMAGETYPE_WEBP) {
            // It's not perfect, but this detection should get it right 99% of the time.
            // It looks for the signature of a lossy image data chunk.
            // See https://developers.google.com/speed/webp/docs/riff_container
            $firstMebibyte = file_get_contents($this->_image_location, false, null, 0, 1024 * 1024) ?: '';
            $lossilyCompressed = str_contains($firstMebibyte, 'VP8 ');

            // Lossy WebPs can only have alpha in the VP8X format which has a flag for it
            $lossyWithAlpha = substr($firstMebibyte, 12, 4) === 'VP8X' && (ord($firstMebibyte[20] ?? "\0") & 0x10);
            if ($lossyWithAlpha || ! $lossilyCompressed) {
                return \IMAGETYPE_PNG;
            }

            return \IMAGETYPE_JPEG;
        }

        // JPEG or PNG
        return $inputFormat;
    }

    /**
     * @param string $location
     * @param int $output_format
     * @param positive-int $max_width
     * @param positive-int $max_height
     * @param bool $force_size
     * @return void
     */
    function SaveResized(string $location, int $output_format, int $max_width, int $max_height, bool $force_size = false): void
    {
        if (!$this->_image) return;
        $new_dims = Image::GetResizeDimensions($this->Width(), $this->Height(), $max_width, $max_height);
        $actual_dims = $force_size ? array($max_width, $max_height) : $new_dims;
        $new_image = imagecreatetruecolor($actual_dims[0], $actual_dims[1]);
        imagealphablending($new_image, false);
        $transparent = imagecolorallocatealpha($new_image, 0, 0, 0, 127);
        if ($transparent !== false) imagefill($new_image, 0, 0, $transparent);
        imagesavealpha($new_image, true);
        // Ubuntu doesn't include a version of GD that supports imageantialias
        if (function_exists('imageantialias')) {
            imageantialias($new_image, true);
        }
        $dx = ($actual_dims[0] - $new_dims[0]) / 2;
        $dy = ($actual_dims[1] - $new_dims[1]) / 2;
        imagecopyresampled($new_image, $this->_image, $dx, $dy, 0, 0, $new_dims[0], $new_dims[1], $this->Width(), $this->Height());
        if ($output_format == \IMAGETYPE_JPEG) {
            imagejpeg($new_image, $location, 80);
        } else if ($output_format == \IMAGETYPE_PNG) {
            imagepng($new_image, $location);
        }
        imagedestroy($new_image);
    }

    function destroy(): void
    {
        if (!$this->_image) return;
        imagedestroy($this->_image);
    }

    /**
     * @var list<ImageSize>
     */
    static array $vault_image_sizes = array(
        array('width' => 160, 'height' => 160, 'prefix' => 'thumb/', 'suffix' => ''),
        array('width' => 320, 'height' => 320, 'prefix' => 'small/', 'suffix' => ''),
        array('width' => 640, 'height' => 640, 'prefix' => 'medium/', 'suffix' => ''),
        array('width' => 1024, 'height' => 1024, 'prefix' => 'large/', 'suffix' => ''),
        array('width' => 1920, 'height' => 1920, 'prefix' => 'full/', 'suffix' => '', 'force' => true),
    );

    /**
     * @var list<ImageSize>
     */
    static array $comp_image_sizes = array(
        array('width' => 320, 'height' => 320, 'prefix' => 'thumb/', 'suffix' => ''),
        array('width' => 1920, 'height' => 1920, 'prefix' => 'full/', 'suffix' => '', 'force' => true),
    );

    /**
     * @var list<ImageSize>
     */
    static array $avatar_image_sizes = array(
        array('width' => 20, 'height' => 20, 'prefix' => 'inline/', 'suffix' => '', 'force' => true, 'force-size' => true),
        array('width' => 45, 'height' => 45, 'prefix' => 'small/', 'suffix' => '', 'force' => true, 'force-size' => true),
        array('width' => 100, 'height' => 100, 'prefix' => 'full/', 'suffix' => '', 'force' => true),
    );

    /**
     * Takes the dimensions of an image and resizes them to a
     * maximum width and height, maintaining the aspect ratio
     * @param positive-int $width The width of the current image
     * @param positive-int $height The height of the current image
     * @param positive-int $max_width The maximum width of the resized image
     * @param positive-int $max_height The maximum height of the resized image
     * @return array{0: positive-int, 1: positive-int} the new width and height values to resize to
     */
    static function GetResizeDimensions(int $width, int $height, int $max_width, int $max_height): array
    {
        $xr = $max_width / $width;
        $yr = $max_height / $height;
        if ($width <= $max_width && $height <= $max_height) return array($width, $height); // No resize needed
        else if ($width <= $max_width || $yr < $xr) return array(max(intval(ceil($yr * $width)), 1), intval($max_height)); // Too high, scale width to keep aspect ratio
        else return array(intval($max_width), max(intval(ceil($xr * $height)), 1)); // Too wide, scale height to keep aspect ratio
    }

    /**
     * @param string $image_location
     * @param list<ImageSize> $image_sizes
     * @param string $destination_folder
     * @param string $filename
     * @param bool $delete_existing
     * @return list<string>
     */
    static function MakeThumbnails(string $image_location, array $image_sizes, string $destination_folder, string $filename, bool $delete_existing = false): array
    {
        if (count($image_sizes) == 0) $image_sizes = Image::$vault_image_sizes;
        $image = new Image($image_location);
        $ret = array();
        foreach ($image_sizes as $size) {
            $w = $size['width'];
            $h = $size['height'];
            if ($w >= $image->Width() && $h >= $image->Height() && (!isset($size['force']) || $size['force'] !== true)) {
                $ret[] = '';
                continue;
            }
            $pre = !isset($size['prefix']) || $size['prefix'] == null ? '' : $size['prefix'];
            $suf = !isset($size['suffix']) || $size['suffix'] == null ? '' : $size['suffix'];
            $output_format = $image->PickOutputFormat();
            $extension = self::OUTPUT_FILE_EXTENSIONS[$output_format];
            $name = $pre . pathinfo($filename, PATHINFO_FILENAME) . $suf . '.' . $extension;
            $save = rtrim($destination_folder, '/') . '/' . $name;
            if ($delete_existing && file_exists($save)) {
                unlink($save);
            }
            $dir = pathinfo($save, PATHINFO_DIRNAME);
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
            if (!file_exists($save)) {
                $image->SaveResized($save, $output_format, $w, $h, isset($size['force-size']) && $size['force-size'] === true);
            }
            $ret[] = $name;
        }
        $image->destroy();
        return $ret;
    }
}
