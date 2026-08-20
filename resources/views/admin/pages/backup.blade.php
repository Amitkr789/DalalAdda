@extends('admin.layouts.app')

@section('title','Backup Manager')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap');

    :root{
        --paper:#F7F6F2; --surface:#FFFFFF; --border:#E6E2D8;
        --ink:#1B1D24; --ink-soft:#5B5E68; --muted:#9C9D95;
        --accent:#FF5A36; --accent-soft:#FFF0EA;
        --critical:#AD4224;
        --radius:10px;
    }
    #backupPage{ font-family:'Inter',system-ui,sans-serif; color:var(--ink); background:var(--paper); padding:28px; border-radius:18px; }
    #backupPage .eyebrow{ font-size:.7rem; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); font-weight:600; }

    .dash-head{ display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:14px; margin-bottom:20px; }
    .dash-head h4{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.6rem; color:var(--ink); margin:0 0 2px; }
    .dash-head .sub{ color:var(--ink-soft); font-size:.85rem; }

    .panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); margin-bottom:20px; }
    .panel-head{ padding:16px 20px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; }
    .panel-head h6{ font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:.95rem; margin:0; color:var(--ink); }
    .panel-body{ padding:6px 20px 18px; }

    .btn-cta{ background:var(--accent); color:#fff; border:1px solid var(--accent); border-radius:8px; padding:9px 18px; font-size:.85rem; font-weight:600; display:inline-flex; align-items:center; gap:7px; cursor:pointer; }
    .btn-cta:hover{ background:#E64A26; border-color:#E64A26; color:#fff; }
    .btn-cta:disabled{ opacity:.55; cursor:not-allowed; }

    .toolbar-btn{ display:inline-flex; align-items:center; gap:7px; border:1px solid var(--border); background:var(--surface); color:var(--ink); border-radius:8px; padding:9px 16px; font-size:.82rem; font-weight:500; cursor:pointer; }
    .toolbar-btn:hover{ border-color:var(--ink); }
    .toolbar-btn:disabled{ opacity:.5; cursor:not-allowed; }

    .search-wrap{ position:relative; flex:1 1 220px; max-width:280px; }
    .search-wrap i{ position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--muted); font-size:.85rem; }
    .search-input{ width:100%; border:1px solid var(--border); border-radius:8px; padding:9px 12px 9px 34px; font-size:.85rem; color:var(--ink); background:var(--paper); }
    .search-input:focus{ outline:none; border-color:var(--ink); background:var(--surface); }

    table.bk-table{ width:100%; border-collapse:collapse; }
    table.bk-table th{ text-align:left; font-size:.68rem; text-transform:uppercase; letter-spacing:.07em; color:var(--muted); font-weight:600; padding:14px 10px 10px; border-bottom:1px solid var(--border); white-space:nowrap; }
    table.bk-table td{ padding:12px 10px; border-bottom:1px solid var(--border); font-size:.85rem; vertical-align:middle; color:var(--ink); }
    table.bk-table tr:last-child td{ border-bottom:none; }

    .fname{ display:flex; align-items:center; gap:10px; font-weight:600; font-size:.86rem; }
    .fname i{ width:20px; text-align:center; font-size:15px; color:var(--muted); }
    .fname.folder-name{ cursor:pointer; }
    .fname.folder-name i{ color:#F5B301; }
    .fname.folder-name:hover{ color:var(--accent); }

    .icon-btn{ width:32px; height:32px; display:inline-flex; align-items:center; justify-content:center; border:1px solid var(--border); border-radius:8px; color:var(--ink-soft); background:var(--surface); font-size:.9rem; text-decoration:none; }
    .icon-btn:hover{ border-color:var(--ink); color:var(--ink); }
    .icon-btn.danger:hover{ border-color:var(--critical); color:var(--critical); }
    .actions-cell{ display:flex; gap:6px; }

    .empty-note{ font-size:.8rem; color:var(--muted); text-align:center; padding:24px 0; }

    .breadcrumb-bar{ display:flex; align-items:center; gap:6px; flex-wrap:wrap; padding:12px 20px; border-bottom:1px solid var(--border); font-size:.82rem; }
    .breadcrumb-bar a{ color:var(--ink-soft); text-decoration:none; font-weight:600; }
    .breadcrumb-bar a:hover{ color:var(--accent); }
    .breadcrumb-bar .sep{ color:var(--muted); }
    .breadcrumb-bar .current{ color:var(--ink); font-weight:700; }

    .size-badge{ background:var(--paper); border:1px solid var(--border); color:var(--ink-soft); padding:3px 9px; border-radius:999px; font-size:.72rem; font-weight:600; white-space:nowrap; }

    .backup-loading{ display:none; align-items:center; gap:8px; font-size:.82rem; color:var(--ink-soft); }
    .backup-loading.show{ display:inline-flex; }

    @media (max-width:767px){ #backupPage{ padding:18px; } }
</style>

<div class="pc-container">
<div class="pc-content">
<div id="backupPage">

    <!-- HEADER -->
    <div class="dash-head">
        <div>
            <span class="eyebrow">System</span>
            <h4>Backup Manager</h4>
            <div class="sub">Browse website files, download them, or create a full backup.</div>
        </div>
    </div>

    <!-- FULL BACKUP PANEL -->
    <div class="panel">
        <div class="panel-head">
            <h6>Full Website Backup</h6>
            <div style="display:flex; align-items:center; gap:12px;">
                <span class="backup-loading" id="backupLoading">
                    <i class="fa-solid fa-spinner fa-spin"></i> The backup is being created; please wait a moment...
                </span>
                <button class="btn-cta" id="createBackupBtn">
                    <i class="fa-solid fa-box-archive"></i> Create New Backup
                </button>
            </div>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table class="bk-table">
                    <thead>
                        <tr><th>Backup File</th><th>Size</th><th>Created</th><th width="90">Actions</th></tr>
                    </thead>
                    <tbody id="backupsTbody">
                        <tr><td colspan="4" class="empty-note">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- FILE BROWSER PANEL -->
    <div class="panel">
        <div class="panel-head">
            <h6>Server Files</h6>
            <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <div class="search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="fileSearch" class="search-input" placeholder="Filter this folder&hellip;">
                </div>
                <button class="toolbar-btn" id="downloadSelectedBtn" disabled>
                    <i class="fa-solid fa-file-zipper"></i> Download Selected (<span id="selCount">0</span>)
                </button>
            </div>
        </div>

        <div class="breadcrumb-bar" id="breadcrumbBar">
            <a href="#" class="crumb-link current" data-path="">Home</a>
        </div>

        <div class="panel-body">
            <div class="table-responsive">
                <table class="bk-table">
                    <thead>
                        <tr>
                            <th width="30"><input type="checkbox" id="selectAllFiles"></th>
                            <th>Name</th><th>Size</th><th>Modified</th><th width="60">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="filesTbody">
                        <tr><td colspan="5" class="empty-note">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
</div>
</div>

{{-- Hidden form — selected files ko ZIP me download karne ke liye --}}
<form id="zipDownloadForm" action="{{ url('/admin/backup/download-zip') }}" method="POST" style="display:none;">
    @csrf
</form>

<script>
(function(){

    const CSRF = $('meta[name="csrf-token"]').attr('content');
    let selectedPaths = new Set();

    function iconForFile(ext){
        const map = {
            jpg:'fa-image', jpeg:'fa-image', png:'fa-image', gif:'fa-image', webp:'fa-image', svg:'fa-image',
            pdf:'fa-file-pdf', zip:'fa-file-zipper', rar:'fa-file-zipper', gz:'fa-file-zipper',
            php:'fa-file-code', js:'fa-file-code', css:'fa-file-code', json:'fa-file-code', blade:'fa-file-code', html:'fa-file-code',
            txt:'fa-file-lines', log:'fa-file-lines', md:'fa-file-lines',
            env:'fa-gear', sql:'fa-database',
            xlsx:'fa-file-excel', xls:'fa-file-excel', csv:'fa-file-excel',
            doc:'fa-file-word', docx:'fa-file-word',
            mp4:'fa-file-video', mov:'fa-file-video',
            mp3:'fa-file-audio',
        };
        return map[ext] || 'fa-file';
    }

    function formatBytes(bytes){
        if (bytes === null || bytes === undefined) return '—';
        if (bytes >= 1073741824) return (bytes/1073741824).toFixed(2)+' GB';
        if (bytes >= 1048576)    return (bytes/1048576).toFixed(2)+' MB';
        if (bytes >= 1024)       return (bytes/1024).toFixed(2)+' KB';
        return bytes+' B';
    }

    // ══════ FULL BACKUPS LIST ══════
    function loadBackups(){
        $.get('{{ url('/admin/backup/list') }}', function(res){
            let rows = '';
            if (res.backups.length === 0){
                rows = '<tr><td colspan="4" class="empty-note">No backup yet</td></tr>';
            } else {
                res.backups.forEach(function(b){
                    rows += `
                        <tr>
                            <td><div class="fname"><i class="fa-solid fa-box-archive"></i> ${b.name}</div></td>
                            <td><span class="size-badge">${b.size}</span></td>
                            <td>${b.created}</td>
                            <td>
                                <div class="actions-cell">
                                    <a class="icon-btn" href="{{ url('/admin/backup/download') }}/${encodeURIComponent(b.name)}" title="Download"><i class="fa-solid fa-download"></i></a>
                                    <button class="icon-btn danger deleteBackupBtn" data-name="${b.name}" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>`;
                });
            }
            $('#backupsTbody').html(rows);
        });
    }

    $('#createBackupBtn').click(function(){
        const btn = $(this);
        btn.prop('disabled', true);
        $('#backupLoading').addClass('show');

        $.post('{{ url('/admin/backup/create') }}', { _token: CSRF }, function(res){
            $('#backupLoading').removeClass('show');
            btn.prop('disabled', false);
            if (!res.status){ Swal.fire('Error', res.message || 'Something problem in backup please retry', 'error'); return; }
            Swal.fire({ icon:'success', title:'Backup ready', timer:1400, showConfirmButton:false });
            loadBackups();
        }).fail(function(){
            $('#backupLoading').removeClass('show');
            btn.prop('disabled', false);
            Swal.fire('Error', 'Something problem in backup please retry', 'error');
        });
    });

    $(document).on('click', '.deleteBackupBtn', function(){
        const name = $(this).data('name');
        Swal.fire({
            title: 'Delete this backup?', text: name, icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#AD4224'
        }).then((result) => {
            if (result.isConfirmed){
                $.ajax({
                    url: '{{ url('/admin/backup/delete') }}/' + encodeURIComponent(name),
                    type: 'DELETE',
                    data: { _token: CSRF },
                    success: function(){ loadBackups(); }
                });
            }
        });
    });

    // ══════ FILE BROWSER ══════
    function loadFiles(path){
        selectedPaths.clear();
        updateSelCount();
        $('#filesTbody').html('<tr><td colspan="5" class="empty-note">Loading...</td></tr>');

        $.get('{{ url('/admin/backup/browse') }}', { path: path || '' }, function(res){
            if (!res.status){ $('#filesTbody').html('<tr><td colspan="5" class="empty-note">Cannot open this folder</td></tr>'); return; }

            renderBreadcrumb(res.breadcrumbs);

            if (res.items.length === 0){ $('#filesTbody').html('<tr><td colspan="5" class="empty-note">Folder is empty</td></tr>'); return; }

            let rows = '';
            res.items.forEach(function(item){
                const icon = item.is_dir ? 'fa-folder' : iconForFile(item.ext);
                const nameClass = item.is_dir ? 'fname folder-name' : 'fname';

                rows += `
                    <tr>
                        <td><input type="checkbox" class="file-checkbox" value="${item.path}"></td>
                        <td><div class="${nameClass}" ${item.is_dir ? 'data-open="'+item.path+'"' : ''}><i class="fa-solid ${icon}"></i> ${item.name}</div></td>
                        <td>${item.is_dir ? '—' : '<span class="size-badge">'+formatBytes(item.size)+'</span>'}</td>
                        <td>${item.modified}</td>
                        <td>
                            <div class="actions-cell">
                                ${item.is_dir
                                    ? `<button class="icon-btn openFolderBtn" data-path="${item.path}" title="Open"><i class="fa-solid fa-folder-open"></i></button>`
                                    : `<a class="icon-btn" href="{{ url('/admin/backup/download-file') }}?path=${encodeURIComponent(item.path)}" title="Download"><i class="fa-solid fa-download"></i></a>`
                                }
                            </div>
                        </td>
                    </tr>`;
            });

            $('#filesTbody').html(rows);
            $('#selectAllFiles').prop('checked', false);
        });
    }

    function renderBreadcrumb(crumbs){
        let html = `<a href="#" class="crumb-link ${crumbs.length ? '' : 'current'}" data-path="">Home</a>`;
        crumbs.forEach(function(c, i){
            const isLast = (i === crumbs.length - 1);
            html += ` <span class="sep">/</span> `;
            html += isLast ? `<span class="current">${c.name}</span>` : `<a href="#" class="crumb-link" data-path="${c.path}">${c.name}</a>`;
        });
        $('#breadcrumbBar').html(html);
    }

    $(document).on('click', '.folder-name, .openFolderBtn', function(){
        loadFiles($(this).data('open') || $(this).data('path'));
    });

    $(document).on('click', '.crumb-link', function(e){
        e.preventDefault();
        loadFiles($(this).data('path'));
    });

    // ══════ SELECTION ══════
    function updateSelCount(){
        $('#selCount').text(selectedPaths.size);
        $('#downloadSelectedBtn').prop('disabled', selectedPaths.size === 0);
    }

    $(document).on('change', '.file-checkbox', function(){
        const path = $(this).val();
        this.checked ? selectedPaths.add(path) : selectedPaths.delete(path);
        updateSelCount();
    });

    $('#selectAllFiles').on('change', function(){
        const checked = this.checked;
        $('.file-checkbox').prop('checked', checked).each(function(){
            const path = $(this).val();
            checked ? selectedPaths.add(path) : selectedPaths.delete(path);
        });
        updateSelCount();
    });

    $('#downloadSelectedBtn').click(function(){
        if (selectedPaths.size === 0) return;
        const form = $('#zipDownloadForm');
        form.find('input[name="paths[]"]').remove();
        selectedPaths.forEach(function(p){ form.append(`<input type="hidden" name="paths[]" value="${p}">`); });
        form.trigger('submit');
    });

    // ══════ QUICK FILTER (current folder) ══════
    $('#fileSearch').on('keyup', function(){
        const val = $(this).val().toLowerCase();
        $('#filesTbody tr').each(function(){
            $(this).toggle($(this).find('.fname').text().toLowerCase().includes(val));
        });
    });

    // INIT
    loadBackups();
    loadFiles('');

})();
</script>

@endsection