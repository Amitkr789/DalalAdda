<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'blog_category_id', 'author_id',
        'title', 'slug', 'excerpt', 'content', 'status', 'published_at',
        'featured_image', 'featured_image_webp', 'featured_image_alt',
        'featured_image_width', 'featured_image_height',
        'meta_title', 'meta_description', 'meta_keywords', 'focus_keyword',
        'canonical_url', 'robots_index', 'robots_follow',
        'og_title', 'og_description', 'og_image', 'twitter_card',
        'schema_markup', 'reading_time_minutes', 'views',
    ];

    protected $casts = [
        'schema_markup' => 'array',
        'published_at' => 'datetime',
    ];

    public $incrementing = true;

    // Use slug in front-end route model binding: Route::get('blog/{blogPost:slug}', ...)
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::creating(function (self $post) {
            if (empty($post->slug)) {
                $post->slug = static::generateUniqueSlug($post->title);
            }
            $post->reading_time_minutes = static::calculateReadingTime($post->content);

            if ($post->status === 'Published' && empty($post->published_at)) {
                $post->published_at = now();
            }
        });

        static::updating(function (self $post) {
            if ($post->isDirty('content')) {
                $post->reading_time_minutes = static::calculateReadingTime($post->content);
            }
            if ($post->isDirty('status') && $post->status === 'Published' && empty($post->published_at)) {
                $post->published_at = now();
            }
        });
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;

        $query = fn ($s) => static::where('slug', $s)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        while ($query($slug)) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    public static function calculateReadingTime(?string $html): int
    {
        $text = trim(strip_tags((string) $html));
        $words = $text === '' ? 0 : str_word_count($text);
        return max(1, (int) ceil($words / 200)); // ~200 wpm
    }

    /**
     * Effective values with SEO fallbacks -- never ship an empty <title> or empty alt text.
     */
    public function seoTitle(): string
    {
        return $this->meta_title ?: $this->title;
    }

    public function seoDescription(): string
    {
        if ($this->meta_description) {
            return $this->meta_description;
        }

        $text = trim(strip_tags($this->excerpt ?: $this->content));
        return Str::limit($text, 155, '');
    }

    public function seoImageAlt(): string
    {
        return $this->featured_image_alt ?: ($this->focus_keyword ? "{$this->title} - {$this->focus_keyword}" : $this->title);
    }

    public function canonicalUrl(): string
    {
        return $this->canonical_url ?: url("/blog/{$this->slug}");
    }

    public function robotsContent(): string
    {
        return "{$this->robots_index}, {$this->robots_follow}";
    }

    /**
     * Auto-build JSON-LD Article schema unless the user supplied a manual override.
     */
    public function schemaJsonLd(): array
    {
        if (!empty($this->schema_markup)) {
            return $this->schema_markup;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $this->seoTitle(),
            'description' => $this->seoDescription(),
            'image' => $this->featured_image ? [url($this->featured_image)] : [],
            'datePublished' => optional($this->published_at)->toIso8601String(),
            'dateModified' => $this->updated_at?->toIso8601String(),
            'author' => [
                '@type' => 'Person',
                'name' => $this->author->name ?? config('app.name'),
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('app.name'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/logo.png'),
                ],
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $this->canonicalUrl(),
            ],
        ];
    }

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function author()
    {
        return $this->belongsTo(\App\Models\User::class, 'author_id');
    }

    public function images()
    {
        return $this->hasMany(BlogPostImage::class)->orderBy('sort_order');
    }

    public function galleryImages()
    {
        return $this->images()->where('type', 'gallery');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'Published')
            ->where(function ($q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }
}
