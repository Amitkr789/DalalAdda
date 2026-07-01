@extends('admin.layouts.app')

@section('title', 'Manage Ads')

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
    #imagesPage{
        font-family:'Inter',system-ui,sans-serif; color:var(--ink);
        background:var(--paper); padding:28px; border-radius:18px;
    }
    #imagesPage .eyebrow{ font-size:.7rem; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); font-weight:600; }

    /* header */
    .dash-head{ display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:14px; margin-bottom:20px; }
    .dash-head h4{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.6rem; color:var(--ink); margin:0 0 2px; }
    .dash-head .sub{ color:var(--ink-soft); font-size:.85rem; }

    /* flash banner */
    .flash-banner{ background:#E9F6EF; border:1px solid #BFE6D2; color:var(--good); padding:12px 16px; border-radius:10px; font-size:.85rem; margin-bottom:16px; display:flex; align-items:center; gap:8px; font-weight:500; }

    /* toolbar */
    .toolbar-panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:14px 18px; margin-bottom:16px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
    .search-wrap{ position:relative; flex:1 1 240px; max-width:320px; }
    .search-wrap i{ position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--muted); font-size:.9rem; }
    .search-input{ width:100%; border:1px solid var(--border); border-radius:8px; padding:9px 12px 9px 34px; font-size:.85rem; color:var(--ink); background:var(--paper); }
    .search-input:focus{ outline:none; border-color:var(--ink); background:var(--surface); }

    /* panel */
    .panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); margin-bottom:20px; }
    .panel-head{ padding:16px 20px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:6px; }
    .panel-head h6{ font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:.95rem; margin:0; color:var(--ink); }
    .panel-head .note{ font-size:.75rem; color:var(--muted); }
    .panel-body{ padding:6px 20px 18px; }

    /* table */
    .ads-table{ width:100%; border-collapse:collapse; }
    .ads-table th{ text-align:left; font-size:.68rem; text-transform:uppercase; letter-spacing:.07em; color:var(--muted); font-weight:600; padding:14px 10px 10px; border-bottom:1px solid var(--border); white-space:nowrap; }
    .ads-table td{ padding:12px 10px; border-bottom:1px solid var(--border); font-size:.85rem; vertical-align:middle; color:var(--ink); }
    .ads-table tr:last-child td{ border-bottom:none; }

    .img-strip{ display:flex; gap:6px; flex-wrap:wrap; max-width:190px; }
    .img-strip img{ width:44px; height:44px; object-fit:cover; border-radius:8px; border:1px solid var(--border); transition:.15s; }
    .img-strip img:hover{ transform:scale(1.6); position:relative; z-index:5; box-shadow:0 6px 16px rgba(27,29,36,.25); }
    .no-image{ font-size:.72rem; color:var(--muted); font-style:italic; }

    .ad-title-link{ font-weight:600; color:var(--ink); text-decoration:none; }
    .ad-title-link:hover{ color:var(--accent); text-decoration:underline; }
    .detail-cat{ color:var(--ink-soft); font-size:.8rem; }

    .icon-btn{ display:inline-flex; align-items:center; gap:6px; border:1px solid var(--border); background:var(--surface); color:var(--ink); border-radius:8px; padding:7px 12px; font-size:.78rem; font-weight:600; cursor:pointer; }
    .icon-btn:hover{ border-color:var(--ink); }
    .icon-btn.dark{ background:var(--ink); color:#fff; border-color:var(--ink); }
    .icon-btn.dark:hover{ background:#000; }
    .icon-btn.accent{ color:var(--accent); border-color:#FFD9C9; }
    .icon-btn.accent:hover{ border-color:var(--accent); }
    .actions-cell{ display:flex; gap:6px; flex-wrap:wrap; }

    /* pagination */
    #imagesPage .pagination{ margin:14px 0 0; }
    #imagesPage .page-link{ border:1px solid var(--border) !important; color:var(--ink-soft) !important; border-radius:7px !important; margin-left:4px; font-size:.82rem; }
    #imagesPage .page-item.active .page-link{ background:var(--ink) !important; border-color:var(--ink) !important; color:#fff !important; }
    #imagesPage .page-item.disabled .page-link{ opacity:.4; }

    /* datatables overrides */
    #imagesPage .dt-top{ display:flex; justify-content:flex-end; padding:2px 0 10px; }
    #imagesPage .dataTables_length select{ border:1px solid var(--border); border-radius:7px; padding:4px 8px; font-size:.8rem; background:var(--surface); color:var(--ink-soft); }
    #imagesPage .dataTables_info{ display:none; }
    #imagesPage .dataTables_paginate{ display:none; }

    /* modal restyle (shared brand-modal look) */
    .brand-modal .modal-content{ background:var(--paper); border:none; border-radius:16px; overflow:hidden; box-shadow:0 24px 60px -12px rgba(27,29,36,.35); }
    .brand-modal .modal-header{ background:var(--ink); border:none; padding:18px 26px; position:sticky; top:0; z-index:5; }
    .brand-modal .modal-header h4, .brand-modal .modal-header h5{ font-family:'Space Grotesk',sans-serif; font-weight:700; margin:0; color:#fff; font-size:1.2rem; }
    .brand-modal .modal-header small{ color:rgba(255,255,255,.6); }
    .brand-modal .modal-body{ background:var(--paper); padding:26px; }
    .brand-modal .modal-footer{ background:var(--paper); border-top:1px solid var(--border); padding:16px 26px; }
    .brand-modal .modal-dialog-scrollable .modal-content{ max-height:calc(100vh - 3.5rem); }
    .btn-close-custom{ width:34px; height:34px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; background:rgba(255,255,255,.08); border:none; color:#fff; font-size:1.35rem; line-height:1; padding:0; }
    .btn-close-custom:hover{ background:rgba(255,255,255,.18); }

    .ad-gallery{ display:grid; grid-template-columns:1fr 1fr; gap:10px; }
    .ad-gallery img{ width:100%; height:200px; object-fit:cover; border-radius:12px; border:1px solid var(--border); }
    .ad-title{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.4rem; margin:0 0 10px; }
    .ad-desc{ color:var(--ink-soft); font-size:.9rem; line-height:1.55; }
    .ad-divider{ border:none; border-top:1px solid var(--border); margin:18px 0; }
    .ad-info-grid{ display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:16px; }
    .ad-info-grid .ud-label{ font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:600; margin-bottom:3px; }
    .ad-info-grid .ud-value{ font-size:.88rem; color:var(--ink); font-weight:500; }
    .loc-pill{ display:inline-block; background:var(--accent-soft); color:var(--accent); padding:4px 12px; border-radius:999px; font-size:.75rem; font-weight:600; margin:0 6px 6px 0; }

    .empty-note{ font-size:.8rem; color:var(--muted); text-align:center; padding:24px 0; }

    /* edit modal - image manager */
    .section-label{ display:flex; align-items:center; gap:8px; font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:.9rem; color:var(--ink); margin-bottom:14px; }
    .section-label .dot{ width:8px; height:8px; border-radius:50%; background:var(--accent); flex-shrink:0; }

    .existingImageBox, .newImageBox{ position:relative; border-radius:14px; overflow:hidden; border:1px solid var(--border); background:var(--surface); }
    .existingImageBox img, .newImageBox img{ transition:.25s; width:100%; height:150px; object-fit:cover; display:block; }
    .existingImageBox:hover img, .newImageBox:hover img{ transform:scale(1.05); }

    .removeExistingImg, .removeNewImg{
        opacity:0; transition:.2s; position:absolute; top:8px; right:8px;
        width:28px; height:28px; border-radius:50%; border:none;
        background:rgba(27,29,36,.75); color:#fff; display:inline-flex;
        align-items:center; justify-content:center; font-size:.85rem;
    }
    .removeExistingImg:hover, .removeNewImg:hover{ background:var(--critical); }
    .existingImageBox:hover .removeExistingImg,
    .newImageBox:hover .removeNewImg{ opacity:1; }

    .upload-box{
        width:100%; min-height:190px; border:2px dashed var(--border); border-radius:14px;
        display:flex; flex-direction:column; justify-content:center; align-items:center;
        cursor:pointer; background:var(--paper); transition:.2s; text-align:center; padding:28px;
    }
    .upload-box:hover, .upload-box.dragover{ border-color:var(--accent); background:var(--accent-soft); }
    .upload-icon{
        width:56px; height:56px; border-radius:50%; background:var(--accent); color:#fff;
        display:flex; align-items:center; justify-content:center; font-size:26px; margin-bottom:14px;
    }
    .upload-box h5{ font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:1rem; margin:0 0 4px; color:var(--ink); }
    .upload-box p{ font-size:.8rem; color:var(--ink-soft); margin:0 0 2px; }
    .upload-box small{ font-size:.75rem; color:var(--muted); }
    .browse-text{ color:var(--accent); font-weight:700; }
    .upload-tag{ display:inline-block; background:var(--surface); border:1px solid var(--border); color:var(--ink-soft); font-size:.68rem; font-weight:600; padding:3px 9px; border-radius:999px; margin:3px 3px 0; }

    .empty-alert{ font-size:.8rem; color:var(--muted); text-align:center; padding:18px; border:1px dashed var(--border); border-radius:12px; background:var(--paper); }

    .btn-ghost{ border:1px solid var(--border); background:var(--surface); color:var(--ink-soft); border-radius:9px; padding:9px 18px; font-size:.85rem; font-weight:600; }
    .btn-ghost:hover{ border-color:var(--ink); color:var(--ink); }
    .btn-solid{ border:1px solid var(--ink); background:var(--ink); color:#fff; border-radius:9px; padding:9px 18px; font-size:.85rem; font-weight:600; display:inline-flex; align-items:center; gap:6px; }
    .btn-solid:hover{ background:#000; }

    @media (max-width:767px){
        #imagesPage{ padding:18px; }
        .ad-gallery{ grid-template-columns:1fr; }
        .ad-info-grid{ grid-template-columns:1fr; }
    }
</style>

<div class="pc-container">
    <div class="pc-content">
        <div id="imagesPage">

            <!-- HEADER -->
            <div class="dash-head">
                <div>
                    <span class="eyebrow">Marketplace overview</span>
                    <h4>Manage Images</h4>
                    <div class="sub">Review listings and manage advertisement images</div>
                </div>
            </div>

            @if(session('success'))
                <div class="flash-banner"><i class="ti ti-check"></i> {{ session('success') }}</div>
            @endif

            <!-- TOOLBAR -->
            <div class="toolbar-panel">
                <div class="search-wrap">
                    <i class="ti ti-search"></i>
                    <input type="text" id="adSearch" class="search-input" placeholder="Search this page&hellip;">
                </div>
            </div>

            <!-- TABLE -->
            <div class="panel">
                <div class="panel-head">
                    <h6>All advertisements</h6>
                    <span class="note">
                        @if(method_exists($ads, 'total'))
                            Showing {{ $ads->firstItem() ?? 0 }}&ndash;{{ $ads->lastItem() ?? 0 }} of {{ number_format($ads->total()) }}
                        @else
                            {{ $ads->count() }} ads
                        @endif
                    </span>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="ads-table" id="myTable">
                            <thead>
                                <tr>
                                    <th>Images</th>
                                    <th>Ad Title</th>
                                    <th>Category</th>
                                    <th width="180">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ads as $ad)
                                <tr>
                                    <td>
                                        <div class="img-strip">
                                            @if($ad->images && count($ad->images))
                                                @foreach($ad->images as $img)
                                                    <img src="{{ asset('uploads/ads/'.$img) }}">
                                                @endforeach
                                            @else
                                                <span class="no-image">No image</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <a href="/ad/{{ $ad->slug }}" target="_blank" class="ad-title-link">{{ $ad->title ?? 'N/A' }}</a>
                                    </td>
                                    <td>
                                        <span class="detail-cat">{{ $ad->category->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>


                                        <div class="actions-cell">
                                            <button class="icon-btn" data-bs-toggle="modal" data-bs-target="#viewModal{{ $ad->id }}">
                                                <i class="ti ti-eye"></i>
                                            </button>
                                            <button class="icon-btn accent editAdBtn" data-bs-toggle="modal" data-bs-target="#editAdModal{{ $ad->id }}">
                                                <i class="ti ti-pencil"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- VIEW MODAL -->
                                <div class="modal fade brand-modal" id="viewModal{{ $ad->id }}">
                                    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                                        <div class="modal-content border-0">
                                            <div class="modal-header">
                                                <h5>Advertisement #{{ $ad->id }}</h5>
                                                <button type="button" class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row g-4">
                                                    <div class="col-lg-5">
                                                        <div class="ad-gallery">
                                                            @if($ad->images && count($ad->images))
                                                                @foreach($ad->images as $img)
                                                                    <img src="{{ asset('uploads/ads/'.$img) }}">
                                                                @endforeach
                                                            @else
                                                                <div class="empty-note">No images uploaded</div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-7">
                                                        <h2 class="ad-title">{{ $ad->title }}</h2>
                                                        <div class="ad-desc">{!! $ad->description !!}</div>
                                                        <hr class="ad-divider">
                                                        <div class="ad-info-grid">
                                                            <div>
                                                                <div class="ud-label">Phone</div>
                                                                <div class="ud-value">{{ $ad->phone_number ?? '-' }}</div>
                                                            </div>
                                                            <div>
                                                                <div class="ud-label">WhatsApp</div>
                                                                <div class="ud-value">{{ $ad->whatsapp_number ?? '-' }}</div>
                                                            </div>
                                                        </div>
                                                        <div class="ud-label mb-2">Locations</div>
                                                        <div>
                                                            @if($ad->locations && count($ad->locations))
                                                                @foreach($ad->locations as $item)
                                                                    <span class="loc-pill">{{ $item }}</span>
                                                                @endforeach
                                                            @else
                                                                <span class="ud-value">-</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- EDIT MODAL -->
                                <div class="modal fade brand-modal" id="editAdModal{{ $ad->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                                        <div class="modal-content border-0">

                                            <div class="modal-header">
                                                <div>
                                                    <h4>Edit Advertisement</h4>
                                                    <small>Manage your images easily</small>
                                                </div>
                                                <button type="button" class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
                                            </div>

                                            <div class="modal-body">

                                                <input type="hidden" class="edit_ad_id" value="{{ $ad->id }}">

                                                <div class="section-label"><span class="dot"></span> Current Images</div>

                                                <div class="row g-3 existingImagesWrap">

                                                    @if($ad->images && count($ad->images))

                                                        @foreach($ad->images as $img)

                                                        <div class="col-lg-3 col-md-4 col-6">

                                                            <div class="existingImageBox" data-img="{{ $img }}">
                                                                <img src="{{ asset('uploads/ads/'.$img) }}">
                                                                <button type="button" class="removeExistingImg">
                                                                    <i class="ti ti-x"></i>
                                                                </button>
                                                            </div>

                                                        </div>

                                                        @endforeach

                                                    @else

                                                        <div class="col-12">
                                                            <div class="empty-alert">No images available</div>
                                                        </div>

                                                    @endif

                                                </div>

                                                <hr class="ad-divider">

                                                <div class="section-label"><span class="dot"></span> Upload New Images</div>

                                                <div class="upload-area">
                                                    <input type="file" class="newImagesInput" id="newImages{{ $ad->id }}" multiple accept="image/*" hidden>

                                                    <label for="newImages{{ $ad->id }}" class="upload-box">

                                                        <div class="upload-icon">
                                                            <i class="ti ti-cloud-upload"></i>
                                                        </div>

                                                        <h5>Upload Images</h5>
                                                        <p>Drag &amp; drop your images here</p>
                                                        <small>or <span class="browse-text">Browse Files</span></small>

                                                        <div class="mt-2">
                                                            <span class="upload-tag">JPG</span>
                                                            <span class="upload-tag">PNG</span>
                                                            <span class="upload-tag">WEBP</span>
                                                            <span class="upload-tag">Multiple images supported</span>
                                                        </div>

                                                    </label>
                                                </div>

                                                <div class="row g-3 newImagesPreview mt-1"></div>

                                            </div>

                                            <div class="modal-footer">
                                                <button class="btn-ghost" data-bs-dismiss="modal">Cancel</button>
                                                <button class="btn-solid saveAdBtn"><i class="ti ti-check"></i> Save Changes</button>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                @empty
                                <tr><td colspan="4" class="empty-note">No advertisements found</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $ads->links() }}
                </div>
            </div>

        </div>
    </div>
</div>

<script>

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

/* DATATABLE + CUSTOM SEARCH */
let imagesTable;
$(document).ready(function () {
    imagesTable = $('#myTable').DataTable({
        dom: '<"dt-top"l>rt'
    });

    $('#adSearch').on('keyup', function () {
        imagesTable.search(this.value).draw();
    });
});

/* ===== EDIT AD: TRACK REMOVED IMAGES PER MODAL ===== */
$(document).on('click', '.removeExistingImg', function () {
    let box = $(this).closest('.existingImageBox');
    let modal = $(this).closest('.modal');

    let removed = modal.data('removedImages') || [];
    removed.push(box.data('img'));
    modal.data('removedImages', removed);

    box.closest('.col-lg-3, .col-md-4, .col-6').remove();
});

/* ===== EDIT AD: PREVIEW NEW IMAGES BEFORE UPLOAD ===== */
$(document).on('change', '.newImagesInput', function () {
    let modal = $(this).closest('.modal');
    let previewWrap = modal.find('.newImagesPreview');

    previewWrap.empty();

    let files = this.files;

    Array.from(files).forEach(function (file, index) {

        let reader = new FileReader();
        reader.onload = function (e) {
            previewWrap.append(`
<div class="col-lg-3 col-md-4 col-6">
    <div class="newImageBox" data-index="${index}">
        <img src="${e.target.result}">
        <button type="button" class="removeNewImg">
            <i class="ti ti-x"></i>
        </button>
    </div>
</div>
`);
        };
        reader.readAsDataURL(file);
    });
});

/* Remove a newly added (not yet uploaded) image preview */
$(document).on('click', '.removeNewImg', function () {
    let modal = $(this).closest('.modal');
    let input = modal.find('.newImagesInput')[0];
    let indexToRemove = parseInt($(this).closest('.newImageBox').data('index'));

    let dt = new DataTransfer();
    Array.from(input.files).forEach(function (file, i) {
        if (i !== indexToRemove) dt.items.add(file);
    });
    input.files = dt.files;

    $(this).closest('.col-lg-3, .col-md-4, .col-6').remove();
});

/* ===== SAVE EDITED AD ===== */
$(document).on('click', '.saveAdBtn', function () {
    let modal = $(this).closest('.modal');
    let id = modal.find('.edit_ad_id').val();

    let formData = new FormData();
    formData.append('removed_images', JSON.stringify(modal.data('removedImages') || []));

    let fileInput = modal.find('.newImagesInput')[0];
    if (fileInput && fileInput.files.length) {
        Array.from(fileInput.files).forEach(function (file) {
            formData.append('new_images[]', file);
        });
    }

    if ($('.upload-loader').length) {
        $('.upload-loader').css('display', 'flex');
    }

    $.ajax({
        url: '/admin/ads/update/' + id,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function () {
            $('.upload-loader').hide();
            Swal.fire({
                icon: 'success',
                title: 'Ad Updated',
                timer: 1200,
                showConfirmButton: false
            }).then(() => location.reload());
        },
        error: function () {
            $('.upload-loader').hide();
            Swal.fire('Error', 'Something went wrong', 'error');
        }
    });
});

/* DRAG & DROP UPLOAD */
$(document).on('dragover', '.upload-box', function (e) {
    e.preventDefault();
    $(this).addClass('dragover');
});

$(document).on('dragleave', '.upload-box', function () {
    $(this).removeClass('dragover');
});

$(document).on('drop', '.upload-box', function (e) {
    e.preventDefault();
    $(this).removeClass('dragover');

    let files = e.originalEvent.dataTransfer.files;
    let input = $(this).closest('.upload-area').find('.newImagesInput')[0];

    input.files = files;
    $(input).trigger('change');
});
</script>

@endsection