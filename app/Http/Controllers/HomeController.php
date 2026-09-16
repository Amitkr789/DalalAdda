<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Subscription;
use App\Models\AdsPost;
use App\Models\UserWallet;
use App\Models\Analytics;
use Carbon\Carbon;
use App\Models\WalletTransaction;
use App\Models\User;
use App\Models\Admin\Category;
use App\Models\Admin\Keyword;
use App\Models\Admin\SubCategory;
use Illuminate\Validation\Rule;
use App\Models\Admin\State;
use App\Models\Admin\Country;
use App\Models\Admin\City;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;
use Twilio\Rest\Client;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use App\Models\AdsFieldValue;

class HomeController extends Controller
{
    public function CreateAds(){
             $plans = Subscription::where('status',1)
        ->orderBy('amount','asc')
        ->get();
    $keywords = Keyword::where('status',1)->get();
    $countries = Country::where('status', 'active')
    ->orderBy('name')
    ->get();
    $categories = Category::latest()->get();
    return view('createad', compact(
        'plans',
        'keywords',
        'categories',
        'countries',
    ));

    }
    // Home blade
public function home()
{
    $mumbai = AdsPost::with('user')
        ->get()
        ->filter(function ($item) {
            if (!is_array($item->locations)) return false;

            foreach ($item->locations as $loc) {
                if (str_contains($loc, 'Mumbai')) {
                    return true;
                }
            }
            return false;
        });

        $delhi = AdsPost::with('user')
        ->get()
        ->filter(function ($item) {
            if (!is_array($item->locations)) return false;

            foreach ($item->locations as $loc) {
                if (str_contains($loc, 'Delhi')) {
                    return true;
                }
            }
            return false;
        });

        $kolkata = AdsPost::with('user')
        ->get()
        ->filter(function ($item) {
            if (!is_array($item->locations)) return false;

            foreach ($item->locations as $loc) {
                if (str_contains($loc, 'Kolkata')) {
                    return true;
                }
            }
            return false;
        });
       $categories = Category::where(
                    'is_featured',1
                )
                ->withCount('ads')
                ->orderBy(
                    'featured_order',
                    'asc'
                )
                ->limit(8)
                ->get();
                $featuredAds = AdsPost::where('is_featured', 1)
    ->where('status', 'active')
    // ── SIRF WAHI ADS JINKA SLOT ABHI EXPIRE NAHI HUA ──
    ->whereExists(function ($query) {
        $query->select(DB::raw(1))
            ->from('ad_slots')
            ->whereColumn('ad_slots.ad_id', 'ads.id')
            ->where('ad_slots.end_time', '>=', now());
    })
    // ── LATEST WALA SABSE PEHLE ──
    ->latest('id')
    ->take(8)
    ->get();

             $allAds = AdsPost::where('status', 'active')->get();
$cityCounts = [];

foreach ($allAds as $ad) {
    if (!is_array($ad->locations)) continue;

    foreach ($ad->locations as $location) {
        // "Bharuch, Gujarat, India" → "Bharuch"
        $cityName = ucwords(strtolower(trim(explode(',', $location)[0])));
        if (!$cityName) continue;

        $cityCounts[$cityName] = ($cityCounts[$cityName] ?? 0) + 1;
    }
}

arsort($cityCounts);

// DB se slugs nikalo
$cityNames  = array_keys($cityCounts);
$cityModels = \App\Models\Admin\City::whereIn('name', $cityNames)
                ->get()
                ->keyBy('name');

$cities = collect($cityCounts)
    ->map(function ($count, $name) use ($cityModels) {
        return [
            'name'  => $name,
            'count' => $count,
            'slug'  => $cityModels[$name]->slug ?? \Illuminate\Support\Str::slug($name),
        ];
    })
    ->take(32);

// Latest published posts for the homepage "From the Blog" strip.
$blogPosts = \App\Models\BlogPost::published()
                ->with('category')
                ->latest('published_at')
                ->take(4)
                ->get();

return view(
    'home',
    [

        'featuredAds' => $featuredAds,
        'categories' => $categories,
        'cities'  => $cities,
        'blogPosts' => $blogPosts,
    ]
);
}


public function Profile($slug)
{
    $ad = AdsPost::with([
            'category',
            'user'
        ])
        ->where('slug', $slug)
        ->firstOrFail();

    // ── Locations ke liye city slugs nikalo ──
    $mappedLocations = collect($ad->locations ?? [])->map(function ($loc) {
        $cityName = trim(explode(',', $loc)[0]);
        $city     = City::where('name', $cityName)->first();
        return [
            'full' => $loc,
            'name' => $cityName,
            'slug' => $city ? $city->slug : Str::slug($cityName),
        ];
    });

    $relatedAds = AdsPost::where('category_id', $ad->category_id)
        ->where('id', '!=', $ad->id)
        ->where('status', 'active')
        ->latest()
        ->take(4)
        ->get();

    return view('profile', compact('ad', 'relatedAds', 'mappedLocations'));
}

   public function Userdashboard()
{
    $userId = auth()->id();

    $types = ['connect', 'whatsapp', 'call'];

    $data = [];

    foreach ($types as $type) {

        // TOTAL
        $total = Analytics::where('user_id', $userId)
            ->where('type', $type)
            ->sum('count');

        // THIS WEEK
        $thisWeek = Analytics::where('user_id', $userId)
            ->where('type', $type)
            ->whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])
            ->sum('count');

        // LAST WEEK
        $lastWeek = Analytics::where('user_id', $userId)
            ->where('type', $type)
            ->whereBetween('created_at', [
                Carbon::now()->subWeek()->startOfWeek(),
                Carbon::now()->subWeek()->endOfWeek()
            ])
            ->sum('count');

        // GROWTH
        if ($lastWeek > 0) {

            $growth =
                (($thisWeek - $lastWeek)
                / $lastWeek) * 100;

        } else {

            $growth = 0;
        }

        $data[$type] = [
            'total' => $total,
            'growth' => $growth
        ];
    }

    $plans = Subscription::where('status',1)
        ->orderBy('amount','asc')
        ->get();
    $keywords = Keyword::where('status',1)->get();
    $countries = Country::where('status', 'active')
    ->orderBy('name')
    ->get();
    $categories = Category::latest()->get();

	$userId = auth()->id();

/*
=====================================
TOTAL ADS
=====================================
*/

$totalAds = AdsPost::where(
    'user_id',
    $userId
)->count();

/*
=====================================
ACTIVE ADS
=====================================
*/
$activeAds = AdsPost::where('user_id', $userId)
    ->where('status', 'active')
    ->whereExists(function ($query) {
        $query->select(DB::raw(1))
            ->from('ad_slots')
            ->whereColumn('ad_slots.ad_id', 'ads.id')
            ->where('ad_slots.start_time', '<=', now())
            ->where('ad_slots.end_time', '>=', now());
    })
    ->count();

/*
=====================================
EXPIRED ADS
=====================================
*/

$expiredAds = AdsPost::where('user_id', $userId)
    ->whereExists(function ($query) {
        $query->select(DB::raw(1))
            ->from('ad_slots')
            ->whereColumn('ad_slots.ad_id', 'ads.id')
            ->where('ad_slots.end_time', '<', now());
    })
    ->count();

$scheduledAds = AdsPost::where('user_id', $userId)
    ->whereExists(function ($query) {
        $query->select(DB::raw(1))
            ->from('ad_slots')
            ->whereColumn('ad_slots.ad_id', 'ads.id')
            ->where('ad_slots.start_time', '>', now());
    })
    ->count();


$activeAdsView =AdsPost::where('user_id', $userId)
    ->where('status', 'active')->latest()->take(1)
    ->get();
// ── SLOT INFO ATTACH (Published Ads section ke liye) ──
foreach ($activeAdsView as $adItem) {
    $slot = $this->getSlotSummary($adItem->id);
    $adItem->activeSlot = $slot;

    if (!$slot) {
        $adItem->ad_status = 'free';
    } else {
        $start = Carbon::parse($slot->start_time);
        $end   = Carbon::parse($slot->end_time);

        if (now()->lt($start)) {
            $adItem->ad_status = 'scheduled';
        } elseif (now()->between($start, $end)) {
            $adItem->ad_status = 'active';
        } else {
            $adItem->ad_status = 'expired';
        }
    }
}

    return view('dashboard', compact(
        'plans',
        'data',
        'keywords',
        'categories',
        'countries',
	'totalAds',
    	'activeAds',
    	'expiredAds',
	'scheduledAds',
    'activeAdsView'
    ));

}

public function store(Request $request)
{
    $request->validate([
        'title'            => 'required',
        'description'      => 'required',
        'phone_number'     => 'required',
        'whatsapp_number'  => 'required',
        'images.*'         => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        'category_id'      => 'required',
        'subcategory_id'   => 'required',
        'subscription_id'  => 'nullable|numeric',
    ]);

    DB::beginTransaction();

    try {

        // ─────────────────────────────────────────────
        // IMAGE UPLOAD
        // ─────────────────────────────────────────────
        $uploadedImages = [];
        $uploadPath     = $_SERVER['DOCUMENT_ROOT'] . '/uploads/ads';

        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

       if ($request->hasFile('images')) {
    foreach ($request->file('images') as $image) {

        $response = Http::timeout(30)->attach(
            'media', file_get_contents($image->getRealPath()), $image->getClientOriginalName()
        )->post('https://api.sightengine.com/1.0/check.json', [
            'models'     => 'nudity-2.1',
            'api_user'   => config('services.sightengine.user'),
            'api_secret' => config('services.sightengine.secret'),
        ]);

        // FAIL-CLOSED: API call hi fail ho gayi toh block karo
        if ($response->failed()) {
            \Log::error('Sightengine moderation API failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Image could not be verified right now, please try again.'
            ]);
        }

        $json = $response->json();

        // Agar response structure hi expected nahi hai, unsafe treat karo
        if (($json['status'] ?? null) !== 'success' || !isset($json['nudity'])) {
            \Log::warning('Sightengine unexpected response', ['response' => $json]);
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Image could not be verified right now, please try again.'
            ]);
        }

        $nudity = $json['nudity'];

        // nudity-2.1 model categories: sexual_activity, sexual_display, erotica,
        // very_suggestive, suggestive, mildly_suggestive — sab 0 (safe) se 1 (unsafe) ke beech
        $explicitScore = max(
            $nudity['sexual_activity']  ?? 0,
            $nudity['sexual_display']   ?? 0,
            $nudity['erotica']          ?? 0,
            $nudity['very_suggestive']  ?? 0
        );

        // Threshold 0.5 rakha hai - adjust kar sakte ho zarurat ke hisaab se
        if ($explicitScore >= 0.5) {
            \Log::info('Image blocked - nudity detected', ['scores' => $nudity]);
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Adult/Nudity image is not allowed.'
            ]);
        }

        // Image safe → save it
        $imageName = time() . '_' . rand(1000, 9999) . '.' . $image->getClientOriginalExtension();
        $image->move($uploadPath, $imageName);
        $this->addWatermark($imageName);
        $uploadedImages[] = $imageName;
    }
}



        // ─────────────────────────────────────────────
        // META KEYWORDS
        // ─────────────────────────────────────────────
        $metaKeywords = $request->meta_keywords;
        if (!is_array($metaKeywords)) {
            $metaKeywords = [];
        }

        // ─────────────────────────────────────────────
        // SLUG + PCK
        // ─────────────────────────────────────────────
        $slug = Str::slug($request->title) . '-' . Str::lower(Str::random(8));
        $pck  = substr(md5(time()), 0, 6);

        // ─────────────────────────────────────────────
        // INSERT AD  (status = 3 → draft)
        // ─────────────────────────────────────────────
        $ad = AdsPost::create([
            'user_id'        => Auth::id(),
            'category_id'    => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'title'          => $request->title,
            'description'    => $request->description,
            'keyword'        => $request->keyword,
            'services'       => $request->services,
            'attention_to'   => $request->attention_to,
            'places'         => $request->places,
            'locations'      => $this->cleanLocations($request->locations),
            'social_links'   => $request->social_links,
            'images'         => $uploadedImages,
            'phone_number'   => $request->phone_number,
            'whatsapp_number'=> $request->whatsapp_number,
            'subscription_id'=> null,
            'meta_keywords'  => $metaKeywords,
            'ad_type'        => 'free',
            'slug'           => $slug,
            'pck'            => $pck,
            'telegram' => $request->telegram_number,
            'is_featured'    => 0,
            'credits'        => 0,
            'status'         => 'active',   // draft — user must visit /promote/{pck} next
        ]);

            // ─────────────────────────────────────────────
// SAVE EXTRA DYNAMIC FIELDS (text/select/checkbox/etc.)
// ─────────────────────────────────────────────
if ($request->has('extra_fields') && is_array($request->extra_fields)) {
    foreach ($request->extra_fields as $fieldId => $value) {
        \App\Models\AdsFieldValue::updateOrCreate(
            ['ad_id' => $ad->id, 'field_id' => $fieldId],
            ['value' => $value]
        );
    }
}

// ─────────────────────────────────────────────
// SAVE EXTRA FIELD FILE UPLOADS (type = file)
// ─────────────────────────────────────────────
if ($request->hasFile('extra_fields')) {
    $extraFieldsPath = $_SERVER['DOCUMENT_ROOT'] . '/uploads/ads_fields';
    if (!file_exists($extraFieldsPath)) {
        mkdir($extraFieldsPath, 0775, true);
    }

    foreach ($request->file('extra_fields') as $fieldId => $file) {
        if ($file && $file->isValid()) {
            $fileName = time() . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
            $file->move($extraFieldsPath, $fileName);

            \App\Models\AdsFieldValue::updateOrCreate(
                ['ad_id' => $ad->id, 'field_id' => $fieldId],
                ['value' => $fileName]
            );
        }
    }
}
        DB::commit();


        session()->forget('changed_ad_phone_number');

        return response()->json([
            'status'  => true,
            'message' => 'Ad saved as draft',
            'pck'     => $pck,
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status'  => false,
            'message' => $e->getMessage(),
        ]);
    }
}
        public function myAds()
        {

            $ads = AdsPost::where(
                    'user_id',
                    Auth::id()
                )
                ->latest()
                ->get();

            return response()->json([

                'status' => true,
                'data' => $ads

            ]);

        }
         public function singleAds(Request $request)
{
    $ads = AdsPost::where(
            'id',
            $request->single_ads
        )
        ->first();

    // ANALYTICS
    $slot = DB::table('ad_slots')
        ->where('ad_id', $ads->id)
        ->first();
    $connections = Analytics::where('ad_id', $ads->id)
        ->where('type', 'connect')
        ->sum('count');

    $whatsapp = Analytics::where('ad_id', $ads->id)
        ->where('type', 'whatsapp')
        ->sum('count');

    $calls = Analytics::where('ad_id', $ads->id)
        ->where('type', 'call')
        ->sum('count');

    $interactions =
        $connections +
        $whatsapp +
        $calls;

    return response()->json([

        'status' => true,
        'data' => $ads,
        'slot' => $slot,
        'analytics' => [

            'connections' => $connections,
            'whatsapp' => $whatsapp,
            'calls' => $calls,
            'interactions' => $interactions

        ]

    ]);
}
        public function deleteAd($id)
        {
            $ad = AdsPost::where(
                    'id',
                    $id
                )
                ->where(
                    'user_id',
                    Auth::id()
                )
                ->first();

            if(!$ad){

                return response()->json([

                    'status' => false,
                    'message' => 'Advertisement not found'

                ]);

            }

            // DELETE IMAGES
            // DELETE IMAGES
if($ad->images){

    $images = $ad->images ?? [];

    // AGAR STRING HAI TO JSON DECODE
    if(is_string($images)){

        $images = json_decode(
            $images,
            true
        );

    }

    if(is_array($images)){

        foreach($images as $img){

             $path = $_SERVER['DOCUMENT_ROOT'] .
            '/uploads/ads/' . $img;

            if(file_exists($path)){

                unlink($path);

            }

        }

    }

}

            // DELETE DATABASE
            $ad->delete();

            return response()->json([

                'status' => true,
                'message' => 'Advertisement deleted successfully'

            ]);
        }
        // ======================================
// UPDATE AD
// ======================================
public function updateAd(Request $request)
{
    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'phone_number' => 'required',
        'whatsapp_number' => 'required',
        'category_id' => 'required',
        'subcategory_id' => 'required',
        'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    try {
        $ad = AdsPost::findOrFail($request->ad_id);

        /*
        ==========================================
        NEW IMAGE MODERATION + UPLOAD (pehle yeh karo,
        taaki reject hone par purani images safe rahein)
        ==========================================
        */
        $newImages = [];
        $uploadPath = $_SERVER['DOCUMENT_ROOT'] . '/uploads/ads';

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {

                $response = Http::timeout(30)->attach(
                    'media', file_get_contents($image->getRealPath()), $image->getClientOriginalName()
                )->post('https://api.sightengine.com/1.0/check.json', [
                    'models'     => 'nudity-2.1',
                    'api_user'   => config('services.sightengine.user'),
                    'api_secret' => config('services.sightengine.secret'),
                ]);

                // FAIL-CLOSED: API call fail ho gayi toh block karo
                if ($response->failed()) {
                    \Log::error('Sightengine moderation API failed (updateAd)', [
                        'status' => $response->status(),
                        'body'   => $response->body(),
                    ]);
                    return response()->json([
                        'status'  => false,
                        'message' => 'Image could not be verified right now, please try again.'
                    ]);
                }

                $json = $response->json();

                if (($json['status'] ?? null) !== 'success' || !isset($json['nudity'])) {
                    \Log::warning('Sightengine unexpected response (updateAd)', ['response' => $json]);
                    return response()->json([
                        'status'  => false,
                        'message' => 'Image could not be verified right now, please try again.'
                    ]);
                }

                $nudity = $json['nudity'];

                $explicitScore = max(
                    $nudity['sexual_activity']  ?? 0,
                    $nudity['sexual_display']   ?? 0,
                    $nudity['erotica']          ?? 0,
                    $nudity['very_suggestive']  ?? 0
                );

                if ($explicitScore >= 0.5) {
                    \Log::info('Image blocked - nudity detected (updateAd)', ['scores' => $nudity]);
                    return response()->json([
                        'status'  => false,
                        'message' => 'Adult/Nudity image is not allowed.'
                    ]);
                }

                // Image safe → save it
                $imageName = time() . '_' . rand(1000, 9999) . '.' . $image->getClientOriginalExtension();
                $image->move($uploadPath, $imageName);
                $this->addWatermark($imageName);
                $newImages[] = $imageName;
            }
        }

        /*
        ==========================================
        OLD IMAGES
        ==========================================
        */
        $oldImages = $ad->images ?? [];

        /*
        ==========================================
        REMOVE IMAGES (ab safe hai, kyunki naye images
        already verify ho chuke hain)
        ==========================================
        */
        $removedImages = $request->removed_images ?? [];
        if (!empty($removedImages)) {
            foreach ($removedImages as $img) {
                $path = $_SERVER['DOCUMENT_ROOT'] . '/uploads/ads/' . $img;
                if (file_exists($path)) {
                    unlink($path);
                }
            }
            $oldImages = array_values(
                array_diff($oldImages, $removedImages)
            );
        }

        /*
        ==========================================
        MERGE IMAGES
        ==========================================
        */
        $finalImages = array_merge($oldImages, $newImages);

        /*
        ==========================================
        META KEYWORDS
        ==========================================
        */
        $metaKeywords = $request->meta_keywords;
        if (!is_array($metaKeywords)) {
            $metaKeywords = [];
        }

        /*
        ==========================================
        SOCIAL LINKS
        ==========================================
        */
        $socialLinks = $request->social_links ?? [];

        /*
        ==========================================
        UPDATE
        ==========================================
        */
        $ad->update([
            'title'           => $request->title,
            'description'     => $request->description,
            'phone_number'    => $request->phone_number,
            'whatsapp_number' => $request->whatsapp_number,
            'category_id'     => $request->category_id,
            'subcategory_id'  => $request->subcategory_id,
            'meta_keywords'   => $metaKeywords,
            'locations'       => $request->locations ?? [],
            'images'          => $finalImages,
            'social_links'    => $socialLinks,
            'telegram'        => $request->telegram_number,
        ]);
        // ── EXTRA DYNAMIC FIELDS UPDATE ──
if ($request->has('extra_fields') && is_array($request->extra_fields)) {
    foreach ($request->extra_fields as $fieldId => $value) {
        \App\Models\AdsFieldValue::updateOrCreate(
            ['ad_id' => $ad->id, 'field_id' => $fieldId],
            ['value' => $value]
        );
    }
}

if ($request->hasFile('extra_fields')) {
    $extraFieldsPath = $_SERVER['DOCUMENT_ROOT'] . '/uploads/ads_fields';
    if (!file_exists($extraFieldsPath)) {
        mkdir($extraFieldsPath, 0775, true);
    }

    foreach ($request->file('extra_fields') as $fieldId => $file) {
        if ($file && $file->isValid()) {
            $fileName = time() . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
            $file->move($extraFieldsPath, $fileName);

            \App\Models\AdsFieldValue::updateOrCreate(
                ['ad_id' => $ad->id, 'field_id' => $fieldId],
                ['value' => $fileName]
            );
        }
    }
}

        session()->forget('changed_ad_phone_number');

        return response()->json([
            'status'  => true,
            'message' => 'Ad updated successfully'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => false,
            'message' => $e->getMessage()
        ]);
    }
}

public function addWatermark($imageName)
{
    // ORIGINAL IMAGE PATH
    $imagePath = $_SERVER['DOCUMENT_ROOT'].'/uploads/ads/' . $imageName;

    // LOGO PATH
    $watermarkPath = $_SERVER['DOCUMENT_ROOT'].'/img/logos.png';

    // IMAGE EXTENSION
    $extension = strtolower(
        pathinfo($imagePath, PATHINFO_EXTENSION)
    );

    // CHECK FILE EXISTS
    if(!file_exists($imagePath)){
        return false;
    }

    // CREATE IMAGE FROM FILE
    switch ($extension) {

        case 'jpg':
        case 'jpeg':
            $mainImage = imagecreatefromjpeg($imagePath);
            break;

        case 'png':
            $mainImage = imagecreatefrompng($imagePath);
            break;

        case 'webp':
            $mainImage = imagecreatefromwebp($imagePath);
            break;

        default:
            return false;
    }

    // LOAD WATERMARK PNG
    $watermark = imagecreatefrompng($watermarkPath);

    // IMAGE SIZE
    $mainWidth  = imagesx($mainImage);
    $mainHeight = imagesy($mainImage);

    // WATERMARK SIZE
    $watermarkWidth  = imagesx($watermark);
    $watermarkHeight = imagesy($watermark);

    // RESIZE WATERMARK
    $newWatermarkWidth  = 180;

    $newWatermarkHeight = (
        $watermarkHeight / $watermarkWidth
    ) * $newWatermarkWidth;

    $resizedWatermark = imagecreatetruecolor(
        $newWatermarkWidth,
        $newWatermarkHeight
    );

    // TRANSPARENCY
    imagealphablending($resizedWatermark, false);
    imagesavealpha($resizedWatermark, true);

    imagecopyresampled(
        $resizedWatermark,
        $watermark,
        0,
        0,
        0,
        0,
        $newWatermarkWidth,
        $newWatermarkHeight,
        $watermarkWidth,
        $watermarkHeight
    );

    // POSITION
    $x = $mainWidth - $newWatermarkWidth - 20;
    $y = $mainHeight - $newWatermarkHeight - 20;

    // APPLY WATERMARK
    imagecopy(
        $mainImage,
        $resizedWatermark,
        $x,
        $y,
        0,
        0,
        $newWatermarkWidth,
        $newWatermarkHeight
    );

    // SAVE IMAGE
    switch ($extension) {

        case 'jpg':
        case 'jpeg':
            imagejpeg($mainImage, $imagePath, 90);
            break;

        case 'png':
            imagepng($mainImage, $imagePath);
            break;

        case 'webp':
            imagewebp($mainImage, $imagePath, 90);
            break;
    }

    // CLEAR MEMORY
    imagedestroy($mainImage);
    imagedestroy($watermark);
    imagedestroy($resizedWatermark);

    return true;
}
// SEARCH
// ======================================================
// UNIVERSAL SEARCH — top search bar ke liye (free text)
// Advance filter (search()) ko bilkul touch nahi kiya.
// Ad rotation logic hubahu same hai, sirf filter alag hai,
// isliye rotation ka cache-key bhi alag rakha hai
// (ad_rotation_search_*) taaki advance-search ke rotation
// se mix na ho.
// ======================================================
public function universalSearch(Request $request)
{
    $currentTime = now();
    $query = trim((string) $request->get('q', ''));

    /*
    =====================================
    TEXT FILTER
    — title, description, keyword, category,
      subcategory, location — sabme dhundo
    =====================================
    */
    $applyFilters = function ($queryBuilder) use ($query) {

        if ($query === '') return $queryBuilder;

        $like         = '%' . $query . '%';
        $locationTerm = '%' . strtolower($query) . '%';

        return $queryBuilder->where(function ($sub) use ($like, $locationTerm) {
            $sub->where('ads.title', 'like', $like)
                ->orWhere('ads.description', 'like', $like)
                ->orWhere('ads.keyword', 'like', $like)
                ->orWhereRaw(
                    "JSON_SEARCH(LOWER(ads.locations), 'one', ?) IS NOT NULL",
                    [$locationTerm]
                )
                ->orWhereHas('category', function ($c) use ($like) {
                    $c->where('name', 'like', $like);
                })
                ->orWhereHas('subcategory', function ($c) use ($like) {
                    $c->where('name', 'like', $like);
                });
        });
    };

    /*
    =====================================
    ACTIVE SLOT SCOPE — search() jaisa hi
    =====================================
    */
    $activeSlotScope = function ($queryBuilder) use ($currentTime) {
        $queryBuilder
            ->join('ad_slots', 'ads.id', '=', 'ad_slots.ad_id')
            ->where('ad_slots.start_time', '<=', $currentTime)
            ->where('ad_slots.end_time',   '>=', $currentTime);
    };

    /*
    =====================================
    BOOST ROTATION ENGINE — search() se hubahu COPY,
    logic bilkul chhua nahi
    =====================================
    */
    $applyRotation = function ($ads, $groupKey) {

        if ($ads->isEmpty()) return collect();

        $pool = [];
        foreach ($ads as $ad) {
            $boost = max(1, min((int)($ad->slot_boost ?? 1), 20));
            for ($i = 0; $i < $boost; $i++) {
                $pool[] = $ad->id;
            }
        }

        $poolSize = count($pool);
        $cacheKey = 'ad_rotation_search_' . $groupKey;

        if (!Cache::has($cacheKey)) {
            Cache::put($cacheKey, 0, now()->endOfDay());
        }

        $currentIndex = Cache::increment($cacheKey);

        if ($currentIndex > $poolSize) {
            Cache::put($cacheKey, 1, now()->endOfDay());
            $currentIndex = 1;
        }

        $topAdId   = $pool[($currentIndex - 1) % $poolSize];
        $topAd     = $ads->firstWhere('id', $topAdId);
        $restOfAds = $ads->filter(fn($ad) => $ad->id !== $topAdId)->values();

        return collect([$topAd])->merge($restOfAds);
    };

    /*
    =====================================
    1. TOP ADS
    =====================================
    */
    $topAdsQuery = AdsPost::query()
        ->with(['user', 'category', 'subcategory'])
        ->where('ads.status', 'active')
        ->where('ads.approval_status', 'approved')
        ->join('keywords', 'ads.subscription_id', '=', 'keywords.id')
        ->where('keywords.plan_key', 'top');

    $activeSlotScope($topAdsQuery);
    $applyFilters($topAdsQuery);

    $topAds = $applyRotation(
        $topAdsQuery->select('ads.*', 'ad_slots.boost as slot_boost')
            ->orderBy('ad_slots.boost', 'desc')
            ->orderBy('ads.id', 'desc')
            ->get(),
        'top'
    );

    /*
    =====================================
    2. VVIP ADS
    =====================================
    */
    $vvipAdsQuery = AdsPost::query()
        ->with(['user', 'category', 'subcategory'])
        ->where('ads.status', 'active')
        ->where('ads.approval_status', 'approved')
        ->join('keywords', 'ads.subscription_id', '=', 'keywords.id')
        ->where('keywords.plan_key', 'combo');

    $activeSlotScope($vvipAdsQuery);
    $applyFilters($vvipAdsQuery);

    $vvipAds = $applyRotation(
        $vvipAdsQuery->select('ads.*', 'ad_slots.boost as slot_boost')
            ->orderBy('ad_slots.boost', 'desc')
            ->orderBy('ads.id', 'desc')
            ->get(),
        'combo'
    );

    /*
    =====================================
    3. PREMIUM ADS
    =====================================
    */
    $premiumAdsQuery = AdsPost::query()
        ->with(['user', 'category', 'subcategory'])
        ->where('ads.status', 'active')
        ->where('ads.approval_status', 'approved')
        ->join('keywords', 'ads.subscription_id', '=', 'keywords.id')
        ->where('keywords.plan_key', 'premium');

    $activeSlotScope($premiumAdsQuery);
    $applyFilters($premiumAdsQuery);

    $premiumAds = $applyRotation(
        $premiumAdsQuery->select('ads.*', 'ad_slots.boost as slot_boost')
            ->orderBy('ad_slots.boost', 'desc')
            ->orderBy('ads.id', 'desc')
            ->get(),
        'premium'
    );

    /*
    =====================================
    EXCLUDE PAID FROM FREE
    =====================================
    */
    $excludeIds = collect()
        ->merge($topAds->pluck('id'))
        ->merge($vvipAds->pluck('id'))
        ->merge($premiumAds->pluck('id'))
        ->unique()
        ->toArray();

    /*
    =====================================
    4. FREE ADS
    =====================================
    */
    $freeAdsQuery = AdsPost::query()
        ->with(['user', 'category', 'subcategory'])
        ->where('ads.status', 'active')
        ->where('ads.approval_status', 'approved')
        ->whereNotIn('ads.id', $excludeIds);

    $applyFilters($freeAdsQuery);

    $freeAds = $freeAdsQuery->latest('ads.id')->get();

    /*
    =====================================
    FINAL MERGE + PAGINATION — search() jaisa hi
    =====================================
    */
    $mergedAds = collect()
        ->merge($topAds)
        ->merge($vvipAds)
        ->merge($premiumAds)
        ->merge($freeAds);

    $page    = request()->page ?? 1;
    $perPage = 20;

    $pagedData = $mergedAds->slice(($page - 1) * $perPage, $perPage)->values();

    $ads = new LengthAwarePaginator(
        $pagedData,
        $mergedAds->count(),
        $perPage,
        $page,
        [
            'path'  => request()->url(),
            'query' => request()->query(),
        ]
    );

    $topSubcategories = SubCategory::with('category')
        ->latest()
        ->take(20)
        ->get();

    return view('filter', [
        'ads'              => $ads,
        'topSubcategories' => $topSubcategories,
        'searchQuery'      => $query,   // blade me "Results for: xyz" dikhane ke liye
    ]);
}
// SEARCH
public function search(Request $request, $filters = null)
{
    $currentTime = now();
    $parts = $filters ? explode('/', $filters) : [];

    /*
    =====================================
    COMMON FILTER
    =====================================
    */
    $applyFilters = function ($query) use ($parts) {
    foreach ($parts as $part) {
        $slug = Str::slug(trim($part));

        $category = Category::where('slug', $slug)->first();
        if ($category) {
            $query->where('ads.category_id', $category->id);
            continue;
        }

        $subcategory = SubCategory::where('slug', $slug)->first();
        if ($subcategory) {
            $query->where('ads.subcategory_id', $subcategory->id);
            continue;
        }

        $country = Country::where('slug', $slug)->first();
        if ($country) {
            $query->whereRaw(
                "JSON_SEARCH(LOWER(ads.locations), 'one', ?) IS NOT NULL",
                ['%' . strtolower($country->name) . '%']
            );
            continue;
        }

        $state = State::where('slug', $slug)->first();
        if ($state) {
            $query->whereRaw(
                "JSON_SEARCH(LOWER(ads.locations), 'one', ?) IS NOT NULL",
                ['%' . strtolower($state->name) . '%']
            );
            continue;
        }

        // ── CITY — JSON_SEARCH se poore array mein dhundo ──
        $city = City::where('slug', $slug)->first();
        if ($city) {
            $query->whereRaw(
                "JSON_SEARCH(LOWER(ads.locations), 'one', ?) IS NOT NULL",
                ['%' . strtolower($city->name) . '%']
            );
            continue;
        }
    }
    return $query;
};

    /*
    =====================================
    ACTIVE SLOT SCOPE
    — only ads whose slot covers NOW
    =====================================
    */
    $activeSlotScope = function ($query) use ($currentTime) {
        $query
            ->join('ad_slots', 'ads.id', '=', 'ad_slots.ad_id')
            ->where('ad_slots.start_time', '<=', $currentTime)
            ->where('ad_slots.end_time',   '>=', $currentTime);
    };

    /*
    =====================================
    BOOST ROTATION ENGINE

    Boost = kitni baar #1 pe aayega

    Example:
      Ad A boost=3 → pool: [A, A, A]
      Ad B boost=2 → pool: [B, B]
      Ad C boost=1 → pool: [C]
      Full pool    → [A, A, A, B, B, C]

      Turn 1 → A (#1)
      Turn 2 → B (#1)
      Turn 3 → C (#1)
      Turn 4 → A (#1)
      Turn 5 → B (#1)
      Turn 6 → A (#1)
      Turn 7 → cycle restarts → A (#1)

    Cache mein current turn store hota hai
    Har visitor ke liye next turn aata hai
    =====================================
    */
    $applyRotation = function ($ads, $groupKey) {

        if ($ads->isEmpty()) return collect();

        // Step 1: Boost ke hisaab se pool banao
        // Ad A boost=3 → 3 baar pool mein
        $pool = [];
        foreach ($ads as $ad) {
            $boost = max(1, min((int)($ad->slot_boost ?? 1), 20));
            for ($i = 0; $i < $boost; $i++) {
                $pool[] = $ad->id;
            }
        }

        $poolSize = count($pool);

        // Step 2: Cache se current turn lo aur atomically increment karo
        $cacheKey = 'ad_rotation_' . $groupKey;

        // Pehli baar? Initialize karo
        if (!Cache::has($cacheKey)) {
            Cache::put($cacheKey, 0, now()->endOfDay());
        }

        $currentIndex = Cache::increment($cacheKey);

        // Pool khatam? Reset
        if ($currentIndex > $poolSize) {
            Cache::put($cacheKey, 1, now()->endOfDay());
            $currentIndex = 1;
        }

        // Step 3: Is turn pe #1 kaun hai
        $topAdId = $pool[($currentIndex - 1) % $poolSize];

        // Step 4: #1 wale ko sabse aage,
        //         baaki ko unke original boost order mein rakho
        $topAd      = $ads->firstWhere('id', $topAdId);
        $restOfAds  = $ads->filter(fn($ad) => $ad->id !== $topAdId)->values();

        return collect([$topAd])->merge($restOfAds);
    };

    /*
    =====================================
    1. TOP ADS
    — highest plan priority
    — active slot required
    — rotation applied
    =====================================
    */
    $topAdsQuery = AdsPost::query()
        ->with(['user', 'category', 'subcategory'])
        ->where('ads.status', 'active')
        ->where('ads.approval_status', 'approved') // NEW: admin-approved ads only
        ->join('keywords', 'ads.subscription_id', '=', 'keywords.id')
        ->where('keywords.plan_key', 'top');

    $activeSlotScope($topAdsQuery);
    $applyFilters($topAdsQuery);

    $topAdsRaw = $topAdsQuery
        ->select('ads.*', 'ad_slots.boost as slot_boost')
        ->orderBy('ad_slots.boost', 'desc')
        ->orderBy('ads.id', 'desc')
        ->get();

    $topAds = $applyRotation($topAdsRaw, 'top');

    /*
    =====================================
    2. VVIP ADS
    — second priority (above premium)
    — active slot required
    — rotation applied
    =====================================
    */
    $vvipAdsQuery = AdsPost::query()
        ->with(['user', 'category', 'subcategory'])
        ->where('ads.status', 'active')
        ->where('ads.approval_status', 'approved') // NEW: admin-approved ads only
        ->join('keywords', 'ads.subscription_id', '=', 'keywords.id')
        ->where('keywords.plan_key', 'combo');

    $activeSlotScope($vvipAdsQuery);
    $applyFilters($vvipAdsQuery);

    $vvipAdsRaw = $vvipAdsQuery
        ->select('ads.*', 'ad_slots.boost as slot_boost')
        ->orderBy('ad_slots.boost', 'desc')
        ->orderBy('ads.id', 'desc')
        ->get();

    $vvipAds = $applyRotation($vvipAdsRaw, 'combo');

    /*
    =====================================
    3. PREMIUM ADS
    — third priority
    — active slot required
    — rotation applied
    =====================================
    */
    $premiumAdsQuery = AdsPost::query()
        ->with(['user', 'category', 'subcategory'])
        ->where('ads.status', 'active')
        ->where('ads.approval_status', 'approved') // NEW: admin-approved ads only
        ->join('keywords', 'ads.subscription_id', '=', 'keywords.id')
        ->where('keywords.plan_key', 'premium');

    $activeSlotScope($premiumAdsQuery);
    $applyFilters($premiumAdsQuery);

    $premiumAdsRaw = $premiumAdsQuery
        ->select('ads.*', 'ad_slots.boost as slot_boost')
        ->orderBy('ad_slots.boost', 'desc')
        ->orderBy('ads.id', 'desc')
        ->get();

    $premiumAds = $applyRotation($premiumAdsRaw, 'premium');

    /*
    =====================================
    EXCLUDE PAID ADS FROM FREE
    =====================================
    */
    $excludeIds = collect()
        ->merge($topAds->pluck('id'))
        ->merge($vvipAds->pluck('id'))
        ->merge($premiumAds->pluck('id'))
        ->unique()
        ->toArray();

    /*
    =====================================
    4. FREE ADS
    — no slot needed
    — no boost
    — always last
    =====================================
    */
    $freeAdsQuery = AdsPost::query()
        ->with(['user', 'category', 'subcategory'])
        ->where('ads.status', 'active')
        ->where('ads.approval_status', 'approved') // NEW: admin-approved ads only
        ->whereNotIn('ads.id', $excludeIds);

    $applyFilters($freeAdsQuery);

    $freeAds = $freeAdsQuery
        ->latest('ads.id')
        ->get();

    /*
    =====================================
    FINAL MERGE
    TOP → VVIP → PREMIUM → FREE
    =====================================
    */
    $mergedAds = collect()
        ->merge($topAds)
        ->merge($vvipAds)
        ->merge($premiumAds)
        ->merge($freeAds);

    /*
    =====================================
    PAGINATION
    =====================================
    */
    $page    = request()->page ?? 1;
    $perPage = 20;

    $pagedData = $mergedAds
        ->slice(($page - 1) * $perPage, $perPage)
        ->values();

    $ads = new LengthAwarePaginator(
        $pagedData,
        $mergedAds->count(),
        $perPage,
        $page,
        [
            'path'  => request()->url(),
            'query' => request()->query(),
        ]
    );

    /*
    =====================================
    SUBCATEGORIES FOR FILTER BAR
    =====================================
    */
    $categoryId = null;
    foreach ($parts as $part) {
        $slug     = Str::slug(trim($part));
        $category = Category::where('slug', $slug)->first();
        if ($category) {
            $categoryId = $category->id;
            break;
        }
    }

    $topSubcategories = $categoryId
        ? SubCategory::with('category')
            ->where('category_id', $categoryId)
            ->latest()
            ->get()
        : SubCategory::with('category')
            ->latest()
            ->take(20)
            ->get();

    return view('filter', [
        'ads'              => $ads,
        'topSubcategories' => $topSubcategories,
    ]);
}
public function trackClick(Request $request)
{
    $request->validate([

        'ad_id' => 'required',

        'type' => 'required'

    ]);

    $ad = AdsPost::findOrFail(
        $request->ad_id
    );

    $analytics = Analytics::where([

        'user_id' => $ad->user_id,

        'ad_id' => $ad->id,

        'type' => $request->type

    ])->first();

    if($analytics){

        $analytics->increment('count');

    }else{

        Analytics::create([

            'user_id' => $ad->user_id,

            'ad_id' => $ad->id,

            'type' => $request->type,

            'count' => 1

        ]);
    }

    return response()->json([

        'status' => true

    ]);
}
public function profileData()
{
    $user = auth()->user();

    return response()->json([

        'status' => true,

        'data' => [

            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'whatsapp_number' => $user->whatsapp_number,

            'bio' => $user->bio,
            'address' => $user->address,

            'instagram' => $user->instagram,
            'telegram' => $user->telegram,
            'facebook' => $user->facebook,
            'website' => $user->website,
            'hide_phone' => $user->hide_phone ?? 0,
            'hide_whatsapp' => $user->hide_whatsapp ?? 0,

            'profile_photo' => $user->profile_photo,

            'locations' => $user->locations ?? []

        ]

    ]);
}
public function updateProfile(Request $request)
{
    $user = auth()->user();

    /*
    =====================================
    PROFILE PHOTO
    =====================================
    */

    $photo = $user->profile_photo;

    if($request->hasFile('profile_photo')){

        $file =
            $request->file('profile_photo');

        $photo =
            time().'_'.$file->getClientOriginalName();

        $file->move(
            $_SERVER['DOCUMENT_ROOT'].'/uploads/profile',
                $photo
        );

    }

    /*
    =====================================
    UPDATE
    =====================================
    */

    $user->update([

        'name' => $request->name,

        'phone' => $request->phone,

        'bio' => $request->bio,

        'locations' => $request->locations ?? [],

        'address' =>
            $request->address,

        'whatsapp_number' =>
            $request->whatsapp_number,

        'instagram' =>
            $request->instagram,

        'telegram' =>
            $request->telegram,

        'facebook' =>
            $request->facebook,

        'website' =>
            $request->website,

        'profile_photo' =>
            $photo,
        'hide_phone' => $request->hide_phone ?? 0,
        'hide_whatsapp' => $request->hide_whatsapp ?? 0,

    ]);

    return response()->json([

        'status' => true,

        'message' =>
            'Profile updated successfully'

    ]);
}
public function deleteProfile()
{
    DB::beginTransaction();

    try {

        $userId = auth()->id();

        // DELETE ADS
        AdsPost::where('user_id', $userId)
            ->delete();

        // DELETE ANALYTICS
        Analytics::where('user_id', $userId)
            ->delete();

        // DELETE WALLET
        UserWallet::where('user_id', $userId)
            ->delete();

        // DELETE TRANSACTIONS
        WalletTransaction::where('user_id', $userId)
            ->delete();

        // DELETE USER
        User::where('id', $userId)
            ->delete();

        DB::commit();

        auth()->logout();

        return response()->json([

            'status' => true,
            'message' => 'Profile deleted successfully'

        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([

            'status' => false,
            'message' => $e->getMessage()

        ]);
    }
}

// CONTROLLER

public function Allcategories()
{
    $categories = Category::with('subcategories')
    ->orderBy('name')
    ->get();

return view('categories', compact('categories'));
}
public function premiumAds()
{
    // First 8 ads
    $topFeaturedAds = AdsPost::where('is_featured', 1)
        ->where('status', 'Active')
        ->orderBy('featured_order', 'asc')
        ->take(8)
        ->get();

    // IDs of first 8 ads
    $topIds = $topFeaturedAds->pluck('id');

    // Remaining ads
    $featuredAds = AdsPost::where('is_featured', 1)
        ->where('status', 'Active')
        ->whereNotIn('id', $topIds)
        ->orderBy('featured_order', 'asc')
        ->paginate(12);

    return view('premium', compact('topFeaturedAds', 'featuredAds'));
}
public function getSubcategories($id)
{
    $subs = SubCategory::where(
        'category_id',
        $id
    )->get();

    return response()->json([
        'subcategories' => $subs
    ]);
}
// ===================================
// GET STATES
// ===================================

public function getStates($countryId)
{
    $states = State::where(
        'country_id',
        $countryId
    )
    ->orderBy('name')
    ->get();

    return response()->json([
        'status' => true,
        'data' => $states
    ]);
}

// ===================================
// GET CITIES
// ===================================

public function getCities($stateId)
{
    $cities = City::where(
        'state_id',
        $stateId
    )
    ->orderBy('name')
    ->get();

    return response()->json([
        'status' => true,
        'data' => $cities
    ]);
}
private function cleanLocations($locations)
{
    $clean = [];

    if(is_array($locations)){

        foreach($locations as $location){

            // REMOVE EXTRA SPACE
            $location = preg_replace(
                '/\s+/',
                ' ',
                trim($location)
            );

            if(!empty($location)){

                $clean[] = $location;

            }

        }

    }

    // REMOVE DUPLICATES
    return array_values(
        array_unique($clean)
    );
}
public function getSlots(Request $request)
{

    $date = $request->date;

    $today = now()->format('Y-m-d');

    $currentTime = now();

    /*
    =====================================
    3 HOUR SLOTS
    =====================================
    */

    $slotType = $request->slot_type ?? 3; // 3, 6, 12, 24

switch ($slotType) {

    case 6:

        $slots = [

            ['label' => '12 AM - 6 AM', 'start' => '00:00:00', 'end' => '06:00:00'],
            ['label' => '6 AM - 12 PM', 'start' => '06:00:00', 'end' => '12:00:00'],
            ['label' => '12 PM - 6 PM', 'start' => '12:00:00', 'end' => '18:00:00'],
            ['label' => '6 PM - 12 AM', 'start' => '18:00:00', 'end' => '23:59:59'],

        ];

        break;

    case 12:

        $slots = [

            ['label' => '12 AM - 12 PM', 'start' => '00:00:00', 'end' => '12:00:00'],
            ['label' => '12 PM - 12 AM', 'start' => '12:00:00', 'end' => '23:59:59'],

        ];

        break;

    case 24:

        $slots = [

            ['label' => 'Full Day (24 Hours)', 'start' => '00:00:00', 'end' => '23:59:59'],

        ];

        break;

    default: // 3 Hours

        $slots = [

            ['label' => '12 AM - 3 AM', 'start' => '00:00:00', 'end' => '03:00:00'],
            ['label' => '3 AM - 6 AM', 'start' => '03:00:00', 'end' => '06:00:00'],
            ['label' => '6 AM - 9 AM', 'start' => '06:00:00', 'end' => '09:00:00'],
            ['label' => '9 AM - 12 PM', 'start' => '09:00:00', 'end' => '12:00:00'],
            ['label' => '12 PM - 3 PM', 'start' => '12:00:00', 'end' => '15:00:00'],
            ['label' => '3 PM - 6 PM', 'start' => '15:00:00', 'end' => '18:00:00'],
            ['label' => '6 PM - 9 PM', 'start' => '18:00:00', 'end' => '21:00:00'],
            ['label' => '9 PM - 12 AM', 'start' => '21:00:00', 'end' => '23:59:59'],

        ];

}

    $data = [];

    foreach($slots as $slot){

        $count = DB::table('ad_slots')

            ->whereDate(
                'slot_date',
                $date
            )

            ->where(
                'slot_time',
                $slot['label']
            )

            ->count();

        $remaining = 12 - $count;

        /*
        =====================================
        SLOT EXPIRED CHECK
        =====================================
        */

        $isExpired = false;

if($date == $today){

    $slotStart = Carbon::parse(
    $date.' '.$slot['start']
);

    if($currentTime->greaterThanOrEqualTo($slotStart)){

        $isExpired = true;

    }

}

        $data[] = [

            'slot' => $slot['label'],

            'booked' => $count,

            'remaining' => $remaining,

            'is_full' => $count >= 12,

            'is_expired' => $isExpired

        ];

    }

    return response()->json([

        'status' => true,

        'slots' => $data

    ]);
}


/*
==============================================================
SLOT SUMMARY HELPER
--------------------------------------------------------------
promoteSubmit() ab ek ad_slots row PER DAY banata hai (duration
ke hisaab se), aur extension par purani rows ko delete nahi
karta, sirf naye din ki rows APPEND karta hai. Isliye kahin bhi
single row (->first() ya orderByDesc()->first()) uthane se
sirf EK din ka hi start/end milta tha — poori promotion ka
asli end date nahi.

MIN(start_time) = promotion ka pehla din  (asli start, kabhi
                   badalta nahi — chahe kitni baar extend ho)
MAX(end_time)   = promotion ka aakhri din (asli end, extend
                   karne par aage badhta hai)
COUNT(*)        = ab tak jitne din ki rows hain — yehi asli
                   "total duration" hai. Fresh promotion ho
                   ya kitni bhi baar extend ho chuka ho, yeh
                   value hamesha khud-ba-khud sahi rehta hai,
                   kisi manual tracking ki zaroorat nahi.
==============================================================
*/
private function getSlotSummary($adId)
{
    $summary = DB::table('ad_slots')
        ->where('ad_id', $adId)
        ->selectRaw('
            MIN(start_time) as start_time,
            MAX(end_time)   as end_time,
            MAX(slot_time)  as slot_time,
            MAX(slot_date)  as slot_date,
            COUNT(*)        as duration,
            MAX(boost)      as boost
        ')
        ->first();

    if (!$summary || !$summary->start_time) {
        return null;
    }

    return $summary;
}

public function editAds($pck)
{
    $ad = AdsPost::where('pck', $pck)->firstOrFail();

    // Purana: ->first() sirf ek (kabhi bhi kisi bhi din ka) row deta tha.
    // Naya: poori promotion ka sahi start/end aggregate karke lo.
    $slot = $this->getSlotSummary($ad->id);

    $ad->social_links   = $ad->social_links ?? [];
    $ad->slot_time      = $slot->slot_time  ?? null;
    $ad->slot_date       = $slot->slot_date  ?? now()->format('Y-m-d');
    $ad->slot_start_time = $slot->start_time ?? null;
    $ad->slot_end_time   = $slot->end_time   ?? null;
    $ad->slot_duration   = $slot->duration   ?? null;

    $plans = Subscription::where('status',1)->orderBy('amount','asc')->get();
    $keywords = Keyword::where('status',1)->get();
    $countries = Country::where('status', 'active')
    ->orderBy('name')
    ->get();
    $categories = Category::latest()->get();

    $states = State::where('country_id',$ad->country_id)->get();
    $cities = City::where('state_id',$ad->state_id)->get();

    $selectedLocations = $ad->locations ?? [];

    // ==========================
    // EXTRA FIELD VALUES
    // ==========================
   $existingFieldValues = AdsFieldValue::where('ad_id',$ad->id)
    ->get()
    ->mapWithKeys(function($item){

        $value = $item->value;

        if (is_string($value)) {
            $decoded = json_decode($value, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                $value = $decoded;
            }
        }

        return [
            $item->field_id => $value
        ];
    })
    ->toArray();

    return view('editads', compact(
        'ad',
        'plans',
        'keywords',
        'categories',
        'countries',
        'states',
        'cities',
        'selectedLocations',
        'existingFieldValues'
    ));
}
// =========================================
// RESCHEDULE AD FINAL SUBMIT
// =========================================


public function reScheduleAd(Request $request)
{
    $request->validate([

        'pck' => 'required',

        'keyword_id' => 'required',

        'slot_date' => 'required|date',

        'slot_time' => 'required',

	'credits'=> 'required',

    ]);

    DB::beginTransaction();

    try{

        /*
        =====================================
        GET USER AD
        =====================================
        */

        $ad = AdsPost::where(
            'pck',
            $request->pck
        )
        ->where(
            'user_id',
            Auth::id()
        )
        ->firstOrFail();

        /*
        =====================================
        KEYWORD PLAN
        =====================================
        */

        $keyword = Keyword::findOrFail(
            $request->keyword_id
        );

        $credits =$request->credits;
        /*
        =====================================
        WALLET CHECK
        =====================================
        */

        $wallet = UserWallet::where(
            'user_id',
            Auth::id()
        )->first();

        if(
            !$wallet ||
            $wallet->credits < $credits
        ){

            return response()->json([

                'status' => false,

                'message' =>
                    'Insufficient wallet credits'

            ]);

        }

        /*
        =====================================
        SLOT LIMIT CHECK
        =====================================
        */

        $slotCount = DB::table('ad_slots')

            ->whereDate(
                'slot_date',
                $request->slot_date
            )

            ->where(
                'slot_time',
                $request->slot_time
            )

            ->count();

        /*
        =====================================
        SLOT MAP
        =====================================
        */

        $slotDate = now()->toDateString();

    // SLOT START TIMES
    $slotMap = [

    // 3 Hours
    '12 AM - 3 AM' => ['start'=>'00:00:00','hours'=>3],
    '3 AM - 6 AM'  => ['start'=>'03:00:00','hours'=>3],
    '6 AM - 9 AM'  => ['start'=>'06:00:00','hours'=>3],
    '9 AM - 12 PM' => ['start'=>'09:00:00','hours'=>3],
    '12 PM - 3 PM' => ['start'=>'12:00:00','hours'=>3],
    '3 PM - 6 PM'  => ['start'=>'15:00:00','hours'=>3],
    '6 PM - 9 PM'  => ['start'=>'18:00:00','hours'=>3],
    '9 PM - 12 AM' => ['start'=>'21:00:00','hours'=>3],

    // 6 Hours
    '12 AM - 6 AM' => ['start'=>'00:00:00','hours'=>6],
    '6 AM - 12 PM' => ['start'=>'06:00:00','hours'=>6],
    '12 PM - 6 PM' => ['start'=>'12:00:00','hours'=>6],
    '6 PM - 12 AM' => ['start'=>'18:00:00','hours'=>6],

    // 12 Hours
    '12 AM - 12 PM' => ['start'=>'00:00:00','hours'=>12],
    '12 PM - 12 AM' => ['start'=>'12:00:00','hours'=>12],

    // 24 Hours
    'Full Day (24 Hours)' => ['start'=>'00:00:00','hours'=>24],
];

        /*
        =====================================
        INVALID SLOT CHECK
        =====================================
        */
        $slotInfo = $slotMap[trim($request->slot_time)] ?? null;

        if(!$slotInfo){
            return response()->json([
                'status' => false,
                'message' => 'Invalid slot selected: '.$request->slot_time
            ]);
        }

        $start = Carbon::parse(
            $request->slot_date.' '.$slotInfo['start']
        );

        $end = (clone $start)
            ->addHours($slotInfo['hours']);

        if(now()->greaterThanOrEqualTo($end)){

            return response()->json([

                'status' => false,

                'message' =>
                    'Selected slot already expired'

            ]);

        }

        /*
        =====================================
        DELETE OLD SLOT
        =====================================
        */

        DB::table('ad_slots')

            ->where(
                'ad_id',
                $ad->id
            )

            ->delete();

        /*
        =====================================
        INSERT NEW SLOT
        =====================================
        */

        DB::table('ad_slots')->insert([

            'ad_id' => $ad->id,

            'slot_date' =>
                $request->slot_date,

            'slot_time' =>
                $request->slot_time,

            'start_time' => $start,

            'end_time' => $end,

            'created_at' => now(),

            'updated_at' => now()

        ]);

        /*
        =====================================
        FEATURED CHECK
        =====================================
        */

        $isFeatured = 0;

        if(
            in_array(
                $keyword->plan_key,
                ['premium','vvip']
            )
        ){
            $isFeatured = 1;
        }

        /*
        =====================================
        UPDATE AD
        =====================================
        */

        $ad->update([

            'subscription_id' =>
                $keyword->id,

            'keyword' =>
                $keyword->keyword,

            'credits' =>
                $credits,

            'is_featured' =>
                $isFeatured,

                'status' =>
                'active',
        ]);

        /*
        =====================================
        DEDUCT WALLET
        =====================================
        */

        $wallet->credits =
            $wallet->credits - $credits;

        $wallet->save();

        /*
        =====================================
        WALLET HISTORY
        =====================================
        */

        WalletTransaction::create([

            'user_id' => Auth::id(),

            'type' => 'debit',

            'credits' => $credits,

            'amount' => $credits,

            'message' =>
                'Ad Rescheduled'

        ]);

        DB::commit();

        return response()->json([

            'status' => true,

            'message' =>
                'Ad rescheduled successfully',

            'credits_used' =>
                $credits,

            'wallet_balance' =>
                $wallet->credits,

            'slot' => [

                'date' =>
                    $request->slot_date,

                'time' =>
                    $request->slot_time

            ]

        ]);

    }catch(\Exception $e){

        DB::rollBack();

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ]);

    }
}


public function changePassword(Request $request)
{
    $request->validate([

        'old_password' =>
            'required',

        'new_password' =>
            'required|min:6|confirmed',

    ]);

    $user = Auth::user();

    /*
    =====================================
    OLD PASSWORD CHECK
    =====================================
    */

    if(
        !Hash::check(
            $request->old_password,
            $user->password
        )
    ){

        return response()->json([

            'status' => false,

            'message' =>
                'Current password is incorrect'

        ]);

    }

    /*
    =====================================
    UPDATE PASSWORD
    =====================================
    */

    $user->password =
        bcrypt($request->new_password);

    $user->save();

    return response()->json([

        'status' => true,

        'message' =>
            'Password changed successfully'

    ]);
}
public function userProfile($slug = null)
{

    /*
    ==========================
    EMPTY SLUG
    ==========================
    */

    if(empty($slug)){

        return redirect('/');

    }

    $user = User::where(
        'slug',
        $slug
    )->first();

    /*
    ==========================
    INVALID USER
    ==========================
    */

    if(!$user){

        return redirect('/');

    }

    $ads = AdsPost::where(
            'user_id',
            $user->id
        )
        ->where(
            'status',
            'active'
        )
        ->latest()
        ->get();

    return view(
        'user-profile',
        compact(
            'user',
            'ads'
        )
    );

}

public function sendPhoneOtp(Request $request)
{
    $request->validate([
        'phone' => 'required'
    ]);

    try{

        $phone = $request->phone;

        // INDIA FORMAT FIX
        if(substr($phone,0,3) != '+91'){
            $phone = '+91'.$phone;
        }

        $twilio = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );

        $twilio->verify->v2->services(
            config('services.twilio.verify_sid')
        )->verifications
        ->create($phone, "sms");

        return response()->json([
            'status' => true,
            'message' => 'OTP sent successfully'
        ]);

    }catch(\Exception $e){

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ]);
    }
}

public function verifyPhoneOtp(Request $request)
{
    $request->validate([
        'phone' => 'required',
        'otp' => 'required'
    ]);

    try{

        $phone = $request->phone;

        if(substr($phone,0,3) != '+91'){
            $phone = '+91'.$phone;
        }

        $twilio = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );

        $verification = $twilio->verify->v2->services(
            config('services.twilio.verify_sid')
        )->verificationChecks
        ->create([
            'to' => $phone,
            'code' => $request->otp
        ]);

        if($verification->status == 'approved'){

            session([
    	'changed_ad_phone_number' => $phone
		]);


            return response()->json([
                'status' => true,
                'message' => 'Phone number updated successfully'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Invalid OTP'
        ]);

    }catch(\Exception $e){

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ]);
    }
}

public function category($categorySlug, $subcategorySlug = null)
{
    $currentTime = now();

    /*
    =====================================
    CATEGORY + SUBCATEGORY FIND
    =====================================
    */
    $category = Category::where('slug', $categorySlug)
        ->firstOrFail();

    $subcategory = null;
    if ($subcategorySlug) {
        $subcategory = SubCategory::where('category_id', $category->id)
            ->where('slug', $subcategorySlug)
            ->firstOrFail();
    }

    /*
    =====================================
    ACTIVE SLOT SCOPE
    =====================================
    */
    $activeSlotScope = function ($query) use ($currentTime) {
        $query
            ->join('ad_slots', 'ads.id', '=', 'ad_slots.ad_id')
            ->where('ad_slots.start_time', '<=', $currentTime)
            ->where('ad_slots.end_time',   '>=', $currentTime);
    };

    /*
    =====================================
    CATEGORY FILTER SCOPE
    =====================================
    */
    $applyCategory = function ($query) use ($category, $subcategory) {
        $query->where('ads.category_id', $category->id);
        if ($subcategory) {
            $query->where('ads.subcategory_id', $subcategory->id);
        }
    };

    /*
    =====================================
    BOOST ROTATION ENGINE
    — same as search()
    — boost = kitni baar #1 pe aayega
    =====================================
    */
    $applyRotation = function ($ads, $groupKey) {

        if ($ads->isEmpty()) return collect();

        // Boost ke hisaab se pool banao
        $pool = [];
        foreach ($ads as $ad) {
            $boost = max(1, min((int)($ad->slot_boost ?? 1), 20));
            for ($i = 0; $i < $boost; $i++) {
                $pool[] = $ad->id;
            }
        }

        $poolSize = count($pool);

        // Cache se current turn lo
        $cacheKey = 'ad_rotation_category_' . $groupKey;

        if (!Cache::has($cacheKey)) {
            Cache::put($cacheKey, 0, now()->endOfDay());
        }

        $currentIndex = Cache::increment($cacheKey);

        // Pool khatam? Reset
        if ($currentIndex > $poolSize) {
            Cache::put($cacheKey, 1, now()->endOfDay());
            $currentIndex = 1;
        }

        // Is turn pe #1 kaun hai
        $topAdId = $pool[($currentIndex - 1) % $poolSize];

        // #1 wale ko aage, baaki original order mein
        $topAd     = $ads->firstWhere('id', $topAdId);
        $restOfAds = $ads->filter(fn($ad) => $ad->id !== $topAdId)->values();

        return collect([$topAd])->merge($restOfAds);
    };

    /*
    =====================================
    GROUP KEY
    — category + subcategory ke hisaab se
      alag cache key taaki rotation mix
      na ho doosre categories se
    =====================================
    */
    $groupSuffix = $category->id . '_' . ($subcategory?->id ?? 'all');

    /*
    =====================================
    1. TOP ADS
    =====================================
    */
    $topAdsQuery = AdsPost::query()
        ->with(['user', 'category', 'subcategory'])
        ->where('ads.status', 'active')
        ->where('ads.approval_status', 'approved') // NEW: admin-approved ads only
        ->join('keywords', 'ads.subscription_id', '=', 'keywords.id')
        ->where('keywords.plan_key', 'top');

    $activeSlotScope($topAdsQuery);
    $applyCategory($topAdsQuery);

    $topAds = $applyRotation(
        $topAdsQuery
            ->select('ads.*', 'ad_slots.boost as slot_boost')
            ->orderBy('ad_slots.boost', 'desc')
            ->orderBy('ads.id', 'desc')
            ->get(),
        'top_' . $groupSuffix
    );

    /*
    =====================================
    2. VVIP ADS
    =====================================
    */
    $vvipAdsQuery = AdsPost::query()
        ->with(['user', 'category', 'subcategory'])
        ->where('ads.status', 'active')
        ->where('ads.approval_status', 'approved') // NEW: admin-approved ads only
        ->join('keywords', 'ads.subscription_id', '=', 'keywords.id')
        ->where('keywords.plan_key', 'vvip');

    $activeSlotScope($vvipAdsQuery);
    $applyCategory($vvipAdsQuery);

    $vvipAds = $applyRotation(
        $vvipAdsQuery
            ->select('ads.*', 'ad_slots.boost as slot_boost')
            ->orderBy('ad_slots.boost', 'desc')
            ->orderBy('ads.id', 'desc')
            ->get(),
        'vvip_' . $groupSuffix
    );

    /*
    =====================================
    3. PREMIUM ADS
    =====================================
    */
    $premiumAdsQuery = AdsPost::query()
        ->with(['user', 'category', 'subcategory'])
        ->where('ads.status', 'active')
        ->where('ads.approval_status', 'approved') // NEW: admin-approved ads only
        ->join('keywords', 'ads.subscription_id', '=', 'keywords.id')
        ->where('keywords.plan_key', 'premium');

    $activeSlotScope($premiumAdsQuery);
    $applyCategory($premiumAdsQuery);

    $premiumAds = $applyRotation(
        $premiumAdsQuery
            ->select('ads.*', 'ad_slots.boost as slot_boost')
            ->orderBy('ad_slots.boost', 'desc')
            ->orderBy('ads.id', 'desc')
            ->get(),
        'premium_' . $groupSuffix
    );

    /*
    =====================================
    EXCLUDE PAID FROM FREE
    =====================================
    */
    $excludeIds = collect()
        ->merge($topAds->pluck('id'))
        ->merge($vvipAds->pluck('id'))
        ->merge($premiumAds->pluck('id'))
        ->unique()
        ->toArray();

    /*
    =====================================
    4. FREE ADS
    =====================================
    */
    $freeAdsQuery = AdsPost::query()
        ->with(['user', 'category', 'subcategory'])
        ->where('ads.status', 'active')
        ->where('ads.approval_status', 'approved') // NEW: admin-approved ads only
        ->where('ads.category_id', $category->id)
        ->whereNotIn('ads.id', $excludeIds);

    if ($subcategory) {
        $freeAdsQuery->where('ads.subcategory_id', $subcategory->id);
    }

    $freeAds = $freeAdsQuery
        ->latest('ads.id')
        ->get();

    /*
    =====================================
    FINAL MERGE
    TOP → VVIP → PREMIUM → FREE
    =====================================
    */
    $mergedAds = collect()
        ->merge($topAds)
        ->merge($vvipAds)
        ->merge($premiumAds)
        ->merge($freeAds);

    /*
    =====================================
    PAGINATION
    =====================================
    */
    $page    = request()->page ?? 1;
    $perPage = 20;

    $pagedData = $mergedAds
        ->slice(($page - 1) * $perPage, $perPage)
        ->values();

    $ads = new LengthAwarePaginator(
        $pagedData,
        $mergedAds->count(),
        $perPage,
        $page,
        [
            'path'  => request()->url(),
            'query' => request()->query(),
        ]
    );

    /*
    =====================================
    SUBCATEGORIES FOR FILTER BAR
    =====================================
    */
    $topSubcategories = SubCategory::where('category_id', $category->id)->get();

    return view('categoriesFilter', compact(
        'ads',
        'category',
        'topSubcategories'
    ));
}
public function searchLocation($slug)
{
    $currentTime = now();



    /*
    =====================================
    LOCATION RESOLVE
    — city > state > country priority
    =====================================
    */
   $city    = City::where('slug', $slug)->first();
    $state   = State::where('slug', $slug)->first();
    $country = Country::where('slug', $slug)->first();


    if (!$city && !$state && !$country) {
        abort(404);
    }

    $searchName = null;
    if ($city)         $searchName = $city->name;       // "Bharuch"
    elseif ($state)    $searchName = $state->name;      // "Gujarat"
    elseif ($country)  $searchName = $country->name;    // "India"

    // Location filter closure — reusable
    $applyLocation = function ($query) use ($searchName) {
        $query->whereRaw(
            "JSON_SEARCH(LOWER(ads.locations), 'one', ?) IS NOT NULL",
            ['%' . strtolower($searchName) . '%']
        );
    };

    /*
    =====================================
    ACTIVE SLOT SCOPE
    =====================================
    */
    $activeSlotScope = function ($query) use ($currentTime) {
        $query
            ->join('ad_slots', 'ads.id', '=', 'ad_slots.ad_id')
            ->where('ad_slots.start_time', '<=', $currentTime)
            ->where('ad_slots.end_time',   '>=', $currentTime);
    };

    /*
    =====================================
    BOOST ROTATION ENGINE
    =====================================
    */
    $applyRotation = function ($ads, $groupKey) {

        if ($ads->isEmpty()) return collect();

        $pool = [];
        foreach ($ads as $ad) {
            $boost = max(1, min((int)($ad->slot_boost ?? 1), 20));
            for ($i = 0; $i < $boost; $i++) {
                $pool[] = $ad->id;
            }
        }

        $poolSize = count($pool);

        $cacheKey = 'ad_rotation_location_' . $groupKey;

        if (!Cache::has($cacheKey)) {
            Cache::put($cacheKey, 0, now()->endOfDay());
        }

        $currentIndex = Cache::increment($cacheKey);

        if ($currentIndex > $poolSize) {
            Cache::put($cacheKey, 1, now()->endOfDay());
            $currentIndex = 1;
        }

        $topAdId   = $pool[($currentIndex - 1) % $poolSize];
        $topAd     = $ads->firstWhere('id', $topAdId);
        $restOfAds = $ads->filter(fn($ad) => $ad->id !== $topAdId)->values();

        return collect([$topAd])->merge($restOfAds);
    };

    /*
    =====================================
    GROUP KEY
    — slug ke hisaab se alag cache
      taaki Mumbai ka rotation
      Delhi se mix na ho
    =====================================
    */
    $groupSuffix = $slug;

    /*
    =====================================
    1. TOP ADS
    =====================================
    */
    $topAdsQuery = AdsPost::query()
        ->with(['user', 'category', 'subcategory'])
        ->where('ads.status', 'active')
        ->where('ads.approval_status', 'approved') // NEW: admin-approved ads only
        ->join('keywords', 'ads.subscription_id', '=', 'keywords.id')
        ->where('keywords.plan_key', 'top');

    $activeSlotScope($topAdsQuery);
    $applyLocation($topAdsQuery);

    $topAds = $applyRotation(
        $topAdsQuery
            ->select('ads.*', 'ad_slots.boost as slot_boost')
            ->orderBy('ad_slots.boost', 'desc')
            ->orderBy('ads.id', 'desc')
            ->get(),
        'top_' . $groupSuffix
    );

    /*
    =====================================
    2. VVIP ADS
    =====================================
    */
    $vvipAdsQuery = AdsPost::query()
        ->with(['user', 'category', 'subcategory'])
        ->where('ads.status', 'active')
        ->where('ads.approval_status', 'approved') // NEW: admin-approved ads only
        ->join('keywords', 'ads.subscription_id', '=', 'keywords.id')
        ->where('keywords.plan_key', 'vvip');

    $activeSlotScope($vvipAdsQuery);
    $applyLocation($vvipAdsQuery);

    $vvipAds = $applyRotation(
        $vvipAdsQuery
            ->select('ads.*', 'ad_slots.boost as slot_boost')
            ->orderBy('ad_slots.boost', 'desc')
            ->orderBy('ads.id', 'desc')
            ->get(),
        'vvip_' . $groupSuffix
    );

    /*
    =====================================
    3. PREMIUM ADS
    =====================================
    */
    $premiumAdsQuery = AdsPost::query()
        ->with(['user', 'category', 'subcategory'])
        ->where('ads.status', 'active')
        ->where('ads.approval_status', 'approved') // NEW: admin-approved ads only
        ->join('keywords', 'ads.subscription_id', '=', 'keywords.id')
        ->where('keywords.plan_key', 'premium');

    $activeSlotScope($premiumAdsQuery);
    $applyLocation($premiumAdsQuery);

    $premiumAds = $applyRotation(
        $premiumAdsQuery
            ->select('ads.*', 'ad_slots.boost as slot_boost')
            ->orderBy('ad_slots.boost', 'desc')
            ->orderBy('ads.id', 'desc')
            ->get(),
        'premium_' . $groupSuffix
    );

    /*
    =====================================
    EXCLUDE PAID FROM FREE
    =====================================
    */
    $excludeIds = collect()
        ->merge($topAds->pluck('id'))
        ->merge($vvipAds->pluck('id'))
        ->merge($premiumAds->pluck('id'))
        ->unique()
        ->toArray();

    /*
    =====================================
    4. FREE ADS
    =====================================
    */
    $freeAdsQuery = AdsPost::query()
        ->with(['user', 'category', 'subcategory'])
        ->where('ads.status', 'active')
        ->where('ads.approval_status', 'approved') // NEW: admin-approved ads only
        ->whereNotIn('ads.id', $excludeIds);

    $applyLocation($freeAdsQuery);

    $freeAds = $freeAdsQuery
        ->latest('ads.id')
        ->get();

    /*
    =====================================
    FINAL MERGE
    TOP → VVIP → PREMIUM → FREE
    =====================================
    */
    $mergedAds = collect()
        ->merge($topAds)
        ->merge($vvipAds)
        ->merge($premiumAds)
        ->merge($freeAds);

    /*
    =====================================
    PAGINATION
    =====================================
    */
    $page    = request()->page ?? 1;
    $perPage = 20;

    $pagedData = $mergedAds
        ->slice(($page - 1) * $perPage, $perPage)
        ->values();

    $ads = new LengthAwarePaginator(
        $pagedData,
        $mergedAds->count(),
        $perPage,
        $page,
        [
            'path'  => request()->url(),
            'query' => request()->query(),
        ]
    );

    /*
    =====================================
    CITIES FOR TOP BAR
    =====================================
    */
    $allAds = AdsPost::where('status', 'active')
        ->where('approval_status', 'approved') // NEW: admin-approved ads only
        ->get();
    $cityCounts = [];

    foreach ($allAds as $ad) {
        if (!is_array($ad->locations)) continue;
        foreach ($ad->locations as $location) {
            $cityName = ucwords(strtolower(trim(explode(',', $location)[0])));
            if (!$cityName) continue;
            $cityCounts[$cityName] = ($cityCounts[$cityName] ?? 0) + 1;
        }
    }

    arsort($cityCounts);

    $cityNames  = array_keys($cityCounts);
    $cityModels = City::whereIn('name', $cityNames)->get()->keyBy('name');

    $cities = collect($cityCounts)->map(function ($count, $name) use ($cityModels) {
        return [
            'name'  => $name,
            'count' => $count,
            'slug'  => $cityModels[$name]->slug ?? Str::slug($name),
        ];
    })->take(30);

    return view('locations', compact('ads','cities'));
}


public function locationFilter()
{
    $allAds = AdsPost::where('status', 'active')->get();
    $cityCounts = [];

    foreach ($allAds as $ad) {
        if (!is_array($ad->locations)) continue;

        foreach ($ad->locations as $location) {
            // "Bharuch, Gujarat, India" → "Bharuch"
            $cityName = ucwords(strtolower(trim(explode(',', $location)[0])));
            if (!$cityName) continue;

            $cityCounts[$cityName] = ($cityCounts[$cityName] ?? 0) + 1;
        }
    }

    arsort($cityCounts);

    // City name se DB mein slug dhundo
    $cityNames = array_keys($cityCounts);
    $cityModels = City::whereIn('name', $cityNames)->get()->keyBy('name');

    $cities = collect($cityCounts)->map(function ($count, $name) use ($cityModels) {
        return [
            'name'  => $name,
            'count' => $count,
            'slug'  => $cityModels[$name]->slug ?? Str::slug($name),
        ];
    });

    return view('country', compact('cities'));
}
public function PromoteAds($pck)
{
    $ad = AdsPost::where('pck', $pck)
        ->where('user_id', Auth::id())
        ->firstOrFail();
    $baseSub = \App\Models\subscription::where('status', 1)
        ->orderBy('amount', 'asc')
        ->first();

    $creditRate = ($baseSub && $baseSub->credits > 0)
        ? round($baseSub->amount / $baseSub->credits, 4)
        : 0;
    return view('promote', compact('ad', 'creditRate'));
}

// ------------------------------------------------------------------
// RETURN ACTIVE PLANS (keywords) — called by promote blade via AJAX
// ------------------------------------------------------------------
public function promotePlans()
{
    $plans = \App\Models\Admin\Keyword::where('status', 1)
        ->orderBy('credits', 'asc')
        ->get([
            'id', 'keyword', 'plan_key',
            'credits', 'days', 'boost', 'description',
        ]);

    return response()->json([
        'status' => true,
        'plans'  => $plans,
    ]);
}

// ------------------------------------------------------------------
// WALLET BALANCE — called by promote blade via AJAX
// ------------------------------------------------------------------
public function walletBalance()
{
    $wallet = \App\Models\UserWallet::where('user_id', Auth::id())->first();

    return response()->json([
        'status'  => true,
        'credits' => $wallet ? $wallet->credits : 0,
    ]);
}

// ------------------------------------------------------------------
// ACTIVE PROMOTION INFO — promote page isse check karta hai ki
// is ad ka koi plan already chal raha hai (abhi expire nahi hua).
// Isse frontend:
//   1) us plan ko pre-select/highlight kar sake
//   2) dates jo already run ho rahi hain (start..end) lock kar
//      sake, aur end ke turant baad wala pehla din auto-select
//      kar sake — extension yahin se shuru hota hai
// ------------------------------------------------------------------
public function activePromotion($pck)
{
    $ad = AdsPost::where('pck', $pck)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    $summary = $this->getSlotSummary($ad->id);

    // Koi slot nahi hai, ya jo bhi tha wo already expire ho chuka —
    // is case mein koi lock nahi, user fresh promote kar sakta hai.
    if (!$summary || now()->greaterThan(\Carbon\Carbon::parse($summary->end_time))) {
        return response()->json([
            'status' => true,
            'active' => false,
        ]);
    }

    return response()->json([
        'status'     => true,
        'active'     => true,
        'plan_id'    => (int) $ad->subscription_id,
        'duration'   => (int) $summary->duration,
        'start_time' => $summary->start_time,
        'end_time'   => $summary->end_time,
        'slot_time'  => $summary->slot_time,
    ]);
}

// ------------------------------------------------------------------
// PROMOTE SUBMIT — deducts credits & saves/updates the ad slot
// ------------------------------------------------------------------
public function promoteSubmit(Request $request)
{
    $request->validate([
        'pck'           => 'required|string',
        'plan_id'       => 'required|integer',
        'date'          => 'required|date',
        'slot_time'     => 'required|string',
        'duration_days' => 'required|integer|min:1',
        'boost'         => 'required|integer|min:1',
        'credits'       => 'required|integer|min:0',
    ]);

    DB::beginTransaction();

    try {

        $ad = AdsPost::where('pck', $request->pck)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $keyword = \App\Models\Admin\Keyword::findOrFail($request->plan_id);
        $credits  = (int) $request->credits;
        $duration = (int) $request->duration_days;   // e.g. 1, 2, 3, 7 — NEW days being added
        $boost    = (int) $request->boost;           // e.g. 1, 2, 3, 5

        $wallet = UserWallet::where('user_id', Auth::id())->first();

        if (!$wallet || $wallet->credits < $credits) {
            return response()->json([
                'status'  => false,
                'message' => 'Insufficient wallet credits.',
            ]);
        }

        $slotMap = [
            'All Morning (6 AM–12 PM)'    => ['start' => '06:00:00', 'hours' => 6],
            '6 AM – 9 AM'                 => ['start' => '06:00:00', 'hours' => 3],
            '9 AM – 12 PM'                => ['start' => '09:00:00', 'hours' => 3],

            'All Afternoon (12 PM–6 PM)'  => ['start' => '12:00:00', 'hours' => 6],
            '12 PM – 3 PM'                => ['start' => '12:00:00', 'hours' => 3],
            '3 PM – 6 PM'                 => ['start' => '15:00:00', 'hours' => 3],

            'All Evening (6 PM–10 PM)'    => ['start' => '18:00:00', 'hours' => 4],
            '6 PM – 8 PM'                 => ['start' => '18:00:00', 'hours' => 2],
            '8 PM – 10 PM'                => ['start' => '20:00:00', 'hours' => 2],

            'All Night (10 PM–6 AM)'      => ['start' => '22:00:00', 'hours' => 8],
            '10 PM – 12 AM'               => ['start' => '22:00:00', 'hours' => 2],
            '12 AM – 3 AM'                => ['start' => '00:00:00', 'hours' => 3],
            '3 AM – 6 AM'                 => ['start' => '03:00:00', 'hours' => 3],

            'Full Day (12 AM–12 AM)'      => ['start' => '00:00:00', 'hours' => 24],
        ];

        $slotInfo = $slotMap[trim($request->slot_time)] ?? null;

        if (!$slotInfo) {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid slot: ' . $request->slot_time,
            ]);
        }

        /*
        ====================================================
        SAME PLAN ABHI BHI ACTIVE HAI? → EXTEND MODE
        --------------------------------------------------
        Agar is ad ka wahi plan (subscription_id) already
        promote hai aur abhi expire nahi hua, to:
          - naya "date" input IGNORE karo
          - anchor = ("existing end_time" ka agla din) —
            NAHI ki original start date. Isse extension
            hamesha "jahan tak already chal raha hai"
            wahan se aage judta hai, "shuru se" nahi
          - "duration" ab total din nahi, balki "kitne
            NAYE din add karne hain" hai — koi minimum
            check nahi lagta, kyunki purane din kabhi
            touch hi nahi hote (delete nahi hote)
        ====================================================
        */
        $existing = $this->getSlotSummary($ad->id);

        $isExtendingSamePlan = $existing
            && now()->lessThan(Carbon::parse($existing->end_time))
            && (int) $ad->subscription_id === (int) $keyword->id;

        if ($isExtendingSamePlan) {

            // Extend hamesha "abhi jahan tak chal raha hai" ke turant
            // baad wale din se shuru hota hai — original start date se nahi.
            $anchorDate = Carbon::parse($existing->end_time)->addDay()->toDateString();

        } else {
            $anchorDate = $request->date;
        }

        /*
        ====================================================
        BUILD START / END TIMES (anchor date se)

        Fresh promotion example: 6AM–9AM, 3 days, anchor = 1 Aug
          start = 1 Aug 06:00
          end   = 1 Aug 09:00 + 2 days = 3 Aug 09:00

        Extend example: ad already active 1 Aug se 2 Aug tak
        (2 din), ab 2 aur din add kar rahe ho:
          anchor = 3 Aug (existing end + 1 din — "aaj" nahi,
                   "original start" bhi nahi)
          naye rows: 3 Aug, 4 Aug
          overall end (getSlotSummary se) = 4 Aug ka end time  ✔
        ====================================================
        */
        $start = Carbon::parse($anchorDate . ' ' . $slotInfo['start']);
        $end   = (clone $start)
                    ->addHours($slotInfo['hours'])          // complete the first new slot
                    ->addDays($duration - 1);               // extend across the remaining new days

        // Fresh (non-extend) promotion ke liye hi "already passed" check —
        // extend case mein anchor hamesha future (existing end + 1) hota hai,
        // isliye yeh check uss par lagana zaroori nahi.
        if (!$isExtendingSamePlan && now()->greaterThan($end)) {
            return response()->json([
                'status'  => false,
                'message' => 'The selected slot has already passed.',
            ]);
        }

        /*
        ====================================================
        FRESH PROMOTION → purani (expired/different-plan) rows
        delete karke naya set banao.

        EXTEND (same plan, abhi bhi active) → PURANI ROWS KO
        BILKUL HAATH MAT LAGAO. Sirf naye din ki rows APPEND
        karo. Isse:
          - sirf isi ad ki current-running rows change hoti
            hain, koi doosri purani promotion touch nahi hoti
          - end date hamesha (last row ka end_time) = sahi
            reflect karti hai, kyunki naye din purane ke
            turant baad hi jud rahe hain
        ====================================================
        */
        if (!$isExtendingSamePlan) {
            DB::table('ad_slots')->where('ad_id', $ad->id)->delete();
        }

        $slotsToInsert = [];

        for ($day = 0; $day < $duration; $day++) {

            // Har naye din ke liye alag date, anchor se aage badhte hue
            $slotDate = Carbon::parse($anchorDate)->addDays($day)->toDateString();

            // Us din ka start aur end
            $dayStart = Carbon::parse($slotDate . ' ' . $slotInfo['start']);
            $dayEnd   = (clone $dayStart)->addHours($slotInfo['hours']);

            $slotsToInsert[] = [
                'ad_id'      => $ad->id,
                'slot_date'  => $slotDate,
                'slot_time'  => $request->slot_time,
                'start_time' => $dayStart,
                'end_time'   => $dayEnd,
                'duration'   => $duration,   // is batch mein kitne naye din — informational
                'boost'      => $boost,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('ad_slots')->insert($slotsToInsert);

        $isFeatured = in_array($keyword->plan_key, ['premium', 'combo']) ? 1 : 0;

        $ad->update([
            'subscription_id' => $keyword->id,
            'keyword'         => $keyword->keyword,
            'credits'         => $credits,
            'is_featured'     => $isFeatured,
            'status'          => 'active',
        ]);

        $wallet->credits -= $credits;
        $wallet->save();

        WalletTransaction::create([
            'user_id' => Auth::id(),
            'type'    => 'debit',
            'credits' => $credits,
            'amount'  => $credits,
            'message' => 'Ad Promoted — ' . $keyword->keyword,
        ]);

        DB::commit();

        // Overall promotion start — original start date if extending,
        // otherwise the newly-created start.
        $overallStart = $isExtendingSamePlan
            ? Carbon::parse($existing->start_time)
            : $start;

        return response()->json([
            'status'         => true,
            'message'        => 'Ad promoted successfully',
            'wallet_balance' => $wallet->credits,
            'promo_start'    => $overallStart->toDateTimeString(),
            'promo_end'      => $end->toDateTimeString(),
            'extended'       => $isExtendingSamePlan,
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'status'  => false,
            'message' => $e->getMessage(),
        ]);
    }
}


public function freePublish(Request $request)
{
    $request->validate([
        'pck' => 'required|string|size:6',
    ]);

    $ad = AdsPost::where('pck', $request->pck)
                 ->where('user_id', Auth::id())
                 ->where('status', 'active')   // must still be draft
                 ->firstOrFail();

    $ad->update([
        'status'          => 'active',     // 1 = active / live
        'ad_type'         => 'free',
        'subscription_id' => null,
        'is_featured'     => 0,
        'credits'         => 0,
    ]);

    return response()->json([
        'status'  => true,
        'message' => 'Ad published for free',
        'slug'    => $ad->slug,
    ]);
}

public function sendWhatsappOtp(Request $request)
{
    $request->validate([
        'phone' => 'required'
    ]);

    try {

        $phone = $request->phone;

        if(substr($phone,0,3) != '+91'){
            $phone = '+91'.$phone;
        }

        $twilio = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );

        $twilio->verify->v2->services(
            config('services.twilio.verify_sid')
        )->verifications
        ->create($phone, "whatsapp");

        return response()->json([
            'status' => true,
            'message' => 'WhatsApp OTP sent successfully'
        ]);

    } catch(\Exception $e){

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ]);
    }
}public function verifyWhatsappOtp(Request $request)
{
    $request->validate([
        'phone' => 'required',
        'otp'   => 'required'
    ]);

    try {

        $phone = $request->phone;

        if(substr($phone,0,3) != '+91'){
            $phone = '+91'.$phone;
        }

        $twilio = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );

        $verification = $twilio->verify->v2->services(
            config('services.twilio.verify_sid')
        )->verificationChecks
        ->create([
            'to'   => $phone,
            'code' => $request->otp
        ]);

        if($verification->status == 'approved'){

            session([
                'verified_whatsapp_number' => $phone
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'WhatsApp verified successfully'
            ]);
        }

        return response()->json([
            'status'  => false,
            'message' => 'Invalid OTP'
        ]);

    } catch(\Exception $e){

        return response()->json([
            'status'  => false,
            'message' => $e->getMessage()
        ]);
    }
}



public function adDetail($pck)
{
    $userId = Auth::id();

    $ad = AdsPost::with(['category', 'subcategory', 'user'])
        ->where('pck', $pck)
        ->where('user_id', $userId)
        ->firstOrFail();

    // Purana orderByDesc()->first() sirf ek din ka row deta tha (galat end date).
    // Naya: MIN/MAX aggregate se poori promotion ka sahi start/end.
    $latestSlot = $this->getSlotSummary($ad->id);

    $ad->activeSlot = $latestSlot;
    $currentTime = now();

    if (!$latestSlot) {
        $ad->ad_status = 'free';
    } else {
        $start = \Carbon\Carbon::parse($latestSlot->start_time);
        $end   = \Carbon\Carbon::parse($latestSlot->end_time);
        if ($currentTime->lt($start)) {
            $ad->ad_status = 'scheduled';
        } elseif ($currentTime->between($start, $end)) {
            $ad->ad_status = 'active';
        } else {
            $ad->ad_status = 'expired';
        }
    }

    // ── ANALYTICS ──
    $analytics = \App\Models\Analytics::where('ad_id', $ad->id)
        ->selectRaw('type, SUM(count) as total')
        ->groupBy('type')
        ->pluck('total', 'type');

    $stats = [
        'views'     => $analytics->get('view', 0),
        'calls'     => $analytics->get('call', 0),
        'whatsapp'  => $analytics->get('whatsapp', 0),
    ];

    return view('ad-detail', compact('ad', 'stats'));
}

public function myow()
{
    $userId      = Auth::id();
    $currentTime = now();

    /*
    ================================================
    FETCH ALL USER ADS WITH SLOT + KEYWORD
    ================================================
    */
    $ads = AdsPost::with(['category', 'subcategory', 'user'])
        ->where('user_id', $userId)
        ->latest('id')
        ->get();

    /*
    ================================================
    ATTACH SLOT INFO + STATUS TO EACH AD
    ================================================

    ad_status:
      'active'    → slot exists AND now() is between start_time & end_time
      'scheduled' → slot exists AND start_time > now()  (future slot)
      'expired'   → slot exists AND end_time < now()    (past slot)
                    OR no slot at all (never promoted)
    ================================================
    */
    $allAds       = collect();
$activeAds    = collect();
$scheduledAds = collect();
$expiredAds   = collect();
$freeAds      = collect();

    foreach ($ads as $ad) {

        /*
        Poori promotion ka sahi start/end (MIN/MAX aggregate),
        kyunki ab har din ka alag row hota hai ad_slots mein.
        */
        $latestSlot = $this->getSlotSummary($ad->id);

$ad->activeSlot = $latestSlot;

if (!$latestSlot) {

    // Free Ad
    $ad->ad_status = 'free';

    $freeAds->push($ad);
    $activeAds->push($ad);   // Free ad also appears in Active

} else {

    $start = \Carbon\Carbon::parse($latestSlot->start_time);
    $end   = \Carbon\Carbon::parse($latestSlot->end_time);

    if ($currentTime->lt($start)) {

        $ad->ad_status = 'scheduled';
        $scheduledAds->push($ad);

    } elseif ($currentTime->between($start, $end)) {

        $ad->ad_status = 'active';
        $activeAds->push($ad);

    } else {

        $ad->ad_status = 'expired';
        $expiredAds->push($ad);

    }
}

$allAds->push($ad);

    }

    return view('myads', [
    'allAds'       => $allAds,
    'activeAds'    => $activeAds,
    'scheduledAds' => $scheduledAds,
    'expiredAds'   => $expiredAds,
    'freeAds'      => $freeAds,
]);
}

// HomeController.php
public function suspendAd($pck)
{
    $userId = Auth::id();

    $ad = AdsPost::where('pck', $pck)
        ->where('user_id', $userId)
        ->firstOrFail();

    $newStatus = $ad->status === 'suspended' ? 'active' : 'suspended';
    $message   = $newStatus === 'suspended'
        ? 'Ad suspended successfully.'
        : 'Ad activated successfully.';

    // Table naam 'ads' hai — ads_posts nahi
    \DB::table('ads')
        ->where('id', $ad->id)
        ->update(['status' => $newStatus]);

    return response()->json([
        'status'     => true,
        'message'    => $message,
        'new_status' => $newStatus,
    ]);
}






}
