@extends('layouts.app')

@section('title', 'Complete Payment')

@section('content')

<style>

    .pay-wrap{ max-width:620px; margin:40px auto; padding:0 16px; font-family:'Montserrat',sans-serif; }
    .pay-card{ background:#fff; border-radius:24px; padding:30px; box-shadow:0 10px 40px rgba(0,0,0,.06); }
    .pay-amount{ text-align:center; margin-bottom:24px; }
    .pay-amount .label{ font-size:12px; color:var(--muted); text-transform:uppercase; letter-spacing:.05em; }
    .pay-amount .value{ font-size:38px; font-weight:800; color:var(--primary); }
    .pay-amount .credits{ font-size:13px; color:var(--muted); margin-top:4px; }

    .gw-tabs{ display:flex; gap:10px; margin-bottom:24px; flex-wrap:wrap; }
    .gw-tab{ flex:1; min-width:110px; border:2px solid var(--border); border-radius:16px; padding:14px 10px; text-align:center; cursor:pointer; transition:.2s; background:#fff; }
    .gw-tab i{ font-size:22px; color:var(--muted); display:block; margin-bottom:6px; }
    .gw-tab span{ font-size:13px; font-weight:700; color:var(--ink); }
    .gw-tab.active{ border-color:var(--primary); background:#fff0f7; }
    .gw-tab.active i{ color:var(--primary); }

    .gw-panel{ display:none; }
    .gw-panel.active{ display:block; }

    .qr-box{ text-align:center; padding:20px; background:var(--paper); border-radius:18px; border:1px solid var(--border); }
    .qr-box img{ width:200px; height:200px; object-fit:contain; border-radius:12px; background:#fff; border:1px solid var(--border); margin-bottom:14px; }
    .qr-note{ font-size:13px; color:var(--ink); background:#fff; border-radius:12px; padding:12px 16px; text-align:left; margin-top:14px; }

    .btn-pay{ width:100%; border:none; border-radius:50px; padding:14px; font-weight:700; font-size:15px; color:#fff; background:linear-gradient(45deg,var(--primary),#ff66b2); margin-top:18px; cursor:pointer; }
    .btn-pay:disabled{ opacity:.6; cursor:not-allowed; }

    .empty-gw{ text-align:center; padding:40px 20px; color:var(--muted); }
</style>

<div class="pay-wrap">
    <div class="pay-card">

        <div class="pay-amount">
            <div class="label">Amount to Pay</div>
            <div class="value">₹{{ number_format($amount, 2) }}</div>
            @if($credits)
                <div class="credits">You'll receive {{ $credits }} wallet credits</div>
            @endif
        </div>

        @if($gateways->isEmpty())

            <div class="empty-gw">
                <i class="fa-solid fa-triangle-exclamation fa-2x mb-3" style="color:#f59e0b;"></i>
                <p>No payment method is available right now. Please contact support.</p>
            </div>

        @else

            <div class="gw-tabs">
                @foreach($gateways as $key => $gateway)
                    <div class="gw-tab {{ $loop->first ? 'active' : '' }}" data-tab="{{ $key }}">
                        <i class="{{ $gateway->icon ?? 'fa-solid fa-credit-card' }}"></i>
                        <span>{{ $gateway->name }}</span>
                    </div>
                @endforeach
            </div>

            {{-- MANUAL --}}
            @if($gateways->has('manual'))
            <div class="gw-panel {{ $gateways->keys()->first() == 'manual' ? 'active' : '' }}" id="panel-manual">
                <div class="qr-box">
                    @if(!empty($gateways['manual']->config['qr_code']))
                        <img src="{{ asset('uploads/payments/'.$gateways['manual']->config['qr_code']) }}" alt="QR Code">
                    @endif

                    @if(!empty($gateways['manual']->config['contact_image']))
                        <img src="{{ asset('uploads/payments/'.$gateways['manual']->config['contact_image']) }}" alt="Contact">
                    @endif

                    @if(!empty($gateways['manual']->config['note']))
                        <div class="qr-note">{!! nl2br(e($gateways['manual']->config['note'])) !!}</div>
                    @endif
                </div>

                <button class="btn-pay" id="manualConfirmBtn">
                    I've Completed the Payment
                </button>
            </div>
            @endif

            {{-- RAZORPAY --}}
            @if($gateways->has('razorpay'))
            <div class="gw-panel {{ $gateways->keys()->first() == 'razorpay' ? 'active' : '' }}" id="panel-razorpay">
                <div class="qr-box">
                    <i class="fa-solid fa-shield-halved fa-2x mb-2" style="color:var(--primary);"></i>
                    <p style="font-size:13px;color:var(--muted);">
                        Pay securely using Cards, UPI, Netbanking or Wallets via Razorpay.
                    </p>
                </div>
                <button class="btn-pay" id="razorpayPayBtn">
                    Pay ₹{{ number_format($amount, 2) }} with Razorpay
                </button>
            </div>
            @endif

            {{-- PAYPAL --}}
            @if($gateways->has('paypal'))
            <div class="gw-panel {{ $gateways->keys()->first() == 'paypal' ? 'active' : '' }}" id="panel-paypal">
                <div class="qr-box">
                    <i class="fa-brands fa-paypal fa-2x mb-2" style="color:#0070ba;"></i>
                    <p style="font-size:13px;color:var(--muted);">
                        Pay securely with your PayPal balance or card.
                    </p>
                </div>
                <div id="paypal-button-container" class="mt-3"></div>
            </div>
            @endif

        @endif

    </div>
</div>

@if($gateways->has('razorpay'))
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
@endif

@if($gateways->has('paypal'))
<script src="https://www.paypal.com/sdk/js?client-id={{ $gateways['paypal']->config['client_id'] ?? '' }}&currency=USD"></script>
@endif

<script>

const AMOUNT  = {{ (float) $amount }};
const PLAN_ID = {{ $plan->id ?? 'null' }};

$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

/* TAB SWITCH */
$(document).on('click', '.gw-tab', function(){
    let tab = $(this).data('tab');
    $('.gw-tab').removeClass('active');
    $(this).addClass('active');
    $('.gw-panel').removeClass('active');
    $('#panel-' + tab).addClass('active');
});

/* MANUAL CONFIRM */
$(document).on('click', '#manualConfirmBtn', function(){
    let btn = $(this);
    btn.prop('disabled', true).text('Submitting...');

   $.ajax({
    url: '/manual-payment/submit',
    type: 'POST',

    data: {
        amount: AMOUNT,
        plan_id: PLAN_ID
    },

    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },

    success: function(res) {

        Swal.fire({
            icon: 'success',
            title: 'Payment Submitted',
            text: res.message,
            confirmButtonColor: '#ff2e88'
        }).then(() => {
            window.location.href = '/dashboard';
        });

    },

    error: function(xhr) {

        console.error('Manual Payment Error:', xhr);

        Swal.fire({
            icon: 'error',
            title: 'Payment Failed',
            text: xhr.responseJSON?.message || 'Something went wrong'
        });

        btn.prop('disabled', false)
           .text("I've Completed the Payment");
    }
});
});

/* RAZORPAY */
$(document).on('click', '#razorpayPayBtn', function(){
    let btn = $(this);
    btn.prop('disabled', true).text('Please wait...');

    $.post('/razorpay/create-order', { amount: AMOUNT, plan_id: PLAN_ID })
        .done(function(res){

            if(!res.status){
                Swal.fire({icon:'error', title:res.message});
                btn.prop('disabled', false).text('Pay ₹{{ number_format($amount, 2) }} with Razorpay');
                return;
            }

            let rzp = new Razorpay({
                key: res.key,
                amount: res.amount,
                currency: res.currency,
                name: res.name,
                description: 'Wallet Recharge',
                order_id: res.order_id,
                prefill: { email: res.user_email, contact: res.user_phone },
                theme: { color: '#ff2e88' },
                handler: function(response){
                    $.post('/razorpay/verify', {
                        razorpay_order_id: response.razorpay_order_id,
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_signature: response.razorpay_signature
                    })
                    .done(function(verifyRes){
                        if(verifyRes.status){
                            Swal.fire({
                                icon:'success', title:'Payment Successful', text:verifyRes.message,
                                confirmButtonColor:'#ff2e88'
                            }).then(() => window.location.href = '/dashboard');
                        }else{
                            Swal.fire({icon:'error', title:'Verification Failed', text:verifyRes.message});
                        }
                    })
                    .fail(function(){
                        Swal.fire({icon:'error', title:'Payment verification failed'});
                    });
                },
                modal: {
                    ondismiss: function(){
                        btn.prop('disabled', false).text('Pay ₹{{ number_format($amount, 2) }} with Razorpay');
                    }
                }
            });

            rzp.open();
            btn.prop('disabled', false).text('Pay ₹{{ number_format($amount, 2) }} with Razorpay');

        })
        .fail(function(xhr){
            Swal.fire({icon:'error', title: xhr.responseJSON?.message || 'Could not start payment'});
            btn.prop('disabled', false).text('Pay ₹{{ number_format($amount, 2) }} with Razorpay');
        });
});

/* PAYPAL */
@if($gateways->has('paypal'))
if(window.paypal){
    paypal.Buttons({
        createOrder: function(){
            return $.post('/paypal/create', { amount: AMOUNT, plan_id: PLAN_ID })
                .then(function(res){
                    if(!res.status){
                        Swal.fire({icon:'error', title:res.message});
                        return;
                    }
                    return res.order_id;
                });
        },
        onApprove: function(data){
            return $.post('/paypal/capture', { order_id: data.orderID })
                .then(function(res){
                    if(res.status){
                        Swal.fire({
                            icon:'success', title:'Payment Successful', text:res.message,
                            confirmButtonColor:'#ff2e88'
                        }).then(() => window.location.href = '/dashboard');
                    }else{
                        Swal.fire({icon:'error', title:'Payment Failed', text:res.message});
                    }
                });
        },
        onError: function(){
            Swal.fire({icon:'error', title:'PayPal Error', text:'Something went wrong'});
        }
    }).render('#paypal-button-container');
}
@endif

</script>

@endsection