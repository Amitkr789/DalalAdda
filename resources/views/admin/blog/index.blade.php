@extends('admin.layouts.app')

@section('title', 'Blog Posts')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap');

    :root{
        --paper:#F7F6F2; --surface:#FFFFFF; --border:#E6E2D8;
        --ink:#1B1D24; --ink-soft:#5B5E68; --muted:#9C9D95;
        --accent:#ff2e88; --accent-soft:#fcb0d1;
        --down:#5B6472; --critical:#AD4224; --good:#1F7A54;
        --radius:10px;
    }
    #blogListPage{
        font-family:'Inter',system-ui,sans-serif; color:var(--ink);
        background:var(--paper); padding:28px; border-radius:18px;
    }
    #blogListPage .eyebrow{ font-size:.7rem; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); font-weight:600; }

    .dash-head{ display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:14px; margin-bottom:20px; }
    .dash-head h4{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.6rem; color:var(--ink); margin:0 0 2px; }
    .dash-head .sub{ color:var(--ink-soft); font-size:.85rem; }

    .btn-solid{ border:1px solid var(--ink); background:var(--ink); color:#fff; border-radius:9px; padding:10px 20px; font-size:.85rem; font-weight:600; display:inline-flex; align-items:center; gap:7px; text-decoration:none; }
    .btn-solid:hover{ background:#000; color:#fff; }
    .btn-solid.accent{ background:var(--accent); border-color:var(--accent); }
    .btn-solid.accent:hover{ background:#e8451f; }

    .flash-banner{ background:#E9F6EF; border:1px solid #BFE6D2; color:var(--good); padding:12px 16px; border-radius:10px; font-size:.85rem; margin-bottom:16px; display:flex; align-items:center; gap:8px; font-weight:500; }

    .toolbar-panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:14px 18px; margin-bottom:16px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
    .search-wrap{ position:relative; flex:1 1 240px; max-width:320px; }
    .search-wrap i{ position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--muted); font-size:.9rem; }
    .search-input{ width:100%; border:1px solid var(--border); border-radius:8px; padding:9px 12px 9px 34px; font-size:.85rem; color:var(--ink); background:var(--paper); }
    .search-input:focus{ outline:none; border-color:var(--ink); background:var(--surface); }
    .filter-select{ border:1px solid var(--border); border-radius:8px; padding:9px 12px; font-size:.82rem; color:var(--ink-soft); background:var(--paper); }

    .panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); margin-bottom:20px; }
    .panel-head{ padding:16px 20px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:6px; }
    .panel-head h6{ font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:.95rem; margin:0; color:var(--ink); }
    .panel-head .note{ font-size:.75rem; color:var(--muted); }
    .panel-body{ padding:6px 20px 18px; }

    .ads-table{ width:100%; border-collapse:collapse; }
    .ads-table th{ text-align:left; font-size:.68rem; text-transform:uppercase; letter-spacing:.07em; color:var(--muted); font-weight:600; padding:14px 10px 10px; border-bottom:1px solid var(--border); white-space:nowrap; }
    .ads-table td{ padding:12px 10px; border-bottom:1px solid var(--border); font-size:.85rem; vertical-align:middle; color:var(--ink); }
    .ads-table tr:last-child td{ border-bottom:none; }

    .post-thumb{ width:56px; height:56px; border-radius:9px; object-fit:cover; border:1px solid var(--border); background:var(--paper); }
    .post-thumb-empty{ width:56px; height:56px; border-radius:9px; border:1px dashed var(--border); display:flex; align-items:center; justify-content:center; color:var(--muted); font-size:1rem; background:var(--paper); }
    .post-title-cell{ display:flex; align-items:center; gap:12px; }
    .post-title{ font-weight:600; margin-bottom:2px; }
    .post-meta-row{ font-size:.74rem; color:var(--muted); display:flex; gap:8px; align-items:center; }
    .seo-flag{ display:inline-flex; align-items:center; gap:4px; font-size:.7rem; font-weight:600; padding:2px 8px; border-radius:999px; }
    .seo-flag.good{ background:#F3FBF7; color:var(--good); border:1px solid #BFE6D2; }
    .seo-flag.warn{ background:#FFFBF0; color:#9A7B12; border:1px solid #F3E3B8; }

    .cat-chip{ display:inline-block; background:var(--paper); border:1px solid var(--border); color:var(--ink-soft); padding:4px 10px; border-radius:7px; font-size:.78rem; font-family:'Space Grotesk',sans-serif; }

    .status-pill{ display:inline-flex; align-items:center; gap:6px; font-size:.75rem; font-weight:600; padding:4px 12px; border-radius:999px; }
    .status-pill.on{ background:#F3FBF7; color:var(--good); border:1px solid #BFE6D2; }
    .status-pill.off{ background:#FFFBF0; color:#9A7B12; border:1px solid #F3E3B8; }
    .status-pill.sched{ background:#EEF2FF; color:#4338CA; border:1px solid #D6DCFB; }
    .status-pill .dot{ width:6px; height:6px; border-radius:50%; background:currentColor; }

    .icon-btn{ display:inline-flex; align-items:center; gap:6px; border:1px solid var(--border); background:var(--surface); color:var(--ink); border-radius:8px; padding:7px 12px; font-size:.78rem; font-weight:600; cursor:pointer; text-decoration:none; }
    .icon-btn:hover{ border-color:var(--ink); color:var(--ink); }
    .icon-btn.dark{ background:var(--ink); color:#fff; border-color:var(--ink); }
    .icon-btn.dark:hover{ background:#000; color:#fff; }
    .icon-btn.good{ color:var(--good); border-color:#BFE6D2; }
    .icon-btn.good:hover{ border-color:var(--good); }
    .icon-btn.danger{ color:var(--critical); border-color:#EFDAD1; }
    .icon-btn.danger:hover{ border-color:var(--critical); }
    .actions-cell{ display:flex; gap:6px; flex-wrap:wrap; }

    #blogListPage .dt-top{ display:flex; justify-content:flex-end; padding:2px 0 10px; }
    #blogListPage .dataTables_length select{ border:1px solid var(--border); border-radius:7px; padding:4px 8px; font-size:.8rem; background:var(--surface); color:var(--ink-soft); }
    #blogListPage .dataTables_info{ display:none; }
    #blogListPage .dataTables_paginate{ display:none; }
    #blogListPage .pagination{ margin:14px 0 0; }
    #blogListPage .page-link{ border:1px solid var(--border) !important; color:var(--ink-soft) !important; border-radius:7px !important; margin-left:4px; font-size:.82rem; }
    #blogListPage .page-item.active .page-link{ background:var(--ink) !important; border-color:var(--ink) !important; color:#fff !important; }

    .empty-note{ font-size:.8rem; color:var(--muted); text-align:center; padding:24px 0; }
</style>

<div class="pc-container">
    <div class="pc-content">
        <div id="blogListPage">

            <div class="dash-head">
                <div>
                    <span class="eyebrow">Content management</span>
                    <h4>Blog Posts</h4>
                    <div class="sub">Write and manage SEO-optimized blog posts</div>
                </div>
                <a href="/admin/blog/create" class="btn-solid accent">
                    <i class="ti ti-plus"></i> New Post
                </a>
            </div>

            @if(session('success'))
                <div class="flash-banner"><i class="ti ti-check"></i> {{ session('success') }}</div>
            @endif

            <div class="toolbar-panel">
                <div class="search-wrap">
                    <i class="ti ti-search"></i>
                    <input type="text" id="blogSearch" class="search-input" placeholder="Search posts&hellip;">
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h6>All posts</h6>
                    <span class="note">{{ $posts->count() }} posts</span>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="ads-table" id="blogTable">
                            <thead>
                                <tr>
                                    <th>Post</th>
                                    <th>Category</th>
                                    <th>SEO</th>
                                    <th>Status</th>
                                    <th>Published</th>
                                    <th width="230">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($posts as $post)
                                <tr>
                                    <td>
                                        <div class="post-title-cell">
                                            @if($post->featured_image)
                                                <img src="{{ $post->featured_image }}" alt="{{ $post->featured_image_alt }}" class="post-thumb">
                                            @else
                                                <div class="post-thumb-empty"><i class="ti ti-photo"></i></div>
                                            @endif
                                            <div>
                                                <div class="post-title">{{ $post->title }}</div>
                                                <div class="post-meta-row">
                                                    <span>{{ $post->reading_time_minutes }} min read</span>
                                                    <span>&middot;</span>
                                                    <span>{{ $post->views }} views</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($post->category)
                                            <span class="cat-chip">{{ $post->category->name }}</span>
                                        @else
                                            <span class="cat-chip">Uncategorized</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($post->meta_description && $post->featured_image_alt && $post->focus_keyword)
                                            <span class="seo-flag good"><i class="ti ti-check"></i> Optimized</span>
                                        @else
                                            <span class="seo-flag warn"><i class="ti ti-alert-triangle"></i> Incomplete</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($post->status == 'Published')
                                            <span class="status-pill on"><span class="dot"></span> Published</span>
                                        @elseif($post->status == 'Scheduled')
                                            <span class="status-pill sched"><span class="dot"></span> Scheduled</span>
                                        @else
                                            <span class="status-pill off"><span class="dot"></span> Draft</span>
                                        @endif
                                    </td>
                                    <td>{{ optional($post->published_at)->format('d M Y') ?? '—' }}</td>
                                    <td>
                                        <div class="actions-cell">
                                            <a href="/blog/{{ $post->slug }}" target="_blank" class="icon-btn good">
                                                <i class="ti ti-eye"></i> View
                                            </a>
                                            <a href="/admin/blog/edit/{{ $post->id }}" class="icon-btn dark">
                                                <i class="ti ti-pencil"></i> Edit
                                            </a>
                                            <button class="icon-btn danger deleteBtn" data-id="{{ $post->id }}">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="empty-note">No blog posts yet — click "New Post" to write your first one.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
});

let blogTable;
let totalPosts = {{ $posts->count() }};

$(document).ready(function () {
    // DataTables expects every row to have the same number of cells as the
    // header. The "no posts yet" row is a single <td colspan="6">, which
    // trips DataTables' column indexing ("Requested unknown parameter '1'
    // for row 0, column 1"). So we simply skip initialization when empty.
    if (totalPosts > 0) {
        blogTable = $('#blogTable').DataTable({ dom: '<"dt-top"l>rt' });

        $('#blogSearch').on('keyup', function () {
            blogTable.search(this.value).draw();
        });
    } else {
        $('#blogSearch').prop('disabled', true).attr('placeholder', 'No posts to search yet');
    }
});

$(document).on('click', '.deleteBtn', function(){
    let id = $(this).data('id');

    Swal.fire({
        title: 'Delete Post?',
        text: 'This blog post and its images will be permanently deleted',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#AD4224',
        confirmButtonText: 'Delete'
    }).then((result) => {
        if(result.isConfirmed){
            $.ajax({
                url: '/admin/blog/delete/' + id,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(){ location.reload(); }
            });
        }
    });
});
</script>

@endsection
