<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\AdsPost;
use App\Models\AdsFieldValue;
use App\Models\Admin\Category;
use App\Models\Admin\Country;

class AdsController extends Controller
{
   public function index()
        {
             $ads = AdsPost::with('user')
                ->latest()
                ->paginate(5000);


            return view('admin.pages.adsmanage', compact('ads'));
        }

    public function destroy($id)
    {
        $ad = AdsPost::find($id);

        if(!$ad){

            return response()->json([
                'status' => false,
                'message' => 'Advertisement not found'
            ],404);

        }

        // SAFE IMAGES ARRAY
        $images = is_array($ad->images)
            ? $ad->images
            : json_decode($ad->images,true);

        if(is_array($images)){

            foreach($images as $img){

                $path = public_path(
                    'uploads/ads/'.$img
                );

                if(file_exists($path)){

                    unlink($path);

                }

            }

        }

        $ad->delete();

        return response()->json([
            'status' => true,
            'message' => 'Advertisement deleted successfully'
        ]);
    }

    /**
     * LIFECYCLE / VISIBILITY STATUS
     * (Active / Blocked / Pending) — unchanged, this is the field
     * that already existed before this feature was added.
     */
        public function changeStatus(Request $request)
    {
        $ad = AdsPost::findOrFail($request->id);

        $ad->status = $request->status;

        $ad->save();

        return response()->json([
            'status' => true
        ]);
    }

    /**
     * ==========================================================
     * ADMIN MODERATION — ACCEPT / REJECT (single ad)
     * ==========================================================
     * This is the NEW field you asked for. It is completely
     * separate from `status` above: `status` controls whether the
     * ad is active/blocked, `approval_status` records whether the
     * admin has accepted or rejected the submission.
     */
    public function changeApproval(Request $request)
    {
        $request->validate([
            'id'     => 'required|exists:ads,id',
            'action' => 'required|in:approved,rejected',
            'reason' => 'nullable|string|max:1000',
        ]);

        $ad = AdsPost::findOrFail($request->id);

        $ad->approval_status  = $request->action;
        $ad->rejection_reason = $request->action === 'rejected'
            ? $request->reason
            : null;

        $ad->save();

        return response()->json([
            'status'  => true,
            'message' => $request->action === 'approved'
                ? 'Advertisement approved'
                : 'Advertisement rejected',
            'approval_status' => $ad->approval_status,
        ]);
    }

    /**
     * BULK ACCEPT / REJECT
     * Matches the "Approve selected" / "Reject selected" buttons
     * already in the admin toolbar, and the existing
     * POST /admin/ads/bulk-status route in your routes file.
     * NOTE: despite the route being named "bulk-status", this
     * writes to `approval_status`, not `status` — that's the
     * naming your app already had wired before this feature.
     */
    public function bulkStatus(Request $request)
    {
        $request->validate([
            'ids'    => 'required|array',
            'status' => 'required|in:approved,rejected',
        ]);

        AdsPost::whereIn('id', $request->ids)->update([
            'approval_status' => $request->status,
        ]);

        return response()->json(['status' => true]);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
        ]);

        $ads = AdsPost::whereIn('id', $request->ids)->get();

        foreach ($ads as $ad) {

            $images = is_array($ad->images)
                ? $ad->images
                : json_decode($ad->images, true);

            if (is_array($images)) {
                foreach ($images as $img) {
                    $path = public_path('uploads/ads/' . $img);
                    if (file_exists($path)) {
                        unlink($path);
                    }
                }
            }

            $ad->delete();
        }

        return response()->json(['status' => true]);
    }

    public function bulkHomepage(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
        ]);

        $count = AdsPost::where('is_featured', 1)->count();

        foreach ($request->ids as $id) {

            $ad = AdsPost::find($id);

            if ($ad && !$ad->is_featured) {
                $count++;
                $ad->update([
                    'is_featured'    => 1,
                    'featured_order' => $count,
                ]);
            }
        }

        return response()->json(['status' => true]);
    }

    public function star($id)
{
    $ad = AdsPost::findOrFail($id);

    /*
    ============================
    REMOVE FROM HOME
    ============================
    */

    if($ad->is_featured){

        $removedOrder = $ad->featured_order;

        $ad->update([

            'is_featured'   => 0,
            'featured_order'=> null

        ]);

        AdsPost::where(
            'featured_order',
            '>',
            $removedOrder
        )
        ->decrement('featured_order');

    }

    /*
    ============================
    ADD TO HOME
    ============================
    */

    else{

        $count = AdsPost::where(
            'is_featured',
            1
        )->count();

        // MAX 8 ADS ONLY

        // if($count >= 8){

        //     return response()->json([

        //         'status' => false,
        //         'message'=> 'Maximum 8 homepage ads allowed'

        //     ]);

        // }

        $ad->update([

            'is_featured'   => 1,

            'featured_order'=> $count + 1

        ]);

    }

    return response()->json([

        'status' => true

    ]);
}
public function imagesview(){
     $ads = AdsPost::with('user')
                ->latest()
                ->paginate(5000);


            return view('admin.pages.imagesview', compact('ads'));
}

    /**
     * ==========================================================
     * ADMIN — EDIT AD FORM
     * ==========================================================
     * Shows the full edit form for a single ad. This reuses the
     * same fields the user sees on their own "Edit Ad" page
     * (images, category/subcategory, description, contact info,
     * locations, social links, dynamic extra fields) but rendered
     * inside the admin layout, and without phone OTP verification
     * since the admin is trusted to edit contact details directly.
     */
    public function edit($id)
    {
        $ad = AdsPost::with('category')->findOrFail($id);

        $slot = DB::table('ad_slots')->where('ad_id', $ad->id)->first();

        $ad->social_links = $ad->social_links ?? [];

        $categories = Category::latest()->get();
        $countries  = Country::where('status', 'active')
            ->orderBy('name')
            ->get();

        $selectedLocations = $ad->locations ?? [];

        $existingFieldValues = AdsFieldValue::where('ad_id', $ad->id)
            ->get()
            ->mapWithKeys(function ($item) {

                $value = $item->value;

                if (is_string($value)) {
                    $decoded = json_decode($value, true);

                    if (json_last_error() === JSON_ERROR_NONE) {
                        $value = $decoded;
                    }
                }

                return [$item->field_id => $value];
            })
            ->toArray();

        return view('admin.pages.ads-edit', compact(
            'ad',
            'categories',
            'countries',
            'selectedLocations',
            'existingFieldValues',
            'slot'
        ));
    }

    /**
     * ==========================================================
     * ADMIN — UPDATE AD (full edit, replaces the old images-only
     * version of update())
     * ==========================================================
     * NOTE: unlike HomeController::updateAd() (the user-facing
     * version) this does NOT run images through the Sightengine
     * nudity check and does NOT require phone OTP — the admin is
     * a trusted actor editing on behalf of the platform. If you'd
     * rather keep moderation consistent for admin uploads too,
     * say so and it can be added back in.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title'           => 'required',
            'description'     => 'required',
            'phone_number'    => 'required',
            'category_id'     => 'required',
            'subcategory_id'  => 'required',
            'new_images.*'    => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $ad = AdsPost::findOrFail($id);

        // ── EXISTING IMAGES ──
        $existingImages = is_array($ad->images)
            ? $ad->images
            : (json_decode($ad->images, true) ?? []);

        // ── REMOVE IMAGES MARKED FOR DELETION ──
        $removedImages = $request->removed_images
            ? json_decode($request->removed_images, true)
            : [];

        if (is_array($removedImages)) {
            foreach ($removedImages as $img) {
                $path = public_path('uploads/ads/' . $img);
                if (file_exists($path)) {
                    unlink($path);
                }
                $existingImages = array_values(array_diff($existingImages, [$img]));
            }
        }

        // ── ADD NEW IMAGES ──
        if ($request->hasFile('new_images')) {
            $uploadPath = public_path('uploads/ads');

            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }

            foreach ($request->file('new_images') as $image) {
                $imageName = time() . '_' . rand(1000, 9999) . '.' . $image->getClientOriginalExtension();
                $image->move($uploadPath, $imageName);
                $existingImages[] = $imageName;
            }
        }

        // ── META KEYWORDS ──
        $metaKeywords = $request->meta_keywords;
        if (!is_array($metaKeywords)) {
            $metaKeywords = [];
        }

        // ── SOCIAL LINKS ──
        $socialLinks = $request->social_links ?? [];

        $ad->update([
            'title'           => $request->title,
            'description'     => $request->description,
            'category_id'     => $request->category_id,
            'subcategory_id'  => $request->subcategory_id,
            'phone_number'    => $request->phone_number,
            'whatsapp_number' => $request->whatsapp_number ?: null,
            'telegram'        => $request->telegram_number ?: null,
            'meta_keywords'   => $metaKeywords,
            'locations'       => $request->locations ?? [],
            'social_links'    => $socialLinks,
            'images'          => $existingImages,
        ]);

        // ── EXTRA DYNAMIC FIELDS ──
        if ($request->has('extra_fields') && is_array($request->extra_fields)) {
            foreach ($request->extra_fields as $fieldId => $value) {
                AdsFieldValue::updateOrCreate(
                    ['ad_id' => $ad->id, 'field_id' => $fieldId],
                    ['value' => $value]
                );
            }
        }

        if ($request->hasFile('extra_fields')) {
            $extraFieldsPath = public_path('uploads/ads_fields');
            if (!file_exists($extraFieldsPath)) {
                mkdir($extraFieldsPath, 0775, true);
            }

            foreach ($request->file('extra_fields') as $fieldId => $file) {
                if ($file && $file->isValid()) {
                    $fileName = time() . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
                    $file->move($extraFieldsPath, $fileName);

                    AdsFieldValue::updateOrCreate(
                        ['ad_id' => $ad->id, 'field_id' => $fieldId],
                        ['value' => $fileName]
                    );
                }
            }
        }

        return response()->json([
            'status'  => true,
            'message' => 'Advertisement updated successfully',
            'images'  => $existingImages,
        ]);
    }
}
