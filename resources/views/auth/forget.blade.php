<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>DalalAdda | Reset Password</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Google reCAPTCHA -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

@include('partials.site-theme')
<style>
:root{
    --primary:var(--maincolor);
    --primary-soft:var(--brand-accent);
    --primary-tint:rgba(255,46,136,.08);
    --ink:#2b2b2b;
    --muted:#8d8d95;
}

*{ box-sizing:border-box; }

body{
    font-family:'Montserrat', sans-serif;
    min-height:100vh;
    margin:0;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:28px 20px;
    background:var(--pink-gradient);
}

/* ===== CARD SHELL ===== */

.forgot-card-shell{
    width:100%;
    max-width:1080px;
    background:#fff;
    border-radius:28px;
    overflow:hidden;
    display:flex;
    box-shadow:0 30px 70px rgba(255,46,136,.14), 0 4px 16px rgba(0,0,0,.04);
}

/* ===== LEFT PANEL ===== */

.left-panel{
    flex:1.05;
    position:relative;
    padding:46px 42px;
    background:linear-gradient(155deg,var(--primary) 0%, var(--primary-soft) 100%);
    color:#fff;
    overflow:hidden;
    display:flex;
    flex-direction:column;
}

.left-panel::before{
    content:"";
    position:absolute;
    inset:0;
    background-image:radial-gradient(rgba(255,255,255,.16) 1.5px, transparent 1.5px);
    background-size:22px 22px;
    opacity:.5;
    pointer-events:none;
}

.brand{
    display:flex;
    align-items:center;
    gap:10px;
    position:relative;
    z-index:2;
}

.brand .logo{
    width:42px;
    height:42px;
    background:rgba(255,255,255,.2);
    border:1px solid rgba(255,255,255,.35);
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:18px;
}

.brand-name{
    font-family:'Playfair Display', serif;
    font-weight:700;
    font-size:20px;
    letter-spacing:.2px;
}

.badge-pill{
    position:relative;
    z-index:2;
    display:inline-flex;
    align-items:center;
    gap:8px;
    width:fit-content;
    background:rgba(255,255,255,.16);
    border:1px solid rgba(255,255,255,.3);
    padding:7px 14px;
    border-radius:30px;
    font-size:12.5px;
    font-weight:600;
    margin-top:26px;
}

.hero-heading{
    font-family:'Playfair Display', serif;
    font-weight:700;
    font-size:35px;
    line-height:1.22;
    margin-top:18px;
    position:relative;
    z-index:2;
}

.hero-heading span{
    display:block;
    color:#fff;
    text-decoration:underline;
    text-decoration-color:rgba(255,255,255,.55);
    text-underline-offset:6px;
}

.hero-sub{
    font-size:14.5px;
    line-height:1.6;
    color:rgba(255,255,255,.92);
    max-width:380px;
    margin-top:14px;
    position:relative;
    z-index:2;
}

.feature-list{
    list-style:none;
    padding:0;
    margin:26px 0 0;
    position:relative;
    z-index:2;
}

.feature-list li{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:14px;
    font-weight:500;
    margin-bottom:12px;
}

.feature-list i{
    font-size:15px;
    color:#fff;
    background:rgba(255,255,255,.2);
    width:22px;
    height:22px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
}

/* trust strip - swapped in for the categories used on register/login,
   since categories aren't relevant to a password-reset context */

.trust-block{
    position:relative;
    z-index:2;
    margin-top:auto;
    padding-top:26px;
}

.trust-label{
    font-size:11.5px;
    text-transform:uppercase;
    letter-spacing:.6px;
    color:rgba(255,255,255,.8);
    margin-bottom:10px;
    font-weight:600;
}

.trust-grid{
    display:flex;
    flex-direction:column;
    gap:10px;
}

.trust-item{
    display:flex;
    align-items:center;
    gap:10px;
    background:rgba(255,255,255,.14);
    border:1px solid rgba(255,255,255,.25);
    padding:10px 14px;
    border-radius:14px;
    font-size:12.5px;
    font-weight:500;
}

.trust-item i{
    font-size:14px;
    width:20px;
    text-align:center;
}

/* ===== RIGHT PANEL ===== */

.right-panel{
    flex:1;
    padding:46px 44px;
    position:relative;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.step-track{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    margin-bottom:24px;
}

.step-dot{
    width:26px;
    height:26px;
    border-radius:50%;
    font-size:11.5px;
    font-weight:700;
    display:flex;
    align-items:center;
    justify-content:center;
    border:1.5px solid #e6e2e6;
    color:var(--muted);
    background:#fff;
    transition:all .25s ease;
    flex-shrink:0;
}

.step-dot.active{
    background:var(--primary);
    border-color:var(--primary);
    color:#fff;
}

.step-dot.done{
    background:#fff;
    border-color:var(--primary);
    color:var(--primary);
}

.step-line{
    width:34px;
    height:2px;
    background:#e6e2e6;
    border-radius:2px;
    transition:background .25s ease;
}

.step-line.done{ background:var(--primary); }

.main-title{
    font-family:'Playfair Display', serif;
    color:var(--ink);
    font-weight:700;
    font-size:24px;
    margin-top:0;
    margin-bottom:6px;
    text-align:center;
}

.login-subtitle{
    color:var(--muted);
    font-size:13.5px;
    margin-bottom:24px;
    text-align:center;
}

.step{
    display:none;
}

.step.active{
    display:block;
}

.input-box{
    position:relative;
    margin-bottom:16px;
}

.input-box i{
    position:absolute;
    top:0;
    left:18px;
    height:100%;
    display:flex;
    align-items:center;
    color:var(--primary);
    font-size:14px;
}

.form-label{
    color:var(--ink);
    font-weight:600;
    font-size:13px;
    margin-bottom:6px;
    display:block;
}

.form-control{
    height:52px;
    border-radius:14px;
    border:1px solid #ececec;
    padding-left:46px;
    background:#fbfbfc;
    font-size:14px;
    box-shadow:none !important;
}

.form-control:focus{
    border:1.5px solid var(--primary);
    background:#fff;
    box-shadow:0 0 0 4px var(--primary-tint) !important;
}

.otp-box .form-control{ padding-left:16px; }

.captcha-label{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    font-size:12.5px;
    font-weight:600;
    color:var(--muted);
    margin-bottom:10px;
}

.captcha-label i{ color:var(--primary); }

.captcha-box{
    display:flex;
    justify-content:center;
    margin-bottom:20px;
}

.btn-pink{
    background:linear-gradient(45deg,var(--primary),var(--primary-soft));
    color:#fff;
    border:none;
    height:52px;
    border-radius:50px;
    font-weight:600;
    font-size:14.5px;
    letter-spacing:.2px;
    width:100%;
    transition:transform .15s ease, box-shadow .15s ease;
}

.btn-pink:hover{
    color:#fff;
    transform:translateY(-1px);
    box-shadow:0 10px 20px rgba(255,46,136,.28);
}

.btn-pink:disabled{
    opacity:.75;
    transform:none;
}

.btn-pink:focus-visible, .form-control:focus-visible, .resend-link:focus-visible{
    outline:2px solid var(--primary);
    outline-offset:2px;
}

.resend-row{
    text-align:center;
    font-size:13px;
    color:var(--muted);
    margin-top:14px;
}

.resend-link{
    background:none;
    border:none;
    color:var(--primary);
    font-weight:600;
    font-size:13px;
    cursor:pointer;
    padding:0;
}

.resend-link:disabled{
    color:var(--muted);
    cursor:not-allowed;
}

.resend-link:hover:not(:disabled){ text-decoration:underline; }

.back-login{
    display:block;
    text-align:center;
    margin-top:20px;
    font-size:13px;
    color:var(--muted);
    text-decoration:none;
}

.back-login i{ margin-right:5px; }

.back-login:hover{ color:var(--primary); }

/* ===== SWEETALERT BRAND THEME ===== */

.swal2-popup{
    border-radius:24px !important;
    font-family:'Montserrat', sans-serif !important;
    padding:30px 24px !important;
    box-shadow:0 30px 70px rgba(255,46,136,.18), 0 4px 16px rgba(0,0,0,.06) !important;
}

.swal2-title{
    font-family:'Playfair Display', serif !important;
    font-weight:700 !important;
    font-size:22px !important;
    color:var(--ink) !important;
    padding-top:4px !important;
}

.swal2-html-container{
    font-size:14px !important;
    color:var(--muted) !important;
}

.swal2-icon.swal2-success{ border-color:var(--primary) !important; }
.swal2-icon.swal2-success .swal2-success-ring{ border-color:rgba(255,46,136,.25) !important; }
.swal2-icon.swal2-success [class^='swal2-success-line']{ background-color:var(--primary) !important; }

.swal2-icon.swal2-error{ border-color:var(--primary) !important; }
.swal2-icon.swal2-error [class^='swal2-x-mark-line']{ background-color:var(--primary) !important; }

.swal2-icon.swal2-warning{ color:var(--primary) !important; border-color:var(--primary) !important; }

.swal2-timer-progress-bar{ background:var(--primary) !important; }

.swal2-styled.swal2-confirm{
    background:linear-gradient(45deg,var(--primary),var(--primary-soft)) !important;
    border-radius:50px !important;
    padding:11px 32px !important;
    font-weight:600 !important;
    font-size:13.5px !important;
    box-shadow:0 10px 20px rgba(255,46,136,.28) !important;
}

.swal2-styled.swal2-confirm:focus{ box-shadow:0 0 0 3px rgba(255,46,136,.35) !important; }

.swal2-actions{ margin-top:22px !important; }

/* branded loading spinner (used for the "Sending OTP..." / "Verifying..." steps) */
.swal2-loader{ border-color:var(--primary) transparent var(--primary) transparent !important; }

@media(max-width:940px){

    .forgot-card-shell{
        flex-direction:column;
        max-width:480px;
    }

    .left-panel{
        padding:30px 28px 24px;
    }

    .badge-pill{ margin-top:0; font-size:11.5px; padding:6px 12px; }

    .hero-heading{
        font-size:22px;
        margin-top:14px;
        line-height:1.28;
    }

    .hero-heading span{ font-size:16px; text-underline-offset:4px; }

    .hero-sub, .feature-list, .trust-block{ display:none; }

    .right-panel{ padding:32px 28px; }
}

@media(max-width:576px){

    .forgot-card-shell{ border-radius:20px; }

    .left-panel, .right-panel{ padding:24px 20px; }

    .form-control{ height:50px; font-size:13.5px; }

    .btn-pink{ height:50px; font-size:14px; }

    .captcha-box{ transform:scale(.92); margin-bottom:14px; }
}

@media(max-width:340px){

    .step-line{ width:22px; }

    .captcha-box{ transform:scale(.85); }
}
</style>
</head>
<body>

<div class="forgot-card-shell">

    <!-- ============ LEFT PANEL ============ -->
    <div class="left-panel">

        <div class="brand">
            <div class="logo"><i class="fa-solid fa-bullhorn"></i></div>
            <div class="brand-name">DalalAdda</div>
        </div>

        <span class="badge-pill"><i class="fa-solid fa-lock"></i> Account Recovery</span>

        <h1 class="hero-heading">
            Reset Your Password
            <span>Get Back In Seconds</span>
        </h1>

        <p class="hero-sub">
            Verify your email and set a new password to regain access to your DalalAdda account.
        </p>

        <ul class="feature-list">
            <li><i class="fa-solid fa-check"></i> Secure OTP Verification</li>
            <li><i class="fa-solid fa-check"></i> Quick 3-Step Process</li>
            <li><i class="fa-solid fa-check"></i> Your Data Stays Private</li>
            <li><i class="fa-solid fa-check"></i> Back To Your Dashboard Instantly</li>
        </ul>

        <div class="trust-block">
            <p class="trust-label">Why It's Safe</p>
            <div class="trust-grid">
                <div class="trust-item"><i class="fa-solid fa-envelope-circle-check"></i> OTP sent only to your registered email</div>
                <div class="trust-item"><i class="fa-solid fa-clock"></i> Code auto-expires in 10 minutes</div>
                <div class="trust-item"><i class="fa-solid fa-shield-halved"></i> Bot-protected with a security check</div>
            </div>
        </div>

    </div>

    <!-- ============ RIGHT PANEL ============ -->
    <div class="right-panel">

        <div class="step-track">
            <div class="step-dot active" id="stepOne">1</div>
            <div class="step-line" id="lineOne"></div>
            <div class="step-dot" id="stepTwo">2</div>
            <div class="step-line" id="lineTwo"></div>
            <div class="step-dot" id="stepThree">3</div>
        </div>

        <h1 class="main-title">Forgot Password</h1>
        <p class="login-subtitle">Reset your password securely</p>

        <form id="forgotForm">

            @csrf

            <!-- STEP 1 : EMAIL -->
            <div class="step active" id="stepPanelOne">

                <div class="input-box">
                    <i class="fa-solid fa-envelope"></i>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email"
                    >
                </div>

                <div class="captcha-label"><i class="fa-solid fa-shield-halved"></i> Quick Security Check</div>

                <div class="captcha-box">
                    <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                </div>

            </div>

            <!-- STEP 2 : OTP -->
            <div class="step" id="stepPanelTwo">

                <div class="input-box otp-box">
                    <label class="form-label">Enter OTP</label>
                    <input
                        type="text"
                        name="otp"
                        id="otp"
                        class="form-control text-center"
                        placeholder="6-digit code"
                    >
                </div>

                <div class="resend-row">
                    Didn't get the code?
                    <button type="button" class="resend-link" id="resendOtpBtn">Resend OTP</button>
                </div>

            </div>

            <!-- STEP 3 : NEW PASSWORD -->
            <div class="step" id="stepPanelThree">

                <div class="input-box">
                    <i class="fa-solid fa-lock"></i>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Enter new password"
                    >
                </div>

                <div class="input-box">
                    <i class="fa-solid fa-lock"></i>
                    <input
                        type="password"
                        id="confirm_password"
                        class="form-control"
                        placeholder="Confirm password"
                    >
                </div>

            </div>

            <button type="button" class="btn btn-pink" id="mainBtn">
                Send OTP
            </button>

        </form>

        <a href="/login" class="back-login"><i class="fa-solid fa-arrow-left"></i> Back To Login</a>

    </div>

</div>

<script>

let currentStep = 0;

const stepPanels = ['#stepPanelOne', '#stepPanelTwo', '#stepPanelThree'];
const stepDots   = ['#stepOne', '#stepTwo', '#stepThree'];
const stepLines  = ['#lineOne', '#lineTwo'];

function showStep(index){

    $(stepPanels.join(',')).removeClass('active');

    $(stepPanels[index]).addClass('active');

    stepDots.forEach(function(id, i){

        $(id).removeClass('active done');

        if(i < index){ $(id).addClass('done'); }
        else if(i === index){ $(id).addClass('active'); }

    });

    stepLines.forEach(function(id, i){

        $(id).toggleClass('done', i < index);

    });

}

/* MAIN BUTTON */

$("#mainBtn").click(function(){

    /* STEP 1 : SEND OTP */

    if(currentStep === 0){

        let email = $('input[name="email"]').val();

        if(email === ''){

            Swal.fire({
                icon:'warning',
                title:'Email Required',
                text:'Please enter your registered email'
            });

            return;
        }

        if(typeof grecaptcha !== 'undefined' && grecaptcha.getResponse().length === 0){

            Swal.fire({
                icon:'warning',
                title:"You're Not Verified Yet",
                text:'Please complete the security check before continuing'
            });

            return;
        }

        $("#mainBtn").prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm"></span>
            Sending OTP...
        `);

        $.ajax({

            url:'/forgot-password-send-otp',
            method:'POST',

            data:{
                _token:$('input[name="_token"]').val(),
                email:email,
                'g-recaptcha-response': typeof grecaptcha !== 'undefined' ? grecaptcha.getResponse() : ''
            },

            success:function(response){

                $("#mainBtn").prop('disabled', false);

                if(response.status){

                    Swal.fire({
                        icon:'success',
                        title:'OTP Sent',
                        text:response.message
                    });

                    currentStep = 1;

                    showStep(currentStep);

                    $("#mainBtn").text('Verify OTP');

                }else{

                    if(typeof grecaptcha !== 'undefined'){ grecaptcha.reset(); }

                    $("#mainBtn").text('Send OTP');

                    Swal.fire({
                        icon:'error',
                        title:'Error',
                        text:response.message
                    });

                }

            },

            error:function(){

                $("#mainBtn").prop('disabled', false).text('Send OTP');

                if(typeof grecaptcha !== 'undefined'){ grecaptcha.reset(); }

                Swal.fire({
                    icon:'error',
                    title:'Error',
                    text:'Something went wrong'
                });

            }

        });

    }

    /* STEP 2 : VERIFY OTP */

    else if(currentStep === 1){

        let otp = $("#otp").val();

        if(otp === ''){

            Swal.fire({
                icon:'warning',
                title:'OTP Required',
                text:'Please enter the code we sent you'
            });

            return;
        }

        $("#mainBtn").prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm"></span>
            Verifying...
        `);

        $.ajax({

            url:'/verify-forgot-otp',
            method:'POST',

            data:{
                _token:$('input[name="_token"]').val(),
                email:$('input[name="email"]').val(),
                otp:otp
            },

            success:function(response){

                $("#mainBtn").prop('disabled', false);

                if(response.status){

                    Swal.fire({
                        icon:'success',
                        title:'Verified',
                        text:'OTP verified successfully'
                    });

                    currentStep = 2;

                    showStep(currentStep);

                    $("#mainBtn").text('Reset Password');

                }else{

                    $("#mainBtn").text('Verify OTP');

                    Swal.fire({
                        icon:'error',
                        title:'Error',
                        text:response.message
                    });

                }

            },

            error:function(){

                $("#mainBtn").prop('disabled', false).text('Verify OTP');

                Swal.fire({
                    icon:'error',
                    title:'Error',
                    text:'Something went wrong'
                });

            }

        });

    }

    /* STEP 3 : RESET PASSWORD */

    else if(currentStep === 2){

        let password = $("#password").val();
        let confirmPassword = $("#confirm_password").val();

        if(password === '' || confirmPassword === ''){

            Swal.fire({
                icon:'warning',
                title:'Missing Details',
                text:'All fields are required'
            });

            return;
        }

        if(password !== confirmPassword){

            Swal.fire({
                icon:'error',
                title:'Error',
                text:'Passwords do not match'
            });

            return;
        }

        $("#mainBtn").prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm"></span>
            Updating Password...
        `);

        $.ajax({

            url:'/reset-password',
            method:'POST',

            data:{
                _token:$('input[name="_token"]').val(),
                email:$('input[name="email"]').val(),
                password:password
            },

            success:function(response){

                $("#mainBtn").prop('disabled', false);

                if(response.status){

                    Swal.fire({
                        icon:'success',
                        title:'Success',
                        text:'Password reset successfully'
                    }).then(() => {

                        window.location = '/login';

                    });

                }else{

                    $("#mainBtn").text('Reset Password');

                    Swal.fire({
                        icon:'error',
                        title:'Error',
                        text:response.message
                    });

                }

            },

            error:function(){

                $("#mainBtn").prop('disabled', false).text('Reset Password');

                Swal.fire({
                    icon:'error',
                    title:'Error',
                    text:'Something went wrong'
                });

            }

        });

    }

});

/* RESEND OTP (STEP 2) */

$("#resendOtpBtn").click(function(){

    let btn = $(this);

    btn.prop('disabled', true).text('Sending...');

    $.ajax({

        url:'/forgot-password-send-otp',
        method:'POST',

        data:{
            _token:$('input[name="_token"]').val(),
            email:$('input[name="email"]').val()
        },

        success:function(response){

            btn.prop('disabled', false).text('Resend OTP');

            if(response.status){

                Swal.fire({
                    icon:'success',
                    title:'Sent',
                    text:'A new OTP has been sent to your email'
                });

            }else{

                Swal.fire({
                    icon:'error',
                    title:'Error',
                    text:response.message
                });

            }

        },

        error:function(){

            btn.prop('disabled', false).text('Resend OTP');

            Swal.fire({
                icon:'error',
                title:'Error',
                text:'Failed to resend OTP'
            });

        }

    });

});

</script>

</body>
</html>
