@extends('admin.layouts.app')

@section('title', 'Footer Sections')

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
    #footerSecPage{
        font-family:'Inter',system-ui,sans-serif; color:var(--ink);
        background:var(--paper); padding:28px; border-radius:18px;
    }
    #footerSecPage .eyebrow{ font-size:.7rem; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); font-weight:600; }

    /* header */
    .dash-head{ display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:14px; margin-bottom:20px; }
    .dash-head h4{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.6rem; color:var(--ink); margin:0 0 2px; }
    .dash-head .sub{ color:var(--ink-soft); font-size:.85rem; }

    .btn-solid{ border:1px solid var(--ink); background:var(--ink); color:#fff; border-radius:9px; padding:10px 20px; font-size:.85rem; font-weight:600; display:inline-flex; align-items:center; gap:7px; }
    .btn-solid:hover{ background:#000; color:#fff; }
    .btn-solid.accent{ background:var(--accent); border-color:var(--accent); }
    .btn-solid.accent:hover{ background:#e8451f; }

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

    .sec-id{ color:var(--ink-soft); font-weight:600; }
    .sec-name{ font-weight:600; }
    .slug-chip{ display:inline-block; background:var(--paper); border:1px solid var(--border); color:var(--ink-soft); padding:4px 10px; border-radius:7px; font-size:.78rem; font-family:'Space Grotesk',sans-serif; }
    .count-chip{ display:inline-block; background:var(--accent-soft); color:var(--accent); padding:4px 12px; border-radius:999px; font-size:.75rem; font-weight:600; }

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

    /* datatables overrides */
    #footerSecPage .dt-top{ display:flex; justify-content:flex-end; padding:2px 0 10px; }
    #footerSecPage .dataTables_length select{ border:1px solid var(--border); border-radius:7px; padding:4px 8px; font-size:.8rem; background:var(--surface); color:var(--ink-soft); }
    #footerSecPage .dataTables_info{ display:none; }
    #footerSecPage .dataTables_paginate{ display:none; }
    #footerSecPage .pagination{ margin:14px 0 0; }
    #footerSecPage .page-link{ border:1px solid var(--border) !important; color:var(--ink-soft) !important; border-radius:7px !important; margin-left:4px; font-size:.82rem; }
    #footerSecPage .page-item.active .page-link{ background:var(--ink) !important; border-color:var(--ink) !important; color:#fff !important; }

    .empty-note{ font-size:.8rem; color:var(--muted); text-align:center; padding:24px 0; }

    /* modal restyle (shared brand-modal look) */
    .brand-modal .modal-content{ background:var(--paper); border:none; border-radius:16px; overflow:hidden; box-shadow:0 24px 60px -12px rgba(27,29,36,.35); }
    .brand-modal .modal-header{ background:var(--ink); border:none; padding:18px 26px; }
    .brand-modal .modal-header h5{ font-family:'Space Grotesk',sans-serif; font-weight:700; margin:0; color:#fff; font-size:1.15rem; }
    .brand-modal .modal-body{ background:var(--paper); padding:24px 26px; }
    .brand-modal .modal-dialog-scrollable .modal-content{ max-height:calc(100vh - 3.5rem); }
    .btn-close-custom{ width:34px; height:34px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; background:rgba(255,255,255,.08); border:none; color:#fff; font-size:1.35rem; line-height:1; padding:0; }
    .btn-close-custom:hover{ background:rgba(255,255,255,.18); }

    .form-label-brand{ font-size:.72rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:600; margin-bottom:6px; display:block; }
    .form-control-brand, .form-select-brand{
        width:100%; border:1px solid var(--border); border-radius:9px; padding:10px 12px;
        font-size:.87rem; color:var(--ink); background:var(--surface);
    }
    .form-control-brand:focus, .form-select-brand:focus{ outline:none; border-color:var(--ink); }
    .field-group{ margin-bottom:16px; }

    /* view modal — page assignment cards */
    .page-assign-card{ background:var(--surface); border:1px solid var(--border); border-radius:12px; padding:14px 16px; height:100%; }
    .page-assign-card small{ color:var(--muted); font-size:.75rem; }
    .form-check-brand{ display:flex; align-items:center; gap:10px; }
    .form-check-brand input[type="checkbox"]{ width:18px; height:18px; accent-color:var(--accent); cursor:pointer; flex-shrink:0; }
    .form-check-brand label{ font-weight:600; font-size:.87rem; color:var(--ink); cursor:pointer; }

    @media (max-width:767px){
        #footerSecPage{ padding:18px; }
    }
</style>

<div class="pc-container">
    <div class="pc-content">
        <div id="footerSecPage">

            <!-- HEADER -->
            <div class="dash-head">
                <div>
                    <span class="eyebrow">Site structure</span>
                    <h4>Footer Sections</h4>
                    <div class="sub">Organize footer headings and assign pages</div>
                </div>
                <button class="btn-solid accent" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="ti ti-plus"></i> Add Footer Heading
                </button>
            </div>

            @if(session('success'))
                <div class="flash-banner"><i class="ti ti-check"></i> {{ session('success') }}</div>
            @endif

            <!-- TOOLBAR -->
            <div class="toolbar-panel">
                <div class="search-wrap">
                    <i class="ti ti-search"></i>
                    <input type="text" id="secSearch" class="search-input" placeholder="Search this page&hellip;">
                </div>
            </div>

            <!-- TABLE -->
            <div class="panel">
                <div class="panel-head">
                    <h6>All footer sections</h6>
                    <span class="note">{{ $sections->count() }} sections</span>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="ads-table" id="myTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Heading</th>
                                    <th>Slug</th>
                                    <th>Total Pages</th>
                                    <th>Status</th>
                                    <th width="240">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sections as $item)
                                <tr>
                                    <td class="sec-id">#{{ $item->id }}</td>
                                    <td class="sec-name">{{ $item->name }}</td>
                                    <td><span class="slug-chip">{{ $item->slug }}</span></td>
                                    <td><span class="count-chip">{{ $item->pages->count() }} Pages</span></td>
                                    <td>
                                        @if($item->status == 1)
                                            <span class="status-pill on"><span class="dot"></span> Active</span>
                                        @else
                                            <span class="status-pill off"><span class="dot"></span> Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="actions-cell">
                                            <button class="icon-btn dark" data-bs-toggle="modal" data-bs-target="#viewModal{{ $item->id }}">
                                                <i class="ti ti-eye"></i> View
                                            </button>
                                            <button class="icon-btn editBtn"
                                                data-id="{{ $item->id }}"
                                                data-name="{{ $item->name }}"
                                                data-status="{{ $item->status }}">
                                                <i class="ti ti-pencil"></i> Edit
                                            </button>
                                            <button class="icon-btn danger deleteBtn" data-id="{{ $item->id }}">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- VIEW MODAL -->
                                <div class="modal fade brand-modal" id="viewModal{{ $item->id }}">
                                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                        <div class="modal-content border-0">
                                            <div class="modal-header">
                                                <h5>{{ $item->name }} &mdash; Pages</h5>
                                                <button class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row g-3">
                                                    @forelse($pages as $page)
                                                    <div class="col-lg-6">
                                                        <div class="page-assign-card">
                                                            <div class="form-check-brand mb-1">
                                                                <input type="checkbox" class="pageCheckbox"
                                                                    data-page="{{ $page->id }}"
                                                                    data-section="{{ $item->id }}"
                                                                    {{ $page->footer_section_id == $item->id ? 'checked' : '' }}
                                                                    id="pg{{ $item->id }}_{{ $page->id }}">
                                                                <label for="pg{{ $item->id }}_{{ $page->id }}">{{ $page->title }}</label>
                                                            </div>
                                                            <small>/page/{{ $page->slug }}</small>
                                                        </div>
                                                    </div>
                                                    @empty
                                                    <div class="col-12">
                                                        <div class="empty-note">No pages available</div>
                                                    </div>
                                                    @endforelse
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @empty
                                <tr><td colspan="6" class="empty-note">No footer sections found</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ADD MODAL -->
<div class="modal fade brand-modal" id="addModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">

<div class="modal-header">
    <h5>Add Footer Heading</h5>
    <button class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
</div>

<div class="modal-body">

<div class="field-group">
    <label class="form-label-brand">Heading Name</label>
    <input type="text" class="form-control-brand" id="name">
</div>

<div class="field-group">
    <label class="form-label-brand">Status</label>
    <select class="form-select-brand" id="status">
        <option value="1">Active</option>
        <option value="0">Inactive</option>
    </select>
</div>

<button class="btn-solid accent w-100 justify-content-center" id="saveSection">
    Save Section
</button>

</div>
</div>
</div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade brand-modal" id="editModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">

<div class="modal-header">
    <h5>Edit Footer Heading</h5>
    <button class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
</div>

<div class="modal-body">

<input type="hidden" id="edit_id">

<div class="field-group">
    <label class="form-label-brand">Heading Name</label>
    <input type="text" class="form-control-brand" id="edit_name">
</div>

<div class="field-group">
    <label class="form-label-brand">Status</label>
    <select class="form-select-brand" id="edit_status">
        <option value="1">Active</option>
        <option value="0">Inactive</option>
    </select>
</div>

<button class="btn-solid w-100 justify-content-center" id="updateSection">
    Update Section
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

let secTable;
$(document).ready(function(){
    secTable = $('#myTable').DataTable({
        dom: '<"dt-top"l>rt'
    });

    $('#secSearch').on('keyup', function () {
        secTable.search(this.value).draw();
    });
});

/* ADD */
$('#saveSection').click(function(){
    $('.upload-loader').css('display','flex');
    $.ajax({
        url:'/admin/footer-sections/store',
        type:'POST',
        data:{
            name:$('#name').val(),
            status:$('#status').val()
        },
        success:function(){
            $('.upload-loader').hide();
            Swal.fire({
                icon:'success',
                title:'Section Added',
                timer:1500,
                showConfirmButton:false
            });
            setTimeout(()=>{ location.reload(); },1500);
        }
    });
});

/* EDIT OPEN */
$(document).on('click', '.editBtn', function(){
    $('#edit_id').val($(this).data('id'));
    $('#edit_name').val($(this).data('name'));
    $('#edit_status').val($(this).data('status'));
    $('#editModal').modal('show');
});

/* UPDATE */
$('#updateSection').click(function(){
    let id = $('#edit_id').val();
    $('.upload-loader').css('display','flex');
    $.ajax({
        url:'/admin/footer-sections/update/'+id,
        type:'POST',
        data:{
            name:$('#edit_name').val(),
            status:$('#edit_status').val()
        },
        success:function(){
            $('.upload-loader').hide();
            Swal.fire({
                icon:'success',
                title:'Updated',
                timer:1500,
                showConfirmButton:false
            });
            setTimeout(()=>{ location.reload(); },1500);
        }
    });
});

/* DELETE */
$(document).on('click', '.deleteBtn', function(){
    let id = $(this).data('id');
    Swal.fire({
        title:'Delete Section?',
        icon:'warning',
        showCancelButton:true,
        confirmButtonColor:'#AD4224',
        confirmButtonText:'Delete'
    }).then((result)=>{
        if(result.isConfirmed){
            $.ajax({
                url:'/admin/footer-sections/delete/'+id,
                type:'DELETE',
                success:function(){
                    location.reload();
                }
            });
        }
    });
});

/* PAGE ASSIGN */
$(document).on('change', '.pageCheckbox', function(){
    let page_id = $(this).data('page');
    let section_id = $(this).data('section');
    let checked = $(this).is(':checked');

    $.ajax({
        url:'/admin/footer-sections/assign-page',
        type:'POST',
        data:{
            page_id:page_id,
            section_id:section_id,
            checked:checked
        },
        success:function(){
            Swal.fire({
                icon:'success',
                title:'Updated',
                timer:1000,
                showConfirmButton:false
            });
        }
    });
});

</script>

@endsection