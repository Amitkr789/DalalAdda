@extends('admin.layouts.app')
@section('title', 'Manage Admins')

@section('content')

@php
    $totalAdminsCount   = $admins->count();
    $superAdminsCount   = $admins->where('is_super_admin', true)->count();
    $limitedAdminsCount = $totalAdminsCount - $superAdminsCount;
    $initial = fn ($name) => strtoupper(substr(trim($name ?? '?'), 0, 1)) ?: '?';
    $moduleList = $modules ?? \App\Models\Admin\Admin::availableModules();
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap');

    :root{
        --paper:#F7F6F2; --surface:#FFFFFF; --border:#E6E2D8;
        --ink:#1B1D24; --ink-soft:#5B5E68; --muted:#9C9D95;
        --accent:#FF5A36; --accent-soft:#FFF0EA;
        --down:#5B6472; --critical:#AD4224; --good:#1F7A54;
        --radius:10px;
    }
    #adminsPage{
        font-family:'Inter',system-ui,sans-serif; color:var(--ink);
        background:var(--paper); padding:28px; border-radius:18px;
    }
    #adminsPage .num{ font-family:'Space Grotesk',sans-serif; font-variant-numeric:tabular-nums; }
    #adminsPage .eyebrow{ font-size:.7rem; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); font-weight:600; }

    .dash-head{ display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:14px; margin-bottom:22px; }
    .dash-head h4{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.6rem; color:var(--ink); margin:0 0 2px; }
    .dash-head .sub{ color:var(--ink-soft); font-size:.85rem; }

    .summary-line{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); display:flex; flex-wrap:wrap; margin-bottom:20px; }
    .summary-item{ padding:16px 22px; border-right:1px solid var(--border); flex:1 1 auto; min-width:140px; }
    .summary-item:last-child{ border-right:none; }
    .summary-item .eyebrow{ margin-bottom:5px; }
    .summary-item .num{ font-size:1.4rem; font-weight:700; }
    .summary-item .num.good{ color:var(--good); }
    .summary-item .num.critical{ color:var(--critical); }

    .toolbar-panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:14px 18px; margin-bottom:16px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
    .search-wrap{ position:relative; flex:1 1 260px; max-width:340px; }
    .search-wrap i{ position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--muted); font-size:.9rem; }
    .search-input{ width:100%; border:1px solid var(--border); border-radius:8px; padding:9px 12px 9px 34px; font-size:.85rem; color:var(--ink); background:var(--paper); }
    .search-input:focus{ outline:none; border-color:var(--ink); background:var(--surface); }
    .toolbar-actions{ display:flex; gap:10px; flex-wrap:wrap; }
    .toolbar-btn{ display:inline-flex; align-items:center; gap:7px; border:1px solid var(--border); background:var(--surface); color:var(--ink); border-radius:8px; padding:8px 14px; font-size:.82rem; font-weight:500; }
    .toolbar-btn:hover{ border-color:var(--ink); }
    .toolbar-btn.primary{ background:var(--ink); color:#fff; border-color:var(--ink); }
    .toolbar-btn.primary:hover{ background:#000; color:#fff; }

    .panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); margin-bottom:20px; }
    .panel-head{ padding:16px 20px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:6px; }
    .panel-head h6{ font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:.95rem; margin:0; color:var(--ink); }
    .panel-head .note{ font-size:.75rem; color:var(--muted); }
    .panel-body{ padding:6px 20px 18px; }

    .users-table{ width:100%; border-collapse:collapse; }
    .users-table th{ text-align:left; font-size:.68rem; text-transform:uppercase; letter-spacing:.07em; color:var(--muted); font-weight:600; padding:14px 10px 10px; border-bottom:1px solid var(--border); white-space:nowrap; }
    .users-table td{ padding:12px 10px; border-bottom:1px solid var(--border); font-size:.85rem; vertical-align:middle; color:var(--ink); }
    .users-table tr:last-child td{ border-bottom:none; }
    .user-cell{ display:flex; align-items:center; gap:10px; }
    .avatar-chip{ width:32px; height:32px; border-radius:50%; background:var(--accent-soft); color:var(--accent); font-weight:700; font-size:.8rem; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-family:'Space Grotesk',sans-serif; }
    .user-name{ font-weight:600; }
    .user-email{ color:var(--ink-soft); font-size:.8rem; }

    .switch{ position:relative; display:inline-block; width:38px; height:21px; vertical-align:middle; }
    .switch input{ opacity:0; width:0; height:0; position:absolute; }
    .switch .slider{ position:absolute; inset:0; background:#DCD8CC; border-radius:999px; cursor:pointer; transition:.18s; }
    .switch .slider::before{ content:''; position:absolute; width:15px; height:15px; left:3px; top:3px; background:#fff; border-radius:50%; transition:.18s; box-shadow:0 1px 2px rgba(0,0,0,.25); }
    .switch input:checked + .slider{ background:var(--good); }
    .switch input:checked + .slider::before{ transform:translateX(17px); }
    .switch input:focus-visible + .slider{ outline:2px solid var(--ink); outline-offset:2px; }

    .actions-cell{ display:flex; gap:6px; }
    .icon-btn{ width:32px; height:32px; display:inline-flex; align-items:center; justify-content:center; border:1px solid var(--border); border-radius:8px; color:var(--ink-soft); background:var(--surface); font-size:.95rem; }
    .icon-btn:hover{ border-color:var(--ink); color:var(--ink); }
    .icon-btn.danger:hover{ border-color:var(--critical); color:var(--critical); }

    .empty-note{ font-size:.8rem; color:var(--muted); text-align:center; padding:24px 0; }

    #adminsPage .dt-top{ display:flex; justify-content:flex-end; padding:2px 0 10px; }
    #adminsPage .dt-bottom{ display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; padding-top:14px; }
    #adminsPage .dataTables_length select{ border:1px solid var(--border); border-radius:7px; padding:4px 8px; font-size:.8rem; background:var(--surface); color:var(--ink-soft); }
    #adminsPage .dataTables_info{ color:var(--muted); font-size:.78rem; }
    #adminsPage .dataTables_paginate .paginate_button{ border:1px solid var(--border) !important; border-radius:7px !important; color:var(--ink-soft) !important; margin-left:4px; padding:4px 11px !important; background:var(--surface) !important; }
    #adminsPage .dataTables_paginate .paginate_button.current{ background:var(--ink) !important; color:#fff !important; border-color:var(--ink) !important; }
    #adminsPage .dataTables_paginate .paginate_button.disabled{ opacity:.4; }
    #adminsPage .dataTables_paginate .paginate_button:hover:not(.disabled){ background:var(--accent-soft) !important; color:var(--ink) !important; border-color:var(--accent) !important; }

    .brand-modal .modal-content{ background:var(--paper); border:none; border-radius:16px; overflow:hidden; box-shadow:0 24px 60px -12px rgba(27,29,36,.35); }
    .brand-modal .modal-header{ background:var(--ink); border:none; padding:18px 26px; position:sticky; top:0; z-index:5; }
    .brand-modal .modal-header h4, .brand-modal .modal-header h5{ font-family:'Space Grotesk',sans-serif; font-weight:700; margin:0; color:#fff; font-size:1.2rem; }
    .brand-modal .modal-body{ background:var(--paper); padding:26px; }
    .brand-modal .modal-footer{ background:var(--paper); border-top:1px solid var(--border); padding:16px 26px; }
    .brand-modal .modal-dialog-scrollable .modal-content{ max-height:calc(100vh - 3.5rem); }
    .btn-close-custom{ width:34px; height:34px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; background:rgba(255,255,255,.08); border:none; color:#fff; font-size:1.35rem; line-height:1; padding:0; float:right !important; }
    .btn-close-custom:hover{ background:rgba(255,255,255,.18); }

    .form-field{ margin-bottom:16px; }
    .form-field label{ display:block; font-size:.7rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:600; margin-bottom:6px; }
    .form-field input, .form-field textarea{ width:100%; border:1px solid var(--border); border-radius:8px; padding:9px 12px; font-size:.88rem; color:var(--ink); background:var(--surface); font-family:'Inter',sans-serif; }
    .form-field input:focus, .form-field textarea:focus{ outline:none; border-color:var(--ink); }
    .btn-ink{ background:var(--ink); color:#fff; border:1px solid var(--ink); border-radius:8px; padding:11px 18px; font-size:.85rem; font-weight:600; width:100%; }
    .btn-ink:hover{ background:#000; color:#fff; }

    .ud-card{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:22px; }

    .access-badge{ display:inline-block; padding:3px 10px; border-radius:999px; font-size:.72rem; font-weight:600; margin:2px 3px 2px 0; }
    .access-badge.full{ background:var(--accent-soft); color:var(--accent); }
    .access-badge.limited{ background:#EEF1F6; color:var(--down); }
    .access-badge.none{ background:#F3F1EA; color:var(--muted); }

    .switch-field{ display:flex; align-items:center; gap:8px; font-size:.85rem; color:var(--ink-soft); cursor:pointer; margin-bottom:0; }

    .perm-grid{ border-top:1px solid var(--border); padding-top:16px; margin-top:6px; transition:opacity .15s; }
    .perm-grid.disabled{ opacity:.4; pointer-events:none; }
    .perm-list{ display:grid; grid-template-columns:repeat(auto-fill, minmax(180px,1fr)); gap:10px 16px; }
    .perm-item{ display:flex; align-items:center; gap:10px; font-size:.85rem; color:var(--ink); cursor:pointer; margin-bottom:0; }

    @media (max-width:767px){
        #adminsPage{ padding:18px; }
        .summary-item{ flex:1 1 50%; }
        .perm-list{ grid-template-columns:1fr; }
    }
</style>

<div class="pc-container">
    <div class="pc-content">
        <div id="adminsPage">

            <div class="dash-head">
                <div>
                    <span class="eyebrow">Access control</span>
                    <h4>Manage Admins</h4>
                    <div class="sub">Create admin accounts and assign module-level access</div>
                </div>
            </div>

            <div class="summary-line">
                <div class="summary-item"><span class="eyebrow">Total Admins</span><div class="num">{{ $totalAdminsCount }}</div></div>
                <div class="summary-item"><span class="eyebrow">Super Admins</span><div class="num good">{{ $superAdminsCount }}</div></div>
                <div class="summary-item"><span class="eyebrow">Limited Access</span><div class="num critical">{{ $limitedAdminsCount }}</div></div>
            </div>

            <div class="toolbar-panel">
                <div class="search-wrap">
                    <i class="ti ti-search"></i>
                    <input type="text" id="adminSearch" class="search-input" placeholder="Search by name or email">
                </div>
                <div class="toolbar-actions">
                    <button class="toolbar-btn primary" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                        <i class="ti ti-plus"></i> Add Admin
                    </button>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h6>All admins</h6>
                    <span class="note">{{ $totalAdminsCount }} total</span>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="users-table" id="myTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Admin</th>
                                    <th>Access</th>
                                    <th width="130">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($admins as $admin)
                                @php $perms = $admin->permissions ?? []; @endphp
                                <tr id="adminRow{{ $admin->id }}">
                                    <td>{{ $admin->id }}</td>
                                    <td>
                                        <div class="user-cell">
                                            <div class="avatar-chip">{{ $initial($admin->name) }}</div>
                                            <div>
                                                <div class="user-name">{{ $admin->name }}</div>
                                                <div class="user-email">{{ $admin->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($admin->is_super_admin)
                                            <span class="access-badge full">Full Access</span>
                                        @elseif(count($perms))
                                            @foreach(array_slice($perms, 0, 2) as $p)
                                                <span class="access-badge limited">{{ $moduleList[$p] ?? $p }}</span>
                                            @endforeach
                                            @if(count($perms) > 2)
                                                <span class="access-badge limited">+{{ count($perms) - 2 }} more</span>
                                            @endif
                                        @else
                                            <span class="access-badge none">No Access</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="actions-cell">
                                            <button class="icon-btn viewAdmin" data-id="{{ $admin->id }}" title="View"><i class="ti ti-eye"></i></button>
                                            <button class="icon-btn editAdmin"
                                                data-id="{{ $admin->id }}"
                                                data-name="{{ $admin->name }}"
                                                data-email="{{ $admin->email }}"
                                                data-super="{{ $admin->is_super_admin ? 1 : 0 }}"
                                                data-permissions='@json($perms)'
                                                title="Edit"><i class="ti ti-edit"></i></button>
                                            <button class="icon-btn danger deleteAdmin" data-id="{{ $admin->id }}" title="Delete"><i class="ti ti-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="empty-note">No admins found</td></tr>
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
<div class="modal fade brand-modal" id="addAdminModal">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0">
            <div class="modal-header">
                <h5>Add Admin</h5>
                <button type="button" class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 form-field">
                        <label>Name</label>
                        <input type="text" id="name">
                    </div>
                    <div class="col-md-6 form-field">
                        <label>Email</label>
                        <input type="email" id="email">
                    </div>
                    <div class="col-md-6 form-field">
                        <label>Password</label>
                        <input type="password" id="password">
                    </div>
                    <div class="col-md-6 form-field d-flex align-items-center">
                        <label class="switch-field mt-4">
                            <span class="switch"><input type="checkbox" id="add_is_super"><span class="slider"></span></span>
                            Super Admin (full access)
                        </label>
                    </div>
                </div>

                <div class="perm-grid" id="addPermGrid">
                    <span class="eyebrow d-block mb-2">Module access</span>
                    <div class="perm-list">
                        @foreach($moduleList as $key => $label)
                        <label class="perm-item">
                            <span class="switch"><input type="checkbox" class="add-permission" value="{{ $key }}"><span class="slider"></span></span>
                            {{ $label }}
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-ink" id="saveAdmin">Save Admin</button>
            </div>
        </div>
    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade brand-modal" id="editAdminModal">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0">
            <div class="modal-header">
                <h5>Edit Admin</h5>
                <button type="button" class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit_id">
                <div class="row">
                    <div class="col-md-6 form-field">
                        <label>Name</label>
                        <input type="text" id="edit_name">
                    </div>
                    <div class="col-md-6 form-field">
                        <label>Email</label>
                        <input type="email" id="edit_email">
                    </div>
                    <div class="col-md-6 form-field">
                        <label>New Password</label>
                        <input type="password" id="edit_password" placeholder="Leave blank to keep current">
                    </div>
                    <div class="col-md-6 form-field d-flex align-items-center">
                        <label class="switch-field mt-4">
                            <span class="switch"><input type="checkbox" id="edit_is_super"><span class="slider"></span></span>
                            Super Admin (full access)
                        </label>
                    </div>
                </div>

                <div class="perm-grid" id="editPermGrid">
                    <span class="eyebrow d-block mb-2">Module access</span>
                    <div class="perm-list">
                        @foreach($moduleList as $key => $label)
                        <label class="perm-item">
                            <span class="switch"><input type="checkbox" class="edit-permission" value="{{ $key }}"><span class="slider"></span></span>
                            {{ $label }}
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-ink" id="updateAdmin">Update Admin</button>
            </div>
        </div>
    </div>
</div>

<!-- VIEW MODAL -->
<div class="modal fade brand-modal" id="viewAdminModal">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content border-0">
            <div class="modal-header">
                <h5>Admin Access</h5>
                <button type="button" class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div id="viewAdminBody"></div>
            </div>
        </div>
    </div>
</div>

<script>
let adminsTable;
$(document).ready(function () {
    adminsTable = $('#myTable').DataTable({ dom: '<"dt-top"l>rt<"dt-bottom"ip>' });
    $('#adminSearch').on('keyup', function () { adminsTable.search(this.value).draw(); });
});

function togglePermGrid(checkboxSel, gridSel) {
    $(gridSel).toggleClass('disabled', $(checkboxSel).is(':checked'));
}
$('#add_is_super').on('change', function () { togglePermGrid('#add_is_super', '#addPermGrid'); });
$(document).on('change', '#edit_is_super', function () { togglePermGrid('#edit_is_super', '#editPermGrid'); });

// =====================
// ADD ADMIN
// =====================
$("#saveAdmin").click(function () {
    let permissions = [];
    $('.add-permission:checked').each(function () { permissions.push($(this).val()); });

    $.ajax({
        url: '/admin/admin/store',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            name: $('#name').val(),
            email: $('#email').val(),
            password: $('#password').val(),
            is_super_admin: $('#add_is_super').is(':checked') ? 1 : 0,
            permissions: permissions
        },
        success: function (res) {
            Swal.fire({ icon: 'success', title: 'Success', text: res.message }).then(() => location.reload());
        },
        error: function (xhr) {
            Swal.fire({ icon: 'error', title: 'Oops...', text: (xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong' });
        }
    });
});

// =====================
// EDIT OPEN
// =====================
$(document).on('click', '.editAdmin', function () {
    let perms = $(this).data('permissions') || [];
    let isSuper = $(this).data('super') == 1;

    $('#edit_id').val($(this).data('id'));
    $('#edit_name').val($(this).data('name'));
    $('#edit_email').val($(this).data('email'));
    $('#edit_password').val('');
    $('#edit_is_super').prop('checked', isSuper);

    $('.edit-permission').prop('checked', false);
    perms.forEach(function (p) {
        $('.edit-permission[value="' + p + '"]').prop('checked', true);
    });

    togglePermGrid('#edit_is_super', '#editPermGrid');
    $('#editAdminModal').modal('show');
});

// =====================
// UPDATE ADMIN
// =====================
$("#updateAdmin").click(function () {
    let id = $('#edit_id').val();
    let permissions = [];
    $('.edit-permission:checked').each(function () { permissions.push($(this).val()); });

    $.ajax({
        url: '/admin/admin/update/' + id,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            name: $('#edit_name').val(),
            email: $('#edit_email').val(),
            password: $('#edit_password').val(),
            is_super_admin: $('#edit_is_super').is(':checked') ? 1 : 0,
            permissions: permissions
        },
        success: function (res) {
            Swal.fire({ icon: 'success', title: 'Success', text: res.message }).then(() => location.reload());
        },
        error: function (xhr) {
            Swal.fire({ icon: 'error', title: 'Oops...', text: (xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong' });
        }
    });
});

// =====================
// VIEW ADMIN
// =====================
$(document).on('click', '.viewAdmin', function () {
    let id = $(this).data('id');

    $.get('/admin/admin/view/' + id, function (res) {
        let admin = res.data;
        let modules = res.modules;
        let perms = admin.permissions || [];

        let rows = '';
        Object.keys(modules).forEach(function (key) {
            let granted = admin.is_super_admin || perms.includes(key);
            rows += `<label class="perm-item"><span class="access-badge ${granted ? 'full' : 'none'}">${granted ? 'Granted' : 'No access'}</span> ${modules[key]}</label>`;
        });

        $("#viewAdminBody").html(`
            <div class="ud-card">
                <div class="user-cell mb-3">
                    <div class="avatar-chip">${admin.name.charAt(0).toUpperCase()}</div>
                    <div>
                        <div class="user-name">${admin.name}</div>
                        <div class="user-email">${admin.email}</div>
                    </div>
                </div>
                ${admin.is_super_admin ? '<span class="access-badge full">Full Access — Super Admin</span>' : '<span class="access-badge limited">Limited Access</span>'}
                <div class="perm-list mt-3">${rows}</div>
            </div>
        `);

        $("#viewAdminModal").modal('show');
    });
});

// =====================
// DELETE ADMIN
// =====================
$(document).on('click', '.deleteAdmin', function () {
    let id = $(this).data('id');

    Swal.fire({
        title: 'Delete Admin?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Delete'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/admin/delete/' + id,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function (res) {
                    if (res.status) {
                        $('#adminRow' + id).remove();
                        Swal.fire({ icon: 'success', title: 'Deleted', text: res.message });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Oops...', text: res.message });
                    }
                }
            });
        }
    });
});
</script>

@endsection
