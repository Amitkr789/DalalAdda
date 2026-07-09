<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Admin\Admin;
use App\Models\User;
use App\Models\AdsPost;
use App\Models\UserWallet;
use App\Models\Admin\Category;
use App\Models\Admin\SubCategory;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function login()
    {
        return view('admin.auth.login');
    }

    public function loginPost(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $key = Str::lower($request->email).'|'.$request->ip();

        // THROTTLE
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json([
                'message' => 'Too many login attempts. Try again after 60 seconds.'
            ], 429);
        }

        if (Auth::guard('admin')->attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {
            RateLimiter::clear($key);
            $request->session()->regenerate();

            return response()->json([
                'status' => true
            ]);
        }

        RateLimiter::hit($key, 60);

        return response()->json([
            'message' => 'Invalid Credentials'
        ], 401);
    }

    // =========================================================
    // DASHBOARD  (with date/month filters, growth %, geo & category analytics)
    // =========================================================
    public function dashboard(Request $request)
    {
        [$start, $end, $prevStart, $prevEnd, $filterLabel, $activeFilter] = $this->resolveDateRange($request);

        // ---------- CORE COUNTS (ALL TIME) ----------
        $totalUsers      = User::count();
        $totalAds        = AdsPost::count();
        $activeAds       = AdsPost::where('status', 1)->count();
        $blockedUsers    = User::where('is_blocked', 1)->count();
        $totalAdmins     = Admin::count();
        $totalCategory   = Category::count();
        $totalSubCategory = SubCategory::count();
        $walletCredits   = UserWallet::sum('credits');
        $todayAds        = AdsPost::whereDate('created_at', today())->count();

        // ---------- PERIOD COUNTS + GROWTH % ----------
        $newUsersInPeriod   = User::whereBetween('created_at', [$start, $end])->count();
        $newUsersPrevPeriod = User::whereBetween('created_at', [$prevStart, $prevEnd])->count();
        $userGrowth         = $this->growthPercent($newUsersPrevPeriod, $newUsersInPeriod);

        $adsInPeriod     = AdsPost::whereBetween('created_at', [$start, $end])->count();
        $adsPrevPeriod   = AdsPost::whereBetween('created_at', [$prevStart, $prevEnd])->count();
        $adsGrowth       = $this->growthPercent($adsPrevPeriod, $adsInPeriod);

        $walletHasDates  = Schema::hasColumn('user_wallets', 'created_at');

        $earningsInPeriod   = $walletHasDates
            ? (float) UserWallet::whereBetween('created_at', [$start, $end])->sum('credits')
            : 0;
        $earningsPrevPeriod = $walletHasDates
            ? (float) UserWallet::whereBetween('created_at', [$prevStart, $prevEnd])->sum('credits')
            : 0;
        $earningsGrowth = $this->growthPercent($earningsPrevPeriod, $earningsInPeriod);

        // ---------- CATEGORY WISE ANALYTICS ----------
        $categoryStats = Category::withCount(['subcategories', 'ads'])->get()
            ->map(function ($cat) use ($start, $end, $totalAds) {
                $postsInPeriod = AdsPost::where('category_id', $cat->id)
                    ->whereBetween('created_at', [$start, $end])
                    ->count();

                return [
                    'id'                => $cat->id,
                    'name'              => $cat->name,
                    'icon'              => $cat->icon ?: 'ti ti-tag',
                    'icon_color'        => $cat->icon_color ?: '#4338ca',
                    'subcategory_count' => $cat->subcategories_count,
                    'total_posts'       => $cat->ads_count,
                    'posts_in_period'   => $postsInPeriod,
                    'share_percent'     => $totalAds > 0 ? round(($cat->ads_count / $totalAds) * 100, 1) : 0,
                ];
            })
            ->sortByDesc('total_posts')
            ->values();

        // ---------- COUNTRY / CITY WISE AD POSTING ----------
        // The `locations` column on `ads` stores a JSON array of free-text
        // strings per ad, e.g. ["Sitamarhi, Bihar, India", "Madhupur, Jharkhand, India"]
        // formatted as "City, State, Country". We parse that instead of relying
        // on separate country/city columns, since that's where the real data lives.
        $hasLocationsColumn = Schema::hasColumn('ads', 'locations');

        $countryWise    = collect();
        $cityWise       = collect();
        $totalCountries = 0;

        if ($hasLocationsColumn) {
            $adsWithLocations = AdsPost::whereBetween('created_at', [$start, $end])
                ->whereNotNull('locations')
                ->get(['id', 'locations']);

            $countryCounts = [];
            $cityCounts    = [];

            foreach ($adsWithLocations as $ad) {
                $locs = is_array($ad->locations) ? $ad->locations : [];

                // dedupe country within a single ad so an ad targeting two
                // cities in the same country only counts once for that country
                $adCountries = [];

                foreach ($locs as $locString) {
                    if (!is_string($locString) || trim($locString) === '') {
                        continue;
                    }

                    $parts = array_values(array_filter(array_map('trim', explode(',', $locString))));

                    if (empty($parts)) {
                        continue;
                    }

                    $city    = $parts[0];
                    $state   = $parts[1] ?? null;
                    $country = end($parts);

                    if ($country) {
                        $adCountries[$country] = true;
                    }

                    $cityLabel = $state ? "{$city}, {$state}" : $city;
                    $cityCounts[$cityLabel] = ($cityCounts[$cityLabel] ?? 0) + 1;
                }

                foreach (array_keys($adCountries) as $country) {
                    $countryCounts[$country] = ($countryCounts[$country] ?? 0) + 1;
                }
            }

            arsort($countryCounts);
            arsort($cityCounts);

            $countryWise = collect($countryCounts)
                ->map(fn ($total, $country) => (object) ['country' => $country, 'total' => $total])
                ->values();

            $totalCountries = $countryWise->count();

            $cityWise = collect($cityCounts)
                ->take(10)
                ->map(fn ($total, $city) => (object) ['city' => $city, 'country' => null, 'total' => $total])
                ->values();
        }

        // ---------- MONTHLY TREND (last 6 months) ----------
        $monthLabels = [];
        $monthlyAdsTrend = [];
        $monthlyEarningsTrend = [];
        $monthlyUsersTrend = [];
        $now = Carbon::now();

        for ($i = 5; $i >= 0; $i--) {
            $mStart = $now->copy()->subMonthsNoOverflow($i)->startOfMonth();
            $mEnd   = $now->copy()->subMonthsNoOverflow($i)->endOfMonth();

            $monthLabels[] = $mStart->format('M Y');

            $monthlyAdsTrend[] = AdsPost::whereBetween('created_at', [$mStart, $mEnd])->count();

            $monthlyUsersTrend[] = User::whereBetween('created_at', [$mStart, $mEnd])->count();

            $monthlyEarningsTrend[] = $walletHasDates
                ? (float) UserWallet::whereBetween('created_at', [$mStart, $mEnd])->sum('credits')
                : 0;
        }

        // ---------- RECENT TABLES ----------
        $recentUsers = User::latest()->take(5)->get();
        $recentAds   = AdsPost::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', [
            'totalUsers'        => $totalUsers,
            'newUsersInPeriod'  => $newUsersInPeriod,
            'userGrowth'        => $userGrowth,

            'totalAds'          => $totalAds,
            'adsInPeriod'       => $adsInPeriod,
            'adsGrowth'         => $adsGrowth,
            'activeAds'         => $activeAds,

            'blockedUsers'      => $blockedUsers,
            'totalAdmins'       => $totalAdmins,
            'totalCategory'     => $totalCategory,
            'totalSubCategory'  => $totalSubCategory,
            'todayAds'          => $todayAds,

            'walletCredits'     => $walletCredits,
            'earningsInPeriod'  => $earningsInPeriod,
            'earningsGrowth'    => $earningsGrowth,

            'categoryStats'     => $categoryStats,

            'countryWise'       => $countryWise,
            'totalCountries'    => $totalCountries,
            'cityWise'          => $cityWise,
            'hasGeoData'        => $hasLocationsColumn,

            'monthLabels'       => $monthLabels,
            'monthlyAdsTrend'   => $monthlyAdsTrend,
            'monthlyUsersTrend' => $monthlyUsersTrend,
            'monthlyEarningsTrend' => $monthlyEarningsTrend,

            'recentUsers'       => $recentUsers,
            'recentAds'         => $recentAds,

            'filterLabel'       => $filterLabel,
            'activeFilter'      => $activeFilter,
            'startDate'         => $start->format('Y-m-d'),
            'endDate'           => $end->format('Y-m-d'),
        ]);
    }

    /**
     * Resolve the date range (current + previous period for growth %) based on the
     * `filter` query param: today | this_week | this_month | last_month | this_year | custom
     */
    private function resolveDateRange(Request $request): array
    {
        $filter = $request->get('filter', 'this_month');
        $now    = Carbon::now();

        switch ($filter) {
            case 'today':
                $start     = $now->copy()->startOfDay();
                $end       = $now->copy()->endOfDay();
                $prevStart = $now->copy()->subDay()->startOfDay();
                $prevEnd   = $now->copy()->subDay()->endOfDay();
                $label     = 'Today';
                break;

            case 'this_week':
                $start     = $now->copy()->startOfWeek();
                $end       = $now->copy()->endOfWeek();
                $prevStart = $now->copy()->subWeek()->startOfWeek();
                $prevEnd   = $now->copy()->subWeek()->endOfWeek();
                $label     = 'This Week';
                break;

            case 'last_month':
                $start     = $now->copy()->subMonthNoOverflow()->startOfMonth();
                $end       = $now->copy()->subMonthNoOverflow()->endOfMonth();
                $prevStart = $now->copy()->subMonthsNoOverflow(2)->startOfMonth();
                $prevEnd   = $now->copy()->subMonthsNoOverflow(2)->endOfMonth();
                $label     = 'Last Month';
                break;

            case 'this_year':
                $start     = $now->copy()->startOfYear();
                $end       = $now->copy()->endOfYear();
                $prevStart = $now->copy()->subYear()->startOfYear();
                $prevEnd   = $now->copy()->subYear()->endOfYear();
                $label     = 'This Year';
                break;

            case 'custom':
                $start = $request->filled('from')
                    ? Carbon::parse($request->from)->startOfDay()
                    : $now->copy()->startOfMonth();
                $end = $request->filled('to')
                    ? Carbon::parse($request->to)->endOfDay()
                    : $now->copy()->endOfMonth();

                if ($start->greaterThan($end)) {
                    [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
                }

                $days      = max(1, $start->diffInDays($end));
                $prevStart = $start->copy()->subDays($days + 1)->startOfDay();
                $prevEnd   = $start->copy()->subDay()->endOfDay();
                $label     = $start->format('d M Y') . ' - ' . $end->format('d M Y');
                break;

            case 'this_month':
            default:
                $filter    = 'this_month';
                $start     = $now->copy()->startOfMonth();
                $end       = $now->copy()->endOfMonth();
                $prevStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
                $prevEnd   = $now->copy()->subMonthNoOverflow()->endOfMonth();
                $label     = 'This Month';
                break;
        }

        return [$start, $end, $prevStart, $prevEnd, $label, $filter];
    }

    /**
     * % growth between two numeric values (previous -> current).
     */
    private function growthPercent($previous, $current): float
    {
        $previous = (float) $previous;
        $current  = (float) $current;

        if ($previous == 0.0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login');
    }

   public function account()
{
    $admins  = Admin::latest()->get();
    $modules = Admin::availableModules();

    return view('admin.pages.Account', compact('admins', 'modules'));
}

    // =========================
    // VIEW SINGLE ADMIN
    // =========================
    public function view($id)
{
    $admin = Admin::find($id);

    return response()->json([
        'status'  => true,
        'data'    => $admin,
        'modules' => Admin::availableModules(),
    ]);
}

    // =========================
    // CREATE ADMIN
    // =========================
    public function store(Request $request)
{
    $request->validate([
        'name'            => 'required',
        'email'           => 'required|email|unique:admins,email',
        'password'        => 'required|min:6',
        'is_super_admin'  => 'nullable|boolean',
        'permissions'     => 'array',
        'permissions.*'   => 'string|in:' . implode(',', array_keys(Admin::availableModules())),
    ]);

    $isSuper = $request->boolean('is_super_admin');

    Admin::create([
        'name'           => $request->name,
        'email'          => $request->email,
        'password'       => Hash::make($request->password),
        'is_super_admin' => $isSuper,
        'permissions'    => $isSuper ? [] : ($request->permissions ?? []),
    ]);

    return response()->json([
        'status'  => true,
        'message' => 'Admin created successfully'
    ]);
}

    // =========================
    // UPDATE ADMIN
    // =========================
    public function update(Request $request, $id)
{
    $admin = Admin::find($id);

    if (!$admin) {
        return response()->json([
            'status'  => false,
            'message' => 'Admin not found'
        ]);
    }

    $request->validate([
        'name'            => 'required',
        'email'           => 'required|email|unique:admins,email,' . $id,
        'is_super_admin'  => 'nullable|boolean',
        'permissions'     => 'array',
        'permissions.*'   => 'string|in:' . implode(',', array_keys(Admin::availableModules())),
    ]);

    $isSuper = $request->boolean('is_super_admin');

    $admin->name           = $request->name;
    $admin->email          = $request->email;
    $admin->is_super_admin = $isSuper;
    $admin->permissions    = $isSuper ? [] : ($request->permissions ?? []);

    if ($request->password) {
        $admin->password = Hash::make($request->password);
    }

    $admin->save();

    return response()->json([
        'status'  => true,
        'message' => 'Admin updated successfully'
    ]);
}

    // =========================
    // DELETE ADMIN
    // =========================
    public function delete($id)
    {
        $admin = Admin::find($id);

        if (!$admin) {
            return response()->json([
                'status' => false,
                'message' => 'Admin not found'
            ]);
        }

        // SELF DELETE STOP
        if (Auth::guard('admin')->id() == $id) {
            return response()->json([
                'status' => false,
                'message' => 'You cannot delete yourself'
            ]);
        }

        $admin->delete();

        return response()->json([
            'status' => true,
            'message' => 'Admin deleted successfully'
        ]);
    }
}
