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
    #adsPage{
        font-family:'Inter',system-ui,sans-serif; color:var(--ink);
        background:var(--paper); padding:28px; border-radius:18px;
    }
    #adsPage .eyebrow{ font-size:.7rem; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); font-weight:600; }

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
    .toolbar-actions{ display:flex; gap:10px; flex-wrap:wrap; }
    .toolbar-btn{ display:inline-flex; align-items:center; gap:7px; border:1px solid var(--border); background:var(--surface); color:var(--ink); border-radius:8px; padding:8px 14px; font-size:.82rem; font-weight:500; cursor:pointer; }
    .toolbar-btn:hover{ border-color:var(--ink); }
    .toolbar-btn.danger{ color:var(--critical); border-color:#EFDAD1; }
    .toolbar-btn.danger:hover{ border-color:var(--critical); }
    .toolbar-btn.good{ color:var(--good); border-color:#BFE6D2; }
    .toolbar-btn.good:hover{ border-color:var(--good); }
    .toolbar-btn.warn{ color:#9A7B12; border-color:#F3E3B8; }
    .toolbar-btn.warn:hover{ border-color:#9A7B12; }
    .toolbar-btn.accent{ color:var(--accent); border-color:#FFD9C9; }
    .toolbar-btn.accent:hover{ border-color:var(--accent); }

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

    .ad-id{ color:var(--ink-soft); font-weight:600; }

    .img-strip{ display:flex; gap:6px; flex-wrap:wrap; max-width:150px; }
    .img-strip img{ width:44px; height:44px; object-fit:cover; border-radius:8px; border:1px solid var(--border); transition:.15s; }
    .img-strip img:hover{ transform:scale(1.6); position:relative; z-index:5; box-shadow:0 6px 16px rgba(27,29,36,.25); }
    .no-image{ font-size:.72rem; color:var(--muted); font-style:italic; }

    .user-cell{ display:flex; align-items:center; gap:10px; }
    .avatar-chip{ width:32px; height:32px; border-radius:50%; background:var(--accent-soft); color:var(--accent); font-weight:700; font-size:.8rem; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-family:'Space Grotesk',sans-serif; }
    .user-name{ font-weight:600; }
    .user-email{ color:var(--ink-soft); font-size:.8rem; }

    .detail-cat{ font-weight:600; }
    .detail-kw{ color:var(--ink-soft); font-size:.78rem; }

    /* star / featured button */
    .icon-btn{ width:32px; height:32px; display:inline-flex; align-items:center; justify-content:center; border:1px solid var(--border); border-radius:8px; color:var(--ink-soft); background:var(--surface); font-size:.95rem; transition:.15s; }
    .icon-btn:hover{ border-color:var(--ink); color:var(--ink); }
    .icon-btn.danger:hover{ border-color:var(--critical); color:var(--critical); }
    .icon-btn.good:hover{ border-color:var(--good); color:var(--good); }
    .star-btn{ width:auto; min-width:32px; padding:0 9px; gap:5px; font-size:.8rem; font-weight:700; }
    .star-btn.active{ background:#FFF7E6; border-color:#F3D9A0; color:#9A7B12; }

    /* status select */
    .status-select{ border:1px solid var(--border); border-radius:8px; padding:7px 10px; font-size:.8rem; font-weight:600; background:var(--surface); color:var(--ink); min-width:120px; }
    .status-select:focus{ outline:none; }
    .status-select.st-active{ border-color:#BFE6D2; color:var(--good); background:#F3FBF7; }
    .status-select.st-blocked{ border-color:#EFDAD1; color:var(--critical); background:#FDF3EF; }
    .status-select.st-pending{ border-color:#F3E3B8; color:#9A7B12; background:#FFFBF0; }

    /* ══════════════════════════════════════════════════════
       APPROVAL — badge + accept/reject controls + reason note
       ══════════════════════════════════════════════════════ */
    .approval-wrap{ display:flex; align-items:center; gap:8px; flex-wrap:wrap; min-width:190px; }

    .approval-badge{
        display:inline-flex; align-items:center; gap:5px;
        padding:5px 11px; border-radius:50px;
        font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.03em;
        white-space:nowrap; border:1px solid transparent;
    }
    .approval-badge i{ font-size:.75rem; }
    .approval-badge.ap-pending  { background:#FFFBF0; color:#9A7B12; border-color:#F3E3B8; }
    .approval-badge.ap-approved{ background:#F3FBF7; color:var(--good); border-color:#BFE6D2; }
    .approval-badge.ap-rejected{ background:#FDF3EF; color:var(--critical); border-color:#EFDAD1; }

    .approval-actions{ display:inline-flex; border:1px solid var(--border); border-radius:8px; overflow:hidden; }
    .approval-actions .icon-btn{
        width:30px; height:28px; border:none; border-radius:0;
        background:var(--surface); font-size:.8rem;
    }
    .approval-actions .icon-btn + .icon-btn{ border-left:1px solid var(--border); }
    .approval-actions .icon-btn:hover:not(:disabled){ background:var(--paper); }
    .approval-actions .approveBtn:hover:not(:disabled){ color:var(--good); }
    .approval-actions .rejectBtn:hover:not(:disabled){ color:var(--critical); }
    .approval-actions .icon-btn:disabled{ cursor:default; }
    .approval-actions .approveBtn:disabled{ background:var(--good); color:#fff; }
    .approval-actions .rejectBtn:disabled{ background:var(--critical); color:#fff; }

    /* rejection reason note */
    .rejection-note{
        display:flex; align-items:flex-start; gap:6px;
        background:#FDF3EF; border:1px solid #EFDAD1; border-radius:8px;
        padding:6px 8px; margin-top:6px; width:100%; max-width:210px;
    }
    .rejection-note i.ti-message-2{ color:var(--critical); font-size:.78rem; margin-top:1px; flex-shrink:0; }
    .rejection-note-text{
        font-size:.72rem; line-height:1.35; color:var(--critical);
        display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical;
        overflow:hidden; flex:1; cursor:default;
    }
    .rejection-edit-btn{
        border:none; background:transparent; color:var(--critical); opacity:.55;
        width:18px; height:18px; flex-shrink:0; display:inline-flex; align-items:center; justify-content:center;
        font-size:.68rem; border-radius:4px; transition:.15s;
    }
    .rejection-edit-btn:hover{ opacity:1; background:rgba(173,66,36,.1); }

    /* approval badge (NEW) — old rule kept above; approvalBadge modifier target for JS */
    .approvalBadge{ cursor:default; }

    .actions-cell{ display:flex; gap:6px; }

    /* pagination */
    #adsPage .pagination{ margin:14px 0 0; }
    #adsPage .page-link{ border:1px solid var(--border) !important; color:var(--ink-soft) !important; border-radius:7px !important; margin-left:4px; font-size:.82rem; }
    #adsPage .page-item.active .page-link{ background:var(--ink) !important; border-color:var(--ink) !important; color:#fff !important; }
    #adsPage .page-item.disabled .page-link{ opacity:.4; }

    /* datatables overrides */
    #adsPage .dt-top{ display:flex; justify-content:flex-end; padding:2px 0 10px; }
    #adsPage .dataTables_length select{ border:1px solid var(--border); border-radius:7px; padding:4px 8px; font-size:.8rem; background:var(--surface); color:var(--ink-soft); }
    #adsPage .dataTables_info{ display:none; }
    #adsPage .dataTables_paginate{ display:none; }

    /* modal restyle (shared brand-modal look) */
    .brand-modal .modal-content{ background:var(--paper); border:none; border-radius:16px; overflow:hidden; box-shadow:0 24px 60px -12px rgba(27,29,36,.35); }
    .brand-modal .modal-header{ background:var(--ink); border:none; padding:18px 26px; position:sticky; top:0; z-index:5; }
    .brand-modal .modal-header h4, .brand-modal .modal-header h5{ font-family:'Space Grotesk',sans-serif; font-weight:700; margin:0; color:#fff; font-size:1.2rem; }
    .brand-modal .modal-body{ background:var(--paper); padding:26px; }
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

    @media (max-width:767px){
        #adsPage{ padding:18px; }
        .ad-gallery{ grid-template-columns:1fr; }
        .ad-info-grid{ grid-template-columns:1fr; }
    }
</style>

<div class="pc-container">
    <div class="pc-content">
        <div id="adsPage">

            <!-- HEADER -->
            <div class="dash-head">
                <div>
                    <span class="eyebrow">Marketplace overview</span>
                    <h4>Manage Advertisements</h4>
                    <div class="sub">Review, moderate and feature listings</div>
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
                <div class="toolbar-actions">
                    <label class="toolbar-btn" style="cursor:pointer;">
                        <input type="checkbox" id="selectAllAds" style="margin-right:2px;"> Select all
                    </label>
                    <button class="toolbar-btn good" id="bulkApproveAds"><i class="ti ti-check"></i> Approve selected</button>
                    <button class="toolbar-btn warn" id="bulkRejectAds"><i class="ti ti-x"></i> Reject selected</button>
                    <button class="toolbar-btn accent" id="bulkHomepageAds"><i class="ti ti-star"></i> Add to homepage</button>
                    <button class="toolbar-btn danger" id="bulkDeleteAds"><i class="ti ti-trash"></i> Delete selected</button>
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
                                    <th width="34"></th>
                                    <th>Featured</th>
                                    <th>ID</th>
                                    <th>Images</th>
                                    <th>User</th>
                                    <th>Details</th>
                                    <th>Approval</th>
                                    <th>Status</th>
                                    <th width="140">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ads as $ad)
                                <tr>
                                    <td><input type="checkbox" class="adCheckbox" value="{{ $ad->id }}"></td>
                                    <td>
                                        @if($ad->is_featured)
                                            <button class="icon-btn star-btn active starBtn" data-id="{{ $ad->id }}" title="Remove from homepage">
                                                <i class="ti ti-star-filled"></i>{{ $ad->featured_order }}
                                            </button>
                                        @else
                                            <button class="icon-btn star-btn starBtn" data-id="{{ $ad->id }}" title="Add to homepage">
                                                <i class="ti ti-star"></i>
                                            </button>
                                        @endif
                                    </td>
                                    <td class="ad-id">#{{ $ad->id }}</td>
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
                                        <div class="user-cell">
                                            <div class="avatar-chip">{{ strtoupper(substr($ad->user->name ?? '?', 0, 1)) }}</div>
                                            <div>
                                                <div class="user-name">{{ $ad->user->name ?? 'N/A' }}</div>
                                                <div class="user-email">{{ $ad->user->email ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="detail-cat">{{ $ad->category->name ?? 'N/A' }}</div>
                                        <div class="detail-kw">{{ $ad->keyword ?? 'N/A' }}</div>
                                    </td>
                                    <td>
                                        @php $approval = $ad->approval_status ?? 'pending'; @endphp
                                        <div class="approval-wrap">
                                            <span class="approval-badge ap-{{ $approval }} approvalBadge" data-id="{{ $ad->id }}">
                                                @if($approval === 'approved')
                                                    <i class="ti ti-check"></i> Approved
                                                @elseif($approval === 'rejected')
                                                    <i class="ti ti-x"></i> Rejected
                                                @else
                                                    <i class="ti ti-clock"></i> Pending
                                                @endif
                                            </span>
                                            <div class="approval-actions">
                                                <button class="icon-btn good approveBtn" data-id="{{ $ad->id }}" title="Accept this ad" {{ $approval === 'approved' ? 'disabled' : '' }}>
                                                    <i class="ti ti-check"></i>
                                                </button>
                                                <button class="icon-btn danger rejectBtn" data-id="{{ $ad->id }}" data-reason="{{ $ad->rejection_reason }}" title="Reject this ad" {{ $approval === 'rejected' ? 'disabled' : '' }}>
                                                    <i class="ti ti-x"></i>
                                                </button>
                                            </div>
                                            @if($approval === 'rejected' && $ad->rejection_reason)
                                                <div class="rejection-note">
                                                    <i class="ti ti-message-2"></i>
                                                    <span class="rejection-note-text" title="{{ $ad->rejection_reason }}">{{ $ad->rejection_reason }}</span>
                                                    <button type="button" class="rejection-edit-btn editReasonBtn" data-id="{{ $ad->id }}" data-reason="{{ $ad->rejection_reason }}" title="Edit reason">
                                                        <i class="ti ti-pencil"></i>
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <select class="status-select st-{{ strtolower($ad->status) }} changeStatus" data-id="{{ $ad->id }}">
                                            <option value="Active" {{ $ad->status == 'Active' ? 'selected' : '' }}>Active</option>
                                            <option value="Blocked" {{ $ad->status == 'Blocked' ? 'selected' : '' }}>Blocked</option>
                                            <option value="Pending" {{ $ad->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        </select>
                                    </td>
                                    <td>
                                        <div class="actions-cell">
                                            <a class="icon-btn" href="{{ route('admin.ads.edit', $ad->id) }}" title="Edit"><i class="ti ti-edit"></i></a>
                                            <button class="icon-btn" data-bs-toggle="modal" data-bs-target="#viewModal{{ $ad->id }}" title="View"><i class="ti ti-eye"></i></button>
                                            <button class="icon-btn danger deleteBtn" data-id="{{ $ad->id }}" title="Delete"><i class="ti ti-trash"></i></button>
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

                                @empty
                                <tr><td colspan="9" class="empty-note">No advertisements found</td></tr>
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
let adsTable;
$(document).ready(function () {
    adsTable = $('#myTable').DataTable({
        dom: '<"dt-top"l>rt'
    });

    $('#adSearch').on('keyup', function () {
        adsTable.search(this.value).draw();
    });
});

/* STATUS CHANGE */
$(document).on('change', '.changeStatus', function () {
    let select = $(this);
    let id = select.data('id');
    let status = select.val();

    select.removeClass('st-active st-blocked st-pending').addClass('st-' + status.toLowerCase());

    $('.upload-loader').css('display', 'flex');

    $.ajax({
        url: '/admin/ads/status',
        type: 'POST',
        data: { id: id, status: status },
        success: function () {
            $('.upload-loader').hide();
            Swal.fire({ icon: 'success', title: 'Status Updated', timer: 1500, showConfirmButton: false });
        }
    });
});

/* ==========================================================
   APPROVAL — ACCEPT / REJECT (single ad)
   ========================================================== */
function setApprovalBadge($row, approval) {
    let $badge = $row.find('.approvalBadge');
    $badge.removeClass('ap-pending ap-approved ap-rejected').addClass('ap-' + approval);

    let icon = approval === 'approved' ? 'ti-check' : (approval === 'rejected' ? 'ti-x' : 'ti-clock');
    let label = approval === 'approved' ? 'Approved' : (approval === 'rejected' ? 'Rejected' : 'Pending');
    $badge.html('<i class="ti ' + icon + '"></i> ' + label);

    $row.find('.approveBtn').prop('disabled', approval === 'approved');
    $row.find('.rejectBtn').prop('disabled', approval === 'rejected');
}

function renderRejectionNote($row, reason) {
    $row.find('.rejection-note').remove();

    if (!reason) return;

    let esc = $('<div>').text(reason).html();
    let id  = $row.find('.rejectBtn').data('id');

    let $note = $(`
        <div class="rejection-note">
            <i class="ti ti-message-2"></i>
            <span class="rejection-note-text" title="${esc}">${esc}</span>
            <button type="button" class="rejection-edit-btn editReasonBtn" data-id="${id}" data-reason="${esc}" title="Edit reason">
                <i class="ti ti-pencil"></i>
            </button>
        </div>
    `);

    $row.find('.approval-wrap').append($note);
    $row.find('.rejectBtn').data('reason', reason).attr('data-reason', reason);
}

function askRejectionReason(defaultValue) {
    return Swal.fire({
        title: 'Reject this ad?',
        input: 'textarea',
        inputLabel: 'Reason (optional, shown to internal team only)',
        inputPlaceholder: 'e.g. inappropriate images, incomplete details...',
        inputValue: defaultValue || '',
        showCancelButton: true,
        confirmButtonColor: '#AD4224',
        confirmButtonText: 'Reject'
    });
}

$(document).on('click', '.approveBtn', function () {
    let id = $(this).data('id');
    let $row = $(this).closest('tr');

    $.ajax({
        url: '/admin/ads/approval',
        type: 'POST',
        data: { id: id, action: 'approved' },
        success: function (res) {
            setApprovalBadge($row, 'approved');
            renderRejectionNote($row, null);
            Swal.fire({ icon: 'success', title: 'Advertisement approved', timer: 1200, showConfirmButton: false });
        },
        error: function () {
            Swal.fire({ icon: 'error', title: 'Could not approve ad' });
        }
    });
});

$(document).on('click', '.rejectBtn', function () {
    let id = $(this).data('id');
    let $row = $(this).closest('tr');

    askRejectionReason('').then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/ads/approval',
                type: 'POST',
                data: { id: id, action: 'rejected', reason: result.value || '' },
                success: function () {
                    setApprovalBadge($row, 'rejected');
                    renderRejectionNote($row, result.value || '');
                    Swal.fire({ icon: 'success', title: 'Advertisement rejected', timer: 1200, showConfirmButton: false });
                },
                error: function () {
                    Swal.fire({ icon: 'error', title: 'Could not reject ad' });
                }
            });
        }
    });
});

/* EDIT AN EXISTING REJECTION REASON, WITHOUT LEAVING THE PAGE */
$(document).on('click', '.editReasonBtn', function (e) {
    e.stopPropagation();
    let id = $(this).data('id');
    let currentReason = $(this).data('reason');
    let $row = $(this).closest('tr');

    askRejectionReason(currentReason).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/ads/approval',
                type: 'POST',
                data: { id: id, action: 'rejected', reason: result.value || '' },
                success: function () {
                    setApprovalBadge($row, 'rejected');
                    renderRejectionNote($row, result.value || '');
                    Swal.fire({ icon: 'success', title: 'Reason updated', timer: 1200, showConfirmButton: false });
                },
                error: function () {
                    Swal.fire({ icon: 'error', title: 'Could not update reason' });
                }
            });
        }
    });
});

/* DELETE */
$(document).on('click', '.deleteBtn', function () {
    let id = $(this).data('id');

    Swal.fire({
        title: 'Are you sure?',
        text: 'Advertisement will be deleted',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#AD4224',
        confirmButtonText: 'Delete'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/ads/delete/' + id,
                type: 'DELETE',
                success: function () {
                    location.reload();
                }
            });
        }
    });
});

/* FEATURED ADS */
$(document).on('click', '.starBtn', function () {
    let id = $(this).data('id');

    $.ajax({
        url: '/admin/ads/star/' + id,
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content') },
        success: function (response) {
            if (response.status == false) {
                Swal.fire({ icon: 'error', title: response.message });
                return;
            }

            Swal.fire({ icon: 'success', title: 'Homepage Updated', timer: 1200, showConfirmButton: false });
            setTimeout(() => { location.reload(); }, 1200);
        }
    });
});

/* SELECT ALL */
$("#selectAllAds").change(function () {
    $(".adCheckbox").prop('checked', $(this).prop('checked'));
});

function getSelectedAds() {
    let ids = [];
    $(".adCheckbox:checked").each(function () { ids.push($(this).val()); });
    return ids;
}

/* BULK DELETE */
$("#bulkDeleteAds").click(function () {
    let ids = getSelectedAds();

    if (ids.length == 0) {
        Swal.fire('Error', 'Select Ads First', 'error');
        return;
    }

    Swal.fire({
        title: 'Delete Selected Ads?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#AD4224'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('/admin/ads/bulk-delete', {
                _token: '{{ csrf_token() }}',
                ids: ids
            }, function () {
                Swal.fire('Deleted', 'Ads deleted successfully', 'success').then(() => {
                    location.reload();
                });
            });
        }
    });
});

/* BULK APPROVE */
$("#bulkApproveAds").click(function () {
    let ids = getSelectedAds();

    if (ids.length == 0) {
        Swal.fire('Error', 'Select Ads First', 'error');
        return;
    }

    $.post('/admin/ads/bulk-status', {
        _token: '{{ csrf_token() }}',
        ids: ids,
        status: 'approved'
    }, function () {
        Swal.fire('Success', 'Ads Approved', 'success').then(() => {
            location.reload();
        });
    });
});

/* BULK REJECT */
$("#bulkRejectAds").click(function () {
    let ids = getSelectedAds();

    if (ids.length == 0) {
        Swal.fire('Error', 'Select Ads First', 'error');
        return;
    }

    $.post('/admin/ads/bulk-status', {
        _token: '{{ csrf_token() }}',
        ids: ids,
        status: 'rejected'
    }, function () {
        Swal.fire('Success', 'Ads Rejected', 'success').then(() => {
            location.reload();
        });
    });
});

/* BULK HOMEPAGE */
$("#bulkHomepageAds").click(function () {
    let ids = getSelectedAds();

    if (ids.length == 0) {
        Swal.fire('Error', 'Select Ads First', 'error');
        return;
    }

    $.post('/admin/ads/bulk-homepage', {
        _token: '{{ csrf_token() }}',
        ids: ids
    }, function () {
        Swal.fire('Success', 'Selected Ads Added To Homepage', 'success').then(() => {
            location.reload();
        });
    });
});
</script>

@endsection
