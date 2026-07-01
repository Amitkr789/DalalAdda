// State -> City mapping
const cities = {
 "Andhra Pradesh": [
        "Visakhapatnam",
        "Vijayawada",
        "Guntur",
        "Nellore",
        "Tirupati"
    ],

    "Arunachal Pradesh": [
        "Itanagar",
        "Tawang",
        "Ziro",
        "Pasighat"
    ],

    "Assam": [
        "Guwahati",
        "Dibrugarh",
        "Silchar",
        "Jorhat"
    ],

    "Bihar": [
        "Patna",
        "Gaya",
        "Muzaffarpur",
        "Bhagalpur"
    ],

    "Chhattisgarh": [
        "Raipur",
        "Bilaspur",
        "Durg",
        "Bhilai"
    ],

    "Goa": [
        "Panaji",
        "Margao",
        "Vasco da Gama",
        "Mapusa"
    ],

    "Gujarat": [
        "Ahmedabad",
        "Surat",
        "Vadodara",
        "Rajkot",
        "Bhavnagar"
    ],

    "Haryana": [
        "Gurgaon",
        "Faridabad",
        "Panipat",
        "Karnal"
    ],

    "Himachal Pradesh": [
        "Shimla",
        "Manali",
        "Dharamshala",
        "Solan"
    ],

    "Jharkhand": [
        "Ranchi",
        "Jamshedpur",
        "Dhanbad",
        "Bokaro"
    ],

    "Karnataka": [
        "Bangalore",
        "Mysore",
        "Mangalore",
        "Hubli",
        "Belgaum"
    ],

    "Kerala": [
        "Kochi",
        "Thiruvananthapuram",
        "Kozhikode",
        "Thrissur"
    ],

    "Madhya Pradesh": [
        "Bhopal",
        "Indore",
        "Gwalior",
        "Jabalpur",
        "Ujjain"
    ],

    "Maharashtra": [
        "Mumbai",
        "Pune",
        "Nagpur",
        "Nashik",
        "Thane",
        "Aurangabad"
    ],

    "Manipur": [
        "Imphal",
        "Bishnupur",
        "Churachandpur"
    ],

    "Meghalaya": [
        "Shillong",
        "Tura",
        "Jowai"
    ],

    "Mizoram": [
        "Aizawl",
        "Lunglei",
        "Champhai"
    ],

    "Nagaland": [
        "Kohima",
        "Dimapur",
        "Mokokchung"
    ],

    "Odisha": [
        "Bhubaneswar",
        "Cuttack",
        "Puri",
        "Rourkela"
    ],

    "Punjab": [
        "Ludhiana",
        "Amritsar",
        "Jalandhar",
        "Patiala"
    ],

    "Rajasthan": [
        "Jaipur",
        "Jodhpur",
        "Udaipur",
        "Kota",
        "Ajmer"
    ],

    "Sikkim": [
        "Gangtok",
        "Namchi",
        "Geyzing"
    ],

    "Tamil Nadu": [
        "Chennai",
        "Coimbatore",
        "Madurai",
        "Salem",
        "Trichy"
    ],

    "Telangana": [
        "Hyderabad",
        "Warangal",
        "Nizamabad",
        "Karimnagar"
    ],

    "Tripura": [
        "Agartala",
        "Udaipur",
        "Dharmanagar"
    ],

    "Uttar Pradesh": [
        "Lucknow",
        "Kanpur",
        "Varanasi",
        "Prayagraj",
        "Agra",
        "Noida",
        "Ghaziabad"
    ],

    "Uttarakhand": [
        "Dehradun",
        "Haridwar",
        "Nainital",
        "Haldwani"
    ],

    "West Bengal": [
        "Kolkata",
        "Siliguri",
        "Durgapur",
        "Howrah",
        "Asansol"
    ],

    "Delhi": [
        "New Delhi",
        "Dwarka",
        "Rohini",
        "Saket",
        "Karol Bagh"
    ],

    // UNION TERRITORIES

    "Andaman and Nicobar Islands": [
        "Port Blair"
    ],

    "Chandigarh": [
        "Chandigarh"
    ],

    "Dadra and Nagar Haveli and Daman and Diu": [
        "Daman",
        "Diu",
        "Silvassa"
    ],

    "Jammu and Kashmir": [
        "Srinagar",
        "Jammu",
        "Anantnag"
    ],

    "Ladakh": [
        "Leh",
        "Kargil"
    ],

    "Lakshadweep": [
        "Kavaratti"
    ],

    "Puducherry": [
        "Puducherry",
        "Karaikal"
    ]
};

document.getElementById("state").addEventListener("change", function () {
  let state = this.value;
  let citySelect = document.getElementById("city");

  citySelect.innerHTML = "<option>Select City</option>";

  if (cities[state]) {
    cities[state].forEach(city => {
      let option = document.createElement("option");
      option.text = city;
      citySelect.add(option);
    });
  }
});
$(document).ready(function(){
	$('.btn-connect').click(function(){
		window.location='profile.html';
	})
})
// ------------Registration steps 

let currentStep = 0;
const steps = $(".step");

function showStep(index){

    steps.removeClass("active");
    steps.eq(index).addClass("active");

    let progress = ((index + 1) / steps.length) * 100;
    $(".progress-bar").css("width", progress + "%");

    if(index === 0){
        $(".prev-btn").hide();
    } else {
        $(".prev-btn").show();
    }

    if(index === steps.length - 1){
        $(".next-btn").text("Create Account");
    } else {
        $(".next-btn").text("Next Step");
    }

}

$(".next-btn").click(function(){

    if(currentStep < steps.length - 1){
        currentStep++;
        showStep(currentStep);
    } else {
        alert("Registration Completed");
        window.location='dashboard.html';
    }

});

$(".prev-btn").click(function(){

    if(currentStep > 0){
        currentStep--;
        showStep(currentStep);
    }

});

/* CATEGORY ACTIVE */
$(".category-box").click(function(){

    $(".category-box").removeClass("active");
    $(this).addClass("active");

});
$("#searchForm").submit(function(e){

    e.preventDefault();

    let params = [];

    // STATE
    let state = $("#state").val();
    if(state){
        params.push("state=" + encodeURIComponent(state));
    }

    // CITY
    let city = $("#city").val();
    if(city){
        params.push("city=" + encodeURIComponent(city));
    }

    let category_id = $("#category_id").val();
    if(category_id){
        params.push("category=" + encodeURIComponent(category_id));
    }

    

    // SERVICES
    let services = [];
    $(".service-check:checked").each(function(){
        services.push($(this).val());
    });

    if(services.length > 0){
        params.push("services=" + encodeURIComponent(services.join(',')));
    }

    // ATTENTION TO
    let attention = [];
    $("#attention1:checked, #attention2:checked, #attention3:checked, #attention4:checked").each(function(){
        attention.push($(this).val());
    });

    if(attention.length > 0){
        params.push("attention_to=" + encodeURIComponent(attention.join(',')));
    }

    // HAIR
    let hair = [];
    $("#hair1:checked, #hair2:checked, #hair3:checked").each(function(){
        hair.push($(this).val());
    });

    if(hair.length > 0){
        params.push("hair=" + encodeURIComponent(hair.join(',')));
    }

    // BODY TYPE
    let body = [];
    $("#body1:checked, #body2:checked, #body3:checked, #body4:checked").each(function(){
        body.push($(this).val());
    });

    if(body.length > 0){
        params.push("body_type=" + encodeURIComponent(body.join(',')));
    }

    // PLACE OF SERVICE
    let places = [];
    $("#place1:checked, #place2:checked, #place3:checked, #place4:checked").each(function(){
        places.push($(this).val());
    });

    if(places.length > 0){
        params.push("places=" + encodeURIComponent(places.join(',')));
    }

    // SEO FRIENDLY URL
    let finalUrl = "/search?" + params.join("&");

    window.location.href = finalUrl;

});

