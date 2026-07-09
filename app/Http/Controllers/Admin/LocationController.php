<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use App\Models\Admin\Country;
use App\Models\Admin\State;
use App\Models\Admin\City;

class LocationController extends Controller
{
    // ===================================
    // PAGE
    // ===================================

    public function index()
    {
        $countries = Country::with(
            'states.cities'
        )->latest()->get();

        return view(
            'admin.pages.location',
            compact('countries')
        );
    }

    // ===================================
    // INSTALL COUNTRY FROM JSON
    // ===================================

    public function installCountry(Request $request)
    {
        $request->validate([
            'json_file' => 'required|file|mimes:json|max:5120',
        ]);

        $file    = $request->file('json_file');
        $content = file_get_contents($file->getRealPath());
        $data    = json_decode($content, true);

        // ── JSON validation ──────────────────────
        if (
            json_last_error() !== JSON_ERROR_NONE ||
            empty($data['country']) ||
            empty($data['states'])
        ) {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid JSON format. Make sure it has "country" and "states" keys.',
            ]);
        }

        $countryName = trim($data['country']);

        // ── Duplicate check ──────────────────────
        $existingCountry = Country::where('name', $countryName)->first();

        if ($existingCountry) {
            return response()->json([
                'status'  => false,
                'message' => '"' . $countryName . '" is already installed. Delete it first to reinstall.',
            ]);
        }

        // ── Insert Country ───────────────────────
        $country = Country::create([
            'name'        => $countryName,
            'slug'        => Str::slug($countryName),
            'description' => null,
            'image'       => null,
            'status' =>     'inactive',
        ]);

        $stateCount = 0;
        $cityCount  = 0;

        // ── Insert States + Cities ───────────────
        foreach ($data['states'] as $stateData) {

            $stateName = trim($stateData['name'] ?? '');

            if (empty($stateName)) continue;

            $state = State::create([
                'country_id' => $country->id,
                'name'       => $stateName,
                'slug'       => Str::slug($stateName),
            ]);

            $stateCount++;

            foreach (($stateData['cities'] ?? []) as $cityName) {

                $cityName = trim($cityName);

                if (empty($cityName)) continue;

                City::create([
                    'state_id' => $state->id,
                    'name'     => $cityName,
                    'slug'     => Str::slug($cityName) . '-' . strtolower(substr($cityName, -1)),
                ]);

                $cityCount++;
            }
        }

        return response()->json([
            'status'  => true,
            'message' => '"' . $countryName . '" installed successfully! '
                       . $stateCount . ' states and '
                       . $cityCount  . ' cities added.',
        ]);
    }

    // ===================================
    // STORE (Manual)
    // ===================================

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName =
                time() . '_' .
                $request->image->getClientOriginalName();

            $request->image->move(
                $_SERVER['DOCUMENT_ROOT'] . '/uploads/countries',
                $imageName
            );
        }

        $country = Country::create([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'description' => $request->description,
            'image'       => $imageName,
        ]);

        if ($request->states) {
            foreach ($request->states as $key => $stateName) {
                if ($stateName) {
                    $state = State::create([
                        'country_id' => $country->id,
                        'name'       => $stateName,
                        'slug'       => Str::slug($stateName),
                    ]);

                    if (isset($request->cities[$key])) {
                        foreach ($request->cities[$key] as $cityName) {
                            if ($cityName) {
                                City::create([
                                    'state_id' => $state->id,
                                    'name'     => $cityName,
                                    'slug'     => Str::slug($cityName) . '-' . strtolower(substr($cityName, -1)) . '-' . $state->id,
                                ]);
                            }
                        }
                    }
                }
            }
        }

        return response()->json(['status' => true]);
    }

    // ===================================
    // UPDATE
    // ===================================

    public function update(Request $request, $id)
    {
        $country = Country::findOrFail($id);

        if ($request->hasFile('image')) {
            if ($country->image) {
                $old = public_path('uploads/countries/' . $country->image);
                if (file_exists($old)) unlink($old);
            }

            $imageName =
                time() . '_' .
                $request->image->getClientOriginalName();

            $request->image->move(
                $_SERVER['DOCUMENT_ROOT'] . '/uploads/countries',
                $imageName
            );

            $country->image = $imageName;
        }

        $country->name        = $request->name;
        $country->description = $request->description;
        $country->slug        = Str::slug($request->name);
        $country->save();

        foreach ($country->states as $st) {
            City::where('state_id', $st->id)->delete();
        }

        State::where('country_id', $country->id)->delete();

        if ($request->states) {
            foreach ($request->states as $key => $stateName) {
                if ($stateName) {
                    $state = State::create([
                        'country_id' => $country->id,
                        'name'       => $stateName,
                        'slug'       => Str::slug($stateName),
                    ]);

                    if (isset($request->cities[$key])) {
                        foreach ($request->cities[$key] as $cityName) {
                            if ($cityName) {
                                City::create([
                                    'state_id' => $state->id,
                                    'name'     => $cityName,
                                    'slug'     => Str::slug($cityName) . '-' . strtolower(substr($cityName, -1)),
                                ]);
                            }
                        }
                    }
                }
            }
        }

        return response()->json(['status' => true]);
    }

    // ===================================
    // DELETE
    // ===================================

    public function delete($id)
    {
        $country = Country::findOrFail($id);

        if ($country->image) {
            $path = public_path('uploads/countries/' . $country->image);
            if (file_exists($path)) unlink($path);
        }

        foreach ($country->states as $state) {
            City::where('state_id', $state->id)->delete();
        }

        State::where('country_id', $country->id)->delete();

        $country->delete();

        return response()->json(['status' => true]);
    }
    public function toggleStatus($id)
    {
        $country = Country::findOrFail($id);
        $country->status = $country->status === 'active' ? 'inactive' : 'active';
        $country->save();
        Cache::forget('global_countries');
        return response()->json(['status' => $country->status]);
    }
}