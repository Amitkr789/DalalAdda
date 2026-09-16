<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Promote Your Ad</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@include('partials.site-theme')

<style>
:root {
    --pink-shadow: rgba(255, 46, 136, 0.2);
    --text-dark: #111827;
    --text-muted: #6b7280;
    --border: #f0f0f0;
    --radius: 20px;
    --radius-sm: 12px;
}

* { box-sizing: border-box; }

body {
    font-family: 'Montserrat', sans-serif;
    background: #fafafa;
    color: var(--text-dark);
    min-height: 100vh;
}
/* ── RUPEE ESTIMATE ROW ── */
.price-rupee-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 8px;
    padding: 10px 14px;
    background: #fff8e1;
    border: 1px solid #e6c200;
    border-radius: 10px;
}
.price-rupee-row .label {
    font-size: 12px;
    font-weight: 600;
    color: #8a6d00;
}
.price-rupee-row .val {
    font-size: 17px;
    font-weight: 800;
    color: #b8860b;
}

/* ── NAVBAR ── */
.top-nav {
    background: white;
    padding: 14px 24px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 16px;
    position: sticky;
    top: 0;
    z-index: 100;
}

.back-circle {
    width: 42px; height: 42px;
    border-radius: 50%;
    background: var(--pink-gradient);
    color: white;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    cursor: pointer;
    text-decoration: none;
    flex-shrink: 0;
    transition: .2s;
}
.back-circle:hover { transform: scale(1.08); color: white; }

.top-nav-title { font-weight: 700; font-size: 18px; font-family: 'Playfair Display', serif; }
.top-nav-sub   { font-size: 12px; color: var(--text-muted); }

/* ── LAYOUT ── */
.page-wrap {
    max-width: 1100px;
    margin: 0 auto;
    padding: 28px 16px 80px;
    display: grid;
    grid-template-columns: 1fr 320px;
    gap: 24px;
    align-items: start;
}

@media (max-width: 900px) {
    .page-wrap { grid-template-columns: 1fr; }
}

/* ── SECTION LABEL ── */
.section-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 14px;
}

/* ── PLAN CARD ── */
.plan-card {
    background: white;
    border: 2px solid var(--border);
    border-radius: var(--radius);
    margin-bottom: 12px;
    cursor: pointer;
    transition: .25s;
    overflow: hidden;
}

.plan-card:hover { border-color: #ffc0da; }
.plan-card.selected { border-color: var(--pink); }

.plan-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 20px;
    gap: 12px;
}

.plan-badge {
    width: 40px; height: 40px;
    border-radius: 12px;
    background: var(--pink-light);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.plan-name  { font-weight: 700; font-size: 15px; }
.plan-short { font-size: 12px; color: var(--text-muted); margin-top: 2px; }

.plan-price-tag {
    font-weight: 700;
    color: var(--pink);
    font-size: 16px;
    white-space: nowrap;
}

.plan-chevron {
    color: var(--text-muted);
    transition: .25s;
    font-size: 16px;
}

.plan-card.selected .plan-chevron { transform: rotate(180deg); color: var(--pink); }

/* ── PLAN BODY (accordion) ── */
.plan-body {
    display: none;
    padding: 0 20px 20px;
    border-top: 1px solid var(--border);
}

.plan-card.selected .plan-body { display: block; }

/* ── STEP BLOCK ── */
.step-block { margin-top: 20px; }
.step-title {
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 12px;
    color: var(--text-dark);
    display: flex;
    align-items: center;
    gap: 8px;
}

.step-num {
    width: 22px; height: 22px;
    border-radius: 50%;
    background: var(--pink-gradient);
    color: white;
    font-size: 11px;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700;
    flex-shrink: 0;
}

/* ── ACTIVE PLAN NOTICE ── */
.active-plan-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    background: #fff7e6;
    border: 1px dashed #ffcc66;
    border-radius: 14px;
    padding: 12px 14px;
    margin-top: 16px;
    font-size: 12px;
    color: #8a5a00;
    line-height: 1.5;
}
.active-plan-note i { font-size: 16px; margin-top: 1px; flex-shrink: 0; }
.active-plan-note b { color: #8a5a00; }

.plan-active-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: #fff7e6;
    color: #b8860b;
    border: 1px solid #ffcc66;
    border-radius: 50px;
    padding: 2px 10px;
    font-size: 10px;
    font-weight: 700;
    margin-top: 6px;
}

/* ── DATE PILLS ── */
.date-scroll {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    padding-bottom: 4px;
    scrollbar-width: none;
}
.date-scroll::-webkit-scrollbar { display: none; }

.date-pill {
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 10px 14px;
    border: 2px solid var(--border);
    border-radius: 14px;
    cursor: pointer;
    transition: .2s;
    background: white;
    min-width: 58px;
}
.date-pill:hover  { border-color: #ffc0da; }
.date-pill.active { border-color: var(--pink); background: var(--pink-light); }
.date-pill .day-name { font-size: 10px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; }
.date-pill .day-num  { font-size: 20px; font-weight: 700; color: var(--text-dark); line-height: 1.1; }
.date-pill .month    { font-size: 10px; color: var(--text-muted); }
.date-pill.active .day-num  { color: var(--pink); }
.date-pill.active .day-name,
.date-pill.active .month    { color: var(--pink); }

.date-pill.locked {
    opacity: .5;
    pointer-events: none;
}

/* ── TIME SESSION ── */
.session-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
}

/* Full Day card spans full width */
.session-card.fullday-card {
    grid-column: 1 / -1;
}

.session-card {
    border: 2px solid var(--border);
    border-radius: 14px;
    padding: 12px 14px;
    cursor: pointer;
    transition: .2s;
    background: white;
    display: flex;
    align-items: center;
    gap: 10px;
}
.session-card:hover  { border-color: #ffc0da; }
.session-card.active { border-color: var(--pink); background: var(--pink-light); }

.session-icon {
    width: 36px; height: 36px;
    border-radius: 10px;
    background: var(--pink-light);
    display: flex; align-items: center; justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
}
.session-card.active .session-icon { background: var(--pink); }

.session-name  { font-size: 13px; font-weight: 700; }
.session-range { font-size: 11px; color: var(--text-muted); }

/* ── TIME SUB SLOTS ── */
.sub-slots {
    display: none;
    margin-top: 12px;
    padding: 14px;
    background: #fafafa;
    border-radius: 14px;
    border: 1px dashed #ffc0da;
}

.sub-slot-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--text-muted);
    margin-bottom: 10px;
}

.sub-slot-wrap {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.sub-slot-btn {
    border: 2px solid var(--border);
    border-radius: 50px;
    padding: 7px 16px;
    font-size: 12px;
    font-weight: 600;
    background: white;
    cursor: pointer;
    transition: .2s;
}
.sub-slot-btn:hover  { border-color: var(--pink); color: var(--pink); }
.sub-slot-btn.active {
    background: var(--pink-gradient);
    border-color: transparent;
    color: white;
}

/* ── DURATION CHIPS ── */
.duration-wrap {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.dur-chip {
    border: 2px solid var(--border);
    border-radius: 50px;
    padding: 8px 18px;
    font-size: 13px;
    font-weight: 600;
    background: white;
    cursor: pointer;
    transition: .2s;
    position: relative;
}
.dur-chip:hover  { border-color: var(--pink); color: var(--pink); }
.dur-chip.active {
    background: var(--pink-gradient);
    border-color: transparent;
    color: white;
    box-shadow: 0 4px 14px var(--pink-shadow);
}

/* Duration jo already committed se kam hai — select nahi ho sakta */
.dur-chip.locked {
    opacity: .4;
    cursor: not-allowed;
    text-decoration: line-through;
}
.dur-chip.locked:hover { border-color: var(--border); color: inherit; }

/* ── BOOST SLIDER ── */
.boost-track {
    display: flex;
    gap: 8px;
    align-items: center;
    margin-top: 8px;
    flex-wrap: wrap;
}

.boost-chip {
    border: 2px solid var(--border);
    border-radius: 50px;
    padding: 7px 16px;
    font-size: 13px;
    font-weight: 700;
    background: white;
    cursor: pointer;
    transition: .2s;
}
.boost-chip:hover  { border-color: var(--pink); color: var(--pink); }
.boost-chip.active {
    background: var(--pink-gradient);
    border-color: transparent;
    color: white;
    box-shadow: 0 4px 14px var(--pink-shadow);
}

/* ── PRICE PANEL ── */
.price-panel {
    background: white;
    border: 2px solid var(--border);
    border-radius: var(--radius);
    padding: 24px;
    position: sticky;
    top: 80px;
}

.price-panel-title {
    font-family: 'Playfair Display', serif;
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 20px;
}

.price-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
    padding: 8px 0;
    border-bottom: 1px solid var(--border);
}
.price-row:last-of-type { border-bottom: none; }
.price-row .label { color: var(--text-muted); }
.price-row .val   { font-weight: 600; }

.price-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 16px;
    padding-top: 16px;
    border-top: 2px solid var(--border);
}
.price-total .label { font-weight: 700; font-size: 15px; }
.price-total .val   { font-size: 24px; font-weight: 700; color: var(--pink); }

.empty-hint {
    text-align: center;
    color: var(--text-muted);
    font-size: 13px;
    padding: 30px 0;
}
.empty-hint i { font-size: 32px; display: block; margin-bottom: 10px; opacity: .4; }

.btn-promote {
    background: var(--pink-gradient);
    color: white;
    border: none;
    border-radius: 50px;
    padding: 14px;
    width: 100%;
    font-weight: 700;
    font-size: 15px;
    margin-top: 18px;
    transition: .25s;
    box-shadow: 0 6px 20px var(--pink-shadow);
}
.btn-promote:hover { transform: translateY(-2px); box-shadow: 0 10px 28px var(--pink-shadow); }
.btn-promote:disabled { opacity: .5; pointer-events: none; }

/* ── WALLET BADGE ── */
.wallet-badge {
    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--pink-light);
    border-radius: 14px;
    padding: 12px 16px;
    margin-bottom: 20px;
    font-size: 13px;
}
.wallet-badge i  { color: var(--pink); font-size: 20px; }
.wallet-badge b  { color: var(--pink); font-size: 16px; }

/* ── PLAN FEATURE LIST ── */
.feature-list {
    list-style: none;
    padding: 0;
    margin: 0 0 4px;
    font-size: 12px;
    color: var(--text-muted);
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}
.feature-list li {
    background: var(--pink-light);
    color: var(--pink);
    border-radius: 50px;
    padding: 4px 10px;
    font-weight: 600;
    font-size: 11px;
}

/* ── AD MINI CARD (navbar) ── */
.ad-mini-card {
    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--pink-light);
    border-radius: 14px;
    padding: 8px 14px 8px 8px;
    max-width: 220px;
    flex-shrink: 0;
}

.ad-mini-img {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    object-fit: cover;
    flex-shrink: 0;
}

.ad-mini-placeholder {
    background: #ffc0da;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--pink);
    font-size: 18px;
}

.ad-mini-title {
    font-size: 12px;
    font-weight: 700;
    color: var(--text-dark);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.ad-mini-pck {
    font-size: 10px;
    color: var(--text-muted);
    font-weight: 600;
    letter-spacing: .5px;
}

@media (max-width: 600px) {
    .ad-mini-card { display: none; }
}

/* ── SCROLLBAR ── */
::-webkit-scrollbar { width: 5px; }
::-webkit-scrollbar-thumb { background: #e0e0e0; border-radius: 10px; }
</style>
</head>
<body>

<!-- NAV -->
<nav class="top-nav">
    <a href="javascript:history.back()" class="back-circle">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div style="flex:1;">
        <div class="top-nav-title">Promote Ad</div>
        <div class="top-nav-sub">Choose a plan to boost your visibility</div>
    </div>
    <!-- AD MINI CARD -->
    <div class="ad-mini-card">
        @if($ad->images && count($ad->images) > 0)
            <img src="/uploads/ads/{{ $ad->images[0] }}" alt="ad" class="ad-mini-img">
        @else
            <div class="ad-mini-img ad-mini-placeholder"><i class="bi bi-image"></i></div>
        @endif
        <div class="ad-mini-info">
            <div class="ad-mini-title">{{ Str::limit($ad->title, 10) }}</div>
            <div class="ad-mini-pck">PCK: {{ $ad->pck }}</div>
        </div>
    </div>
</nav>

<div class="page-wrap">

    <!-- LEFT COLUMN -->
    <div>
        <div class="section-label">Choose a Plan</div>

        <!-- PLANS ARE RENDERED HERE DYNAMICALLY -->
        <div id="plansList">
            <div class="text-center py-5 text-muted">
                <div class="spinner-border spinner-border-sm" role="status"></div>
                <p class="mt-2" style="font-size:13px;">Loading plans...</p>
            </div>
        </div>
    </div>

    <!-- RIGHT COLUMN -->
    <div>
        <div class="section-label">Order Summary</div>

        <!-- WALLET -->
        <div class="wallet-badge">
            <i class="bi bi-wallet2"></i>
            <div>
                <div style="font-size:11px;color:#888;">Wallet Balance</div>
                <b id="walletDisplay">— credits</b>
            </div>
        </div>

        <div class="price-panel">
            <div class="price-panel-title">Price Breakdown</div>

            <div id="summaryEmpty" class="empty-hint">
                <i class="bi bi-receipt"></i>
                Select a plan to see pricing
            </div>

            <div id="summaryRows" style="display:none;">
                <div class="price-row">
                    <span class="label">Plan</span>
                    <span class="val" id="sum-plan">—</span>
                </div>
                <div class="price-row">
                    <span class="label">Date</span>
                    <span class="val" id="sum-date">—</span>
                </div>
                <div class="price-row">
                    <span class="label">Time Slot</span>
                    <span class="val" id="sum-slot">—</span>
                </div>
                <div class="price-row">
                    <span class="label">Duration</span>
                    <span class="val" id="sum-duration">—</span>
                </div>
                <div class="price-row">
                    <span class="label">Boost</span>
                    <span class="val" id="sum-boost">—</span>
                </div>
                <div class="price-total">
                    <span class="label">Total Credits</span>
                    <span class="val" id="sum-total">0</span>
                </div>
                <!-- NEW: RUPEE ESTIMATE -->
<div class="price-rupee-row" id="rupeeRow" style="display:none;">
    <span class="label"><i class="bi bi-currency-rupee"></i> Estimated Price</span>
    <span class="val" id="sum-rupee">₹0</span>
</div>
            </div>

            <button class="btn-promote" id="promoteBtn" disabled>
                <i class="bi bi-rocket-takeoff me-2"></i> Promote Now
            </button>
        </div>
    </div>

</div>

<script>

/* =====================================================
   CONFIG
===================================================== */

const AD_PCK = "{{ $ad->pck }}";
const CREDIT_RATE = {{ $creditRate }}; // ₹ per credit
/* Session selection state */
function toLocalISO(d) {
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
}

const state = {
    planId:       null,
    planKey:      null,
    planCredits:  0,
    planBoost:    0,
    date:         null,
    session:      null,
    slot:         null,
    slotHours:    null,   // ← hours of selected sub-slot
    durationDays: null,
    durationMul:  1,
    durationLabel:null,
    boost:        null,
    boostMul:     1,
};

/*
=====================================================
ACTIVE PROMOTION STATE
-----------------------------------------------------
Agar is ad ka koi plan already promote hai aur abhi
expire nahi hua, /promote/active/{pck} se yahan data
aayega:
  { active: true, plan_id, duration, start_time, end_time }
Isse:
  - us plan ko auto-select/highlight karte hain
  - us plan ke liye jo dates ABHI CHAL RAHI HAIN
    (start_time se end_time tak, dono inclusive) unhe
    LOCK kar dete hain — kyunki wahan koi naya slot select
    karne ka matlab hi nahi, wo din already promote hain
  - end date ke turant baad wala pehla din auto-select
    hota hai — extension yahin se shuru hoga
  - "Duration" ab yahan sirf "kitne NAYE din add karne
    hain" ka matlab rakhta hai, isliye duration chips par
    koi minimum-lock nahi lagta — jitne bhi extra din
    chuno, wo already-active din ke turant baad jud jaate
    hain, purane din kabhi disturb nahi hote
=====================================================
*/
let activePromo = { active: false };

/* Duration options */
const DURATIONS = [
    { label: '1 Day', days: 1, mul: 1 },
    { label: '2 Days', days: 2, mul: 2 },
    { label: '3 Days', days: 3, mul: 3 },
    { label: '7 Days', days: 7, mul: 7 },
];

/* Boost options */
const BOOSTS = [
    { label: '1×', val: 1, mul: 1    },
    { label: '2×', val: 2, mul: 2  },
    { label: '3×', val: 3, mul: 3    },
    { label: '5×', val: 5, mul: 5 },
];

/* Sessions — each slot has label + hours so credits scale proportionally.
   Base credits = full 24-hr day rate (= 12 credits for a 12-credit plan).
   Formula: ceil(base × (slotHours / 24) × durationMul × boostMul)

   Example (base = 12):
     Full Day  24 hrs → 12 × 24/24 = 12 cr
     All Morning 6 hrs → 12 × 6/24  =  3 cr   ← was wrong before, now correct
     6AM–9AM   3 hrs → 12 × 3/24  =  1.5 → ceil = 2 cr
*/
const SESSIONS = {
    fullday: {
        icon: '<i class="bi bi-calendar-day-fill"></i>',
        label: 'Full Day', range: '12 AM – 12 AM',
        slots: [
            { label: 'Full Day (12 AM–12 AM)', hours: 24 },
        ]
    },
    morning: {
        icon: '<i class="bi bi-brightness-alt-high-fill"></i>',
        label: 'Morning', range: '6 AM – 12 PM',
        slots: [
            { label: 'All Morning (6 AM–12 PM)', hours: 6 },
            { label: '6 AM – 9 AM',              hours: 3 },
            { label: '9 AM – 12 PM',             hours: 3 },
        ]
    },
    afternoon: {
        icon: '<i class="bi bi-brightness-high-fill"></i>',
        label: 'Afternoon', range: '12 PM – 6 PM',
        slots: [
            { label: 'All Afternoon (12 PM–6 PM)', hours: 6 },
            { label: '12 PM – 3 PM',               hours: 3 },
            { label: '3 PM – 6 PM',                hours: 3 },
        ]
    },
    evening: {
        icon: '<i class="bi bi-sunset-fill"></i>',
        label: 'Evening', range: '6 PM – 10 PM',
        slots: [
            { label: 'All Evening (6 PM–10 PM)', hours: 4 },
            { label: '6 PM – 8 PM',              hours: 2 },
            { label: '8 PM – 10 PM',             hours: 2 },
        ]
    },
    night: {
        icon: '<i class="bi bi-moon-fill"></i>',
        label: 'Night', range: '10 PM – 6 AM',
        slots: [
            { label: 'All Night (10 PM–6 AM)', hours: 8 },
            { label: '10 PM – 12 AM',          hours: 2 },
            { label: '12 AM – 3 AM',           hours: 3 },
            { label: '3 AM – 6 AM',            hours: 3 },
        ]
    }
};

/* =====================================================
   PLAN ICONS
===================================================== */
const PLAN_ICONS = {
    top:     '<i class="bi bi-rocket-takeoff-fill"></i>',
    premium: '<i class="fa-solid fa-crown"></i>',
    combo:   '⚡',
};

/* =====================================================
   BUILD 7-DAY DATE PILLS
   — agar yeh plan currently active hai, dates uske
     start_time se end_time tak (dono inclusive) LOCKED
     rehte hain, kyunki wo din already promote ho chuke
     hain. End date ke turant baad wala pehla din hi
     pre-selected hota hai — wahin se extension shuru
     hoga. Window bhi us pehle free din tak cover karne
     ke liye extend hoti hai.
===================================================== */
function buildDates(planId) {
    const days   = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
    const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    const today  = new Date();
    today.setHours(0, 0, 0, 0);

    const isActivePlan = activePromo.active && Number(activePromo.plan_id) === Number(planId);

    let lockUntilDate = null; // pills on/before this date are already running — locked
    let selectDate     = null; // first free day, right after the active promo ends
    let daysToShow      = 7;

    if (isActivePlan && activePromo.end_time) {
        // end_time looks like "2026-08-13 00:00:00" — take date part only
        const endDateStr = activePromo.end_time.split(' ')[0];
        lockUntilDate = new Date(endDateStr + 'T00:00:00');

        selectDate = new Date(lockUntilDate);
        selectDate.setDate(selectDate.getDate() + 1);

        const diffDays = Math.round((selectDate - today) / (1000 * 60 * 60 * 24));
        daysToShow = Math.max(daysToShow, diffDays + 7); // show a week starting from selectDate
    }

    let html = '<div class="date-scroll" id="dateScroll-' + planId + '">';
    for (let i = 0; i < daysToShow; i++) {
        const d = new Date(today);
        d.setDate(today.getDate() + i);
        // const iso   = d.toISOString().split('T')[0];
        const iso   = toLocalISO(d);
        const label = i === 0 ? 'Today' : days[d.getDay()];

        let isLocked = false;
        let isActive = (i === 0);

        if (lockUntilDate) {
            // Locked while this day falls within the already-running window
            // (start .. end, inclusive). The day right after end_time is free.
            isLocked = d.getTime() <= lockUntilDate.getTime();
            isActive = (d.getTime() === selectDate.getTime());
        }

        html += `
            <div class="date-pill ${isActive ? 'active' : ''} ${isLocked ? 'locked' : ''}" data-date="${iso}" data-plan="${planId}">
                <span class="day-name">${label}</span>
                <span class="day-num">${d.getDate()}</span>
                <span class="month">${months[d.getMonth()]}</span>
            </div>`;
    }
    html += '</div>';
    return html;
}

/* =====================================================
   BUILD SESSION GRID
===================================================== */
function buildSessions(planId) {
    let html = '<div class="session-grid">';
    for (const [key, s] of Object.entries(SESSIONS)) {
        const extraClass = key === 'fullday' ? ' fullday-card' : '';
        html += `
            <div class="session-card${extraClass}" data-session="${key}" data-plan="${planId}">
                <div class="session-icon">${s.icon}</div>
                <div>
                    <div class="session-name">${s.label}</div>
                    <div class="session-range">${s.range}</div>
                </div>
            </div>`;
    }
    html += '</div>';
    html += `<div class="sub-slots" id="subSlots-${planId}">
        <div class="sub-slot-label">Choose a specific slot</div>
        <div class="sub-slot-wrap" id="subSlotWrap-${planId}"></div>
    </div>`;
    return html;
}

/* =====================================================
   BUILD DURATION CHIPS
   — "duration" ab hamesha "kitne naye din add karne hain"
     ka matlab rakhta hai (extend ho ya fresh promotion),
     isliye koi bhi chip disable/lock nahi hoti. User
     jitne bhi din chune, wo already-locked dates ke
     turant baad hi jud jaate hain.
===================================================== */
function buildDurations(planId) {
    return DURATIONS.map(d =>
        `<div class="dur-chip" data-days="${d.days}" data-mul="${d.mul}" data-plan="${planId}">${d.label}</div>`
    ).join('');
}

/* =====================================================
   BUILD BOOST CHIPS
===================================================== */
function buildBoosts(planId) {
    return BOOSTS.map(b =>
        `<div class="boost-chip" data-val="${b.val}" data-mul="${b.mul}" data-plan="${planId}">${b.label}</div>`
    ).join('');
}

/* =====================================================
   RENDER PLAN CARD
===================================================== */
function renderPlan(p) {
    const icon = PLAN_ICONS[p.plan_key] || '📌';
    const featurePills = [
        p.days  ? p.days  + ' days'   : '',
        p.boost ? p.boost + '× boost' : '',
    ].filter(Boolean).map(f => `<li>${f}</li>`).join('');

    const isActivePlan = activePromo.active && Number(activePromo.plan_id) === Number(p.id);

    const activeBadge = isActivePlan
        ? `<span class="plan-active-badge"><i class="bi bi-check-circle-fill"></i> Currently active — ${activePromo.duration} days</span>`
        : '';

    const activeNote = isActivePlan
        ? `<div class="active-plan-note">
                <i class="bi bi-info-circle-fill"></i>
                <div>
                    <b>This plan is already running for ${activePromo.duration} days.</b><br>
                    Every day it's currently live for is locked below — you can't select those again.
                    Pick how many extra days to add and they'll start right after your current
                    promotion ends, so none of your already-active days are lost or reset.
                </div>
            </div>`
        : '';

    return `
<div class="plan-card ${isActivePlan ? 'selected' : ''}" id="planCard-${p.id}"
     data-plan-id="${p.id}"
     data-plan-key="${p.plan_key}"
     data-base-credits="${p.credits}"
     data-boost="${p.boost || 1}">
    <div class="plan-header">
        <div class="plan-badge">${icon}</div>
        <div style="flex:1;">
            <div class="plan-name">${p.keyword}</div>
            <div class="plan-short">${p.description || ''}</div>
            <ul class="feature-list mt-1">${featurePills}</ul>
            ${activeBadge}
        </div>
        <div class="plan-price-tag">${p.credits} cr</div>
        <i class="bi bi-chevron-down plan-chevron"></i>
    </div>
    <div class="plan-body">

        <!-- STEP 1: DATE -->
        <div class="step-block">
            <div class="step-title">
                <span class="step-num">1</span> Choose Date
            </div>
            ${buildDates(p.id)}
            ${isActivePlan ? `<div style="font-size:11px;color:var(--text-muted);margin-top:6px;">
                <i class="bi bi-lock-fill"></i> Dates through your current plan's end date are locked — they're already running.
            </div>` : ''}
        </div>

        <!-- STEP 2: TIME -->
        <div class="step-block">
            <div class="step-title">
                <span class="step-num">2</span> Choose Time
            </div>
            ${buildSessions(p.id)}
        </div>

        <!-- STEP 3: DURATION -->
        <div class="step-block">
            <div class="step-title">
                <span class="step-num">3</span> Promotion Duration
            </div>
            <div class="duration-wrap">
                ${buildDurations(p.id)}
            </div>
        </div>

        <!-- STEP 4: BOOST -->
        <div class="step-block">
            <div class="step-title">
                <span class="step-num">4</span> Boost Level
            </div>
            <div class="boost-track">
                ${buildBoosts(p.id)}
            </div>
        </div>

        ${activeNote}

    </div>
</div>`;
}

/* =====================================================
   CALCULATE & UPDATE SUMMARY

   price per hour = base / 24
   slot cost      = slotHours x (base / 24)
   final total    = ceil( slotHours x (base/24) x durationMul x boostMul )

   Example (base = 12 cr / 24 hrs):
     pricePerHour  = 12/24 = 0.5 cr/hr
     Full Day 24h  -> 24 x 0.5        = 12 cr
     Morning  6h   ->  6 x 0.5        =  6 cr
     6AM-9AM  3h   ->  3 x 0.5        =  3 cr
     Morning 2x    ->  6 x 0.5 x 1.5  =  4.5 -> ceil = 5 cr
===================================================== */
function calcPrice() {
    if (!state.planId) return;

    const base      = state.planCredits;
const slotHours = state.slotHours || 24;
const durMul    = state.durationMul || 1;
const boostMul  = state.boostMul || 1;

let slotFactor = 1;

switch (slotHours) {
    case 24:
        slotFactor = 1;      // 12 => 12
        break;

    case 12:
        slotFactor = 0.5;    // 12 => 6
        break;

    case 6:
        slotFactor = 0.5;    // 12 => 6
        break;

    case 3:
        slotFactor = 0.25;   // 12 => 3
        break;

    case 2:
        slotFactor = 0.1667; // 12 => 2
        break;

    default:
        slotFactor = slotHours / 24;
}

const total = Math.ceil(
    base * slotFactor * durMul * boostMul
);

    $('#sum-plan').text(state.planKey || '—');
    $('#sum-date').text(state.date    || '—');
    $('#sum-slot').text(state.slot    || (state.session ? SESSIONS[state.session]?.range : '—') || '—');
    $('#sum-duration').text(state.durationLabel || '—');
    $('#sum-boost').text(state.boost ? state.boost + '×' : '—');
    $('#sum-total').text(total + ' credits');

     const rupeeAmount = (total * CREDIT_RATE).toFixed(2);
    $('#sum-rupee').text('₹' + rupeeAmount);
    $('#rupeeRow').show();

    $('#summaryEmpty').hide();
    $('#summaryRows').show();

    // enable only when every step is filled
    const ready = state.date && state.slot && state.slotHours && state.durationDays && state.boost;
    $('#promoteBtn').prop('disabled', !ready);
}

/* =====================================================
   EVENTS
===================================================== */
$(document).ready(function () {

    /* ── Load wallet ── */
    $.get('/wallet/balance', function (r) {
        if (r.status) $('#walletDisplay').text(r.credits + ' credits');
    });

    /*
    ── Load active promotion info, THEN load plans ──
    Plans render depends on activePromo (badge/lock/pre-select),
    isliye pehle active-promotion check complete hona chahiye.
    */
    $.get('/promote/active/' + AD_PCK, function (ar) {
        if (ar && ar.status) {
            activePromo = ar;
        }
    }).always(function () {
        loadPlans();
    });

    function loadPlans() {
        $.get('/promote/plans', function (r) {
            if (!r.status || !r.plans.length) {
                $('#plansList').html('<p class="text-muted text-center py-4">No active plans available.</p>');
                return;
            }
            let html = '';
            r.plans.forEach(p => { html += renderPlan(p); });
            $('#plansList').html(html);

            /* Pre-select today on every plan EXCEPT the currently active one
               (buildDates already selected & locked its own dates) */
            // const today = new Date().toISOString().split('T')[0];
            const today = toLocalISO(new Date());
            r.plans.forEach(p => {
                const isActivePlan = activePromo.active && Number(activePromo.plan_id) === Number(p.id);
                if (!isActivePlan) {
                    $(`.date-pill[data-date="${today}"][data-plan="${p.id}"]`).addClass('active');
                }
            });

            /*
            Agar koi plan already active hai, use auto-open karo
            aur uski pehli free date (end_time ke turant baad wala din)
            state mein bhar do, taaki user ko turant dikhe ki
            extension kahan se shuru hoga. Duration abhi khali
            rehta hai — user khud chunega ki kitne naye din add
            karne hain.
            */
            if (activePromo.active) {
                const $card = $(`#planCard-${activePromo.plan_id}`);
                if ($card.length) {
                    state.planId      = activePromo.plan_id;
                    state.planKey     = $card.data('plan-key');
                    state.planCredits = parseInt($card.data('base-credits')) || 0;
                    state.planBoost   = parseInt($card.data('boost'))        || 1;

                    const $preselected = $(`.date-pill.active[data-plan="${activePromo.plan_id}"]`);
                    state.date = $preselected.data('date') || today;

                    calcPrice();
                }
            }
        });
    }

    /* ─── PLAN CLICK ─── */
    $(document).on('click', '.plan-header', function () {
        const $card = $(this).closest('.plan-card');
        const pid   = $card.data('plan-id');

        $('.plan-card').not($card).removeClass('selected');
        $card.toggleClass('selected');

        if ($card.hasClass('selected')) {
            state.planId      = pid;
            state.planKey     = $card.data('plan-key');
            state.planCredits = parseInt($card.data('base-credits')) || 0;
            state.planBoost   = parseInt($card.data('boost'))        || 1;

            // pick the pre-selected date (today, or the first free day after
            // the active promo's end date, as already marked by buildDates)
            const $preselected = $(`.date-pill.active[data-plan="${pid}"]`);
            // state.date = $preselected.data('date') || new Date().toISOString().split('T')[0];
            state.date = $preselected.data('date') || toLocalISO(new Date());
            calcPrice();
        } else {
            state.planId = null;
        }
    });

    /* ─── DATE PILL ─── */
    $(document).on('click', '.date-pill', function () {
        if ($(this).hasClass('locked')) return;
        const pid = $(this).data('plan');
        $(`#dateScroll-${pid} .date-pill`).removeClass('active');
        $(this).addClass('active');
        if (state.planId == pid) {
            state.date = $(this).data('date');
            calcPrice();
        }
    });

    /* ─── SESSION CARD ─── */
    $(document).on('click', '.session-card', function () {
        const pid     = $(this).data('plan');
        const session = $(this).data('session');

        $(`[data-plan="${pid}"].session-card`).removeClass('active');
        $(this).addClass('active');

        // populate sub-slots — each button carries data-hours
        const s     = SESSIONS[session];
        const $wrap = $(`#subSlotWrap-${pid}`);
        $wrap.html(
            s.slots.map(sl =>
                `<div class="sub-slot-btn"
                      data-slot="${sl.label}"
                      data-hours="${sl.hours}"
                      data-plan="${pid}">${sl.label}</div>`
            ).join('')
        );
        $(`#subSlots-${pid}`).show();

        if (state.planId == pid) {
            state.session   = session;
            state.slot      = null;
            state.slotHours = null;

            // Full Day has only one slot — auto-select it directly
            if (session === 'fullday') {
                const onlySlot = s.slots[0];
                state.slot      = onlySlot.label;
                state.slotHours = onlySlot.hours;
                $(`#subSlotWrap-${pid} .sub-slot-btn`).addClass('active');
            }

            calcPrice();
        }
    });

    /* ─── SUB SLOT ─── */
    $(document).on('click', '.sub-slot-btn', function () {
        const pid   = $(this).data('plan');
        const slot  = $(this).data('slot');
        const hours = parseInt($(this).data('hours'));

        $(`#subSlotWrap-${pid} .sub-slot-btn`).removeClass('active');
        $(this).addClass('active');

        if (state.planId == pid) {
            state.slot      = slot;
            state.slotHours = hours;  // ← store hours for price calc
            calcPrice();
        }
    });

    /* ─── DURATION CHIP ─── */
    $(document).on('click', '.dur-chip', function () {
        // Locked chip = shorter than the already-committed duration. Block selection.
        if ($(this).data('locked') == 1 || $(this).hasClass('locked')) {
            Swal.fire({
                icon: 'info',
                title: "Can't reduce duration",
                text: 'This plan is already active for ' + activePromo.duration + ' days. You can only extend it, not shorten it.',
                confirmButtonColor: '#ff2e88'
            });
            return;
        }

        const pid = $(this).data('plan');
        $(`[data-plan="${pid}"].dur-chip`).removeClass('active');
        $(this).addClass('active');
        if (state.planId == pid) {
            state.durationDays  = parseInt($(this).data('days'));
            state.durationMul   = parseFloat($(this).data('mul'));
            state.durationLabel = $(this).text();
            calcPrice();
        }
    });

    /* ─── BOOST CHIP ─── */
    $(document).on('click', '.boost-chip', function () {
        const pid = $(this).data('plan');
        $(`[data-plan="${pid}"].boost-chip`).removeClass('active');
        $(this).addClass('active');
        if (state.planId == pid) {
            state.boost    = parseInt($(this).data('val'));
            state.boostMul = parseFloat($(this).data('mul'));
            calcPrice();
        }
    });

    /* ─── PROMOTE BUTTON ─── */
    $('#promoteBtn').on('click', function () {

    const base      = state.planCredits;
const slotHours = state.slotHours || 24;
const durMul    = state.durationMul || 1;
const boostMul  = state.boostMul || 1;

let slotFactor = 1;

switch (slotHours) {
    case 24:
        slotFactor = 1;      // 12 => 12
        break;

    case 12:
        slotFactor = 0.5;    // 12 => 6
        break;

    case 6:
        slotFactor = 0.5;    // 12 => 6
        break;

    case 3:
        slotFactor = 0.25;   // 12 => 3
        break;

    case 2:
        slotFactor = 0.1667; // 12 => 2
        break;

    default:
        slotFactor = slotHours / 24;
}

const total = Math.ceil(
    base * slotFactor * durMul * boostMul
);

        const isExtend = activePromo.active && Number(activePromo.plan_id) === Number(state.planId);

        Swal.fire({
            icon: 'question',
            title: isExtend ? 'Confirm Extension' : 'Confirm Promotion',
            html: `
                <p style="font-size:14px;color:#555;">
                    <b>${total} credits</b> will be deducted from your wallet.
                </p>
                <p style="font-size:13px;color:#888;">
                    Plan: ${state.planKey} &nbsp;|&nbsp; ${state.durationLabel} &nbsp;|&nbsp; Boost ${state.boost}×
                </p>
                ${isExtend ? `<p style="font-size:12px;color:#b8860b;">This adds ${state.durationDays} more day(s) right after your current promotion ends. Your already-active days stay untouched.</p>` : ''}
                `,
            showCancelButton: true,
            confirmButtonColor: '#ff2e88',
            confirmButtonText: isExtend ? 'Yes, Extend!' : 'Yes, Promote!'
        }).then(result => {
            if (!result.isConfirmed) return;

            $('#promoteBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Processing...');

            $.ajax({
                url: '/promote/submit',
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: {
                    pck:           AD_PCK,
                    plan_id:       state.planId,
                    date:          state.date,
                    slot_time:     state.slot,
                    slot_hours:    state.slotHours,    // ← also send to backend
                    duration_days: state.durationDays,
                    boost:         state.boost,
                    credits:       total,
                },
                success: function (r) {
                    if (r.status) {
                        Swal.fire({
                            icon: 'success',
                            title: isExtend ? 'Ad Extended!' : 'Ad Promoted!',
                            text: 'Your ad is now live.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        setTimeout(() => { window.location = '/dashboard'; }, 2100);
                    } else {
                        Swal.fire({ icon: 'error', title: 'Failed', text: r.message || 'Something went wrong.' });
                        $('#promoteBtn').prop('disabled', false).html('<i class="bi bi-rocket-takeoff me-2"></i> Promote Now');
                    }
                },
                error: function () {
                    Swal.fire({ icon: 'error', title: 'Server Error', text: 'Please try again later.' });
                    $('#promoteBtn').prop('disabled', false).html('<i class="bi bi-rocket-takeoff me-2"></i> Promote Now');
                }
            });
        });
    });

});
</script>
</body>
</html>
