let descriptionEditor;

ClassicEditor
.create(document.querySelector('#adDescription'))
.then(editor => {

    descriptionEditor = editor;

})
.catch(error => {
    console.error(error);
});

let editDescriptionEditor;

ClassicEditor
.create(document.querySelector('#edit_adDescription'))
.then(editor => {

    editDescriptionEditor = editor;

})
.catch(error => {
    console.error(error);
});

$("#adTitle").on("input", function(){

    $("#titleCount").text($(this).val().length);

});
let metaKeywords = [];

$("#metaKeywordInput").on(
'keyup',
function(e){

    let value = $(this).val();

    if(value.includes(',')){

        let keyword = value
            .replace(',','')
            .trim();

        if(keyword != ''){

            metaKeywords.push(keyword);

            renderMetaKeywords();

        }

        $(this).val('');

    }

});

function renderMetaKeywords(){

    let html = '';

    metaKeywords.forEach(function(item,index){

        html += `

        <div class="badge bg-dark p-2">

            ${item}

            <span class="ms-2 removeMetaKeyword"
                  data-index="${index}"
                  style="cursor:pointer;">

                ×

            </span>

        </div>

        `;

    });

    $("#metaKeywordWrapper").html(html);

}


// =====================================
// IMAGE LIMIT
// =====================================

let selectedImages = [];

// ADD IMAGE BUTTON
$("#addImageBtn").click(function(){

    // MAX 5 IMAGES
    if(selectedImages.length >= 5){

        Swal.fire({

            icon:'warning',

            title:'Maximum Limit Reached',

            text:'You can upload only 5 images',

            confirmButtonColor:'#ff2e88'

        });

        return;
    }

    $("#hiddenImageInput").click();

});

// IMAGE SELECT
$("#hiddenImageInput").change(function(e){

    let files = Array.from(e.target.files);

    // TOTAL CHECK
    if(selectedImages.length + files.length > 5){

        Swal.fire({

            icon:'warning',

            title:'Only 5 Images Allowed',

            text:'Please remove some images first',

            confirmButtonColor:'#ff2e88'

        });

        return;
    }

    files.forEach(function(file){

        // SAVE FILE
        selectedImages.push(file);

        let reader = URL.createObjectURL(file);

        let html = `

        <div class="image-preview-card">

            <img src="${reader}">

            <div class="image-preview-overlay">

                <button type="button"
                        class="remove-image-btn">

                    <i class="fa-solid fa-trash"></i>

                </button>

            </div>

        </div>

        `;

        $("#imageUploadWrapper").append(html);

    });

    // RESET INPUT
    $("#hiddenImageInput").val('');

});

// REMOVE IMAGE
$(document).on(
    'click',
    '.remove-image-btn',
    function(){

    let index = $(this)
        .closest('.image-preview-card')
        .index();

    // REMOVE FROM ARRAY
    selectedImages.splice(index, 1);

    // REMOVE UI
    $(this)
        .closest('.image-preview-card')
        .remove();

});
// ----------------------------------------------------------------

$(document).on(
'click',
'.removeMetaKeyword',
function(){

    let index = $(this).data('index');

    metaKeywords.splice(index,1);

    renderMetaKeywords();

});
/* SWIPER */
new Swiper(".adSwiper", {

    slidesPerView:1,
    spaceBetween:20,

    pagination:{
        el:".swiper-pagination",
        clickable:true,
    },

    navigation:{
        nextEl:".swiper-button-next",
        prevEl:".swiper-button-prev",
    },

    breakpoints:{

        768:{
            slidesPerView:2,
        },

        1200:{
            slidesPerView:3,
        }

    }

});

/* UPGRADE ACTIVE */
$(".upgrade-plan").click(function(){

    $(".upgrade-plan").removeClass("active");

    $(this).addClass("active");

});
/* IMAGE PREVIEW */
$("#postImage").change(function(e){

    $("#previewContainer").html('');

    let files = e.target.files;

    if(files.length > 0){

        Array.from(files).forEach(function(file){

            let reader = URL.createObjectURL(file);

            let html = `

                <div class="preview-box">

                    <img src="${reader}"
                         class="preview-img">

                </div>

            `;

            $("#previewContainer").append(html);

        });

    }

});

/* WALLET PLAN ACTIVE */
$(".wallet-plan").click(function(){

    $(".wallet-plan").removeClass("active");

    $(this).addClass("active");
    var data_id=$(this).data('id');
    var amount=$(this).data('amount');
    $('#productid').val(data_id);
    $('#amount_ttransac').val(amount);
});


$('.paymet_procced').on('click', function(){

    var amount_ttransac =
        $('#amount_ttransac').val();

    if(
        amount_ttransac == '' ||
        amount_ttransac <= 0
    ){

        Swal.fire({

            icon:'warning',

            title:'Enter Amount First'

        });

        return;

    }

    // OPEN PAYMENT PAGE

    window.location.href =
        '/make-payment/' +
        amount_ttransac;

});




/* OPEN MODAL DYNAMIC DATA */

// CHANGE MAIN IMAGE
function changeMainImage(img){

    $("#adModalImage").attr("src", img);

}
// 

// =====================================
// COUNTRY CHANGE
// =====================================

$("#countrySelect").change(function(){

    let countryId = $(this).val();

    $("#stateSelect").html(`
        <option value="">
            Loading...
        </option>
    `);

    $("#citySelect").html(`
        <option value="">
            Choose City
        </option>
    `);

    $.ajax({

        url:'/get-states/' + countryId,

        type:'GET',

        success:function(res){

            let html = `
                <option value="">
                    Choose State
                </option>
            `;

            res.data.forEach(function(state){

                html += `
                    <option value="${state.id}">
                        ${state.name}
                    </option>
                `;

            });

            $("#stateSelect").html(html);

        }

    });

});

// =====================================
// STATE CHANGE
// =====================================

$("#stateSelect").change(function(){

    let stateId = $(this).val();

    $("#citySelect").html(`
        <option value="">
            Loading...
        </option>
    `);

    $.ajax({

        url:'/get-cities/' + stateId,

        type:'GET',

        success:function(res){

            let html = `
                <option value="">
                    Choose City
                </option>
            `;

            res.data.forEach(function(city){

                html += `
                    <option value="${city.name}">
                        ${city.name}
                    </option>
                `;

            });

            $("#citySelect").html(html);

        }

    });

});

// ADD LOCATION
$(".add-location-btn").click(function(){
    let country = $("#countrySelect").val();
    let state = $("#stateSelect").val();
    let city = $("#citySelect").val();

    if(state == '' || city == ''){
        Swal.fire({

    icon:'error',

    title:'Oops...',

    text:'Please select state and city',

    confirmButtonColor:'#ff2e88'

});
        return;
    }
    alert(countryName)

let stateName =
    $("#stateSelect option:selected").text();
let countryName =
    $("#countrySelect option:selected").text();
let location =
    city + ", " + stateName + ", " + countryName;

    let exists = false;

    $(".location-tag").each(function(){

        if($(this).data("location") == location){
            exists = true;
        }

    });

    if(exists){
   
        Swal.fire({

    icon:'error',

    title:'Oops...',

    text:'Location already added',

    confirmButtonColor:'#ff2e88'

});
        return;
    }

    let tag = `
        <div class="location-tag"
             data-location="${location}">

            <span>${location}</span>

            <i class="fa-solid fa-xmark remove-location"></i>

            <input type="hidden"
                   name="locations[]"
                   value="${location}">

        </div>
    `;

    $("#selectedLocations").append(tag);

    updateLocationCount();


});

// REMOVE LOCATION
$(document).on("click",".remove-location",function(){

    $(this).closest(".location-tag").remove();

    updateLocationCount();
  

});

// UPDATE COUNT
function updateLocationCount(){

    let count = $(".location-tag").length;

    $(".location-count").text(count + " Added");

}

// ===============================
// KEYWORD PRICE
// ===============================

const keywordPrices = {};

$('#keywordSelect option').each(function(){

    let keyword = $(this).val();

    let price = $(this).data('price');

    if(keyword){

        keywordPrices[keyword] = parseInt(price);

    }

});


// ===============================
// SERVICE PRICE
// ===============================

const servicePrices = {
    "Oral":0,
    "Anal":0,
    "BDSM":0,
    "Girlfriend Experience":0,
    "Erotic Massage":0,
    "Tantric Massage":0,
    "Fetish":0,
    "French Kiss":0,
    "Role Play":0,
    "Threesome":0
};

// ===============================
// PLACE PRICE
// ===============================

const placePrices = {
    "At Home":0,
    "Events and Parties":0,
    "Hotel / Motel":0,
    "Clubs":0,
    "Outcall":0
};

// ===============================
// CALCULATE TOTAL
// ===============================

function calculateTotal(){

    let total = 0;

    // KEYWORD
    let keyword = $("#keywordSelect").val();

    if(keyword && keywordPrices[keyword]){
        total += keywordPrices[keyword];
    }


    $("#estimatedTotal").text(total + " Credits");

    $("#totalCreditsInput").val(total);

}
$(document).on(
    "change",
    "#keywordSelect, .service-check, .place-check",
    function(){
        calculateTotal();
    }
);
// ===============================
// SUBMIT POST AJAX
// ===============================

$("#publishAdBtn").click(function(){

    let formData = new FormData();

    // IMAGE
   selectedImages.forEach(function(file){

    formData.append(
        "images[]",
        file
    );

});
   metaKeywords.forEach(function(item){

    formData.append(
        'meta_keywords[]',
        item
    );

});
    // TITLE
    formData.append(
        "title",
        $("#adTitle").val()
    );

    formData.append(
    "category_id",
    $("#category_id").val()
    );
    formData.append(
    "subcategory_id",
    $("#subcategory_id").val()
);
    // DESCRIPTION
    formData.append(
        "description",
        descriptionEditor.getData()
    );
    formData.append(
    "slot_time",
    $("#selectedSlot").val()
);
    // KEYWORD
    formData.append(
        "keyword",
        $("#keywordSelect").val()
    );
formData.append(
    "slot_date",
    $("#selectedSlotDate").val()
);
    // TOTAL CREDITS
    formData.append(
        "credits",
        $("#totalCreditsInput").val()
    );

    formData.append(
        "subscription_id",
        $("#idof").val()
    );


    // ==========================================
// SOCIAL LINKS
// ==========================================
            formData.append(
            "ad_type",
            $("input[name='ad_type']:checked").val()
        );
        $(".social-card").each(function(index){

            let platform = $(this)
                .find(".social-platform")
                .val();

            let link = $(this)
                .find(".social-link")
                .val();

            formData.append(
                `social_links[${index}][platform]`,
                platform
            );

            formData.append(
                `social_links[${index}][link]`,
                link
            );

        });

    // SERVICES
    let services = [];

    $(".service-check:checked").each(function(){

    formData.append(
        "services[]",
        $(this).val()
    );

});

    // ATTENTION
    let attention = [];

    $(".attention-check:checked").each(function(){

    formData.append(
        "attention_to[]",
        $(this).val()
    );

});

    // PLACE
    $(".place-check:checked").each(function(){

    formData.append(
        "places[]",
        $(this).val()
    );

});


    // LOCATIONS
    let locations = [];

    $(".location-tag").each(function(){

    formData.append(
        "locations[]",
        $(this).data("location")
    );

});



    formData.append(
        "_token",
        $('meta[name="csrf-token"]').attr("content")
    );

        formData.append(
        'phone_number',
        $("#phone_number").val()
    );

        formData.append(
            'whatsapp_number',
            $("#whatsapp_number").val()
        );
    // AJAX
    $.ajax({

        url:"/submit-ad",

        type:"POST",

        data:formData,

        processData:false,

        contentType:false,

        beforeSend:function(){

            $("#publishAdBtn")
            .html("Publishing...")
            .prop("disabled", true);

        },

        success:function(res){

            // SUCCESS ALERT
            if(res.status){

        Swal.fire({

            icon:'success',

            title:'Success',

            text:res.message,

            confirmButtonColor:'#ff2e88'

        });

        $("#publishAdBtn")
        .html("Publish Ad")
        .prop("disabled", false);

        fetchAds();

        $("#addPostModal").modal("hide");

    }else{

        Swal.fire({

            icon:'error',

            title:'Oops...',

            text:res.message,

            confirmButtonColor:'#ff2e88'

        });

        $("#publishAdBtn")
        .html("Publish Ad")
        .prop("disabled", false);

    }

        },

        error:function(xhr){

    console.log(xhr);

    let errorMessage = 'Something went wrong';

    // VALIDATION ERRORS
    if(xhr.responseJSON){

        // SINGLE MESSAGE
        if(xhr.responseJSON.message){

            errorMessage = xhr.responseJSON.message;

        }

        // ALL FIELD ERRORS
        if(xhr.responseJSON.errors){

            errorMessage = Object.values(
                xhr.responseJSON.errors
            )
            .map(err => err[0])
            .join('\n');

        }

    }

    Swal.fire({

        icon:'error',

        title:'Oops...',

        text:errorMessage,

        confirmButtonColor:'#ff2e88'

    });

    $("#publishAdBtn")
    .html("Publish Ad")
    .prop("disabled", false);

}

    });

});
function fetchAds(){

    $.ajax({

        url:'/my-ads',
        type:'GET',

        success:function(res){

            if(res.status){

                let html = '';

                res.data.forEach(function(ad){
                    let badgeClass = '';

                if (ad.status === 'Active') {
                    badgeClass = 'bg-success';
                }
                else if (ad.status === 'Blocked') {
                    badgeClass = 'bg-danger';
                }
                else if (ad.status === 'Pending') {
                    badgeClass = 'bg-warning text-dark';
                }
                else {
                    badgeClass = 'bg-secondary';
                }
                    // FIRST IMAGE
                    let firstImage =
                    ad.images && ad.images.length > 0
                    ? '/uploads/ads/' + ad.images[0]
                    : 'https://placehold.co/600x400';

                    html += `
                    
                    <div class="swiper-slide">

                        <div class="ad-slide-card openAdModal"

                            data-id="${ad.id}"
                            data-pck="${ad.pck}"     

                            data-bs-toggle="modal"

                            data-bs-target="#adDetailsModal">

                            <img src="${firstImage}"
                                 class="img-fluid rounded-top-4 ad-image">

                            <div class="p-3">

                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">

                                    <p class="mb-0 ad-card-title" style="font-size:13px;">
                                        ${ad.title}
                                    </p>

                                    <span class="badge bg-success rounded-pill ${badgeClass}">
                                        ${ad.status}
                                    </span>

                                </div>

                                <small class=" d-block" style="color:#ff2e88;">
                                    ${ad.keyword ?? 'No Keyword'}
                                </small>

                            </div>

                        </div>

                    </div>
                    `;
                });

                $(".adSwiper .swiper-wrapper").html(html);

                swiper.update();

            }

        }

    });

}

fetchAds();
function parseJsonData(data){

    if(!data) return [];

    try{

        // FIRST PARSE
        let parsed = typeof data === "string"
            ? JSON.parse(data)
            : data;

        // DOUBLE ENCODED JSON FIX
        if(typeof parsed === "string"){

            parsed = JSON.parse(parsed);

        }

        return Array.isArray(parsed)
            ? parsed
            : [];

    }catch(e){

        return [];

    }

}

$(document).on('click', '.openAdModal', function(){

    let data_id = $(this).data("id");
    $('#adId').val(data_id)
    let data_pck = $(this).data("pck");
    $('#pck').val(data_pck)


    $.ajax({

        url:'/singleAds',

        type:'GET',

        data:{
            single_ads:data_id
        },

        success:function(res){

            if(res.status){

                let ad = res.data;

                // =========================
                // ALL JSON DATA
                // =========================

                let images = parseJsonData(
                    ad.images
                );

                let meta_keywords = parseJsonData(
                    ad.meta_keywords
                );

                let attention = parseJsonData(
                    ad.attention_to
                );

                let places = parseJsonData(
                    ad.places
                );

                let locations = parseJsonData(
                    ad.locations
                );

                // =========================
                // FIRST IMAGE
                // =========================

                let firstImage = images.length > 0
                    ? '/uploads/ads/' + images[0]
                    : 'https://placehold.co/600x400';

                // =========================
                // MAIN DETAILS
                // =========================

                $("#adModalTitle").text(
                    ad.title ?? ''
                );

                $("#adModalImage").attr(
                    "src",
                    firstImage
                );

                $("#adModalCategory").text(
                    ad.keyword ?? 'No Keyword'
                );

                $("#adModalDays").text(
                    ad.status ?? ''
                );

                $("#ViewadDescription").html(
                    ad.description ?? ''
                );

                $("#adWhatsappNumber").text(
                    ad.whatsapp_number ?? '-'
                );

                $("#adPhoneNumber").text(
                    ad.phone_number ?? '-'
                );
                // =========================
// ANALYTICS
// =========================

                $("#adInteractions").text(
                    res.analytics.interactions ?? 0
                );

                $("#adConnections").text(
                    res.analytics.connections ?? 0
                );

                $("#adWhatsapp").text(
                    res.analytics.whatsapp ?? 0
                );

                $("#adCalls").text(
                    res.analytics.calls ?? 0
                );
                // =========================
                // SERVICES
                // =========================

                let servicesHtml = '';

                meta_keywords.forEach(function(item){

                    servicesHtml += `
                        <span class="btn small_bedges m-1">
                            ${item}
                        </span>
                    `;

                });

                $("#servicesContainer").html(
                    servicesHtml
                );


                // =========================
// SLOT STATUS
// =========================

let scheduledHtml = '';

if(res.slot){

    let now = new Date();

    let endTime = new Date(res.slot.end_time);

    let isExpired = now > endTime;

    scheduledHtml = `
        <div class="alert ${isExpired ? 'alert-danger' : 'alert-success'}">

            <strong>Scheduled:</strong>
            ${res.slot.slot_date}

            <br>

            <strong>Time:</strong>
            ${res.slot.slot_time}

            <br>

            <strong>Status:</strong>

            ${
                isExpired
                ? '<span class="text-danger">Expired</span>'
                : '<span class="text-success">Running</span>'
            }

        </div>
    `;

}else{

    scheduledHtml = `
        <div class="alert alert-secondary">
            No Scheduled Slot
        </div>
    `;
}

$(".scheduled").html(scheduledHtml);
                // =========================
                // ATTENTION
                // =========================

                let attentionHtml = '';

                attention.forEach(function(item){

                    attentionHtml += `
                        <span class="btn small_bedges m-1">
                            ${item}
                        </span>
                    `;

                });

                $("#attentionContainer").html(
                    attentionHtml
                );

                // =========================
                // PLACES
                // =========================

                let placesHtml = '';

                places.forEach(function(item){

                    placesHtml += `
                        <span class="btn small_bedges m-1">
                            ${item}
                        </span>
                    `;

                });

                $("#placesContainer").html(
                    placesHtml
                );

                // =========================
                // LOCATIONS
                // =========================

                let locationsHtml = '';

                locations.forEach(function(item){

                    locationsHtml += `
                        <span class="btn small_bedges m-1">
                            ${item}
                        </span>
                    `;

                });

                $("#locationsContainer").html(
                    locationsHtml
                );

                // =========================
                // IMAGE GALLERY
                // =========================

                let galleryHtml = '';

                images.forEach(function(img){

                    let fullImg =
                        '/uploads/ads/' + img;

                    galleryHtml += `

                        <img src="${fullImg}"
                             class="gallery-thumb"
                             onclick="changeMainImage('${fullImg}')">

                    `;

                });

                $("#galleryContainer").html(
                    galleryHtml
                );

            }

        }

    });

});

function changeMainImage(img){

    $("#adModalImage").attr("src", img);

}

$(document).on('click', '.delete_ad', function(e){

    e.stopPropagation();

    let id = $('#adId').val();

    Swal.fire({

        title: 'Are you sure?',

        text: "This advertisement will be deleted permanently.",

        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',

        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Yes, Delete',

        cancelButtonText: 'Cancel'

    }).then((result) => {

        if(result.isConfirmed){

            $.ajax({

                url:'/delete-ad/' + id,

                type:'DELETE',

                data:{
                    _token:$(
                        'meta[name="csrf-token"]'
                    ).attr('content')
                },

                beforeSend:function(){

                    Swal.fire({

                        title:'Deleting...',

                        text:'Please wait',

                        allowOutsideClick:false,

                        didOpen: () => {
                            Swal.showLoading();
                        }

                    });

                },

                success:function(res){

                    if(res.status){

                        Swal.fire({

                            icon:'success',

                            title:'Deleted',

                            text:res.message,

                            timer:2000,

                            showConfirmButton:false

                        });

                        fetchAds();

                    }else{

                        Swal.fire({

                            icon:'error',

                            title:'Failed',

                            text:res.message

                        });

                    }

                },

                error:function(){

                    Swal.fire({

                        icon:'error',

                        title:'Error',

                        text:'Something went wrong'

                    });

                }

            });

        }

    });

});
// ======================================
// EDIT AD CLICK
// ======================================
let editSelectedImages = [];
let removedOldImages = [];
$(document).on('click', '.edits_ad', function () {

    let adId = $('#pck').val();
    window.location.href='/dashboard/edit-ad/'+adId;


});



$(document).on('click', '.removeOldEditImage', function () {

    let box = $(this).closest('.preview-box');

    let imageName = box.data('name');

    // mark for deletion
    removedOldImages.push(imageName);

    // remove from UI
    box.remove();

    // remove from array
    editSelectedImages = editSelectedImages.filter(item => item.name !== imageName);
});
$('#editHiddenImageInput').on('change', function(e){

    let files = Array.from(e.target.files);

    files.forEach(function(file){

        let id = crypto.randomUUID();

        newImages.push(file);

        editSelectedImages.push({
            id: id,
            file: file,
            type: 'new'
        });

        let reader = new FileReader();

        reader.onload = function(event){

            $('#editImageUploadWrapper').append(`
                <div class="preview-box position-relative new-image-box" data-id="${id}">

                    <img src="${event.target.result}" class="preview-img">

                    <div class="preview-remove removeNewEditImage">
                        <i class="fa-solid fa-xmark"></i>
                    </div>

                </div>
            `);

        };

        reader.readAsDataURL(file);

    });

    $(this).val('');
});
$('#editAddImageBtn').click(function(){

    $('#editHiddenImageInput').click();

});
$(document).on('click', '.removeNewEditImage', function () {

    let box = $(this).closest('.preview-box');

    let id = box.data('id');

    newImages = newImages.filter(f => f.id !== id);

    editSelectedImages = editSelectedImages.filter(item => item.id !== id);

    box.remove();
});
// =====================================
// EDIT STATE CHANGE
// =====================================

$('#edit_stateSelect').change(function () {

    let stateId = $(this).val();

    $.get('/get-cities/' + stateId, function (res) {

        let options =
            '<option value="">Choose City</option>';

        res.data.forEach(function (city) {

            options += `
                <option value="${city.name}">
                    ${city.name}
                </option>
            `;
        });

        $('#edit_citySelect').html(options);

    });

});

let editMetaKeywords = [];

$('#editMetaKeywordInput').on('keyup', function(e){

    if(e.key === ','){

        let value = $(this).val()
            .replace(',', '')
            .trim();

        if(value !== ''){

            editMetaKeywords.push(value);

            renderEditMetaKeywords();

        }

        $(this).val('');
    }

});

function renderEditMetaKeywords(){

    let html = '';

    editMetaKeywords.forEach((item,index)=>{

        html += `
        <span class="badge bg-dark p-2">

            ${item}

            <span onclick="removeEditMetaKeyword(${index})"
                  style="cursor:pointer;margin-left:5px;">

                ×

            </span>

        </span>
        `;
    });

    $('#editMetaKeywordWrapper').html(html);

}

function removeEditMetaKeyword(index){

    editMetaKeywords.splice(index,1);

    renderEditMetaKeywords();

}

// =====================================
// ADD EDIT LOCATION
// =====================================

$(document).on(
    "click",
    ".add-edit-location-btn",
    function(){

        let state =
            $("#edit_stateSelect").val();

        let city =
            $("#edit_citySelect").val();

        if(state == '' || city == ''){

            Swal.fire({

        icon:'error',

        title:'Error',

        text:'Please select state and city ',

        confirmButtonColor:'#ff2e88'

    });

            return;

        }

        let location =
            city + ", " + state;

        let exists = false;

        $("#editSelectedLocations .location-tag")
        .each(function(){

            if(
                $(this).attr("data-location")
                == location
            ){

                exists = true;

            }

        });

        if(exists){

          

            Swal.fire({

        icon:'error',

        title:'Error',

        text:'Location already added ',

        confirmButtonColor:'#ff2e88'

    });
            return;

        }

        $("#editSelectedLocations").append(`

            <div class="location-tag"
                 data-location="${location}">

                <span>
                    ${location}
                </span>

                <i class="fa-solid fa-xmark remove-edit-location"></i>

            </div>

        `);

        updateEditLocationCount();

    }
);

// =====================================
// REMOVE EDIT LOCATION
// =====================================

$(document).on(
    "click",
    ".remove-edit-location",
    function(){

        $(this)
        .closest(".location-tag")
        .remove();

        updateEditLocationCount();

    }
);

// =====================================
// UPDATE LOCATION COUNT
// =====================================

function updateEditLocationCount(){

    let total =
        $("#editSelectedLocations .location-tag")
        .length;

    $(".edit-location-count").text(
        total + " Added"
    );

}

// ======================================
// EDIT IMAGE PREVIEW
// ======================================

$("#edit_postImage").change(function(e){

    $("#editPreviewContainer").html('');

    let files = e.target.files;

    Array.from(files).forEach(function(file){

        let url = URL.createObjectURL(file);

        $("#editPreviewContainer").append(`

            <div class="preview-box">

                <img src="${url}"
                     class="preview-img">

            </div>

        `);

    });

});

// ======================================
// UPDATE AD AJAX
// ======================================

$("#deleteProfileBtn").click(function(){

    Swal.fire({

        title: "Are you sure?",

        text: "Your account will be deleted permanently.",

        icon: "warning",

        showCancelButton: true,

        confirmButtonColor: "#ff2e88",

        cancelButtonColor: "#6c757d",

        confirmButtonText: "Yes, Delete"

    }).then((result) => {

        if(result.isConfirmed){

            $.ajax({

                url:'/delete-profile',

                type:'DELETE',

                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                success:function(res){

                    if(res.status){

                        Swal.fire({

                            icon:'success',

                            title:'Deleted',

                            text:res.message

                        });

                        setTimeout(function(){

                            window.location.href = "/";

                        },1500);

                    }

                }

            });

        }

    });

});
$("#slotDate").change(function(){

    loadSlots();

});
$(document).on('click', '.keyword-card', function(){

    $('.keyword-card').removeClass('active');

    $(this).addClass('active');

    let keyword = $(this).data('keyword');

    let idof = $(this).data('idof');

    $('#idof').val(idof);

    $('#keywordSelect')
        .val(keyword)
        .trigger('change');

    // SHOW SLOT SECTION
    $("#slotSection").slideDown();

    // LOAD SLOTS
    loadSlots();

});

$(document).ready(function(){

    let today = new Date()
        .toISOString()
        .split('T')[0];

    $("#slotDate").val(today);

    loadSlots();

});


$("#category_id").change(function(){

    let categoryId = $(this).val();

    $("#subcategory_id").html(`
        <option>Loading...</option>
    `);

    $.ajax({

        url:'/get-subcategories/' + categoryId,

        type:'GET',

        success:function(res){

            let html = `
                <option value="">
                    Choose Sub Category
                </option>
            `;

            res.subcategories.forEach(function(item){

                html += `
                    <option value="${item.id}">
                        ${item.name}
                    </option>
                `;

            });

            $("#subcategory_id").html(html);

        }

    });

});

let verifiedPhone = false;

/* OPEN MODAL */


$(document).on('click', '#changePhoneBtn', function(e){

    e.preventDefault();

    $("#changePhoneModal").modal('show');

});

/* SEND OTP */
$(document).on('click', '#sendOtpBtn', function(){

    let phone = $("#newPhoneNumber").val();

    if(phone == ''){

        Swal.fire({
            icon:'error',
            title:'Phone Required'
        });

        return;
    }

    $.ajax({

        url:'/send-phone-otp',

        type:'POST',

        data:{
            phone:phone,
            _token:$('meta[name="csrf-token"]').attr('content')
        },

        success:function(res){

            if(res.status){

                Swal.fire({
                    icon:'success',
                    title:'OTP Sent Successfully'
                });

                $("#otpSection").slideDown();

            }else{

                Swal.fire({
                    icon:'error',
                    title:res.message
                });

            }

        }

    });

});


/* VERIFY OTP */
$(document).on('click', '#verifyOtpBtn', function(){

    let otp = $("#otpInput").val();

    let phone = $("#newPhoneNumber").val();

    $.ajax({

        url:'/verify-phone-otp',

        type:'POST',

        data:{
            otp:otp,
            phone:phone,
            _token:$('meta[name="csrf-token"]').attr('content')
        },

        success:function(res){

            if(res.status){

                verifiedPhone = true;

                $("#phone_number").val(phone);

                Swal.fire({
                    icon:'success',
                    title:'Phone Verified Successfully'
                });

                $("#changePhoneModal").modal('hide');

            }else{

                Swal.fire({
                    icon:'error',
                    title:'Invalid OTP'
                });

            }

        }

    });

});

$(document).on('change', '#edit_category_id', function () {

    let categoryId = $(this).val();

    $('#edit_subcategory_id').html(
        '<option value="">Loading...</option>'
    );

    $.get('/get-subcategories/' + categoryId, function (res) {

        let html =
            '<option value="">Choose Sub Category</option>';

        res.subcategories.forEach(function (item) {

            html += `
                <option value="${item.id}">
                    ${item.name}
                </option>
            `;
        });

        $('#edit_subcategory_id').html(html);

    });

});

$('#edit_countrySelect').change(function () {

    let countryId = $(this).val();

    $.get('/get-states/' + countryId, function (res) {

        let options =
            '<option value="">Choose State</option>';

        res.data.forEach(function (state) {

            options += `
                <option value="${state.id}">
                    ${state.name}
                </option>
            `;
        });

        $('#edit_stateSelect').html(options);

    });

});














/* AD SUBMIT CHECK */
$(document).on('click', '#publishAdBtn', function(e){

    let currentPhone = $("#phone_number").val();
    let originalPhone = `{{ auth()->user()->phone }}`;

    if(currentPhone != originalPhone && !verifiedPhone){

        e.preventDefault();

        Swal.fire({
            icon:'error',
            title:'Please verify new phone number first'
        });

        return false;
    }

});
// ======================================
// FREE / PAID TOGGLE
// ======================================
$("input[name='ad_type']").change(function(){

    let type = $(this).val();

    if(type == "paid"){

        $("#paidKeywordSection").slideDown();

    }else{

        $("#paidKeywordSection").slideUp();

        // RESET KEYWORD
        $("#keywordSelect").val('').trigger('change');

        // RESET PLAN
        $("#idof").val('');

        // RESET SLOT
        $("#selectedSlot").remove();
        $("#selectedSlotDate").remove();

        // HIDE SLOT SECTION
        $("#slotSection").hide();

        // REMOVE ACTIVE
        $(".keyword-card").removeClass('active');
        $(".slot-card").removeClass('active');

        // RESET TOTAL
        $("#estimatedTotal").text('0 Credits');
        $("#totalCreditsInput").val(0);

        // CLEAR SLOT HTML
        $("#slotWrapper").html('');

    }

});
// ==========================================
// SOCIAL MEDIA ICONS
// ==========================================

const socialIcons = {

    Instagram : "fa-brands fa-instagram",

    Telegram : "fa-brands fa-telegram",

    Facebook : "fa-brands fa-facebook-f",

    Twitter : "fa-brands fa-x-twitter",

    YouTube : "fa-brands fa-youtube",

    Snapchat : "fa-brands fa-snapchat",

    Discord : "fa-brands fa-discord",

    WhatsApp : "fa-brands fa-whatsapp",

    Website : "fa-solid fa-globe"

};

// ==========================================
// ADD SOCIAL
// ==========================================

$("#addSocialBtn").click(function(){

    let html = `

    <div class="social-card">

        <div class="row align-items-center g-3">

            <!-- SELECT -->
            <div class="col-md-3">

                <select class="form-select social-platform">

                    <option value="">
                        Select Platform
                    </option>

                    ${Object.keys(socialIcons).map(item => `

                        <option value="${item}">
                            ${item}
                        </option>

                    `).join('')}

                </select>

            </div>

            <!-- ICON -->
            <div class="col-md-1">

                <div class="social-icon">

                    <i class="fa-solid fa-link"></i>

                </div>

            </div>

            <!-- LINK -->
            <div class="col-md-7">

                <input type="text"
                       class="form-control social-link"
                       placeholder="Enter social media link">

            </div>

            <!-- REMOVE -->
            <div class="col-md-1">

                <button type="button"
                        class="remove-social w-100">

                    <i class="fa-solid fa-trash"></i>

                </button>

            </div>

        </div>

    </div>

    `;

    $("#socialLinksWrapper").append(html);

});

// ==========================================
// CHANGE ICON
// ==========================================

$(document).on(
    "change",
    ".social-platform",
    function(){

    let platform = $(this).val();

    let icon =
        socialIcons[platform]
        || "fa-solid fa-link";

    $(this)
    .closest(".social-card")
    .find(".social-icon i")
    .attr("class", icon);

});

// ==========================================
// REMOVE SOCIAL
// ==========================================

$(document).on(
    "click",
    ".remove-social",
    function(){

    $(this)
    .closest(".social-card")
    .remove();

});
function loadSlots(){

    let selectedDate = $("#slotDate").val();

    $.ajax({

        url:'/get-slots',

        type:'GET',

        data:{
            date: selectedDate
        },

        success:function(res){

            let html = '';

            res.slots.forEach(function(slot){

                html += `

<div class="col-md-3">

    <div class="slot-card
        ${slot.is_expired ? 'slot-full' : ''}"

        data-time="${slot.slot}"
        data-date="${selectedDate}">

        <h6>
            ${slot.slot}
        </h6>

        <small class="text-muted">

            ${slot.booked} Booking
        </small>

        ${slot.is_expired
            ?
            `<div class="text-secondary mt-2">
                Time Passed
            </div>`
            :
            slot.is_full
            ?
            `<div class="text-danger mt-2">
                
            </div>`
            :
            `<div class="text-success mt-2">
               
            </div>`
        }

    </div>

</div>

`;

            });

            $("#slotWrapper").html(html);

        }

    });

}
$(document).on(
    'click',
    '.slot-card',
    function(){

        /*
        =====================================
        FULL OR EXPIRED SLOT
        =====================================
        */

        if(
            $(this).hasClass('slot-full')
        ){

            return;

        }

        /*
        =====================================
        ACTIVE SLOT
        =====================================
        */

        $('.slot-card').removeClass('active');

        $(this).addClass('active');

        let time = $(this).data('time');

        let date = $(this).data('date');

        $("#selectedSlot").remove();

        $("#selectedSlotDate").remove();

        $("body").append(`

            <input type="hidden"
                   id="selectedSlot"
                   value="${time}">

        `);

        $("body").append(`

            <input type="hidden"
                   id="selectedSlotDate"
                   value="${date}">

        `);

});

// html += `

// <div class="col-md-3">

//     <div class="slot-card
//         ${slot.is_full || slot.is_expired ? 'slot-full' : ''}"

//         data-time="${slot.slot}"
//         data-date="${selectedDate}">

//         <h6>
//             ${slot.slot}
//         </h6>

//         <small class="text-muted">

//             ${slot.booked} Booking
//         </small>

//         ${slot.is_expired
//             ?
//             `<div class="text-secondary mt-2">
//                 Time Passed
//             </div>`
//             :
//             slot.is_full
//             ?
//             `<div class="text-danger mt-2">
//                 Slot Full
//             </div>`
//             :
//             `<div class="text-success mt-2">
//                 ${slot.remaining} Left
//             </div>`
//         }

//     </div>

// </div>

// `;