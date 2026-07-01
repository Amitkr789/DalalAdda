<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Admin\State;
use App\Models\Admin\City;
use App\Models\Admin\SubCategory;

class Mysearchlocation extends Controller
{
    /*
    =====================================
    STATES
    =====================================
    */

    public function getStates($countryId)
    {

        $states = State::where(
            'country_id',
            $countryId
        )->get();

        return response()->json([

            'status' => true,
            'data' => $states

        ]);

    }

    /*
    =====================================
    CITIES
    =====================================
    */

    public function getCities($stateId)
    {

        $cities = City::where(
            'state_id',
            $stateId
        )->get();

        return response()->json([

            'status' => true,
            'data' => $cities

        ]);

    }

    /*
    =====================================
    SUB CATEGORIES
    =====================================
    */

    public function getSubcategories($categoryId)
    {

        $subcategories = SubCategory::where(
            'category_id',
            $categoryId
        )->get();

        return response()->json([

            'status' => true,
            'subcategories' => $subcategories

        ]);

    }
}