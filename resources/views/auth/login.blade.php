<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>DalalAdda | Login</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
    background:radial-gradient(circle at 15% 10%, #fff2f8 0%, #f7f6fb 45%, #f4f4f8 100%);
}
.back_button{
    position: relative;
    top:-15px;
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
    cursor: pointer;

}
/* ===== CARD SHELL ===== */

.login-card-shell{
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

/* floating enquiry-preview cards */

.float-wrap{
    position:relative;
    z-index:2;
    height:96px;
    margin-top:22px;
}

.ad-card{
    position:absolute;
    background:#fff;
    color:var(--ink);
    border-radius:14px;
    padding:10px 14px;
    box-shadow:0 14px 30px rgba(0,0,0,.18);
    width:210px;
    font-size:12px;
}

.ad-card .ad-title{
    font-weight:700;
    font-size:12.5px;
    display:flex;
    align-items:center;
    gap:6px;
}

.ad-card .ad-price{
    color:var(--primary);
    font-weight:700;
    margin-top:2px;
}

.ad-card .ad-meta{
    color:var(--muted);
    font-size:10.5px;
    margin-top:3px;
    display:flex;
    align-items:center;
    gap:5px;
}

.ad-meta .dot{
    width:6px;
    height:6px;
    border-radius:50%;
    background:var(--primary);
    display:inline-block;
}

.ad-card.one{ left:0; top:6px; transform:rotate(-5deg); }
.ad-card.two{ left:150px; top:44px; transform:rotate(4deg); }

/* categories */

.cat-block{
    position:relative;
    z-index:2;
    margin-top:auto;
    padding-top:26px;
}

.cat-label{
    font-size:11.5px;
    text-transform:uppercase;
    letter-spacing:.6px;
    color:rgba(255,255,255,.8);
    margin-bottom:10px;
    font-weight:600;
}

.cat-grid{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
}

.cat-chip{
    display:flex;
    align-items:center;
    gap:6px;
    background:rgba(255,255,255,.14);
    border:1px solid rgba(255,255,255,.25);
    padding:6px 12px;
    border-radius:20px;
    font-size:11.5px;
    font-weight:500;
}

/* ===== RIGHT PANEL ===== */

.right-panel{
    flex:1;
    padding:46px 44px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.main-title{
    font-family:'Playfair Display', serif;
    color:var(--ink);
    font-weight:700;
    font-size:26px;
    margin-top:0;
    margin-bottom:6px;
}

.login-subtitle{
    color:var(--muted);
    font-size:13.5px;
    margin-bottom:24px;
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

.form-check-input{
    border:1.5px solid #ddd;
}

.form-check-input:checked{
    background-color:var(--primary);
    border-color:var(--primary);
}

.form-check-input:focus{
    box-shadow:0 0 0 3px var(--primary-tint);
}

.remember-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    font-size:13px;
}

.remember-row label{
    color:var(--ink);
    font-size:13px;
}

.remember-row a{
    color:var(--primary);
    font-weight:600;
    text-decoration:none;
}

.remember-row a:hover{ text-decoration:underline; }

/* ===== PASSWORD SHOW/HIDE TOGGLE ===== */

.toggle-password{
    position:absolute;
    top:0;
    right:0;
    height:100%;
    width:46px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:var(--muted);
    cursor:pointer;
    background:none;
    border:none;
    font-size:14px;
    z-index:2;
}

.toggle-password:hover{ color:var(--primary); }

.input-box .form-control.has-toggle{
    padding-right:44px;
}

/* ===== SOCIAL LOGIN ===== */

.social-login{
    display:flex;
    gap:12px;
    margin-bottom:6px;
}

.btn-social{
    flex:1;
    height:48px;
    border-radius:50px;
    border:1.5px solid #ececec;
    background:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    font-weight:600;
    font-size:13.5px;
    color:var(--ink);
    text-decoration:none;
    transition:all .15s ease;
}

.btn-social:hover{
    border-color:var(--primary);
    color:var(--primary);
    text-decoration:none;
}

.btn-social i{ font-size:15px; }

.btn-social.google i{ color:#EA4335; }
.btn-social.facebook i{ color:#1877F2; }

.btn-pink{
    background:linear-gradient(45deg,var(--primary),var(--primary-soft));
    color:#fff;
    border:none;
    height:52px;
    border-radius:50px;
    font-weight:600;
    font-size:14.5px;
    letter-spacing:.2px;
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

.btn-pink:focus-visible, .form-control:focus-visible{
    outline:2px solid var(--primary);
    outline-offset:2px;
}

.divider{
    text-align:center;
    color:var(--muted);
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:.6px;
    margin:24px 0;
    position:relative;
}

.divider::before,
.divider::after{
    content:'';
    position:absolute;
    top:50%;
    width:38%;
    height:1px;
    background:#ececec;
}

.divider::before{ left:0; }
.divider::after{ right:0; }

.foot-note{
    text-align:center;
    font-size:13px;
    color:var(--muted);
    margin-top:4px;
}

.foot-note a{
    color:var(--primary);
    font-weight:600;
    text-decoration:none;
}

.foot-note a:hover{ text-decoration:underline; }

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

@media(max-width:940px){

    .login-card-shell{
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

    .hero-sub, .feature-list, .cat-block, .float-wrap{ display:none; }

    .right-panel{ padding:32px 28px; }
}

@media(max-width:576px){

    .login-card-shell{ border-radius:20px; }

    .left-panel, .right-panel{ padding:24px 20px; }

    .form-control{ height:50px; font-size:13.5px; }

    .btn-pink{ height:50px; font-size:14px; }
}
</style>
</head>
<body>

<div class="login-card-shell">

    <!-- ============ LEFT PANEL ============ -->
    <div class="left-panel">

        <a href="/" style="color:white; text-decoration:none;"><div class="brand">
            <div class="logo"><i class="fa-solid fa-bullhorn"></i></div>
            <div class="brand-name">DalalAdda</div>
        </div></a>

        <span class="badge-pill"><i class="fa-solid fa-bolt"></i> India's Fastest Growing Classifieds</span>

        <h1 class="hero-heading">
            Welcome Back
            <span>Let's Find Your Deal</span>
        </h1>

        <p class="hero-sub">
            Login to manage your ads, chat with buyers, and never miss an enquiry.
        </p>

        <ul class="feature-list">
            <li><i class="fa-solid fa-check"></i> Track All Your Live Ads</li>
            <li><i class="fa-solid fa-check"></i> Instant Buyer Enquiry Alerts</li>
            <li><i class="fa-solid fa-check"></i> Manage Wallet &amp; Promotions</li>
            <li><i class="fa-solid fa-check"></i> Pan-India Reach</li>
        </ul>

        <div class="float-wrap">
            <div class="ad-card one">
                <div class="ad-title"><i class="fa-solid fa-mobile-screen" style="color:var(--primary)"></i> iPhone 13, 128GB</div>
                <div class="ad-price">₹42,000</div>
                <div class="ad-meta"><span class="dot"></span> Posted 2 min ago</div>
            </div>
            <div class="ad-card two">
                <div class="ad-title"><i class="fa-solid fa-car" style="color:var(--primary)"></i> Swift VXI 2019</div>
                <div class="ad-price">₹4.5 Lakh</div>
                <div class="ad-meta"><span class="dot"></span> 12 enquiries</div>
            </div>
        </div>

        <div class="cat-block">
            <p class="cat-label">Popular Categories</p>
            <div class="cat-grid">
                @foreach($category as $allCategory)
                <a href="{{ url('category/'.$allCategory->slug) }}" style="color: white; text-decoration:none;"><span class="cat-chip"><i class="fa-solid fa-mobile-screen"></i>{{$allCategory->name}}</span></a>
                @endforeach


            </div>
        </div>

    </div>

    <!-- ============ RIGHT PANEL ============ -->
    <div class="right-panel">
        <div class="back_button_section"><span class="back_button"><i class="fa-solid fa-arrow-left"></i></span></div>

        <h1 class="main-title">Welcome Back</h1>
        <p class="login-subtitle">Login to continue to your dashboard</p>

        <form id="loginForm">
            @csrf

            <div class="input-box">
                <i class="fa-solid fa-envelope"></i>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter Email"
                >
            </div>

            <div class="input-box">
                <i class="fa-solid fa-lock"></i>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control has-toggle"
                    placeholder="Enter Password"
                >
                <span type="button" class="toggle-password" data-target="#password" tabindex="-1" aria-label="Show password">
                    <i class="fa-solid fa-eye"></i>
                </span>
            </div>

            <div class="remember-row">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label" for="rememberMe">Remember me</label>
                </div>

                <a href="/forget-password">Forgot Password?</a>
            </div>

            <button type="submit" class="btn btn-pink w-100 login-btn">
                Login Now
            </button>

        </form>

        <div class="divider">or</div>

        <!-- SOCIAL LOGIN -->
        <div class="social-login">
            <a href="{{ url('/auth/google/redirect') }}" class="btn-social google">
                <i class="fa-brands fa-google"></i> Google
            </a>
            <a href="{{ url('/auth/facebook/redirect') }}" class="btn-social facebook">
                <i class="fa-brands fa-facebook-f"></i> Facebook
            </a>
        </div>

        <p class="foot-note" style="margin-top:20px;">Don't have an account? <a href="/register">Register Now</a></p>

    </div>

</div>

<script>

/* SHOW / HIDE PASSWORD */

$(document).on('click', '.toggle-password', function(){

    let target = $($(this).data('target'));
    let icon = $(this).find('i');

    if(target.attr('type') === 'password'){

        target.attr('type','text');
        icon.removeClass('fa-eye').addClass('fa-eye-slash');

    }else{

        target.attr('type','password');
        icon.removeClass('fa-eye-slash').addClass('fa-eye');

    }

});

$("#loginForm").submit(function(e){

    e.preventDefault();

    let email = $('input[name="email"]').val();
    let password = $('input[name="password"]').val();

    if(!email || !password){

        Swal.fire({
            icon:'warning',
            title:'Missing Details',
            text:'Please enter your email and password'
        });

        return;
    }

    $(".login-btn").html(`
        <span class="spinner-border spinner-border-sm"></span>
        Logging In...
    `);

    $(".login-btn").prop('disabled', true);

    $.ajax({

        url:'/login-user',

        method:'POST',

        data:$(this).serialize(),

        success:function(response){

            if(response.status){

                $(".login-btn").html(`
                    <i class="fa-solid fa-check"></i> Success
                `);

                window.location = response.redirect;

            }else{

                $(".login-btn").prop('disabled', false);
                $(".login-btn").text('Login Now');

                Swal.fire({
                    icon:'error',
                    title:'Error',
                    text:response.message
                });

            }

        },

        error:function(xhr){

            $(".login-btn").prop('disabled', false);
            $(".login-btn").text('Login Now');

            // RATE LIMIT / VALIDATION ERRORS

            if(xhr.responseJSON){

                Swal.fire({

                    icon:'error',

                    title:'Error',

                    text:xhr.responseJSON.message

                });

            }else{

                Swal.fire({
                    icon:'error',
                    title:'Error',
                    text:'Something went wrong'
                });

            }

        }

    });

});

@if(session('error'))
Swal.fire({
    icon:'error',
    title:'Error',
    text:@json(session('error'))
});
@endif
$(document).on('click', '.back_button',  function(e){
    e.preventDefault();
    history.back();
})
</script>

</body>
</html>
