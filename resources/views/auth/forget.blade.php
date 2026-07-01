<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Forgot Password</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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

.forgot-card{
    width:100%;
    max-width:500px;
    background:white;
    backdrop-filter:blur(20px);
    border-radius:30px;
    padding:35px;
}

.logo{
    width:80px;
    height:80px;
    background:white;
    color:#ff2e88;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:32px;
    margin:auto;
    box-shadow:0 10px 30px rgba(255,255,255,0.3);
}

.main-title{
    text-align:center;
    color:black;
    font-family:'Playfair Display', serif;
    margin-top:20px;
    margin-bottom:10px;
}

.sub-text{
    text-align:center;
    color:gray;
    margin-bottom:30px;
}

.step{
    display:none;
}

.step.active{
    display:block;
}

.form-control{
    height:55px;
    border-radius:15px;
    border:1px solid rgba(243, 243, 243, 1.0);

}

.form-control:focus{
    box-shadow:none;
    border:2px solid #ff2e88;
}

.form-label{
    color:white;
    font-weight:500;
}

.btn-pink{
    background:linear-gradient(45deg,#ff2e88,#ff66b2);
    color:white;
    border:none;
    border-radius:50px;
    padding:14px;
    width:100%;
    font-weight:600;
}

.btn-pink:hover{
    box-shadow:0 0 15px rgba(255,46,136,0.6);
}

.back-login{
    color:white;
    text-decoration:none;
    display:block;
    text-align:center;
    margin-top:20px;
}

.back-login:hover{
    color:#fff;
}

</style>
</head>
<body class="bg-light">

<div class="forgot-card">

    <div class="logo">
        <i class="fa-solid fa-lock"></i>
    </div>

    <h2 class="main-title">
        Forgot Password
    </h2>

    <p class="sub-text">
        Reset your password securely
    </p>

    <form id="forgotForm">

        @csrf

        <!-- STEP 1 -->
        <div class="step active">

            <div class="mb-3">

                <label class="form-label">
                    Email Address
                </label>

                <input 
                    type="email" 
                    name="email"
                    class="form-control"
                    placeholder="Enter your email"
                >

            </div>

        </div>

        <!-- STEP 2 -->
        <div class="step">

            <div class="mb-3">

                <label class="form-label">
                    Enter OTP
                </label>

                <input 
                    type="text"
                    name="otp"
                    id="otp"
                    class="form-control"
                    placeholder="Enter OTP"
                >

            </div>

        </div>

        <!-- STEP 3 -->
        <div class="step">

            <div class="mb-3">

                <label class="form-label">
                    New Password
                </label>

                <input 
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Enter new password"
                >

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Confirm Password
                </label>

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

        <a href="/login" class="back-login">
            Back To Login
        </a>

    </form>

</div>

<script>

let currentStep = 0;

const steps = $(".step");

function showStep(index){

    steps.removeClass('active');

    steps.eq(index).addClass('active');

}

/* MAIN BUTTON */

$("#mainBtn").click(function(){

    /* STEP 1 */

    if(currentStep == 0){

        let email = $('input[name="email"]').val();

        if(email == ''){

            Swal.fire({
                icon:'error',
                title:'Error',
                text:'Email is required'
            });

            return;

        }

        Swal.fire({
            title:'Sending OTP...',
            allowOutsideClick:false,
            didOpen: () => {
                Swal.showLoading()
            }
        });

        $.ajax({

            url:'/forgot-password-send-otp',
            method:'POST',

            data:{
                _token:$('input[name="_token"]').val(),
                email:email
            },

            success:function(response){

                Swal.close();

                if(response.status){

                    Swal.fire({
                        icon:'success',
                        title:'OTP Sent',
                        text:response.message
                    });

                    currentStep = 1;

                    showStep(currentStep);

                    $("#mainBtn").text('Verify OTP');

                } else {

                    Swal.fire({
                        icon:'error',
                        title:'Error',
                        text:response.message
                    });

                }

            }

        });

    }

    /* STEP 2 */

    else if(currentStep == 1){

        let otp = $("#otp").val();

        if(otp == ''){

            Swal.fire({
                icon:'error',
                title:'Error',
                text:'OTP is required'
            });

            return;

        }

        Swal.fire({
            title:'Verifying...',
            allowOutsideClick:false,
            didOpen: () => {
                Swal.showLoading()
            }
        });

        $.ajax({

            url:'/verify-forgot-otp',
            method:'POST',

            data:{
                _token:$('input[name="_token"]').val(),
                email:$('input[name="email"]').val(),
                otp:otp
            },

            success:function(response){

                Swal.close();

                if(response.status){

                    Swal.fire({
                        icon:'success',
                        title:'Verified',
                        text:'OTP verified successfully'
                    });

                    currentStep = 2;

                    showStep(currentStep);

                    $("#mainBtn").text('Reset Password');

                } else {

                    Swal.fire({
                        icon:'error',
                        title:'Error',
                        text:response.message
                    });

                }

            }

        });

    }

    /* STEP 3 */

    else if(currentStep == 2){

        let password = $("#password").val();

        let confirmPassword = $("#confirm_password").val();

        if(password == '' || confirmPassword == ''){

            Swal.fire({
                icon:'error',
                title:'Error',
                text:'All fields are required'
            });

            return;

        }

        if(password != confirmPassword){

            Swal.fire({
                icon:'error',
                title:'Error',
                text:'Passwords do not match'
            });

            return;

        }

        Swal.fire({
            title:'Updating Password...',
            allowOutsideClick:false,
            didOpen: () => {
                Swal.showLoading()
            }
        });

        $.ajax({

            url:'/reset-password',
            method:'POST',

            data:{
                _token:$('input[name="_token"]').val(),
                email:$('input[name="email"]').val(),
                password:password
            },

            success:function(response){

                Swal.close();

                if(response.status){

                    Swal.fire({
                        icon:'success',
                        title:'Success',
                        text:'Password reset successfully'
                    }).then(() => {

                        window.location = '/login';

                    });

                } else {

                    Swal.fire({
                        icon:'error',
                        title:'Error',
                        text:response.message
                    });

                }

            }

        });

    }

});

</script>

</body>
</html>