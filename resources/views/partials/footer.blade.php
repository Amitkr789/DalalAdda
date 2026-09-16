<!-- ======================= -->
<!-- FOOTER -->
<!-- ======================= -->



<!-- MODAL -->
<div class="modal fade" id="searchModal">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content p-4 search-modal-content">

      <div class="modal-header border-0 pb-0">
        <div>
          <h4 class="modal-title mb-1">Advance Search</h4>
          <p class="modal-subtitle mb-0">Select location and category, get accurate results instantly</p>
        </div>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body pt-3">

        <form id="searchForm">

          <!-- LOCATION GROUP -->
          <div class="search-group-label">
            <i class="fa-solid fa-location-dot"></i> Location
          </div>

          <div class="row g-3 mb-4">

            <div class="col-md-4">
              <label class="form-label">Country</label>
              <select id="countrySelect2" class="form-select select2-field" data-placeholder="Choose Country">
                  <option value=""></option>
                  @foreach($countries as $country)
                    <option value="{{ $country->id }}" data-slug="{{ $country->slug }}">{{ $country->name }}</option>
                  @endforeach
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label">
                State
                <span class="field-loader" id="stateLoader"><i class="fa-solid fa-spinner fa-spin"></i></span>
              </label>
              <select id="stateSelect2" class="form-select select2-field" data-placeholder="Choose State" disabled>
                  <option value=""></option>
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label">
                City
                <span class="field-loader" id="cityLoader"><i class="fa-solid fa-spinner fa-spin"></i></span>
              </label>
              <select id="citySelect2" class="form-select select2-field" data-placeholder="Choose City" disabled>
                  <option value=""></option>
              </select>
            </div>

          </div>

          <!-- CATEGORY GROUP -->
          <div class="search-group-label">
            <i class="fa-solid fa-layer-group"></i> Category
          </div>

          <div class="row g-3">

            <div class="col-md-6">
              <label class="form-label">Category</label>
              <select id="category_id2" class="form-select select2-field" data-placeholder="Choose Category">
                  <option value=""></option>
                  @foreach($categories as $item)
                    <option value="{{ $item->id }}" data-slug="{{ $item->slug }}">{{ $item->name }}</option>
                  @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">
                Sub Category
                <span class="field-loader" id="subcatLoader"><i class="fa-solid fa-spinner fa-spin"></i></span>
              </label>
              <select id="subcategory_id2" class="form-select select2-field" data-placeholder="Choose Sub Category" disabled>
                  <option value=""></option>
              </select>
            </div>

          </div>

        </form>

      </div>

      <div class="modal-footer border-0 pt-0">
        <button type="button" id="resetSearchBtn" class="btn-reset-search">
          <i class="fa-solid fa-rotate-left"></i> Reset
        </button>
        <button class="btn-pink flex-grow-1" type="submit" form="searchForm">
          <i class="fa-solid fa-magnifying-glass"></i> Search Now
        </button>
      </div>

    </div>
  </div>
</div>
<!-- ======================= -->
<!-- FOOTER -->
<!-- ======================= -->


    <style>
        /* ===== SELECT2 THEME MATCH ===== */
.select2-container--default .select2-selection--single{
    height:52px;
    border-radius:14px;
    border:1px solid #eee;
    background:#fafafa;
    display:flex;
    align-items:center;
    padding:0 16px;
}

.select2-container--default .select2-selection--single .select2-selection__rendered{
    line-height:52px;
    padding-left:0;
    color:#333;
    font-size:14px;
}

.select2-container--default .select2-selection--single .select2-selection__arrow{
    height:50px;
    right:12px;
}

.select2-container--default.select2-container--focus .select2-selection--single{
    border-color:var(--maincolor);
}

.select2-container--disabled .select2-selection--single{
    background:#f2f2f2;
    opacity:0.6;
    cursor:not-allowed;
}

.select2-dropdown{
    border-radius:14px;
    border:1px solid var(--maincolor);
    overflow:hidden;
    box-shadow:0 10px 30px rgba(255,46,136,0.15);
}

.select2-search--dropdown .select2-search__field{
    border-radius:10px;
    border:1px solid #eee;
    padding:8px 12px;
    outline:none;
}

.select2-results__option--highlighted[aria-selected]{
    background:var(--maincolor) !important;
    color:#fff !important;
}

.select2-selection__clear{
    color:var(--maincolor) !important;
    font-weight:700;
}

/* ===== MODAL EXTRAS ===== */
.modal-subtitle{
    font-size:13px;
    color:#888;
}

.search-group-label{
    font-size:13px;
    font-weight:700;
    color:var(--maincolor);
    text-transform:uppercase;
    letter-spacing:0.5px;
    margin-bottom:12px;
    display:flex;
    align-items:center;
    gap:8px;
}

.field-loader{
    display:none;
    color:var(--maincolor);
    margin-left:6px;
    font-size:12px;
}

.btn-reset-search{
    background:#fff0f7;
    color:var(--maincolor);
    border:none;
    border-radius:50px;
    padding:12px 20px;
    font-weight:600;
    display:flex;
    align-items:center;
    gap:8px;
}

.btn-reset-search:hover{
    background:#ffe0ec;
}

.btn-pink{
    background:var(--maincolor);
    color:#fff;
    border:none;
    border-radius:50px;
    padding:12px 24px;
    font-weight:600;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
}

.btn-pink:hover{
    background:#e0186f;
    color:#fff;
}
        {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: #4a4a4a;
            background-color: #ffffff;
            font-size: 11.5pt;
            line-height: 1.6;
            padding: 20px 10px;
        }

        .site-footer-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .header-title {
            font-weight: bold;
            color: #2c2c2c;
            margin-bottom: 15px;
            font-size: 10pt;
        }
        .paragraph-text {
            color: #555555;
            margin-bottom: 18px;
            font-size: 8pt;
            text-align: justify;
        }
        .divider {
            border-top: 1px solid #e0e0e0;
            margin: 25px 0;
        }

    </style>


    <div class="divider"></div>

    <!-- Main Wrapper Start -->
    <div class="site-footer-container">

        <div class="header-title">Dalal Adda: India's No.1 Classified Marketplace. Is Here to Make You the King of the Local Market? </div>

        <div class="paragraph-text">
            In today's digital era, every business needs an online identity to thrive. If you want to reach the right customers with your products or services without spending a fortune, <a href="https://dalaladda.com"><strong>Dalal Adda</strong></a> is the ultimate platform for you. Dalal Adda is a rapidly growing classified marketplace that is firmly on track to become India's number 1 platform for classified listings.
        </div>

        <div class="paragraph-text">
            Whether it is real estate, automobiles, electronics, local services, <a href="https://dalaladda.com/ads/personal"><strong>personals</strong></a> or jobs, you can effortlessly list your advertisements here under any category. It is the most direct and effective way to connect with genuine local buyers and a highly targeted audience.
            </div>


        <div class="header-title">Post Your Ad for Free and Instantly Expand Your Business Reach</div>

        <div class="paragraph-text">
            Bringing your business online on Dalal Adda won't cost you a single penny. You can post your advertisements absolutely FREE of charge.
        <ul>
        <li><strong>Simple Process:</strong> Just create your account, fill in your product or service details, upload high-quality photos, and your ad goes live instantly.</li>
        <li><strong>Direct Connection:</strong> Even with a free listing, you will start receiving genuine inquiries and calls from local buyers.</li>
        <li><strong>Zero Hidden Charges:</strong> Without any hidden costs, you can promote your brand to thousands of potential customers across India or within your specific local area.</li>
        </ul>
        </div>

        <div class="header-title">The 3-Hour Booster Dose: Rank Your Business at the Top Instantly</div>
        <div class="paragraph-text">
            If you feel the market competition is intense and you need to outshine rival sellers, <a href="https://dalaladda.com"><strong>DalalAdda.com</strong></a> brings you an exclusive, high-impact feature—the 3-Hour Booster Dose.
        <ul>
        <strong>What is the Booster Dose?</strong> It is a premium, instant-ranking tool designed to give your advertisement immediate traction. The moment you activate this feature, your ad secures the TOP rank on search results and category pages for the next 3 hours.</ul>
        </div>

    <div class="header-title">Benefits of the Booster Dose:</div>

    <div class="paragraph-text">
    <ul>
        <li>Maximum Visibility: By appearing at the absolute top, your ad becomes the first thing every visiting customer notices.</li>
        <li>Instant Leads: It guarantees a massive influx of clicks, views, and inquiries in a very short window of time.</li>
        <li>Beat the Competition: With just a single click, you can bypass all competitors and dominate the peak position.</li>
    </ul>

    <div class="header-title">Why Dalal Adda is the Ultimate Choice for Your Business</div>

    <div class="paragraph-text">
        Dalal Adda is engineered to be highly user-friendly while maintaining strong search engine optimization (SEO) standards. When you post an ad here, your chances of gaining traction on local search engine result pages (SERPs) increase significantly.        </div>

    <div class="paragraph-text">
        Driven by the vision of becoming <a href="https://dalaladda.com"><strong>World’s number 1 classified marketplace</strong></a>, Dalal Adda provides a powerful platform for small business owners, freelancers, and large-scale service providers alike. So, why wait? Visit Dalal Adda today, <a href="https://dalaladda.com/register"><strong>post your free ad</strong></a>, or apply the 3-Hour Booster Dose to skyrocket your business sales!   </div>

    <div class="header-title">Disclaimer and Terms of Service for DalalAdda.com</div>

    <div class="paragraph-text">
        DalalAdda.com does not interfere between the pleasure seekers and advertisers. By subscribing to and using our classified ads, you accept our Terms and Conditions. The adult classified ads are published by the sole consent of the publishers.</div>

        <div class="paragraph-text">
            The advertisers are completely responsible for the type of content, text, and graphics published in their advertisements on DalalAdda. The published advertisements are not subjected to any kind of prior verification or in-person/manual authentication by DalalAdda. We will not be accountable, under any circumstances, for the reliability, legality, property rights, accuracy, and possible displeasure with the services published by the advertisers.</div>



        <div class="paragraph-text">
            DalalAdda.com is a platform that strictly provides publication and ad search services. It doesn’t intervene, mediate, or broker between the pleasure seekers and service providers in any manner whatsoever. All interactions, transactions, and agreements happen directly between the user and the advertiser at their own discretion.
        </div>

        <div class="divider"></div>






    <div class="container">

        <div class="row g-5">

            <!-- LEFT SIDE -->
            <div class="col-lg-4">

                     <img src="{{ $globalSiteSetting->logo_url ?? asset('img/logoss.png') }}" alt="{{ $globalSiteSetting->site_name }}"
                     class="footer-logo mb-4"
                     style="max-width:190px;">

                <p class="footer-text text-secondary lh-lg">

                    Dalal Adda is a rapidly growing classified marketplace that is firmly on track to become worldwide number 1 platform for classified listings.

                </p>

                <!-- SOCIAL -->
                <div class="social-icons d-flex gap-3 mt-4">

                    <a href="https://www.facebook.com/dalaladdamarketplace"
                       target="_blank"
                       class="social-btn">

                        <i class="fa-brands fa-facebook-f"></i>

                    </a>

                    <a href="https://www.linkedin.com/company/dalal-adda/"
                       target="_blank"
                       class="social-btn">

                        <i class="fa-brands fa-linkedin-in"></i>

                    </a>

                    <a href="https://www.instagram.com/dalal_adda/"
                       class="social-btn">

                        <i class="fa-brands fa-instagram"></i>

                    </a>

                    <a href="https://x.com/Dalal_Adda"
                       class="social-btn">

                        <i class="fa-brands fa-x-twitter"></i>

                    </a>

                </div>

                <!-- DMCA -->
                <div class="mt-4">

                    <a href="https://www.dmca.com/compliance/dalaladda.com"
                       target="_blank">

                        <img src="https://www.dmca.com/img/dmca-compliant-grayscale.png"
                             alt="DMCA"
                             style="max-width:170px;">

                    </a>

                </div>

            </div>

            <!-- DYNAMIC FOOTER -->
            <div class="col-lg-8">

                <div class="row">

                    @foreach($footerSections as $section)

    @if($section->pages->count())

    <div class="col-lg-4">



        <ul>
    <h5 style="font-family: var(--headfont);">{{ $section->name }}</h5>
    <div style="border:2px solid black;width:30px;" class="mt-2"></div>

    @foreach($section->pages as $page)

            <a href="{{ url('/page/'.$page->slug) }}" style="text-decoration: none;" class="text-dark">

                <li class="pt-2" style="list-style:none;text-decoration:none;font-size:13px;">{{ $page->title }}</li>

            </a>

        @endforeach
    </ul>

    </div>

    @endif

@endforeach

                </div>

            </div>

        </div>

        <!-- BOTTOM -->
        <hr class="footer-divider my-5">

        <div class="d-flex flex-column flex-md-row
                    justify-content-between
                    align-items-center">

            <div class="small text-secondary">© 2026 DalalAdda. All Rights Reserved.
            </div>

            <div class="small text-secondary mt-2 mt-md-0"><a href="#"> Dalal Adda Network</a>

            </div>

        </div>

    </div>

</footer>
<script>
$(function(){

    // ===== SELECT2 INIT =====
    $('.select2-field').select2({
        dropdownParent: $('#searchModal'),
        width: '100%',
        allowClear: true,
        placeholder: function(){
            return $(this).data('placeholder');
        }
    });

});

// ===== COUNTRY -> STATE =====
$("#countrySelect2").on('change', function(){

    let countryId = $(this).val();

    // STATE + CITY RESET
    $("#stateSelect2").html('<option value=""></option>').prop('disabled', true).trigger('change');
    $("#citySelect2").html('<option value=""></option>').prop('disabled', true).trigger('change');

    if(!countryId) return;

    $("#stateLoader").show();

    $.ajax({
        url: '/get-states/' + countryId,
        type: 'GET',
        success: function(res){

            let html = '<option value=""></option>';

            res.data.forEach(function(state){
                html += `<option value="${state.id}" data-slug="${state.slug}">${state.name}</option>`;
            });

            $("#stateSelect2").html(html).prop('disabled', false).trigger('change');
        },
        complete: function(){
            $("#stateLoader").hide();
        }
    });

});

// ===== STATE -> CITY =====
$("#stateSelect2").on('change', function(){

    let stateId = $(this).val();

    $("#citySelect2").html('<option value=""></option>').prop('disabled', true).trigger('change');

    if(!stateId) return;

    $("#cityLoader").show();

    $.ajax({
        url: '/get-cities/' + stateId,
        type: 'GET',
        success: function(res){

            let html = '<option value=""></option>';

            res.data.forEach(function(city){
                html += `<option value="${city.id}" data-slug="${city.slug}">${city.name}</option>`;
            });

            $("#citySelect2").html(html).prop('disabled', false).trigger('change');
        },
        complete: function(){
            $("#cityLoader").hide();
        }
    });

});

// ===== CATEGORY -> SUBCATEGORY =====
$("#category_id2").on('change', function(){

    let categoryId = $(this).val();

    $("#subcategory_id2").html('<option value=""></option>').prop('disabled', true).trigger('change');

    if(!categoryId) return;

    $("#subcatLoader").show();

    $.ajax({
        url: '/get-subcategories/' + categoryId,
        type: 'GET',
        success: function(res){

            let html = '<option value=""></option>';

            res.subcategories.forEach(function(item){
                html += `<option value="${item.id}" data-slug="${item.slug}">${item.name}</option>`;
            });

            $("#subcategory_id2").html(html).prop('disabled', false).trigger('change');
        },
        complete: function(){
            $("#subcatLoader").hide();
        }
    });

});

// ===== RESET BUTTON =====
$("#resetSearchBtn").on('click', function(){

    $('.select2-field').val(null).trigger('change');

    $("#stateSelect2, #citySelect2, #subcategory_id2")
        .html('<option value=""></option>')
        .prop('disabled', true)
        .trigger('change');

});

$("#searchForm").submit(function(e){

    e.preventDefault();

    let filters = [];

    /*
    =====================================
    CATEGORY SLUG
    =====================================
    */

    let categorySlug =
        $("#category_id2 option:selected").data('slug');

    if(categorySlug){

        filters.push(categorySlug);

    }

    /*
    =====================================
    SUBCATEGORY SLUG
    =====================================
    */

    let subcategorySlug =
        $("#subcategory_id2 option:selected").data('slug');

    if(subcategorySlug){

        filters.push(subcategorySlug);

    }

    /*
    =====================================
    COUNTRY SLUG
    =====================================
    */

    let countrySlug =
        $("#countrySelect2 option:selected").data('slug');

    if(countrySlug){

        filters.push(countrySlug);

    }

    /*
    =====================================
    STATE SLUG
    =====================================
    */

    let stateSlug =
        $("#stateSelect2 option:selected").data('slug');

    if(stateSlug){

        filters.push(stateSlug);

    }

    /*
    =====================================
    CITY SLUG
    =====================================
    */

    let citySlug =
        $("#citySelect2 option:selected").data('slug');

    if(citySlug){

        filters.push(citySlug);

    }

    /*
    =====================================
    FINAL URL
    =====================================
    */

    let url = "/ads";

    if(filters.length > 0){

        url += "/" + filters.join('/');

    }

    window.location.href = url;

});
/*
=====================================
SLUGIFY
=====================================
*/

function slugify(text){

    return text
        .toString()
        .toLowerCase()
        .trim()
        .replace(/\s+/g, '-')
        .replace(/[^\w\-]+/g, '')
        .replace(/\-\-+/g, '-');

}
</script>
