@extends('admin.layouts.app')

@section('title','Manage Categories')

@section('content')

{{-- Font Awesome 6 (agar already load nahi hai layout mein) --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap');

    :root{
        --paper:#F7F6F2; --surface:#FFFFFF; --border:#E6E2D8;
        --ink:#1B1D24; --ink-soft:#5B5E68; --muted:#9C9D95;
        --accent:#FF5A36; --accent-soft:#FFF0EA;
        --down:#5B6472; --critical:#AD4224; --good:#1F7A54;
        --radius:10px;
    }
    #categoriesPage{
        font-family:'Inter',system-ui,sans-serif; color:var(--ink);
        background:var(--paper); padding:28px; border-radius:18px;
    }
    #categoriesPage .eyebrow{ font-size:.7rem; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); font-weight:600; }

    /* header */
    .dash-head{ display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:14px; margin-bottom:20px; }
    .dash-head h4{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.6rem; color:var(--ink); margin:0 0 2px; }
    .dash-head .sub{ color:var(--ink-soft); font-size:.85rem; }

    /* toolbar */
    .toolbar-panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:14px 18px; margin-bottom:16px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
    .search-wrap{ position:relative; flex:1 1 240px; max-width:320px; }
    .search-wrap i{ position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--muted); font-size:.85rem; }
    .search-input{ width:100%; border:1px solid var(--border); border-radius:8px; padding:9px 12px 9px 34px; font-size:.85rem; color:var(--ink); background:var(--paper); }
    .search-input:focus{ outline:none; border-color:var(--ink); background:var(--surface); }
    .toolbar-actions{ display:flex; gap:10px; flex-wrap:wrap; }
    .toolbar-btn{ display:inline-flex; align-items:center; gap:7px; border:1px solid var(--border); background:var(--surface); color:var(--ink); border-radius:8px; padding:9px 16px; font-size:.82rem; font-weight:500; cursor:pointer; }
    .toolbar-btn:hover{ border-color:var(--ink); }
    .btn-cta{ background:var(--accent); color:#fff; border:1px solid var(--accent); border-radius:8px; padding:9px 18px; font-size:.85rem; font-weight:600; display:inline-flex; align-items:center; gap:7px; cursor:pointer; }
    .btn-cta:hover{ background:#E64A26; border-color:#E64A26; color:#fff; }

    /* panel */
    .panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); margin-bottom:20px; }
    .panel-head{ padding:16px 20px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:6px; }
    .panel-head h6{ font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:.95rem; margin:0; color:var(--ink); }
    .panel-head .note{ font-size:.75rem; color:var(--muted); }
    .panel-body{ padding:6px 20px 18px; }
    .star-toggle-btn{
    display:inline-flex;
    align-items:center;
    gap:6px;
    border:1px solid var(--border);
    background:var(--surface);
    color:var(--muted);
    border-radius:999px;
    padding:6px 13px;
    font-size:.78rem;
    font-weight:600;
    cursor:pointer;
    transition:.15s;
}

.star-toggle-btn i{
    font-size:.88rem;
    transition:.15s;
}

.star-toggle-btn:hover{
    border-color:#F5C451;
    color:#B8860B;
}

.star-toggle-btn.is-featured{
    background:#FFF7E0;
    border-color:#F5C451;
    color:#B8860B;
}

.star-toggle-btn.is-featured i{
    color:#F5B301;
}

.star-toggle-btn:disabled{
    opacity:.55;
    cursor:not-allowed;
}
    /* table */
    .cat-table{ width:100%; border-collapse:collapse; }
    .cat-table th{ text-align:left; font-size:.68rem; text-transform:uppercase; letter-spacing:.07em; color:var(--muted); font-weight:600; padding:14px 10px 10px; border-bottom:1px solid var(--border); white-space:nowrap; }
    .cat-table td{ padding:14px 10px; border-bottom:1px solid var(--border); font-size:.85rem; vertical-align:middle; color:var(--ink); }
    .cat-table tr:last-child td{ border-bottom:none; }

    .pos-pill{ font-size:.72rem; font-weight:600; padding:4px 11px; border-radius:999px; background:var(--paper); color:var(--muted); border:1px solid var(--border); white-space:nowrap; }
    .pos-pill.active{ background:var(--accent-soft); color:var(--accent); border-color:#FFD9C9; }

    .cat-icon-box{ width:52px; height:52px; border-radius:13px; border:1px solid var(--border); display:flex; align-items:center; justify-content:center; font-size:22px; background:var(--surface); }

    .cat-name{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:.92rem; color:var(--ink); text-decoration:none; }
    .cat-name:hover{ color:var(--accent); }

    .cat-desc{ color:var(--ink-soft); font-size:.8rem; max-width:240px; }

    .sub-pill{ background:var(--accent-soft); color:var(--accent); padding:4px 11px; border-radius:999px; font-size:.72rem; font-weight:600; margin:2px 4px 2px 0; display:inline-block; }

    .ads-count-pill{ background:var(--ink); color:#fff; padding:5px 13px; border-radius:999px; font-size:.75rem; font-weight:600; white-space:nowrap; }

    .icon-btn{ width:32px; height:32px; display:inline-flex; align-items:center; justify-content:center; border:1px solid var(--border); border-radius:8px; color:var(--ink-soft); background:var(--surface); font-size:.9rem; }
    .icon-btn:hover{ border-color:var(--ink); color:var(--ink); }
    .icon-btn.danger:hover{ border-color:var(--critical); color:var(--critical); }
    .actions-cell{ display:flex; gap:6px; }

    .empty-note{ font-size:.8rem; color:var(--muted); text-align:center; padding:24px 0; }

    /* datatables overrides */
    #categoriesPage .dt-top{ display:flex; justify-content:flex-end; padding:2px 0 10px; }

    /* ── modal (shared brand look) ── */
    .brand-modal .modal-content{ background:var(--paper); border:none; border-radius:16px; overflow:hidden; box-shadow:0 24px 60px -12px rgba(27,29,36,.35); }
    .brand-modal .modal-header{ background:var(--ink); border:none; padding:18px 26px; position:sticky; top:0; z-index:5; }
    .brand-modal .modal-header h5{ font-family:'Space Grotesk',sans-serif; font-weight:700; margin:0; color:#fff; font-size:1.15rem; }
    .brand-modal .modal-body{ background:var(--paper); padding:26px; }
    .brand-modal .modal-footer{ background:var(--paper); border-top:1px solid var(--border); padding:16px 26px; }
    .brand-modal .modal-dialog-scrollable .modal-content{ max-height:calc(100vh - 3.5rem); }
    .btn-close-custom{ width:34px; height:34px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; background:rgba(255,255,255,.08); border:none; color:#fff; font-size:1.3rem; line-height:1; padding:0; }
    .btn-close-custom:hover{ background:rgba(255,255,255,.18); }

    /* form fields */
    .form-field{ margin-bottom:16px; }
    .form-field label{ display:block; font-size:.7rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:600; margin-bottom:6px; }
    .form-field input, .form-field textarea{ width:100%; border:1px solid var(--border); border-radius:8px; padding:9px 12px; font-size:.88rem; color:var(--ink); background:var(--surface); font-family:'Inter',sans-serif; }
    .form-field textarea{ min-height:100px; }
    .form-field input:focus, .form-field textarea:focus{ outline:none; border-color:var(--ink); }
    .btn-ink{ background:var(--ink); color:#fff; border:1px solid var(--ink); border-radius:8px; padding:11px 18px; font-size:.85rem; font-weight:600; width:100%; }
    .btn-ink:hover{ background:#000; color:#fff; }
    .btn-ink:disabled{ opacity:.6; }

    /* ── icon picker ── */
    .icon-picker-wrapper{ position:relative; }
    .icon-preview-btn{ width:100%; min-height:46px; border:1px solid var(--border); border-radius:8px; background:var(--surface); display:flex; align-items:center; gap:10px; padding:8px 14px; cursor:pointer; font-size:.85rem; text-align:left; color:var(--ink); }
    .icon-preview-btn i{ font-size:20px; }
    .icon-preview-btn span{ color:var(--muted); font-size:.76rem; }
    .icon-dropdown{ display:none; position:absolute; top:calc(100% + 6px); left:0; right:0; background:var(--surface); border:1px solid var(--border); border-radius:12px; box-shadow:0 12px 30px rgba(27,29,36,.18); z-index:9999; padding:14px; max-height:320px; overflow:hidden; flex-direction:column; }
    .icon-dropdown.open{ display:flex; }
    .icon-search-input{ width:100%; border:1px solid var(--border); border-radius:8px; padding:8px 12px; font-size:.82rem; margin-bottom:10px; outline:none; background:var(--paper); }
    .icon-search-input:focus{ border-color:var(--ink); background:var(--surface); }
    .icon-grid{ display:grid; grid-template-columns:repeat(7,1fr); gap:8px; overflow-y:auto; max-height:230px; }
    .icon-item{ width:36px; height:36px; border-radius:9px; border:2px solid transparent; display:flex; align-items:center; justify-content:center; font-size:16px; cursor:pointer; transition:.15s; background:var(--paper); color:var(--ink-soft); }
    .icon-item:hover{ background:var(--accent-soft); border-color:var(--accent); color:var(--accent); }
    .icon-item.selected{ background:var(--accent-soft); border-color:var(--accent); color:var(--accent); }

    /* ── color picker (per-category color — palette itself stays fixed) ── */
    .color-picker-row{ display:flex; align-items:center; gap:10px; margin-top:10px; flex-wrap:wrap; }
    .color-swatches{ display:flex; flex-wrap:wrap; gap:7px; }
    .swatch{ width:26px; height:26px; border-radius:50%; cursor:pointer; border:2px solid transparent; transition:.15s; }
    .swatch:hover, .swatch.active{ border-color:var(--ink); transform:scale(1.15); }
    input[type="color"]{ width:34px; height:34px; border:none; border-radius:50%; cursor:pointer; padding:0; background:none; }

    .icon-preview-box{ width:76px; height:76px; border-radius:16px; display:flex; align-items:center; justify-content:center; font-size:32px; background:var(--paper); margin:0 auto 10px; border:1px solid var(--border); }

    /* ── subcategory rows ── */
    .sub-box{ background:var(--paper); border:1px solid var(--border); border-radius:10px; padding:8px; margin-bottom:8px; display:flex; gap:8px; align-items:center; }
    .sub-box input{ border:1px solid var(--border); border-radius:8px; padding:8px 12px; font-size:.85rem; background:var(--surface); flex:1; }
    .sub-box input:focus{ outline:none; border-color:var(--ink); }
    .remove-sub-btn{ width:32px; height:32px; border-radius:8px; border:1px solid #EFDAD1; background:var(--surface); color:var(--critical); display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .remove-sub-btn:hover{ border-color:var(--critical); background:#FDF3EF; }
    .plus-btn{ width:36px; height:36px; border-radius:9px; border:1px solid var(--border); background:var(--surface); color:var(--ink); display:flex; align-items:center; justify-content:center; font-size:16px; flex-shrink:0; }
    .plus-btn:hover{ border-color:var(--ink); }

    /* ── reorder list ── */
    .reorder-hint{ font-size:.78rem; color:var(--ink-soft); margin-bottom:14px; }
    .reorder-item{ display:flex; align-items:center; gap:10px; background:var(--surface); border:1px solid var(--border); border-radius:10px; padding:10px 14px; margin-bottom:8px; cursor:grab; list-style:none; }
    .reorder-item i.fa-grip-vertical{ color:var(--muted); }
    .reorder-item .cat-icon-box{ width:34px; height:34px; font-size:15px; border-radius:9px; }
    .reorder-item .r-name{ font-weight:600; font-size:.85rem; }

    @media (max-width:767px){
        #categoriesPage{ padding:18px; }
    }
</style>

<div class="pc-container">
<div class="pc-content">
<div id="categoriesPage">

    <!-- HEADER -->
    <div class="dash-head">
        <div>
            <span class="eyebrow">Marketplace overview</span>
            <h4>Manage Categories</h4>
            <div class="sub">Manage categories, sub-categories & descriptions</div>
        </div>
    </div>

    <!-- TOOLBAR -->
    <div class="toolbar-panel">
        <div class="search-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="catSearch" class="search-input" placeholder="Search categories&hellip;">
        </div>
        <div class="toolbar-actions">
            <button class="toolbar-btn" data-bs-toggle="modal" data-bs-target="#reorderModal">
                <i class="fa-solid fa-arrows-up-down"></i> Reorder positions
            </button>
            <button class="btn-cta" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fa-solid fa-plus"></i> Add category
            </button>
        </div>
    </div>

    <!-- TABLE -->
    <div class="panel">
        <div class="panel-head">
            <h6>All categories</h6>
            <span class="note">{{ $categories->count() }} total</span>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table class="cat-table" id="myTable">
                    <thead>
                        <tr>
                            <th>Position</th>
                            <th>ID</th>
                            <th>Icon</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Sub categories</th>
                            <th>Total ads</th>
                            <th width="100">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($categories as $item)
                    <tr>
                        <td>
    <button type="button"
            class="star-toggle-btn {{ $item->is_featured ? 'is-featured' : '' }}"
            data-id="{{ $item->id }}"
            title="{{ $item->is_featured ? 'Featured — Position '.$item->featured_order.' (click to remove)' : 'Click to feature on homepage' }}">
        <i class="{{ $item->is_featured ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
        @if($item->is_featured)
            <span class="star-pos-text">#{{ $item->featured_order }}</span>
        @endif
    </button>
</td>
                        <td class="ad-id">#{{ $item->id }}</td>
                        <td>
                            <div class="cat-icon-box" style="color:{{ $item->icon_color ?? '#4338ca' }}">
                                <i class="{{ $item->icon ?? 'fa-solid fa-tag' }}"></i>
                            </div>
                        </td>
                        <td>
                            <a href="/admin/categories/{{ $item->slug }}/ads" class="cat-name">
                                {{ $item->name }}
                            </a>
                        </td>
                        <td>
                            <div class="cat-desc">{{ Str::limit($item->description, 80) }}</div>
                        </td>
                        <td style="max-width:250px;">
                            @if($item->subcategories->count())
                                @foreach($item->subcategories as $sub)
                                    <span class="sub-pill">{{ $sub->name }}</span>
                                @endforeach
                            @else
                                <span class="cat-desc">No sub categories</span>
                            @endif
                        </td>
                        <td>
                            <span class="ads-count-pill">{{ $item->ads->count() }} ads</span>
                        </td>
                        <td>
                            <div class="actions-cell">
                                <button class="icon-btn editBtn"
                                        data-id="{{ $item->id }}"
                                        data-name="{{ $item->name }}"
                                        data-description="{{ $item->description }}"
                                        data-icon="{{ $item->icon ?? 'fa-solid fa-tag' }}"
                                        data-color="{{ $item->icon_color ?? '#4338ca' }}"
                                        data-subcategories='@json($item->subcategories)'
                                        title="Edit"><i class="fa-solid fa-pen"></i></button>
                                <button class="icon-btn danger deleteBtn" data-id="{{ $item->id }}" title="Delete"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="empty-note">No categories found</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
</div>
</div>

<!-- ════════════════════════════════════
     REORDER MODAL
════════════════════════════════════ -->
<div class="modal fade brand-modal" id="reorderModal">
<div class="modal-dialog modal-md modal-dialog-scrollable">
<div class="modal-content">
<div class="modal-header">
    <h5>Reorder homepage categories</h5>
    <button type="button" class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
</div>
<div class="modal-body">
    <p class="reorder-hint">Drag to reorder. Top item = Position 1.</p>
    <ul id="sortableCategoryList" style="padding:0; margin:0;">
        @foreach($categories->where('is_featured', 1)->sortBy('featured_order') as $item)
        <li class="reorder-item" data-id="{{ $item->id }}">
            <i class="fa-solid fa-grip-vertical"></i>
            <span class="cat-icon-box" style="color:{{ $item->icon_color ?? '#4338ca' }}">
                <i class="{{ $item->icon ?? 'fa-solid fa-tag' }}"></i>
            </span>
            <span class="r-name">{{ $item->name }}</span>
        </li>
        @endforeach
    </ul>
</div>
<div class="modal-footer">
    <button class="btn-ink" id="saveOrderBtn">Save order</button>
</div>
</div>
</div>
</div>

<!-- ════════════════════════════════════
     ADD MODAL
════════════════════════════════════ -->
<div class="modal fade brand-modal" id="addModal">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Add new category</h5>
                <button type="button" class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row">

                    <div class="col-md-6 form-field">
                        <label>Category name</label>
                        <input type="text" id="name">
                    </div>

                    {{-- Icon Picker --}}
                    <div class="col-md-6 form-field">
                        <label>Category icon</label>
                        <input type="hidden" id="selected_icon" value="fa-solid fa-tag">
                        <div class="icon-picker-wrapper">
                            <button type="button" class="icon-preview-btn" id="openIconPicker">
                                <i class="fa-solid fa-tag" id="previewIconEl" style="color:#4338ca"></i>
                                <span id="previewIconText">fa-solid fa-tag</span>
                            </button>
                            <div class="icon-dropdown" id="iconDropdown">
                                <input type="text" class="icon-search-input" id="iconSearch" placeholder="Search icons...">
                                <div class="icon-grid" id="iconGrid"></div>
                            </div>
                        </div>

                        {{-- Color Picker --}}
                        <div class="color-picker-row">
                            <span class="fw-bold" style="font-size:12px; white-space:nowrap; color:var(--muted);">Icon color:</span>
                            <div class="color-swatches" id="colorSwatches">
                                <div class="swatch active" style="background:#4338ca" data-color="#4338ca" data-target="selected_icon_color"></div>
                                <div class="swatch" style="background:#0d6efd" data-color="#0d6efd" data-target="selected_icon_color"></div>
                                <div class="swatch" style="background:#10b981" data-color="#10b981" data-target="selected_icon_color"></div>
                                <div class="swatch" style="background:#f59e0b" data-color="#f59e0b" data-target="selected_icon_color"></div>
                                <div class="swatch" style="background:#ef4444" data-color="#ef4444" data-target="selected_icon_color"></div>
                                <div class="swatch" style="background:#8b5cf6" data-color="#8b5cf6" data-target="selected_icon_color"></div>
                                <div class="swatch" style="background:#ec4899" data-color="#ec4899" data-target="selected_icon_color"></div>
                                <div class="swatch" style="background:#111827" data-color="#111827" data-target="selected_icon_color"></div>
                            </div>
                            <input type="color" id="customColor" value="#4338ca" title="Custom color">
                        </div>
                        <input type="hidden" id="selected_icon_color" value="#4338ca">
                    </div>

                    {{-- Icon preview box --}}
                    <div class="col-12 mb-3">
                        <div class="icon-preview-box" id="addIconPreviewBox" style="color:#4338ca">
                            <i class="fa-solid fa-tag" id="addBigIcon"></i>
                        </div>
                    </div>

                    <div class="col-12 form-field">
                        <label>Description</label>
                        <textarea id="description"></textarea>
                    </div>

                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <label class="fw-bold mb-0" style="font-size:.85rem;">Sub categories</label>
                            <button type="button" class="plus-btn" id="addSubCategory">+</button>
                        </div>
                        <div id="subCategoryWrapper">
                            <div class="sub-box">
                                <input type="text" class="subcategory" placeholder="Enter sub category">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-ink" id="saveBtn">Save category</button>
            </div>
        </div>
    </div>
</div>

<!-- ════════════════════════════════════
     EDIT MODAL
════════════════════════════════════ -->
<div class="modal fade brand-modal" id="editModal">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Edit category</h5>
                <button type="button" class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit_id">
                <div class="row">

                    <div class="col-md-6 form-field">
                        <label>Category name</label>
                        <input type="text" id="edit_name">
                    </div>

                    {{-- Edit Icon Picker --}}
                    <div class="col-md-6 form-field">
                        <label>Category icon</label>
                        <input type="hidden" id="edit_selected_icon" value="fa-solid fa-tag">
                        <div class="icon-picker-wrapper">
                            <button type="button" class="icon-preview-btn" id="editOpenIconPicker">
                                <i class="fa-solid fa-tag" id="editPreviewIconEl" style="color:#4338ca"></i>
                                <span id="editPreviewIconText">fa-solid fa-tag</span>
                            </button>
                            <div class="icon-dropdown" id="editIconDropdown">
                                <input type="text" class="icon-search-input" id="editIconSearch" placeholder="Search icons...">
                                <div class="icon-grid" id="editIconGrid"></div>
                            </div>
                        </div>

                        {{-- Edit Color Picker --}}
                        <div class="color-picker-row">
                            <span class="fw-bold" style="font-size:12px; white-space:nowrap; color:var(--muted);">Icon color:</span>
                            <div class="color-swatches" id="editColorSwatches">
                                <div class="swatch active" style="background:#4338ca" data-color="#4338ca" data-target="edit_selected_icon_color"></div>
                                <div class="swatch" style="background:#0d6efd" data-color="#0d6efd" data-target="edit_selected_icon_color"></div>
                                <div class="swatch" style="background:#10b981" data-color="#10b981" data-target="edit_selected_icon_color"></div>
                                <div class="swatch" style="background:#f59e0b" data-color="#f59e0b" data-target="edit_selected_icon_color"></div>
                                <div class="swatch" style="background:#ef4444" data-color="#ef4444" data-target="edit_selected_icon_color"></div>
                                <div class="swatch" style="background:#8b5cf6" data-color="#8b5cf6" data-target="edit_selected_icon_color"></div>
                                <div class="swatch" style="background:#ec4899" data-color="#ec4899" data-target="edit_selected_icon_color"></div>
                                <div class="swatch" style="background:#111827" data-color="#111827" data-target="edit_selected_icon_color"></div>
                            </div>
                            <input type="color" id="editCustomColor" value="#4338ca" title="Custom color">
                        </div>
                        <input type="hidden" id="edit_selected_icon_color" value="#4338ca">
                    </div>

                    {{-- Edit Icon preview box --}}
                    <div class="col-12 mb-3">
                        <div class="icon-preview-box" id="editIconPreviewBox" style="color:#4338ca">
                            <i class="fa-solid fa-tag" id="editBigIcon"></i>
                        </div>
                    </div>

                    <div class="col-12 form-field">
                        <label>Description</label>
                        <textarea id="edit_description"></textarea>
                    </div>

                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <label class="fw-bold mb-0" style="font-size:.85rem;">Sub categories</label>
                            <button type="button" class="plus-btn" id="editAddSubCategory">+</button>
                        </div>
                        <div id="editSubCategoryWrapper"></div>
                    </div>

                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-ink" id="updateBtn">Update category</button>
            </div>
        </div>
    </div>
</div>

<script>
// ══════════════════════════════════════════════
//  ICON LIST — Font Awesome 6 popular icons
// ══════════════════════════════════════════════
const FA_ICONS = [
    // General
    'fa-solid fa-house',
    'fa-solid fa-home',
    'fa-solid fa-building',
    'fa-solid fa-city',
    'fa-solid fa-store',
    'fa-solid fa-warehouse',

    // Users
    'fa-solid fa-user',
    'fa-solid fa-users',
    'fa-solid fa-user-group',
    'fa-solid fa-user-tie',
    'fa-solid fa-child',
    'fa-solid fa-baby',

    // Vehicles
    'fa-solid fa-car',
    'fa-solid fa-truck',
    'fa-solid fa-bus',
    'fa-solid fa-motorcycle',
    'fa-solid fa-bicycle',
    'fa-solid fa-plane',
    'fa-solid fa-helicopter',
    'fa-solid fa-ship',

    // Tech
    'fa-solid fa-mobile-screen',
    'fa-solid fa-laptop',
    'fa-solid fa-desktop',
    'fa-solid fa-tablet-screen-button',
    'fa-solid fa-camera',
    'fa-solid fa-video',
    'fa-solid fa-tv',
    'fa-solid fa-headphones',
    'fa-solid fa-gamepad',

    // Business
    'fa-solid fa-briefcase',
    'fa-solid fa-chart-line',
    'fa-solid fa-chart-pie',
    'fa-solid fa-coins',
    'fa-solid fa-wallet',
    'fa-solid fa-money-bill',
    'fa-solid fa-credit-card',

    // Shopping
    'fa-solid fa-cart-shopping',
    'fa-solid fa-bag-shopping',
    'fa-solid fa-tag',
    'fa-solid fa-tags',
    'fa-solid fa-gift',

    // Food
    'fa-solid fa-burger',
    'fa-solid fa-pizza-slice',
    'fa-solid fa-hotdog',
    'fa-solid fa-ice-cream',
    'fa-solid fa-cake-candles',
    'fa-solid fa-mug-hot',

    // Medical
    'fa-solid fa-hospital',
    'fa-solid fa-stethoscope',
    'fa-solid fa-syringe',
    'fa-solid fa-pills',
    'fa-solid fa-tooth',
    'fa-solid fa-eye',

    // Nature
    'fa-solid fa-tree',
    'fa-solid fa-leaf',
    'fa-solid fa-seedling',
    'fa-solid fa-sun',
    'fa-solid fa-cloud',
    'fa-solid fa-fire',

    // Sports
    'fa-solid fa-football',
    'fa-solid fa-basketball',
    'fa-solid fa-baseball',
    'fa-solid fa-volleyball',
    'fa-solid fa-dumbbell',
    'fa-solid fa-trophy',

    // UI
    'fa-solid fa-heart',
    'fa-solid fa-star',
    'fa-solid fa-bell',
    'fa-solid fa-lock',
    'fa-solid fa-shield',
    'fa-solid fa-gear',
    'fa-solid fa-filter',
    'fa-solid fa-download',
    'fa-solid fa-upload',
    'fa-solid fa-trash',
    'fa-solid fa-copy',

    // Communication
    'fa-solid fa-phone',
    'fa-solid fa-envelope',
    'fa-solid fa-comment',
    'fa-solid fa-message',
    'fa-solid fa-share-nodes',

    // Brands
    'fa-brands fa-facebook',
    'fa-brands fa-instagram',
    'fa-brands fa-whatsapp',
    'fa-brands fa-youtube',
    'fa-brands fa-x-twitter',
    'fa-brands fa-linkedin',
    'fa-brands fa-github',
    'fa-brands fa-google',
    // Love / Relationship
'fa-solid fa-heart',
'fa-solid fa-heart-circle-check',
'fa-solid fa-heart-crack',
'fa-solid fa-kiss-wink-heart',
'fa-solid fa-face-kiss-wink-heart',
'fa-solid fa-gift',
'fa-solid fa-ring',

// Car & Vehicles
'fa-solid fa-car',
'fa-solid fa-car-side',
'fa-solid fa-car-rear',
'fa-solid fa-taxi',
'fa-solid fa-truck',
'fa-solid fa-truck-pickup',
'fa-solid fa-bus',
'fa-solid fa-van-shuttle',
'fa-solid fa-gas-pump',
'fa-solid fa-oil-can',

// Bike
'fa-solid fa-motorcycle',
'fa-solid fa-bicycle',
'fa-solid fa-person-biking',
'fa-solid fa-helmet-safety',

// Electronics
'fa-solid fa-mobile-screen',
'fa-solid fa-mobile',
'fa-solid fa-laptop',
'fa-solid fa-desktop',
'fa-solid fa-tablet-screen-button',
'fa-solid fa-tv',
'fa-solid fa-camera',
'fa-solid fa-video',
'fa-solid fa-headphones',
'fa-solid fa-keyboard',
'fa-solid fa-computer',
'fa-solid fa-microchip',
'fa-solid fa-server',
'fa-solid fa-wifi',
'fa-solid fa-print',
'fa-solid fa-plug',
'fa-solid fa-battery-full',

// Furniture
'fa-solid fa-couch',
'fa-solid fa-bed',
'fa-solid fa-chair',
'fa-solid fa-table',
'fa-solid fa-door-open',
'fa-solid fa-lamp',
'fa-solid fa-fan',
'fa-solid fa-bath',
'fa-solid fa-kitchen-set',

// Home
'fa-solid fa-house',
'fa-solid fa-house-chimney',
'fa-solid fa-building',
'fa-solid fa-city',

// Fashion
'fa-solid fa-shirt',
'fa-solid fa-shoe-prints',
'fa-solid fa-glasses',
'fa-solid fa-gem',

// Shopping
'fa-solid fa-cart-shopping',
'fa-solid fa-bag-shopping',
'fa-solid fa-tag',
'fa-solid fa-tags',
'fa-solid fa-store',

// Food
'fa-solid fa-burger',
'fa-solid fa-pizza-slice',
'fa-solid fa-cake-candles',
'fa-solid fa-mug-hot',
'fa-solid fa-apple-whole',

// Pets
'fa-solid fa-dog',
'fa-solid fa-cat',
'fa-solid fa-fish',
'fa-solid fa-paw',

// Sports
'fa-solid fa-football',
'fa-solid fa-basketball',
'fa-solid fa-baseball',
'fa-solid fa-volleyball',
'fa-solid fa-dumbbell',
'fa-solid fa-trophy',
];
// ── Render icon grid ──
function renderIconGrid(gridEl, searchVal, currentIcon, prefix) {
    const filtered = FA_ICONS.filter(ic =>
        ic.toLowerCase().includes(searchVal.toLowerCase())
    );
    gridEl.innerHTML = '';
    filtered.forEach(ic => {
        const div = document.createElement('div');
        div.className = 'icon-item' + (ic === currentIcon ? ' selected' : '');
        div.title = ic;
        div.innerHTML = `<i class="${ic}"></i>`;
        div.addEventListener('click', function () {
            selectIcon(ic, prefix);
            gridEl.querySelectorAll('.icon-item').forEach(d => d.classList.remove('selected'));
            div.classList.add('selected');
        });
        gridEl.appendChild(div);
    });
}

// ── Select icon ──
function selectIcon(iconClass, prefix) {
    if (prefix === 'add') {
        document.getElementById('selected_icon').value = iconClass;
        document.getElementById('previewIconEl').className = iconClass;
        document.getElementById('previewIconEl').style.color = document.getElementById('selected_icon_color').value;
        document.getElementById('previewIconText').textContent = iconClass;
        document.getElementById('addBigIcon').className = iconClass;
        document.getElementById('iconDropdown').classList.remove('open');
    } else {
        document.getElementById('edit_selected_icon').value = iconClass;
        document.getElementById('editPreviewIconEl').className = iconClass;
        document.getElementById('editPreviewIconEl').style.color = document.getElementById('edit_selected_icon_color').value;
        document.getElementById('editPreviewIconText').textContent = iconClass;
        document.getElementById('editBigIcon').className = iconClass;
        document.getElementById('editIconDropdown').classList.remove('open');
    }
}

// ── Toggle dropdown ──
document.getElementById('openIconPicker').addEventListener('click', function (e) {
    e.stopPropagation();
    const dd = document.getElementById('iconDropdown');
    dd.classList.toggle('open');
    if (dd.classList.contains('open')) {
        renderIconGrid(
            document.getElementById('iconGrid'),
            '',
            document.getElementById('selected_icon').value,
            'add'
        );
        document.getElementById('iconSearch').focus();
    }
});

document.getElementById('editOpenIconPicker').addEventListener('click', function (e) {
    e.stopPropagation();
    const dd = document.getElementById('editIconDropdown');
    dd.classList.toggle('open');
    if (dd.classList.contains('open')) {
        renderIconGrid(
            document.getElementById('editIconGrid'),
            '',
            document.getElementById('edit_selected_icon').value,
            'edit'
        );
        document.getElementById('editIconSearch').focus();
    }
});

// ── Search ──
document.getElementById('iconSearch').addEventListener('input', function () {
    renderIconGrid(
        document.getElementById('iconGrid'),
        this.value,
        document.getElementById('selected_icon').value,
        'add'
    );
});
document.getElementById('editIconSearch').addEventListener('input', function () {
    renderIconGrid(
        document.getElementById('editIconGrid'),
        this.value,
        document.getElementById('edit_selected_icon').value,
        'edit'
    );
});

// ── Close on outside click ──
document.addEventListener('click', function () {
    document.getElementById('iconDropdown').classList.remove('open');
    document.getElementById('editIconDropdown').classList.remove('open');
});
document.getElementById('iconDropdown').addEventListener('click', e => e.stopPropagation());
document.getElementById('editIconDropdown').addEventListener('click', e => e.stopPropagation());

// ══════════════════════════════════════════════
//  COLOR PICKER
// ══════════════════════════════════════════════
function applyColor(color, prefix) {
    if (prefix === 'add') {
        document.getElementById('selected_icon_color').value = color;
        document.getElementById('previewIconEl').style.color = color;
        document.getElementById('addBigIcon').style.color = color;
        document.getElementById('addIconPreviewBox').style.color = color;
        document.getElementById('customColor').value = color;
        document.querySelectorAll('#colorSwatches .swatch').forEach(s => s.classList.remove('active'));
    } else {
        document.getElementById('edit_selected_icon_color').value = color;
        document.getElementById('editPreviewIconEl').style.color = color;
        document.getElementById('editBigIcon').style.color = color;
        document.getElementById('editIconPreviewBox').style.color = color;
        document.getElementById('editCustomColor').value = color;
        document.querySelectorAll('#editColorSwatches .swatch').forEach(s => s.classList.remove('active'));
    }
}

// Swatch click — ADD
document.querySelectorAll('#colorSwatches .swatch').forEach(function (swatch) {
    swatch.addEventListener('click', function () {
        document.querySelectorAll('#colorSwatches .swatch').forEach(s => s.classList.remove('active'));
        this.classList.add('active');
        applyColor(this.dataset.color, 'add');
    });
});
// Swatch click — EDIT
document.querySelectorAll('#editColorSwatches .swatch').forEach(function (swatch) {
    swatch.addEventListener('click', function () {
        document.querySelectorAll('#editColorSwatches .swatch').forEach(s => s.classList.remove('active'));
        this.classList.add('active');
        applyColor(this.dataset.color, 'edit');
    });
});

// Custom color input — ADD
document.getElementById('customColor').addEventListener('input', function () {
    document.querySelectorAll('#colorSwatches .swatch').forEach(s => s.classList.remove('active'));
    applyColor(this.value, 'add');
});
// Custom color input — EDIT
document.getElementById('editCustomColor').addEventListener('input', function () {
    document.querySelectorAll('#editColorSwatches .swatch').forEach(s => s.classList.remove('active'));
    applyColor(this.value, 'edit');
});

// ══════════════════════════════════════════════
//  DATATABLE + CUSTOM SEARCH
// ══════════════════════════════════════════════
let categoriesTable;
$(document).ready(function () {
    categoriesTable = $('#myTable').DataTable({
        dom: '<"dt-top"l>rt'
    });

    $('#catSearch').on('keyup', function () {
        categoriesTable.search(this.value).draw();
    });
});

// ══════════════════════════════════════════════
//  SUB CATEGORIES
// ══════════════════════════════════════════════
$("#addSubCategory").click(function () {
    $("#subCategoryWrapper").append(`
        <div class="sub-box">
            <input type="text" class="subcategory" placeholder="Enter sub category">
            <button type="button" class="remove-sub-btn removeSub"><i class="fa-solid fa-xmark"></i></button>
        </div>`);
});
$("#editAddSubCategory").click(function () {
    $("#editSubCategoryWrapper").append(`
        <div class="sub-box">
            <input type="text" class="edit_subcategory" placeholder="Enter sub category">
            <button type="button" class="remove-sub-btn removeSub"><i class="fa-solid fa-xmark"></i></button>
        </div>`);
});
$(document).on('click', '.removeSub', function () { $(this).parent().remove(); });

// ══════════════════════════════════════════════
//  SAVE
// ══════════════════════════════════════════════
$("#saveBtn").click(function () {
    let formData = new FormData();
    $('.upload-loader').css('display', 'flex');

    formData.append('name', $("#name").val());
    formData.append('description', $("#description").val());
    formData.append('icon', $("#selected_icon").val());
    formData.append('icon_color', $("#selected_icon_color").val());

    $('.subcategory').each(function () {
        formData.append('subcategories[]', $(this).val());
    });
    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

    $(this).html('Please wait...');
    $.ajax({
        url: '/admin/categories/store',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function () {
            $('.upload-loader').hide();
            Swal.fire({ icon: 'success', title: 'Category Added', timer: 1500, showConfirmButton: false });
            setTimeout(() => location.reload(), 1500);
        }
    });
});

// ══════════════════════════════════════════════
//  EDIT OPEN
// ══════════════════════════════════════════════
$(document).on('click', '.editBtn', function () {
    const id          = $(this).data('id');
    const icon        = $(this).data('icon') || 'fa-solid fa-tag';
    const color       = $(this).data('color') || '#4338ca';
    const subcats     = $(this).data('subcategories');

    $("#edit_id").val(id);
    $("#edit_name").val($(this).data('name'));
    $("#edit_description").val($(this).data('description'));

    // Icon
    $("#edit_selected_icon").val(icon);
    $("#editPreviewIconEl").attr('class', icon).css('color', color);
    $("#editPreviewIconText").text(icon);
    $("#editBigIcon").attr('class', icon).css('color', color);
    $("#editIconPreviewBox").css('color', color);

    // Color
    $("#edit_selected_icon_color").val(color);
    $("#editCustomColor").val(color);
    $("#editColorSwatches .swatch").removeClass('active');
    $("#editColorSwatches .swatch[data-color='" + color + "']").addClass('active');

    // Subcategories
    $("#editSubCategoryWrapper").html('');
    subcats.forEach(function (sub) {
        $("#editSubCategoryWrapper").append(`
            <div class="sub-box">
                <input type="text" class="edit_subcategory" value="${sub.name}">
                <button type="button" class="remove-sub-btn removeSub"><i class="fa-solid fa-xmark"></i></button>
            </div>`);
    });

    $("#editModal").modal('show');
});

// ══════════════════════════════════════════════
//  UPDATE
// ══════════════════════════════════════════════
$("#updateBtn").click(function () {
    let id = $("#edit_id").val();
    let formData = new FormData();
    $('.upload-loader').css('display', 'flex');

    formData.append('name', $("#edit_name").val());
    formData.append('description', $("#edit_description").val());
    formData.append('icon', $("#edit_selected_icon").val());
    formData.append('icon_color', $("#edit_selected_icon_color").val());

    $('.edit_subcategory').each(function () {
        formData.append('subcategories[]', $(this).val());
    });
    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

    $(this).html('Please wait...');
    $.ajax({
        url: '/admin/categories/update/' + id,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function () {
            $('.upload-loader').hide();
            Swal.fire({ icon: 'success', title: 'Category Updated', timer: 1500, showConfirmButton: false });
            setTimeout(() => location.reload(), 1500);
        }
    });
});

// ══════════════════════════════════════════════
//  DELETE
// ══════════════════════════════════════════════
$(document).on('click', '.deleteBtn', function () {
    let id = $(this).data('id');
    Swal.fire({
        title: 'Delete Category?',
        text: 'This action cannot be undone',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#AD4224'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/categories/delete/' + id,
                type: 'DELETE',
                data: { _token: $('meta[name="csrf-token"]').attr('content') },
                success: function () { location.reload(); }
            });
        }
    });
});

// ══════════════════════════════════════════════
//  FEATURE POSITION
// ══════════════════════════════════════════════
$(document).on('change', '.featureSelect', function () {
    let id       = $(this).data('id');
    let position = $(this).val();
    $('.upload-loader').css('display', 'flex');
    $.ajax({
        url: '/admin/categories/star/' + id,
        type: 'POST',
        data: { position: position, _token: $('meta[name="csrf-token"]').attr('content') },
        success: function () {
            $('.upload-loader').hide();
            Swal.fire({ icon: 'success', title: 'Homepage Updated', timer: 1200, showConfirmButton: false });
            setTimeout(() => location.reload(), 1200);
        }
    });
});
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.2/Sortable.min.js"></script>

<script>
let categorySortable;

document.getElementById('reorderModal').addEventListener('shown.bs.modal', function () {
    let list = document.getElementById('sortableCategoryList');

    if (categorySortable) {
        categorySortable.destroy();
    }

    categorySortable = new Sortable(list, {
        animation: 150,
        handle: '.fa-grip-vertical',
        ghostClass: 'bg-light'
    });
});

$("#saveOrderBtn").click(function () {
    let ids = [];
    $("#sortableCategoryList li").each(function () {
        ids.push($(this).data('id'));
    });

    if (ids.length === 0) {
        Swal.fire('Error', 'No featured categories to reorder', 'error');
        return;
    }

    $.ajax({
        url: '/admin/reorder',
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            ids: ids
        },
        success: function () {
            Swal.fire({
                icon: 'success',
                title: 'Order Updated',
                timer: 1200,
                showConfirmButton: false
            }).then(() => location.reload());
        }
    });
});
// ══════════════════════════════════════════════
//  STAR TOGGLE — feature / unfeature on click
// ══════════════════════════════════════════════
$(document).on('click', '.star-toggle-btn', function () {

    const btn = $(this);
    const id  = btn.data('id');

    btn.prop('disabled', true);

    $.ajax({
        url: '/admin/categories/star/' + id,
        type: 'POST',
        // 'position' jaan-boojh kar nahi bheja — backend isse
        // TOGGLE mode samajhta hai (auto next-slot / remove)
        data: { _token: $('meta[name="csrf-token"]').attr('content') },
        success: function (res) {

            if (!res.status) {
                Swal.fire('Limit reached', res.message || 'Cannot feature this category right now.', 'warning');
                btn.prop('disabled', false);
                return;
            }

            Swal.fire({
                icon: 'success',
                title: res.featured ? 'Added to homepage' : 'Removed from homepage',
                timer: 1200,
                showConfirmButton: false
            }).then(() => location.reload());
        },
        error: function () {
            Swal.fire('Error', 'Something went wrong, please try again.', 'error');
            btn.prop('disabled', false);
        }
    });

});
</script>
@endsection