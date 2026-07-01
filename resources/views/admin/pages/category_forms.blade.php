@extends('admin.layouts.app')
@section('title', 'Manage Forms')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap');

    :root{
        --paper:#F7F6F2; --surface:#FFFFFF; --border:#E6E2D8;
        --ink:#1B1D24; --ink-soft:#5B5E68; --muted:#9C9D95;
        --accent:#FF5A36; --accent-soft:#FFF0EA;
        --down:#5B6472; --critical:#AD4224; --good:#1F7A54;
        --radius:10px;
    }
    #formsBuilderPage{
        font-family:'Inter',system-ui,sans-serif; color:var(--ink);
        background:var(--paper); padding:28px; border-radius:18px;
    }
    #formsBuilderPage .eyebrow{ font-size:.7rem; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); font-weight:600; }

    .dash-head{ margin-bottom:20px; }
    .dash-head h4{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.6rem; color:var(--ink); margin:0 0 2px; }
    .dash-head .sub{ color:var(--ink-soft); font-size:.85rem; }

    /* shared panel */
    .fb-panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); height:100%; display:flex; flex-direction:column; }
    .fb-panel-head{ padding:14px 16px 10px; border-bottom:1px solid var(--border); }
    .fb-panel-head h6{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:.87rem; margin:0; color:var(--ink); display:flex; align-items:center; gap:7px; }
    .fb-panel-head h6 i{ color:var(--accent); }
    .fb-panel-head small{ color:var(--muted); font-size:.74rem; }
    .fb-panel-body{ padding:12px; flex:1; }

    /* ── Category tree ─────────────────────────────────────── */
    .search-mini{ display:flex; align-items:center; gap:6px; background:var(--paper); border:1px solid var(--border); border-radius:8px; padding:7px 10px; margin:10px 12px 4px; }
    .search-mini i{ color:var(--muted); font-size:.72rem; }
    .search-mini input{ border:none; background:transparent; outline:none; font-size:.8rem; width:100%; color:var(--ink); }

    #categoryTree{ max-height:70vh; overflow-y:auto; padding:6px; }

    .cat-group-header{
        cursor:pointer; user-select:none; display:flex; align-items:center; justify-content:space-between;
        padding:9px 10px; border-radius:8px;
    }
    .cat-group-header:hover{ background:var(--paper); }
    .cat-group-header .cat-name{ font-weight:600; font-size:.8rem; color:var(--ink); }
    .cat-group-header .cat-count{ font-size:.65rem; background:var(--paper); border:1px solid var(--border); color:var(--muted); padding:2px 7px; border-radius:999px; }
    .cat-chevron{ font-size:.65rem; color:var(--muted); transition:.2s; }
    .cat-chevron.open{ transform:rotate(90deg); color:var(--accent); }

    .subcat-item{
        border:1px solid transparent; font-size:.8rem; transition:all .15s ease; color:var(--ink-soft);
        display:flex; align-items:center; justify-content:space-between; border-radius:8px;
        margin-bottom:4px; padding:8px 10px; text-decoration:none;
    }
    .subcat-item:hover{ background:var(--paper); border-color:var(--border); color:var(--ink); }
    .subcat-item.active{ background:var(--ink); color:#fff !important; border-color:var(--ink) !important; }
    .subcat-item.active .subcat-badge{ background:rgba(255,255,255,.2) !important; color:#fff !important; }
    .subcat-item.active .subcat-dot{ color:rgba(255,255,255,.6) !important; }
    .subcat-badge{ font-size:.65rem; border-radius:999px; padding:2px 8px; background:var(--paper); color:var(--muted); border:1px solid var(--border); }
    .subcat-badge.has-fields{ background:#F3FBF7; color:var(--good); border-color:#BFE6D2; }
    .subcat-dot{ color:var(--muted); font-size:.6rem; margin-right:5px; }

    .search-hidden{ display:none !important; }
    .cat-group.search-empty{ display:none !important; }

    /* ── Palette ────────────────────────────────────────────── */
    .palette-item{
        background:var(--paper); border:1px solid var(--border); border-radius:9px;
        padding:10px 12px; margin-bottom:8px; font-size:.8rem; font-weight:600; color:var(--ink-soft);
        cursor:grab; transition:all .15s ease; user-select:none; display:flex; align-items:center; gap:8px;
    }
    .palette-item i{ width:16px; color:var(--accent); }
    .palette-item:hover{ border-color:var(--accent); background:var(--accent-soft); color:var(--ink); transform:translateX(2px); }
    .palette-item:active{ cursor:grabbing; }

    /* ── Canvas ─────────────────────────────────────────────── */
    .fb-header-actions{ display:flex; gap:8px; }
    .fb-btn{ display:inline-flex; align-items:center; gap:6px; border:1px solid var(--border); background:var(--surface); color:var(--ink-soft); border-radius:8px; padding:7px 13px; font-size:.78rem; font-weight:600; }
    .fb-btn:hover:not(:disabled){ border-color:var(--ink); color:var(--ink); }
    .fb-btn:disabled{ opacity:.45; cursor:not-allowed; }
    .fb-btn.danger{ color:var(--critical); border-color:#EFDAD1; }
    .fb-btn.danger:hover:not(:disabled){ border-color:var(--critical); }
    .fb-btn.primary{ background:var(--accent); border-color:var(--accent); color:#fff; }
    .fb-btn.primary:hover:not(:disabled){ background:#e8451f; color:#fff; }

    #formCanvas.drag-over, #dropZoneEmpty.drag-over{
        background:var(--accent-soft); outline:2px dashed var(--accent); outline-offset:-6px; border-radius:12px;
    }

    #dropZoneEmpty{ border:1px dashed var(--border); border-radius:12px; background:var(--paper); color:var(--muted); }
    #dropZoneEmpty i{ color:var(--muted); }

    .field-card{
        background:var(--surface); border:1px solid var(--border); border-radius:12px;
        padding:14px 16px; margin-bottom:12px; transition:box-shadow .15s ease, border-color .15s ease;
    }
    .field-card:hover{ border-color:#D8D3C6; box-shadow:0 4px 14px rgba(27,29,36,.06); }
    .field-card.sortable-ghost{ opacity:.4; background:var(--accent-soft); }
    .field-card.sortable-chosen{ border-color:var(--accent); }

    .field-drag-handle{ cursor:grab; color:var(--muted); padding-right:8px; }
    .field-drag-handle:hover{ color:var(--accent); }

    .field-type-badge{
        font-size:.65rem; text-transform:uppercase; letter-spacing:.03em; font-weight:700;
        padding:3px 9px; border-radius:6px; background:var(--accent-soft); color:var(--accent);
    }

    .field-remove-btn{ color:#C8C4B8; background:transparent; border:none; font-size:.9rem; }
    .field-remove-btn:hover{ color:var(--critical); }

    .auto-slug-tag{
        background:var(--paper); border:1px dashed var(--border); font-size:.7rem; color:var(--ink-soft);
        padding:2px 8px; border-radius:6px; font-family:monospace;
    }

    .fb-input{ border:1px solid var(--border); border-radius:8px; padding:7px 10px; font-size:.82rem; color:var(--ink); background:var(--surface); width:100%; }
    .fb-input:focus{ outline:none; border-color:var(--ink); }

    .form-switch .form-check-input{ cursor:pointer; }
    .form-check-input:checked{ background-color:var(--accent) !important; border-color:var(--accent) !important; }

    .options-btn{ display:inline-flex; align-items:center; gap:6px; border:1px solid var(--border); background:var(--paper); color:var(--ink-soft); border-radius:8px; padding:6px 12px; font-size:.75rem; font-weight:600; }
    .options-btn:hover{ border-color:var(--ink); color:var(--ink); }

    /* options modal */
    .brand-modal .modal-content{ background:var(--paper); border:none; border-radius:16px; overflow:hidden; }
    .brand-modal .modal-header{ background:var(--ink); border:none; padding:16px 22px; }
    .brand-modal .modal-header h6{ font-family:'Space Grotesk',sans-serif; font-weight:700; margin:0; color:#fff; font-size:1rem; }
    .brand-modal .modal-body{ background:var(--paper); padding:20px 22px; }
    .brand-modal .modal-footer{ background:var(--paper); border-top:1px solid var(--border); padding:14px 22px; }
    .btn-close-custom{ width:30px; height:30px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; background:rgba(255,255,255,.08); border:none; color:#fff; font-size:1.2rem; line-height:1; padding:0; }
    .btn-close-custom:hover{ background:rgba(255,255,255,.18); }

    @media (max-width:991px){
        #formsBuilderPage{ padding:18px; }
    }
</style>

<div class="pc-container">
<div class="pc-content">
<div id="formsBuilderPage">

<div class="dash-head">
    <span class="eyebrow">Category configuration</span>
    <h4>Manage Forms</h4>
    <div class="sub">Build dynamic fields for each subcategory</div>
</div>

<div class="row g-3">

    {{-- ===================== LEFT: CATEGORY → SUBCATEGORY TREE ===================== --}}
    <div class="col-lg-3">
        <div class="fb-panel">
            <div class="fb-panel-head">
                <h6><i class="fa-solid fa-list-ul"></i> Subcategories</h6>
                <small>Expand a category, pick a subcategory</small>
            </div>

            <div class="search-mini">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="subcatSearch" placeholder="Search subcategory&hellip;">
            </div>

            <div class="fb-panel-body pt-2" id="categoryTree">

                @forelse($categories as $cat)
                    @if($cat->subcategories->count())

                    {{-- Category accordion header --}}
                    <div class="cat-group mb-1" data-cat-id="{{ $cat->id }}">
                        <div class="cat-group-header"
                             data-bs-toggle="collapse"
                             data-bs-target="#catGroup{{ $cat->id }}">

                            <span class="d-flex align-items-center gap-2">
                                @if($cat->icon)
                                    <i class="{{ $cat->icon }}" style="color:{{ $cat->icon_color ?? 'var(--accent)' }}; width:16px; text-align:center;"></i>
                                @else
                                    <i class="fa-solid fa-folder" style="color:var(--accent); width:16px;"></i>
                                @endif
                                <span class="cat-name">{{ $cat->name }}</span>
                                <span class="cat-count">{{ $cat->subcategories->count() }}</span>
                            </span>
                            <i class="fa-solid fa-chevron-right cat-chevron"></i>
                        </div>

                        {{-- Subcategory list (collapsed by default) --}}
                        <div class="collapse" id="catGroup{{ $cat->id }}">
                            <div class="ps-3 pb-1 pt-1">
                                @foreach($cat->subcategories as $sub)
                                    @php
                                        $fieldCount = $sub->form ? $sub->form->fields->count() : 0;
                                    @endphp
                                    <a href="javascript:void(0)"
                                       class="subcat-item"
                                       data-id="{{ $sub->id }}"
                                       data-name="{{ $sub->name }}"
                                       data-cat="{{ $cat->name }}">

                                        <span>
                                            <i class="fa-regular fa-circle-dot subcat-dot"></i>
                                            {{ $sub->name }}
                                        </span>

                                        @if($fieldCount)
                                            <span class="subcat-badge has-fields">{{ $fieldCount }}</span>
                                        @else
                                            <span class="subcat-badge">0</span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    @endif
                @empty
                    <div class="text-center py-4" style="font-size:.8rem; color:var(--muted);">
                        <i class="fa-solid fa-folder-open fa-2x mb-2 d-block" style="color:var(--border);"></i>
                        No categories found
                    </div>
                @endforelse

            </div>
        </div>
    </div>

    {{-- ===================== MIDDLE: FIELD PALETTE ===================== --}}
    <div class="col-lg-2">
        <div class="fb-panel">
            <div class="fb-panel-head">
                <h6><i class="fa-solid fa-shapes"></i> Field Types</h6>
                <small>Drag into form</small>
            </div>
            <div class="fb-panel-body">
                <div id="fieldPalette">
                    <div class="palette-item" data-type="text" draggable="true">
                        <i class="fa-solid fa-font"></i> Text
                    </div>
                    <div class="palette-item" data-type="textarea" draggable="true">
                        <i class="fa-solid fa-align-left"></i> Textarea
                    </div>
                    <div class="palette-item" data-type="number" draggable="true">
                        <i class="fa-solid fa-hashtag"></i> Number
                    </div>
                    <div class="palette-item" data-type="select" draggable="true">
                        <i class="fa-solid fa-caret-down"></i> Select
                    </div>
                    <div class="palette-item" data-type="multiselect" draggable="true">
                        <i class="fa-solid fa-list-check"></i> Multi Select
                    </div>
                    <div class="palette-item" data-type="radio" draggable="true">
                        <i class="fa-solid fa-circle-dot"></i> Radio
                    </div>
                    <div class="palette-item" data-type="phone" draggable="true">
                        <i class="fa-solid fa-phone"></i> Phone
                    </div>
                    <div class="palette-item" data-type="email" draggable="true">
                        <i class="fa-solid fa-envelope"></i> Email
                    </div>
                    <div class="palette-item" data-type="date" draggable="true">
                        <i class="fa-solid fa-calendar-days"></i> Date
                    </div>
                    <div class="palette-item" data-type="url" draggable="true">
                        <i class="fa-solid fa-link"></i> URL
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== RIGHT: FORM BUILDER CANVAS ===================== --}}
    <div class="col-lg-7">
        <div class="fb-panel">
            <div class="fb-panel-head d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h6 id="builderTitle"><i class="fa-solid fa-wand-magic-sparkles"></i> Select a subcategory</h6>
                    <small id="builderSubtitle">Expand a category from the left panel</small>
                </div>
                <div class="fb-header-actions">
                    <button type="button" class="fb-btn danger" id="clearFormBtn" disabled>
                        <i class="fa-solid fa-trash"></i> Clear
                    </button>
                    <button type="button" class="fb-btn primary" id="saveFormBtn" disabled>
                        <i class="fa-solid fa-floppy-disk"></i> Save Form
                    </button>
                </div>
            </div>

            <div class="fb-panel-body">
                <div id="formCanvas">
                    <div id="dropZoneEmpty" class="text-center py-5 mb-3">
                        <i class="fa-regular fa-hand-pointer fa-2x mb-2 d-block"></i>
                        <strong style="color:var(--ink);">Drag fields here</strong><br>
                        <small>Pick a subcategory from the left, then drag field types here to build its form.</small>
                    </div>
                    <div id="fieldList"></div>
                </div>
            </div>
        </div>
    </div>

</div>
</div>
</div>
</div>

{{-- ===================== OPTIONS MODAL ===================== --}}
<div class="modal fade brand-modal" id="optionsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6>Field Options</h6>
                <button type="button" class="btn-close-custom" data-bs-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <label class="form-label-brand" style="font-size:.72rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:600; margin-bottom:6px; display:block;">One option per line</label>
                <textarea id="optionsTextarea" rows="6" class="fb-input"
                          placeholder="Option 1&#10;Option 2&#10;Option 3" style="padding:10px 12px;"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="fb-btn" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="fb-btn primary" id="saveOptionsBtn">Save Options</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
$(function () {

    /* ── State ─────────────────────────────────────────────── */
    let currentSubcategoryId = null;
    let fieldsState = [];
    let editingOptionsUid = null;
    let sortable = null;

    const FIELD_LABELS = {
        text: 'Text', textarea: 'Textarea', number: 'Number',
        select: 'Select', multiselect: 'Multi Select',
        checkbox: 'Checkbox', radio: 'Radio',
        file: 'File', phone: 'Phone', email: 'Email', date: 'Date', url: 'URL'
    };
    const NEEDS_OPTIONS = ['select', 'multiselect', 'radio'];

    /* ── Helpers ───────────────────────────────────────────── */
    function uid() {
        return 'f_' + Date.now() + '_' + Math.floor(Math.random() * 9999);
    }

    function slugify(str) {
        return (str || '')
            .toLowerCase().trim()
            .replace(/[^a-z0-9]+/g, '_')
            .replace(/^_+|_+$/g, '') || 'field';
    }

    /* ── Accordion chevron toggle ──────────────────────────── */
    $(document).on('click', '.cat-group-header', function () {
        const $chevron = $(this).find('.cat-chevron');
        $chevron.toggleClass('open');
    });

    /* ── Subcategory search ────────────────────────────────── */
    $('#subcatSearch').on('input', function () {
        const q = $(this).val().toLowerCase().trim();

        $('.cat-group').each(function () {
            const $group = $(this);
            let visibleCount = 0;

            $group.find('.subcat-item').each(function () {
                const name = $(this).data('name').toLowerCase();
                if (!q || name.includes(q)) {
                    $(this).removeClass('search-hidden');
                    visibleCount++;

                    if (q) {
                        const target = $group.find('.cat-group-header').data('bsTarget') ||
                                       '#catGroup' + $group.data('catId');
                        $(target).addClass('show');
                        $group.find('.cat-chevron').addClass('open');
                    }
                } else {
                    $(this).addClass('search-hidden');
                }
            });

            $group.toggleClass('search-empty', visibleCount === 0);
        });

        if (!q) {
            $('.collapse').removeClass('show');
            $('.cat-chevron').removeClass('open');
        }
    });

    /* ── Subcategory click → load its form ────────────────── */
    $(document).on('click', '.subcat-item', function () {
        const $el  = $(this);
        const id   = $el.data('id');
        const name = $el.data('name');
        const cat  = $el.data('cat');

        currentSubcategoryId = id;

        $('.subcat-item').removeClass('active');
        $el.addClass('active');

        $('#builderTitle').html(
            `<i class="fa-solid fa-wand-magic-sparkles"></i> ${name}`
        );
        $('#builderSubtitle').text('Category: ' + cat);
        $('#saveFormBtn, #clearFormBtn').prop('disabled', false);

        $.get(`/admin/category-forms/${id}/fields`, function (res) {
            fieldsState = (res.fields || []).map(f => ({
                uid: uid(),
                id:  f.id,
                name: f.name,
                label: f.label,
                type: f.type,
                options: f.options || [],
                is_required: !!f.is_required,
                placeholder: f.placeholder || ''
            }));
            renderCanvas();
        });
    });

    /* ── Render canvas ─────────────────────────────────────── */
    function toggleEmptyState() {
        if (fieldsState.length === 0) {
            $('#dropZoneEmpty').find('strong').text('Drag fields here');
        } else {
            $('#dropZoneEmpty').find('strong').text('Drag more fields here');
        }
    }

    function renderCanvas() {
        const $canvas = $('#fieldList').empty();

        fieldsState.forEach(function (field) {
            const optionsBtn = NEEDS_OPTIONS.includes(field.type)
                ? `<button type="button" class="options-btn edit-options-btn" data-uid="${field.uid}">
                       <i class="fa-solid fa-list"></i> Options (${(field.options || []).length})
                   </button>`
                : '';

            const card = `
                <div class="field-card" data-uid="${field.uid}">
                    <div class="d-flex align-items-start">
                        <span class="field-drag-handle pt-1">
                            <i class="fa-solid fa-grip-vertical"></i>
                        </span>
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                                <span class="field-type-badge">${FIELD_LABELS[field.type] || field.type}</span>
                                <span class="auto-slug-tag field-name-tag">${field.name}</span>
                            </div>
                            <div class="row g-2">
                                <div class="col-md-7">
                                    <input type="text"
                                           class="fb-input field-label-input"
                                           placeholder="Field label (e.g. Price Range)"
                                           value="${field.label}">
                                </div>
                                <div class="col-md-5">
                                    <input type="text"
                                           class="fb-input field-placeholder-input"
                                           placeholder="Placeholder (optional)"
                                           value="${field.placeholder || ''}">
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-2">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input required-toggle" type="checkbox"
                                           ${field.is_required ? 'checked' : ''}>
                                    <label class="form-check-label small" style="color:var(--ink-soft);">Required</label>
                                </div>
                                ${optionsBtn}
                            </div>
                        </div>
                        <button type="button" class="field-remove-btn ms-2" title="Remove">
                            <i class="fa-solid fa-circle-xmark fa-lg"></i>
                        </button>
                    </div>
                </div>`;

            $canvas.append(card);
        });

        toggleEmptyState();
        initSortable();
    }

    /* ── Sortable ──────────────────────────────────────────── */
    function initSortable() {
        if (sortable) sortable.destroy();
        sortable = new Sortable(document.getElementById('fieldList'), {
            handle: '.field-drag-handle',
            animation: 150,
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            onEnd() {
                const newOrder = [];
                $('#fieldList .field-card').each(function () {
                    const u = $(this).data('uid');
                    const f = fieldsState.find(x => x.uid == u);
                    if (f) newOrder.push(f);
                });
                fieldsState = newOrder;
            }
        });
    }

    /* ── Drag from palette ─────────────────────────────────── */
    $('.palette-item').on('dragstart', function (e) {
        e.originalEvent.dataTransfer.setData('text/plain', $(this).data('type'));
        e.originalEvent.dataTransfer.effectAllowed = 'copy';
    });

    $('#formCanvas').on('dragover', function (e) { e.preventDefault(); });

    $('#formCanvas').on('drop', function (e) {
        e.preventDefault();
        const type = e.originalEvent.dataTransfer.getData('text/plain');
        if (!FIELD_LABELS[type]) return;
        fieldsState.push({
            uid: uid(),
            id: null,
            name: slugify(FIELD_LABELS[type] + ' Field'),
            label: FIELD_LABELS[type] + ' Field',
            type: type,
            options: [],
            is_required: false,
            placeholder: ''
        });
        renderCanvas();
    });

    /* ── Live label edit ───────────────────────────────────── */
    $(document).on('input', '.field-label-input', function () {
        const u = $(this).closest('.field-card').data('uid');
        const f = fieldsState.find(x => x.uid == u);
        if (!f) return;
        f.label = $(this).val();
        f.name  = slugify(f.label);
        $(this).closest('.field-card').find('.field-name-tag').text(f.name);
    });

    $(document).on('input', '.field-placeholder-input', function () {
        const u = $(this).closest('.field-card').data('uid');
        const f = fieldsState.find(x => x.uid == u);
        if (f) f.placeholder = $(this).val();
    });

    $(document).on('change', '.required-toggle', function () {
        const u = $(this).closest('.field-card').data('uid');
        const f = fieldsState.find(x => x.uid == u);
        if (f) f.is_required = $(this).is(':checked');
    });

    $(document).on('click', '.field-remove-btn', function () {
        const $card = $(this).closest('.field-card');
        const u = $card.data('uid');
        fieldsState = fieldsState.filter(f => f.uid != u);
        $card.fadeOut(150, function () { renderCanvas(); });
    });

    /* ── Options modal ─────────────────────────────────────── */
    $(document).on('click', '.edit-options-btn', function () {
        editingOptionsUid = $(this).data('uid');
        const f = fieldsState.find(x => x.uid == editingOptionsUid);
        $('#optionsTextarea').val((f.options || []).join('\n'));
        new bootstrap.Modal(document.getElementById('optionsModal')).show();
    });

    $('#saveOptionsBtn').on('click', function () {
        const f = fieldsState.find(x => x.uid == editingOptionsUid);
        if (f) {
            f.options = $('#optionsTextarea').val()
                .split('\n').map(v => v.trim()).filter(v => v.length);
        }
        bootstrap.Modal.getInstance(document.getElementById('optionsModal')).hide();
        renderCanvas();
    });

    /* ── Clear ─────────────────────────────────────────────── */
    $('#clearFormBtn').on('click', function () {
        if (!fieldsState.length) return;
        if (!confirm('Clear all fields?')) return;
        fieldsState = [];
        renderCanvas();
    });

    /* ── Save ──────────────────────────────────────────────── */
    $('#saveFormBtn').on('click', function () {
        if (!currentSubcategoryId) return;

        if (fieldsState.some(f => !f.label.trim())) {
            alert('Every field must have a label.');
            return;
        }

        const payload = {
            subcategory_id: currentSubcategoryId,
            fields: fieldsState.map(f => ({
                id:          f.id || null,
                label:       f.label,
                type:        f.type,
                options:     f.options,
                is_required: f.is_required,
                placeholder: f.placeholder
            }))
        };

        const $btn = $(this).prop('disabled', true)
            .html('<i class="fa-solid fa-spinner fa-spin"></i> Saving...');

        $.ajax({
            url: '/admin/category-forms/save',
            method: 'POST',
            data: JSON.stringify(payload),
            contentType: 'application/json',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function (res) {
                $btn.prop('disabled', false)
                    .html('<i class="fa-solid fa-floppy-disk"></i> Save Form');

                const $badge = $('.subcat-item.active .subcat-badge');
                $badge.removeClass('bg-light text-muted').addClass('has-fields')
                      .text(fieldsState.length);

                $.get(`/admin/category-forms/${currentSubcategoryId}/fields`, function (r) {
                    fieldsState = (r.fields || []).map(f => ({
                        uid: uid(), id: f.id, name: f.name,
                        label: f.label, type: f.type,
                        options: f.options || [],
                        is_required: !!f.is_required,
                        placeholder: f.placeholder || ''
                    }));
                });

                Swal.fire({ icon: 'success', title: 'Form saved!', timer: 1500, showConfirmButton: false });
            },
            error: function (xhr) {
                $btn.prop('disabled', false)
                    .html('<i class="fa-solid fa-floppy-disk"></i> Save Form');
                alert('Save failed: ' + (xhr.responseJSON?.message || 'Server error'));
            }
        });
    });

});
</script>
@endsection