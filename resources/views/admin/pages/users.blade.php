@extends('admin.layouts.app')
@section('title', 'Manage Users')

@section('content')

@php
    $totalUsersCount   = $users->count();
    $blockedUsersCount = $users->where('is_blocked', true)->count();
    $activeUsersCount  = $totalUsersCount - $blockedUsersCount;
    $initial = fn ($name) => strtoupper(substr(trim($name ?? '?'), 0, 1)) ?: '?';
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
    #usersPage{
        font-family:'Inter',system-ui,sans-serif; color:var(--ink);
        background:var(--paper); padding:28px; border-radius:18px;
    }
    #usersPage .num{ font-family:'Space Grotesk',sans-serif; font-variant-numeric:tabular-nums; }
    #usersPage .eyebrow{ font-size:.7rem; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); font-weight:600; }

    /* header */
    .dash-head{ display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:14px; margin-bottom:22px; }
    .dash-head h4{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.6rem; color:var(--ink); margin:0 0 2px; }
    .dash-head .sub{ color:var(--ink-soft); font-size:.85rem; }

    /* summary strip */
    .summary-line{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); display:flex; flex-wrap:wrap; margin-bottom:20px; }
    .summary-item{ padding:16px 22px; border-right:1px solid var(--border); flex:1 1 auto; min-width:140px; }
    .summary-item:last-child{ border-right:none; }
    .summary-item .eyebrow{ margin-bottom:5px; }
    .summary-item .num{ font-size:1.4rem; font-weight:700; }
    .summary-item .num.good{ color:var(--good); }
    .summary-item .num.critical{ color:var(--critical); }

    /* toolbar */
    .toolbar-panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:14px 18px; margin-bottom:16px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
    .search-wrap{ position:relative; flex:1 1 260px; max-width:340px; }
    .search-wrap i{ position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--muted); font-size:.9rem; }
    .search-input{ width:100%; border:1px solid var(--border); border-radius:8px; padding:9px 12px 9px 34px; font-size:.85rem; color:var(--ink); background:var(--paper); }
    .search-input:focus{ outline:none; border-color:var(--ink); background:var(--surface); }
    .toolbar-actions{ display:flex; gap:10px; flex-wrap:wrap; }
    .toolbar-btn{ display:inline-flex; align-items:center; gap:7px; border:1px solid var(--border); background:var(--surface); color:var(--ink); border-radius:8px; padding:8px 14px; font-size:.82rem; font-weight:500; }
    .toolbar-btn:hover{ border-color:var(--ink); }
    .toolbar-btn.danger{ color:var(--critical); border-color:#EFDAD1; }
    .toolbar-btn.danger:hover{ border-color:var(--critical); }

    /* panel */
    .panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); margin-bottom:20px; }
    .panel-head{ padding:16px 20px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:6px; }
    .panel-head h6{ font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:.95rem; margin:0; color:var(--ink); }
    .panel-head .note{ font-size:.75rem; color:var(--muted); }
    .panel-body{ padding:6px 20px 18px; }

    /* table */
    .users-table{ width:100%; border-collapse:collapse; }
    .users-table th{ text-align:left; font-size:.68rem; text-transform:uppercase; letter-spacing:.07em; color:var(--muted); font-weight:600; padding:14px 10px 10px; border-bottom:1px solid var(--border); white-space:nowrap; }
    .users-table td{ padding:12px 10px; border-bottom:1px solid var(--border); font-size:.85rem; vertical-align:middle; color:var(--ink); }
    .users-table tr:last-child td{ border-bottom:none; }
    .user-cell{ display:flex; align-items:center; gap:10px; }
    .avatar-chip{ width:32px; height:32px; border-radius:50%; background:var(--accent-soft); color:var(--accent); font-weight:700; font-size:.8rem; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-family:'Space Grotesk',sans-serif; }
    .user-name{ font-weight:600; }
    .user-email{ color:var(--ink-soft); font-size:.8rem; }

    /* toggle switch */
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

    /* icon action buttons */
    .actions-cell{ display:flex; gap:6px; }
    .icon-btn{ width:32px; height:32px; display:inline-flex; align-items:center; justify-content:center; border:1px solid var(--border); border-radius:8px; color:var(--ink-soft); background:var(--surface); font-size:.95rem; }
    .icon-btn:hover{ border-color:var(--ink); color:var(--ink); }
    .icon-btn.danger:hover{ border-color:var(--critical); color:var(--critical); }

    .empty-note{ font-size:.8rem; color:var(--muted); text-align:center; padding:24px 0; }

    /* datatables overrides */
    #usersPage .dt-top{ display:flex; justify-content:flex-end; padding:2px 0 10px; }
    #usersPage .dt-bottom{ display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; padding-top:14px; }
    #usersPage .dataTables_length select{ border:1px solid var(--border); border-radius:7px; padding:4px 8px; font-size:.8rem; background:var(--surface); color:var(--ink-soft); }
    #usersPage .dataTables_info{ color:var(--muted); font-size:.78rem; }
    #usersPage .dataTables_paginate .paginate_button{ border:1px solid var(--border) !important; border-radius:7px !important; color:var(--ink-soft) !important; margin-left:4px; padding:4px 11px !important; background:var(--surface) !important; }
    #usersPage .dataTables_paginate .paginate_button.current{ background:var(--ink) !important; color:#fff !important; border-color:var(--ink) !important; }
    #usersPage .dataTables_paginate .paginate_button.disabled{ opacity:.4; }
    #usersPage .dataTables_paginate .paginate_button:hover:not(.disabled){ background:var(--accent-soft) !important; color:var(--ink) !important; border-color:var(--accent) !important; }

    /* modal restyle */
    .brand-modal .modal-content{ background:var(--paper); border:none; border-radius:16px; overflow:hidden; box-shadow:0 24px 60px -12px rgba(27,29,36,.35); }
    .brand-modal .modal-header{ background:var(--ink); border:none; padding:18px 26px; position:sticky; top:0; z-index:5; }
    .brand-modal .modal-header h4, .brand-modal .modal-header h5{ font-family:'Space Grotesk',sans-serif; font-weight:700; margin:0; color:#fff; font-size:1.2rem; }
    .brand-modal .modal-body{ background:var(--paper); padding:26px; }
    .brand-modal .modal-footer{ background:var(--paper); border-top:1px solid var(--border); padding:16px 26px; }
    .brand-modal.modal .modal-dialog{ transition:transform .25s ease-out; }
    .brand-modal .modal-dialog-scrollable .modal-content{ max-height:calc(100vh - 3.5rem); }
    .btn-close-custom{ width:34px; height:34px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; background:rgba(255,255,255,.08); border:none; color:#fff; font-size:1.35rem; line-height:1; padding:0;float:right !important; }

    .btn-close-custom:hover{ background:rgba(255,255,255,.18); }

    .form-field{ margin-bottom:16px; }
    .form-field label{ display:block; font-size:.7rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:600; margin-bottom:6px; }
    .form-field input, .form-field textarea{ width:100%; border:1px solid var(--border); border-radius:8px; padding:9px 12px; font-size:.88rem; color:var(--ink); background:var(--surface); font-family:'Inter',sans-serif; }
    .form-field input:focus, .form-field textarea:focus{ outline:none; border-color:var(--ink); }
    .btn-ink{ background:var(--ink); color:#fff; border:1px solid var(--ink); border-radius:8px; padding:11px 18px; font-size:.85rem; font-weight:600; width:100%; }
    .btn-ink:hover{ background:#000; color:#fff; }
    .btn-ink:disabled{ opacity:.6; }

    /* view-modal injected content */
    .ud-card{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:22px; }
    .ud-avatar{ width:88px; height:88px; border-radius:50%; object-fit:cover; margin-bottom:14px; border:1px solid var(--border); }
    .ud-name{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.25rem; margin:0 0 2px; }
    .ud-email{ color:var(--ink-soft); font-size:.85rem; margin-bottom:16px; }
    .ud-info-grid{ display:grid; grid-template-columns:1fr 1fr; gap:12px 16px; text-align:left; }
    .ud-info-grid .ud-label{ font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:600; margin-bottom:2px; }
    .ud-info-grid .ud-value{ font-size:.85rem; color:var(--ink); word-break:break-word; }
    .ud-bio{ grid-column:1 / -1; }
    .ud-wallet-num{ font-family:'Space Grotesk',sans-serif; font-size:2rem; font-weight:700; color:var(--good); margin:6px 0 16px; }
    .ud-tx-table{ width:100%; border-collapse:collapse; font-size:.83rem; }
    .ud-tx-table th{ text-align:left; font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:600; padding:0 10px 10px 0; border-bottom:1px solid var(--border); }
    .ud-tx-table td{ padding:11px 10px 11px 0; border-bottom:1px solid var(--border); color:var(--ink-soft); }
    .ud-tx-table tr:last-child td{ border-bottom:none; }
    .tx-pill{ display:inline-block; padding:2px 10px; border-radius:999px; font-size:.72rem; font-weight:600; }
    .tx-pill.credit{ background:#E9F6EF; color:var(--good); }
    .tx-pill.debit{ background:#FBEAE3; color:var(--critical); }

    @media (max-width:767px){
        #usersPage{ padding:18px; }
        .summary-item{ flex:1 1 50%; }
        .ud-info-grid{ grid-template-columns:1fr; }
    }
</style>

<div class="pc-container">
    <div class="pc-content">
        <div id="usersPage">

            <!-- HEADER -->
            <div class="dash-head">
                <div>
                    <span class="eyebrow">Marketplace overview</span>
                    <h4>Manage Users</h4>
                    <div class="sub">View accounts, toggle access, and manage wallets</div>
                </div>
            </div>

            <!-- SUMMARY -->
            <div class="summary-line">
                <div class="summary-item"><span class="eyebrow">Total Users</span><div class="num">{{ number_format($totalUsersCount) }}</div></div>
                <div class="summary-item"><span class="eyebrow">Active</span><div class="num good">{{ number_format($activeUsersCount) }}</div></div>
                <div class="summary-item"><span class="eyebrow">Blocked</span><div class="num critical">{{ number_format($blockedUsersCount) }}</div></div>
            </div>

            <!-- TOOLBAR -->
            <div class="toolbar-panel">
                <div class="search-wrap">
                    <i class="ti ti-search"></i>
                    <input type="text" id="userSearch" class="search-input" placeholder="Search by name, email or phone">
                </div>
                <div class="toolbar-actions">
                    <label class="toolbar-btn" style="cursor:pointer;">
                        <input type="checkbox" id="selectAll" style="margin-right:2px;"> Select all
                    </label>
                    <button class="toolbar-btn" id="bulkBlock"><i class="ti ti-toggle-left"></i> Block / Unblock selected</button>
                    <button class="toolbar-btn danger" id="bulkDelete"><i class="ti ti-trash"></i> Delete selected</button>
                </div>
            </div>

            <!-- TABLE -->
            <div class="panel">
                <div class="panel-head">
                    <h6>All users</h6>
                    <span class="note">{{ number_format($totalUsersCount) }} total</span>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="users-table" id="myTable">
                            <thead>
                                <tr>
                                    <th width="34"></th>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th width="120">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                <tr id="userRow{{ $user->id }}">
                                    <td><input type="checkbox" class="userCheckbox" value="{{ $user->id }}"></td>
                                    <td>{{ $user->id }}</td>
                                    <td>
                                        <div class="user-cell">
                                            <div class="avatar-chip">{{ $initial($user->name) }}</div>
                                            <div>
                                                <div class="user-name">{{ $user->name }}</div>
                                                <div class="user-email">{{ $user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->phone ?? '—' }}</td>
                                    <td>
                                        <div class="status-cell">
                                            <label class="switch">
                                                <input type="checkbox" class="block-toggle" data-id="{{ $user->id }}" {{ !$user->is_blocked ? 'checked' : '' }}>
                                                <span class="slider"></span>
                                            </label>
                                            <span class="status-text {{ $user->is_blocked ? 'blocked' : 'active' }}">
                                                {{ $user->is_blocked ? 'Blocked' : 'Active' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="actions-cell">
                                            <button class="icon-btn viewUser" data-id="{{ $user->id }}" title="View"><i class="ti ti-eye"></i></button>
                                            <button
                                                class="icon-btn editUser"
                                                data-id="{{ $user->id }}"
                                                data-name="{{ $user->name }}"
                                                data-email="{{ $user->email }}"
                                                data-phone="{{ $user->phone }}"
                                                data-whatsapp="{{ $user->whatsapp_number }}"
                                                data-address="{{ $user->address }}"
                                                data-bio="{{ $user->bio }}"
                                                title="Edit"><i class="ti ti-edit"></i></button>
                                            <button class="icon-btn danger deleteUser" data-id="{{ $user->id }}" title="Delete"><i class="ti ti-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="empty-note">No users found</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- VIEW MODAL -->
<div class="modal fade brand-modal" id="viewUserModal">
    <div class="modal-dialog modal-fullscreen modal-dialog-scrollable">
        <div class="modal-content border-0">
            <div class="modal-header">
                <h4>User Details</h4>
                <button type="button" class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div id="viewUserBody"></div>
            </div>
        </div>
    </div>
</div>

<!-- EDIT USER MODAL -->
<div class="modal fade brand-modal" id="editUserModal">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header">
                <h5>Edit User</h5>
                <button type="button" class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit_user_id">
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
                        <label>Phone</label>
                        <input type="text" id="edit_phone">
                    </div>
                    <div class="col-md-6 form-field">
                        <label>Whatsapp Number</label>
                        <input type="text" id="edit_whatsapp">
                    </div>
                    <div class="col-12 form-field">
                        <label>Address</label>
                        <textarea rows="2" id="edit_address"></textarea>
                    </div>
                    <div class="col-12 form-field">
                        <label>Bio</label>
                        <textarea rows="4" id="edit_bio"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-ink" id="updateUserBtn">Update User</button>
            </div>
        </div>
    </div>
</div>

<script>
/* ---------------- DATATABLE + CUSTOM SEARCH ---------------- */
let usersTable;
$(document).ready(function () {
    usersTable = $('#myTable').DataTable({
        dom: '<"dt-top"l>rt<"dt-bottom"ip>'
    });

    $('#userSearch').on('keyup', function () {
        usersTable.search(this.value).draw();
    });
});

/* ---------------- BLOCK / UNBLOCK TOGGLE ---------------- */
$(document).on('change', '.block-toggle', function () {
    let toggle = $(this);
    let id = toggle.data('id');

    toggle.prop('disabled', true);

    $.post('/admin/user/block/' + id, { _token: '{{ csrf_token() }}' })
        .done(function (res) {
            let isBlocked = !!res.blocked;
            toggle.prop('checked', !isBlocked);
            toggle.closest('.status-cell').find('.status-text')
                .text(isBlocked ? 'Blocked' : 'Active')
                .toggleClass('active', !isBlocked)
                .toggleClass('blocked', isBlocked);
        })
        .fail(function () {
            toggle.prop('checked', !toggle.prop('checked'));
            Swal.fire('Error', 'Could not update status', 'error');
        })
        .always(function () {
            toggle.prop('disabled', false);
        });
});

/* ---------------- OPEN EDIT MODAL ---------------- */
$(document).on('click', '.editUser', function () {
    $("#edit_user_id").val($(this).data('id'));
    $("#edit_name").val($(this).data('name'));
    $("#edit_email").val($(this).data('email'));
    $("#edit_phone").val($(this).data('phone'));
    $("#edit_whatsapp").val($(this).data('whatsapp'));
    $("#edit_address").val($(this).data('address'));
    $("#edit_bio").val($(this).data('bio'));

    $("#editUserModal").modal('show');
});

/* ---------------- UPDATE USER ---------------- */
$(document).on('click', '#updateUserBtn', function () {
    let id = $("#edit_user_id").val();

    $.ajax({
        url: '/admin/user/update/' + id,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            name: $("#edit_name").val(),
            email: $("#edit_email").val(),
            phone: $("#edit_phone").val(),
            whatsapp_number: $("#edit_whatsapp").val(),
            address: $("#edit_address").val(),
            bio: $("#edit_bio").val()
        },
        beforeSend: function () {
            $("#updateUserBtn").html('Please wait…').prop('disabled', true);
        },
        success: function () {
            Swal.fire({ icon: 'success', title: 'User Updated Successfully' }).then(() => {
                location.reload();
            });
        },
        complete: function () {
            $("#updateUserBtn").html('Update User').prop('disabled', false);
        }
    });
});

/* ---------------- VIEW USER ---------------- */
$(document).on('click', '.viewUser', function () {
    let id = $(this).data('id');

    $.get('/admin/user/view/' + id, function (res) {
        let user = res.data;
        let wallet = user.wallet ? user.wallet.credits : 0;
        let transactions = '';

        if (user.transactions.length > 0) {
            user.transactions.forEach(function (item) {
                transactions += `
                <tr>
                    <td>${item.id}</td>
                    <td><span class="tx-pill ${item.type == 'Credit' ? 'credit' : 'debit'}">${item.type}</span></td>
                    <td>${item.amount}</td>
                    <td>${item.remark ?? '-'}</td>
                    <td>${item.created_at}</td>
                </tr>`;
            });
        } else {
            transactions = `<tr><td colspan="5" class="empty-note">No transactions found</td></tr>`;
        }

        let profileImage = user.profile_photo
            ? `/uploads/profile/${user.profile_photo}`
            : `https://ui-avatars.com/api/?name=${user.name}`;

        $("#viewUserBody").html(`
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="ud-card text-center">
                    <img src="${profileImage}" class="ud-avatar">
                    <div class="ud-name">${user.name}</div>
                    <div class="ud-email">${user.email}</div>
                    <div class="ud-info-grid text-start">
                        <div><div class="ud-label">Phone</div><div class="ud-value">${user.phone ?? '-'}</div></div>
                        <div><div class="ud-label">Whatsapp</div><div class="ud-value">${user.whatsapp_number ?? '-'}</div></div>
                        <div><div class="ud-label">Instagram</div><div class="ud-value">${user.instagram ?? '-'}</div></div>
                        <div><div class="ud-label">Telegram</div><div class="ud-value">${user.telegram ?? '-'}</div></div>
                        <div><div class="ud-label">Facebook</div><div class="ud-value">${user.facebook ?? '-'}</div></div>
                        <div><div class="ud-label">Website</div><div class="ud-value">${user.website ?? '-'}</div></div>
                        <div class="ud-bio"><div class="ud-label">Bio</div><div class="ud-value">${user.bio ?? '-'}</div></div>
                    </div>
                </div>

                <div class="ud-card mt-4">
                    <span class="eyebrow">Wallet balance</span>
                    <div class="ud-wallet-num">₹${wallet}</div>
                    <form id="walletForm">
                        <input type="hidden" id="walletUserId" value="${user.id}">
                        <div class="form-field">
                            <label>Amount</label>
                            <input type="number" id="walletAmount" placeholder="Enter amount">
                        </div>
                        <div class="form-field">
                            <label>Type</label>
                            <select id="walletType" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:.88rem;background:var(--surface);">
                                <option value="Credit">Add Credit</option>
                                <option value="Debit">Deduct Credit</option>
                            </select>
                        </div>
                        <div class="form-field">
                            <label>Remark</label>
                            <textarea id="walletRemark" placeholder="Remark"></textarea>
                        </div>
                        <button type="submit" class="btn-ink">Update Wallet</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="ud-card">
                    <h6 class="mb-3" style="font-family:'Space Grotesk',sans-serif;font-weight:600;">Wallet Transaction History</h6>
                    <div class="table-responsive">
                        <table class="ud-tx-table">
                            <thead><tr><th>ID</th><th>Type</th><th>Amount</th><th>Remark</th><th>Date</th></tr></thead>
                            <tbody>${transactions}</tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        `);

        $("#viewUserModal").modal('show');
    });
});

/* ---------------- WALLET UPDATE ---------------- */
$(document).on('submit', '#walletForm', function (e) {
    e.preventDefault();
    let id = $("#walletUserId").val();

    $.post('/admin/user/wallet/' + id, {
        _token: '{{ csrf_token() }}',
        amount: $("#walletAmount").val(),
        type: $("#walletType").val(),
        remark: $("#walletRemark").val()
    }, function () {
        Swal.fire({ icon: 'success', title: 'Wallet Updated' }).then(() => {
            $(".viewUser[data-id='" + id + "']").click();
        });
    });
});

/* ---------------- DELETE USER ---------------- */
$(document).on('click', '.deleteUser', function () {
    let id = $(this).data('id');

    Swal.fire({
        title: 'Are you sure?',
        text: "User will be deleted",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#AD4224',
        confirmButtonText: 'Delete'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/user/delete/' + id,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function () {
                    $('#userRow' + id).remove();
                    Swal.fire('Deleted!', 'User deleted successfully', 'success');
                }
            });
        }
    });
});

/* ---------------- SELECT ALL ---------------- */
$("#selectAll").on('change', function () {
    $(".userCheckbox").prop('checked', $(this).prop('checked'));
});

/* ---------------- BULK DELETE ---------------- */
$("#bulkDelete").click(function () {
    let ids = [];
    $(".userCheckbox:checked").each(function () { ids.push($(this).val()); });

    if (ids.length == 0) {
        Swal.fire('Error', 'Select users first', 'error');
        return;
    }

    Swal.fire({
        title: 'Delete Selected Users?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#AD4224'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('/admin/users/bulk-delete', {
                _token: '{{ csrf_token() }}',
                ids: ids
            }, function () {
                Swal.fire('Deleted!', 'User deleted successfully', 'success');
                location.reload();
            });
        }
    });
});

/* ---------------- BULK BLOCK ---------------- */
$("#bulkBlock").click(function () {
    let ids = [];
    $(".userCheckbox:checked").each(function () { ids.push($(this).val()); });

    if (ids.length == 0) {
        Swal.fire('Error', 'Select users first', 'error');
        return;
    }

    $.post('/admin/users/bulk-block', {
        _token: '{{ csrf_token() }}',
        ids: ids
    }, function () {
        Swal.fire('Updated!', 'User status updated successfully', 'success');
        location.reload();
    });
});
</script>

@endsection