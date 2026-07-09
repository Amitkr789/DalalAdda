@extends('admin.layouts.app')

@section('title', 'Manage Locations')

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
    #locationsPage{
        font-family:'Inter',system-ui,sans-serif; color:var(--ink);
        background:var(--paper); padding:28px; border-radius:18px;
    }
    #locationsPage .eyebrow{ font-size:.7rem; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); font-weight:600; }

    /* header */
    .dash-head{ display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:14px; margin-bottom:20px; }
    .dash-head h4{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.6rem; color:var(--ink); margin:0 0 2px; }
    .dash-head .sub{ color:var(--ink-soft); font-size:.85rem; }

    .btn-solid{ border:1px solid var(--ink); background:var(--ink); color:#fff; border-radius:9px; padding:10px 20px; font-size:.85rem; font-weight:600; display:inline-flex; align-items:center; gap:7px; }
    .btn-solid:hover{ background:#000; color:#fff; }
    .btn-solid.accent{ background:var(--accent); border-color:var(--accent); }
    .btn-solid.accent:hover{ background:#e8451f; }

    /* ── Install Card ── */
    .install-card{
        background:var(--ink); border-radius:var(--radius); padding:22px 26px; margin-bottom:20px;
        color:#fff; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px;
    }
    .install-card-text h5{ font-family:'Space Grotesk',sans-serif; font-size:1rem; font-weight:700; margin-bottom:4px; }
    .install-card-text p{ font-size:.8rem; opacity:.65; margin:0; }
    .install-upload-zone{ display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
    .install-upload-zone .form-control{
        background:rgba(255,255,255,.08); border:1.5px dashed rgba(255,255,255,.35); color:#fff;
        border-radius:9px; min-height:42px; font-size:.82rem; min-width:220px;
    }
    .install-upload-zone .form-control::file-selector-button{
        background:rgba(255,255,255,.15); border:none; color:#fff; padding:6px 12px;
        border-radius:7px; font-size:.75rem; cursor:pointer;
    }
    .btn-install{
        background:var(--accent); color:#fff; border:none; border-radius:9px; padding:10px 22px;
        font-weight:700; font-size:.85rem; white-space:nowrap; transition:.2s;
    }
    .btn-install:hover{ background:#e8451f; color:#fff; }
    .btn-install:disabled{ opacity:.6; }

    .install-progress{ display:none; margin-top:14px; width:100%; }
    .install-progress .progress{ border-radius:50px; height:7px; background:rgba(255,255,255,.15); }
    .install-progress .progress-bar{ border-radius:50px; background:var(--accent); animation:progressAnim 1.8s ease infinite; }
    @keyframes progressAnim{ 0%{ width:20%; } 50%{ width:75%; } 100%{ width:95%; } }

    /* panel */
    .panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); margin-bottom:20px; }
    .panel-head{ padding:16px 20px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:6px; }
    .panel-head h6{ font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:.95rem; margin:0; color:var(--ink); }
    .panel-head .note{ font-size:.75rem; color:var(--muted); }
    .panel-body{ padding:6px 20px 18px; }

    /* table */
    .ads-table{ width:100%; border-collapse:collapse; }
    .ads-table th{ text-align:left; font-size:.68rem; text-transform:uppercase; letter-spacing:.07em; color:var(--muted); font-weight:600; padding:14px 10px 10px; border-bottom:1px solid var(--border); white-space:nowrap; }
    .ads-table td{ padding:12px 10px; border-bottom:1px solid var(--border); font-size:.85rem; vertical-align:top; color:var(--ink); }
    .ads-table tr:last-child td{ border-bottom:none; }

    .country-image{ width:64px; height:64px; object-fit:cover; border-radius:12px; border:1px solid var(--border); }
    .sec-id{ color:var(--ink-soft); font-weight:600; }    .country-image-fallback{
        width:64px; height:64px; border-radius:12px; background:var(--accent-soft); color:var(--accent);
        display:flex; align-items:center; justify-content:center; font-size:24px;
    }
    .country-name{ font-family:'Space Grotesk',sans-serif; font-size:.95rem; font-weight:700; color:var(--ink); }
    .country-slug{ color:var(--muted); font-size:.78rem; }
    .count-chip{ display:inline-block; background:var(--accent-soft); color:var(--accent); padding:3px 10px; border-radius:999px; font-size:.72rem; font-weight:600; margin-top:5px; }
    .count-chip.good{ background:#F3FBF7; color:var(--good); margin-left:4px; }
    .desc-cell{ max-width:220px; color:var(--ink-soft); font-size:.8rem; }

    .state-box{ background:var(--paper); border:1px solid var(--border); border-radius:10px; padding:10px 12px; margin-bottom:8px; }
    .state-title{ font-size:.78rem; font-weight:700; margin-bottom:6px; color:var(--ink); }
    .city-badge{ display:inline-block; background:var(--surface); border:1px solid var(--border); color:var(--ink-soft); padding:3px 10px; border-radius:999px; margin:2px; font-size:.7rem; }
    .city-badge.more{ background:var(--paper); color:var(--muted); }
    .more-note{ color:var(--muted); font-size:.76rem; margin-top:4px; }
    .states-cell{ max-width:340px; }

    .icon-btn{ display:inline-flex; align-items:center; gap:6px; border:1px solid var(--border); background:var(--surface); color:var(--ink); border-radius:8px; padding:7px 12px; font-size:.78rem; font-weight:600; cursor:pointer; }
    .icon-btn:hover{ border-color:var(--ink); }
    .icon-btn.dark{ background:var(--ink); color:#fff; border-color:var(--ink); }
    .icon-btn.dark:hover{ background:#000; }
    .icon-btn.danger{ color:var(--critical); border-color:#EFDAD1; }
    .icon-btn.danger:hover{ border-color:var(--critical); }
    .actions-cell{ display:flex; flex-direction:column; gap:6px; align-items:flex-start; }

    /* datatables overrides */
    #locationsPage .dt-top{ display:flex; justify-content:flex-end; padding:2px 20px 10px; }
    #locationsPage .dataTables_length select{ border:1px solid var(--border); border-radius:7px; padding:4px 8px; font-size:.8rem; background:var(--surface); color:var(--ink-soft); }
    #locationsPage .dataTables_info{ display:none; }
    #locationsPage .dataTables_paginate{ display:none; }
    #locationsPage .pagination{ margin:14px 0 0; }
    #locationsPage .page-link{ border:1px solid var(--border) !important; color:var(--ink-soft) !important; border-radius:7px !important; margin-left:4px; font-size:.82rem; }
    #locationsPage .page-item.active .page-link{ background:var(--ink) !important; border-color:var(--ink) !important; color:#fff !important; }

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

    .preview-image{ width:100px; height:100px; object-fit:cover; border-radius:14px; border:3px solid var(--surface); box-shadow:0 0 0 1px var(--border); }

    .state-wrapper{ background:var(--surface); border:1px solid var(--border); padding:14px; border-radius:12px; margin-bottom:12px; }
    .city-input{ margin-top:8px; }
    .plus-btn{ width:38px; height:38px; border-radius:50%; font-size:18px; padding:0; display:inline-flex; align-items:center; justify-content:center; border:none; background:var(--accent); color:#fff; }
    .plus-btn:hover{ background:#e8451f; }
    .remove-x{ width:38px; height:38px; border-radius:9px; border:1px solid #EFDAD1; background:var(--surface); color:var(--critical); flex-shrink:0; display:inline-flex; align-items:center; justify-content:center; }
    .remove-x:hover{ background:#FDF3EF; }
    .add-city-btn{ border:1px solid var(--border); background:var(--paper); color:var(--ink-soft); border-radius:8px; padding:6px 14px; font-size:.78rem; font-weight:600; margin-top:6px; }
    .add-city-btn:hover{ border-color:var(--ink); color:var(--ink); }

    .empty-note{ font-size:.8rem; color:var(--muted); text-align:center; padding:24px 0; }

    @media (max-width:767px){
        #locationsPage{ padding:18px; }
        .install-card{ flex-direction:column; align-items:flex-start; }
    }
    .switch{ position:relative; display:inline-block; width:38px; height:21px; vertical-align:middle; }
.switch input{ opacity:0; width:0; height:0; position:absolute; }
.switch .slider{ position:absolute; inset:0; background:#DCD8CC; border-radius:999px; cursor:pointer; transition:.18s; }
.switch .slider::before{ content:''; position:absolute; width:15px; height:15px; left:3px; top:3px; background:#fff; border-radius:50%; transition:.18s; box-shadow:0 1px 2px rgba(0,0,0,.25); }
.switch input:checked + .slider{ background:var(--good); }
.switch input:checked + .slider::before{ transform:translateX(17px); }
.switch input:focus-visible + .slider{ outline:2px solid var(--ink); outline-offset:2px; }
.switch input:disabled + .slider{ opacity:.5; cursor:wait; }
.status-cell{ display:flex; align-items:center; gap:9px; }
.status-text{ font-size:.74rem; font-weight:600; }
.status-text.active{ color:var(--good); }
.status-text.blocked{ color:var(--critical); }
</style>

<div class="pc-container">
<div class="pc-content">
<div id="locationsPage">

<!-- HEADER -->
<div class="dash-head">
    <div>
        <span class="eyebrow">Marketplace overview</span>
        <h4>Manage Locations</h4>
        <div class="sub">Manage countries, states &amp; cities</div>
    </div>
</div>

<!-- INSTALL CARD -->
<div class="install-card">
    <div class="install-card-text">
        <h5>Install Country from JSON</h5>
        <p>Upload a country JSON file &mdash; all states &amp; cities will be added automatically.</p>
    </div>
    <div class="install-upload-zone">
        <input type="file" class="form-control" id="installJsonFile" accept=".json">
        <button class="btn-install" id="installBtn">Install</button>
    </div>
    <div class="install-progress w-100" id="installProgress">
        <small style="opacity:.7;font-size:12px;">Installing data, please wait...</small>
        <div class="progress mt-1">
            <div class="progress-bar progress-bar-striped" style="width:30%"></div>
        </div>
    </div>
</div>

<!-- TABLE -->
<div class="panel">
    <div class="panel-head">
        <h6>All countries</h6>
        <span class="note">{{ $countries->count() }} countries</span>
    </div>
    <div class="panel-body" style="padding-left:0; padding-right:0;">
        <div class="table-responsive">
            <table class="ads-table" id="myTable" style="padding:0 20px;">
                <thead>
                <tr>
                    <th style="padding-left:20px;">ID</th>
                
                    <th>Country</th>
                    <th>States &amp; Cities</th>
                    <th width="110">Status</th>
                    <th width="150" style="padding-right:20px;">Action</th>
                </tr>
                </thead>
                <tbody>
                @forelse($countries as $item)
                <tr>
                    <td class="sec-id" style="padding-left:20px;">#{{ $item->id }}</td>
                   
                    <td>
                        <div class="country-name">{{ $item->name }}</div>
                        <div class="country-slug">/{{ $item->slug }}</div>
                        <div>
                            <span class="count-chip">{{ $item->states->count() }} States</span>
                            <span class="count-chip good">{{ $item->states->sum(fn($s) => $s->cities->count()) }} Cities</span>
                        </div>
                    </td>
                
                    <td class="states-cell">
                        @foreach($item->states->take(3) as $state)
                        <div class="state-box">
                            <div class="state-title">{{ $state->name }}</div>
                            @foreach($state->cities->take(5) as $city)
                                <span class="city-badge">{{ $city->name }}</span>
                            @endforeach
                            @if($state->cities->count() > 5)
                                <span class="city-badge more">+{{ $state->cities->count() - 5 }} more</span>
                            @endif
                        </div>
                        @endforeach
                        @if($item->states->count() > 3)
                            <div class="more-note">+ {{ $item->states->count() - 3 }} more states&hellip;</div>
                        @endif
                    </td>
                    <td>
    <div class="status-cell">
        <label class="switch">
            <input type="checkbox" class="country-status-toggle" data-id="{{ $item->id }}" {{ $item->status !== 'inactive' ? 'checked' : '' }}>
            <span class="slider"></span>
        </label>
        <span class="status-text {{ $item->status === 'inactive' ? 'blocked' : 'active' }}">
            {{ $item->status === 'inactive' ? 'Inactive' : 'Active' }}
        </span>
    </div>
</td>
                    <td style="padding-right:20px;">
                        <div class="actions-cell">
                            <button class="icon-btn editBtn"
                                    data-id="{{ $item->id }}"
                                    data-name="{{ $item->name }}"
                                    data-description="{{ $item->description }}"
                                    data-image="{{ $item->image ? asset('uploads/countries/'.$item->image) : '' }}"
                                    data-states='@json($item->states)'>
                                <i class="ti ti-pencil"></i>
                            </button>
                            <button class="icon-btn deleteBtn" data-id="{{ $item->id }}">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="empty-note">No countries found</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>
</div>
</div>

<!-- ══════════════════════════════════════
     ADD MODAL
══════════════════════════════════════ -->
<div class="modal fade brand-modal" id="addModal">
<div class="modal-dialog modal-xl">
<div class="modal-content">
<div class="modal-header">
    <h5>Add Country</h5>
    <button class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
</div>
<div class="modal-body">
<div class="row">
    <div class="col-md-6 field-group">
        <label class="form-label-brand">Country Name</label>
        <input type="text" class="form-control-brand" id="name">
    </div>
    <div class="col-md-6 field-group">
        <label class="form-label-brand">Country Image</label>
        <input type="file" class="form-control-brand" id="image" style="padding:9px 12px;">
    </div>
    <div class="col-12 text-center mb-3">
        <img id="preview" class="preview-image" style="display:none;">
    </div>
    <div class="col-12 field-group">
        <label class="form-label-brand">Description</label>
        <textarea class="form-control-brand" id="description" rows="3"></textarea>
    </div>
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <label class="form-label-brand mb-0">States &amp; Cities</label>
            <button type="button" class="plus-btn" id="addState">+</button>
        </div>
        <div id="stateWrapper"></div>
    </div>
    <div class="col-12 mt-3">
        <button class="btn-solid accent w-100 justify-content-center" id="saveBtn">
            Save Location
        </button>
    </div>
</div>
</div>
</div>
</div>
</div>

<!-- ══════════════════════════════════════
     EDIT MODAL
══════════════════════════════════════ -->
<div class="modal fade brand-modal" id="editModal">
<div class="modal-dialog modal-xl">
<div class="modal-content">
<div class="modal-header">
    <h5>Edit Country</h5>
    <button class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
</div>
<div class="modal-body">
<input type="hidden" id="edit_id">
<div class="row">
    <div class="col-md-6 field-group">
        <label class="form-label-brand">Country Name</label>
        <input type="text" class="form-control-brand" id="edit_name">
    </div>
    <div class="col-md-6 field-group">
        <label class="form-label-brand">Country Image</label>
        <input type="file" class="form-control-brand" id="edit_image" style="padding:9px 12px;">
    </div>
    <div class="col-12 text-center mb-3">
        <img id="editPreview" class="preview-image">
    </div>
    <div class="col-12 field-group">
        <label class="form-label-brand">Description</label>
        <textarea class="form-control-brand" id="edit_description" rows="3"></textarea>
    </div>
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <label class="form-label-brand mb-0">States &amp; Cities</label>
            <button type="button" class="plus-btn" id="editAddState">+</button>
        </div>
        <div id="editStateWrapper"></div>
    </div>
    <div class="col-12 mt-3">
        <button class="btn-solid w-100 justify-content-center" id="updateBtn">
            Update Location
        </button>
    </div>
</div>
</div>
</div>
</div>
</div>

<script>

$(document).ready(function(){
    $('#myTable').DataTable({
        dom: '<"dt-top"l>rt'
    });
});

// ── IMAGE PREVIEW ────────────────────────────
$("#image").change(function(e){
    let file = e.target.files[0];
    if(file){ $("#preview").attr('src', URL.createObjectURL(file)).show(); }
});

$("#edit_image").change(function(e){
    let file = e.target.files[0];
    if(file){ $("#editPreview").attr('src', URL.createObjectURL(file)); }
});

// ── ADD STATE (Add Modal) ────────────────────
$("#addState").click(function(){
    $("#stateWrapper").append(`
    <div class="state-wrapper">
        <div class="d-flex mb-2 gap-2">
            <input type="text" class="form-control-brand state-name" placeholder="Enter State Name">
            <button type="button" class="remove-x removeState"><i class="ti ti-x"></i></button>
        </div>
        <div class="cityWrapper"></div>
        <button type="button" class="add-city-btn addCity">+ Add City</button>
    </div>`);
});

// ── ADD CITY (delegated) ─────────────────────
$(document).on('click', '.addCity', function(){
    let cityClass = $(this).closest('#editStateWrapper').length ? 'edit-city-name' : 'city-name';
    $(this).siblings('.cityWrapper').append(`
    <div class="d-flex city-input gap-2">
        <input type="text" class="form-control-brand ${cityClass}" placeholder="Enter City Name">
        <button type="button" class="remove-x removeCity"><i class="ti ti-x"></i></button>
    </div>`);
});

// ── REMOVE ───────────────────────────────────
$(document).on('click', '.removeState', function(){ $(this).closest('.state-wrapper').remove(); });
$(document).on('click', '.removeCity',  function(){ $(this).parent().remove(); });

// ── SAVE ─────────────────────────────────────
$("#saveBtn").click(function(){
    let formData = new FormData();
    formData.append('name',        $("#name").val());
    formData.append('description', $("#description").val());
    formData.append('image',       $("#image")[0].files[0]);

    $(".state-wrapper").each(function(stateIndex){
        formData.append('states[]', $(this).find('.state-name').val());
        $(this).find('.city-name').each(function(){
            formData.append('cities['+stateIndex+'][]', $(this).val());
        });
    });

    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

    $.ajax({
        url: '/admin/locations/store',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(){
            Swal.fire({ icon:'success', title:'Location Added', timer:1500, showConfirmButton:false });
            setTimeout(() => location.reload(), 1500);
        }
    });
});

// ── EDIT OPEN ────────────────────────────────
$(document).on('click', '.editBtn', function(){
    $("#edit_id").val($(this).data('id'));
    $("#edit_name").val($(this).data('name'));
    $("#edit_description").val($(this).data('description'));

    let img = $(this).data('image');
    if(img) $("#editPreview").attr('src', img);

    let states = $(this).data('states');
    $("#editStateWrapper").html('');

    states.forEach(function(state){
        let citiesHtml = '';
        state.cities.forEach(function(city){
            citiesHtml += `
            <div class="d-flex city-input gap-2">
                <input type="text" class="form-control-brand edit-city-name" value="${city.name}">
                <button type="button" class="remove-x removeCity"><i class="ti ti-x"></i></button>
            </div>`;
        });

        $("#editStateWrapper").append(`
        <div class="state-wrapper">
            <div class="d-flex mb-2 gap-2">
                <input type="text" class="form-control-brand edit-state-name" value="${state.name}">
                <button type="button" class="remove-x removeState"><i class="ti ti-x"></i></button>
            </div>
            <div class="cityWrapper">${citiesHtml}</div>
            <button type="button" class="add-city-btn addCity">+ Add City</button>
        </div>`);
    });

    $("#editModal").modal('show');
});

// ── EDIT ADD STATE ───────────────────────────
$("#editAddState").click(function(){
    $("#editStateWrapper").append(`
    <div class="state-wrapper">
        <div class="d-flex mb-2 gap-2">
            <input type="text" class="form-control-brand edit-state-name" placeholder="Enter State Name">
            <button type="button" class="remove-x removeState"><i class="ti ti-x"></i></button>
        </div>
        <div class="cityWrapper"></div>
        <button type="button" class="add-city-btn addCity">+ Add City</button>
    </div>`);
});

// ── UPDATE ───────────────────────────────────
$("#updateBtn").click(function(){
    let id = $("#edit_id").val();
    let formData = new FormData();
    formData.append('name',        $("#edit_name").val());
    formData.append('description', $("#edit_description").val());

    if($("#edit_image")[0].files[0]){
        formData.append('image', $("#edit_image")[0].files[0]);
    }

    $("#editStateWrapper .state-wrapper").each(function(stateIndex){
        formData.append('states[]', $(this).find('.edit-state-name').val());
        $(this).find('.edit-city-name').each(function(){
            formData.append('cities['+stateIndex+'][]', $(this).val());
        });
    });

    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

    $.ajax({
        url: '/admin/locations/update/'+id,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(){
            Swal.fire({ icon:'success', title:'Location Updated', timer:1500, showConfirmButton:false });
            setTimeout(() => location.reload(), 1500);
        }
    });
});

// ── DELETE ───────────────────────────────────
$(document).on('click', '.deleteBtn', function(){
    let id = $(this).data('id');
    Swal.fire({
        title: 'Delete Country?',
        text:  'All states & cities will also be deleted.',
        icon:  'warning',
        showCancelButton: true,
        confirmButtonColor: '#AD4224',
    }).then((result) => {
        if(result.isConfirmed){
            $.ajax({
                url:  '/admin/locations/delete/'+id,
                type: 'DELETE',
                data: { _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(){ location.reload(); }
            });
        }
    });
});

// ══════════════════════════════════════════════
// INSTALL COUNTRY FROM JSON
// ══════════════════════════════════════════════
$("#installBtn").click(function(){
    let file = $("#installJsonFile")[0].files[0];

    if(!file){
        Swal.fire({ icon:'warning', title:'Select a JSON file first', confirmButtonColor:'#1B1D24' });
        return;
    }

    if(!file.name.endsWith('.json')){
        Swal.fire({ icon:'error', title:'Only .json files are allowed', confirmButtonColor:'#1B1D24' });
        return;
    }

    $("#installProgress").show();
    $("#installBtn").prop('disabled', true).text('Installing...');

    let formData = new FormData();
    formData.append('json_file', file);
    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

    $.ajax({
        url:         '/admin/locations/install',
        type:        'POST',
        data:        formData,
        processData: false,
        contentType: false,
        success: function(res){
            $("#installProgress").hide();
            $("#installBtn").prop('disabled', false).text('Install');
            $("#installJsonFile").val('');

            if(res.status){
                Swal.fire({
                    icon:'success',
                    title:'Installed Successfully!',
                    text:res.message,
                    confirmButtonColor:'#1B1D24'
                }).then(() => location.reload());
            } else {
                Swal.fire({
                    icon:'error',
                    title:'Already Installed',
                    text:res.message,
                    confirmButtonColor:'#1B1D24'
                });
            }
        },
        error: function(xhr){
            $("#installProgress").hide();
            $("#installBtn").prop('disabled', false).text('Install');

            let msg = 'Something went wrong';
            if(xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
            if(xhr.responseJSON && xhr.responseJSON.errors){
                msg = Object.values(xhr.responseJSON.errors).map(e => e[0]).join('\n');
            }

            Swal.fire({ icon:'error', title:'Error', text: msg, confirmButtonColor:'#1B1D24' });
        }
    });
});
/* ---------------- COUNTRY STATUS TOGGLE ---------------- */
$(document).on('change', '.country-status-toggle', function () {
    let toggle = $(this);
    let id = toggle.data('id');

    toggle.prop('disabled', true);

    $.post('/admin/locations/status/' + id, {
        _token: $('meta[name="csrf-token"]').attr('content')
    })
        .done(function (res) {
            let isActive = res.status === 'active';
            toggle.prop('checked', isActive);
            toggle.closest('.status-cell').find('.status-text')
                .text(isActive ? 'Active' : 'Inactive')
                .toggleClass('active', isActive)
                .toggleClass('blocked', !isActive);
        })
        .fail(function () {
            toggle.prop('checked', !toggle.prop('checked'));
            Swal.fire('Error', 'Could not update status', 'error');
        })
        .always(function () {
            toggle.prop('disabled', false);
        });
});

</script>

@endsection