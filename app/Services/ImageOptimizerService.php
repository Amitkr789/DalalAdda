<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

/**
 * Central place for everything image-SEO related:
 *  - slugified, keyword-friendly filenames (great-blog-title.jpg instead of IMG_2841.jpg)
 *  - resizing to a sane max width (keeps page weight / Core Web Vitals in check)
 *  - a WebP sibling for every upload (served preferentially via <picture>)
 *  - width/height returned so templates can render them and avoid layout shift
 *
 * Usage:
 *   $optimizer = app(ImageOptimizerService::class);
 *   $result = $optimizer->optimize($request->file('featured_image'), 'blog/featured', $post->title);
 *   // $result = ['path' => 'blog/featured/2026/07/my-post-title.jpg',
 *   //            'path_webp' => 'blog/featured/2026/07/my-post-title.webp',
 *   //            'width' => 1600, 'height' => 900]
 */
class ImageOptimizerService
{
    protected ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * @param  UploadedFile  $file
     * @param  string  $folder        e.g. 'blog/featured', 'blog/gallery', 'blog/inline'
     * @param  string|null  $seoName  Preferably the post title / focus keyword. Used to build the filename.
     * @param  int  $maxWidth         Images wider than this are downscaled (upload quality is preserved otherwise).
     * @param  int  $quality          JPEG/WebP quality (0-100).
     * @param  string  $disk          Filesystem disk, must be publicly accessible (default: 'public').
     */
    public function optimize(
        UploadedFile $file,
        string $folder,
        ?string $seoName = null,
        int $maxWidth = 1600,
        int $quality = 82,
        string $disk = 'public'
    ): array {
        $datedFolder = trim($folder, '/').'/'.date('Y/m');
        $filename = $this->seoFilename($file, $seoName);

        $image = $this->manager->read($file->getRealPath());

        // Never upscale -- only shrink oversized uploads.
        if ($image->width() > $maxWidth) {
            $image->scaleDown(width: $maxWidth);
        }

        $extension = strtolower($file->getClientOriginalExtension()) ?: 'jpg';
        $extension = in_array($extension, ['jpg', 'jpeg', 'png']) ? $extension : 'jpg';

        $relativePath = "{$datedFolder}/{$filename}.{$extension}";
        $relativeWebpPath = "{$datedFolder}/{$filename}.webp";

        $absoluteDir = Storage::disk($disk)->path($datedFolder);
        if (!is_dir($absoluteDir)) {
            @mkdir($absoluteDir, 0755, true);
        }

        // Save the compressed original-format version (broad compatibility).
        $image->save(Storage::disk($disk)->path($relativePath), quality: $quality);

        // Save a WebP sibling (typically 25-35% smaller -- big win for image SEO / PageSpeed).
        $image->toWebp($quality)->save(Storage::disk($disk)->path($relativeWebpPath));

        return [
            'path' => Storage::disk($disk)->url($relativePath),
            'path_webp' => Storage::disk($disk)->url($relativeWebpPath),
            'disk_path' => $relativePath,
            'disk_path_webp' => $relativeWebpPath,
            'width' => $image->width(),
            'height' => $image->height(),
        ];
    }

    /**
     * Build a descriptive, keyword-rich, URL-safe filename.
     * "IMG_4821.HEIC" + "Best Coffee Shops in Pune" -> "best-coffee-shops-in-pune-4f9a2c"
     */
    public function seoFilename(UploadedFile $file, ?string $seoName = null): string
    {
        $base = $seoName
            ? Str::slug($seoName)
            : Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));

        $base = $base ?: 'image';
        $base = Str::limit($base, 60, '');

        // Short random suffix avoids collisions when several images share one title.
        return $base.'-'.Str::lower(Str::random(6));
    }

    /**
     * Auto-generate SEO-friendly alt text when the user leaves the field empty.
     * Falls back to: focus keyword + title, or just the title, or the filename.
     */
    public function fallbackAlt(?string $userAlt, string $postTitle, ?string $focusKeyword = null, int $index = 0): string
    {
        if (!empty($userAlt)) {
            return $userAlt;
        }

        $alt = $focusKeyword ? "{$postTitle} - {$focusKeyword}" : $postTitle;

        return $index > 0 ? "{$alt} ({$index})" : $alt;
    }

    public function delete(string $relativePath, string $disk = 'public'): void
    {
        if ($relativePath && Storage::disk($disk)->exists($relativePath)) {
            Storage::disk($disk)->delete($relativePath);
        }
    }
}
