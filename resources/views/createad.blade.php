<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Create Ad</title>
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

/* ── CONTACT METHOD CARDS ── */
.contact-method-group {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 22px;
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

/* ── WHATSAPP TOGGLE ── */
.messenger-toggle-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    color: #555;
    font-weight: 500;
    margin-top: 12px;
}

/* WHATSAPP / TELEGRAM TOGGLE */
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

.messenger-toggle-item .messenger-icon {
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

#whatsappSeparateRow {
    display: none;
    margin-top: 14px;
    animation: fadeIn .2s ease;
}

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

.phone-unverified-badge {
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

@media (max-width: 768px) {
    .section-card { padding: 18px 16px; }
    .page-wrapper { padding: 20px 12px 50px; }
    .add-img-btn, .image-preview-card { width: 100px; height: 100px; border-radius: 14px; }
    .submit-row { flex-direction: column-reverse; }
    .submit-row .btn { width: 100%; text-align: center; }
}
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
        <h2>Create Ad</h2>
        <p>Fill in the details below to publish your advertisement</p>
    </div>

    <!-- ① IMAGES -->
    <div class="section-card">
        <div class="section-title"><i class="fa-regular fa-image"></i> Photos</div>

        <div id="imageUploadWrapper"></div>

        <div class="add-img-btn mt-3" id="addImageBtn">
            <i class="fa-solid fa-plus"></i>
            Add Photo
        </div>
        <p style="font-size: 10px;color: red;margin-top: 10px;">Each file must be a JPG, JPEG, PNG, or WEBP image and must not exceed 2 MB.</p>
        <input type="file" id="hiddenImageInput" accept="image/*" hidden>
        <div class="char-count mt-2" id="imageCountLabel">0 / 5 photos</div>
    </div>

    <!-- ② BASIC INFO -->
    <div class="section-card">
        <div class="section-title"><i class="fa-solid fa-pen-to-square"></i> Basic Info</div>

        <div class="mb-3">
            <label class="form-label">Ad Heading <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="adTitle" maxlength="60" placeholder="Enter a clear, descriptive heading">
            <div class="char-count"><span id="titleCount">0</span> / 60</div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Category <span class="text-danger">*</span></label>
                <select class="form-select" id="category_id">
                    <option value="">Choose Category</option>
                    @foreach($categories as $item)
                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Sub Category <span class="text-danger">*</span></label>
                <select class="form-select" id="subcategory_id">
                    <option value="">Choose Sub Category</option>
                </select>
            </div>
        </div>

        <div class="mt-3">
            <label class="form-label">Description <span class="text-danger">*</span></label>
            <textarea class="form-control" rows="5" id="adDescription" placeholder="Describe your ad in detail..."></textarea>
        </div>

        <div class="mt-3">
            <label class="form-label">Meta Keywords</label>
            <input type="text" id="metaKeywordInput" class="form-control" placeholder="Type a keyword and press comma (,)">
            <div id="metaKeywordWrapper" class="d-flex flex-wrap gap-2 mt-2"></div>
        </div>
    </div>

    <!-- ③ CONTACT INFO -->
    <div class="section-card">
        <div class="section-title"><i class="fa-solid fa-address-card"></i> Contact Info</div>

        {{-- 2 options only: phone, or email+phone --}}
        <label class="form-label mb-2">How would you like to be contacted? <span class="text-danger">*</span></label>
        <div class="contact-method-group">
            <label class="contact-method-card selected" id="cMethod_phone">
                <input type="radio" name="contact_method" value="phone" checked>
                <span class="radio-dot"></span>
                Only Phone
            </label>
            <!-- <label class="contact-method-card" id="cMethod_both">
                <input type="radio" name="contact_method" value="both">
                <span class="radio-dot"></span>
                Email &amp; Phone
            </label> -->
            <label></label>
        </div>

        {{-- PHONE NUMBER --}}
        <div id="phoneRow">
            <label class="form-label"><i class="fa-solid fa-phone" style="font-size:12px;"></i> Phone Number <span class="text-danger">*</span></label>

            <div class="phone-input-wrap">
                <div class="phone-flag-prefix">
                    <img src="https://flagcdn.com/w40/in.png" alt="IN">
                    <span>+91</span>
                    <i class="fa-solid fa-chevron-down" style="font-size:10px;color:#aaa;"></i>
                </div>
                <input type="text" id="phone_number"
                       placeholder="81234 56789">
            </div>

            {{-- WhatsApp toggle only --}}
                <div class="messenger-toggles mt-3">
            <div class="messenger-toggle-item">
                <span class="messenger-icon wa"><i class="fa-brands fa-whatsapp"></i></span>
                <span>WhatsApp</span>
                <label class="toggle-switch">
                    <input type="checkbox" id="waToggle">
                    <span class="toggle-track"></span>
                </label>
            </div>
            <div class="messenger-toggle-item">
                <span class="messenger-icon tg"><i class="fa-brands fa-telegram"></i></span>
                <span>Telegram</span>
                <label class="toggle-switch">
                    <input type="checkbox" id="tgToggle">
                    <span class="toggle-track"></span>
                </label>
            </div>
        </div>

            {{-- WhatsApp separate number (shown only when toggle ON and user wants different number) --}}
            <!-- <div id="whatsappSeparateRow">
                <div class="d-flex align-items-center gap-2 mb-2 mt-1">
                    <input type="checkbox" id="waDifferentNumber" class="form-check-input" style="width:18px;height:18px;accent-color:var(--pink);">
                    <label for="waDifferentNumber" class="form-label mb-0" style="font-size:13px;">Use a different WhatsApp number</label>
                </div>
                <div id="waNumberField" style="display:none;">
                    <div class="phone-input-wrap">
                        <div class="phone-flag-prefix">
                            <img src="https://flagcdn.com/w40/in.png" alt="IN">
                            <span>+91</span>
                            <i class="fa-solid fa-chevron-down" style="font-size:10px;color:#aaa;"></i>
                        </div>
                        <input type="text" id="whatsapp_number"
                               placeholder="WhatsApp number">
                    </div>
                </div>
            </div> -->

            {{-- Verification badge --}}
           <!--  <div class="d-flex align-items-center gap-2 mt-3 flex-wrap">
                <span class="phone-unverified-badge" id="phoneVerifiedBadge">
                    <i class="fa-solid fa-triangle-exclamation"></i> Not Verified
                </span>
                <button class="btn btn-sm btn-outline-pink" id="changePhoneBtn" type="button">
                    Change &amp; Verify
                </button>
            </div> -->
        </div>

        {{-- EMAIL (shown only when "both") --}}
        <div id="emailRow" style="display:none; margin-top:14px;">
            <label class="form-label"><i class="fa-regular fa-envelope" style="font-size:12px;"></i> Email Address <span class="text-danger">*</span></label>
            <input type="email" class="form-control" id="contact_email"
                   value="{{ auth()->user()->email }}"
                   placeholder="example@email.com">
            <small class="text-muted" style="font-size:12px;">Not visible on listing</small>
        </div>
    </div>
    <!-- ⑦ EXTRA FIELDS — category-based -->
<div class="section-card" id="extraFieldsSection" style="display:none;">
    <div class="section-title">
        <i class="fa-solid fa-circle-info"></i>
        Need More Information
    </div>
    <p style="font-size:13px; color:#888; margin-top:-8px; margin-bottom:20px;">
        Please fill in the additional details for this category.
    </p>
    <div id="extraFieldsWrapper">
        <!-- JS se dynamically inject hoga -->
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
                <small class="location-count text-danger fw-semibold">0 Added</small>
            </div>
            <div id="selectedLocations" class="d-flex flex-wrap gap-2"></div>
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
        <div id="socialLinksWrapper"></div>
    </div>

    <!-- ⑥ SUBMIT -->
    <div class="section-card">
        <div class="submit-row">
            <button class="btn btn-outline-pink" onclick="window.location='/dashboard'">
                Cancel
            </button>
            <button class="btn btn-pink px-5" id="publishAdBtn">
                <i class="fa-solid fa-paper-plane me-2"></i> Save &amp; Continue
            </button>
        </div>
    </div>

</div><!-- end page-wrapper -->

{{-- ══════════════════════════════════════════
     UNIFIED VERIFY MODAL  (Phone → then WhatsApp if needed)
══════════════════════════════════════════ --}}
<div class="modal fade" id="verifyModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h5 class="mb-1" style="font-family:'Playfair Display',serif;" id="verifyModalTitle">Phone Verification</h5>
                        <small class="text-muted" id="verifyModalSubtitle">We'll send an OTP to verify your number</small>
                    </div>
                    {{-- no close button – user must complete verification --}}
                </div>

                <div class="otp-steps">
                    <div class="otp-step-dot active" id="vDot1"></div>
                    <div class="otp-step-dot" id="vDot2"></div>
                </div>

                {{-- Step 1: enter / confirm number --}}
                <div id="vStep1">
                    <div class="mb-3">
                        <label class="form-label" id="vNumberLabel">Phone Number</label>
                        <div class="phone-input-wrap">
                            <div class="phone-flag-prefix">
                                <img src="https://flagcdn.com/w40/in.png" alt="IN">
                                <span>+91</span>
                            </div>
                            <input type="text" id="vPhoneInput" placeholder="Enter number">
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
                        <i class="fa-solid fa-check me-2"></i>Verify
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

{{-- ══════════════════════════════════════════
     PROMOTE / FREE PUBLISH MODAL
══════════════════════════════════════════ --}}
<div class="modal fade" id="publishChoiceModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-body p-4 text-center">
                <div style="width:64px;height:64px;border-radius:50%;background:var(--pink-light);color:var(--pink);
                            display:flex;align-items:center;justify-content:center;font-size:28px;margin:0 auto 16px;">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <h5 style="font-family:'Playfair Display',serif;" class="mb-1">Ad is Ready!</h5>
                <p class="text-muted mb-4" style="font-size:14px;">How would you like to publish it?</p>

                <div class="d-flex flex-column gap-3">
                    <button class="btn btn-pink py-3" id="promoteBtn">
                        <i class="fa-solid fa-rocket me-2"></i>
                        Promote My Ad
                        <div style="font-size:11px;font-weight:400;opacity:.85;margin-top:3px;">
                            Reach more people with a sponsored listing
                        </div>
                    </button>
                    <button class="btn btn-outline-pink py-3" id="freePublishBtn">
                        <i class="fa-solid fa-paper-plane me-2"></i>
                        Publish for Free
                        <div style="font-size:11px;font-weight:400;opacity:.7;margin-top:3px;">
                            Standard free listing without promotion
                        </div>
                    </button>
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
let selectedImages  = [];
let metaKeywords    = [];
let phoneVerified   = false;
let waVerified      = false;
let verifyTarget    = null;   // 'phone' | 'whatsapp'
let savedPck        = null;
let descriptionEditor;

const originalPhone = `{{ preg_replace('/^\+91/', '', auth()->user()->phone ?? '') }}`;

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
        if (keyword) { metaKeywords.push(keyword); renderMetaKeywords(); }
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
$('#addImageBtn').click(function () {
    if (selectedImages.length >= 5) {
        Swal.fire({ icon: 'warning', title: 'Max 5 photos allowed', confirmButtonColor: '#ff2e88' });
        return;
    }
    $('#hiddenImageInput').click();
});

$('#hiddenImageInput').change(function (e) {
    let files = Array.from(e.target.files);
    if (selectedImages.length + files.length > 5) {
        Swal.fire({ icon: 'warning', title: 'Only 5 photos allowed', confirmButtonColor: '#ff2e88' });
        return;
    }
    files.forEach(function (file) {
        selectedImages.push(file);
        let url = URL.createObjectURL(file);
        $('#imageUploadWrapper').append(`
            <div class="image-preview-card">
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
    let index = $(this).closest('.image-preview-card').index();
    selectedImages.splice(index, 1);
    $(this).closest('.image-preview-card').remove();
    updateImageCount();
});

function updateImageCount() {
    $('#imageCountLabel').text(selectedImages.length + ' / 5 photos');
}

// ═══════════════════════════════════════════════
// CATEGORY → SUBCATEGORY
// ═══════════════════════════════════════════════
$('#category_id').change(function () {
    let id = $(this).val();
    $('#subcategory_id').html('<option>Loading...</option>');

    // Category badalne par purani extra fields hata do
    // (naya form tab load hoga jab subcategory select hogi)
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
// ═══════════════════════════════════════════════
$(document).on('change', '#subcategory_id', function () {
    let subId = $(this).val();

    if (!subId) {
        $('#extraFieldsSection').hide();
        $('#extraFieldsWrapper').empty();
        return;
    }

    if (typeof window.loadExtraFields === 'function') {
        window.loadExtraFields(subId, {});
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
// CONTACT METHOD CARDS
// ═══════════════════════════════════════════════
$('.contact-method-card').on('click', function () {
    $('.contact-method-card').removeClass('selected');
    $(this).addClass('selected');
    let val = $(this).find('input[type="radio"]').val();
    if (val === 'both') {
        $('#emailRow').show();
    } else {
        $('#emailRow').hide();
    }
    // phone row always visible (only 2 options, both include phone)
    $('#phoneRow').show();
});

// ═══════════════════════════════════════════════
// WHATSAPP TOGGLE
// ═══════════════════════════════════════════════
$('#waToggle').on('change', function () {
    if ($(this).is(':checked')) {
        $('#whatsappSeparateRow').slideDown(200);
    } else {
        $('#whatsappSeparateRow').slideUp(200);
        $('#waDifferentNumber').prop('checked', false);
        $('#waNumberField').hide();
        $('#whatsapp_number').val('');
    }
});
$('#tgToggle').on('change', function () {
    if ($(this).is(':checked')) {
        $('#whatsappSeparateRow').slideDown(200);
    } else {
        $('#whatsappSeparateRow').slideUp(200);
        $('#waDifferentNumber').prop('checked', false);
        $('#waNumberField').hide();
        $('#whatsapp_number').val('');
    }
});


$('#waDifferentNumber').on('change', function () {
    if ($(this).is(':checked')) {
        $('#waNumberField').slideDown(200);
    } else {
        $('#waNumberField').slideUp(200);
        $('#whatsapp_number').val('');
    }
});

// ═══════════════════════════════════════════════
// CHANGE & VERIFY PHONE BUTTON
// ═══════════════════════════════════════════════
$('#changePhoneBtn').on('click', function () {
    openVerifyModal('phone', $('#phone_number').val().trim());
});

// ═══════════════════════════════════════════════
// OPEN VERIFY MODAL
// ═══════════════════════════════════════════════
function openVerifyModal(target, number) {
    verifyTarget = target;
    let isWa = (target === 'whatsapp');

    $('#verifyModalTitle').text(isWa ? 'WhatsApp Verification' : 'Phone Verification');
    $('#verifyModalSubtitle').text(isWa ? 'OTP will be sent via WhatsApp (Twilio)' : 'OTP will be sent via SMS');
    $('#vNumberLabel').text(isWa ? 'WhatsApp Number' : 'Phone Number');
    $('#vOtpHint').text('sent to +91' + number);
    $('#vPhoneInput').val(number);

    // reset steps
    $('#vStep1').show();
    $('#vStep2').hide();
    $('#vOtpInput').val('');
    $('#vDot1').addClass('active').removeClass('done');
    $('#vDot2').removeClass('active done');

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

    let url = (verifyTarget === 'whatsapp') ? '/send-whatsapp-otp' : '/send-phone-otp-profile';

    $(this).html('<i class="fa-solid fa-spinner fa-spin me-2"></i>Sending...').prop('disabled', true);

    $.ajax({
        url: url,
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

    let url = (verifyTarget === 'whatsapp') ? '/verify-whatsapp-otp' : '/verify-phone-otp-profile';

    $(this).html('<i class="fa-solid fa-spinner fa-spin me-2"></i>Verifying...').prop('disabled', true);

    $.ajax({
        url: url,
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content'), phone: num, otp: otp },
        success: function (res) {
            $('#vVerifyBtn').html('<i class="fa-solid fa-check me-2"></i>Verify').prop('disabled', false);
            if (res.status) {
                $('#vDot2').removeClass('active').addClass('done');

                if (verifyTarget === 'phone') {
                    phoneVerified = true;
                    $('#phone_number').val(num);
                    markVerified('phone');
                    $('#verifyModal').modal('hide');

                    // Check if WA verification is also needed
                    let waNeeded = needsWaVerification();
                    if (waNeeded) {
                        setTimeout(function () { openVerifyModal('whatsapp', waNeeded); }, 500);
                    } else {
                        waVerified = true;
                        doSubmitAd();
                    }
                } else {
                    // WhatsApp verified
                    waVerified = true;
                    $('#verifyModal').modal('hide');
                    doSubmitAd();
                }
            } else {
                Swal.fire({ icon: 'error', text: res.message, confirmButtonColor: '#ff2e88' });
            }
        },
        error: function () {
            $('#vVerifyBtn').html('<i class="fa-solid fa-check me-2"></i>Verify').prop('disabled', false);
            Swal.fire({ icon: 'error', text: 'OTP verification failed', confirmButtonColor: '#ff2e88' });
        }
    });
});

// Resend → go back to step 1
$('#vResendBtn').on('click', function () {
    $('#vStep2').hide();
    $('#vStep1').show();
    $('#vDot1').addClass('active').removeClass('done');
    $('#vDot2').removeClass('active done');
});

// ═══════════════════════════════════════════════
// HELPERS
// ═══════════════════════════════════════════════
/**
 * Returns WA number string if WA verification is needed, otherwise null.
 * WA verification is needed when:
 *  - Toggle is ON
 *  - User checked "different number"
 *  - That number differs from phone
 */
function needsWaVerification() {
    if (!$('#waToggle').is(':checked')) return null;
    if (!$('#waDifferentNumber').is(':checked')) return null;
    let waNum   = $('#whatsapp_number').val().trim();
    let phoneNum = $('#phone_number').val().trim();
    if (!waNum || waNum === phoneNum) return null;
    return waNum;
}

function markVerified(type) {
    if (type === 'phone') {
        let b = $('#phoneVerifiedBadge');
        b.removeClass('phone-unverified-badge').addClass('phone-verified-badge');
        b.html('<i class="fa-solid fa-circle-check"></i> Verified');
    }
}

// Auto-mark verified if phone already matches stored value
if ($('#phone_number').val().trim() === originalPhone && originalPhone !== '') {
    phoneVerified = true;
    markVerified('phone');
}

// ═══════════════════════════════════════════════
// PUBLISH AD BUTTON — entry point
// ═══════════════════════════════════════════════
$('#publishAdBtn').on('click', function () {
    // ── Validation ──────────────────────────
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

    // ── Extra dynamic fields validation ──────
    if (typeof window.validateExtraFields === 'function' && !window.validateExtraFields()) {
        Swal.fire({ icon: 'error', title: 'Please fill all required fields', confirmButtonColor: '#ff2e88' });
        return;
    }

    // ── Always verify phone first ────────────
    if (!phoneVerified) {
        openVerifyModal('phone', phoneNum);
        return;
    }

    // ── Check if WA verification still needed ─
    let waTarget = needsWaVerification();
    if (waTarget && !waVerified) {
        openVerifyModal('whatsapp', waTarget);
        return;
    }

    // ── All good → save draft ─────────────────
    doSubmitAd();
});

// ═══════════════════════════════════════════════
// SUBMIT AD AJAX
// ═══════════════════════════════════════════════
function doSubmitAd() {
    let formData = new FormData();

    selectedImages.forEach(f => formData.append('images[]', f));
    metaKeywords.forEach(k => formData.append('meta_keywords[]', k));

    let method = $('input[name="contact_method"]:checked').val();
    formData.append('contact_method',  method);
    formData.append('title',           $('#adTitle').val());
    formData.append('category_id',     $('#category_id').val());
    formData.append('subcategory_id',  $('#subcategory_id').val());
    formData.append('description',     descriptionEditor ? descriptionEditor.getData() : '');
    formData.append('phone_number',    '+91' + $('#phone_number').val().trim());

    // WhatsApp number
    if ($('#waToggle').is(':checked')) {
        let waNum    = '';
        let phoneNum = $('#phone_number').val().trim();

        if ($('#waDifferentNumber').is(':checked') && $('#whatsapp_number').val().trim()) {
            waNum = '+91' + $('#whatsapp_number').val().trim();
        } else {
            waNum = '+91' + phoneNum;   // same as phone
        }
        formData.append('whatsapp_number', waNum);
    } else {
        formData.append('whatsapp_number', '');
    }

    if ($('#tgToggle').is(':checked')) {
    formData.append('telegram_number', '+91' + $('#phone_number').val().trim());
} else {
    formData.append('telegram_number', '');
}
    // Email
    if (method === 'both') {
        formData.append('contact_email', $('#contact_email').val().trim());
    }

    // Social links
    $('.social-card').each(function (i) {
        formData.append(`social_links[${i}][platform]`, $(this).find('.social-platform').val());
        formData.append(`social_links[${i}][link]`,     $(this).find('.social-link').val());
    });

    // Locations
    $('.location-tag').each(function () {
        formData.append('locations[]', $(this).data('location'));
    });

    // Extra dynamic (category/subcategory) fields
    if (typeof window.appendExtraFields === 'function') {
        window.appendExtraFields(formData);
    }

    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

    $('#publishAdBtn')
        .html('<i class="fa-solid fa-spinner fa-spin me-2"></i>Saving...')
        .prop('disabled', true);

    $.ajax({
        url: '/submit-ad',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function (res) {
            $('#publishAdBtn')
                .html('<i class="fa-solid fa-paper-plane me-2"></i>Save & Continue')
                .prop('disabled', false);

            if (res.status) {
                savedPck = res.pck;
                $('#publishChoiceModal').modal('show');
            } else {
                Swal.fire({ icon: 'error', title: 'Oops...', text: res.message, confirmButtonColor: '#ff2e88' });
            }
        },
        error: function (xhr) {
            $('#publishAdBtn')
                .html('<i class="fa-solid fa-paper-plane me-2"></i>Save & Continue')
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
// PROMOTE / FREE PUBLISH
// ═══════════════════════════════════════════════
$('#promoteBtn').on('click', function () {
    $('#publishChoiceModal').modal('hide');
    window.location.href = '/promote/' + savedPck;
});

$('#freePublishBtn').on('click', function () {
    $(this).html('<i class="fa-solid fa-spinner fa-spin me-2"></i>Publishing...').prop('disabled', true);
    $.ajax({
        url: '/free-publish-ad',
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content'), pck: savedPck },
        success: function (res) {
            $('#publishChoiceModal').modal('hide');
            if (res.status) {
                Swal.fire({
                    icon: 'success',
                    title: 'Ad Published!',
                    text: 'Your ad is now live.',
                    confirmButtonColor: '#ff2e88',
                    confirmButtonText: 'View My Ads'
                }).then(function () {
                    window.location.href = '/dashboard';
                });
            } else {
                Swal.fire({ icon: 'error', text: res.message, confirmButtonColor: '#ff2e88' });
                $('#freePublishBtn').html('<i class="fa-solid fa-paper-plane me-2"></i>Publish for Free').prop('disabled', false);
            }
        },
        error: function () {
            Swal.fire({ icon: 'error', text: 'Something went wrong', confirmButtonColor: '#ff2e88' });
            $('#freePublishBtn').html('<i class="fa-solid fa-paper-plane me-2"></i>Publish for Free').prop('disabled', false);
        }
    });
});

(function () {

    /**
     * @param {number} subId   subcategory id (NOT category id — form-builder
     *                         saves forms against sub_categories.id)
     * @param {object} existingValues  — {field_id: value} for edit mode
     */
    window.loadExtraFields = function (subId, existingValues) {
        if (!subId) return;

        $.get('/admin/category-forms/' + subId + '/fields', function (res) {
            var fields = res.fields || [];
            if (!fields.length) {
                $('#extraFieldsSection').hide();
                $('#extraFieldsWrapper').empty();
                return;
            }

            var html = '';
            fields.forEach(function (field) {
                html += renderField(field, existingValues[field.id] || null);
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
                           style="min-width:auto; flex:0 0 auto; padding:10px 18px;">
                        <input type="radio"
                               name="${name}"
                               value="${escHtml(o)}"
                               class="extra-field-input extra-radio-input"
                               ${checked} ${req}>
                        <span class="radio-dot"></span>
                        ${escHtml(o)}
                    </label>`;
                }).join('');
                return `<div class="contact-method-group" style="flex-wrap:wrap;">${radios}</div>`;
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
            case 'file':
                return `<input
                    type="file"
                    class="form-control extra-field-input"
                    name="${name}"
                    ${req}>`;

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
       Called from doSubmitAd() right before appending _token.
       Walks every rendered dynamic input/select/textarea and adds
       it to the FormData being POSTed to /submit-ad.
       ============================================================ */
    window.appendExtraFields = function (formData) {
        $('.extra-field-wrap').find('.extra-field-input').each(function () {
            var type = this.type;

            if (type === 'checkbox' || type === 'radio') {
                // Only append if checked (matches how Laravel expects
                // checkbox/radio groups — unchecked = simply absent)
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

            // Required file input — must have a file chosen
            var $file = $wrap.find('input[type="file"][required]');
            if ($file.length && (!$file[0].files || !$file[0].files.length)) {
                $file.addClass('is-invalid');
                valid = false;
            }
        });

        return valid;
    };

}());
</script>
</body>
</html>