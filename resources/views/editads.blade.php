<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Ad</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<link rel="icon" type="image/png" href="{{ asset('img/favicon.jpeg') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
:root {
    --pink: #ff2e88;
    --pink-light: #fff0f7;
    --pink-gradient: linear-gradient(45deg, #ff2e88, #ff66b2);
    --radius-card: 20px;
    --radius-input: 14px;
    --shadow-card: 0 8px 28px rgba(0,0,0,0.07);
}

* { box-sizing: border-box; }

body {
    font-family: 'Montserrat', sans-serif;
    background: #f7f8fc;
    color: #1a1a2e;
}

.create-navbar {
    background: #fff;
    box-shadow: 0 2px 16px rgba(0,0,0,0.06);
    padding: 14px 0;
    position: sticky;
    top: 0;
    z-index: 100;
}

.back-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    transition: .25s;
}

.back-arrow {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: var(--pink-gradient);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    box-shadow: 0 6px 18px rgba(255,46,136,.28);
    transition: .25s;
    flex-shrink: 0;
}

.back-btn:hover { transform: translateX(-3px); }
.back-btn:hover .back-arrow { transform: scale(1.08); }
.back-btn strong { color: #111; font-size: 15px; }

.page-wrapper {
    max-width: 820px;
    margin: 0 auto;
    padding: 28px 16px 60px;
}

.section-card {
    background: #fff;
    border-radius: var(--radius-card);
    padding: 24px 24px 20px;
    margin-bottom: 18px;
    box-shadow: var(--shadow-card);
}

.section-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--pink);
    text-transform: uppercase;
    letter-spacing: .08em;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.contact-method-group {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 22px;
}

.section-title i { font-size: 15px; }

.page-header { margin-bottom: 24px; }

.page-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 26px;
    margin-bottom: 4px;
    color: #111;
}

.page-header p { color: #888; font-size: 14px; margin: 0; }

.form-label {
    font-size: 13px;
    font-weight: 600;
    color: #444;
    margin-bottom: 8px;
}

.form-control, .form-select {
    border-radius: var(--radius-input);
    border: 1.5px solid #e8e8f0;
    min-height: 46px;
    padding: 10px 14px;
    font-size: 14px;
    background: #fafafa;
    transition: .2s;
    box-shadow: none !important;
}

.form-control:focus, .form-select:focus {
    border-color: var(--pink);
    background: #fff;
    box-shadow: 0 0 0 3px rgba(255,46,136,.1) !important;
}

.char-count {
    font-size: 12px;
    color: #aaa;
    text-align: right;
    margin-top: 4px;
}

/* ── PHONE INPUT ── */
.phone-input-wrap {
    display: flex;
    align-items: center;
    border: 1.5px solid #e8e8f0;
    border-radius: var(--radius-input);
    background: #fafafa;
    overflow: hidden;
    transition: .2s;
    min-height: 46px;
}

.phone-input-wrap:focus-within {
    border-color: var(--pink);
    background: #fff;
    box-shadow: 0 0 0 3px rgba(255,46,136,.1);
}

.phone-flag-prefix {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 0 12px;
    border-right: 1.5px solid #e8e8f0;
    height: 100%;
    font-size: 14px;
    color: #444;
    font-weight: 500;
    white-space: nowrap;
    flex-shrink: 0;
}

.phone-flag-prefix img { width: 22px; height: 16px; border-radius: 3px; }

.phone-input-wrap input[type="text"] {
    border: none !important;
    background: transparent !important;
    box-shadow: none !important;
    padding: 10px 14px;
    flex: 1;
    min-width: 0;
    font-size: 14px;
}

/* ── MESSENGER TOGGLES ── */
.messenger-toggles {
    display: flex;
    gap: 20px;
    margin-top: 12px;
    flex-wrap: wrap;
}

.messenger-toggle-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    color: #555;
    font-weight: 500;
}

.messenger-icon {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}

.messenger-icon.wa  { background: #e8f9ef; color: #25d366; }
.messenger-icon.tg  { background: #e8f2ff; color: #229ed9; }

/* iOS-style toggle */
.toggle-switch {
    position: relative;
    width: 44px;
    height: 24px;
    flex-shrink: 0;
}

.toggle-switch input { opacity: 0; width: 0; height: 0; position: absolute; }

.toggle-track {
    position: absolute;
    inset: 0;
    background: #ddd;
    border-radius: 50px;
    cursor: pointer;
    transition: .25s;
}

.toggle-track::after {
    content: '';
    position: absolute;
    left: 3px;
    top: 3px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #fff;
    transition: .25s;
    box-shadow: 0 1px 3px rgba(0,0,0,.2);
}

.toggle-switch input:checked + .toggle-track { background: var(--pink); }
.toggle-switch input:checked + .toggle-track::after { left: 23px; }

/* ── OTP MODAL STEPS ── */
.otp-steps {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 20px;
}

.otp-step-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #e0e0e0;
    transition: .2s;
}

.otp-step-dot.active { background: var(--pink); width: 24px; border-radius: 50px; }
.otp-step-dot.done   { background: #25d366; }

/* ── IMAGE UPLOAD ── */
#imageUploadWrapper {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    align-items: flex-start;
}

.add-img-btn {
    width: 120px;
    height: 120px;
    border-radius: 18px;
    border: 2px dashed var(--pink);
    background: var(--pink-light);
    color: var(--pink);
    font-size: 13px;
    font-weight: 600;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    cursor: pointer;
    transition: .25s;
}

.add-img-btn i { font-size: 26px; }

.add-img-btn:hover {
    background: var(--pink);
    color: #fff;
    border-color: var(--pink);
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(255,46,136,.25);
}

.image-preview-card {
    width: 120px;
    height: 120px;
    border-radius: 18px;
    overflow: hidden;
    position: relative;
    background: #f0f0f5;
    box-shadow: 0 4px 14px rgba(0,0,0,.08);
    transition: .25s;
}

.image-preview-card:hover { transform: translateY(-3px); }

.image-preview-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.image-preview-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,.6), transparent);
    opacity: 0;
    transition: .2s;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    padding: 10px;
}

.image-preview-card:hover .image-preview-overlay { opacity: 1; }

.remove-image-btn {
    width: 34px;
    height: 34px;
    border: none;
    border-radius: 50%;
    background: #fff;
    color: var(--pink);
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: .2s;
    box-shadow: 0 3px 10px rgba(0,0,0,.15);
}

.remove-image-btn:hover { background: var(--pink); color: #fff; }

/* ── LOCATION ── */
.location-box {
    background: #fafafa;
    border: 1.5px solid #e8e8f0;
    border-radius: var(--radius-card);
    padding: 18px;
}

.selected-location-area {
    background: #fff;
    border-radius: 16px;
    padding: 16px;
    border: 1.5px dashed #ffc6dd;
    margin-top: 14px;
}

.location-tag {
    background: var(--pink-gradient);
    color: #fff;
    padding: 8px 14px;
    border-radius: 50px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    animation: fadeIn .25s ease;
}

.location-tag i { cursor: pointer; transition: .2s; }
.location-tag i:hover { transform: rotate(90deg); }

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(4px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ── SOCIAL ── */
.social-card {
    background: #fafafa;
    border: 1.5px solid #e8e8f0;
    border-radius: 16px;
    padding: 16px;
    margin-bottom: 12px;
    transition: .2s;
}

.social-card:hover { border-color: var(--pink); }

.social-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: var(--pink-light);
    color: var(--pink);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.remove-social {
    width: 38px;
    height: 38px;
    border: none;
    border-radius: 10px;
    background: #fff0f7;
    color: var(--pink);
    transition: .2s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.remove-social:hover { background: var(--pink); color: #fff; }

/* ── BUTTONS ── */
.btn-pink {
    background: var(--pink-gradient);
    color: #fff;
    border: none;
    border-radius: 50px;
    padding: 11px 26px;
    font-weight: 600;
    font-size: 14px;
    transition: .25s;
}

.btn-pink:hover {
    color: #fff;
    box-shadow: 0 6px 20px rgba(255,46,136,.4);
    transform: translateY(-1px);
}

.btn-pink:disabled { opacity: .7; transform: none; }

.btn-outline-pink {
    background: transparent;
    color: var(--pink);
    border: 1.5px solid var(--pink);
    border-radius: 50px;
    padding: 10px 24px;
    font-weight: 600;
    font-size: 14px;
    transition: .2s;
}

.btn-outline-pink:hover { background: var(--pink-light); color: var(--pink); }

/* ── PHONE BADGE ── */
.phone-verified-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #e6f9f0;
    color: #1a9e5c;
    border-radius: 50px;
    padding: 6px 14px;
    font-size: 13px;
    font-weight: 600;
}

.phone-changed-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fff3e0;
    color: #e65c00;
    border-radius: 50px;
    padding: 6px 14px;
    font-size: 13px;
    font-weight: 600;
}

/* ── SUBMIT ROW ── */
.submit-row {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 6px;
}

/* ── META KEYWORD INPUT ── */
#metaKeywordWrapper .badge-kw {
    background: #1a1a2e;
    color: #fff;
    padding: 7px 14px;
    border-radius: 50px;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

@media (max-width: 768px) {
    .section-card { padding: 18px 16px; }
    .page-wrapper { padding: 20px 12px 50px; }
    .add-img-btn, .image-preview-card { width: 100px; height: 100px; border-radius: 14px; }
    .submit-row { flex-direction: column-reverse; }
    .submit-row .btn { width: 100%; text-align: center; }
}
.contact-method-card {
    flex: 1;
    min-width: 140px;
    border: 1.5px solid #e8e8f0;
    border-radius: 14px;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    transition: .2s;
    background: #fafafa;
    font-size: 14px;
    font-weight: 500;
    color: #444;
    user-select: none;
}
.contact-method-card input[type="radio"] { display: none; }

.contact-method-card .radio-dot {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 2px solid #ccc;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: .2s;
}

.contact-method-card .radio-dot::after {
    content: '';
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #fff;
    opacity: 0;
    transition: .2s;
}

.contact-method-card.selected {
    border-color: var(--pink);
    background: var(--pink-light);
    color: var(--pink);
}

.contact-method-card.selected .radio-dot {
    border-color: var(--pink);
    background: var(--pink);
}

.contact-method-card.selected .radio-dot::after { opacity: 1; }

</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="create-navbar">
    <div class="container">
        <a href="javascript:history.back()" class="back-btn">
            <span class="back-arrow"><i class="bi bi-arrow-left"></i></span>
            <div>
                <small class="text-muted d-block" style="font-size:12px;">Go Back</small>
                <strong>Previous Page</strong>
            </div>
        </a>
    </div>
</nav>

<div class="page-wrapper">

    <!-- PAGE HEADER -->
    <div class="page-header">
        <h2>Edit Ad</h2>
        <p>Update your advertisement details below</p>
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

        <input type="file" id="hiddenImageInput" accept="image/*" hidden>
        <div class="char-count mt-2" id="imageCountLabel">{{ count($ad->images ?? []) }} / 5 photos</div>
    </div>

    <!-- ② BASIC INFO -->
    <div class="section-card">
        <div class="section-title"><i class="fa-solid fa-pen-to-square"></i> Basic Info</div>

        <div class="mb-3">
            <label class="form-label">Ad Heading <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="adTitle" maxlength="60"
                   placeholder="Enter a clear, descriptive heading"
                   value="{{ $ad->title }}">
            <div class="char-count"><span id="titleCount">{{ strlen($ad->title) }}</span> / 60</div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Category <span class="text-danger">*</span></label>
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
                <label class="form-label">Sub Category <span class="text-danger">*</span></label>
                <select class="form-select" id="subcategory_id">
                    <option value="">Choose Sub Category</option>
                    @foreach($ad->category->subcategories as $sub)
                        <option value="{{ $sub->id }}" {{ $ad->subcategory_id == $sub->id ? 'selected' : '' }}>
                            {{ $sub->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-3">
            <label class="form-label">Description <span class="text-danger">*</span></label>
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
                        <div class="badge bg-dark p-2" style="font-size:13px;border-radius:50px;"
                             data-keyword="{{ $keyword }}">
                            {{ $keyword }}
                            <span class="ms-2 removeMetaKeyword" style="cursor:pointer;">×</span>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <!-- ③ CONTACT INFO -->
    <div class="section-card">
        <div class="section-title"><i class="fa-solid fa-address-card"></i> Contact Info</div>

        <!-- PHONE NUMBER -->
        <div id="phoneRow">
            <label class="form-label"><i class="fa-solid fa-phone" style="font-size:12px;"></i> Phone Number <span class="text-danger">*</span></label>

            <div class="phone-input-wrap">
                <div class="phone-flag-prefix">
                    <img src="https://flagcdn.com/w40/in.png" alt="IN">
                    <span>+91</span>
                    <i class="fa-solid fa-chevron-down" style="font-size:10px;color:#aaa;"></i>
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
                        <input type="checkbox" id="tgToggle" {{ !empty($ad->telegram_number) ? 'checked' : '' }}>
                        <span class="toggle-track"></span>
                    </label>
                </div>
            </div>

            <!-- Phone change status badge -->
            <div class="d-flex align-items-center gap-2 mt-3 flex-wrap">
                <span id="phoneStatusBadge" class="phone-verified-badge">
                    <i class="fa-solid fa-circle-check"></i> Verified
                </span>
            </div>
        </div>
    </div>

    <!-- ⑦ EXTRA FIELDS — category/subcategory-based -->
    <div class="section-card" id="extraFieldsSection" style="display:none;">
        <div class="section-title">
            <i class="fa-solid fa-circle-info"></i>
            Need More Information
        </div>
        <p style="font-size:13px; color:#888; margin-top:-8px; margin-bottom:20px;">
            Please fill in the additional details for this category.
        </p>
        <div id="extraFieldsWrapper">
            <!-- JS se dynamically inject hoga, existing values ke saath pre-filled -->
        </div>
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
                    <button type="button" class="btn btn-pink w-100 add-location-btn" style="border-radius:12px;">
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="selected-location-area">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <small class="fw-semibold text-muted">Selected Locations</small>
                <small class="location-count text-danger fw-semibold">{{ count($selectedLocations ?? []) }} Added</small>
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
            <button type="button" class="btn btn-pink btn-sm" id="addSocialBtn" style="border-radius:10px; padding:8px 16px;">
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
                                       placeholder="Paste your profile link here">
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
            <button class="btn btn-outline-pink" onclick="window.location='/dashboard'">
                Cancel
            </button>
            <button class="btn btn-pink px-5" id="updateAdBtn">
                <i class="fa-solid fa-floppy-disk me-2"></i> Save Changes
            </button>
        </div>
    </div>

</div><!-- end page-wrapper -->

{{-- Hidden: store original phone & ad id --}}
<input type="hidden" id="originalPhone"
       value="{{ preg_replace('/^\+91/', '', $ad->phone_number ?? '') }}">
<input type="hidden" id="edit_ad_id" value="{{ $ad->id }}">

{{-- ══════════════════════════════════════════
     OTP VERIFY MODAL  (only shown when phone changes)
══════════════════════════════════════════ --}}
<div class="modal fade" id="verifyModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h5 class="mb-1" style="font-family:'Playfair Display',serif;">Phone Verification</h5>
                        <small class="text-muted">Verify your new number before saving</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" id="verifyModalClose"></button>
                </div>

                <div class="otp-steps">
                    <div class="otp-step-dot active" id="vDot1"></div>
                    <div class="otp-step-dot" id="vDot2"></div>
                </div>

                {{-- Step 1: confirm new number --}}
                <div id="vStep1">
                    <div class="mb-3">
                        <label class="form-label">New Phone Number</label>
                        <div class="phone-input-wrap">
                            <div class="phone-flag-prefix">
                                <img src="https://flagcdn.com/w40/in.png" alt="IN">
                                <span>+91</span>
                            </div>
                            <input type="text" id="vPhoneInput" placeholder="Enter new number" readonly>
                        </div>
                    </div>
                    <button class="btn btn-pink w-100" id="vSendOtpBtn">
                        <i class="fa-solid fa-paper-plane me-2"></i>Send OTP
                    </button>
                </div>

                {{-- Step 2: enter OTP --}}
                <div id="vStep2" style="display:none;">
                    <div class="mb-3">
                        <label class="form-label">Enter OTP <small class="text-muted fw-normal" id="vOtpHint"></small></label>
                        <input type="text" class="form-control text-center"
                               id="vOtpInput" placeholder="• • • • • •"
                               style="font-size:22px;letter-spacing:8px;font-weight:600;">
                    </div>
                    <button class="btn btn-pink w-100 mb-2" id="vVerifyBtn">
                        <i class="fa-solid fa-check me-2"></i>Verify &amp; Save
                    </button>
                    <div class="text-center">
                        <button class="btn btn-sm btn-outline-pink" id="vResendBtn">
                            <i class="fa-solid fa-rotate-right me-1"></i>Resend OTP
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ═══════════════════════════════════════════════
// STATE
// ═══════════════════════════════════════════════
let newImages        = [];          // newly selected File objects
let removedOldImages = [];          // filenames of old images removed
let metaKeywords     = [];
let phoneVerified    = false;       // true once OTP verified (or phone unchanged)
let pendingSubmit    = false;       // flag: submit after OTP completes
let descriptionEditor;
// Existing keywords from blade
@if(!empty($ad->meta_keywords))
    @foreach($ad->meta_keywords as $kw)
        metaKeywords.push("{{ $kw }}");
    @endforeach
@endif

const originalPhone = $('#originalPhone').val().trim();

// ── Extra dynamic fields: original subcategory + already-saved values ──
// initialFieldValues comes from AdsFieldValue rows for this ad, passed by
// the controller as {field_id: value}. See note below the code for the
// small editAds() controller tweak needed to populate this.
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
        <div class="badge bg-dark p-2" style="font-size:13px;border-radius:50px;">
            ${item}
            <span class="ms-2 removeMetaKeyword" data-index="${index}" style="cursor:pointer;">×</span>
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
        Swal.fire({ icon: 'warning', title: 'Max 5 photos allowed', confirmButtonColor: '#ff2e88' });
        return;
    }
    $('#hiddenImageInput').click();
});

$('#hiddenImageInput').change(function (e) {
    let files = Array.from(e.target.files);
    if (getTotalImageCount() + files.length > 5) {
        Swal.fire({ icon: 'warning', title: 'Only 5 photos allowed', confirmButtonColor: '#ff2e88' });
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

    // If it's an old (server) image, track it for removal
    let oldImg = card.data('old-image');
    if (oldImg) {
        removedOldImages.push(oldImg);
    }

    // If it's a newly uploaded image, remove from array
    let newIdx = card.data('new-index');
    if (typeof newIdx !== 'undefined') {
        newImages.splice(newIdx, 1);
        // Re-index remaining new-image cards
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

    // Category badalne par purani extra fields hata do —
    // naya form tab load hoga jab user nayi subcategory chunega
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
// SUBCATEGORY → EXTRA FIELDS (dynamic form)
// Form-builder subcategory ke against banta hai,
// isliye trigger yahi hona chahiye — category par nahi.
// Agar user wahi original subcategory par wapas aata hai,
// to uski already-saved values pre-fill ho jaati hain;
// kisi bhi doosri subcategory ke liye form khaali khulta hai.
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
        Swal.fire({ icon: 'error', title: 'Please select state and city', confirmButtonColor: '#ff2e88' });
        return;
    }
    let stateName   = $('#stateSelect option:selected').text().trim();
    let countryName = $('#countrySelect option:selected').text().trim();
    let location    = city + ', ' + stateName + ', ' + countryName;
    let exists      = false;
    $('.location-tag').each(function () { if ($(this).data('location') == location) exists = true; });
    if (exists) {
        Swal.fire({ icon: 'error', title: 'Location already added', confirmButtonColor: '#ff2e88' });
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
                <input type="text" class="form-control social-link" placeholder="Paste your profile link here">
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
// PHONE NUMBER CHANGE DETECTION
// ═══════════════════════════════════════════════
$('#phone_number').on('input', function () {
    let current = $(this).val().trim();
    if (current !== originalPhone) {
        // Phone changed — mark as unverified
        phoneVerified = false;
        $('#phoneStatusBadge')
            .removeClass('phone-verified-badge')
            .addClass('phone-changed-badge')
            .html('<i class="fa-solid fa-triangle-exclamation"></i> Changed — verify to save');
    } else {
        // Back to original — no OTP needed
        phoneVerified = true;
        $('#phoneStatusBadge')
            .removeClass('phone-changed-badge')
            .addClass('phone-verified-badge')
            .html('<i class="fa-solid fa-circle-check"></i> Verified');
    }
});

// On page load: phone matches original → already verified
phoneVerified = true;

// ═══════════════════════════════════════════════
// OTP MODAL — open
// ═══════════════════════════════════════════════
function openVerifyModal(number) {
    $('#vPhoneInput').val(number);
    $('#vOtpHint').text('will be sent to +91' + number);

    // Reset steps
    $('#vStep1').show();
    $('#vStep2').hide();
    $('#vOtpInput').val('');
    $('#vDot1').addClass('active').removeClass('done');
    $('#vDot2').removeClass('active done');

    // Prevent dismissing via close button mid-flow — allow if user wants to edit number
    $('#verifyModalClose').show();

    $('#verifyModal').modal('show');
}

// ═══════════════════════════════════════════════
// SEND OTP
// ═══════════════════════════════════════════════
$('#vSendOtpBtn').on('click', function () {
    let num = $('#vPhoneInput').val().trim();
    if (!num) {
        Swal.fire({ icon: 'error', title: 'Enter a number', confirmButtonColor: '#ff2e88' });
        return;
    }

    $(this).html('<i class="fa-solid fa-spinner fa-spin me-2"></i>Sending...').prop('disabled', true);

    $.ajax({
        url: '/send-phone-otp-profile',
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content'), phone: num },
        success: function (res) {
            $('#vSendOtpBtn').html('<i class="fa-solid fa-paper-plane me-2"></i>Send OTP').prop('disabled', false);
            if (res.status) {
                $('#vStep1').slideUp(200, function () { $('#vStep2').slideDown(200); });
                $('#vDot1').removeClass('active').addClass('done');
                $('#vDot2').addClass('active');
            } else {
                Swal.fire({ icon: 'error', text: res.message, confirmButtonColor: '#ff2e88' });
            }
        },
        error: function () {
            $('#vSendOtpBtn').html('<i class="fa-solid fa-paper-plane me-2"></i>Send OTP').prop('disabled', false);
            Swal.fire({ icon: 'error', text: 'Something went wrong', confirmButtonColor: '#ff2e88' });
        }
    });
});

// ═══════════════════════════════════════════════
// VERIFY OTP
// ═══════════════════════════════════════════════
$('#vVerifyBtn').on('click', function () {
    let num = $('#vPhoneInput').val().trim();
    let otp = $('#vOtpInput').val().trim();
    if (!otp) {
        Swal.fire({ icon: 'error', title: 'Enter OTP', confirmButtonColor: '#ff2e88' });
        return;
    }

    $(this).html('<i class="fa-solid fa-spinner fa-spin me-2"></i>Verifying...').prop('disabled', true);

    $.ajax({
        url: '/verify-phone-otp-profile',
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content'), phone: num, otp: otp },
        success: function (res) {
            $('#vVerifyBtn').html('<i class="fa-solid fa-check me-2"></i>Verify & Save').prop('disabled', false);
            if (res.status) {
                $('#vDot2').removeClass('active').addClass('done');
                phoneVerified = true;

                // Update the displayed phone & badge
                $('#phone_number').val(num);
                $('#phoneStatusBadge')
                    .removeClass('phone-changed-badge')
                    .addClass('phone-verified-badge')
                    .html('<i class="fa-solid fa-circle-check"></i> Verified');

                $('#verifyModal').modal('hide');

                // Proceed with the actual update
                doUpdateAd();
            } else {
                Swal.fire({ icon: 'error', text: res.message, confirmButtonColor: '#ff2e88' });
            }
        },
        error: function () {
            $('#vVerifyBtn').html('<i class="fa-solid fa-check me-2"></i>Verify & Save').prop('disabled', false);
            Swal.fire({ icon: 'error', text: 'OTP verification failed', confirmButtonColor: '#ff2e88' });
        }
    });
});

// Resend → back to step 1
$('#vResendBtn').on('click', function () {
    $('#vStep2').hide();
    $('#vStep1').show();
    $('#vDot1').addClass('active').removeClass('done');
    $('#vDot2').removeClass('active done');
});

// ═══════════════════════════════════════════════
// SAVE CHANGES BUTTON — entry point
// ═══════════════════════════════════════════════
$('#updateAdBtn').on('click', function () {

    // ── Basic validation ──
    if (!$('#adTitle').val().trim()) {
        Swal.fire({ icon: 'error', title: 'Title required', confirmButtonColor: '#ff2e88' }); return;
    }
    if (!$('#category_id').val()) {
        Swal.fire({ icon: 'error', title: 'Select category', confirmButtonColor: '#ff2e88' }); return;
    }
    if (!$('#subcategory_id').val()) {
        Swal.fire({ icon: 'error', title: 'Select sub-category', confirmButtonColor: '#ff2e88' }); return;
    }
    let phoneNum = $('#phone_number').val().trim();
    if (!phoneNum) {
        Swal.fire({ icon: 'error', title: 'Enter phone number', confirmButtonColor: '#ff2e88' }); return;
    }

    // ── Extra dynamic fields validation ──
    if (typeof window.validateExtraFields === 'function' && !window.validateExtraFields()) {
        Swal.fire({ icon: 'error', title: 'Please fill all required fields', confirmButtonColor: '#ff2e88' });
        return;
    }

    // ── If phone changed, verify first ──
    if (!phoneVerified) {
        openVerifyModal(phoneNum);
        return;
    }

    // ── All good → update ──
    doUpdateAd();
});

// ═══════════════════════════════════════════════
// ACTUAL UPDATE AJAX
// ═══════════════════════════════════════════════
function doUpdateAd() {
    let formData = new FormData();

    formData.append('ad_id',        $('#edit_ad_id').val());
    formData.append('title',        $('#adTitle').val());
    formData.append('description',  descriptionEditor ? descriptionEditor.getData() : '');
    formData.append('category_id',  $('#category_id').val());
    formData.append('subcategory_id', $('#subcategory_id').val());
    formData.append('phone_number', '+91' + $('#phone_number').val().trim());

    // WhatsApp
    if ($('#waToggle').is(':checked')) {
        formData.append('whatsapp_number', '+91' + $('#phone_number').val().trim());
    } else {
        formData.append('whatsapp_number', '');
    }

    // Telegram
    if ($('#tgToggle').is(':checked')) {
        formData.append('telegram_number', '+91' + $('#phone_number').val().trim());
    } else {
        formData.append('telegram_number', '');
    }

    // Meta keywords
    metaKeywords.forEach(k => formData.append('meta_keywords[]', k));

    // Locations
    $('.location-tag').each(function () {
        formData.append('locations[]', $(this).data('location'));
    });

    // Social links
    $('.social-card').each(function (i) {
        formData.append(`social_links[${i}][platform]`, $(this).find('.social-platform').val());
        formData.append(`social_links[${i}][link]`,     $(this).find('.social-link').val());
    });

    // New images
    newImages.forEach(f => formData.append('images[]', f));

    // Removed old images
    removedOldImages.forEach(img => formData.append('removed_images[]', img));

    // Extra dynamic (category/subcategory) fields
    if (typeof window.appendExtraFields === 'function') {
        window.appendExtraFields(formData);
    }

    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

    $('#updateAdBtn')
        .html('<i class="fa-solid fa-spinner fa-spin me-2"></i>Saving...')
        .prop('disabled', true);

    $.ajax({
        url: '/update-ad',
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
                    confirmButtonColor: '#ff2e88',
                    confirmButtonText: 'View My Ads'
                }).then(function () {
                    window.location.href = '/dashboard';
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Oops...', text: res.message, confirmButtonColor: '#ff2e88' });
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
            Swal.fire({ icon: 'error', title: 'Oops...', text: msg, confirmButtonColor: '#ff2e88' });
        }
    });
}

// ═══════════════════════════════════════════════
// EXTRA DYNAMIC FIELDS — load / render / append / validate
// (Same pattern as create page — form-builder saves fields
//  against subcategory_id, so we always load by subcategory.)
// ═══════════════════════════════════════════════
(function () {

    /**
     * @param {number|string} subId  subcategory id
     * @param {object} existingValues — {field_id: value}, used to pre-fill
     */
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

    /**
     * Render a single field card
     */
    function renderField(field, savedValue) {
        var label = field.label
            + (field.is_required
                ? ' <span style="color:var(--pink)">*</span>'
                : '');

        var input = buildInput(field, savedValue);

        return `
        <div class="mb-3 extra-field-wrap" data-field-id="${field.id}">
            <label class="form-label">${label}</label>
            ${input}
        </div>`;
    }

    /**
     * Build the actual <input>/<select>/<textarea> depending on type
     */
    function buildInput(field, savedValue) {
        var name     = 'extra_fields[' + field.id + ']';
        var ph       = field.placeholder || '';
        var req      = field.is_required ? 'required' : '';
        var options  = field.options || [];
        var val      = savedValue !== null && savedValue !== undefined ? savedValue : '';

        switch (field.type) {

            /* ---- simple text-like ---- */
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

            /* ---- textarea ---- */
            case 'textarea':
                return `<textarea
                    class="form-control extra-field-input"
                    name="${name}"
                    rows="3"
                    placeholder="${ph}"
                    ${req}>${escHtml(val)}</textarea>`;

            /* ---- select ---- */
            case 'select': {
                var opts = '<option value="">Choose an option</option>';
                options.forEach(function (o) {
                    var sel = (val === o) ? 'selected' : '';
                    opts += `<option value="${escHtml(o)}" ${sel}>${escHtml(o)}</option>`;
                });
                return `<select class="form-select extra-field-input" name="${name}" ${req}>${opts}</select>`;
            }

            /* ---- multiselect ---- */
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
                        <label class="form-check-label" for="ms_${field.id}_${escHtml(o)}" style="font-size:13.5px; color:#444;">
                            ${escHtml(o)}
                        </label>
                    </div>`;
                }).join('');
                return `<div class="extra-checkbox-group">${checkboxes}</div>`;
            }

            /* ---- radio ---- */
            case 'radio': {
                var radios = options.map(function (o, i) {
                    var checked = (val === o) ? 'checked' : '';
                    return `
                    <label class="contact-method-card ${checked ? 'selected' : ''} extra-radio-card"
                           style="min-width:auto; flex:0 0 auto; padding:10px 18px; display:inline-flex; align-items:center; gap:8px; border:1.5px solid #e8e8f0; border-radius:14px; cursor:pointer;">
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

            /* ---- checkbox (single yes/no) ---- */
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
                    <label class="form-check-label" for="chk_${field.id}" style="font-size:13.5px;color:#444;">
                        ${field.placeholder || 'Yes'}
                    </label>
                </div>`;
            }

            /* ---- file ---- */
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

    /* Radio card selection style */
    $(document).on('change', '.extra-radio-input', function () {
        var $group = $(this).closest('.contact-method-group');
        $group.find('.extra-radio-card').removeClass('selected');
        $(this).closest('.extra-radio-card').addClass('selected');
    });

    /* HTML escape helper */
    function escHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    /* ============================================================
       APPEND EXTRA FIELDS INTO FORMDATA
       Called from doUpdateAd() right before appending _token.
       ============================================================ */
    window.appendExtraFields = function (formData) {
        $('.extra-field-wrap').find('.extra-field-input').each(function () {
            var type = this.type;

            if (type === 'checkbox' || type === 'radio') {
                if (this.checked) {
                    formData.append(this.name, this.value);
                }
            } else if (type === 'file') {
                // Only append if user picked a NEW file — otherwise leave
                // the old saved value untouched on the server
                if (this.files && this.files.length) {
                    formData.append(this.name, this.files[0]);
                }
            } else {
                formData.append(this.name, this.value);
            }
        });
    };

    /* Remove is-invalid styling as soon as user interacts with the field */
    $(document).on('input change', '.extra-field-input', function () {
        $(this).removeClass('is-invalid');
    });

    /* ============================================================
       VALIDATE EXTRA FIELDS — call before submit
       Returns true if all valid
       ============================================================ */
    window.validateExtraFields = function () {
        var valid = true;

        $('.extra-field-wrap').each(function () {
            var $wrap = $(this);

            // Radio group — at least one must be checked
            var $radios = $wrap.find('input[type="radio"][required]');
            if ($radios.length && !$radios.is(':checked')) {
                $radios.closest('.contact-method-group').css('outline', '2px solid var(--pink)');
                valid = false;
            }

            // Text / select / textarea / date / number / email / url / phone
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

            // Required file — in edit mode, a previously saved file counts
            // as satisfying "required" even if user doesn't re-upload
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
    // Subcategory is already selected server-side (edit mode),
    // so load its extra fields immediately with saved values pre-filled.
    $(function () {
        let subId = $('#subcategory_id').val();
        if (subId) {
            window.loadExtraFields(subId, initialFieldValues);
        }
    });

}());
</script>
</body>
</html>