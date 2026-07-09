<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogPostImage;
use App\Services\ContentSeoEnhancer;
use App\Services\ImageOptimizerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function __construct(
        protected ImageOptimizerService $optimizer,
        protected ContentSeoEnhancer $seoEnhancer,
    ) {
    }

    public function index(Request $request)
    {
        $posts = BlogPost::with('category')
            ->latest()
            ->get();

        return view('admin.blog.index', compact('posts'));
    }

    public function create()
    {
        $categories = BlogCategory::where('status', true)->orderBy('name')->get();

        return view('admin.blog.form', [
            'post' => new BlogPost(),
            'categories' => $categories,
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        DB::beginTransaction();
        try {
            $post = new BlogPost();
            $post->fill($data['fields']);
            $post->author_id = Auth::id();
            $post->slug = BlogPost::generateUniqueSlug($request->input('title'));

            if ($request->hasFile('featured_image')) {
                $this->attachFeaturedImage($post, $request);
            }

            // Guarantee every inline <img> has alt/lazy/dimensions before saving.
            $post->content = $this->seoEnhancer->enhance(
                $request->input('content', ''),
                $post->featured_image_alt ?: $post->title
            );

            $post->save();

            $this->syncGalleryImages($post, $request);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return back()->withInput()->with('error', 'Could not save the post. Please try again.');
        }

        return redirect('/admin/blog')->with('success', 'Blog post created successfully.');
    }

    public function edit($id)
    {
        $post = BlogPost::with('galleryImages')->findOrFail($id);
        $categories = BlogCategory::where('status', true)->orderBy('name')->get();

        return view('admin.blog.form', [
            'post' => $post,
            'categories' => $categories,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, $id)
    {
        $post = BlogPost::findOrFail($id);
        $data = $this->validateData($request, $post->id);

        DB::beginTransaction();
        try {
            $post->fill($data['fields']);

            if ($request->input('title') !== $post->getOriginal('title')) {
                $post->slug = BlogPost::generateUniqueSlug($request->input('title'), $post->id);
            }

            if ($request->hasFile('featured_image')) {
                $this->attachFeaturedImage($post, $request);
            }

            $post->content = $this->seoEnhancer->enhance(
                $request->input('content', ''),
                $post->featured_image_alt ?: $post->title
            );

            $post->save();

            $this->syncGalleryImages($post, $request);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return back()->withInput()->with('error', 'Could not update the post. Please try again.');
        }

        return redirect('/admin/blog')->with('success', 'Blog post updated successfully.');
    }

    public function destroy($id)
    {
        $post = BlogPost::with('images')->findOrFail($id);

        $this->optimizer->delete($this->diskPathFromUrl($post->featured_image));
        $this->optimizer->delete($this->diskPathFromUrl($post->featured_image_webp));

        foreach ($post->images as $image) {
            $this->optimizer->delete($this->diskPathFromUrl($image->path));
            $this->optimizer->delete($this->diskPathFromUrl($image->path_webp));
        }

        $post->delete();

        return response()->json(['success' => true]);
    }

    /**
     * CKEditor "simple upload adapter" endpoint used inside the post body editor.
     * Every inline image is compressed + converted to WebP + given an SEO filename.
     * The front-end MyUploadAdapter expects: { url: "..." }
     */
    public function ckeditorUpload(Request $request)
    {
        $request->validate([
            'upload' => 'required|image|max:8192',
        ]);

        $seoName = $request->input('title'); // optional context passed from the form JS

        $result = $this->optimizer->optimize(
            $request->file('upload'),
            'blog/inline',
            $seoName,
            maxWidth: 1400
        );

        return response()->json([
            'url' => $result['path'],
            'webp' => $result['path_webp'],
            'width' => $result['width'],
            'height' => $result['height'],
        ]);
    }

    // ---------------------------------------------------------------------

    protected function validateData(Request $request, ?int $ignoreId = null): array
    {
        $fields = $request->validate([
            'blog_category_id' => 'nullable|exists:blog_categories,id',
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'status' => 'required|in:Published,Draft,Scheduled',
            'published_at' => 'nullable|date',

            'featured_image' => 'nullable|image|max:8192',
            'featured_image_alt' => 'nullable|string|max:255',

            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'meta_keywords' => 'nullable|string|max:255',
            'focus_keyword' => 'nullable|string|max:100',
            'canonical_url' => 'nullable|url|max:255',
            'robots_index' => 'required|in:index,noindex',
            'robots_follow' => 'required|in:follow,nofollow',

            'og_title' => 'nullable|string|max:70',
            'og_description' => 'nullable|string|max:200',
            'twitter_card' => 'nullable|string',
            'schema_markup' => 'nullable|json',

            'gallery.*' => 'nullable|image|max:8192',
            'gallery_alt.*' => 'nullable|string|max:255',
        ]);

        unset($fields['featured_image'], $fields['gallery'], $fields['gallery_alt']);

        if (!empty($fields['schema_markup'])) {
            $fields['schema_markup'] = json_decode($fields['schema_markup'], true);
        }

        // Auto-fill meta title/description from content when left blank -- never ship empty SEO tags.
        if (empty($fields['meta_title'])) {
            $fields['meta_title'] = Str::limit($fields['title'], 60, '');
        }
        if (empty($fields['meta_description'])) {
            $fields['meta_description'] = Str::limit(strip_tags($fields['excerpt'] ?? $fields['content']), 155, '');
        }

        return ['fields' => $fields];
    }

    protected function attachFeaturedImage(BlogPost $post, Request $request): void
    {
        // Clean up the old file on replace.
        if ($post->exists) {
            $this->optimizer->delete($this->diskPathFromUrl($post->featured_image));
            $this->optimizer->delete($this->diskPathFromUrl($post->featured_image_webp));
        }

        $result = $this->optimizer->optimize(
            $request->file('featured_image'),
            'blog/featured',
            $request->input('title'),
            maxWidth: 1600
        );

        $post->featured_image = $result['path'];
        $post->featured_image_webp = $result['path_webp'];
        $post->featured_image_width = $result['width'];
        $post->featured_image_height = $result['height'];

        $post->featured_image_alt = $this->optimizer->fallbackAlt(
            $request->input('featured_image_alt'),
            $request->input('title'),
            $request->input('focus_keyword')
        );
    }

    protected function syncGalleryImages(BlogPost $post, Request $request): void
    {
        if (!$request->hasFile('gallery')) {
            return;
        }

        $altInputs = $request->input('gallery_alt', []);
        $nextSort = (int) $post->images()->max('sort_order') + 1;

        foreach ($request->file('gallery') as $i => $file) {
            $result = $this->optimizer->optimize($file, 'blog/gallery', $post->title, maxWidth: 1600);

            BlogPostImage::create([
                'blog_post_id' => $post->id,
                'type' => 'gallery',
                'path' => $result['path'],
                'path_webp' => $result['path_webp'],
                'width' => $result['width'],
                'height' => $result['height'],
                'alt' => $this->optimizer->fallbackAlt($altInputs[$i] ?? null, $post->title, $post->focus_keyword, $i + 1),
                'sort_order' => $nextSort + $i,
            ]);
        }
    }

    public function removeGalleryImage($id)
    {
        $image = BlogPostImage::findOrFail($id);
        $this->optimizer->delete($this->diskPathFromUrl($image->path));
        $this->optimizer->delete($this->diskPathFromUrl($image->path_webp));
        $image->delete();

        return response()->json(['success' => true]);
    }

    protected function diskPathFromUrl(?string $url): string
    {
        if (!$url) {
            return '';
        }
        // Storage::url() output looks like /storage/blog/featured/2026/07/file.webp
        return ltrim(strstr($url, '/storage/') ? substr(strstr($url, '/storage/'), 9) : $url, '/');
    }
}
