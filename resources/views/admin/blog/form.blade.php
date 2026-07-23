@extends('admin.layouts.app')

@section('title', $mode === 'edit' ? 'Edit Blog Post' : 'New Blog Post')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap');

    :root{
        --paper:#F7F6F2; --surface:#FFFFFF; --border:#E6E2D8;
        --ink:#1B1D24; --ink-soft:#5B5E68; --muted:#9C9D95;
        --accent:#FF5A36; --accent-soft:#FFF0EA;
        --down:#5B6472; --critical:#AD4224; --good:#1F7A54;
        --radius:10px;
    }
    #blogFormPage{
        font-family:'Inter',system-ui,sans-serif; color:var(--ink);
        background:var(--paper); padding:28px; border-radius:18px;
    }
    #blogFormPage .eyebrow{ font-size:.7rem; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); font-weight:600; }

    .dash-head{ display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:14px; margin-bottom:20px; }
    .dash-head h4{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.6rem; color:var(--ink); margin:0 0 2px; }
    .dash-head .sub{ color:var(--ink-soft); font-size:.85rem; }

    .btn-ghost-link{ display:inline-flex; align-items:center; gap:6px; border:1px solid var(--border); background:var(--surface); color:var(--ink-soft); border-radius:9px; padding:9px 16px; font-size:.82rem; font-weight:600; text-decoration:none; }
    .btn-ghost-link:hover{ border-color:var(--ink); color:var(--ink); }

    /* two-column layout: main content + sticky SEO sidebar */
    .blog-form-grid{ display:grid; grid-template-columns:1fr 360px; gap:20px; align-items:start; }
    @media (max-width:1100px){ .blog-form-grid{ grid-template-columns:1fr; } }

    .panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); margin-bottom:20px; }
    .panel-head{ padding:16px 20px; border-bottom:1px solid var(--border); display:flex; align-items:center; gap:8px; }
    .panel-head .dot{ width:8px; height:8px; border-radius:50%; background:var(--accent); flex-shrink:0; }
    .panel-head h6{ font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:.95rem; margin:0; color:var(--ink); }
    .panel-head .note{ font-size:.75rem; color:var(--muted); margin-left:auto; }
    .panel-body{ padding:22px; }
    .sticky-col{ position:sticky; top:16px; }

    .form-label-brand{ font-size:.72rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:600; margin-bottom:6px; display:block; }
    .form-control-brand, .form-select-brand{
        width:100%; border:1px solid var(--border); border-radius:9px; padding:11px 13px;
        font-size:.87rem; color:var(--ink); background:var(--paper);
    }
    .form-control-brand:focus, .form-select-brand:focus{ outline:none; border-color:var(--ink); background:var(--surface); }
    .field-group{ margin-bottom:18px; }
    .field-hint{ font-size:.76rem; color:var(--muted); margin-top:5px; }
    .char-counter{ font-size:.72rem; margin-top:5px; font-weight:600; }
    .char-counter.ok{ color:var(--good); }
    .char-counter.warn{ color:#9A7B12; }
    .char-counter.bad{ color:var(--critical); }

    .slug-preview{ font-size:.78rem; color:var(--ink-soft); background:var(--paper); border:1px solid var(--border); border-radius:8px; padding:8px 12px; margin-top:6px; word-break:break-all; font-family:'Space Grotesk',sans-serif; }
    .slug-preview b{ color:var(--ink); }

    /* upload box */
    .upload-box{
        width:100%; min-height:130px; border:2px dashed var(--border); border-radius:14px;
        display:flex; flex-direction:column; justify-content:center; align-items:center;
        cursor:pointer; background:var(--paper); transition:.2s; text-align:center; padding:22px;
    }
    .upload-box:hover, .upload-box.dragover{ border-color:var(--accent); background:var(--accent-soft); }
    .upload-icon{
        width:44px; height:44px; border-radius:50%; background:var(--accent); color:#fff;
        display:flex; align-items:center; justify-content:center; font-size:20px; margin-bottom:10px;
    }
    .upload-box h5{ font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:.9rem; margin:0 0 3px; color:var(--ink); }
    .upload-box p{ font-size:.78rem; color:var(--ink-soft); margin:0; }
    .browse-text{ color:var(--accent); font-weight:700; }

    .preview-image-box img{ border-radius:12px; border:1px solid var(--border); }
    .preview-image-box{ background:var(--paper); border:1px solid var(--border); border-radius:12px; padding:10px; }
    .preview-image-box .removePreviewImage{
        width:26px; height:26px; border-radius:50%; border:none; background:rgba(27,29,36,.75);
        color:#fff; display:inline-flex; align-items:center; justify-content:center; font-size:.9rem; line-height:1;
    }
    .preview-image-box .removePreviewImage:hover{ background:var(--critical); }
    .preview-alt-input{ margin-top:8px; width:100%; border:1px solid var(--border); border-radius:7px; padding:7px 9px; font-size:.76rem; background:var(--surface); }
    .preview-alt-input::placeholder{ color:var(--muted); }

    .featured-preview-wrap{ position:relative; margin-top:14px; }
    .featured-preview-wrap img{ width:100%; max-height:280px; object-fit:cover; border-radius:12px; border:1px solid var(--border); }
    .featured-preview-wrap .removeFeatured{
        position:absolute; top:10px; right:10px; width:28px; height:28px; border-radius:50%; border:none;
        background:rgba(27,29,36,.75); color:#fff; display:inline-flex; align-items:center; justify-content:center;
    }

    .seo-checklist{ list-style:none; margin:0; padding:0; display:flex; flex-direction:column; gap:9px; }
    .seo-checklist li{ display:flex; align-items:center; gap:8px; font-size:.8rem; color:var(--ink-soft); }
    .seo-checklist li i{ font-size:.95rem; color:var(--muted); }
    .seo-checklist li.pass{ color:var(--ink); }
    .seo-checklist li.pass i{ color:var(--good); }

    .robots-toggle-row{ display:flex; gap:10px; }
    .robots-toggle-row .form-select-brand{ flex:1; }

    .btn-solid{ border:1px solid var(--ink); background:var(--ink); color:#fff; border-radius:9px; padding:11px 22px; font-size:.87rem; font-weight:600; display:inline-flex; align-items:center; gap:7px; cursor:pointer; }
    .btn-solid:hover{ background:#000; color:#fff; }
    .btn-solid.accent{ background:var(--accent); border-color:var(--accent); }
    .btn-solid.accent:hover{ background:#e8451f; }
    .btn-solid.block{ width:100%; justify-content:center; }

    .ck-editor-wrap .ck.ck-toolbar{ background:var(--paper) !important; border-color:var(--border) !important; border-radius:9px 9px 0 0 !important; }
    .ck-editor-wrap .ck.ck-editor__main>.ck-editor__editable{ background:var(--surface) !important; border-color:var(--border) !important; border-radius:0 0 9px 9px !important; min-height:340px; }
    .ck-editor-wrap .ck.ck-editor__editable.ck-focused{ border-color:var(--ink) !important; box-shadow:none !important; }

    .inline-tip{ background:var(--accent-soft); border:1px solid #FFD9C9; color:#9A3E23; font-size:.78rem; padding:10px 14px; border-radius:9px; margin-bottom:14px; display:flex; gap:8px; align-items:flex-start; }

    @media (max-width:767px){ #blogFormPage{ padding:18px; } }
</style>

<div class="pc-container">
    <div class="pc-content">
        <div id="blogFormPage">

            <div class="dash-head">
                <div>
                    <span class="eyebrow">Content management</span>
                    <h4>{{ $mode === 'edit' ? 'Edit Blog Post' : 'New Blog Post' }}</h4>
                    <div class="sub">Write content and configure on-page SEO in one place</div>
                </div>
                <a href="/admin/blog" class="btn-ghost-link"><i class="ti ti-arrow-left"></i> Back to posts</a>
            </div>

            <form action="{{ $mode === 'edit' ? '/admin/blog/update/'.$post->id : '/admin/blog/store' }}"
                  method="POST" enctype="multipart/form-data" id="blogForm">
                @csrf

                <div class="blog-form-grid">

                    <!-- MAIN COLUMN -->
                    <div>

                        <!-- CONTENT -->
                        <div class="panel">
                            <div class="panel-head"><span class="dot"></span><h6>Post Content</h6></div>
                            <div class="panel-body">

                                <div class="field-group">
                                    <label class="form-label-brand">Title</label>
                                    <input type="text" name="title" id="titleInput" class="form-control-brand"
                                           value="{{ old('title', $post->title) }}" placeholder="e.g. 10 Tips for Selling Faster on OLX-style Marketplaces">
                                    <div class="slug-preview" id="slugPreview">
                                        yoursite.com/blog/<b id="slugValue">{{ $post->slug ?: 'your-post-title' }}</b>
                                    </div>
                                </div>

                                <div class="field-group">
                                    <label class="form-label-brand">Excerpt <span style="text-transform:none;color:var(--muted)">(short summary shown on listing pages)</span></label>
                                    <textarea name="excerpt" class="form-control-brand" rows="2" maxlength="500">{{ old('excerpt', $post->excerpt) }}</textarea>
                                </div>

                                <div class="field-group mb-0">
                                    <label class="form-label-brand">Content</label>
                                    <div class="inline-tip">
                                        <i class="ti ti-info-circle"></i>
                                        <span>Click any inserted image, then use the <b>Text alternative</b> icon in its toolbar to set descriptive alt text — this is what search engines read. Posts are also auto-checked before saving.</span>
                                    </div>
                                    <div class="ck-editor-wrap">
                                        <textarea name="content" id="editor">{!! old('content', $post->content) !!}</textarea>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- FEATURED IMAGE -->
                        <div class="panel">
                            <div class="panel-head"><span class="dot"></span><h6>Featured Image</h6><span class="note">Used for the post header, social sharing &amp; sitemap</span></div>
                            <div class="panel-body">

                                <div class="upload-box" id="featuredDropZone">
                                    <div class="upload-icon"><i class="ti ti-photo-plus"></i></div>
                                    <h5>Drop an image or <span class="browse-text">browse</span></h5>
                                    <p>Recommended: 1600&times;900px, JPG/PNG. Auto-compressed &amp; converted to WebP.</p>
                                    <input type="file" name="featured_image" id="featuredInput" accept="image/*" style="display:none;">
                                </div>

                                <div class="featured-preview-wrap" id="featuredPreviewWrap" style="{{ $post->featured_image ? '' : 'display:none;' }}">
                                    <img id="featuredPreviewImg" src="{{ $post->featured_image }}" alt="">
                                    <button type="button" class="removeFeatured" id="removeFeaturedBtn"><i class="ti ti-x"></i></button>
                                </div>

                                <div class="field-group" style="margin-top:16px;">
                                    <label class="form-label-brand">Image Alt Text <span style="text-transform:none;color:var(--muted)">(critical for image SEO)</span></label>
                                    <input type="text" name="featured_image_alt" id="featuredAltInput" class="form-control-brand"
                                           value="{{ old('featured_image_alt', $post->featured_image_alt) }}"
                                           placeholder="Describe the image using your focus keyword, e.g. 'woman posting an ad on a mobile marketplace app'">
                                    <div class="field-hint">Left blank? We'll auto-generate one from your title + focus keyword.</div>
                                </div>

                            </div>
                        </div>

                        <!-- GALLERY -->
                        <div class="panel">
                            <div class="panel-head"><span class="dot"></span><h6>Gallery Images</h6><span class="note">Optional — extra images referenced in the post</span></div>
                            <div class="panel-body">

                                <input type="file" name="gallery[]" multiple class="form-control-brand" id="galleryInput" accept="image/*" style="padding:9px 13px;">
                                <div class="field-hint">Each image gets its own alt text field below once selected.</div>

                                <div class="row g-2 mt-1" id="previewContainer"></div>

                                @if($post->galleryImages ?? false)
                                    @foreach($post->galleryImages as $img)
                                    <div class="row g-2 mt-1">
                                        <div class="col-lg-3 col-6">
                                            <div class="preview-image-box">
                                                <img src="{{ $img->path }}" class="img-fluid" style="height:120px;width:100%;object-fit:cover;border-radius:8px;">
                                                <div class="field-hint" style="margin-top:6px;">{{ $img->alt }}</div>
                                                <button type="button" class="icon-btn danger removeExistingGalleryImage" data-id="{{ $img->id }}" style="margin-top:6px;width:100%;justify-content:center;">
                                                    <i class="ti ti-trash"></i> Remove
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                @endif

                            </div>
                        </div>

                    </div>

                    <!-- SIDEBAR -->
                    <div class="sticky-col">

                        <!-- PUBLISH -->
                        <div class="panel">
                            <div class="panel-head"><span class="dot"></span><h6>Publish</h6></div>
                            <div class="panel-body">

                                <div class="field-group">
                                    <label class="form-label-brand">Status</label>
                                    <select name="status" class="form-select-brand">
                                        <option value="Published" @selected(old('status', $post->status) == 'Published')>Published</option>
                                        <option value="Draft" @selected(old('status', $post->status) == 'Draft')>Draft</option>
                                        <option value="Scheduled" @selected(old('status', $post->status) == 'Scheduled')>Scheduled</option>
                                    </select>
                                </div>

                                <div class="field-group">
                                    <label class="form-label-brand">Publish Date</label>
                                    <input type="datetime-local" name="published_at" class="form-control-brand"
                                           value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}">
                                </div>

                                <div class="field-group mb-0">
                                    <label class="form-label-brand">Category</label>
                                    <select name="blog_category_id" class="form-select-brand">
                                        <option value="">Uncategorized</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" @selected(old('blog_category_id', $post->blog_category_id) == $cat->id)>{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </div>

                        <!-- SEO -->
                        <div class="panel">
                            <div class="panel-head"><span class="dot"></span><h6>Search Engine Optimization</h6></div>
                            <div class="panel-body">

                                <div class="field-group">
                                    <label class="form-label-brand">Focus Keyword</label>
                                    <input type="text" name="focus_keyword" id="focusKeywordInput" class="form-control-brand"
                                           value="{{ old('focus_keyword', $post->focus_keyword) }}" placeholder="e.g. sell furniture online">
                                </div>

                                <div class="field-group">
                                    <label class="form-label-brand">Meta Title</label>
                                    <input type="text" name="meta_title" id="metaTitleInput" class="form-control-brand" maxlength="70"
                                           value="{{ old('meta_title', $post->meta_title) }}" placeholder="Defaults to the post title">
                                    <div class="char-counter" id="metaTitleCounter">0 / 60</div>
                                </div>

                                <div class="field-group">
                                    <label class="form-label-brand">Meta Description</label>
                                    <textarea name="meta_description" id="metaDescInput" class="form-control-brand" rows="3" maxlength="160">{{ old('meta_description', $post->meta_description) }}</textarea>
                                    <div class="char-counter" id="metaDescCounter">0 / 155</div>
                                </div>

                                <div class="field-group">
                                    <label class="form-label-brand">Meta Keywords</label>
                                    <input type="text" name="meta_keywords" class="form-control-brand"
                                           value="{{ old('meta_keywords', $post->meta_keywords) }}" placeholder="comma, separated, keywords">
                                </div>

                                <div class="field-group">
                                    <label class="form-label-brand">Canonical URL</label>
                                    <input type="url" name="canonical_url" class="form-control-brand"
                                           value="{{ old('canonical_url', $post->canonical_url) }}" placeholder="Auto-generated if left blank">
                                </div>

                                <div class="field-group">
                                    <label class="form-label-brand">Robots</label>
                                    <div class="robots-toggle-row">
                                        <select name="robots_index" class="form-select-brand">
                                            <option value="index" @selected(old('robots_index', $post->robots_index ?: 'index') == 'index')>Index</option>
                                            <option value="noindex" @selected(old('robots_index', $post->robots_index) == 'noindex')>No Index</option>
                                        </select>
                                        <select name="robots_follow" class="form-select-brand">
                                            <option value="follow" @selected(old('robots_follow', $post->robots_follow ?: 'follow') == 'follow')>Follow</option>
                                            <option value="nofollow" @selected(old('robots_follow', $post->robots_follow) == 'nofollow')>No Follow</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="field-group mb-0">
                                    <label class="form-label-brand">On-page checklist</label>
                                    <ul class="seo-checklist" id="seoChecklist">
                                        <li id="chk-title"><i class="ti ti-circle-dashed"></i> Title is 30–60 characters</li>
                                        <li id="chk-desc"><i class="ti ti-circle-dashed"></i> Meta description is 70–155 characters</li>
                                        <li id="chk-keyword"><i class="ti ti-circle-dashed"></i> Focus keyword set</li>
                                        <li id="chk-alt"><i class="ti ti-circle-dashed"></i> Featured image alt text set</li>
                                    </ul>
                                </div>

                            </div>
                        </div>

                        <!-- SOCIAL -->
                        <div class="panel">
                            <div class="panel-head"><span class="dot"></span><h6>Social Sharing</h6><span class="note">Open Graph</span></div>
                            <div class="panel-body">
                                <div class="field-group">
                                    <label class="form-label-brand">OG Title</label>
                                    <input type="text" name="og_title" class="form-control-brand" value="{{ old('og_title', $post->og_title) }}" placeholder="Defaults to meta title">
                                </div>
                                <div class="field-group mb-0">
                                    <label class="form-label-brand">OG Description</label>
                                    <textarea name="og_description" class="form-control-brand" rows="2">{{ old('og_description', $post->og_description) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- STRUCTURED DATA -->
                        <div class="panel">
                            <div class="panel-head"><span class="dot"></span><h6>Structured Data</h6><span class="note">JSON-LD (optional override)</span></div>
                            <div class="panel-body">
                                <div class="field-group mb-0">
                                    <textarea name="schema_markup" class="form-control-brand" rows="5" placeholder="Leave blank to auto-generate a BlogPosting schema">{{ old('schema_markup', $post->schema_markup ? json_encode($post->schema_markup, JSON_PRETTY_PRINT) : '') }}</textarea>
                                    <div class="field-hint">If left blank, a valid BlogPosting schema is generated automatically from your title, description, image and dates.</div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-solid accent block"><i class="ti ti-check"></i> {{ $mode === 'edit' ? 'Update Post' : 'Publish Post' }}</button>

                    </div>

                </div>

            </form>

        </div>
    </div>
</div>

<!-- CKEDITOR -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

{{--
    VALIDATION / SAVE ERRORS
    validateData() runs $request->validate(...) which redirects back
    with the standard $errors bag on failure. The catch{} block in the
    controller flashes session('error') when saving itself throws.
    Neither was being rendered anywhere on this page, so failures were
    silent. Both now surface as a red SweetAlert on load.
--}}
@if($errors->any())
<script>
Swal.fire({
    icon: 'error',
    title: 'Please fix the following',
    html: `<ul style="text-align:left;padding-left:18px;margin:0;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>`
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: @json(session('error'))
});
</script>
@endif

<script>
$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

/* ---------------- Slug preview ---------------- */
function slugify(str){
    return str.toString().toLowerCase().trim()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-');
}
$('#titleInput').on('input', function(){
    let v = $(this).val();
    $('#slugValue').text(v ? slugify(v) : 'your-post-title');
    if(!$('#metaTitleInput').val()){ updateMetaTitleCounter(v); }
});

/* ---------------- SEO counters + checklist ---------------- */
function updateMetaTitleCounter(fallback){
    let val = $('#metaTitleInput').val() || fallback || '';
    let len = val.length;
    let $c = $('#metaTitleCounter');
    $c.text(len + ' / 60').removeClass('ok warn bad');
    $c.addClass(len >= 30 && len <= 60 ? 'ok' : (len === 0 ? 'warn' : 'bad'));
    $('#chk-title').toggleClass('pass', len >= 30 && len <= 60);
    $('#chk-title i').attr('class', len >= 30 && len <= 60 ? 'ti ti-circle-check' : 'ti ti-circle-dashed');
}
function updateMetaDescCounter(){
    let len = ($('#metaDescInput').val() || '').length;
    let $c = $('#metaDescCounter');
    $c.text(len + ' / 155').removeClass('ok warn bad');
    $c.addClass(len >= 70 && len <= 155 ? 'ok' : (len === 0 ? 'warn' : 'bad'));
    $('#chk-desc').toggleClass('pass', len >= 70 && len <= 155);
    $('#chk-desc i').attr('class', len >= 70 && len <= 155 ? 'ti ti-circle-check' : 'ti ti-circle-dashed');
}
function updateSimpleChecks(){
    let hasKeyword = !!$('#focusKeywordInput').val();
    $('#chk-keyword').toggleClass('pass', hasKeyword);
    $('#chk-keyword i').attr('class', hasKeyword ? 'ti ti-circle-check' : 'ti ti-circle-dashed');

    let hasAlt = !!$('#featuredAltInput').val();
    $('#chk-alt').toggleClass('pass', hasAlt);
    $('#chk-alt i').attr('class', hasAlt ? 'ti ti-circle-check' : 'ti ti-circle-dashed');
}
$('#metaTitleInput').on('input', () => updateMetaTitleCounter());
$('#metaDescInput').on('input', updateMetaDescCounter);
$('#focusKeywordInput, #featuredAltInput').on('input', updateSimpleChecks);
updateMetaTitleCounter('{{ $post->title }}');
updateMetaDescCounter();
updateSimpleChecks();

/* ---------------- Featured image upload ---------------- */
let featuredZone = document.getElementById('featuredDropZone');
let featuredInput = document.getElementById('featuredInput');

featuredZone.addEventListener('click', () => featuredInput.click());
['dragover'].forEach(evt => featuredZone.addEventListener(evt, e => { e.preventDefault(); featuredZone.classList.add('dragover'); }));
['dragleave','drop'].forEach(evt => featuredZone.addEventListener(evt, e => { e.preventDefault(); featuredZone.classList.remove('dragover'); }));
featuredZone.addEventListener('drop', e => {
    featuredInput.files = e.dataTransfer.files;
    handleFeaturedPreview();
});
featuredInput.addEventListener('change', handleFeaturedPreview);

function handleFeaturedPreview(){
    let file = featuredInput.files[0];
    if(!file) return;
    let reader = new FileReader();
    reader.onload = e => {
        $('#featuredPreviewImg').attr('src', e.target.result);
        $('#featuredPreviewWrap').show();
    };
    reader.readAsDataURL(file);
}
$('#removeFeaturedBtn').on('click', function(){
    featuredInput.value = '';
    $('#featuredPreviewWrap').hide();
});

/* ---------------- Gallery upload + per-image alt text ---------------- */
$('#galleryInput').on('change', function(){
    $('#previewContainer').html('');
    let files = this.files;

    for(let i = 0; i < files.length; i++){
        let reader = new FileReader();
        reader.onload = function(e){
            $('#previewContainer').append(`
                <div class="col-lg-3 col-6">
                    <div class="preview-image-box">
                        <div class="position-relative">
                            <img src="${e.target.result}" class="img-fluid" style="height:120px;width:100%;object-fit:cover;border-radius:8px;">
                            <button type="button" class="removePreviewImage position-absolute top-0 end-0 m-2" style="padding:0;"><i class="ti ti-x"></i></button>
                        </div>
                        <input type="text" name="gallery_alt[]" class="preview-alt-input" placeholder="Alt text for this image (SEO)">
                    </div>
                </div>
            `);
        };
        reader.readAsDataURL(files[i]);
    }
});

$(document).on('click', '.removePreviewImage', function(){
    $(this).closest('.col-lg-3').remove();
    // Note: for full per-file removal from a native file input, rebuild the FileList via DataTransfer if needed.
});

$(document).on('click', '.removeExistingGalleryImage', function(){
    let id = $(this).data('id');
    let $box = $(this).closest('.row');
    $.ajax({
        url: '/admin/blog/gallery/remove/' + id,
        type: 'DELETE',
        data: { _token: '{{ csrf_token() }}' },
        success: function(){ $box.remove(); }
    });
});

/* ---------------- CKEditor with SEO-safe image handling ---------------- */
class MyUploadAdapter {
    constructor(loader){ this.loader = loader; }
    upload(){
        return this.loader.file.then(file => {
            return new Promise((resolve, reject) => {
                let data = new FormData();
                data.append('upload', file);
                data.append('title', $('#titleInput').val() || '');

                $.ajax({
                    url: '/admin/blog/ckeditor/upload',
                    type: 'POST',
                    data: data,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response){ resolve({ default: response.url }); },
                    error: function(){ reject('Upload failed'); }
                });
            });
        });
    }
}
function MyCustomUploadAdapterPlugin(editor){
    editor.plugins.get('FileRepository').createUploadAdapter = (loader) => new MyUploadAdapter(loader);
}

ClassicEditor.create(document.querySelector('#editor'), {
    extraPlugins: [MyCustomUploadAdapterPlugin],
    toolbar: [
        'undo','redo','|','heading','|',
        'bold','italic','underline','strikethrough','code','subscript','superscript','|',
        'fontSize','fontFamily','fontColor','fontBackgroundColor','|',
        'link','uploadImage','insertTable','blockQuote','horizontalLine','|',
        'bulletedList','numberedList','todoList','|',
        'alignment','|','outdent','indent','|',
        'removeFormat','sourceEditing'
    ],
    // Floating toolbar shown on every inserted image -- this is where authors
    // set/edit alt text ("Change image text alternative") without a separate modal.
    image: {
        toolbar: [
            'imageTextAlternative',
            'imageStyle:inline',
            'imageStyle:block',
            'imageStyle:side',
            '|',
            'toggleImageCaption'
        ]
    }
}).catch(error => console.error(error));
</script>

@endsection
