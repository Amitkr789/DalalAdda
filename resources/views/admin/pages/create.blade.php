@extends('admin.layouts.app')

@section('title', 'Add CMS Page')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap');

    :root{
        --paper:#F7F6F2; --surface:#FFFFFF; --border:#E6E2D8;
        --ink:#1B1D24; --ink-soft:#5B5E68; --muted:#9C9D95;
        --accent:#FF5A36; --accent-soft:#FFF0EA;
        --down:#5B6472; --critical:#AD4224; --good:#1F7A54;
        --radius:10px;
    }
    #cmsFormPage{
        font-family:'Inter',system-ui,sans-serif; color:var(--ink);
        background:var(--paper); padding:28px; border-radius:18px;
    }
    #cmsFormPage .eyebrow{ font-size:.7rem; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); font-weight:600; }

    /* header */
    .dash-head{ display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:14px; margin-bottom:20px; }
    .dash-head h4{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.6rem; color:var(--ink); margin:0 0 2px; }
    .dash-head .sub{ color:var(--ink-soft); font-size:.85rem; }

    .btn-ghost-link{ display:inline-flex; align-items:center; gap:6px; border:1px solid var(--border); background:var(--surface); color:var(--ink-soft); border-radius:9px; padding:9px 16px; font-size:.82rem; font-weight:600; text-decoration:none; }
    .btn-ghost-link:hover{ border-color:var(--ink); color:var(--ink); }

    /* panel */
    .panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); margin-bottom:20px; }
    .panel-head{ padding:16px 20px; border-bottom:1px solid var(--border); display:flex; align-items:center; gap:8px; }
    .panel-head .dot{ width:8px; height:8px; border-radius:50%; background:var(--accent); flex-shrink:0; }
    .panel-head h6{ font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:.95rem; margin:0; color:var(--ink); }
    .panel-head .note{ font-size:.75rem; color:var(--muted); margin-left:auto; }
    .panel-body{ padding:22px; }

    /* form */
    .form-label-brand{ font-size:.72rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:600; margin-bottom:6px; display:block; }
    .form-control-brand, .form-select-brand{
        width:100%; border:1px solid var(--border); border-radius:9px; padding:11px 13px;
        font-size:.87rem; color:var(--ink); background:var(--paper);
    }
    .form-control-brand:focus, .form-select-brand:focus{ outline:none; border-color:var(--ink); background:var(--surface); }
    .field-group{ margin-bottom:18px; }
    .field-hint{ font-size:.76rem; color:var(--muted); margin-top:5px; }

    /* upload box (matches manage-images style) */
    .upload-box{
        width:100%; min-height:130px; border:2px dashed var(--border); border-radius:14px;
        display:flex; flex-direction:column; justify-content:center; align-items:center;
        cursor:pointer; background:var(--paper); transition:.2s; text-align:center; padding:22px;
    }
    .upload-box:hover, .upload-box.dragover{ border-color:var(--accent); background:var(--accent-soft); }
    .upload-icon{
        width:44px; height:44px; border-radius:50%; background:var(--accent); color:#fff;
        display:flex; align-items:center; justify-content:center; font-size:20px; margin-bottom:10px;
    }
    .upload-box h5{ font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:.9rem; margin:0 0 3px; color:var(--ink); }
    .upload-box p{ font-size:.78rem; color:var(--ink-soft); margin:0; }
    .browse-text{ color:var(--accent); font-weight:700; }

    .preview-image-box img{ border-radius:12px; border:1px solid var(--border); }
    .preview-image-box .position-relative:hover img{ transform:scale(1.03); }
    .preview-image-box img{ transition:.2s; }
    .preview-image-box .removePreviewImage{
        width:26px; height:26px; border-radius:50%; border:none; background:rgba(27,29,36,.75);
        color:#fff; display:inline-flex; align-items:center; justify-content:center; font-size:.9rem; line-height:1;
    }
    .preview-image-box .removePreviewImage:hover{ background:var(--critical); }

    .seo-block{ background:var(--paper); border:1px solid var(--border); border-radius:12px; padding:20px; margin-top:8px; }

    .btn-solid{ border:1px solid var(--ink); background:var(--ink); color:#fff; border-radius:9px; padding:11px 22px; font-size:.87rem; font-weight:600; display:inline-flex; align-items:center; gap:7px; }
    .btn-solid:hover{ background:#000; color:#fff; }
    .btn-solid.accent{ background:var(--accent); border-color:var(--accent); }
    .btn-solid.accent:hover{ background:#e8451f; }

    /* CKEditor container restyle */
    .ck-editor-wrap .ck.ck-toolbar{ background:var(--paper) !important; border-color:var(--border) !important; border-radius:9px 9px 0 0 !important; }
    .ck-editor-wrap .ck.ck-editor__main>.ck-editor__editable{ background:var(--surface) !important; border-color:var(--border) !important; border-radius:0 0 9px 9px !important; min-height:220px; }
    .ck-editor-wrap .ck.ck-editor__editable.ck-focused{ border-color:var(--ink) !important; box-shadow:none !important; }

    @media (max-width:767px){
        #cmsFormPage{ padding:18px; }
    }
</style>

<div class="pc-container">
    <div class="pc-content">
        <div id="cmsFormPage">

            <!-- HEADER -->
            <div class="dash-head">
                <div>
                    <span class="eyebrow">Content management</span>
                    <h4>Add CMS Page</h4>
                    <div class="sub">Create a new static content page with SEO details</div>
                </div>
                <a href="/admin/cms" class="btn-ghost-link"><i class="ti ti-arrow-left"></i> Back to pages</a>
            </div>

            <form action="/admin/cms/store" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- PAGE CONTENT -->
                <div class="panel">
                    <div class="panel-head"><span class="dot"></span><h6>Page Content</h6></div>
                    <div class="panel-body">

                        <div class="field-group">
                            <label class="form-label-brand">Title</label>
                            <input type="text" name="title" class="form-control-brand">
                        </div>

                        <div class="field-group">
                            <label class="form-label-brand">Gallery Images</label>
                            <input type="file" name="gallery[]" multiple class="form-control-brand" id="galleryInput" style="padding:9px 13px;">
                            <div class="field-hint">You can select multiple images.</div>
                        </div>

                        <!-- IMAGE PREVIEW -->
                        <div class="row g-2 mb-4" id="previewContainer"></div>

                        <div class="field-group">
                            <label class="form-label-brand">Content</label>
                            <div class="ck-editor-wrap">
                                <textarea name="content" id="editor" class="form-control-brand"></textarea>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- SEO SETTINGS -->
                <div class="panel">
                    <div class="panel-head"><span class="dot"></span><h6>SEO Settings</h6></div>
                    <div class="panel-body">

                        <div class="field-group">
                            <label class="form-label-brand">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control-brand">
                        </div>

                        <div class="field-group">
                            <label class="form-label-brand">Meta Description</label>
                            <textarea name="meta_description" class="form-control-brand" rows="3"></textarea>
                        </div>

                        <div class="field-group mb-0">
                            <label class="form-label-brand">Schema Markup JSON</label>
                            <textarea name="schema_markup" rows="6" class="form-control-brand"></textarea>
                        </div>

                    </div>
                </div>

                <!-- PAGE SETTINGS -->
                <div class="panel">
                    <div class="panel-head"><span class="dot"></span><h6>Page Settings</h6></div>
                    <div class="panel-body">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="field-group mb-0">
                                    <label class="form-label-brand">Footer Section</label>
                                    <select name="footer_section_id" class="form-select-brand">
                                        <option value="">Hide From Footer</option>
                                        @foreach($sections as $section)
                                            <option value="{{ $section->id }}">{{ $section->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="field-group mb-0">
                                    <label class="form-label-brand">Status</label>
                                    <select name="status" class="form-select-brand">
                                        <option value="Published">Published</option>
                                        <option value="Draft">Draft</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <button class="btn-solid accent"><i class="ti ti-check"></i> Save Page</button>

            </form>

        </div>
    </div>
</div>

<!-- CKEDITOR -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
class MyUploadAdapter {

    constructor(loader) {
        this.loader = loader;
    }

    upload() {

        return this.loader.file.then(file => {

            return new Promise((resolve, reject) => {

                let data = new FormData();

                data.append('upload', file);

                $.ajax({

                    url: '/admin/ckeditor/upload',

                    type: 'POST',

                    data: data,

                    processData: false,

                    contentType: false,

                    headers: {
                        'X-CSRF-TOKEN':
                        $('meta[name="csrf-token"]').attr('content')
                    },

                    success: function(response){

                        resolve({
                            default: response.url
                        });

                    },

                    error: function(xhr){

                        reject('Upload failed');

                    }

                });

            });

        });

    }

}

function MyCustomUploadAdapterPlugin(editor){

    editor.plugins.get('FileRepository')
        .createUploadAdapter = (loader) => {

            return new MyUploadAdapter(loader);

        };

}

ClassicEditor.create(
    document.querySelector('#editor'),
    {

        extraPlugins: [MyCustomUploadAdapterPlugin],

        toolbar: [
    'undo',
    'redo',
    '|',

    'heading',
    '|',

    'bold',
    'italic',
    'underline',
    'strikethrough',
    'code',
    'subscript',
    'superscript',
    '|',

    'fontSize',
    'fontFamily',
    'fontColor',
    'fontBackgroundColor',
    '|',

    'link',
    'uploadImage',
    'insertTable',
    'blockQuote',
    'horizontalLine',
    '|',

    'bulletedList',
    'numberedList',
    'todoList',
    '|',

    'alignment',
    '|',

    'outdent',
    'indent',
    '|',

    'removeFormat',
    'sourceEditing'
]

    }
)
.catch(error => {
    console.error(error);
});

$("#galleryInput").on(
    "change",
    function(){

    $("#previewContainer").html('');

    let files = this.files;

    for(let i = 0; i < files.length; i++){

        let reader = new FileReader();

        reader.onload = function(e){

            $("#previewContainer").append(`

                <div class="col-lg-3 col-6 preview-image-box">

                    <div class="position-relative">

                        <img src="${e.target.result}"
                             class="img-fluid border"
                             style="
                                height:140px;
                                width:100%;
                                object-fit:cover;
                             ">

                        <button type="button"
                                class="btn btn-sm position-absolute top-0 end-0 m-2 removePreviewImage"
                                style="
                                    padding:0;
                                ">

                            <i class="ti ti-x"></i>

                        </button>

                    </div>

                </div>

            `);

        }

        reader.readAsDataURL(files[i]);

    }

});


/* REMOVE PREVIEW UI */

$(document).on(
    'click',
    '.removePreviewImage',
    function(){

    $(this)
    .closest('.preview-image-box')
    .remove();

});

</script>

@endsection