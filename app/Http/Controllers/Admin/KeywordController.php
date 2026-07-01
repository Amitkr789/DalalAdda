<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Keyword;

class KeywordController extends Controller
{
    // VIEW PAGE
    public function keyword()
    {
        $keywords = Keyword::latest()->get();
        return view('admin.pages.keyword', compact('keywords'));
    }

    // STORE
    public function store(Request $request)
    {
        Keyword::create([
            'keyword'     => $request->keyword,
            'credits'     => $request->credits,
            'days'        => $request->days,
            'boost'       => $request->boost,
            'description' => $request->description,
            'status'      => $request->status,
            'plan_key'    => $request->plan_key,
        ]);

        return response()->json(['status' => true]);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        Keyword::findOrFail($id)->update([
            'keyword'     => $request->keyword,
            'credits'     => $request->credits,
            'days'        => $request->days,
            'boost'       => $request->boost,
            'description' => $request->description,
            'status'      => $request->status,
            'plan_key'    => $request->plan_key,
        ]);

        return response()->json(['status' => true]);
    }

    // DELETE
    public function delete($id)
    {
        Keyword::findOrFail($id)->delete();
        return response()->json(['status' => true]);
    }
}