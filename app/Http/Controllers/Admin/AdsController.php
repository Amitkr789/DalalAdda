<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AdsPost;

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

        public function changeStatus(Request $request)
    {
        $ad = AdsPost::findOrFail($request->id);

        $ad->status = $request->status;

        $ad->save();

        return response()->json([
            'status' => true
        ]);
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
public function update(Request $request, $id)
{
    $ad = AdsPost::findOrFail($id);

    $existingImages = is_array($ad->images) ? $ad->images : (json_decode($ad->images, true) ?? []);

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
    $ad->images          = $existingImages;
    $ad->save();

    return response()->json([
        'status'  => true,
        'message' => 'Ad updated successfully',
        'images'  => $existingImages,
    ]);
}
}
