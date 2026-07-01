<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\FooterSection;
use App\Models\Admin\CmsPage;

class FooterSectionController extends Controller
{
   public function index()
{
    $sections = FooterSection::with('pages')
        ->latest()
        ->get();

    $pages = CmsPage::where(
        'status',
        'Published'
    )->latest()->get();

    return view(
        'admin.pages.footer',
        compact(
            'sections',
            'pages'
        )
    );
}

    public function store(Request $request)
    {
        FooterSection::create([

            'name' => $request->name,

            'status' => $request->status

        ]);

        return back()->with(
            'success',
            'Footer Section Added'
        );
    }

    public function update(Request $request,$id)
    {
        FooterSection::findOrFail($id)
        ->update([

            'name' => $request->name,

            'status' => $request->status

        ]);

        return back()->with(
            'success',
            'Footer Section Updated'
        );
    }

    public function delete($id)
    {
        FooterSection::findOrFail($id)->delete();

        return response()->json([
            'status' => true
        ]);
    }
public function assignPage(Request $request)
{
    $page = CmsPage::findOrFail(
        $request->page_id
    );

    /*
    =====================================
    CHECKED
    =====================================
    */

    if($request->checked == 'true'){

        $page->footer_section_id =
            $request->section_id;

    }else{

        /*
        =====================================
        REMOVE FROM FOOTER
        =====================================
        */

        $page->footer_section_id = null;

    }

    $page->save();

    return response()->json([

        'status' => true,
        'message' => 'Page Updated'

    ]);
}
}