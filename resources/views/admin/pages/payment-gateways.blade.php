@extends('admin.layouts.app')

@section('title', 'Payment Gateways')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap');

    :root{
        --paper:#F7F6F2; --surface:#FFFFFF; --border:#E6E2D8;
        --ink:#1B1D24; --ink-soft:#5B5E68; --muted:#9C9D95;
        --accent:#FF5A36; --accent-soft:#FFF0EA;
        --good:#1F7A54; --critical:#AD4224;
        --radius:10px;
    }
    #gatewaysPage{
        font-family:'Inter',system-ui,sans-serif; color:var(--ink);
        background:var(--paper); padding:28px; border-radius:18px;
    }
    #gatewaysPage .eyebrow{ font-size:.7rem; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); font-weight:600; }
    .dash-head{ margin-bottom:22px; }
    .dash-head h4{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.6rem; color:var(--ink); margin:0 0 2px; }
    .dash-head .sub{ color:var(--ink-soft); font-size:.85rem; }

    .gw-grid{ display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:18px; }
    .gw-card{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:22px; position:relative; transition:.2s; }
    .gw-card:hover{ box-shadow:0 10px 26px -8px rgba(27,29,36,.12); }
    .gw-icon{ width:48px; height:48px; border-radius:12px; background:var(--accent-soft); color:var(--accent); display:flex; align-items:center; justify-content:center; font-size:22px; }
    .gw-name{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.05rem; margin:14px 0 4px; }
    .gw-desc{ font-size:.8rem; color:var(--ink-soft); margin-bottom:16px; min-height:34px; }
    .gw-footer{ display:flex; align-items:center; justify-content:space-between; }

    .switch{ position:relative; display:inline-block; width:38px; height:21px; vertical-align:middle; }
    .switch input{ opacity:0; width:0; height:0; position:absolute; }
    .switch .slider{ position:absolute; inset:0; background:#DCD8CC; border-radius:999px; cursor:pointer; transition:.18s; }
    .switch .slider::before{ content:''; position:absolute; width:15px; height:15px; left:3px; top:3px; background:#fff; border-radius:50%; transition:.18s; box-shadow:0 1px 2px rgba(0,0,0,.25); }
    .switch input:checked + .slider{ background:var(--good); }
    .switch input:checked + .slider::before{ transform:translateX(17px); }
    .switch input:disabled + .slider{ opacity:.5; cursor:wait; }

    .status-text{ font-size:.74rem; font-weight:600; }
    .status-text.active{ color:var(--good); }
    .status-text.blocked{ color:var(--muted); }

    .icon-btn{ display:inline-flex; align-items:center; gap:6px; border:1px solid var(--border); background:var(--surface); color:var(--ink); border-radius:8px; padding:8px 14px; font-size:.78rem; font-weight:600; cursor:pointer; }
    .icon-btn.dark{ background:var(--ink); color:#fff; border-color:var(--ink); }
    .icon-btn.dark:hover{ background:#000; }

    .configured-chip{ position:absolute; top:18px; right:18px; font-size:.68rem; font-weight:700; padding:3px 10px; border-radius:999px; }
    .configured-chip.yes{ background:#F3FBF7; color:var(--good); border:1px solid #BFE6D2; }
    .configured-chip.no{ background:#FDF3EF; color:var(--critical); border:1px solid #EFDAD1; }

    .brand-modal .modal-content{ background:var(--paper); border:none; border-radius:16px; overflow:hidden; box-shadow:0 24px 60px -12px rgba(27,29,36,.35); }
    .brand-modal .modal-header{ background:var(--ink); border:none; padding:18px 26px; }
    .brand-modal .modal-header h5{ font-family:'Space Grotesk',sans-serif; font-weight:700; margin:0; color:#fff; font-size:1.15rem; }
    .brand-modal .modal-body{ background:var(--paper); padding:24px 26px; }
    .btn-close-custom{ width:34px; height:34px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; background:rgba(255,255,255,.08); border:none; color:#fff; font-size:1.35rem; line-height:1; padding:0; }
    .btn-close-custom:hover{ background:rgba(255,255,255,.18); }

    .form-label-brand{ font-size:.72rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:600; margin-bottom:6px; display:block; }
    .form-control-brand{
        width:100%; border:1px solid var(--border); border-radius:9px; padding:10px 12px;
        font-size:.87rem; color:var(--ink); background:var(--surface);
    }
    .form-control-brand:focus{ outline:none; border-color:var(--ink); }
    .field-group{ margin-bottom:16px; }

    .mode-toggle{ display:flex; gap:10px; }
    .mode-toggle .opt{ flex:1; margin:0; }
    .opt-label{ display:block; border:1px solid var(--border); border-radius:9px; padding:10px; text-align:center; font-size:.82rem; font-weight:600; cursor:pointer; color:var(--ink-soft); }
    .mode-toggle .opt input:checked + .opt-label{ border-color:var(--accent); color:var(--accent); background:var(--accent-soft); }

    .preview-image{ width:100px; height:100px; object-fit:cover; border-radius:14px; border:3px solid var(--surface); box-shadow:0 0 0 1px var(--border); display:block; margin-bottom:10px; }

    @media (max-width:767px){ #gatewaysPage{ padding:18px; } }
</style>

<div class="pc-container">
<div class="pc-content">
<div id="gatewaysPage">

    <div class="dash-head">
        <span class="eyebrow">Billing settings</span>
        <h4>Payment Gateways</h4>
        <div class="sub">Enable and configure how users pay for wallet credits</div>
    </div>

    <div class="gw-grid">
        @foreach($gateways as $gateway)

            @php
                $isConfigured = match($gateway->key) {
                    'manual'   => !empty($gateway->config['qr_code']) || !empty($gateway->config['note']),
                    'razorpay' => !empty($gateway->config['key_id']) && !empty($gateway->config['key_secret']),
                    'paypal'   => !empty($gateway->config['client_id']) && !empty($gateway->config['client_secret']),
                    default    => false,
                };
            @endphp

            <div class="gw-card">

                <span class="configured-chip {{ $isConfigured ? 'yes' : 'no' }}">
                    {{ $isConfigured ? 'Configured' : 'Not Configured' }}
                </span>

                <div class="gw-icon"><i class="{{ $gateway->icon ?? 'ti ti-credit-card' }}"></i></div>
                <div class="gw-name">{{ $gateway->name }}</div>
                <div class="gw-desc">
                    @if($gateway->key === 'manual')
                        Bank transfer / UPI QR code &amp; contact details for manual verification.
                    @elseif($gateway->key === 'razorpay')
                        Cards, UPI, netbanking &amp; wallets via Razorpay Checkout.
                    @elseif($gateway->key === 'paypal')
                        International card &amp; PayPal balance payments.
                    @endif
                </div>

                <div class="gw-footer">
                    <div class="d-flex align-items-center gap-2">
                        <label class="switch">
                            <input type="checkbox" class="gateway-status-toggle"
                                   data-id="{{ $gateway->id }}"
                                   {{ $gateway->is_active ? 'checked' : '' }}>
                            <span class="slider"></span>
                        </label>
                        <span class="status-text {{ $gateway->is_active ? 'active' : 'blocked' }}">
                            {{ $gateway->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>

                    <button class="icon-btn dark configureBtn"
                            data-key="{{ $gateway->key }}"
                            data-id="{{ $gateway->id }}"
                            data-config='@json($gateway->config)'>
                        <i class="ti ti-settings"></i> Configure
                    </button>
                </div>

            </div>

        @endforeach
    </div>

</div>
</div>
</div>

<!-- MANUAL MODAL -->
<div class="modal fade brand-modal" id="manualModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<div class="modal-header">
    <h5>Configure Manual Payment</h5>
    <button class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
</div>
<div class="modal-body">
    <input type="hidden" id="manual_id">

    <div class="field-group">
        <label class="form-label-brand">QR Code Image</label>
        <img id="manual_qr_preview" class="preview-image" style="display:none;">
        <input type="file" class="form-control-brand" id="manual_qr" accept="image/*">
    </div>

    <div class="field-group">
        <label class="form-label-brand">Contact / Payment Instructions Image</label>
        <img id="manual_contact_preview" class="preview-image" style="display:none;">
        <input type="file" class="form-control-brand" id="manual_contact" accept="image/*">
    </div>

    <div class="field-group">
        <label class="form-label-brand">Note for User</label>
        <textarea class="form-control-brand" id="manual_note" rows="3"
            placeholder="Scan the QR, pay the amount and send screenshot on WhatsApp..."></textarea>
    </div>

    <button type="button" class="icon-btn dark w-100 justify-content-center py-2" id="saveManualBtn">
        Save Manual Payment Settings
    </button>
</div>
</div>
</div>
</div>

<!-- RAZORPAY MODAL -->
<div class="modal fade brand-modal" id="razorpayModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<div class="modal-header">
    <h5>Configure Razorpay</h5>
    <button class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
</div>
<div class="modal-body">
    <input type="hidden" id="razorpay_id">

    <div class="field-group">
        <label class="form-label-brand">Key ID</label>
        <input type="text" class="form-control-brand" id="razorpay_key_id" placeholder="rzp_test_xxxxxxxxxxxx">
    </div>

    <div class="field-group">
        <label class="form-label-brand">Key Secret</label>
        <input type="password" class="form-control-brand" id="razorpay_key_secret" placeholder="••••••••••••••••">
    </div>

    <div class="field-group">
        <label class="form-label-brand">Mode</label>
        <div class="mode-toggle">
            <label class="opt"><input type="radio" name="razorpay_mode" value="test" class="d-none"><span class="opt-label">Test Mode</span></label>
            <label class="opt"><input type="radio" name="razorpay_mode" value="live" class="d-none"><span class="opt-label">Live Mode</span></label>
        </div>
    </div>

    <button type="button" class="icon-btn dark w-100 justify-content-center py-2" id="saveRazorpayBtn">
        Save Razorpay Settings
    </button>
</div>
</div>
</div>
</div>

<!-- PAYPAL MODAL -->
<div class="modal fade brand-modal" id="paypalModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<div class="modal-header">
    <h5>Configure PayPal</h5>
    <button class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
</div>
<div class="modal-body">
    <input type="hidden" id="paypal_id">

    <div class="field-group">
        <label class="form-label-brand">Client ID</label>
        <input type="text" class="form-control-brand" id="paypal_client_id" placeholder="PayPal Client ID">
    </div>

    <div class="field-group">
        <label class="form-label-brand">Client Secret</label>
        <input type="password" class="form-control-brand" id="paypal_client_secret" placeholder="••••••••••••••••">
    </div>

    <div class="field-group">
        <label class="form-label-brand">Mode</label>
        <div class="mode-toggle">
            <label class="opt"><input type="radio" name="paypal_mode" value="sandbox" class="d-none"><span class="opt-label">Sandbox</span></label>
            <label class="opt"><input type="radio" name="paypal_mode" value="live" class="d-none"><span class="opt-label">Live</span></label>
        </div>
    </div>

    <button type="button" class="icon-btn dark w-100 justify-content-center py-2" id="savePaypalBtn">
        Save PayPal Settings
    </button>
</div>
</div>
</div>
</div>

<script>

$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
});

/* STATUS TOGGLE */
$(document).on('change', '.gateway-status-toggle', function(){
    let toggle = $(this), id = toggle.data('id');
    toggle.prop('disabled', true);

    $.post('/admin/payment-gateways/status/' + id)
        .done(function(res){
            toggle.prop('checked', res.is_active);
            toggle.closest('.gw-footer').find('.status-text')
                .text(res.is_active ? 'Active' : 'Inactive')
                .toggleClass('active', res.is_active)
                .toggleClass('blocked', !res.is_active);
        })
        .fail(function(){
            toggle.prop('checked', !toggle.prop('checked'));
            Swal.fire('Error', 'Could not update status', 'error');
        })
        .always(function(){ toggle.prop('disabled', false); });
});

/* OPEN CONFIGURE MODAL */
$(document).on('click', '.configureBtn', function(){
    let key = $(this).data('key'), id = $(this).data('id'), config = $(this).data('config') || {};

    if(key === 'manual'){
        $("#manual_id").val(id);
        $("#manual_note").val(config.note ?? '');
        $("#manual_qr_preview").attr('src', config.qr_code ? '/uploads/payments/'+config.qr_code : '').toggle(!!config.qr_code);
        $("#manual_contact_preview").attr('src', config.contact_image ? '/uploads/payments/'+config.contact_image : '').toggle(!!config.contact_image);
        $("#manual_qr, #manual_contact").val('');
        $("#manualModal").modal('show');
    }
    else if(key === 'razorpay'){
        $("#razorpay_id").val(id);
        $("#razorpay_key_id").val(config.key_id ?? '');
        $("#razorpay_key_secret").val(config.key_secret ?? '');
        $("input[name='razorpay_mode']").prop('checked', false);
        $("input[name='razorpay_mode'][value='"+(config.mode ?? 'test')+"']").prop('checked', true);
        $("#razorpayModal").modal('show');
    }
    else if(key === 'paypal'){
        $("#paypal_id").val(id);
        $("#paypal_client_id").val(config.client_id ?? '');
        $("#paypal_client_secret").val(config.client_secret ?? '');
        $("input[name='paypal_mode']").prop('checked', false);
        $("input[name='paypal_mode'][value='"+(config.mode ?? 'sandbox')+"']").prop('checked', true);
        $("#paypalModal").modal('show');
    }
});

/* NEW UPLOAD PREVIEW */
$("#manual_qr").change(function(e){ let f=e.target.files[0]; if(f) $("#manual_qr_preview").attr('src',URL.createObjectURL(f)).show(); });
$("#manual_contact").change(function(e){ let f=e.target.files[0]; if(f) $("#manual_contact_preview").attr('src',URL.createObjectURL(f)).show(); });

/* SAVE MANUAL */
$("#saveManualBtn").click(function(){
    let id = $("#manual_id").val();
    let formData = new FormData();
    formData.append('note', $("#manual_note").val());
    if($("#manual_qr")[0].files[0]) formData.append('qr_code', $("#manual_qr")[0].files[0]);
    if($("#manual_contact")[0].files[0]) formData.append('contact_image', $("#manual_contact")[0].files[0]);
    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

    $.ajax({
        url: '/admin/payment-gateways/update/' + id,
        type: 'POST', data: formData, processData: false, contentType: false,
        success: function(res){
            Swal.fire({icon:'success', title:res.message, timer:1500, showConfirmButton:false});
            setTimeout(() => location.reload(), 1500);
        },
        error: function(){ Swal.fire('Error','Could not save settings','error'); }
    });
});

/* SAVE RAZORPAY */
$("#saveRazorpayBtn").click(function(){
    let id = $("#razorpay_id").val();
    $.post('/admin/payment-gateways/update/' + id, {
        key_id: $("#razorpay_key_id").val(),
        key_secret: $("#razorpay_key_secret").val(),
        mode: $("input[name='razorpay_mode']:checked").val() || 'test',
    })
    .done(function(res){
        Swal.fire({icon:'success', title:res.message, timer:1500, showConfirmButton:false});
        setTimeout(() => location.reload(), 1500);
    })
    .fail(function(xhr){ Swal.fire('Error', xhr.responseJSON?.message || 'Could not save settings', 'error'); });
});

/* SAVE PAYPAL */
$("#savePaypalBtn").click(function(){
    let id = $("#paypal_id").val();
    $.post('/admin/payment-gateways/update/' + id, {
        client_id: $("#paypal_client_id").val(),
        client_secret: $("#paypal_client_secret").val(),
        mode: $("input[name='paypal_mode']:checked").val() || 'sandbox',
    })
    .done(function(res){
        Swal.fire({icon:'success', title:res.message, timer:1500, showConfirmButton:false});
        setTimeout(() => location.reload(), 1500);
    })
    .fail(function(xhr){ Swal.fire('Error', xhr.responseJSON?.message || 'Could not save settings', 'error'); });
});

</script>

@endsection
