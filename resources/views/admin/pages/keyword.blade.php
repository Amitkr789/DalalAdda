@extends('admin.layouts.app')

@section('title', 'Manage Keywords')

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
    #keywordsPage{
        font-family:'Inter',system-ui,sans-serif; color:var(--ink);
        background:var(--paper); padding:28px; border-radius:18px;
    }
    #keywordsPage .eyebrow{ font-size:.7rem; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); font-weight:600; }

    /* header */
    .dash-head{ display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:14px; margin-bottom:20px; }
    .dash-head h4{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.6rem; color:var(--ink); margin:0 0 2px; }
    .dash-head .sub{ color:var(--ink-soft); font-size:.85rem; }

    .btn-solid{ border:1px solid var(--ink); background:var(--ink); color:#fff; border-radius:9px; padding:10px 20px; font-size:.85rem; font-weight:600; display:inline-flex; align-items:center; gap:7px; }
    .btn-solid:hover{ background:#000; color:#fff; }
    .btn-solid.accent{ background:var(--accent); border-color:var(--accent); }
    .btn-solid.accent:hover{ background:#e8451f; }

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

    .kw-id{ color:var(--ink-soft); font-weight:600; }
    .kw-name{ font-weight:600; }
    .plan-chip{ display:inline-block; background:var(--accent-soft); color:var(--accent); padding:4px 12px; border-radius:999px; font-size:.75rem; font-weight:600; text-transform:capitalize; }
    .boost-chip{ display:inline-block; background:#FFF7E6; color:#9A7B12; padding:4px 10px; border-radius:999px; font-size:.75rem; font-weight:700; }
    .dash{ color:var(--muted); }

    .status-pill{ display:inline-flex; align-items:center; gap:6px; font-size:.75rem; font-weight:600; padding:4px 12px; border-radius:999px; }
    .status-pill.on{ background:#F3FBF7; color:var(--good); border:1px solid #BFE6D2; }
    .status-pill.off{ background:#FDF3EF; color:var(--critical); border:1px solid #EFDAD1; }
    .status-pill .dot{ width:6px; height:6px; border-radius:50%; background:currentColor; }

    .icon-btn{ display:inline-flex; align-items:center; gap:6px; border:1px solid var(--border); background:var(--surface); color:var(--ink); border-radius:8px; padding:7px 12px; font-size:.78rem; font-weight:600; cursor:pointer; }
    .icon-btn:hover{ border-color:var(--ink); }
    .icon-btn.dark{ background:var(--ink); color:#fff; border-color:var(--ink); }
    .icon-btn.dark:hover{ background:#000; }
    .icon-btn.danger{ color:var(--critical); border-color:#EFDAD1; }
    .icon-btn.danger:hover{ border-color:var(--critical); }
    .actions-cell{ display:flex; gap:6px; flex-wrap:wrap; }

    /* pagination */
    #keywordsPage .pagination{ margin:14px 0 0; }
    #keywordsPage .page-link{ border:1px solid var(--border) !important; color:var(--ink-soft) !important; border-radius:7px !important; margin-left:4px; font-size:.82rem; }
    #keywordsPage .page-item.active .page-link{ background:var(--ink) !important; border-color:var(--ink) !important; color:#fff !important; }
    #keywordsPage .page-item.disabled .page-link{ opacity:.4; }

    /* datatables overrides */
    #keywordsPage .dt-top{ display:flex; justify-content:flex-end; padding:2px 0 10px; }
    #keywordsPage .dataTables_length select{ border:1px solid var(--border); border-radius:7px; padding:4px 8px; font-size:.8rem; background:var(--surface); color:var(--ink-soft); }
    #keywordsPage .dataTables_info{ display:none; }
    #keywordsPage .dataTables_paginate{ display:none; }

    .empty-note{ font-size:.8rem; color:var(--muted); text-align:center; padding:24px 0; }

    /* modal restyle (shared brand-modal look) */
    .brand-modal .modal-content{ background:var(--paper); border:none; border-radius:16px; overflow:hidden; box-shadow:0 24px 60px -12px rgba(27,29,36,.35); }
    .brand-modal .modal-header{ background:var(--ink); border:none; padding:18px 26px; }
    .brand-modal .modal-header h5{ font-family:'Space Grotesk',sans-serif; font-weight:700; margin:0; color:#fff; font-size:1.15rem; }
    .brand-modal .modal-body{ background:var(--paper); padding:24px 26px; }
    .btn-close-custom{ width:34px; height:34px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; background:rgba(255,255,255,.08); border:none; color:#fff; font-size:1.35rem; line-height:1; padding:0; }
    .btn-close-custom:hover{ background:rgba(255,255,255,.18); }

    .form-label-brand{ font-size:.72rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:600; margin-bottom:6px; display:block; }
    .form-control-brand, .form-select-brand{
        width:100%; border:1px solid var(--border); border-radius:9px; padding:10px 12px;
        font-size:.87rem; color:var(--ink); background:var(--surface);
    }
    .form-control-brand:focus, .form-select-brand:focus{ outline:none; border-color:var(--ink); }
    .field-group{ margin-bottom:16px; }
    .field-hint{ font-size:.74rem; color:var(--muted); font-weight:500; margin-left:4px; }
    .field-row{ display:grid; grid-template-columns:1fr 1fr; gap:14px; }

    @media (max-width:767px){
        #keywordsPage{ padding:18px; }
        .field-row{ grid-template-columns:1fr; }
    }
</style>

<div class="pc-container">
    <div class="pc-content">
        <div id="keywordsPage">

            <!-- HEADER -->
            <div class="dash-head">
                <div>
                    <span class="eyebrow">Promotion settings</span>
                    <h4>Keyword Plans</h4>
                    <div class="sub">Configure boost keywords, credits and pricing</div>
                </div>
                <button class="btn-solid accent" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="ti ti-plus"></i> Add Keyword
                </button>
            </div>

            @if(session('success'))
                <div class="flash-banner"><i class="ti ti-check"></i> {{ session('success') }}</div>
            @endif

            <!-- TOOLBAR -->
            <div class="toolbar-panel">
                <div class="search-wrap">
                    <i class="ti ti-search"></i>
                    <input type="text" id="kwSearch" class="search-input" placeholder="Search this page&hellip;">
                </div>
            </div>

            <!-- TABLE -->
            <div class="panel">
                <div class="panel-head">
                    <h6>All keyword plans</h6>
                    <span class="note">{{ $keywords->count() }} plans</span>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="ads-table" id="myTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Keyword</th>
                                    <th>Plan Key</th>
                                    <th>Credits</th>
                                    <th>Days</th>
                                    <th>Boost</th>
                                    <th>Status</th>
                                    <th width="180">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($keywords as $item)
                                <tr>
                                    <td class="kw-id">#{{ $item->id }}</td>
                                    <td class="kw-name">{{ $item->keyword }}</td>
                                    <td><span class="plan-chip">{{ $item->plan_key }}</span></td>
                                    <td>{{ $item->credits }}</td>
                                    <td>{{ $item->days }} Days</td>
                                    <td>
                                        @if($item->boost)
                                            <span class="boost-chip">{{ $item->boost }}x</span>
                                        @else
                                            <span class="dash">&mdash;</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->status == '1')
                                            <span class="status-pill on"><span class="dot"></span> Active</span>
                                        @else
                                            <span class="status-pill off"><span class="dot"></span> Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="actions-cell">
                                            <button class="icon-btn editBtn"
                                                data-id="{{ $item->id }}"
                                                data-keyword="{{ $item->keyword }}"
                                                data-credits="{{ $item->credits }}"
                                                data-days="{{ $item->days }}"
                                                data-boost="{{ $item->boost }}"
                                                data-description="{{ $item->description }}"
                                                data-status="{{ $item->status }}"
                                                data-plan_key="{{ $item->plan_key }}">
                                                <i class="ti ti-pencil"></i>
                                            </button>
                                            <button class="icon-btn danger deleteBtn" data-id="{{ $item->id }}">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="8" class="empty-note">No keyword plans found</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ============================= -->
<!-- ADD MODAL -->
<!-- ============================= -->
<div class="modal fade brand-modal" id="addModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">

<div class="modal-header">
    <h5>Add Keyword</h5>
    <button class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
</div>

<div class="modal-body">

    <div class="field-group">
        <label class="form-label-brand">Keyword Name</label>
        <input type="text" class="form-control-brand" id="keyword">
    </div>

    <div class="field-group">
        <label class="form-label-brand">Plan Key</label>
        <select id="plan_key" class="form-select-brand">
            <option value="top">Top Plan</option>
            <option value="premium">Premium Plan</option>
            <option value="combo">Combo Plan</option>
        </select>
    </div>

    <div class="field-row">
        <div class="field-group">
            <label class="form-label-brand">Credits</label>
            <input type="number" class="form-control-brand" id="credits">
        </div>
        <div class="field-group">
            <label class="form-label-brand">Days</label>
            <input type="number" class="form-control-brand" id="days">
        </div>
    </div>

    <div class="field-group">
        <label class="form-label-brand">Boost <span class="field-hint">(multiplier, e.g. 2x)</span></label>
        <input type="number" class="form-control-brand" id="boost" placeholder="e.g. 2">
    </div>

    <div class="field-group">
        <label class="form-label-brand">Description</label>
        <textarea class="form-control-brand" id="description" rows="3" placeholder="Describe what this plan offers..."></textarea>
    </div>

    <div class="field-group">
        <label class="form-label-brand">Status</label>
        <select class="form-select-brand" id="status">
            <option value="1">Active</option>
            <option value="2">Inactive</option>
        </select>
    </div>

    <button class="btn-solid accent w-100 justify-content-center" id="saveKeyword">
        Save Keyword
    </button>

</div>
</div>
</div>
</div>

<!-- ============================= -->
<!-- EDIT MODAL -->
<!-- ============================= -->
<div class="modal fade brand-modal" id="editModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">

<div class="modal-header">
    <h5>Edit Keyword</h5>
    <button class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
</div>

<div class="modal-body">

    <input type="hidden" id="edit_id">

    <div class="field-group">
        <label class="form-label-brand">Keyword Name</label>
        <input type="text" class="form-control-brand" id="edit_keyword">
    </div>

    <div class="field-group">
        <label class="form-label-brand">Plan Key</label>
        <select id="edit_plan_key" class="form-select-brand">
            <option value="top">Top Plan</option>
            <option value="premium">Premium Plan</option>
            <option value="combo">Combo Plan</option>
        </select>
    </div>

    <div class="field-row">
        <div class="field-group">
            <label class="form-label-brand">Credits</label>
            <input type="number" class="form-control-brand" id="edit_credits">
        </div>
        <div class="field-group">
            <label class="form-label-brand">Days</label>
            <input type="number" class="form-control-brand" id="edit_days">
        </div>
    </div>

    <div class="field-group">
        <label class="form-label-brand">Boost <span class="field-hint">(multiplier, e.g. 2x)</span></label>
        <input type="number" class="form-control-brand" id="edit_boost" placeholder="e.g. 2">
    </div>

    <div class="field-group">
        <label class="form-label-brand">Description</label>
        <textarea class="form-control-brand" id="edit_description" rows="3"></textarea>
    </div>

    <div class="field-group">
        <label class="form-label-brand">Status</label>
        <select class="form-select-brand" id="edit_status">
            <option value="1">Active</option>
            <option value="2">Inactive</option>
        </select>
    </div>

    <button class="btn-solid w-100 justify-content-center" id="updateKeyword">
        Update Keyword
    </button>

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

let kwTable;
$(document).ready(function () {
    kwTable = $('#myTable').DataTable({
        dom: '<"dt-top"l>rt'
    });

    $('#kwSearch').on('keyup', function () {
        kwTable.search(this.value).draw();
    });
});

/* ===================== */
/* ADD                   */
/* ===================== */
$('#saveKeyword').click(function(){
    $('.upload-loader').css('display','flex');
    $.ajax({
        url: '/admin/keywords/store',
        type: 'POST',
        data: {
            keyword:     $('#keyword').val(),
            credits:     $('#credits').val(),
            days:        $('#days').val(),
            boost:       $('#boost').val(),
            description: $('#description').val(),
            status:      $('#status').val(),
            plan_key:    $('#plan_key').val()
        },
        success: function(){
            $('.upload-loader').hide();
            Swal.fire({ icon:'success', title:'Keyword Added', timer:1500, showConfirmButton:false });
            setTimeout(() => { location.reload(); }, 1500);
        }
    });
});

/* ===================== */
/* EDIT OPEN             */
/* ===================== */
$(document).on('click', '.editBtn', function(){
    $('#edit_id').val($(this).data('id'));
    $('#edit_keyword').val($(this).data('keyword'));
    $('#edit_credits').val($(this).data('credits'));
    $('#edit_days').val($(this).data('days'));
    $('#edit_boost').val($(this).data('boost'));
    $('#edit_description').val($(this).data('description'));
    $('#edit_status').val($(this).data('status'));
    $('#edit_plan_key').val($(this).data('plan_key'));
    $('#editModal').modal('show');
});

/* ===================== */
/* UPDATE                */
/* ===================== */
$('#updateKeyword').click(function(){
    let id = $('#edit_id').val();
    $('.upload-loader').css('display','flex');
    $.ajax({
        url: '/admin/keywords/update/' + id,
        type: 'POST',
        data: {
            keyword:     $('#edit_keyword').val(),
            credits:     $('#edit_credits').val(),
            days:        $('#edit_days').val(),
            boost:       $('#edit_boost').val(),
            description: $('#edit_description').val(),
            status:      $('#edit_status').val(),
            plan_key:    $('#edit_plan_key').val()
        },
        success: function(){
            $('.upload-loader').hide();
            Swal.fire({ icon:'success', title:'Keyword Updated', timer:1500, showConfirmButton:false });
            setTimeout(() => { location.reload(); }, 1500);
        }
    });
});

/* ===================== */
/* DELETE                */
/* ===================== */
$(document).on('click', '.deleteBtn', function(){
    let id = $(this).data('id');
    Swal.fire({
        title: 'Delete Keyword?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#AD4224',
        confirmButtonText: 'Delete'
    }).then((result) => {
        if(result.isConfirmed){
            $.ajax({
                url: '/admin/keywords/delete/' + id,
                type: 'DELETE',
                success: function(){
                    Swal.fire({ icon:'success', title:'Deleted', timer:1500, showConfirmButton:false });
                    setTimeout(() => { location.reload(); }, 1500);
                }
            });
        }
    });
});

</script>

@endsection