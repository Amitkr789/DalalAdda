<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Premium Register</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
<style>
.form-control{
    border-radius:14px;
    border:1px solid #ddd;
    min-height:48px;
    padding-left:16px;
    font-size:14px;
    box-shadow:none !important;
}

.form-control:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 4px rgba(255,77,141,.12) !important;
}

body{
    font-family:'Montserrat', sans-serif;
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
}

.register-card{
    width:100%;
    max-width:550px;
    background:white;
    backdrop-filter:blur(20px);
    border-radius:30px;
    padding:35px;

}

.logo{
    width:75px;
    height:75px;
    background:white;
    color:#ff2e88;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
    margin:auto;
}

.main-title{
    text-align:center;
    color:gray;
    margin-top:20px;
    margin-bottom:30px;
    font-weight:700;
    font-family:'Playfair Display', serif;
}

.form-label{
    color:white;
    font-weight:600;
}

.form-control{
    height:55px;
    border-radius:15px;
    border:1px solid rgba(243, 243, 243, 1.0);
    padding-left:50px;
    background:rgba(255,255,255,0.95);
}

.form-control:focus{
    box-shadow:none;
    border:2px solid #ff2e88;
}

.btn-pink{
    background:linear-gradient(45deg,#ff2e88,#ff66b2);
    color:white;
    border:none;
    height:55px;
    border-radius:50px;
    font-weight:600;
}

.btn-pink:hover{
    color:white;
}

.otp-box{
    display:none;
}

@media(max-width:576px){

    .register-card{
        padding:25px 20px;
    }

}
.login-subtitle{
    text-align:center;
    color:gray;
    font-size:14px;
     font-family: 'Montserrat', sans-serif;
    margin-bottom:30px;
}
.input-box{
    position:relative;
    margin-bottom:20px;
}

.input-box i{
    position:absolute;
    top:18px;
    left:18px;
    color:#ff2e88;
}
</style>
</head>
<body class="bg-light">

<div class="register-card">

    <h1 class="main-title text-dark">
        Create Your Profile
    </h1>
    <p class="login-subtitle">
        Login and find your perfect partner
    </p>

    <form id="registerForm">
        @csrf

        <div class="mb-3">
         <div class="input-box">
             <i class="fa-solid fa-user"></i>
            <input 
                type="text" 
                name="name"
                class="form-control"
                placeholder="Enter Full Name"
            >
        </div>
        </div>

        <div class="mb-3">
         
            <div class="input-box">
            <i class="fa-solid fa-envelope"></i>
            <input 
                type="email" 
                name="email"
                class="form-control"
                placeholder="Enter Email"
            >
        </div>
        </div>

        <div class="mb-3">
           <div class="input-box">
             <i class="fa-solid fa-phone"></i>
            <input 
                type="text" 
                name="phone"
                class="form-control"
                placeholder="Enter Phone Number"
            >
        </div>
    </div>

        <div class="mb-3">
           
             <div class="input-box">
                <i class="fa-solid fa-lock"></i>
            <input 
                type="password" 
                name="password"
                id="password"
                class="form-control"
                placeholder="Enter Password"
            >
        </div>
    </div>

        <div class="mb-3">
             <div class="input-box">
                <i class="fa-solid fa-lock"></i>
            <input 
                type="password" 
                id="confirm_password"
                class="form-control"
                placeholder="Confirm Password"
            >
        </div>
        </div>

        <!-- OTP SECTION -->

        <div class="otp-box">

    <div class="mb-3">
        <label class="form-label">
            Enter Email OTP
        </label>

        <input
            type="text"
            id="otp"
            class="form-control text-center"
            placeholder="Enter Email OTP"
        >
    </div>

    <div class="mb-3">
        <label class="form-label">
            Enter Phone OTP
        </label>

        <input
            type="text"
            id="phone_otp"
            class="form-control text-center"
            placeholder="Enter Phone OTP"
        >
    </div>

    <button
        type="button"
        class="btn btn-warning w-100 rounded-pill resend-btn mb-3">
        Resend OTP
    </button>

</div>

        <button 
            type="button"
            class="btn btn-pink w-100 register-btn"
        >
            Create Account
        </button>

    </form>

</div>

<script>

let otpSent = false;

/* REGISTER */

$(".register-btn").click(function(){

    /* OTP VERIFY */

    if(otpSent){

        verifyOtp();
        return;
    }

    let password = $("#password").val();
    let confirmPassword = $("#confirm_password").val();

    if(password != confirmPassword){

        Swal.fire({
            icon:'error',
            title:'Error',
            text:'Password and Confirm Password not matched'
        });

        return;
    }

    $(".register-btn").html(`
        <span class="spinner-border spinner-border-sm"></span>
        Processing...
    `);

    $(".register-btn").prop('disabled', true);

    $.ajax({

        url:'/register-user',
        method:'POST',
        data:$("#registerForm").serialize(),

        success:function(response){

            $(".register-btn").prop('disabled', false);

            if(response.status){

                otpSent = true;

                $(".otp-box").slideDown();

                $(".register-btn").text('Verify OTP');

                Swal.fire({
                    icon:'success',
                    title:'Success',
                    text:'OTP Sent To Your Email'
                });

            }else{

                $(".register-btn").text('Create Account');

                let allErrors = '';

                $.each(response.errors,function(key,value){

                    allErrors += value[0] + '\n';

                });

                Swal.fire({
                    icon:'error',
                    title:'Validation Error',
                    text:allErrors
                });

            }

        },

        error:function(){

            $(".register-btn").prop('disabled', false);

            $(".register-btn").text('Create Account');

            Swal.fire({
                icon:'error',
                title:'Error',
                text:'Something went wrong'
            });

        }

    });

});

/* VERIFY OTP */

function verifyOtp(){

    $(".register-btn").html(`
        <span class="spinner-border spinner-border-sm"></span>
        Verifying...
    `);

    $.ajax({

        url:'/verify-otp',
        method:'POST',

        data:{
    _token:$('input[name="_token"]').val(),
    email:$('input[name="email"]').val(),
    otp:$("#otp").val(),
    phone_otp:$("#phone_otp").val()
},

        success:function(res){

            $(".register-btn").prop('disabled', false);

            $(".register-btn").text('Verify OTP');

            if(res.status){

                Swal.fire({
                    icon:'success',
                    title:'Success',
                    text:'Account Verified Successfully'
                });

                setTimeout(() => {

                    window.location = res.redirect;

                },1500);

            }else{

                Swal.fire({
                    icon:'error',
                    title:'Error',
                    text:res.message
                });

            }

        },

        error:function(){

            $(".register-btn").prop('disabled', false);

            $(".register-btn").text('Verify OTP');

            Swal.fire({
                icon:'error',
                title:'Error',
                text:'Something went wrong'
            });

        }

    });

}

/* RESEND OTP */

$(".resend-btn").click(function(){

    let btn = $(this);

    btn.html(`
        <span class="spinner-border spinner-border-sm"></span>
        Sending...
    `);

    $.ajax({

        url:'/resend-otp',
        method:'POST',

        data:{
            _token:$('input[name="_token"]').val(),
            email:$('input[name="email"]').val()
        },

        success:function(response){

            btn.text('Resend OTP');

            Swal.fire({
                icon:'success',
                title:'Success',
                text:'OTP Resent Successfully'
            });

        },

        error:function(){

            btn.text('Resend OTP');

            Swal.fire({
                icon:'error',
                title:'Error',
                text:'Failed To Resend OTP'
            });

        }

    });

});

</script>

</body>
</html>