@extends('admin.layouts.app')

@section('title', 'Blog Categories')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap');
    :root{
        --paper:#F7F6F2; --surface:#FFFFFF; --border:#E6E2D8;
        --ink:#1B1D24; --ink-soft:#5B5E68; --muted:#9C9D95;
        --accent:#FF5A36; --good:#1F7A54; --critical:#AD4224; --radius:10px;
    }
    #blogCatPage{ font-family:'Inter',system-ui,sans-serif; color:var(--ink); background:var(--paper); padding:28px; border-radius:18px; }
    .dash-head{ display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:14px; margin-bottom:20px; }
    .dash-head h4{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.6rem; color:var(--ink); margin:0 0 2px; }
    .dash-head .sub{ color:var(--ink-soft); font-size:.85rem; }
    .btn-solid{ border:1px solid var(--ink); background:var(--ink); color:#fff; border-radius:9px; padding:10px 20px; font-size:.85rem; font-weight:600; display:inline-flex; align-items:center; gap:7px; cursor:pointer; }
    .btn-solid.accent{ background:var(--accent); border-color:var(--accent); }
    .btn-solid:disabled{ opacity:.6; cursor:not-allowed; }

    /* toast (replaces the old server-rendered flash banner since we no longer reload) */
    .flash-toast{
        position:fixed; top:20px; right:20px; z-index:2000; min-width:260px; max-width:360px;
        background:#E9F6EF; border:1px solid #BFE6D2; color:var(--good); padding:12px 16px; border-radius:10px;
        font-size:.85rem; font-weight:500; display:flex; align-items:center; gap:8px;
        box-shadow:0 8px 24px rgba(27,29,36,.12); opacity:0; transform:translateY(-8px); transition:.2s;
        pointer-events:none;
    }
    .flash-toast.show{ opacity:1; transform:translateY(0); }
    .flash-toast.error{ background:#FBEDEA; border-color:#EFDAD1; color:var(--critical); }

    .panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); }
    .panel-body{ padding:6px 20px 18px; }
    .ads-table{ width:100%; border-collapse:collapse; }
    .ads-table th{ text-align:left; font-size:.68rem; text-transform:uppercase; letter-spacing:.07em; color:var(--muted); font-weight:600; padding:14px 10px 10px; border-bottom:1px solid var(--border); }
    .ads-table td{ padding:12px 10px; border-bottom:1px solid var(--border); font-size:.85rem; }
    .ads-table tbody tr:last-child td{ border-bottom:none; }
    .icon-btn{ display:inline-flex; align-items:center; gap:6px; border:1px solid var(--border); background:var(--surface); color:var(--ink); border-radius:8px; padding:7px 12px; font-size:.78rem; font-weight:600; cursor:pointer; }
    .icon-btn.dark{ background:var(--ink); color:#fff; border-color:var(--ink); }
    .icon-btn.danger{ color:var(--critical); border-color:#EFDAD1; }
    .status-pill{ display:inline-flex; align-items:center; gap:6px; font-size:.75rem; font-weight:600; padding:4px 12px; border-radius:999px; }
    .status-pill.on{ background:#F3FBF7; color:var(--good); border:1px solid #BFE6D2; }
    .status-pill.off{ background:#FFFBF0; color:#9A7B12; border:1px solid #F3E3B8; }
    .form-control-brand{ width:100%; border:1px solid var(--border); border-radius:9px; padding:10px 12px; font-size:.86rem; background:var(--paper); }
    .form-control-brand.is-invalid{ border-color:var(--critical); }
    .field-error{ font-size:.74rem; color:var(--critical); margin-top:4px; min-height:1em; }
    .empty-row td{ text-align:center; color:var(--muted); padding:24px 0; }
    .row-saving{ opacity:.5; pointer-events:none; }
</style>

<div id="flashToast" class="flash-toast"><i class="ti ti-check"></i> <span id="flashToastText"></span></div>

<div class="pc-container"><div class="pc-content"><div id="blogCatPage">

    <div class="dash-head">
        <div>
            <span class="sub">Content management</span>
            <h4>Blog Categories</h4>
            <div class="sub">Group posts for navigation, filtering &amp; internal linking</div>
        </div>
        <button class="btn-solid accent" data-bs-toggle="modal" data-bs-target="#catModal" onclick="resetCatForm()">
            <i class="ti ti-plus"></i> Add Category
        </button>
    </div>

    <div class="panel"><div class="panel-body">
        <table class="ads-table">
            <thead><tr><th>Name</th><th>Slug</th><th>Posts</th><th>Status</th><th width="160">Action</th></tr></thead>
            <tbody id="catTableBody">
            @forelse($categories as $cat)
                @include('admin.blog._category-row', ['cat' => $cat])
            @empty
                <tr class="empty-row" id="emptyRow"><td colspan="5">No categories yet</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>

</div></div></div>

<!-- MODAL -->
<div class="modal fade" id="catModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="catForm" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="catModalTitle">Add Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" id="catName" class="form-control-brand" required>
                <div class="field-error" id="err-name"></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" id="catDescription" class="form-control-brand" rows="2"></textarea>
                <div class="field-error" id="err-description"></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Meta Title</label>
                <input type="text" name="meta_title" id="catMetaTitle" class="form-control-brand" maxlength="60">
                <div class="field-error" id="err-meta_title"></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Meta Description</label>
                <textarea name="meta_description" id="catMetaDescription" class="form-control-brand" rows="2" maxlength="160"></textarea>
                <div class="field-error" id="err-meta_description"></div>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="status" id="catStatus" value="1" checked>
                <label class="form-check-label" for="catStatus">Active</label>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn-solid accent" id="catSaveBtn">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        'Accept': 'application/json' // ensures Laravel returns JSON (incl. validation errors) instead of a redirect
    }
});

/* ---------------- Toast (replaces server-side session flash, since page never reloads) ---------------- */
let toastTimer = null;
function showFlash(message, isError = false){
    let $t = $('#flashToast');
    $t.toggleClass('error', isError);
    $t.find('i').attr('class', isError ? 'ti ti-alert-triangle' : 'ti ti-check');
    $('#flashToastText').text(message);
    $t.addClass('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => $t.removeClass('show'), 3500);
}

/* ---------------- Modal state ---------------- */
function resetCatForm(){
    $('#catForm').attr('action', '/admin/blog-categories/store').data('editing-id', '');
    $('#catModalTitle').text('Add Category');
    $('#catName,#catDescription,#catMetaTitle,#catMetaDescription').val('');
    $('#catStatus').prop('checked', true);
    clearFormErrors();
}

function editCat(cat){
    $('#catForm').attr('action', '/admin/blog-categories/update/' + cat.id).data('editing-id', cat.id);
    $('#catModalTitle').text('Edit Category');
    $('#catName').val(cat.name);
    $('#catDescription').val(cat.description);
    $('#catMetaTitle').val(cat.meta_title);
    $('#catMetaDescription').val(cat.meta_description);
    $('#catStatus').prop('checked', !!cat.status);
    clearFormErrors();
    new bootstrap.Modal(document.getElementById('catModal')).show();
}

function clearFormErrors(){
    $('#catForm .field-error').text('');
    $('#catForm .form-control-brand').removeClass('is-invalid');
}

function showFormErrors(errors){
    clearFormErrors();
    $.each(errors, function(field, messages){
        $('#catName, #catDescription, #catMetaTitle, #catMetaDescription').each(function(){
            if ($(this).attr('name') === field) { $(this).addClass('is-invalid'); }
        });
        $('#err-' + field).text(messages[0]);
    });
}

/* ---------------- Row rendering (built client-side so no reload is ever needed) ---------------- */
function escapeHtml(str){
    return $('<div>').text(str || '').html();
}

function rowHtml(cat){
    let statusHtml = cat.status
        ? '<span class="status-pill on">Active</span>'
        : '<span class="status-pill off">Inactive</span>';

    return `<tr id="cat-row-${cat.id}" data-cat='${JSON.stringify(cat)}'>
        <td>${escapeHtml(cat.name)}</td>
        <td>${escapeHtml(cat.slug)}</td>
        <td>${cat.posts_count ?? 0}</td>
        <td>${statusHtml}</td>
        <td style="display:flex;gap:6px;">
            <button type="button" class="icon-btn dark editCatBtn" data-id="${cat.id}"><i class="ti ti-pencil"></i></button>
            <button type="button" class="icon-btn danger deleteCatBtn" data-id="${cat.id}"><i class="ti ti-trash"></i></button>
        </td>
    </tr>`;
}

function removeEmptyRowIfPresent(){
    $('#emptyRow').remove();
}

function addEmptyRowIfTableIsNowEmpty(){
    if ($('#catTableBody tr').length === 0) {
        $('#catTableBody').append('<tr class="empty-row" id="emptyRow"><td colspan="5">No categories yet</td></tr>');
    }
}

/* ---------------- Create / Update (AJAX, no page reload) ---------------- */
$('#catForm').on('submit', function(e){
    e.preventDefault();

    let $form = $(this);
    let editingId = $form.data('editing-id');
    let $btn = $('#catSaveBtn');

    let payload = {
        name: $('#catName').val(),
        description: $('#catDescription').val(),
        meta_title: $('#catMetaTitle').val(),
        meta_description: $('#catMetaDescription').val(),
        status: $('#catStatus').is(':checked') ? 1 : 0,
    };

    clearFormErrors();
    $btn.prop('disabled', true).text('Saving...');

    $.ajax({
        url: $form.attr('action'),
        type: 'POST',
        data: payload,
        success: function(res){
            bootstrap.Modal.getInstance(document.getElementById('catModal'))?.hide();

            if (editingId) {
                $('#cat-row-' + editingId).replaceWith(rowHtml(res.category));
            } else {
                removeEmptyRowIfPresent();
                $('#catTableBody').prepend(rowHtml(res.category));
            }

            showFlash(res.message);
        },
        error: function(xhr){
            if (xhr.status === 422) {
                showFormErrors(xhr.responseJSON.errors);
            } else {
                showFlash('Something went wrong. Please try again.', true);
            }
        },
        complete: function(){
            $btn.prop('disabled', false).text('Save');
        }
    });
});

/* ---------------- Edit (reads the row's own data, no extra request needed) ---------------- */
$(document).on('click', '.editCatBtn', function(){
    let cat = $(this).closest('tr').data('cat');
    editCat(cat);
});

/* ---------------- Delete (already AJAX -- now also removes the row instead of reloading) ---------------- */
$(document).on('click', '.deleteCatBtn', function(){
    let id = $(this).data('id');
    let $row = $('#cat-row-' + id);

    Swal.fire({
        title: 'Delete category?',
        text: 'Posts in this category will become uncategorized.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#AD4224',
        confirmButtonText: 'Delete'
    }).then((result) => {
        if (result.isConfirmed) {
            $row.addClass('row-saving');
            $.ajax({
                url: '/admin/blog-categories/delete/' + id,
                type: 'DELETE',
                success: function(){
                    $row.remove();
                    addEmptyRowIfTableIsNowEmpty();
                    showFlash('Category deleted.');
                },
                error: function(){
                    $row.removeClass('row-saving');
                    showFlash('Could not delete this category.', true);
                }
            });
        }
    });
});
</script>

@endsection
