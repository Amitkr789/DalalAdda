@extends('admin.layouts.app')

@section('title', 'Payment Transactions')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap');

    :root{
        --paper:#F7F6F2; --surface:#FFFFFF; --border:#E6E2D8;
        --ink:#1B1D24; --ink-soft:#5B5E68; --muted:#9C9D95;
        --accent:#FF5A36; --accent-soft:#FFF0EA;
        --good:#1F7A54; --good-soft:#F3FBF7; --good-border:#BFE6D2;
        --critical:#AD4224; --critical-soft:#FDF3EF; --critical-border:#EFDAD1;
        --pending:#B8860B; --pending-soft:#FFF8E8; --pending-border:#F0DFAE;
        --radius:10px;
    }
    #ordersPage{
        font-family:'Inter',system-ui,sans-serif; color:var(--ink);
        background:var(--paper); padding:28px; border-radius:18px;
    }
    #ordersPage .eyebrow{ font-size:.7rem; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); font-weight:600; }
    .dash-head{ margin-bottom:20px; }
    .dash-head h4{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.6rem; color:var(--ink); margin:0 0 2px; }
    .dash-head .sub{ color:var(--ink-soft); font-size:.85rem; }

    /* STAT CARDS */
    .stat-grid{ display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:14px; margin-bottom:20px; }
    .stat-card{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:16px 18px; }
    .stat-card .lbl{ font-size:.72rem; text-transform:uppercase; letter-spacing:.05em; color:var(--muted); font-weight:600; }
    .stat-card .val{ font-family:'Space Grotesk',sans-serif; font-size:1.5rem; font-weight:700; margin-top:4px; }
    .stat-card.warn .val{ color:var(--pending); }
    .stat-card.good .val{ color:var(--good); }
    .stat-card.bad .val{ color:var(--critical); }

    /* TOOLBAR */
    .toolbar-panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:14px 18px; margin-bottom:16px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
    .filter-group{ display:flex; gap:10px; flex-wrap:wrap; align-items:center; }
    .form-select-brand{ border:1px solid var(--border); border-radius:8px; padding:8px 12px; font-size:.83rem; background:var(--paper); color:var(--ink-soft); }
    .search-wrap{ position:relative; flex:1 1 220px; max-width:280px; }
    .search-wrap i{ position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--muted); font-size:.9rem; }
    .search-input{ width:100%; border:1px solid var(--border); border-radius:8px; padding:9px 12px 9px 34px; font-size:.85rem; color:var(--ink); background:var(--paper); }
    .search-input:focus{ outline:none; border-color:var(--ink); background:var(--surface); }

    /* PANEL / TABLE */
    .panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); margin-bottom:20px; }
    .panel-head{ padding:16px 20px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:6px; }
    .panel-head h6{ font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:.95rem; margin:0; color:var(--ink); }
    .panel-head .note{ font-size:.75rem; color:var(--muted); }
    .panel-body{ padding:6px 20px 18px; }

    .ads-table{ width:100%; border-collapse:collapse; }
    .ads-table th{ text-align:left; font-size:.68rem; text-transform:uppercase; letter-spacing:.07em; color:var(--muted); font-weight:600; padding:14px 10px 10px; border-bottom:1px solid var(--border); white-space:nowrap; }
    .ads-table td{ padding:12px 10px; border-bottom:1px solid var(--border); font-size:.85rem; vertical-align:middle; color:var(--ink); }
    .ads-table tr:last-child td{ border-bottom:none; }

    .user-name{ font-weight:600; }
    .user-email{ font-size:.75rem; color:var(--muted); }

    .gw-badge{ display:inline-flex; align-items:center; gap:6px; font-size:.75rem; font-weight:700; padding:4px 11px; border-radius:999px; text-transform:capitalize; }
    .gw-badge.manual{ background:#EEF0F2; color:var(--ink-soft); }
    .gw-badge.razorpay{ background:#E9F1FF; color:#1D4ED8; }
    .gw-badge.paypal{ background:#E7F0FF; color:#003087; }

    .amount-val{ font-family:'Space Grotesk',sans-serif; font-weight:700; }
    .credit-chip{ display:inline-block; background:var(--accent-soft); color:var(--accent); padding:3px 10px; border-radius:999px; font-size:.72rem; font-weight:600; }

    .status-pill{ display:inline-flex; align-items:center; gap:6px; font-size:.75rem; font-weight:600; padding:4px 12px; border-radius:999px; }
    .status-pill.success{ background:var(--good-soft); color:var(--good); border:1px solid var(--good-border); }
    .status-pill.pending{ background:var(--pending-soft); color:var(--pending); border:1px solid var(--pending-border); }
    .status-pill.failed{ background:var(--critical-soft); color:var(--critical); border:1px solid var(--critical-border); }
    .status-pill .dot{ width:6px; height:6px; border-radius:50%; background:currentColor; }

    .ref-id{ font-size:.72rem; color:var(--muted); font-family:monospace; word-break:break-all; max-width:160px; display:block; }

    .icon-btn{ display:inline-flex; align-items:center; gap:6px; border:1px solid var(--border); background:var(--surface); color:var(--ink); border-radius:8px; padding:7px 12px; font-size:.78rem; font-weight:600; cursor:pointer; white-space:nowrap; }
    .icon-btn:hover{ border-color:var(--ink); }
    .icon-btn.good{ background:var(--good); color:#fff; border-color:var(--good); }
    .icon-btn.good:hover{ background:#166a47; }
    .icon-btn.danger{ color:var(--critical); border-color:var(--critical-border); }
    .icon-btn.danger:hover{ border-color:var(--critical); }
    .actions-cell{ display:flex; gap:6px; flex-wrap:wrap; }

    .empty-note{ font-size:.8rem; color:var(--muted); text-align:center; padding:24px 0; }

    /* datatables overrides */
    #ordersPage .dt-top{ display:flex; justify-content:flex-end; padding:2px 0 10px; }
    #ordersPage .dataTables_length select{ border:1px solid var(--border); border-radius:7px; padding:4px 8px; font-size:.8rem; background:var(--surface); color:var(--ink-soft); }
    #ordersPage .dataTables_info{ display:none; }
    #ordersPage .dataTables_paginate{ display:none; }
    #ordersPage .page-link{ border:1px solid var(--border) !important; color:var(--ink-soft) !important; border-radius:7px !important; margin-left:4px; font-size:.82rem; }
    #ordersPage .page-item.active .page-link{ background:var(--ink) !important; border-color:var(--ink) !important; color:#fff !important; }

    /* modal */
    .brand-modal .modal-content{ background:var(--paper); border:none; border-radius:16px; overflow:hidden; box-shadow:0 24px 60px -12px rgba(27,29,36,.35); }
    .brand-modal .modal-header{ background:var(--ink); border:none; padding:18px 26px; }
    .brand-modal .modal-header h5{ font-family:'Space Grotesk',sans-serif; font-weight:700; margin:0; color:#fff; font-size:1.15rem; }
    .brand-modal .modal-body{ background:var(--paper); padding:22px 26px; }
    .btn-close-custom{ width:34px; height:34px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; background:rgba(255,255,255,.08); border:none; color:#fff; font-size:1.35rem; line-height:1; padding:0; }
    .btn-close-custom:hover{ background:rgba(255,255,255,.18); }
    .detail-row{ display:flex; justify-content:space-between; padding:9px 0; border-bottom:1px solid var(--border); font-size:.85rem; }
    .detail-row:last-child{ border-bottom:none; }
    .detail-row .k{ color:var(--muted); font-weight:600; }
    .detail-row .v{ text-align:right; word-break:break-all; max-width:60%; }
    .meta-box{ background:var(--surface); border:1px solid var(--border); border-radius:10px; padding:14px; margin-top:14px; font-size:.75rem; font-family:monospace; max-height:220px; overflow:auto; white-space:pre-wrap; color:var(--ink-soft); }

    @media (max-width:767px){ #ordersPage{ padding:18px; } }
</style>

<div class="pc-container">
<div class="pc-content">
<div id="ordersPage">

    <div class="dash-head">
        <span class="eyebrow">Billing settings</span>
        <h4>Payment Transactions</h4>
        <div class="sub">All wallet recharge transactions — Manual, Razorpay &amp; PayPal in one place</div>
    </div>

    <!-- STAT CARDS -->
    <div class="stat-grid">
        <div class="stat-card">
            <div class="lbl">Total Transactions</div>
            <div class="val">{{ $stats['total'] }}</div>
        </div>
        <div class="stat-card good">
            <div class="lbl">Successful</div>
            <div class="val">{{ $stats['success'] }}</div>
        </div>
        <div class="stat-card warn">
            <div class="lbl">Pending Review</div>
            <div class="val">{{ $stats['pending'] }}</div>
        </div>
        <div class="stat-card bad">
            <div class="lbl">Failed / Rejected</div>
            <div class="val">{{ $stats['failed'] }}</div>
        </div>
        <div class="stat-card warn">
            <div class="lbl">Manual Awaiting Approval</div>
            <div class="val">{{ $stats['manual_pending'] }}</div>
        </div>
        <div class="stat-card good">
            <div class="lbl">Total Credited (₹)</div>
            <div class="val">₹{{ number_format($stats['total_credited'], 2) }}</div>
        </div>
    </div>

    <!-- TOOLBAR -->
    <div class="toolbar-panel">
        <div class="search-wrap">
            <i class="ti ti-search"></i>
            <input type="text" id="orderSearch" class="search-input" placeholder="Search this page&hellip;">
        </div>

        <div class="filter-group">
            <select class="form-select-brand" id="gatewayFilter">
                <option value="all" {{ !request('gateway') || request('gateway') == 'all' ? 'selected' : '' }}>All Gateways</option>
                <option value="manual" {{ request('gateway') == 'manual' ? 'selected' : '' }}>Manual</option>
                <option value="razorpay" {{ request('gateway') == 'razorpay' ? 'selected' : '' }}>Razorpay</option>
                <option value="paypal" {{ request('gateway') == 'paypal' ? 'selected' : '' }}>PayPal</option>
            </select>

            <select class="form-select-brand" id="statusFilter">
                <option value="all" {{ !request('status') || request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Success</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
            </select>
        </div>
    </div>

    <!-- TABLE -->
    <div class="panel">
        <div class="panel-head">
            <h6>All transactions</h6>
            <span class="note">{{ $orders->count() }} records</span>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table class="ads-table" id="myTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Gateway</th>
                            <th>Amount</th>
                            <th>Credits</th>
                            <th>Reference</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th width="200">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td class="sub-id">#{{ $order->id }}</td>
                            <td>
                                <div class="user-name">{{ $order->user->name ?? 'Deleted User' }}</div>
                                <div class="user-email">{{ $order->user->email ?? '-' }}</div>
                            </td>
                            <td>
                                <span class="gw-badge {{ $order->gateway }}">
                                    @if($order->gateway === 'manual')
                                        <i class="ti ti-qrcode"></i>
                                    @elseif($order->gateway === 'razorpay')
                                        <i class="ti ti-credit-card"></i>
                                    @else
                                        <i class="ti ti-brand-paypal"></i>
                                    @endif
                                    {{ $order->gateway }}
                                </span>
                            </td>
                            <td class="amount-val">₹{{ number_format($order->amount, 2) }}</td>
                            <td><span class="credit-chip">{{ $order->credits }}</span></td>
                            <td>
                                @if($order->gateway_payment_id)
                                    <span class="ref-id">Pay: {{ $order->gateway_payment_id }}</span>
                                @endif
                                @if($order->gateway_order_id)
                                    <span class="ref-id">Ord: {{ $order->gateway_order_id }}</span>
                                @endif
                                @if(!$order->gateway_order_id && !$order->gateway_payment_id)
                                    <span class="ref-id">—</span>
                                @endif
                            </td>
                            <td>
                                @if($order->status === 'success')
                                    <span class="status-pill success"><span class="dot"></span> Success</span>
                                @elseif($order->status === 'pending')
                                    <span class="status-pill pending"><span class="dot"></span> Pending</span>
                                @else
                                    <span class="status-pill failed"><span class="dot"></span> Failed</span>
                                @endif
                            </td>
                            <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                            <td>
                                <div class="actions-cell">

                                    <button class="icon-btn viewDetailsBtn"
                                        data-user="{{ $order->user->name ?? 'Deleted User' }}"
                                        data-email="{{ $order->user->email ?? '-' }}"
                                        data-gateway="{{ ucfirst($order->gateway) }}"
                                        data-amount="₹{{ number_format($order->amount, 2) }}"
                                        data-credits="{{ $order->credits }}"
                                        data-order-id="{{ $order->gateway_order_id ?? '-' }}"
                                        data-payment-id="{{ $order->gateway_payment_id ?? '-' }}"
                                        data-status="{{ ucfirst($order->status) }}"
                                        data-date="{{ $order->created_at->format('d M Y, h:i A') }}"
                                        data-meta='@json($order->meta ?? [])'>
                                        <i class="ti ti-eye"></i> View
                                    </button>

                                    @if($order->gateway === 'manual' && $order->status === 'pending')
                                        <button class="icon-btn good approveBtn" data-id="{{ $order->id }}">
                                            <i class="ti ti-check"></i> Approve
                                        </button>
                                        <button class="icon-btn danger rejectBtn" data-id="{{ $order->id }}">
                                            <i class="ti ti-x"></i> Reject
                                        </button>
                                    @endif

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="9" class="empty-note">No transactions found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
</div>
</div>

<!-- DETAILS MODAL -->
<div class="modal fade brand-modal" id="detailsModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<div class="modal-header">
    <h5>Transaction Details</h5>
    <button class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
</div>
<div class="modal-body">
    <div class="detail-row"><span class="k">User</span><span class="v" id="d_user"></span></div>
    <div class="detail-row"><span class="k">Email</span><span class="v" id="d_email"></span></div>
    <div class="detail-row"><span class="k">Gateway</span><span class="v" id="d_gateway"></span></div>
    <div class="detail-row"><span class="k">Amount</span><span class="v" id="d_amount"></span></div>
    <div class="detail-row"><span class="k">Credits</span><span class="v" id="d_credits"></span></div>
    <div class="detail-row"><span class="k">Order ID</span><span class="v" id="d_order_id"></span></div>
    <div class="detail-row"><span class="k">Payment ID</span><span class="v" id="d_payment_id"></span></div>
    <div class="detail-row"><span class="k">Status</span><span class="v" id="d_status"></span></div>
    <div class="detail-row"><span class="k">Date</span><span class="v" id="d_date"></span></div>

    <div class="meta-box" id="d_meta"></div>
</div>
</div>
</div>
</div>

<script>

$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

let ordersTable;
$(document).ready(function () {
    ordersTable = $('#myTable').DataTable({ dom: '<"dt-top"l>rt' });

    $('#orderSearch').on('keyup', function () {
        ordersTable.search(this.value).draw();
    });
});

/* SERVER-SIDE FILTERS (gateway / status) */
function applyFilters(){
    let gateway = $('#gatewayFilter').val();
    let status  = $('#statusFilter').val();
    window.location.href = '/admin/payment-orders?gateway=' + gateway + '&status=' + status;
}
$('#gatewayFilter, #statusFilter').on('change', applyFilters);

/* VIEW DETAILS */
$(document).on('click', '.viewDetailsBtn', function(){
    let d = $(this).data();

    $('#d_user').text(d.user);
    $('#d_email').text(d.email);
    $('#d_gateway').text(d.gateway);
    $('#d_amount').text(d.amount);
    $('#d_credits').text(d.credits);
    $('#d_order_id').text(d.orderId);
    $('#d_payment_id').text(d.paymentId);
    $('#d_status').text(d.status);
    $('#d_date').text(d.date);

    let meta = d.meta;
    $('#d_meta').text(meta && Object.keys(meta).length ? JSON.stringify(meta, null, 2) : 'No additional gateway data available.');

    $('#detailsModal').modal('show');
});

/* APPROVE MANUAL PAYMENT */
$(document).on('click', '.approveBtn', function(){
    let id = $(this).data('id');
    let row = $(this).closest('tr');

    Swal.fire({
        title: 'Approve this payment?',
        text: 'Wallet credits will be added to the user immediately.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#1F7A54',
        confirmButtonText: 'Yes, Approve & Credit'
    }).then((result) => {
        if(result.isConfirmed){
            $.post('/admin/payment-orders/approve/' + id)
                .done(function(res){
                    Swal.fire({icon:'success', title:res.message, timer:1800, showConfirmButton:false});
                    setTimeout(() => location.reload(), 1800);
                })
                .fail(function(xhr){
                    Swal.fire({icon:'error', title:'Error', text: xhr.responseJSON?.message || 'Something went wrong'});
                });
        }
    });
});

/* REJECT MANUAL PAYMENT */
$(document).on('click', '.rejectBtn', function(){
    let id = $(this).data('id');

    Swal.fire({
        title: 'Reject this payment?',
        text: 'This payment will be marked as failed. No wallet credits will be added.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#AD4224',
        confirmButtonText: 'Yes, Reject'
    }).then((result) => {
        if(result.isConfirmed){
            $.post('/admin/payment-orders/reject/' + id)
                .done(function(res){
                    Swal.fire({icon:'success', title:res.message, timer:1500, showConfirmButton:false});
                    setTimeout(() => location.reload(), 1500);
                })
                .fail(function(xhr){
                    Swal.fire({icon:'error', title:'Error', text: xhr.responseJSON?.message || 'Something went wrong'});
                });
        }
    });
});

</script>

@endsection