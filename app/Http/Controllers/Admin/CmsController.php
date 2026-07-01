<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\CmsPage;
use Illuminate\Support\Str;
use App\Models\Admin\FooterSection;
class CmsController extends Controller
{
     public function index()
    {
        $pages = CmsPage::latest()->paginate(10);

        return view(
            'admin.pages.cms',
            compact('pages')
        );
    }

    public function create()
{
    $sections = FooterSection::where(
        'status',
        1
    )->get();

    return view(
        'admin.pages.create',
        compact('sections')
    );
}

    public function store(Request $request)
    {
        $gallery = [];

        if($request->hasFile('gallery')){

            foreach($request->file('gallery') as $file){

                $name = time().'_'.$file->getClientOriginalName();

                $file->move(
              
                $_SERVER['DOCUMENT_ROOT'].'/uploads/cms',
                $name
                );

                $gallery[] = $name;
            }
        }

        CmsPage::create([

            'title' => $request->title,

            'slug' => Str::slug($request->title),

            'content' => $request->content,

            'meta_title' => $request->meta_title,

            'meta_description' => $request->meta_description,

            'schema_markup' => $request->schema_markup,

            'gallery' => $gallery,

            'footer_section_id' => $request->footer_section_id,

            'status' => $request->status
        ]);

        return redirect('/admin/cms')
        ->with(
            'success',
            'Page Created Successfully'
        );
    }

   public function edit($id)
    {
        $page = CmsPage::findOrFail($id);

        $sections = FooterSection::where(
            'status',
            1
        )->get();

        return view(
            'admin.pages.edit',
            compact(
                'page',
                'sections'
            )
        );
    }

    public function update(Request $request,$id)
{
    $page = CmsPage::findOrFail($id);

    // OLD GALLERY
    $gallery = $request->old_gallery ?? [];

    // NEW IMAGES
    if($request->hasFile('gallery')){

        foreach($request->file('gallery') as $file){

            $name = time().'_'.$file->getClientOriginalName();

            $file->move(
                $_SERVER['DOCUMENT_ROOT'].'/uploads/cms',
                $name
            );

            $gallery[] = $name;
        }
    }

    $page->update([

        'title' => $request->title,

        'slug' => \Str::slug($request->title),

        'content' => $request->content,

        'meta_title' => $request->meta_title,

        'meta_description' => $request->meta_description,

        'schema_markup' => $request->schema_markup,

        'gallery' => $gallery,
        
        'footer_section_id' => $request->footer_section_id,

        'status' => $request->status
    ]);

    return redirect('/admin/cms')
    ->with(
        'success',
        'Page Updated Successfully'
    );
}

    public function destroy($id)
    {
        CmsPage::findOrFail($id)->delete();

        return response()->json([
            'status' => true
        ]);
    }

    public function show($slug)
    {
        $page = CmsPage::where(
            'slug',
            $slug
        )->where(
            'status',
            'Published'
        )->firstOrFail();

        return view(
            'cms.page',
            compact('page')
        );
    }


public function ckeditorUpload(Request $request)
{
    if($request->hasFile('upload')){

        $file = $request->file('upload');

        $name =
            time().'_'.uniqid().'.'.
            $file->getClientOriginalExtension();

        $path =
            $_SERVER['DOCUMENT_ROOT'].'/uploads/cms';
        if(!file_exists($path)){
            mkdir($path,0775,true);
        }

        $file->move($path,$name);

        return response()->json([

            'url' => asset(
                'uploads/cms/'.$name
            )

        ]);
    }

    return response()->json([
        'error' => 'No file uploaded'
    ],422);
}
}
