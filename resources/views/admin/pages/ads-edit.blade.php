@extends('admin.layouts.app')

@section('title', 'Edit Advertisement')

@section('content')

{{--
    This page intentionally reuses the same field set / interaction
    design ("UX") as the user-facing Edit Ad page (images, category,
    description, contact info, locations, social links, dynamic extra
    fields) but is rendered inside the admin panel layout ("UI") and
    talks to admin-only routes.

    Visual system matches admin.pages.adsmanage (Space Grotesk / Inter,
    paper/ink/accent tokens) so the admin panel reads as one product.

    Differences from the user-facing version, on purpose:
      - No phone OTP verification modal — admin can edit phone /
        WhatsApp / Telegram directly and save immediately.
      - "Cancel" / success actions return to the admin ads list
        instead of the public dashboard.
      - Submits to /admin/ads/update/{id} (AdsController@update)
        instead of /update-ad.

    Assumes admin.layouts.app already provides: jQuery, Bootstrap 5
    JS (used elsewhere in admin.pages.adsmanage for modals), SweetAlert2,
    and a <meta name="csrf-token"> tag — matching what adsmanage.blade.php
    already relies on.
--}}

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<style>
#adminAdEdit {
    --paper:#F7F6F2; --surface:#FFFFFF; --border:#E6E2D8;
    --ink:#1B1D24; --ink-soft:#5B5E68; --muted:#9C9D95;
    --accent:#FF5A36; --accent-soft:#FFF0EA;
    --down:#5B6472; --critical:#AD4224; --good:#1F7A54;
    --radius:10px;
    --radius-card: 14px;
    --radius-input: 8px;
    --shadow-card: none;
    font-family: 'Inter', system-ui, sans-serif;
    color: var(--ink);
    background: var(--paper);
    padding: 28px;
    border-radius: 18px;
}

#adminAdEdit * { box-sizing: border-box; }

#adminAdEdit .aae-back {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    margin-bottom: 20px;
}

#adminAdEdit .aae-back .back-arrow {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background: var(--surface);
    border: 1px solid var(--border);
    color: var(--ink);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
    transition: .15s;
}

#adminAdEdit .aae-back:hover .back-arrow { border-color: var(--ink); }

#adminAdEdit .aae-back strong { color: var(--ink); font-size: 14px; font-weight: 600; }
#adminAdEdit .aae-back small {
    color: var(--muted);
    display: block;
    font-size: .7rem;
    text-transform: uppercase;
    letter-spacing: .07em;
    font-weight: 600;
}

#adminAdEdit .page-wrapper {
    max-width: 820px;
    margin: 0 auto;
}

#adminAdEdit .section-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-card);
    padding: 20px 20px 18px;
    margin-bottom: 16px;
}

#adminAdEdit .section-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: .95rem;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 9px;
}
#adminAdEdit .contact-method-group {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 22px;
}

#adminAdEdit .section-title i {
    font-size: 13px;
    width: 26px;
    height: 26px;
    border-radius: 7px;
    background: var(--accent-soft);
    color: var(--accent);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

#adminAdEdit .page-header { margin-bottom: 22px; }

#adminAdEdit .page-header h2 {
    font-family: 'Space Grotesk', sans-serif;
    font-weight: 700;
    font-size: 1.5rem;
    margin-bottom: 3px;
    color: var(--ink);
}

#adminAdEdit .page-header p { color: var(--ink-soft); font-size: .85rem; margin: 0; }

#adminAdEdit .form-label {
    font-size: .78rem;
    font-weight: 600;
    color: var(--ink-soft);
    margin-bottom: 7px;
    text-transform: uppercase;
    letter-spacing: .04em;
}

#adminAdEdit .form-control, #adminAdEdit .form-select {
    border-radius: var(--radius-input);
    border: 1px solid var(--border);
    min-height: 42px;
    padding: 9px 13px;
    font-size: .85rem;
    background: var(--paper);
    color: var(--ink);
    transition: .15s;
    box-shadow: none !important;
}

#adminAdEdit .form-control:focus, #adminAdEdit .form-select:focus {
    border-color: var(--ink);
    background: var(--surface);
    box-shadow: none !important;
}

#adminAdEdit .char-count {
    font-size: .72rem;
    color: var(--muted);
    text-align: right;
    margin-top: 4px;
}

/* ── PHONE INPUT ── */
#adminAdEdit .phone-input-wrap {
    display: flex;
    align-items: center;
    border: 1px solid var(--border);
    border-radius: var(--radius-input);
    background: var(--paper);
    overflow: hidden;
    transition: .15s;
    min-height: 42px;
}

#adminAdEdit .phone-input-wrap:focus-within {
    border-color: var(--ink);
    background: var(--surface);
}

#adminAdEdit .phone-flag-prefix {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 0 12px;
    border-right: 1px solid var(--border);
    height: 100%;
    font-size: .85rem;
    color: var(--ink-soft);
    font-weight: 500;
    white-space: nowrap;
    flex-shrink: 0;
}

#adminAdEdit .phone-flag-prefix img { width: 20px; height: 15px; border-radius: 2px; }

#adminAdEdit .phone-input-wrap input[type="text"] {
    border: none !important;
    background: transparent !important;
    box-shadow: none !important;
    padding: 9px 13px;
    flex: 1;
    min-width: 0;
    font-size: .85rem;
    color: var(--ink);
}

/* ── MESSENGER TOGGLES ── */
#adminAdEdit .messenger-toggles {
    display: flex;
    gap: 20px;
    margin-top: 12px;
    flex-wrap: wrap;
}

#adminAdEdit .messenger-toggle-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: .82rem;
    color: var(--ink-soft);
    font-weight: 500;
}

#adminAdEdit .messenger-icon {
    width: 28px;
    height: 28px;
    border-radius: 7px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    border: 1px solid var(--border);
}

#adminAdEdit .messenger-icon.wa  { background: #F3FBF7; color: var(--good); border-color: #BFE6D2; }
#adminAdEdit .messenger-icon.tg  { background: #EEF4FB; color: #2D6CA8; border-color: #C9DCF0; }

/* toggle switch */
#adminAdEdit .toggle-switch {
    position: relative;
    width: 40px;
    height: 22px;
    flex-shrink: 0;
}

#adminAdEdit .toggle-switch input { opacity: 0; width: 0; height: 0; position: absolute; }

#adminAdEdit .toggle-track {
    position: absolute;
    inset: 0;
    background: var(--border);
    border-radius: 50px;
    cursor: pointer;
    transition: .2s;
}

#adminAdEdit .toggle-track::after {
    content: '';
    position: absolute;
    left: 3px;
    top: 3px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #fff;
    transition: .2s;
    box-shadow: 0 1px 3px rgba(27,29,36,.2);
}

#adminAdEdit .toggle-switch input:checked + .toggle-track { background: var(--ink); }
#adminAdEdit .toggle-switch input:checked + .toggle-track::after { left: 21px; }

/* ── IMAGE UPLOAD ── */
#adminAdEdit #imageUploadWrapper {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    align-items: flex-start;
}

#adminAdEdit .add-img-btn {
    width: 108px;
    height: 108px;
    border-radius: 12px;
    border: 1.5px dashed var(--border);
    background: var(--paper);
    color: var(--ink-soft);
    font-size: .72rem;
    font-weight: 600;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    cursor: pointer;
    transition: .15s;
}

#adminAdEdit .add-img-btn i { font-size: 20px; color: var(--accent); }

#adminAdEdit .add-img-btn:hover {
    border-color: var(--accent);
    background: var(--accent-soft);
    color: var(--accent);
}

#adminAdEdit .image-preview-card {
    width: 108px;
    height: 108px;
    border-radius: 12px;
    overflow: hidden;
    position: relative;
    background: var(--paper);
    border: 1px solid var(--border);
    transition: .15s;
}

#adminAdEdit .image-preview-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

#adminAdEdit .image-preview-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(27,29,36,.65), transparent);
    opacity: 0;
    transition: .2s;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    padding: 10px;
}

#adminAdEdit .image-preview-card:hover .image-preview-overlay { opacity: 1; }

#adminAdEdit .remove-image-btn {
    width: 30px;
    height: 30px;
    border: none;
    border-radius: 50%;
    background: #fff;
    color: var(--critical);
    font-size: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: .15s;
}

#adminAdEdit .remove-image-btn:hover { background: var(--critical); color: #fff; }

/* ── LOCATION ── */
#adminAdEdit .location-box {
    background: var(--paper);
    border: 1px solid var(--border);
    border-radius: var(--radius-card);
    padding: 16px;
}

#adminAdEdit .selected-location-area {
    background: var(--surface);
    border-radius: 12px;
    padding: 14px;
    border: 1px dashed var(--border);
    margin-top: 14px;
}

#adminAdEdit .location-tag {
    background: var(--ink);
    color: #fff;
    padding: 7px 13px;
    border-radius: 50px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: .78rem;
    font-weight: 600;
    animation: aaeFadeIn .2s ease;
}

#adminAdEdit .location-tag i { cursor: pointer; transition: .15s; opacity: .7; }
#adminAdEdit .location-tag i:hover { opacity: 1; transform: rotate(90deg); }

@keyframes aaeFadeIn {
    from { opacity: 0; transform: translateY(4px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ── SOCIAL ── */
#adminAdEdit .social-card {
    background: var(--paper);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 14px;
    margin-bottom: 10px;
    transition: .15s;
}

#adminAdEdit .social-card:hover { border-color: var(--ink); }

#adminAdEdit .social-icon {
    width: 40px;
    height: 40px;
    border-radius: 9px;
    background: var(--surface);
    border: 1px solid var(--border);
    color: var(--ink-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}

#adminAdEdit .remove-social {
    width: 36px;
    height: 36px;
    border: 1px solid var(--border);
    border-radius: 8px;
    background: var(--surface);
    color: var(--critical);
    transition: .15s;
    display: flex;
    align-items: center;
    justify-content: center;
}

#adminAdEdit .remove-social:hover { background: var(--critical); color: #fff; border-color: var(--critical); }

/* ── BUTTONS ── */
#adminAdEdit .btn-pink {
    background: var(--ink);
    color: #fff;
    border: 1px solid var(--ink);
    border-radius: 8px;
    padding: 10px 24px;
    font-weight: 600;
    font-size: .85rem;
    transition: .15s;
}

#adminAdEdit .btn-pink:hover {
    color: #fff;
    background: #000;
    border-color: #000;
}

#adminAdEdit .btn-pink:disabled { opacity: .6; }

#adminAdEdit .btn-outline-pink {
    background: var(--surface);
    color: var(--ink-soft);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 9px 22px;
    font-weight: 600;
    font-size: .85rem;
    transition: .15s;
}

#adminAdEdit .btn-outline-pink:hover { border-color: var(--ink); color: var(--ink); }

/* ── SUBMIT ROW ── */
#adminAdEdit .submit-row {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 6px;
}

/* ── META KEYWORD INPUT ── */
#adminAdEdit #metaKeywordWrapper .badge-kw {
    background: var(--ink);
    color: #fff;
    padding: 6px 13px;
    border-radius: 50px;
    font-size: .78rem;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

#adminAdEdit .contact-method-card {
    flex: 1;
    min-width: 140px;
    border: 1px solid var(--border);
    border-radius: var(--radius-input);
    padding: 11px 15px;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    transition: .15s;
    background: var(--paper);
    font-size: .82rem;
    font-weight: 500;
    color: var(--ink-soft);
    user-select: none;
}
#adminAdEdit .contact-method-card input[type="radio"] { display: none; }

#adminAdEdit .contact-method-card .radio-dot {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    border: 2px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: .15s;
}

#adminAdEdit .contact-method-card .radio-dot::after {
    content: '';
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #fff;
    opacity: 0;
    transition: .15s;
}

#adminAdEdit .contact-method-card.selected {
    border-color: var(--ink);
    background: var(--surface);
    color: var(--ink);
}

#adminAdEdit .contact-method-card.selected .radio-dot {
    border-color: var(--ink);
    background: var(--ink);
}

#adminAdEdit .contact-method-card.selected .radio-dot::after { opacity: 1; }

/* small helper banner (OTP note) */
#adminAdEdit .admin-note {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: .76rem;
    color: var(--ink-soft);
    margin-top: 12px;
    text-align: left;
}
#adminAdEdit .admin-note i { color: var(--accent); }

@media (max-width: 768px) {
    #adminAdEdit .section-card{ padding: 16px 14px; }
    #adminAdEdit .add-img-btn, #adminAdEdit .image-preview-card{ width: 92px; height: 92px; border-radius: 10px; }
    #adminAdEdit .submit-row{ flex-direction: column-reverse; }
    #adminAdEdit .submit-row .btn{ width: 100%; text-align: center; }
}
</style>

<div id="adminAdEdit">

    <!-- BACK -->
    <a href="{{ route('admin.ads.index') }}" class="aae-back">
        <span class="back-arrow"><i class="fa-solid fa-arrow-left"></i></span>
        <div>
            <small>Go Back</small>
            <strong>All Advertisements</strong>
        </div>
    </a>

    <div class="page-wrapper">

        <!-- PAGE HEADER -->
        <div class="page-header">
            <h2>Edit Advertisement #{{ $ad->id }}</h2>
            <p>Update this listing on behalf of {{ $ad->user->name ?? 'the user' }}</p>
        </div>

        <!-- ① IMAGES -->
        <div class="section-card">
            <div class="section-title"><i class="fa-regular fa-image"></i> Photos</div>

            <div id="imageUploadWrapper">
                @if(!empty($ad->images))
                    @foreach($ad->images as $image)
                        <div class="image-preview-card" data-old-image="{{ $image }}">
                            <img src="{{ asset('uploads/ads/' . $image) }}">
                            <div class="image-preview-overlay">
                                <button type="button" class="remove-image-btn">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="add-img-btn mt-3" id="addImageBtn">
                <i class="fa-solid fa-plus"></i>
                Add Photo
            </div>

            <input type="file" id="hiddenImageInput" accept="image/*" multiple hidden>
            <div class="char-count mt-2" id="imageCountLabel">{{ count($ad->images ?? []) }} / 5 photos</div>
        </div>

        <!-- ② BASIC INFO -->
        <div class="section-card">
            <div class="section-title"><i class="fa-solid fa-pen-to-square"></i> Basic Info</div>

            <div class="mb-3">
                <label class="form-label">Ad Heading <span style="color:var(--critical)">*</span></label>
                <input type="text" class="form-control" id="adTitle" maxlength="60"
                       placeholder="Enter a clear, descriptive heading"
                       value="{{ $ad->title }}">
                <div class="char-count"><span id="titleCount">{{ strlen($ad->title) }}</span> / 60</div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Category <span style="color:var(--critical)">*</span></label>
                    <select class="form-select" id="category_id">
                        <option value="">Choose Category</option>
                        @foreach($categories as $item)
                            <option value="{{ $item->id }}" {{ $ad->category_id == $item->id ? 'selected' : '' }}>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sub Category <span style="color:var(--critical)">*</span></label>
                    <select class="form-select" id="subcategory_id">
                        <option value="">Choose Sub Category</option>
                        @if($ad->category)
                            @foreach($ad->category->subcategories as $sub)
                                <option value="{{ $sub->id }}" {{ $ad->subcategory_id == $sub->id ? 'selected' : '' }}>
                                    {{ $sub->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>

            <div class="mt-3">
                <label class="form-label">Description <span style="color:var(--critical)">*</span></label>
                <textarea class="form-control" rows="5" id="adDescription"
                          placeholder="Describe your ad in detail...">{{ $ad->description }}</textarea>
            </div>

            <div class="mt-3">
                <label class="form-label">Meta Keywords</label>
                <input type="text" id="metaKeywordInput" class="form-control"
                       placeholder="Type a keyword and press comma (,)">
                <div id="metaKeywordWrapper" class="d-flex flex-wrap gap-2 mt-2">
                    @if(!empty($ad->meta_keywords))
                        @foreach($ad->meta_keywords as $keyword)
                            <div class="badge-kw" data-keyword="{{ $keyword }}">
                                {{ $keyword }}
                                <span class="ms-1 removeMetaKeyword" style="cursor:pointer;">×</span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <!-- ③ CONTACT INFO -->
        <div class="section-card">
            <div class="section-title"><i class="fa-solid fa-address-card"></i> Contact Info</div>

            <div id="phoneRow">
                <label class="form-label"><i class="fa-solid fa-phone" style="font-size:11px;"></i> Phone Number <span style="color:var(--critical)">*</span></label>

                <div class="phone-input-wrap">
                    <div class="phone-flag-prefix">
                        <img src="https://flagcdn.com/w40/in.png" alt="IN">
                        <span>+91</span>
                    </div>
                    <input type="text" id="phone_number"
                           placeholder="81234 56789"
                           value="{{ preg_replace('/^\+91/', '', $ad->phone_number ?? '') }}">
                </div>

                <!-- WhatsApp & Telegram toggles -->
                <div class="messenger-toggles mt-3">
                    <div class="messenger-toggle-item">
                        <span class="messenger-icon wa"><i class="fa-brands fa-whatsapp"></i></span>
                        <span>WhatsApp</span>
                        <label class="toggle-switch">
                            <input type="checkbox" id="waToggle" {{ !empty($ad->whatsapp_number) ? 'checked' : '' }}>
                            <span class="toggle-track"></span>
                        </label>
                    </div>
                    <div class="messenger-toggle-item">
                        <span class="messenger-icon tg"><i class="fa-brands fa-telegram"></i></span>
                        <span>Telegram</span>
                        <label class="toggle-switch">
                            <input type="checkbox" id="tgToggle" {{ !empty($ad->telegram) ? 'checked' : '' }}>
                            <span class="toggle-track"></span>
                        </label>
                    </div>
                </div>

                <div class="admin-note">
                    <i class="fa-solid fa-circle-info"></i>
                    Admin edits save immediately — no OTP verification needed here.
                </div>
            </div>
        </div>

        <!-- ⑦ EXTRA FIELDS — category/subcategory-based -->
        <div class="section-card" id="extraFieldsSection" style="display:none;">
            <div class="section-title">
                <i class="fa-solid fa-circle-info"></i>
                Additional Details
            </div>
            <p style="font-size:.78rem; color:var(--muted); margin-top:-8px; margin-bottom:20px;">
                Category-specific fields for this listing.
            </p>
            <div id="extraFieldsWrapper"></div>
        </div>

        <!-- ④ LOCATIONS -->
        <div class="section-card">
            <div class="section-title"><i class="fa-solid fa-location-dot"></i> Service Locations</div>

            <div class="location-box">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Country</label>
                        <select class="form-select" id="countrySelect">
                            <option value="">Choose Country</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}">{{ $country->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">State</label>
                        <select class="form-select" id="stateSelect">
                            <option value="">Choose State</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">City</label>
                        <select class="form-select" id="citySelect">
                            <option value="">Choose City</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-pink w-100 add-location-btn" style="border-radius:8px;">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="selected-location-area">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="fw-semibold" style="color:var(--muted); text-transform:uppercase; font-size:.7rem; letter-spacing:.05em;">Selected Locations</small>
                    <small class="location-count fw-semibold" style="color:var(--accent);">{{ count($selectedLocations ?? []) }} Added</small>
                </div>
                <div id="selectedLocations" class="d-flex flex-wrap gap-2">
                    @foreach($selectedLocations ?? [] as $location)
                        <div class="location-tag" data-location="{{ $location }}">
                            <span>{{ $location }}</span>
                            <i class="fa-solid fa-xmark remove-location"></i>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- ⑤ SOCIAL LINKS -->
        <div class="section-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="section-title mb-0"><i class="fa-solid fa-share-nodes"></i> Social Links</div>
                <button type="button" class="btn btn-pink btn-sm" id="addSocialBtn" style="border-radius:8px; padding:8px 16px;">
                    <i class="fa-solid fa-plus me-1"></i> Add
                </button>
            </div>
            <div id="socialLinksWrapper">
                @if(!empty($ad->social_links))
                    @foreach($ad->social_links as $social)
                        @php
                            $iconClass = match($social['platform'] ?? '') {
                                'Instagram' => 'fa-brands fa-instagram',
                                'Telegram'  => 'fa-brands fa-telegram',
                                'Facebook'  => 'fa-brands fa-facebook-f',
                                'Twitter'   => 'fa-brands fa-x-twitter',
                                'YouTube'   => 'fa-brands fa-youtube',
                                'Snapchat'  => 'fa-brands fa-snapchat',
                                'Discord'   => 'fa-brands fa-discord',
                                'WhatsApp'  => 'fa-brands fa-whatsapp',
                                default     => 'fa-solid fa-globe',
                            };
                        @endphp
                        <div class="social-card">
                            <div class="row align-items-center g-3">
                                <div class="col-md-3">
                                    <select class="form-select social-platform">
                                        <option value="">Select Platform</option>
                                        @foreach(['Instagram','Telegram','Facebook','Twitter','YouTube','Snapchat','Discord','WhatsApp','Website'] as $platform)
                                            <option value="{{ $platform }}" {{ ($social['platform'] ?? '') == $platform ? 'selected' : '' }}>
                                                {{ $platform }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <div class="social-icon"><i class="{{ $iconClass }}"></i></div>
                                </div>
                                <div class="col-md-7">
                                    <input type="text" class="form-control social-link"
                                           value="{{ $social['link'] ?? '' }}"
                                           placeholder="Paste profile link here">
                                </div>
                                <div class="col-md-1 d-flex justify-content-end">
                                    <button type="button" class="remove-social"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <!-- ⑥ SUBMIT -->
        <div class="section-card">
            <div class="submit-row">
                <a href="{{ route('admin.ads.index') }}" class="btn btn-outline-pink">
                    Cancel
                </a>
                <button class="btn btn-pink px-5" id="updateAdBtn">
                    <i class="fa-solid fa-floppy-disk me-2"></i> Save Changes
                </button>
            </div>
        </div>

    </div><!-- end page-wrapper -->
</div><!-- end #adminAdEdit -->

<input type="hidden" id="edit_ad_id" value="{{ $ad->id }}">

<script>
(function () {

// ═══════════════════════════════════════════════
// STATE
// ═══════════════════════════════════════════════
let newImages        = [];
let removedOldImages = [];
let metaKeywords     = [];
let descriptionEditor;

@if(!empty($ad->meta_keywords))
    @foreach($ad->meta_keywords as $kw)
        metaKeywords.push("{{ $kw }}");
    @endforeach
@endif

const initialSubcategoryId = "{{ $ad->subcategory_id }}";
const initialFieldValues   = @json($existingFieldValues ?? []);

// ═══════════════════════════════════════════════
// CKEDITOR
// ═══════════════════════════════════════════════
ClassicEditor
    .create(document.querySelector('#adDescription'))
    .then(editor => { descriptionEditor = editor; })
    .catch(console.error);

// ═══════════════════════════════════════════════
// TITLE CHAR COUNT
// ═══════════════════════════════════════════════
$('#adTitle').on('input', function () {
    $('#titleCount').text($(this).val().length);
});

// ═══════════════════════════════════════════════
// META KEYWORDS
// ═══════════════════════════════════════════════
$('#metaKeywordInput').on('keyup', function () {
    let value = $(this).val();
    if (value.includes(',')) {
        let keyword = value.replace(',', '').trim();
        if (keyword && !metaKeywords.includes(keyword)) {
            metaKeywords.push(keyword);
            renderMetaKeywords();
        }
        $(this).val('');
    }
});

function renderMetaKeywords() {
    let html = metaKeywords.map((item, index) => `
        <div class="badge-kw">
            ${item}
            <span class="ms-1 removeMetaKeyword" data-index="${index}" style="cursor:pointer;">×</span>
        </div>`).join('');
    $('#metaKeywordWrapper').html(html);
}

$(document).on('click', '.removeMetaKeyword', function () {
    metaKeywords.splice($(this).data('index'), 1);
    renderMetaKeywords();
});

// ═══════════════════════════════════════════════
// IMAGE UPLOAD
// ═══════════════════════════════════════════════
function getTotalImageCount() {
    return $('#imageUploadWrapper .image-preview-card').length;
}

$('#addImageBtn').click(function () {
    if (getTotalImageCount() >= 5) {
        Swal.fire({ icon: 'warning', title: 'Max 5 photos allowed', confirmButtonColor: '#1B1D24' });
        return;
    }
    $('#hiddenImageInput').click();
});

$('#hiddenImageInput').change(function (e) {
    let files = Array.from(e.target.files);
    if (getTotalImageCount() + files.length > 5) {
        Swal.fire({ icon: 'warning', title: 'Only 5 photos allowed', confirmButtonColor: '#1B1D24' });
        return;
    }
    files.forEach(function (file) {
        newImages.push(file);
        let url = URL.createObjectURL(file);
        let idx = newImages.length - 1;
        $('#imageUploadWrapper').append(`
            <div class="image-preview-card" data-new-index="${idx}">
                <img src="${url}">
                <div class="image-preview-overlay">
                    <button type="button" class="remove-image-btn">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </div>`);
        updateImageCount();
    });
    $(this).val('');
});

$(document).on('click', '.remove-image-btn', function () {
    let card = $(this).closest('.image-preview-card');

    let oldImg = card.data('old-image');
    if (oldImg) {
        removedOldImages.push(oldImg);
    }

    let newIdx = card.data('new-index');
    if (typeof newIdx !== 'undefined') {
        newImages.splice(newIdx, 1);
        $('#imageUploadWrapper .image-preview-card[data-new-index]').each(function (i) {
            $(this).attr('data-new-index', i);
        });
    }

    card.remove();
    updateImageCount();
});

function updateImageCount() {
    $('#imageCountLabel').text(getTotalImageCount() + ' / 5 photos');
}

// ═══════════════════════════════════════════════
// CATEGORY → SUBCATEGORY
// ═══════════════════════════════════════════════
$('#category_id').change(function () {
    let id = $(this).val();
    $('#subcategory_id').html('<option>Loading...</option>');

    $('#extraFieldsSection').hide();
    $('#extraFieldsWrapper').empty();

    $.get('/get-subcategories/' + id, function (res) {
        let html = '<option value="">Choose Sub Category</option>';
        res.subcategories.forEach(item => {
            html += `<option value="${item.id}">${item.name}</option>`;
        });
        $('#subcategory_id').html(html);
    });
});

// ═══════════════════════════════════════════════
// SUBCATEGORY → EXTRA FIELDS
// ═══════════════════════════════════════════════
$(document).on('change', '#subcategory_id', function () {
    let subId = $(this).val();

    if (!subId) {
        $('#extraFieldsSection').hide();
        $('#extraFieldsWrapper').empty();
        return;
    }

    let existing = (String(subId) === String(initialSubcategoryId))
        ? initialFieldValues
        : {};

    if (typeof window.loadExtraFields === 'function') {
        window.loadExtraFields(subId, existing);
    }
});

// ═══════════════════════════════════════════════
// COUNTRY → STATE → CITY
// ═══════════════════════════════════════════════
$('#countrySelect').change(function () {
    let id = $(this).val();
    $('#stateSelect').html('<option value="">Loading...</option>');
    $('#citySelect').html('<option value="">Choose City</option>');
    $.get('/get-states/' + id, function (res) {
        let html = '<option value="">Choose State</option>';
        res.data.forEach(s => { html += `<option value="${s.id}">${s.name}</option>`; });
        $('#stateSelect').html(html);
    });
});

$('#stateSelect').change(function () {
    let id = $(this).val();
    $('#citySelect').html('<option value="">Loading...</option>');
    $.get('/get-cities/' + id, function (res) {
        let html = '<option value="">Choose City</option>';
        res.data.forEach(c => { html += `<option value="${c.name}">${c.name}</option>`; });
        $('#citySelect').html(html);
    });
});

$('.add-location-btn').click(function () {
    let state = $('#stateSelect').val();
    let city  = $('#citySelect').val();
    if (!state || !city) {
        Swal.fire({ icon: 'error', title: 'Please select state and city', confirmButtonColor: '#1B1D24' });
        return;
    }
    let stateName   = $('#stateSelect option:selected').text().trim();
    let countryName = $('#countrySelect option:selected').text().trim();
    let location    = city + ', ' + stateName + ', ' + countryName;
    let exists      = false;
    $('.location-tag').each(function () { if ($(this).data('location') == location) exists = true; });
    if (exists) {
        Swal.fire({ icon: 'error', title: 'Location already added', confirmButtonColor: '#1B1D24' });
        return;
    }
    $('#selectedLocations').append(`
        <div class="location-tag" data-location="${location}">
            <span>${location}</span>
            <i class="fa-solid fa-xmark remove-location"></i>
        </div>`);
    updateLocationCount();
});

$(document).on('click', '.remove-location', function () {
    $(this).closest('.location-tag').remove();
    updateLocationCount();
});

function updateLocationCount() {
    $('.location-count').text($('.location-tag').length + ' Added');
}

// ═══════════════════════════════════════════════
// SOCIAL LINKS
// ═══════════════════════════════════════════════
const socialIcons = {
    Instagram: 'fa-brands fa-instagram', Telegram: 'fa-brands fa-telegram',
    Facebook:  'fa-brands fa-facebook-f', Twitter: 'fa-brands fa-x-twitter',
    YouTube:   'fa-brands fa-youtube',   Snapchat: 'fa-brands fa-snapchat',
    Discord:   'fa-brands fa-discord',   WhatsApp: 'fa-brands fa-whatsapp',
    Website:   'fa-solid fa-globe'
};

$('#addSocialBtn').click(function () {
    let options = Object.keys(socialIcons).map(k => `<option value="${k}">${k}</option>`).join('');
    $('#socialLinksWrapper').append(`
    <div class="social-card">
        <div class="row align-items-center g-3">
            <div class="col-md-3">
                <select class="form-select social-platform">
                    <option value="">Select Platform</option>${options}
                </select>
            </div>
            <div class="col-md-1">
                <div class="social-icon"><i class="fa-solid fa-link"></i></div>
            </div>
            <div class="col-md-7">
                <input type="text" class="form-control social-link" placeholder="Paste profile link here">
            </div>
            <div class="col-md-1 d-flex justify-content-end">
                <button type="button" class="remove-social"><i class="fa-solid fa-trash"></i></button>
            </div>
        </div>
    </div>`);
});

$(document).on('change', '.social-platform', function () {
    let icon = socialIcons[$(this).val()] || 'fa-solid fa-link';
    $(this).closest('.social-card').find('.social-icon i').attr('class', icon);
});

$(document).on('click', '.remove-social', function () {
    $(this).closest('.social-card').remove();
});

// ═══════════════════════════════════════════════
// SAVE CHANGES — entry point (no OTP step for admin)
// ═══════════════════════════════════════════════
$('#updateAdBtn').on('click', function () {

    if (!$('#adTitle').val().trim()) {
        Swal.fire({ icon: 'error', title: 'Title required', confirmButtonColor: '#1B1D24' }); return;
    }
    if (!$('#category_id').val()) {
        Swal.fire({ icon: 'error', title: 'Select category', confirmButtonColor: '#1B1D24' }); return;
    }
    if (!$('#subcategory_id').val()) {
        Swal.fire({ icon: 'error', title: 'Select sub-category', confirmButtonColor: '#1B1D24' }); return;
    }
    let phoneNum = $('#phone_number').val().trim();
    if (!phoneNum) {
        Swal.fire({ icon: 'error', title: 'Enter phone number', confirmButtonColor: '#1B1D24' }); return;
    }

    if (typeof window.validateExtraFields === 'function' && !window.validateExtraFields()) {
        Swal.fire({ icon: 'error', title: 'Please fill all required fields', confirmButtonColor: '#1B1D24' });
        return;
    }

    doUpdateAd();
});

// ═══════════════════════════════════════════════
// ACTUAL UPDATE AJAX
// ═══════════════════════════════════════════════
function doUpdateAd() {
    let formData = new FormData();

    formData.append('title',        $('#adTitle').val());
    formData.append('description',  descriptionEditor ? descriptionEditor.getData() : '');
    formData.append('category_id',  $('#category_id').val());
    formData.append('subcategory_id', $('#subcategory_id').val());
    formData.append('phone_number', '+91' + $('#phone_number').val().trim());

    if ($('#waToggle').is(':checked')) {
        formData.append('whatsapp_number', '+91' + $('#phone_number').val().trim());
    } else {
        formData.append('whatsapp_number', '');
    }

    if ($('#tgToggle').is(':checked')) {
        formData.append('telegram_number', '+91' + $('#phone_number').val().trim());
    } else {
        formData.append('telegram_number', '');
    }

    metaKeywords.forEach(k => formData.append('meta_keywords[]', k));

    $('.location-tag').each(function () {
        formData.append('locations[]', $(this).data('location'));
    });

    $('.social-card').each(function (i) {
        formData.append(`social_links[${i}][platform]`, $(this).find('.social-platform').val());
        formData.append(`social_links[${i}][link]`,     $(this).find('.social-link').val());
    });

    // NOTE: field name is new_images[] to match AdsController@update
    newImages.forEach(f => formData.append('new_images[]', f));

    removedOldImages.forEach(img => formData.append('removed_images[]', img));

    if (typeof window.appendExtraFields === 'function') {
        window.appendExtraFields(formData);
    }

    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

    $('#updateAdBtn')
        .html('<i class="fa-solid fa-spinner fa-spin me-2"></i>Saving...')
        .prop('disabled', true);

    $.ajax({
        url: '/admin/ads/update/' + $('#edit_ad_id').val(),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function (res) {
            $('#updateAdBtn')
                .html('<i class="fa-solid fa-floppy-disk me-2"></i>Save Changes')
                .prop('disabled', false);

            if (res.status) {
                Swal.fire({
                    icon: 'success',
                    title: 'Ad Updated!',
                    text: res.message,
                    confirmButtonColor: '#1B1D24',
                    confirmButtonText: 'Back to list'
                }).then(function () {
                    window.location.href = '{{ route("admin.ads.index") }}';
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Oops...', text: res.message, confirmButtonColor: '#1B1D24' });
            }
        },
        error: function (xhr) {
            $('#updateAdBtn')
                .html('<i class="fa-solid fa-floppy-disk me-2"></i>Save Changes')
                .prop('disabled', false);
            let msg = 'Something went wrong';
            if (xhr.responseJSON) {
                if (xhr.responseJSON.message) msg = xhr.responseJSON.message;
                if (xhr.responseJSON.errors)  msg = Object.values(xhr.responseJSON.errors).map(e => e[0]).join('\n');
            }
            Swal.fire({ icon: 'error', title: 'Oops...', text: msg, confirmButtonColor: '#1B1D24' });
        }
    });
}

// ═══════════════════════════════════════════════
// EXTRA DYNAMIC FIELDS — load / render / append / validate
// (identical pattern to the user-side edit page)
// ═══════════════════════════════════════════════
window.loadExtraFields = function (subId, existingValues) {
    if (!subId) return;
    existingValues = existingValues || {};

    $.get('/admin/category-forms/' + subId + '/fields', function (res) {
        var fields = res.fields || [];
        if (!fields.length) {
            $('#extraFieldsSection').hide();
            $('#extraFieldsWrapper').empty();
            return;
        }

        var html = '';
        fields.forEach(function (field) {
            html += renderField(field, existingValues[field.id] ?? null);
        });

        $('#extraFieldsWrapper').html(html);
        $('#extraFieldsSection').show();
    });
};

function renderField(field, savedValue) {
    var label = field.label
        + (field.is_required
            ? ' <span style="color:var(--critical)">*</span>'
            : '');

    var input = buildInput(field, savedValue);

    return `
    <div class="mb-3 extra-field-wrap" data-field-id="${field.id}">
        <label class="form-label">${label}</label>
        ${input}
    </div>`;
}

function buildInput(field, savedValue) {
    var name     = 'extra_fields[' + field.id + ']';
    var ph       = field.placeholder || '';
    var req      = field.is_required ? 'required' : '';
    var options  = field.options || [];
    var val      = savedValue !== null && savedValue !== undefined ? savedValue : '';

    switch (field.type) {

        case 'text':
        case 'phone':
        case 'email':
        case 'url':
        case 'number':
        case 'date':
            return `<input
                type="${field.type === 'phone' ? 'tel' : (field.type === 'number' ? 'number' : (field.type === 'date' ? 'date' : (field.type === 'email' ? 'email' : (field.type === 'url' ? 'url' : 'text'))))}"
                class="form-control extra-field-input"
                name="${name}"
                placeholder="${ph}"
                value="${escHtml(val)}"
                ${req}>`;

        case 'textarea':
            return `<textarea
                class="form-control extra-field-input"
                name="${name}"
                rows="3"
                placeholder="${ph}"
                ${req}>${escHtml(val)}</textarea>`;

        case 'select': {
            var opts = '<option value="">Choose an option</option>';
            options.forEach(function (o) {
                var sel = (val === o) ? 'selected' : '';
                opts += `<option value="${escHtml(o)}" ${sel}>${escHtml(o)}</option>`;
            });
            return `<select class="form-select extra-field-input" name="${name}" ${req}>${opts}</select>`;
        }

        case 'multiselect': {
            var savedArr = Array.isArray(val) ? val : (val ? [val] : []);
            var checkboxes = options.map(function (o) {
                var checked = savedArr.includes(o) ? 'checked' : '';
                return `
                <div class="form-check" style="margin-bottom:6px;">
                    <input class="form-check-input extra-field-input"
                           type="checkbox"
                           name="extra_fields[${field.id}][]"
                           value="${escHtml(o)}"
                           id="ms_${field.id}_${escHtml(o)}"
                           ${checked}>
                    <label class="form-check-label" for="ms_${field.id}_${escHtml(o)}" style="font-size:13.5px; color:var(--ink-soft);">
                        ${escHtml(o)}
                    </label>
                </div>`;
            }).join('');
            return `<div class="extra-checkbox-group">${checkboxes}</div>`;
        }

        case 'radio': {
            var radios = options.map(function (o) {
                var checked = (val === o) ? 'checked' : '';
                return `
                <label class="contact-method-card ${checked ? 'selected' : ''} extra-radio-card"
                       style="min-width:auto; flex:0 0 auto; padding:10px 18px; display:inline-flex; align-items:center; gap:8px; border:1px solid var(--border); border-radius:8px; cursor:pointer;">
                    <input type="radio"
                           name="${name}"
                           value="${escHtml(o)}"
                           class="extra-field-input extra-radio-input"
                           ${checked} ${req}>
                    <span class="radio-dot"></span>
                    ${escHtml(o)}
                </label>`;
            }).join('');
            return `<div class="contact-method-group" style="display:flex; gap:10px; flex-wrap:wrap;">${radios}</div>`;
        }

        case 'checkbox': {
            var checked = (val == '1' || val === true || val === 'true') ? 'checked' : '';
            return `
            <div class="form-check" style="margin-top:4px;">
                <input class="form-check-input extra-field-input"
                       type="checkbox"
                       name="${name}"
                       value="1"
                       id="chk_${field.id}"
                       ${checked}>
                <label class="form-check-label" for="chk_${field.id}" style="font-size:13.5px;color:var(--ink-soft);">
                    ${field.placeholder || 'Yes'}
                </label>
            </div>`;
        }

        case 'file': {
            var currentFileNote = val
                ? `<div class="char-count" style="text-align:left;margin-top:4px;">Current file: <strong>${escHtml(val)}</strong> — choose a new file only if you want to replace it.</div>`
                : '';
            return `<input
                type="file"
                class="form-control extra-field-input"
                name="${name}">
                ${currentFileNote}`;
        }

        default:
            return `<input
                type="text"
                class="form-control extra-field-input"
                name="${name}"
                placeholder="${ph}"
                value="${escHtml(val)}"
                ${req}>`;
    }
}

$(document).on('change', '.extra-radio-input', function () {
    var $group = $(this).closest('.contact-method-group');
    $group.find('.extra-radio-card').removeClass('selected');
    $(this).closest('.extra-radio-card').addClass('selected');
});

function escHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

window.appendExtraFields = function (formData) {
    $('.extra-field-wrap').find('.extra-field-input').each(function () {
        var type = this.type;

        if (type === 'checkbox' || type === 'radio') {
            if (this.checked) {
                formData.append(this.name, this.value);
            }
        } else if (type === 'file') {
            if (this.files && this.files.length) {
                formData.append(this.name, this.files[0]);
            }
        } else {
            formData.append(this.name, this.value);
        }
    });
};

$(document).on('input change', '.extra-field-input', function () {
    $(this).removeClass('is-invalid');
});

window.validateExtraFields = function () {
    var valid = true;

    $('.extra-field-wrap').each(function () {
        var $wrap = $(this);

        var $radios = $wrap.find('input[type="radio"][required]');
        if ($radios.length && !$radios.is(':checked')) {
            $radios.closest('.contact-method-group').css('outline', '2px solid var(--critical)');
            valid = false;
        }

        $wrap.find('.extra-field-input[required]')
            .not('input[type="radio"]')
            .not('input[type="checkbox"]')
            .not('input[type="file"]')
            .each(function () {
                if (!$(this).val() || !$(this).val().trim()) {
                    $(this).addClass('is-invalid');
                    valid = false;
                }
            });

        var $file = $wrap.find('input[type="file"][required]');
        if ($file.length) {
            var hasNewFile = $file[0].files && $file[0].files.length;
            var hasOldFile = $wrap.find('.char-count strong').length > 0;
            if (!hasNewFile && !hasOldFile) {
                $file.addClass('is-invalid');
                valid = false;
            }
        }
    });

    return valid;
};

// ── INITIAL LOAD ──
let subId = $('#subcategory_id').val();
if (subId) {
    window.loadExtraFields(subId, initialFieldValues);
}

})();
</script>

@endsection
