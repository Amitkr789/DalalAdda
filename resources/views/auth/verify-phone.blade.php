<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Verify Phone Number</title>
<meta name="csrf-token" content="{{ csrf_token() }}">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root{
    --pink: #ff2e88;
    --pink-light: #fff0f7;
    --pink-gradient: linear-gradient(45deg, #ff2e88, #ff66b2);
    --ink:#1a1a2e;
    --muted:#8d8d95;
    --radius-card: 24px;
    --radius-input: 14px;
}

*{ box-sizing:border-box; }

body{
    font-family:'Montserrat', sans-serif;
    min-height:100vh;
    margin:0;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:24px;
    background:radial-gradient(circle at 15% 10%, #fff2f8 0%, #f7f6fb 45%, #f4f4f8 100%);
    color:var(--ink);
}

.verify-card{
    width:100%;
    max-width:440px;
    background:#fff;
    border-radius:var(--radius-card);
    padding:38px 34px;
    box-shadow:0 30px 70px rgba(255,46,136,.14), 0 4px 16px rgba(0,0,0,.04);
    text-align:center;
}

.verify-icon{
    width:64px;
    height:64px;
    border-radius:50%;
    background:var(--pink-light);
    color:var(--pink);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    margin:0 auto 18px;
}

.verify-title{
    font-family:'Playfair Display', serif;
    font-weight:700;
    font-size:22px;
    margin-bottom:6px;
}

.verify-sub{
    color:var(--muted);
    font-size:13.5px;
    margin-bottom:24px;
    line-height:1.55;
}

/* ── OTP STEP DOTS (same as Create Ad modal) ── */
.otp-steps{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    margin-bottom:24px;
}

.otp-step-dot{
    width:8px;
    height:8px;
    border-radius:50%;
    background:#e0e0e0;
    transition:.2s;
}

.otp-step-dot.active{ background:var(--pink); width:24px; border-radius:50px; }
.otp-step-dot.done{ background:#25d366; }

.form-label{
    font-size:13px;
    font-weight:600;
    color:#444;
    margin-bottom:8px;
    display:block;
    text-align:left;
}

/* ── PHONE INPUT (same as Create Ad) ── */
.phone-input-wrap{
    display:flex;
    align-items:center;
    border:1.5px solid #e8e8f0;
    border-radius:var(--radius-input);
    background:#fafafa;
    overflow:hidden;
    transition:.2s;
    min-height:50px;
}

.phone-input-wrap:focus-within{
    border-color:var(--pink);
    background:#fff;
    box-shadow:0 0 0 3px rgba(255,46,136,.1);
}

.phone-flag-prefix{
    display:flex;
    align-items:center;
    gap:6px;
    padding:0 12px;
    border-right:1.5px solid #e8e8f0;
    height:100%;
    font-size:14px;
    color:#444;
    font-weight:500;
    white-space:nowrap;
    flex-shrink:0;
}

.phone-flag-prefix img{ width:22px; height:16px; border-radius:3px; }

.phone-input-wrap input[type="text"]{
    border:none !important;
    background:transparent !important;
    box-shadow:none !important;
    padding:10px 14px;
    flex:1;
    min-width:0;
    font-size:14px;
    text-align:left;
}

.otp-input-box{
    font-size:22px;
    letter-spacing:8px;
    font-weight:600;
    text-align:center;
    border-radius:var(--radius-input);
    border:1.5px solid #e8e8f0;
    background:#fafafa;
    min-height:52px;
    width:100%;
}

.otp-input-box:focus{
    outline:none;
    border-color:var(--pink);
    background:#fff;
    box-shadow:0 0 0 3px rgba(255,46,136,.1);
}

.field-group{ margin-bottom:18px; text-align:left; }

/* ── BUTTONS ── */
.btn-pink{
    background:var(--pink-gradient);
    color:#fff;
    border:none;
    border-radius:50px;
    padding:13px 26px;
    font-weight:600;
    font-size:14px;
    transition:.25s;
    width:100%;
}

.btn-pink:hover{ color:#fff; box-shadow:0 6px 20px rgba(255,46,136,.35); transform:translateY(-1px); }
.btn-pink:disabled{ opacity:.7; transform:none; }

.btn-outline-pink{
    background:transparent;
    color:var(--pink);
    border:1.5px solid var(--pink);
    border-radius:50px;
    padding:9px 20px;
    font-weight:600;
    font-size:13px;
    transition:.2s;
}

.btn-outline-pink:hover{ background:var(--pink-light); color:var(--pink); }

.logout-link{
    display:inline-block;
    margin-top:20px;
    font-size:12.5px;
    color:var(--muted);
    text-decoration:none;
}

.logout-link:hover{ color:var(--pink); text-decoration:underline; }

.otp-hint{ font-size:12px; color:var(--muted); font-weight:400; }
</style>
</head>
<body>

<div class="verify-card">

    <div class="verify-icon"><i class="fa-solid fa-shield-halved"></i></div>

    <h2 class="verify-title" id="verifyTitle">Verify Your Phone Number</h2>
    <p class="verify-sub" id="verifySub">One last step — we need to verify your phone number before opening your dashboard.</p>

    <div class="otp-steps">
        <div class="otp-step-dot active" id="dot1"></div>
        <div class="otp-step-dot" id="dot2"></div>
    </div>

    <!-- STEP 1: ENTER PHONE -->
    <div id="step1">
        <div class="field-group">
            <label class="form-label">Phone Number</label>
            <div class="phone-input-wrap">
                <div class="phone-flag-prefix">
                    <img src="https://flagcdn.com/w40/in.png" alt="IN">
                    <span>+91</span>
                </div>
                <input type="text" id="phoneInput" maxlength="10" placeholder="81234 56789">
            </div>
        </div>
        <button class="btn-pink" id="sendOtpBtn">
            <i class="fa-solid fa-paper-plane me-2"></i>Send OTP
        </button>
    </div>

    <!-- STEP 2: ENTER OTP -->
    <div id="step2" style="display:none;">
        <div class="field-group">
            <label class="form-label">Enter OTP <span class="otp-hint" id="otpHint"></span></label>
            <input type="text" id="otpInput" class="otp-input-box" placeholder="• • • • • •">
        </div>
        <button class="btn-pink mb-3" id="verifyOtpBtn">
            <i class="fa-solid fa-check me-2"></i>Verify &amp; Continue
        </button>
        <div>
            <button class="btn-outline-pink" id="resendOtpBtn" type="button">
                <i class="fa-solid fa-rotate-right me-1"></i>Resend OTP
            </button>
        </div>
    </div>

    <a href="/logout" class="logout-link">Not you? Logout</a>

</div>

<script>

$('#phoneInput').on('input', function(){
    $(this).val($(this).val().replace(/\D/g,'').slice(0,10));
});

$('#otpInput').on('input', function(){
    $(this).val($(this).val().replace(/\D/g,'').slice(0,6));
});

/* SEND OTP */
$('#sendOtpBtn').on('click', function(){

    let phone = $('#phoneInput').val().trim();

    if(phone.length !== 10){
        Swal.fire({ icon:'error', title:'Enter a valid 10-digit number', confirmButtonColor:'#ff2e88' });
        return;
    }

    $(this).html('<i class="fa-solid fa-spinner fa-spin me-2"></i>Sending...').prop('disabled', true);

    $.ajax({
        url: '/verify-phone/send-otp',
        method: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content'), phone: phone },
        success: function(res){

            $('#sendOtpBtn').html('<i class="fa-solid fa-paper-plane me-2"></i>Send OTP').prop('disabled', false);

            if(res.status){

                $('#otpHint').text('sent to +91' + phone);

                $('#verifyTitle').text('Enter Verification Code');
                $('#verifySub').text('We have sent a 6-digit OTP to your phone number.');

                $('#step1').slideUp(200, function(){ $('#step2').slideDown(200); });

                $('#dot1').removeClass('active').addClass('done');
                $('#dot2').addClass('active');

            }else{

                Swal.fire({ icon:'error', text: res.message, confirmButtonColor:'#ff2e88' });
            }
        },
        error: function(xhr){

            $('#sendOtpBtn').html('<i class="fa-solid fa-paper-plane me-2"></i>Send OTP').prop('disabled', false);

            let msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Something went wrong';
            Swal.fire({ icon:'error', text: msg, confirmButtonColor:'#ff2e88' });
        }
    });

});

/* VERIFY OTP */
$('#verifyOtpBtn').on('click', function(){

    let phone = $('#phoneInput').val().trim();
    let otp = $('#otpInput').val().trim();

    if(!otp){
        Swal.fire({ icon:'error', title:'Enter the OTP', confirmButtonColor:'#ff2e88' });
        return;
    }

    $(this).html('<i class="fa-solid fa-spinner fa-spin me-2"></i>Verifying...').prop('disabled', true);

    $.ajax({
        url: '/verify-phone/verify-otp',
        method: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content'), phone: phone, otp: otp },
        success: function(res){

            if(res.status){

                $('#dot2').removeClass('active').addClass('done');

                Swal.fire({
                    icon:'success',
                    title:'Verified!',
                    text:'Your phone number has been verified.',
                    confirmButtonColor:'#ff2e88'
                }).then(function(){
                    window.location = res.redirect;
                });

            }else{

                $('#verifyOtpBtn').html('<i class="fa-solid fa-check me-2"></i>Verify &amp; Continue').prop('disabled', false);
                Swal.fire({ icon:'error', text: res.message, confirmButtonColor:'#ff2e88' });
            }
        },
        error: function(xhr){

            $('#verifyOtpBtn').html('<i class="fa-solid fa-check me-2"></i>Verify &amp; Continue').prop('disabled', false);

            let msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'OTP verification failed';
            Swal.fire({ icon:'error', text: msg, confirmButtonColor:'#ff2e88' });
        }
    });

});

/* RESEND -> back to step 1 */
$('#resendOtpBtn').on('click', function(){

    $('#step2').slideUp(200, function(){ $('#step1').slideDown(200); });

    $('#verifyTitle').text('Verify Your Phone Number');
    $('#verifySub').text('One last step — we need to verify your phone number before opening your dashboard.');

    $('#dot1').addClass('active').removeClass('done');
    $('#dot2').removeClass('active done');

    $('#otpInput').val('');
});

</script>

</body>
</html>
