<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Make payment</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<link rel="icon" type="image/png" href="{{ asset('img/favicon.jpeg') }}">
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
.pagination svg{
    width:18px !important;
    height:18px !important;
}

.pagination{
    gap:8px;
}

.pagination .page-link{
    border:none;
    min-width:40px;
    height:40px;
    border-radius:12px !important;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#222;
    font-weight:600;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.pagination .active .page-link{
    background:#ff2e88 !important;
    color:white !important;
}

.pagination .page-link:hover{
    background:#fff0f7;
    color:#ff2e88;
}
body{
    font-family:'Montserrat', sans-serif;
    background:#fff5f9;
}
.social-card{

    background:#fff;

    border:2px solid #f3f3f3;

    border-radius:22px;

    padding:18px;

    margin-bottom:15px;

    transition:0.3s;

}

.social-card:hover{

    border-color:#ff2e88;

}

.social-icon{

    width:48px;

    height:48px;

    border-radius:14px;

    background:#fff0f7;

    color:#ff2e88;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:20px;

}

.remove-social{

    width:40px;

    height:40px;

    border:none;

    border-radius:12px;

    background:#fff0f7;

    color:#ff2e88;

    transition:0.3s;

}

.remove-social:hover{

    background:#ff2e88;

    color:#fff;

}
/* NAVBAR */
.custom-navbar{
    background:white;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.logo{
    font-family:'Playfair Display', serif;
    font-size:28px;
    color:#ff2e88;
    font-weight:bold;
}

/* PROFILE */
.profile-btn img{
    width:45px;
    height:45px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #ff2e88;
}

/* CARD */
.dashboard-card{
    background:white;
    border-radius:25px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.06);
    transition:0.3s;
}

.dashboard-card:hover{
    transform:translateY(-5px);
}

/* TITLE */
.card-title{
    color:#777;
    font-size:15px;
}

.card-value{
    font-size:34px;
    font-weight:700;
    color:#ff2e88;
}

/* PREMIUM CARD */
.premium-card{
    background:linear-gradient(45deg,#ff2e88,#ff66b2);
    color:white;
}

/* BUTTON */
.btn-pink{
    background:linear-gradient(45deg,#ff2e88,#ff66b2);
    color:white;
    border:none;
    border-radius:50px;
    padding:10px 25px;
}

.btn-pink:hover{
    box-shadow:0 0 15px rgba(255,46,136,0.5);
}

/* ACTIVE AD */
.ad-box img{
    height:250px;
    object-fit:cover;
}

/* MODAL PROFILE */
.profile-image{
    width:100px;
    height:100px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid #ff2e88;
}

/* MOBILE */
@media(max-width:768px){

    .card-value{
        font-size:26px;
    }

    .dashboard-card{
        padding:20px;
    }

}
/* SERVICE BUTTONS */
.service-btn{
    border:2px solid #eee;
    border-radius:50px;
    padding:10px 18px;
    background:#fff;
    color:#444;
    font-size:14px;
    transition:0.3s;
}

.small_bedges{
    border:2px solid #eee;
    border-radius:50px;
    padding:10px 18px;
    background:#fff;
    color:#444;
    font-size:14px;
    transition:0.3s;
}
.small_bedges:hover{
    border-color:#ff2e88;
    color:#ff2e88;
}
.service-btn:hover{
    border-color:#ff2e88;
    color:#ff2e88;
}

.btn-check:checked + .service-btn{
    background:linear-gradient(45deg,#ff2e88,#ff66b2);
    border-color:#ff2e88;
    color:#fff;
    box-shadow:0 5px 15px rgba(255,46,136,0.3);
}


/* LOCATION WRAPPER */
.location-box{
    background:#fff;
    padding:20px;
    border-radius:25px;
    border:1px solid #ffe2ee;
    box-shadow:0 5px 20px rgba(0,0,0,0.03);
}

/* SELECT */
.fancy-select{
    border-radius:18px;
    border:2px solid #f3f3f3;
    padding:13px 15px;
    transition:0.3s;
    font-size:15px;
}

.fancy-select:focus{
    border-color:#ff2e88;
    box-shadow:none;
}

/* BUTTON */
.add-location-btn{
    height:50px;
    border-radius:18px;
    font-size:18px;
}

/* SELECTED AREA */
.selected-location-area{
    background:#fff;
    border-radius:22px;
    padding:20px;
    border:1px dashed #ffc6dd;
}

/* TAG */
.location-tag{
    background:linear-gradient(45deg,#ff2e88,#ff66b2);
    color:#fff;
    padding:10px 18px;
    border-radius:50px;
    display:flex;
    align-items:center;
    gap:12px;
    font-size:14px;
    font-weight:600;
    animation:fadeIn 0.3s ease;
}

.location-tag i{
    cursor:pointer;
    transition:0.3s;
}

.location-tag i:hover{
    transform:rotate(90deg);
}

/* ANIMATION */
@keyframes fadeIn{

    from{
        opacity:0;
        transform:translateY(5px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }

}
.keyword-card{

    border:2px solid #eee;

    border-radius:20px;

    padding:18px;

    cursor:pointer;

    transition:0.3s;

    background:white;

    height:100%;
}

.keyword-card:hover{

    border-color:#ff2e88;

    transform:translateY(-3px);

    box-shadow:0 10px 25px rgba(255,46,136,0.12);

}

.keyword-card.active{

    border-color:#ff2e88;

    background:#fff0f7;

    box-shadow:0 10px 25px rgba(255,46,136,0.15);

}

.text-pink{
    color:#ff2e88;
}
#imageUploadWrapper img{
    width: 100px !important;
}/* =========================================
IMAGE UPLOAD SECTION
========================================= */

#imageUploadWrapper{
    display:flex;
    flex-wrap:wrap;
    gap:18px;
    align-items:flex-start;
}

/* ADD BUTTON */

#addImageBtn{
    height:140px;
    width:140px;
    border-radius:28px;
    border:2px dashed #ff2e88;
    background:linear-gradient(
        135deg,
        rgba(255,46,136,0.08),
        rgba(255,46,136,0.15)
    );
    color:#ff2e88;
    font-size:16px;
    font-weight:700;
    transition:0.3s ease;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-direction:column;
    gap:10px;
    box-shadow:
        0 10px 30px rgba(255,46,136,0.08);
}

#addImageBtn::before{
    content:"+";
    font-size:38px;
    font-weight:300;
    line-height:1;
}

#addImageBtn:hover{
    transform:translateY(-4px);
    background:#ff2e88;
    color:#fff;
    border-color:#ff2e88;
    box-shadow:
        0 15px 35px rgba(255,46,136,0.25);
}

/* IMAGE CARD */

.image-preview-card{
    width:140px;
    height:140px;
    border-radius:28px;
    overflow:hidden;
    position:relative;
    background:#f8f9fb;
    box-shadow:
        0 12px 35px rgba(0,0,0,0.08);
    transition:0.3s ease;
}

.image-preview-card:hover{
    transform:translateY(-4px);
}

/* IMAGE */

.image-preview-card img{
    width:100%;
    height:100%;
    object-fit:cover;
}

/* OVERLAY */

.image-preview-overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(
        to top,
        rgba(0,0,0,0.65),
        rgba(0,0,0,0.05)
    );
    opacity:0;
    transition:0.3s ease;
    display:flex;
    align-items:flex-end;
    justify-content:center;
    padding:12px;
}

.image-preview-card:hover
.image-preview-overlay{
    opacity:1;
}

/* REMOVE BUTTON */

.remove-image-btn{
    width:38px;
    height:38px;
    border:none;
    border-radius:50%;
    background:#fff;
    color:#ff2e88;
    font-size:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    transition:0.3s ease;
    box-shadow:
        0 5px 15px rgba(0,0,0,0.15);
}

.remove-image-btn:hover{
    background:#ff2e88;
    color:#fff;
    transform:scale(1.08);
}
.preview-box{
    width:120px;
    height:120px;
    border-radius:18px;
    overflow:hidden;
    border:2px solid #f3f3f3;
    position:relative;
    background:#fafafa;
}

.preview-img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.preview-remove{
    position:absolute;
    top:8px;
    right:8px;
    width:26px;
    height:26px;
    border-radius:50%;
    background:#ff2e88;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
    font-size:12px;
}
/* LABEL */

.form-label{
    font-size:15px;
    font-weight:700;
    color:#111827;
    margin-bottom:14px;
}

/* MOBILE */

@media(max-width:768px){

    #addImageBtn,
    .image-preview-card{
        width:110px;
        height:110px;
        border-radius:22px;
    }

    #addImageBtn{
        font-size:13px;
    }

    #addImageBtn::before{
        font-size:28px;
    }

}
    .profile-btn{
    width:50px;
    height:50px;
    border-radius:50% !important;
    border: 2px solid #ff2e88 !important;
    color:black; !important;
    font-weight:700;
    font-size:18px;

}
.profile-btn:hover{
    background:#e60073 !important;
    color:#fff !important;
}.profile-image{
    width: 90px;
    height: 90px;
    border-radius: 50%;
    background: #ff4d8d;
    color: #fff;
    font-size: 28px;
    font-weight: 600;
}.slot-card{

    border:2px solid #eee;

    border-radius:20px;

    padding:20px;

    cursor:pointer;

    transition:0.3s;

    background:#fff;

}

.slot-card:hover{

    border-color:#ff2e88;

}

.slot-card.active{

    border-color:#ff2e88;

    background:#fff0f7;

}

.slot-full{

    opacity:0.5;

    pointer-events:none;

    background:#f8f9fa;

}.back-btn{
    display:flex;
    align-items:center;
    gap:14px;
    text-decoration:none;
    transition:.3s;
}

.back-arrow{
    width:48px;
    height:48px;
    border-radius:50%;
    background:#ff4d8d;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
    box-shadow:0 10px 25px rgba(255,77,141,.25);
    transition:.3s;
}

.back-btn strong{
    color:#111;
    font-size:16px;
}

.back-btn:hover{
    transform:translateX(-4px);
}

.back-btn:hover .back-arrow{
    transform:scale(1.08);
}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white shadow-sm py-3 border-bottom">

    <div class="container">

        <!-- BACK BUTTON -->
        <a href="javascript:history.back()"
           class="back-btn">

            <span class="back-arrow">
                <i class="bi bi-arrow-left"></i>
            </span>

            <div>

                <small class="text-muted d-block">
                    Go Back
                </small>

                <strong>
                    Previous Page
                </strong>

            </div>

        </a>

    </div>

</nav>
<!-- NAVBAR -->
<!-- <nav class="navbar navbar-expand-lg custom-navbar py-3">
  <div class="container">

    <a class="navbar-brand logo" href="/">
      <img src="{{asset('img/logoss.png')}}" style="width:160px;">
    </a>

    <div class="dropdown ms-auto">

     <button class="btn border-0 profile-btn dropdown-toggle d-flex align-items-center justify-content-center"
        data-bs-toggle="dropdown">

    {{ strtoupper(substr(auth()->user()->name,0,1)) }}
    {{ strtoupper(substr(explode(' ',auth()->user()->name)[1] ?? '',0,1)) }}

</button>

      <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 p-2">

        <li>
          <a class="dropdown-item rounded-3 py-2 openProfileModal"
             href="#"
             data-bs-toggle="modal"
             data-bs-target="#profileModal">

             My Profile

          </a>
        </li>

        <li>
          <a class="dropdown-item rounded-3 py-2 text-danger"
             href="/logout">
             Logout
          </a>
        </li>

      </ul>

    </div>

  </div>
</nav>
 -->
<!-- PROFILE MODAL -->
<!-- PROFILE MODAL -->




<div class="container mt-4">

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <div class="bg-white shadow-lg border-0 rounded-5 overflow-hidden">

                <div class="row g-0">

                    <!-- LEFT SIDE -->
                    <div class="col-lg-5">

                        <div class="h-100 p-4 p-lg-5"
                             style="
                                background:linear-gradient(135deg,#ff2e88,#ff66b2);
                                color:#fff;
                             ">

                            <div class="mb-4">

                                <span class="badge bg-white text-dark px-3 py-2 rounded-pill mb-3">

                                    Secure Payment

                                </span>

                                <h2 class="fw-bold mb-3"
                                    style="
                                        line-height:1.4;font-family:'Playfair Display', serif;
                                    ">

                                    Complete Your Wallet Recharge

                                </h2>

                                <p class="opacity-75 mb-0"
                                   style="
                                        line-height:1.9;
                                   ">

                                    Scan the QR code using any UPI app
                                    and complete your payment securely.

                                </p>

                            </div>

                            <!-- QR -->
                            <div class="text-center my-5">

                                <div class="bg-white rounded-5 p-3 shadow-lg d-inline-block">

                                    <img src="{{ asset('uploads/payments/'.$payment->qr_code) }}"
                                         class="img-fluid rounded-4"
                                         style="
                                            width:260px;
                                            height:260px;
                                            object-fit:cover;
                                         ">

                                </div>

                            </div>

                            <!-- AMOUNT -->
                            <div class="text-center">

                                <small class="d-block opacity-75 mb-2">
                                    Total Amount
                                </small>

                                <h1 class="fw-bold mb-0"
                                    style="
                                        font-size:52px;font-family:'Playfair Display', serif;
                                    ">

                                    ₹{{ $amount }}

                                </h1>

                            </div>

                        </div>

                    </div>

                    <!-- RIGHT SIDE -->
                    <div class="col-lg-7">

                        <div class="p-4 p-lg-5">

                            <!-- HEADER -->
                            <div class="mb-5">

                                <h3 class="fw-bold mb-3" style="font-family:'Playfair Display', serif;">

                                    Payment Instructions

                                </h3>

                                <p class="text-muted mb-0"
                                   style="
                                        line-height:2;
                                   ">

                                    After successful payment send your payment
                                    screenshot within 10-15 minutes for wallet
                                    verification and balance update.

                                </p>

                            </div>

                            <!-- NOTE -->
                            <div class="border rounded-5 p-4 mb-4"
                                 style="
                                    background:#fff7fb;
                                    border-color:#ffd3e7 !important;
                                 ">

                                <div class="d-flex align-items-start gap-3">

                                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                         style="
                                            width:60px;
                                            height:60px;
                                            background:#ff2e88;
                                            color:#fff;
                                            font-size:24px;
                                         ">

                                        <i class="fa-solid fa-circle-info"></i>

                                    </div>

                                    <div>

                                        <h5 class="fw-bold mb-3" style="font-family:'Playfair Display', serif;">

                                            Important Note

                                        </h5>

                                        <div style="
                                                line-height:2;
                                                color:#666;
                                             ">

                                            {!! $payment->note !!}

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <!-- SUPPORT -->
                            <div class="border rounded-5 p-4 mb-4">

                                <div class="align-items-center gap-4">

                                   <center> <img src="{{ asset('uploads/payments/'.$payment->contact_image) }}"
                                         class="border shadow-sm"
                                         style="
                                            width:200px;
                                            height:200px;
                                            object-fit:cover;
                                         "></center>

                                    <div>

                                        <center><small class="mt-2 text-muted d-block mb-2">

                                            Payment Support

                                        </small>

                                        <h4 class="fw-bold mb-2" style="font-family:'Playfair Display', serif;">

                                            Send Screenshot and Email After Payment

                                        </h4></center>

                                        <p class="text-muted mb-0"
                                           style="
                                                line-height:1.8;
                                           ">

                                            Your wallet balance will be updated
                                            manually within 10-15 minutes after
                                            payment verification.

                                        </p>

                                    </div>

                                </div>

                            </div>

                            <!-- UPI APPS -->
                            <div class="mb-5">

                                <small class="text-muted d-block mb-3">

                                    Supported UPI Apps

                                </small>

                                <div class="d-flex flex-wrap gap-3">

                                    <div class="bg-light rounded-4 px-4 py-3 border">
                                        Google Pay
                                    </div>

                                    <div class="bg-light rounded-4 px-4 py-3 border">
                                        PhonePe
                                    </div>

                                    <div class="bg-light rounded-4 px-4 py-3 border">
                                        Paytm
                                    </div>

                                    <div class="bg-light rounded-4 px-4 py-3 border">
                                        BHIM
                                    </div>

                                </div>

                            </div>

                            <!-- BUTTONS -->
                            <div class="d-flex flex-wrap gap-3">

                                <a href="javascript:history.back()"
                                   class="btn btn-light border rounded-pill px-5 py-3">

                                    Go Back

                                </a>

                             

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- ===================================== -->
<!-- JQUERY -->
<!-- ===================================== -->


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/user-dashboard.js') }}"></script>
</body>
</html>