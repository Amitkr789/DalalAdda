
@extends('admin.layouts.app')

@section('title', 'Site Branding & Theme')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap');

    :root{
        --paper:#F7F6F2;
        --surface:#FFFFFF;
        --border:#E6E2D8;
        --ink:#1B1D24;
        --ink-soft:#5B5E68;
        --muted:#9C9D95;
        --accent:#FF5A36;
        --accent-soft:#FFF0EA;
        --good:#1F7A54;
        --critical:#AD4224;
        --radius:10px;
    }

    /* =========================================
       MAIN PAGE
    ========================================= */

    #siteSettingsPage{
        font-family:'Inter',system-ui,sans-serif;
        color:var(--ink);
        background:var(--paper);
        padding:28px;
        border-radius:18px;
    }

    #siteSettingsPage .eyebrow{
        font-size:.7rem;
        letter-spacing:.09em;
        text-transform:uppercase;
        color:var(--muted);
        font-weight:600;
    }

    .dash-head{
        margin-bottom:22px;
    }

    .dash-head h4{
        font-family:'Space Grotesk',sans-serif;
        font-weight:700;
        font-size:1.6rem;
        margin:0 0 2px;
    }

    .dash-head .sub{
        color:var(--ink-soft);
        font-size:.85rem;
    }

    .settings-grid{
        display:grid;
        grid-template-columns:1.1fr .9fr;
        gap:20px;
        align-items:start;
    }

    @media(max-width:991px){
        .settings-grid{
            grid-template-columns:1fr;
        }
    }

    /* =========================================
       PANELS
    ========================================= */

    .panel{
        background:var(--surface);
        border:1px solid var(--border);
        border-radius:var(--radius);
        margin-bottom:20px;
    }

    .panel-head{
        padding:16px 20px;
        border-bottom:1px solid var(--border);
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:10px;
    }

    .panel-head h6{
        font-family:'Space Grotesk',sans-serif;
        font-weight:600;
        font-size:.95rem;
        margin:0;
    }

    .panel-head h6 i{
        margin-right:5px;
    }

    .panel-body{
        padding:18px 20px;
    }

    /* =========================================
       FORM
    ========================================= */

    .form-label-brand{
        font-size:.72rem;
        text-transform:uppercase;
        letter-spacing:.06em;
        color:var(--muted);
        font-weight:600;
        margin-bottom:6px;
        display:block;
    }

    .form-control-brand{
        width:100%;
        border:1px solid var(--border);
        border-radius:9px;
        padding:10px 12px;
        font-size:.87rem;
        color:var(--ink);
        background:var(--paper);
        transition:.2s;
    }

    .form-control-brand:focus{
        outline:none;
        border-color:var(--ink);
        background:var(--surface);
        box-shadow:none;
    }

    .field-group{
        margin-bottom:16px;
    }

    /* =========================================
       BUTTONS
    ========================================= */

    .icon-btn{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:6px;
        border:1px solid var(--border);
        background:var(--surface);
        color:var(--ink);
        border-radius:8px;
        padding:9px 16px;
        font-size:.82rem;
        font-weight:600;
        cursor:pointer;
        transition:.2s;
    }

    .icon-btn:hover{
        background:var(--paper);
    }

    .icon-btn.dark{
        background:var(--ink);
        color:#fff;
        border-color:var(--ink);
    }

    .icon-btn.dark:hover{
        background:#000;
    }

    .icon-btn.accent{
        background:var(--accent);
        color:#fff;
        border-color:var(--accent);
    }

    .icon-btn.accent:hover{
        background:#E64A26;
        border-color:#E64A26;
    }

    .icon-btn:disabled{
        opacity:.5;
        cursor:not-allowed;
    }

    /* =========================================
       LOGO / FAVICON
    ========================================= */

    .logo-uploader{
        display:flex;
        align-items:center;
        gap:16px;
        flex-wrap:wrap;
    }

    .logo-preview-box{
        width:88px;
        height:88px;
        border-radius:14px;
        border:1px dashed var(--border);
        background:var(--paper);
        display:flex;
        align-items:center;
        justify-content:center;
        overflow:hidden;
        flex-shrink:0;
    }

    .logo-preview-box img{
        width:100%;
        height:100%;
        object-fit:contain;
    }

    .logo-preview-box i{
        font-size:22px;
        color:var(--muted);
    }

    .favicon-preview-box{
        width:48px;
        height:48px;
        border-radius:10px;
    }

    /* =========================================
       COLORS
    ========================================= */

    .color-row{
        display:flex;
        align-items:center;
        gap:10px;
    }

    .color-swatch-input{
        width:44px;
        height:44px;
        border-radius:9px;
        border:1px solid var(--border);
        padding:2px;
        cursor:pointer;
        background:var(--surface);
        flex-shrink:0;
    }

    .color-hex-input{
        flex:1;
    }

    /* =========================================
       LIVE PREVIEW
    ========================================= */

    .preview-shell{
        border:1px solid var(--border);
        border-radius:12px;
        overflow:hidden;
        background:#fff;
    }

    .preview-nav{
        display:flex;
        align-items:center;
        justify-content:space-between;
        padding:12px 16px;
        border-bottom:1px solid var(--border);
        gap:10px;
    }

    .preview-nav .brand{
        display:flex;
        align-items:center;
        gap:8px;
        font-weight:700;
        font-size:1rem;
        min-width:0;
    }

    .preview-nav .brand img{
        height:26px;
        width:auto;
        max-width:130px;
        object-fit:contain;
    }

    .brand-dot{
        width:26px;
        height:26px;
        border-radius:7px;
        display:inline-block;
        flex-shrink:0;
    }

    .preview-btn{
        border:none;
        color:#fff;
        padding:8px 16px;
        border-radius:8px;
        font-size:.8rem;
        font-weight:600;
        flex-shrink:0;
    }

    .preview-body{
        padding:20px 16px;
    }

    .preview-body h5{
        margin:0 0 6px;
        font-weight:700;
    }

    .preview-body p{
        margin:0;
        color:var(--ink-soft);
        font-size:.85rem;
        line-height:1.5;
    }

    /* =========================================
       HISTORY
    ========================================= */

    table.hist-table{
        width:100%;
        border-collapse:collapse;
    }

    table.hist-table th{
        text-align:left;
        font-size:.68rem;
        text-transform:uppercase;
        letter-spacing:.07em;
        color:var(--muted);
        font-weight:600;
        padding:12px 10px 10px;
        border-bottom:1px solid var(--border);
        white-space:nowrap;
    }

    table.hist-table td{
        padding:10px;
        border-bottom:1px solid var(--border);
        font-size:.82rem;
        vertical-align:middle;
    }

    table.hist-table tr:last-child td{
        border-bottom:none;
    }

    .hist-swatches{
        display:flex;
        gap:4px;
    }

    .hist-swatches span{
        width:16px;
        height:16px;
        border-radius:4px;
        display:inline-block;
        border:1px solid var(--border);
    }

    .empty-note{
        font-size:.8rem;
        color:var(--muted);
        text-align:center;
        padding:20px 0;
    }

    /* =========================================
       STICKY SAVE
    ========================================= */

    .sticky-save-bar{
        position:sticky;
        bottom:16px;
        display:flex;
        justify-content:flex-end;
        gap:10px;
        background:var(--surface);
        border:1px solid var(--border);
        border-radius:12px;
        padding:14px 18px;
        box-shadow:0 12px 30px -10px rgba(27,29,36,.15);
        margin-top:6px;
        z-index:100;
    }

    /* =========================================
       CROPPER MODAL
       IMPORTANT OVERFLOW FIX
    ========================================= */

    .cropper-modal{
        z-index:9999 !important;
    }

    .cropper-modal .modal-backdrop{
        z-index:9998 !important;
    }

    .cropper-modal .modal-dialog{
        max-width:850px;
        margin:1.75rem auto;
    }

    .cropper-modal .modal-content{
        position:relative;
        background:white !important;
        border:none;
        border-radius:16px;
        overflow:hidden !important;
        box-shadow:0 20px 60px rgba(0,0,0,.35);
    }

    .cropper-modal .modal-header{
        position:relative;
        z-index:5;
        background:var(--ink);
        border:none;
        padding:16px 22px;
        display:flex;
        align-items:center;
        justify-content:space-between;
    }

    .cropper-modal .modal-header h5{
        font-family:'Space Grotesk',sans-serif;
        font-weight:700;
        margin:0;
        color:#fff;
        font-size:1.05rem;
    }

    /* ONLY crop area gets black background */
    .cropper-modal .modal-body.cropper-area{
        position:relative;
        background:#111;
        padding:18px;
        height:430px;
        max-height:60vh;
        overflow:hidden !important;
    }

    .cropper-image-wrap{
        position:relative;
        width:100%;
        height:100%;
        max-height:none;
        overflow:hidden !important;
        background:#111;
    }

    .cropper-image-wrap img{
        display:block;
        max-width:100%;
    }

    /* Cropper generated container */
    .cropper-modal .cropper-container{
        max-width:100% !important;
        max-height:100% !important;
    }

    .cropper-modal .cropper-wrap-box,
    .cropper-modal .cropper-canvas,
    .cropper-modal .cropper-drag-box,
    .cropper-modal .cropper-crop-box{
        max-width:100%;
    }

    /* Button area */
    .cropper-modal .modal-footer-area{
        position:relative;
        z-index:5;
        background:var(--paper);
        padding:12px 18px 18px;
    }

    .btn-close-custom{
        width:32px;
        height:32px;
        border-radius:50%;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        background:rgba(255,255,255,.08);
        border:none;
        color:#fff;
        font-size:1.25rem;
        line-height:1;
        padding:0;
        cursor:pointer;
        transition:.2s;
    }

    .btn-close-custom:hover{
        background:rgba(255,255,255,.18);
    }

    /* Prevent Bootstrap modal body from creating unwanted overflow */
    .cropper-modal .modal-body{
        overflow:hidden;
    }

    /* =========================================
       MOBILE
    ========================================= */

    @media(max-width:767px){

        #siteSettingsPage{
            padding:18px;
        }

        .panel-body{
            padding:16px;
        }

        .sticky-save-bar{
            bottom:8px;
            padding:10px;
        }

        .cropper-modal .modal-dialog{
            margin:.75rem;
            max-width:none;
        }

        .cropper-modal .modal-body.cropper-area{
            height:55vh;
            max-height:55vh;
            padding:10px;
        }

        .cropper-modal .modal-footer-area{
            padding:10px;
        }

        .preview-nav{
            padding:10px;
        }

        .preview-btn{
            padding:7px 10px;
        }
    }
</style>


<div class="pc-container">
<div class="pc-content">

<div id="siteSettingsPage">

    <!-- =========================================
         HEADER
    ========================================== -->

    <div class="dash-head">
        <span class="eyebrow">Appearance</span>

        <h4>
            Site Branding &amp; Theme
        </h4>

        <div class="sub">
            Logo, colors aur typography change karo —
            poora badlav history me safe rahega.
        </div>
    </div>


    <form id="siteSettingsForm">

        @csrf


        <div class="settings-grid">

            <!-- =========================================
                 LEFT COLUMN
            ========================================== -->

            <div>


                <!-- LOGO / FAVICON -->

                <div class="panel">

                    <div class="panel-head">
                        <h6>
                            <i class="fa-solid fa-image"></i>
                            Logo &amp; Favicon
                        </h6>
                    </div>

                    <div class="panel-body">


                        <!-- LOGO -->

                        <div class="field-group">

                            <label class="form-label-brand">
                                Site Logo
                            </label>

                            <div class="logo-uploader">

                                <div class="logo-preview-box"
                                     id="logoPreviewBox">

                                    @if($setting->logo_url)

                                        <img src="{{ $setting->logo_url }}"
                                             id="logoPreviewImg"
                                             alt="Site Logo">

                                    @else

                                        <i class="fa-solid fa-image"></i>

                                    @endif

                                </div>


                                <div>

                                    <input type="file"
                                           id="logoFileInput"
                                           accept="image/*"
                                           class="d-none">

                                    <button type="button"
                                            class="icon-btn"
                                            id="pickLogoBtn">

                                        <i class="fa-solid fa-crop-simple"></i>

                                        Choose &amp; Crop Logo

                                    </button>

                                    <div style="font-size:.72rem;color:var(--muted);margin-top:6px;">

                                        PNG/SVG recommended,
                                        transparent background best rehta hai.

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- FAVICON -->

                        <div class="field-group"
                             style="margin-top:6px;">

                            <label class="form-label-brand">
                                Favicon
                            </label>

                            <div class="logo-uploader">

                                <div class="logo-preview-box favicon-preview-box"
                                     id="faviconPreviewBox">

                                    @if($setting->favicon_url)

                                        <img src="{{ $setting->favicon_url }}"
                                             id="faviconPreviewImg"
                                             alt="Favicon">

                                    @else

                                        <i class="fa-solid fa-star"
                                           style="font-size:16px;">
                                        </i>

                                    @endif

                                </div>


                                <div>

                                    <input type="file"
                                           id="faviconFileInput"
                                           accept="image/*"
                                           class="d-none">

                                    <button type="button"
                                            class="icon-btn"
                                            id="pickFaviconBtn">

                                        <i class="fa-solid fa-crop-simple"></i>

                                        Choose &amp; Crop Favicon

                                    </button>

                                    <div style="font-size:.72rem;color:var(--muted);margin-top:6px;">

                                        Square image —
                                        browser tab me chhota dikhega.

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- SITE NAME -->

                        <div class="field-group">

                            <label class="form-label-brand">
                                Site Name
                            </label>

                            <input type="text"
                                   class="form-control-brand"
                                   id="siteNameInput"
                                   value="{{ $setting->site_name }}"
                                   placeholder="DalalAdda">

                        </div>


                    </div>

                </div>


                <!-- =========================================
                     COLORS
                ========================================== -->

                <div class="panel">

                    <div class="panel-head">

                        <h6>
                            <i class="fa-solid fa-palette"></i>
                            Brand Colors
                        </h6>

                    </div>

                    <div class="panel-body">


                        <!-- PRIMARY -->

                        <div class="field-group">

                            <label class="form-label-brand">
                                Primary Color
                            </label>

                            <div class="color-row">

                                <input type="color"
                                       class="color-swatch-input"
                                       id="primaryColorPicker"
                                       value="{{ $setting->primary_color }}">

                                <input type="text"
                                       class="form-control-brand color-hex-input"
                                       id="primaryColorHex"
                                       value="{{ $setting->primary_color }}">

                            </div>

                        </div>


                        <!-- SECONDARY -->

                        <div class="field-group">

                            <label class="form-label-brand">
                                Secondary Color
                            </label>

                            <div class="color-row">

                                <input type="color"
                                       class="color-swatch-input"
                                       id="secondaryColorPicker"
                                       value="{{ $setting->secondary_color }}">

                                <input type="text"
                                       class="form-control-brand color-hex-input"
                                       id="secondaryColorHex"
                                       value="{{ $setting->secondary_color }}">

                            </div>

                        </div>


                        <!-- ACCENT -->

                        <div class="field-group">

                            <label class="form-label-brand">
                                Accent Color
                            </label>

                            <div class="color-row">

                                <input type="color"
                                       class="color-swatch-input"
                                       id="accentColorPicker"
                                       value="{{ $setting->accent_color }}">

                                <input type="text"
                                       class="form-control-brand color-hex-input"
                                       id="accentColorHex"
                                       value="{{ $setting->accent_color }}">

                            </div>

                        </div>


                    </div>

                </div>


                <!-- =========================================
                     TYPOGRAPHY
                ========================================== -->

                <div class="panel">

                    <div class="panel-head">

                        <h6>
                            <i class="fa-solid fa-font"></i>
                            Typography
                        </h6>

                    </div>

                    <div class="panel-body">


                        <!-- HEADING FONT -->

                        <div class="field-group">

                            <label class="form-label-brand">
                                Heading Font
                            </label>

                            <select class="form-control-brand"
                                    id="headingFontSelect">

                                @foreach($fonts as $f)

                                    <option value="{{ $f }}"
                                        {{ $setting->heading_font === $f ? 'selected' : '' }}>

                                        {{ $f }}

                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <!-- BODY FONT -->

                        <div class="field-group">

                            <label class="form-label-brand">
                                Body Font
                            </label>

                            <select class="form-control-brand"
                                    id="bodyFontSelect">

                                @foreach($fonts as $f)

                                    <option value="{{ $f }}"
                                        {{ $setting->body_font === $f ? 'selected' : '' }}>

                                        {{ $f }}

                                    </option>

                                @endforeach

                            </select>

                        </div>


                    </div>

                </div>


            </div>


            <!-- =========================================
                 RIGHT COLUMN
            ========================================== -->

            <div>


                <!-- LIVE PREVIEW -->

                <div class="panel">

                    <div class="panel-head">

                        <h6>
                            <i class="fa-solid fa-eye"></i>
                            Live Preview
                        </h6>

                    </div>

                    <div class="panel-body">

                        <div class="preview-shell">

                            <div class="preview-nav"
                                 id="previewNav">

                                <div class="brand"
                                     id="previewBrand">

                                    <span class="brand-dot"
                                          id="previewBrandDot">
                                    </span>

                                    <span id="previewSiteName">
                                        {{ $setting->site_name }}
                                    </span>

                                </div>


                                <button type="button"
                                        class="preview-btn"
                                        id="previewCta">

                                    Post Ad

                                </button>

                            </div>


                            <div class="preview-body">

                                <h5 id="previewHeading">
                                    Find anything, near you
                                </h5>

                                <p id="previewBody">
                                    Ye preview live update hota hai
                                    jaise hi aap logo, color ya font
                                    change karte ho — save karne se
                                    pehle hi pata chal jayega kaisa
                                    dikhega.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- =========================================
                     VERSION HISTORY
                ========================================== -->

                <div class="panel">

                    <div class="panel-head">

                        <h6>
                            <i class="fa-solid fa-clock-rotate-left"></i>
                            Version History
                        </h6>


                        <button type="button"
                                class="icon-btn"
                                id="resetDefaultsBtn">

                            <i class="fa-solid fa-rotate-left"></i>

                            Reset to Defaults

                        </button>

                    </div>


                    <div class="panel-body">

                        <div class="table-responsive">

                            <table class="hist-table">

                                <thead>

                                    <tr>

                                        <th>
                                            When
                                        </th>

                                        <th>
                                            Changed
                                        </th>

                                        <th>
                                            Colors
                                        </th>

                                        <th width="70">
                                            Action
                                        </th>

                                    </tr>

                                </thead>


                                <tbody id="historyTbody">

                                    @forelse($histories as $h)

                                        <tr>

                                            <td>

                                                {{ $h->created_at->format('d M, h:i A') }}

                                                <br>

                                                <span style="color:var(--muted);font-size:.72rem;">

                                                    {{ $h->changedBy->name ?? 'System' }}

                                                </span>

                                            </td>


                                            <td>

                                                {{ $h->note }}

                                            </td>


                                            <td>

                                                <div class="hist-swatches">

                                                    <span style="background:{{ $h->data['primary_color'] ?? '#ccc' }}"></span>

                                                    <span style="background:{{ $h->data['secondary_color'] ?? '#ccc' }}"></span>

                                                    <span style="background:{{ $h->data['accent_color'] ?? '#ccc' }}"></span>

                                                </div>

                                            </td>


                                            <td>

                                                <button type="button"
                                                        class="icon-btn restoreHistBtn"
                                                        data-id="{{ $h->id }}"
                                                        title="Restore">

                                                    <i class="fa-solid fa-clock-rotate-left"></i>

                                                </button>

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>

                                            <td colspan="4"
                                                class="empty-note">

                                                Abhi koi purana version nahi hai —
                                                jaise hi save karoge, yahan history dikhegi.

                                            </td>

                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>


                        {{ $histories->links() }}

                    </div>

                </div>


            </div>

        </div>


        <!-- =========================================
             SAVE BAR
        ========================================== -->

        <div class="sticky-save-bar">

            <button type="button"
                    class="icon-btn"
                    id="cancelChangesBtn">

                Cancel

            </button>


            <button type="submit"
                    class="icon-btn accent"
                    id="saveSettingsBtn">

                <i class="fa-solid fa-floppy-disk"></i>

                Save Changes

            </button>

        </div>


    </form>

</div>

</div>
</div>


<!-- =====================================================
     LOGO CROPPER MODAL
===================================================== -->

<div class="modal fade cropper-modal"
     id="logoCropperModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">


            <div class="modal-header">

                <h5>
                    <i class="fa-solid fa-crop-simple me-1"></i>
                    Crop Logo
                </h5>

                <button type="button"
                        class="btn-close-custom"
                        data-bs-dismiss="modal"
                        aria-label="Close">

                    &times;

                </button>

            </div>


            <!-- BLACK AREA ONLY HERE -->

            <div class="modal-body cropper-area" style="background:#111">

                <div class="cropper-image-wrap">

                    <img id="logoCropperImage"
                         alt="Logo">

                </div>

            </div>


            <!-- WHITE BUTTON AREA -->

            <div class="modal-footer-area">

                <button type="button"
                        class="icon-btn dark w-100 py-2"
                        id="confirmLogoCropBtn">

                    <i class="fa-solid fa-crop-simple"></i>

                    Crop &amp; Use

                </button>

            </div>


        </div>

    </div>

</div>


<!-- =====================================================
     FAVICON CROPPER MODAL
===================================================== -->

<div class="modal fade cropper-modal"
     id="faviconCropperModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">


            <div class="modal-header">

                <h5>
                    <i class="fa-solid fa-crop-simple me-1"></i>
                    Crop Favicon
                </h5>

                <button type="button"
                        class="btn-close-custom"
                        data-bs-dismiss="modal"
                        aria-label="Close">

                    &times;

                </button>

            </div>


            <!-- BLACK AREA ONLY HERE -->

            <div class="modal-body cropper-area">

                <div class="cropper-image-wrap">

                    <img id="faviconCropperImage"
                         alt="Favicon">

                </div>

            </div>


            <!-- WHITE BUTTON AREA -->

            <div class="modal-footer-area">

                <button type="button"
                        class="icon-btn dark w-100 py-2"
                        id="confirmFaviconCropBtn">

                    <i class="fa-solid fa-crop-simple"></i>

                    Crop &amp; Use

                </button>

            </div>


        </div>

    </div>

</div>


<!-- =====================================================
     CROPPER JS
===================================================== -->

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>


<script>

(function(){

    'use strict';


    /* =====================================================
       CSRF
    ===================================================== */

    const CSRF = $('meta[name="csrf-token"]').attr('content');

    $.ajaxSetup({
        headers:{
            'X-CSRF-TOKEN':CSRF
        }
    });


    /* =====================================================
       VARIABLES
    ===================================================== */

    let logoBlob = null;

    let faviconBlob = null;

    let logoCropper = null;

    let faviconCropper = null;


    /* =====================================================
       GOOGLE FONT DYNAMIC LOADER
    ===================================================== */

    const loadedFonts = new Set();


    function ensureFontLoaded(family){

        if(!family || loadedFonts.has(family)){
            return;
        }

        loadedFonts.add(family);


        const link = document.createElement('link');

        link.rel = 'stylesheet';

        link.href =
            'https://fonts.googleapis.com/css2?family=' +
            encodeURIComponent(family).replace(/%20/g,'+') +
            ':wght@400;500;600;700&display=swap';


        document.head.appendChild(link);

    }


    ensureFontLoaded(
        $('#headingFontSelect').val()
    );

    ensureFontLoaded(
        $('#bodyFontSelect').val()
    );


    /* =====================================================
       LIVE PREVIEW
    ===================================================== */

    function syncPreview(){

        const primary =
            $('#primaryColorHex').val() || '#ff2e88';

        const secondary =
            $('#secondaryColorHex').val() || '#1B1D24';

        const accent =
            $('#accentColorHex').val() || '#FF5A36';

        const headingFont =
            $('#headingFontSelect').val();

        const bodyFont =
            $('#bodyFontSelect').val();


        $('#previewBrandDot')
            .css('background',primary);


        $('#previewCta')
            .css('background',accent);


        $('#previewSiteName')
            .css('color',secondary)
            .text(
                $('#siteNameInput').val() || 'Your Site'
            );


        $('#previewHeading')
            .css(
                'font-family',
                "'" + headingFont + "', sans-serif"
            );


        $('#previewNav, #previewBody')
            .css(
                'font-family',
                "'" + bodyFont + "', sans-serif"
            );

    }


    /* =====================================================
       COLOR PICKERS
    ===================================================== */

    $('#primaryColorPicker').on('input',function(){

        $('#primaryColorHex')
            .val(this.value);

        syncPreview();

    });


    $('#secondaryColorPicker').on('input',function(){

        $('#secondaryColorHex')
            .val(this.value);

        syncPreview();

    });


    $('#accentColorPicker').on('input',function(){

        $('#accentColorHex')
            .val(this.value);

        syncPreview();

    });


    /* =====================================================
       HEX INPUT
    ===================================================== */

    $('#primaryColorHex').on('input',function(){

        if(
            /^#([0-9A-Fa-f]{3}|[0-9A-Fa-f]{6})$/
            .test(this.value)
        ){

            $('#primaryColorPicker')
                .val(this.value);

        }

        syncPreview();

    });


    $('#secondaryColorHex').on('input',function(){

        if(
            /^#([0-9A-Fa-f]{3}|[0-9A-Fa-f]{6})$/
            .test(this.value)
        ){

            $('#secondaryColorPicker')
                .val(this.value);

        }

        syncPreview();

    });


    $('#accentColorHex').on('input',function(){

        if(
            /^#([0-9A-Fa-f]{3}|[0-9A-Fa-f]{6})$/
            .test(this.value)
        ){

            $('#accentColorPicker')
                .val(this.value);

        }

        syncPreview();

    });


    /* =====================================================
       FONT CHANGE
    ===================================================== */

    $('#headingFontSelect, #bodyFontSelect')
        .on('change',function(){

            ensureFontLoaded(
                $(this).val()
            );

            syncPreview();

        });


    /* =====================================================
       SITE NAME
    ===================================================== */

    $('#siteNameInput')
        .on('input',syncPreview);


    syncPreview();


    /* =====================================================
       LOGO FILE PICK
    ===================================================== */

    $('#pickLogoBtn').on('click',function(){

        $('#logoFileInput').trigger('click');

    });


    /* =====================================================
       LOGO FILE CHANGE
    ===================================================== */

    $('#logoFileInput').on('change',function(e){

        const file = e.target.files[0];

        if(!file){
            return;
        }


        /* Validate image */

        if(!file.type.startsWith('image/')){

            Swal.fire(
                'Invalid file',
                'Please select an image file.',
                'error'
            );

            this.value = '';

            return;
        }


        const reader = new FileReader();


        reader.onload = function(ev){

            $('#logoCropperImage')
                .attr('src',ev.target.result);


            const modal =
                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById('logoCropperModal')
                );


            modal.show();


            $('#logoCropperModal')
                .one(
                    'shown.bs.modal',
                    function(){

                        if(logoCropper){

                            logoCropper.destroy();

                            logoCropper = null;

                        }


                        logoCropper =
                            new Cropper(
                                document.getElementById(
                                    'logoCropperImage'
                                ),
                                {

                                    viewMode:1,

                                    dragMode:'move',

                                    autoCropArea:.9,

                                    responsive:true,

                                    restore:false,

                                    background:false,

                                    guides:true,

                                    center:true,

                                    highlight:false,

                                    cropBoxMovable:true,

                                    cropBoxResizable:true,

                                }
                            );

                    }
                );

        };


        reader.readAsDataURL(file);

    });


    /* =====================================================
       LOGO CROP CONFIRM
    ===================================================== */

    $('#confirmLogoCropBtn').on('click',function(){

        if(!logoCropper){
            return;
        }


        logoCropper
            .getCroppedCanvas({

                width:480,

                height:null,

                imageSmoothingEnabled:true,

                imageSmoothingQuality:'high'

            })
            .toBlob(function(blob){

                if(!blob){
                    return;
                }


                logoBlob = blob;


                const url =
                    URL.createObjectURL(blob);


                $('#logoPreviewBox')
                    .html(
                        '<img id="logoPreviewImg" ' +
                        'src="' + url + '" ' +
                        'alt="Logo Preview">'
                    );


                const modal =
                    bootstrap.Modal.getInstance(
                        document.getElementById(
                            'logoCropperModal'
                        )
                    );


                if(modal){
                    modal.hide();
                }

            },'image/png');

    });


    /* =====================================================
       FAVICON FILE PICK
    ===================================================== */

    $('#pickFaviconBtn').on('click',function(){

        $('#faviconFileInput').trigger('click');

    });


    /* =====================================================
       FAVICON FILE CHANGE
    ===================================================== */

    $('#faviconFileInput').on('change',function(e){

        const file = e.target.files[0];

        if(!file){
            return;
        }


        if(!file.type.startsWith('image/')){

            Swal.fire(
                'Invalid file',
                'Please select an image file.',
                'error'
            );

            this.value = '';

            return;
        }


        const reader = new FileReader();


        reader.onload = function(ev){

            $('#faviconCropperImage')
                .attr('src',ev.target.result);


            const modal =
                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById(
                        'faviconCropperModal'
                    )
                );


            modal.show();


            $('#faviconCropperModal')
                .one(
                    'shown.bs.modal',
                    function(){

                        if(faviconCropper){

                            faviconCropper.destroy();

                            faviconCropper = null;

                        }


                        faviconCropper =
                            new Cropper(
                                document.getElementById(
                                    'faviconCropperImage'
                                ),
                                {

                                    viewMode:1,

                                    dragMode:'move',

                                    aspectRatio:1,

                                    autoCropArea:.9,

                                    responsive:true,

                                    restore:false,

                                    background:false,

                                    guides:true,

                                    center:true,

                                    highlight:false,

                                    cropBoxMovable:true,

                                    cropBoxResizable:true,

                                }
                            );

                    }
                );

        };


        reader.readAsDataURL(file);

    });


    /* =====================================================
       FAVICON CROP CONFIRM
    ===================================================== */

    $('#confirmFaviconCropBtn').on('click',function(){

        if(!faviconCropper){
            return;
        }


        faviconCropper
            .getCroppedCanvas({

                width:128,

                height:128,

                imageSmoothingEnabled:true,

                imageSmoothingQuality:'high'

            })
            .toBlob(function(blob){

                if(!blob){
                    return;
                }


                faviconBlob = blob;


                const url =
                    URL.createObjectURL(blob);


                $('#faviconPreviewBox')
                    .html(
                        '<img id="faviconPreviewImg" ' +
                        'src="' + url + '" ' +
                        'alt="Favicon Preview">'
                    );


                const modal =
                    bootstrap.Modal.getInstance(
                        document.getElementById(
                            'faviconCropperModal'
                        )
                    );


                if(modal){
                    modal.hide();
                }

            },'image/png');

    });


    /* =====================================================
       CLEAN CROPPER WHEN MODAL CLOSES
    ===================================================== */

    $('#logoCropperModal')
        .on('hidden.bs.modal',function(){

            if(logoCropper){

                logoCropper.destroy();

                logoCropper = null;

            }

        });


    $('#faviconCropperModal')
        .on('hidden.bs.modal',function(){

            if(faviconCropper){

                faviconCropper.destroy();

                faviconCropper = null;

            }

        });


    /* =====================================================
       SAVE SETTINGS
    ===================================================== */

    $('#siteSettingsForm')
        .on('submit',function(e){

            e.preventDefault();


            const btn =
                $('#saveSettingsBtn');


            btn.prop('disabled',true);


            const fd =
                new FormData();


            fd.append(
                '_token',
                CSRF
            );


            fd.append(
                'site_name',
                $('#siteNameInput').val()
            );


            fd.append(
                'primary_color',
                $('#primaryColorHex').val()
            );


            fd.append(
                'secondary_color',
                $('#secondaryColorHex').val()
            );


            fd.append(
                'accent_color',
                $('#accentColorHex').val()
            );


            fd.append(
                'heading_font',
                $('#headingFontSelect').val()
            );


            fd.append(
                'body_font',
                $('#bodyFontSelect').val()
            );


            if(logoBlob){

                fd.append(
                    'logo',
                    logoBlob,
                    'logo.png'
                );

            }


            if(faviconBlob){

                fd.append(
                    'favicon',
                    faviconBlob,
                    'favicon.png'
                );

            }


            $.ajax({

                url:
                    '{{ route('admin.site-settings.update') }}',

                type:'POST',

                data:fd,

                processData:false,

                contentType:false,


                success:function(res){

                    Swal.fire({

                        icon:'success',

                        title:res.message,

                        timer:1400,

                        showConfirmButton:false

                    });


                    setTimeout(function(){

                        location.reload();

                    },1400);

                },


                error:function(xhr){

                    let message =
                        'Could not save settings';


                    if(
                        xhr.responseJSON &&
                        xhr.responseJSON.message
                    ){

                        message =
                            xhr.responseJSON.message;

                    }


                    Swal.fire(
                        'Error',
                        message,
                        'error'
                    );

                },


                complete:function(){

                    btn.prop(
                        'disabled',
                        false
                    );

                }

            });

        });


    /* =====================================================
       RESTORE HISTORY
    ===================================================== */

    $(document)
        .on(
            'click',
            '.restoreHistBtn',
            function(){

                const id =
                    $(this).data('id');


                Swal.fire({

                    title:
                        'Restore this version?',

                    text:
                        'Current settings history me safe ho jayengi, phir purana version wapas aa jayega.',

                    icon:'warning',

                    showCancelButton:true,

                    confirmButtonColor:'#AD4224',

                    confirmButtonText:
                        'Yes, Restore',

                    cancelButtonText:
                        'Cancel'

                })
                .then(function(result){

                    if(!result.isConfirmed){
                        return;
                    }


                    $.post(
                        '{{ url('/admin/site-settings/restore') }}/' + id
                    )

                    .done(function(res){

                        Swal.fire({

                            icon:'success',

                            title:res.message,

                            timer:1400,

                            showConfirmButton:false

                        });


                        setTimeout(function(){

                            location.reload();

                        },1400);

                    })

                    .fail(function(xhr){

                        let message =
                            'Restore fail ho gaya';


                        if(
                            xhr.responseJSON &&
                            xhr.responseJSON.message
                        ){

                            message =
                                xhr.responseJSON.message;

                        }


                        Swal.fire(
                            'Error',
                            message,
                            'error'
                        );

                    });

                });

            }
        );


    /* =====================================================
       RESET DEFAULTS
    ===================================================== */

    $('#resetDefaultsBtn')
        .on('click',function(){

            Swal.fire({

                title:
                    'Reset colors & fonts to default?',

                text:
                    'Logo change nahi hoga, sirf colors aur fonts default ho jayenge. Current state history me safe rahegi.',

                icon:'warning',

                showCancelButton:true,

                confirmButtonColor:'#AD4224',

                confirmButtonText:
                    'Yes, Reset',

                cancelButtonText:
                    'Cancel'

            })
            .then(function(result){

                if(!result.isConfirmed){
                    return;
                }


                $.post(
                    '{{ route('admin.site-settings.reset') }}'
                )

                .done(function(res){

                    Swal.fire({

                        icon:'success',

                        title:res.message,

                        timer:1400,

                        showConfirmButton:false

                    });


                    setTimeout(function(){

                        location.reload();

                    },1400);

                })

                .fail(function(xhr){

                    let message =
                        'Reset fail ho gaya';


                    if(
                        xhr.responseJSON &&
                        xhr.responseJSON.message
                    ){

                        message =
                            xhr.responseJSON.message;

                    }


                    Swal.fire(
                        'Error',
                        message,
                        'error'
                    );

                });

            });

        });


    /* =====================================================
       CANCEL
    ===================================================== */

    $('#cancelChangesBtn')
        .on('click',function(){

            location.reload();

        });


})();

</script>

@endsection

