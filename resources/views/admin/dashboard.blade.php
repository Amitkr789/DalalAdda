@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')

@php
    // ---- helpers -------------------------------------------------------
    $trendIcon = fn ($v) => $v > 0 ? 'ti-arrow-up-right' : ($v < 0 ? 'ti-arrow-down-right' : 'ti-minus');
    $trendClass = fn ($v) => $v > 0 ? 'up' : ($v < 0 ? 'down' : 'flat');

    $sparkline = function (array $values, string $color) {
        $values = array_map('floatval', $values);
        if (count($values) < 2) { return ''; }
        $max = max($values); $min = min($values);
        $range = ($max - $min) ?: 1;
        $w = 108; $h = 30;
        $step = $w / (count($values) - 1);
        $pts = [];
        foreach ($values as $i => $v) {
            $x = round($i * $step, 1);
            $y = round($h - (($v - $min) / $range) * ($h - 4) - 2, 1);
            $pts[] = "{$x},{$y}";
        }
        $line = implode(' ', $pts);
        $last = explode(',', end($pts));
        return '<svg viewBox="0 0 '.$w.' '.$h.'" class="spark" preserveAspectRatio="none">'
             .'<polyline points="'.$line.'" fill="none" stroke="'.$color.'" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>'
             .'<circle cx="'.$last[0].'" cy="'.$last[1].'" r="2.2" fill="'.$color.'"/>'
             .'</svg>';
    };

    $ring = function (float $percent, string $color) {
        $percent = max(0, min(100, $percent));
        $r = 15.5; $c = round(2 * pi() * $r, 2);
        $dash = round(($percent / 100) * $c, 2);
        return '<svg viewBox="0 0 36 36" class="ring">'
             .'<circle cx="18" cy="18" r="'.$r.'" fill="none" stroke="#EAE7DE" stroke-width="3"/>'
             .'<circle cx="18" cy="18" r="'.$r.'" fill="none" stroke="'.$color.'" stroke-width="3" stroke-dasharray="'.$dash.' '.$c.'" stroke-linecap="round" transform="rotate(-90 18 18)"/>'
             .'</svg>';
    };

    $maxCountry = $countryWise->max('total') ?: 1;
    $maxCity    = $cityWise->max('total') ?: 1;
    $activeShare = $totalAds > 0 ? round(($activeAds / $totalAds) * 100, 1) : 0;
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap');

    /* ---------------------------------------------------------------
       TOKENS — marketplace ledger: warm paper surface, ink typography,
       one coral signature accent reserved for the KPI statement strip.
       ----------------------------------------------------------------*/
    #adminDash{
        --paper:#F7F6F2; --surface:#FFFFFF; --border:#E6E2D8;
        --ink:#1B1D24; --ink-soft:#5B5E68; --muted:#9C9D95;
        --accent:#FF5A36; --accent-soft:#FFF0EA;
        --down:#5B6472; --critical:#AD4224; --good:#1F7A54;
        --radius:10px;
        font-family:'Inter',system-ui,sans-serif; color:var(--ink);
        background:var(--paper); padding:28px; border-radius:18px;
    }
    #adminDash .num{ font-family:'Space Grotesk',sans-serif; font-variant-numeric:tabular-nums; }
    #adminDash .eyebrow{ font-size:.7rem; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); font-weight:600; }
    #adminDash a{ text-decoration:none; }

    /* header */
    .dash-head{ display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:14px; margin-bottom:22px; }
    .dash-head h4{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.6rem; color:var(--ink); margin:0 0 2px; }
    .dash-head .sub{ color:var(--ink-soft); font-size:.85rem; }
    .stamp{ font-size:.78rem; color:var(--muted); }

    /* period tabs */
    .period-row{ display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; border-bottom:1px solid var(--border); margin-bottom:24px; padding-bottom:0; }
    .period-tabs{ display:flex; gap:22px; }
    .ptab{ padding:9px 1px 10px; font-size:.83rem; color:var(--ink-soft); font-weight:500; border-bottom:2px solid transparent; margin-bottom:-1px; }
    .ptab.active{ color:var(--ink); border-color:var(--accent); font-weight:600; }
    .ptab:hover{ color:var(--ink); }
    .range-form{ display:flex; align-items:center; gap:8px; padding-bottom:10px; }
    .range-form input[type=date]{ border:1px solid var(--border); border-radius:7px; padding:5px 8px; font-size:.78rem; color:var(--ink-soft); background:var(--surface); }
    .range-form button{ border:1px solid var(--ink); background:var(--ink); color:#fff; border-radius:7px; padding:5px 12px; font-size:.78rem; font-weight:500; }
    .range-form span{ color:var(--muted); font-size:.78rem; }

    /* KPI ledger strip — the signature element */
    .ledger{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); display:flex; margin-bottom:8px; overflow:hidden; }
    .ledger-hint{ font-size:.72rem; color:var(--muted); margin:0 0 20px 2px; }
    .ledger-col{ flex:1; padding:20px 22px; border-right:1px solid var(--border); position:relative; }
    .ledger-col:last-child{ border-right:none; }
    .ledger-col .num{ font-size:1.85rem; font-weight:700; margin:6px 0 10px; line-height:1; }
    .ledger-col .foot{ display:flex; align-items:center; justify-content:space-between; gap:10px; }
    .delta{ font-size:.76rem; display:flex; align-items:center; gap:3px; font-weight:600; }
    .delta i{ font-size:.85rem; }
    .delta.up{ color:var(--good); } .delta.down{ color:var(--down); } .delta.flat{ color:var(--muted); }
    .delta-note{ display:block; font-size:.7rem; color:var(--muted); font-weight:400; margin-top:2px; }
    .spark{ width:64px; height:24px; }
    .ring{ width:38px; height:38px; }

    /* summary line */
    .summary-line{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); display:flex; flex-wrap:wrap; margin-bottom:24px; }
    .summary-item{ padding:14px 20px; border-right:1px solid var(--border); flex:1 1 auto; min-width:140px; }
    .summary-item:last-child{ border-right:none; }
    .summary-item .eyebrow{ margin-bottom:4px; }
    .summary-item .num{ font-size:1.15rem; font-weight:600; }

    /* generic panel */
    .panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); margin-bottom:20px; }
    .panel-head{ padding:16px 20px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; }
    .panel-head h6{ font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:.95rem; margin:0; color:var(--ink); }
    .panel-head .note{ font-size:.75rem; color:var(--muted); }
    .panel-body{ padding:18px 20px; }

    /* category ledger table */
    .cat-table{ width:100%; border-collapse:collapse; }
    .cat-table th{ text-align:left; font-size:.68rem; text-transform:uppercase; letter-spacing:.07em; color:var(--muted); font-weight:600; padding:0 0 10px; border-bottom:1px solid var(--border); }
    .cat-table td{ padding:12px 0; border-bottom:1px solid var(--border); font-size:.85rem; vertical-align:middle; }
    .cat-table tr:last-child td{ border-bottom:none; }
    .cat-table td.num{ text-align:right; font-weight:600; }
    .cat-name{ display:flex; align-items:center; gap:10px; font-weight:500; }
    .cat-dot{ width:8px; height:8px; border-radius:50%; flex-shrink:0; }
    .share-cell{ display:flex; align-items:center; gap:8px; justify-content:flex-end; }
    .share-track{ width:64px; height:4px; border-radius:4px; background:var(--border); overflow:hidden; }
    .share-fill{ height:100%; background:var(--accent); }

    /* geo bar list */
    .geo-row{ display:flex; align-items:center; gap:12px; padding:8px 0; }
    .geo-name{ width:40%; font-size:.83rem; color:var(--ink-soft); overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .geo-track{ flex:1; height:5px; border-radius:5px; background:var(--border); overflow:hidden; }
    .geo-fill{ height:100%; background:var(--accent); border-radius:5px; }
    .geo-count{ width:36px; text-align:right; font-size:.8rem; font-weight:600; }
    .empty-note{ font-size:.8rem; color:var(--muted); text-align:center; padding:20px 0; }

    /* flat tables */
    .flat-table{ width:100%; border-collapse:collapse; font-size:.84rem; }
    .flat-table th{ text-align:left; font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:600; padding:0 0 10px; border-bottom:1px solid var(--border); }
    .flat-table td{ padding:11px 10px 11px 0; border-bottom:1px solid var(--border); color:var(--ink-soft); }
    .flat-table tr:last-child td{ border-bottom:none; }
    .status-dot{ display:inline-flex; align-items:center; gap:6px; font-weight:500; }
    .status-dot::before{ content:''; width:7px; height:7px; border-radius:50%; }
    .status-dot.active{ color:var(--good); } .status-dot.active::before{ background:var(--good); }
    .status-dot.blocked{ color:var(--critical); } .status-dot.blocked::before{ background:var(--critical); }

    /* quick actions */
    .actions-row{ display:flex; flex-wrap:wrap; gap:10px; }
    .action-btn{ flex:1 1 180px; display:flex; align-items:center; gap:10px; padding:13px 16px; border:1px solid var(--border); border-radius:var(--radius); color:var(--ink); font-size:.85rem; font-weight:500; background:var(--surface); }
    .action-btn i{ font-size:1.05rem; color:var(--ink-soft); }
    .action-btn:hover{ border-color:var(--ink); color:var(--ink); }
    .action-btn.danger{ color:var(--critical); border-color:#EFDAD1; }
    .action-btn.danger i{ color:var(--critical); }
    .action-btn.danger:hover{ border-color:var(--critical); }

    @media (max-width:767px){
        .ledger{ flex-wrap:wrap; }
        .ledger-col{ flex:1 1 50%; border-right:1px solid var(--border); }
        .ledger-col:nth-child(2n){ border-right:none; }
        .ledger-col:nth-child(-n+2){ border-bottom:1px solid var(--border); }
        .summary-item{ flex:1 1 50%; }
        #adminDash{ padding:18px; }
    }
</style>

<div class="pc-container">
    <div class="pc-content">
        <div id="adminDash">

            <!-- HEADER -->
            <div class="dash-head">
                <div>
                    <span class="eyebrow">Marketplace overview</span>
                    <h4>Admin Dashboard</h4>
                    <div class="sub">Welcome back — here's how things stand</div>
                </div>
                <div class="stamp">Statement period · {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} – {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</div>
            </div>

            <!-- PERIOD SELECTOR -->
            <div class="period-row">
                <div class="period-tabs">
                    <a class="ptab {{ $activeFilter === 'today' ? 'active' : '' }}" href="/admin/dashboard?filter=today">Today</a>
                    <a class="ptab {{ $activeFilter === 'this_week' ? 'active' : '' }}" href="/admin/dashboard?filter=this_week">This Week</a>
                    <a class="ptab {{ $activeFilter === 'this_month' ? 'active' : '' }}" href="/admin/dashboard?filter=this_month">This Month</a>
                    <a class="ptab {{ $activeFilter === 'last_month' ? 'active' : '' }}" href="/admin/dashboard?filter=last_month">Last Month</a>
                    <a class="ptab {{ $activeFilter === 'this_year' ? 'active' : '' }}" href="/admin/dashboard?filter=this_year">This Year</a>
                </div>
                <form method="GET" action="/admin/dashboard" class="range-form">
                    <input type="hidden" name="filter" value="custom">
                    <input type="date" name="from" value="{{ $activeFilter === 'custom' ? $startDate : '' }}">
                    <span>–</span>
                    <input type="date" name="to" value="{{ $activeFilter === 'custom' ? $endDate : '' }}">
                    <button type="submit">Apply</button>
                </form>
            </div>

            <!-- KPI LEDGER STRIP -->
            <div class="ledger">
                <div class="ledger-col">
                    <span class="eyebrow">New Users &middot; {{ $filterLabel }}</span>
                    <div class="num">{{ number_format($newUsersInPeriod) }}</div>
                    <div class="foot">
                        <div class="delta {{ $trendClass($userGrowth) }}">
                            <i class="ti {{ $trendIcon($userGrowth) }}"></i>{{ $userGrowth > 0 ? '+' : '' }}{{ number_format($userGrowth,1) }}%
                            <span class="delta-note">{{ number_format($totalUsers) }} total all-time</span>
                        </div>
                        {!! $sparkline($monthlyUsersTrend, '#FF5A36') !!}
                    </div>
                </div>
                <div class="ledger-col">
                    <span class="eyebrow">Ads Posted &middot; {{ $filterLabel }}</span>
                    <div class="num">{{ number_format($adsInPeriod) }}</div>
                    <div class="foot">
                        <div class="delta {{ $trendClass($adsGrowth) }}">
                            <i class="ti {{ $trendIcon($adsGrowth) }}"></i>{{ $adsGrowth > 0 ? '+' : '' }}{{ number_format($adsGrowth,1) }}%
                            <span class="delta-note">{{ number_format($totalAds) }} total all-time</span>
                        </div>
                        {!! $sparkline($monthlyAdsTrend, '#FF5A36') !!}
                    </div>
                </div>
                <div class="ledger-col">
                    <span class="eyebrow">Earnings &middot; {{ $filterLabel }}</span>
                    <div class="num">₹{{ number_format($earningsInPeriod, 0) }}</div>
                    <div class="foot">
                        <div class="delta {{ $trendClass($earningsGrowth) }}">
                            <i class="ti {{ $trendIcon($earningsGrowth) }}"></i>{{ $earningsGrowth > 0 ? '+' : '' }}{{ number_format($earningsGrowth,1) }}%
                            <span class="delta-note">₹{{ number_format($walletCredits,0) }} total all-time</span>
                        </div>
                        {!! $sparkline($monthlyEarningsTrend, '#FF5A36') !!}
                    </div>
                </div>
                <div class="ledger-col">
                    <span class="eyebrow">Live Now</span>
                    <div class="num">{{ number_format($activeAds) }}</div>
                    <div class="foot">
                        <div class="delta flat">
                            of {{ number_format($totalAds) }} total
                            <span class="delta-note">{{ $activeShare }}% currently live</span>
                        </div>
                        {!! $ring($activeShare, '#FF5A36') !!}
                    </div>
                </div>
            </div>
            <div class="ledger-hint">Live Now isn't date-filtered — it's a current snapshot of ads with active status, shown for context alongside the {{ $filterLabel }} figures.</div>

            <!-- SUMMARY LINE -->
            <div class="summary-line">
                <div class="summary-item"><span class="eyebrow">Blocked Users</span><div class="num">{{ $blockedUsers }}</div></div>
                <div class="summary-item"><span class="eyebrow">Categories</span><div class="num">{{ $totalCategory }}</div></div>
                <div class="summary-item"><span class="eyebrow">Sub-categories</span><div class="num">{{ $totalSubCategory }}</div></div>
                <div class="summary-item"><span class="eyebrow">Countries</span><div class="num">{{ $totalCountries }}</div></div>
                <div class="summary-item"><span class="eyebrow">Admins</span><div class="num">{{ $totalAdmins }}</div></div>
                <div class="summary-item"><span class="eyebrow">Today's Ads</span><div class="num">{{ $todayAds }}</div></div>
            </div>

            <!-- CHARTS -->
            <div class="row g-3">
                <div class="col-xl-6">
                    <div class="panel">
                        <div class="panel-head"><h6>Ads posted</h6><span class="note">last 6 months</span></div>
                        <div class="panel-body"><canvas id="adsTrendChart" height="200"></canvas></div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="panel">
                        <div class="panel-head"><h6>Earnings</h6><span class="note">last 6 months</span></div>
                        <div class="panel-body"><canvas id="earningsTrendChart" height="200"></canvas></div>
                    </div>
                </div>
            </div>

            <!-- CATEGORY LEDGER -->
            <div class="panel">
                <div class="panel-head"><h6>Category breakdown</h6><span class="note">sub-categories &amp; posts per category</span></div>
                <div class="panel-body">
                    <table class="cat-table">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th class="num">Sub-cats</th>
                                <th class="num">Total posts</th>
                                <th class="num">This period</th>
                                <th class="num">Share of listings</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categoryStats as $cat)
                            <tr>
                                <td>
                                    <div class="cat-name">
                                        <span class="cat-dot" style="background: {{ $cat['icon_color'] }}"></span>
                                        {{ $cat['name'] }}
                                    </div>
                                </td>
                                <td class="num">{{ $cat['subcategory_count'] }}</td>
                                <td class="num">{{ $cat['total_posts'] }}</td>
                                <td class="num">{{ $cat['posts_in_period'] }}</td>
                                <td class="num">
                                    <div class="share-cell">
                                        <div class="share-track"><div class="share-fill" style="width: {{ $cat['share_percent'] }}%"></div></div>
                                        {{ $cat['share_percent'] }}%
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="empty-note">No categories found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- GEOGRAPHY -->
            <div class="row g-3 mb-4">
                <div class="col-xl-6">
                    <div class="panel h-100">
                        <div class="panel-head"><h6>Country-wise ad posting</h6></div>
                        <div class="panel-body">
                            @if(!$hasGeoData)
                                <div class="empty-note">No <code>locations</code> column on <code>ads</code> — add one to enable this view.</div>
                            @elseif($countryWise->isEmpty())
                                <div class="empty-note">No location data for {{ $filterLabel }}</div>
                            @else
                                @foreach($countryWise->take(10) as $row)
                                <div class="geo-row">
                                    <div class="geo-name">{{ $row->country }}</div>
                                    <div class="geo-track"><div class="geo-fill" style="width: {{ ($row->total / $maxCountry) * 100 }}%"></div></div>
                                    <div class="geo-count">{{ $row->total }}</div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="panel h-100">
                        <div class="panel-head"><h6>Top cities</h6></div>
                        <div class="panel-body">
                            @if(!$hasGeoData)
                                <div class="empty-note">No <code>locations</code> column on <code>ads</code> — add one to enable this view.</div>
                            @elseif($cityWise->isEmpty())
                                <div class="empty-note">No location data for {{ $filterLabel }}</div>
                            @else
                                @foreach($cityWise as $row)
                                <div class="geo-row">
                                    <div class="geo-name">{{ $row->city }}{{ $row->country ? ', '.$row->country : '' }}</div>
                                    <div class="geo-track"><div class="geo-fill" style="width: {{ ($row->total / $maxCity) * 100 }}%"></div></div>
                                    <div class="geo-count">{{ $row->total }}</div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- RECENT ACTIVITY -->
            <div class="row g-3 mb-3">
                <div class="col-xl-6">
                    <div class="panel h-100">
                        <div class="panel-head"><h6>Recent users</h6></div>
                        <div class="panel-body">
                            <table class="flat-table">
                                <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Status</th></tr></thead>
                                <tbody>
                                    @forelse($recentUsers as $user)
                                    <tr>
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            @if($user->is_blocked)
                                                <span class="status-dot blocked">Blocked</span>
                                            @else
                                                <span class="status-dot active">Active</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="4" class="empty-note">No users found</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="panel h-100">
                        <div class="panel-head"><h6>Recent advertisements</h6></div>
                        <div class="panel-body">
                            <table class="flat-table">
                                <thead><tr><th>ID</th><th>Title</th><th>User</th><th>Date</th></tr></thead>
                                <tbody>
                                    @forelse($recentAds as $ad)
                                    <tr>
                                        <td>{{ $ad->id }}</td>
                                        <td>{{ $ad->title }}</td>
                                        <td>{{ $ad->user->name ?? '-' }}</td>
                                        <td>{{ $ad->created_at->format('d M Y') }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="4" class="empty-note">No ads found</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- QUICK ACTIONS -->
            <div class="panel">
                <div class="panel-head"><h6>Quick actions</h6></div>
                <div class="panel-body">
                    <div class="actions-row">
                        <a href="/admin/users" class="action-btn"><i class="ti ti-users"></i>Manage Users</a>
                        <a href="/admin/ads" class="action-btn"><i class="ti ti-ad"></i>Manage Ads</a>
                        <a href="/admin/admins" class="action-btn"><i class="ti ti-shield"></i>Manage Admins</a>
                        <a href="/admin/logout" class="action-btn danger"><i class="ti ti-logout"></i>Logout</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const monthLabels = @json($monthLabels);
    const adsTrend = @json($monthlyAdsTrend);
    const earningsTrend = @json($monthlyEarningsTrend);

    const tickColor = '#9C9D95';
    const gridColor = '#EEEBE2';

    new Chart(document.getElementById('adsTrendChart'), {
        type: 'line',
        data: {
            labels: monthLabels,
            datasets: [{
                data: adsTrend,
                borderColor: '#FF5A36',
                backgroundColor: 'rgba(255,90,54,0.07)',
                borderWidth: 2,
                tension: 0.3,
                fill: true,
                pointRadius: 3,
                pointBackgroundColor: '#FF5A36',
                pointBorderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0, color: tickColor, font: { size: 11 } }, grid: { color: gridColor } },
                x: { ticks: { color: tickColor, font: { size: 11 } }, grid: { display: false } }
            }
        }
    });

    new Chart(document.getElementById('earningsTrendChart'), {
        type: 'bar',
        data: {
            labels: monthLabels,
            datasets: [{
                data: earningsTrend,
                backgroundColor: '#1B1D24',
                borderRadius: 4,
                maxBarThickness: 30
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { color: tickColor, font: { size: 11 } }, grid: { color: gridColor } },
                x: { ticks: { color: tickColor, font: { size: 11 } }, grid: { display: false } }
            }
        }
    });
});
</script>

@endsection