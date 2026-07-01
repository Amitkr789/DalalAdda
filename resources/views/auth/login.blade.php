<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
    border: none !important;
    box-shadow:0 0 0 4px rgba(255,77,141,.12) !important;
}

body{
    margin:0;
    font-family: 'Montserrat', sans-serif;
   background: white;
   color: black !important;
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
}

/* LOGIN CARD */
.login-card{
    width:100%;
    max-width:430px;
    background:white;
    backdrop-filter:blur(20px);
    border-radius:30px;
    padding:40px 30px;
    /*box-shadow:0 20px 50px rgba(0,0,0,0.25);*/
    border:1px solid rgba(255,255,255,0.2);
}

/* LOGO */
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
    box-shadow:0 10px 30px rgba(255,255,255,0.3);
}

/* TITLE */
.login-title{
    font-family:'Playfair Display', serif;
    font-size:34px;
    color:black;
    text-align:center;
    margin-top:20px;
}

.login-subtitle{
    text-align:center;
    color:gray;
    font-size:14px;
    margin-bottom:30px;
}

/* INPUT */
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

/* INPUT ICON */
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

/* BUTTON */
.btn-login{
    width:100%;
    height:55px;
    border:none;
    border-radius:50px;
    background:linear-gradient(45deg,#ff2e88,#ff66b2);
    color:white;
    font-weight:600;
    transition:0.3s;
}

.btn-login:hover{
    transform:translateY(-2px);
    box-shadow:0 0 20px rgba(255,46,136,0.6);
}

/* EXTRA */
.extra-links{
    display:flex;
    justify-content:space-between;
    margin-top:15px;
    font-size:14px;
}

.extra-links a{
    color:white;
    text-decoration:none;
}

.extra-links a:hover{
    text-decoration:underline;
}

/* DIVIDER */
.divider{
    text-align:center;
    color:white;
    margin:25px 0;
    position:relative;
}

.divider::before,
.divider::after{
    content:'';
    position:absolute;
    top:50%;
    width:40%;
    height:1px;
    background:rgba(255,255,255,0.4);
}

.divider::before{
    left:0;
}

.divider::after{
    right:0;
}

/* SOCIAL */
.social-btn{
    width:100%;
    height:52px;
    border:none;
    border-radius:15px;
    background:white;
    font-weight:600;
    transition:0.3s;
}

.social-btn:hover{
    transform:translateY(-2px);
}

/* SIGNUP */
.signup-text{
    text-align:center;
    margin-top:25px;
    color:white;
    font-size:14px;
}

.signup-text a{
    color:white;
    font-weight:600;
}

/* MOBILE */
@media(max-width:576px){

    .login-card{
        padding:30px 20px;
        border-radius:25px;
    }

    .login-title{
        font-size:28px;
    }

    .form-control{
        height:50px;
    }

}

</style>
</head>
<body class="bg-light">

<div class="login-card">
    <!-- TITLE -->
    <h1 class="login-title">Welcome Back</h1>
    <p class="login-subtitle">
        Login and find your perfect partner
    </p>

    <!-- FORM -->
    <form id="loginForm">
    	 @csrf
        <!-- EMAIL -->
        <div class="input-box">
            <i class="fa-solid fa-envelope"></i>
            <input type="email" class="form-control" name="email" placeholder="Enter Email">
        </div>

        <!-- PASSWORD -->
        <div class="input-box">
            <i class="fa-solid fa-lock"></i>
            <input type="password" class="form-control"  name="password" placeholder="Enter Password">
        </div>

        <!-- REMEMBER -->
        <div class="d-flex justify-content-between align-items-center mb-3 text-white">
            <div class="form-check">
                <input class="form-check-input" type="checkbox">
                <label class="form-check-label text-dark">
                    Remember me
                </label>
                
            </div>

            <a href="/forget-password" class="text-dark text-decoration-none small">
                Forgot Password?
            </a>
        </div>

        <!-- BUTTON -->
        <button type="submit" class="btn-login">
            Login Now
        </button>

    </form>

    <!-- DIVIDER -->
    <div class="divider text-dark">
        OR
    </div>

    <!-- SIGNUP -->
    <div class="signup-text text-dark">
        Don't have an account?
        <a href="/register" class="text-dark">Register Now</a>
    </div>

</div>
<script>
	$("#loginForm").submit(function(e){

    e.preventDefault();

    $.ajax({

        url:'/login-user',

        method:'POST',

        data:$(this).serialize(),

        success:function(response){

            if(response.status){

                window.location = response.redirect;

            }else{

                Swal.fire({

                    icon:'error',

                    title:'Error',

                    text:response.message

                });

            }

        },

        error:function(xhr){

            // RATE LIMIT / VALIDATION ERRORS

            if(xhr.responseJSON){

                Swal.fire({

                    icon:'error',

                    title:'Error',

                    text:xhr.responseJSON.message

                });

            }

        }

    });

});
</script>
</body>
</html>