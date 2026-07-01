@extends('admin.layouts.app')

@section('title', 'Manage Payments')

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
    #paymentsPage{
        font-family:'Inter',system-ui,sans-serif; color:var(--ink);
        background:var(--paper); padding:28px; border-radius:18px;
    }
    #paymentsPage .eyebrow{ font-size:.7rem; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); font-weight:600; }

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

    .pay-id{ color:var(--ink-soft); font-weight:600; }
    .thumb-img{ width:64px; height:64px; object-fit:cover; border-radius:10px; border:1px solid var(--border); }
    .note-cell{ max-width:320px; max-height:70px; overflow:auto; color:var(--ink-soft); font-size:.8rem; }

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
    #paymentsPage .dt-top{ display:flex; justify-content:flex-end; padding:2px 0 10px; }
    #paymentsPage .dataTables_length select{ border:1px solid var(--border); border-radius:7px; padding:4px 8px; font-size:.8rem; background:var(--surface); color:var(--ink-soft); }
    #paymentsPage .dataTables_info{ display:none; }
    #paymentsPage .dataTables_paginate{ display:none; }
    #paymentsPage .pagination{ margin:14px 0 0; }
    #paymentsPage .page-link{ border:1px solid var(--border) !important; color:var(--ink-soft) !important; border-radius:7px !important; margin-left:4px; font-size:.82rem; }
    #paymentsPage .page-item.active .page-link{ background:var(--ink) !important; border-color:var(--ink) !important; color:#fff !important; }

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

    /* view modal image blocks */
    .view-img-label{ font-size:.72rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:600; margin-bottom:8px; display:block; }
    .view-img-box img{ width:100%; border-radius:14px; border:1px solid var(--border); }
    .note-box{ background:var(--surface); border:1px solid var(--border); border-radius:12px; padding:16px; font-size:.87rem; color:var(--ink-soft); line-height:1.55; }

    /* image preview box (upload) */
    .image-preview-box{
        width:110px; height:110px; border-radius:14px; overflow:hidden;
        border:2px dashed var(--border); position:relative; background:var(--paper);
    }
    .image-preview-box img{ width:100%; height:100%; object-fit:cover; }
    .preview-remove{
        position:absolute; top:6px; right:6px; width:26px; height:26px; border:none; border-radius:50%;
        background:rgba(27,29,36,.75); color:#fff; font-size:.75rem; cursor:pointer;
        display:flex; align-items:center; justify-content:center;
    }
    .preview-remove:hover{ background:var(--critical); }

    @media (max-width:767px){
        #paymentsPage{ padding:18px; }
    }
</style>

<div class="pc-container">
    <div class="pc-content">
        <div id="paymentsPage">

            <!-- HEADER -->
            <div class="dash-head">
                <div>
                    <span class="eyebrow">Billing settings</span>
                    <h4>Manage Payments</h4>
                    <div class="sub">Configure QR codes and contact details for payments</div>
                </div>
                <button class="btn-solid accent" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                    <i class="ti ti-plus"></i> Add Payment Method
                </button>
            </div>

            @if(session('success'))
                <div class="flash-banner"><i class="ti ti-check"></i> {{ session('success') }}</div>
            @endif

            <!-- TOOLBAR -->
            <div class="toolbar-panel">
                <div class="search-wrap">
                    <i class="ti ti-search"></i>
                    <input type="text" id="paySearch" class="search-input" placeholder="Search this page&hellip;">
                </div>
            </div>

            <!-- TABLE -->
            <div class="panel">
                <div class="panel-head">
                    <h6>All payment methods</h6>
                    <span class="note">{{ $payments->count() }} methods</span>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="ads-table" id="myTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>QR Code</th>
                                    <th>Contact Image</th>
                                    <th>Note</th>
                                    <th>Status</th>
                                    <th width="220">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payments as $item)
                                <tr>
                                    <td class="pay-id">#{{ $item->id }}</td>
                                    <td><img src="{{ asset('uploads/payments/'.$item->qr_code) }}" class="thumb-img"></td>
                                    <td><img src="{{ asset('uploads/payments/'.$item->contact_image) }}" class="thumb-img"></td>
                                    <td>
                                        <div class="note-cell">{!! $item->note !!}</div>
                                    </td>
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
                                                data-note="{{ $item->note }}"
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
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content border-0">
                                            <div class="modal-header">
                                                <h5>Payment Details</h5>
                                                <button class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-lg-6 mb-4 view-img-box">
                                                        <label class="view-img-label">QR Code</label>
                                                        <img src="{{ asset('uploads/payments/'.$item->qr_code) }}">
                                                    </div>
                                                    <div class="col-lg-6 mb-4 view-img-box">
                                                        <label class="view-img-label">Contact Image</label>
                                                        <img src="{{ asset('uploads/payments/'.$item->contact_image) }}">
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="view-img-label">Payment Note</label>
                                                        <div class="note-box">{!! $item->note !!}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @empty
                                <tr><td colspan="6" class="empty-note">No payment methods found</td></tr>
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
<div class="modal fade brand-modal" id="addPaymentModal">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<div class="modal-header">
    <h5>Add Payment Method</h5>
    <button class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
</div>

<div class="modal-body">

<div class="row">

<div class="col-lg-6 field-group">
    <label class="form-label-brand">Upload QR Code</label>
    <input type="file" class="form-control-brand" id="qr_code" style="padding:9px 12px;">
    <div id="qrPreview" class="mt-3"></div>
</div>

<div class="col-lg-6 field-group">
    <label class="form-label-brand">Upload Contact Image</label>
    <input type="file" class="form-control-brand" id="contact_image" style="padding:9px 12px;">
    <div id="contactPreview" class="mt-3"></div>
</div>

<div class="col-12 field-group">
    <label class="form-label-brand">Payment Note</label>
    <textarea class="form-control-brand" rows="5" id="note"></textarea>
</div>

<div class="col-12 field-group">
    <label class="form-label-brand">Status</label>
    <select class="form-select-brand" id="status">
        <option value="1">Active</option>
        <option value="0">Inactive</option>
    </select>
</div>

</div>

<button class="btn-solid accent w-100 justify-content-center" id="savePayment">
    Save Payment
</button>

</div>
</div>
</div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade brand-modal" id="editModal">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<div class="modal-header">
    <h5>Edit Payment</h5>
    <button class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
</div>

<div class="modal-body">

<input type="hidden" id="edit_id">

<div class="row">

<div class="col-lg-6 field-group">
    <label class="form-label-brand">Change QR Code</label>
    <input type="file" class="form-control-brand" id="edit_qr_code" style="padding:9px 12px;">
    <div id="editQrPreview" class="mt-3"></div>
</div>

<div class="col-lg-6 field-group">
    <label class="form-label-brand">Change Contact Image</label>
    <input type="file" class="form-control-brand" id="edit_contact_image" style="padding:9px 12px;">
    <div id="editContactPreview" class="mt-3"></div>
</div>

<div class="col-12 field-group">
    <label class="form-label-brand">Payment Note</label>
    <textarea class="form-control-brand" rows="5" id="edit_note"></textarea>
</div>

<div class="col-12 field-group">
    <label class="form-label-brand">Status</label>
    <select class="form-select-brand" id="edit_status">
        <option value="1">Active</option>
        <option value="0">Inactive</option>
    </select>
</div>

</div>

<button class="btn-solid w-100 justify-content-center" id="updatePayment">
    Update Payment
</button>

</div>
</div>
</div>
</div>

<script>

function showPreview(input,previewBox){

    let file = input.files[0];

    if(!file) return;

    let reader = new FileReader();

    reader.onload = function(e){

        $(previewBox).html(`

            <div class="image-preview-box">

                <img src="${e.target.result}">

                <button type="button" class="preview-remove">
                    <i class="ti ti-x"></i>
                </button>

            </div>

        `);

    }

    reader.readAsDataURL(file);

}

/* PREVIEW */

$('#qr_code').on('change',function(){
    showPreview(this,'#qrPreview');
});

$('#contact_image').on('change',function(){
    showPreview(this,'#contactPreview');
});

$('#edit_qr_code').on('change',function(){
    showPreview(this,'#editQrPreview');
});

$('#edit_contact_image').on('change',function(){
    showPreview(this,'#editContactPreview');
});

/* REMOVE PREVIEW */

$(document).on('click', '.preview-remove', function(){
    $(this).closest('.image-preview-box').remove();
});

/* AJAX */

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

/* DATATABLE */
let payTable;
$(document).ready(function(){
    payTable = $('#myTable').DataTable({
        dom: '<"dt-top"l>rt'
    });

    $('#paySearch').on('keyup', function () {
        payTable.search(this.value).draw();
    });
});

/* ADD */
$('#savePayment').click(function(){

    let formData = new FormData();
    formData.append('qr_code', $('#qr_code')[0].files[0]);
    formData.append('contact_image', $('#contact_image')[0].files[0]);
    formData.append('note', $('#note').val());
    formData.append('status', $('#status').val());

    $('.upload-loader').css('display','flex');

    $.ajax({
        url:'/admin/payments/store',
        type:'POST',
        data:formData,
        processData:false,
        contentType:false,
        success:function(){
            $('.upload-loader').hide();
            Swal.fire({ icon:'success', title:'Payment Added', timer:1500, showConfirmButton:false });
            setTimeout(()=>{ location.reload(); },1500);
        },
        error:function(){
            $('.upload-loader').hide();
            Swal.fire({ icon:'error', title:'Something went wrong' });
        }
    });
});

/* EDIT OPEN */
$(document).on('click', '.editBtn', function(){
    $('#edit_id').val($(this).data('id'));
    $('#edit_note').val($(this).data('note'));
    $('#edit_status').val($(this).data('status'));
    $('#editModal').modal('show');
});

/* UPDATE */
$('#updatePayment').click(function(){

    let id = $('#edit_id').val();
    let formData = new FormData();

    if($('#edit_qr_code')[0].files[0]){
        formData.append('qr_code', $('#edit_qr_code')[0].files[0]);
    }

    if($('#edit_contact_image')[0].files[0]){
        formData.append('contact_image', $('#edit_contact_image')[0].files[0]);
    }

    formData.append('note', $('#edit_note').val());
    formData.append('status', $('#edit_status').val());

    $('.upload-loader').css('display','flex');

    $.ajax({
        url:'/admin/payments/update/'+id,
        type:'POST',
        data:formData,
        processData:false,
        contentType:false,
        success:function(){
            $('.upload-loader').hide();
            Swal.fire({ icon:'success', title:'Updated', timer:1500, showConfirmButton:false });
            setTimeout(()=>{ location.reload(); },1500);
        },
        error:function(){
            $('.upload-loader').hide();
            Swal.fire({ icon:'error', title:'Something went wrong' });
        }
    });
});

/* DELETE */
$(document).on('click', '.deleteBtn', function(){
    let id = $(this).data('id');
    Swal.fire({
        title:'Delete Payment?',
        icon:'warning',
        showCancelButton:true,
        confirmButtonColor:'#AD4224',
        confirmButtonText:'Delete'
    }).then((result)=>{
        if(result.isConfirmed){
            $('.upload-loader').css('display','flex');
            $.ajax({
                url:'/admin/payments/delete/'+id,
                type:'DELETE',
                success:function(){
                    location.reload();
                },
                error:function(){
                    $('.upload-loader').hide();
                }
            });
        }
    });
});

</script>

@endsection