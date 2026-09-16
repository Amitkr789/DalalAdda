
<?php

$__admin = auth('admin')->user();
$can = fn($module) => $__admin && $__admin->hasAccess($module);
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap');

:root{
  --sidebar-bg:#1B1D24;
  --sidebar-surface:#22252E;
  --sidebar-border:rgba(255,255,255,0.07);
  --sidebar-text:#A8AAB4;
  --sidebar-text-dim:#5B5E6E;
  --sidebar-active-bg:rgba(255,90,54,0.13);
  --sidebar-active-accent:#FF5A36;
  --sidebar-hover:#ffffff09;
}

.pc-sidebar{
  background:var(--sidebar-bg) !important;
  border-right:1px solid var(--sidebar-border) !important;
  box-shadow:none !important;
  font-family:'Inter',system-ui,sans-serif !important;
}

/* LOGO */
.pc-sidebar .m-header{
  height:66px; padding:0 20px;
  display:flex; align-items:center;
  border-bottom:1px solid var(--sidebar-border);
  background:transparent;
}
.pc-sidebar .m-header img{
  width:118px !important;
  filter:brightness(0) invert(1);
  opacity:.88;
}

/* SCROLL AREA */
.pc-sidebar .navbar-content{
  padding:14px 0 28px;
  height:calc(100vh - 66px);
  overflow-y:auto;
}
.pc-sidebar .navbar-content::-webkit-scrollbar{ width:3px; }
.pc-sidebar .navbar-content::-webkit-scrollbar-thumb{
  background:rgba(255,255,255,0.07); border-radius:10px;
}

/* CAPTIONS */
.pc-sidebar .pc-navbar .pc-item.pc-caption{
  margin:22px 0 4px !important; padding:0 20px !important;
}
.pc-sidebar .pc-navbar .pc-item.pc-caption label,
.pc-sidebar .pc-navbar .pc-item.pc-caption span{
  font-family:'Inter',sans-serif !important;
  font-size:9.5px !important; font-weight:700 !important;
  letter-spacing:.1em; text-transform:uppercase;
  color:var(--sidebar-text-dim) !important;
}
.pc-sidebar .pc-navbar .pc-item.pc-caption i{ display:none; }

/* ITEM WRAPPER */
.pc-sidebar .pc-navbar>.pc-item{ margin:1px 8px; }

/* LINK BASE */
.pc-sidebar .pc-link{
  display:flex !important; align-items:center !important;
  padding:9px 13px !important; border-radius:8px !important;
  color:var(--sidebar-text) !important; font-size:13px !important;
  font-weight:500 !important; font-family:'Inter',sans-serif !important;
  transition:background .14s,color .14s,transform .12s;
  text-decoration:none; position:relative;
}
.pc-sidebar .pc-link::after{ display:none !important; }

/* ICON BOX */
.pc-sidebar .pc-micon{
  width:28px; height:28px; flex-shrink:0;
  display:flex; align-items:center; justify-content:center;
  border-radius:7px; margin-right:10px;
  background:rgba(255,255,255,0.05);
  color:var(--sidebar-text-dim); font-size:14px;
  transition:background .14s,color .14s;
}

/* HOVER */
.pc-sidebar .pc-navbar>.pc-item:hover:not(.active):not(.pc-trigger)>.pc-link{
  background:var(--sidebar-hover);
  color:#fff !important; transform:translateX(2px);
}
.pc-sidebar .pc-navbar>.pc-item:hover:not(.active):not(.pc-trigger)>.pc-link .pc-micon{
  background:rgba(255,255,255,0.09); color:#fff;
}

/* ACTIVE / OPEN */
.pc-sidebar .pc-navbar>.pc-item.active>.pc-link,
.pc-sidebar .pc-navbar>.pc-item.pc-trigger>.pc-link{
  background:var(--sidebar-active-bg) !important;
  color:#fff !important; font-weight:600 !important;
  box-shadow:inset 3px 0 0 var(--sidebar-active-accent);
}
.pc-sidebar .pc-navbar>.pc-item.active>.pc-link .pc-micon,
.pc-sidebar .pc-navbar>.pc-item.pc-trigger>.pc-link .pc-micon{
  background:rgba(255,90,54,.18); color:var(--sidebar-active-accent);
}

/* ARROW */
.pc-sidebar .pc-arrow{ margin-left:auto; }
.pc-sidebar .pc-arrow i{
  width:13px !important; height:13px !important;
  color:var(--sidebar-text-dim);
  transition:transform .2s ease;
}
.pc-sidebar .pc-item.pc-trigger>.pc-link .pc-arrow i{
  transform:rotate(90deg); color:rgba(255,255,255,.4);
}

/* SUBMENU */
.pc-sidebar .pc-submenu{
  padding:3px 0 6px; position:relative;
  background:rgba(0,0,0,.12); border-radius:0 0 8px 8px;
}
.pc-sidebar .pc-submenu::before{
  content:''; position:absolute;
  left:26px; top:0; bottom:0; width:1px;
  background:var(--sidebar-border);
}
.pc-sidebar .pc-submenu .pc-item{ margin:1px 8px 1px 12px; }
.pc-sidebar .pc-submenu .pc-link{
  font-size:12.5px !important;
  padding:7px 12px 7px 26px !important;
  color:var(--sidebar-text) !important;
  border-radius:7px !important;
}
.pc-sidebar .pc-submenu .pc-link::before{
  content:''; position:absolute;
  left:12px; width:4px; height:4px;
  border-radius:50%; background:var(--sidebar-text-dim);
  transition:background .14s;
}
.pc-sidebar .pc-submenu .pc-item:hover>.pc-link,
.pc-sidebar .pc-submenu .pc-item.active>.pc-link{
  background:var(--sidebar-hover); color:#fff !important;
}
.pc-sidebar .pc-submenu .pc-item:hover>.pc-link::before,
.pc-sidebar .pc-submenu .pc-item.active>.pc-link::before{
  background:var(--sidebar-active-accent);
}

/* hide bottom badge */
.pc-sidebar .theme-version{ display:none !important; }
</style>

<nav class="pc-sidebar">
  <div class="navbar-wrapper">

    {{-- LOGO --}}
    <div class="m-header mt-2">
      <a href="{{ url('/admin/dashboard') }}" class="b-brand">
        <img src="{{ asset('admin/assets/images/logoss.png') }}" alt="Logo" />
      </a>
    </div>

    {{-- NAV --}}
    <div class="navbar-content">
      <ul class="pc-navbar">

        {{-- MAIN --}}
        <li class="pc-item pc-caption"><label>Main</label></li>

        <li class="pc-item">
          <a href="{{ url('/admin/dashboard') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
            <span class="pc-mtext">Dashboard</span>
          </a>
        </li>
        @if($can('users'))
        <li class="pc-item">
          <a href="{{ url('/admin/users') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-users"></i></span>
            <span class="pc-mtext">Manage Users</span>
          </a>
        </li>
        @endif
        {{-- ADVERTISEMENTS --}}
        @if($can('users'))
        <li class="pc-item pc-caption"><label>Advertisements</label></li>

        <li class="pc-item pc-hasmenu">
          <a href="#!" class="pc-link">
            <span class="pc-micon"><i class="ti ti-speakerphone"></i></span>
            <span class="pc-mtext">Advertisement</span>
            <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
          </a>
          <ul class="pc-submenu">
            <li class="pc-item"><a class="pc-link" href="{{ url('/admin/ads') }}">Listing</a></li>
            <li class="pc-item"><a class="pc-link" href="{{ url('/admin/images') }}">Images</a></li>
            <li class="pc-item"><a class="pc-link" href="{{ url('/admin/categories') }}">Categories</a></li>
          </ul>
        </li>
        @endif
        @if($can('users'))
        <li class="pc-item">
          <a href="{{ url('/admin/category-forms') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-forms"></i></span>
            <span class="pc-mtext">Manage Forms</span>
          </a>
        </li>
        @endif
        @if($can('users'))
        {{-- SUBSCRIPTIONS --}}
        <li class="pc-item pc-caption"><label>Subscriptions</label></li>

        <li class="pc-item pc-hasmenu">
          <a href="#!" class="pc-link">
            <span class="pc-micon"><i class="ti ti-wallet"></i></span>
            <span class="pc-mtext">Subscriptions</span>
            <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
          </a>
          <ul class="pc-submenu">
            <li class="pc-item"><a class="pc-link" href="{{ url('/admin/subscriptions') }}">Wallet Plan</a></li>
            <li class="pc-item"><a class="pc-link" href="{{ url('/admin/keywords') }}">Keywords Plan</a></li>
          </ul>
        </li>
        @endif
        @if($can('users'))
        {{-- <li class="pc-item">
          <a href="{{ url('admin/payments') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-credit-card"></i></span>
            <span class="pc-mtext">Manage Payments</span>
          </a>
        </li> --}}
         <li class="pc-item">
          <a href="{{ url('admin/payment-gateways') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-credit-card"></i></span>
            <span class="pc-mtext">Payment gateways</span>
          </a>
        </li>
        @endif

        {{-- CONTENT --}}
        @if($can('users'))
        <li class="pc-item pc-caption"><label>Content</label></li>

        <li class="pc-item pc-hasmenu">
          <a href="#" class="pc-link">
            <span class="pc-micon"><i class="ti ti-file-text"></i></span>
            <span class="pc-mtext">Manage Pages</span>
            <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
          </a>
          <ul class="pc-submenu">
            <li class="pc-item"><a class="pc-link" href="{{ url('/admin/cms') }}">View Pages</a></li>
            <li class="pc-item"><a class="pc-link" href="{{ url('/admin/cms/create') }}">Create Page</a></li>
            <li class="pc-item"><a class="pc-link" href="{{ url('/admin/footer-sections') }}">Footer</a></li>
          </ul>
        </li>
        @endif
        @if($can('users'))
        <li class="pc-item">
          <a href="{{ url('/admin/locations') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-map-pin"></i></span>
            <span class="pc-mtext">Locations</span>
          </a>
        </li>
       
        
        @endif
        @if($can('users'))
        <li class="pc-item">
          <a href="{{ url('/admin/blog') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-map-pin"></i></span>
            <span class="pc-mtext">Blog</span>
          </a>
        </li>

        <li class="pc-item">
          <a href="{{ url('/admin/blog-categories') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-map-pin"></i></span>
            <span class="pc-mtext">Blog Category</span>
          </a>
        </li>
        @endif

        {{-- SYSTEM --}}
        @if($can('users'))
        <li class="pc-item pc-caption"><label>System</label></li>

        <li class="pc-item">
          <a href="#" class="pc-link" id="openClearCacheModal">
            <span class="pc-micon"><i class="ti ti-refresh"></i></span>
            <span class="pc-mtext">Clear Cache</span>
          </a>
        </li>
        <li class="pc-item">
          <a href="{{ url('/admin/backup') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-refresh"></i></span>
            <span class="pc-mtext">Backup</span>
          </a>
        </li>
          <li class="pc-item">
          <a href="{{ url('/admin/site-settings') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-map-pin"></i></span>
            <span class="pc-mtext">Site Settings</span>
          </a>
        </li>
        <li class="pc-item">
    <a href="/admin/payment-orders" class="pc-link">
        <span class="pc-micon"><i class="ti ti-receipt-2"></i></span>
        <span class="pc-mtext">Transactions</span>
    </a>
</li>
        @endif
        

        
      </ul>
    </div>
  </div>
</nav>
