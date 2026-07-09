<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

/**
 * Safety net for inline editor images.
 *
 * CKEditor's built-in "Text alternative" button lets the author set alt text
 * per image, but authors forget. Before a post is saved we run the HTML
 * through here so nothing ships without alt text, lazy-loading, or explicit
 * dimensions -- the three things that matter most for image SEO / CWV.
 */
class ContentSeoEnhancer
{
    /**
     * @param  string  $html          Raw HTML coming from the CKEditor textarea.
     * @param  string  $fallbackAlt   Used for any <img> missing alt text (post title / focus keyword).
     */
    public function enhance(string $html, string $fallbackAlt): string
    {
        if (trim($html) === '') {
            return $html;
        }

        $doc = new \DOMDocument();
        // Suppress warnings for imperfect HTML5 fragments; force UTF-8.
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="utf-8" ?><div>'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $images = $doc->getElementsByTagName('img');
        $index = 0;

        foreach ($images as $img) {
            $index++;

            // 1) Alt text fallback.
            $alt = trim($img->getAttribute('alt'));
            if ($alt === '') {
                $img->setAttribute('alt', $index > 1 ? "{$fallbackAlt} ({$index})" : $fallbackAlt);
            }

            // 2) Lazy load everything except (rare) hero images the editor marks with class "no-lazy".
            $class = $img->getAttribute('class');
            if (!str_contains($class, 'no-lazy') && !$img->hasAttribute('loading')) {
                $img->setAttribute('loading', 'lazy');
                $img->setAttribute('decoding', 'async');
            }

            // 3) Explicit width/height to avoid cumulative layout shift, when we can resolve the file locally.
            if (!$img->hasAttribute('width') || !$img->hasAttribute('height')) {
                $dimensions = $this->resolveLocalDimensions($img->getAttribute('src'));
                if ($dimensions) {
                    $img->setAttribute('width', (string) $dimensions[0]);
                    $img->setAttribute('height', (string) $dimensions[1]);
                }
            }
        }

        $wrapper = $doc->getElementsByTagName('div')->item(0);
        $out = '';
        foreach ($wrapper->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }

        return $out;
    }

    protected function resolveLocalDimensions(string $src): ?array
    {
        if ($src === '' || !str_contains($src, '/storage/')) {
            return null; // remote / external image, skip
        }

        $relative = ltrim(strstr($src, '/storage/') ?: '', '/storage/');
        $absolute = Storage::disk('public')->path($relative);

        if (!is_file($absolute)) {
            return null;
        }

        $size = @getimagesize($absolute);
        return $size ? [$size[0], $size[1]] : null;
    }
}
