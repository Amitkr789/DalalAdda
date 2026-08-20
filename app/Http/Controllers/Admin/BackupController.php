<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use ZipArchive;
use Carbon\Carbon;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RecursiveCallbackFilterIterator;

class BackupController extends Controller
{
    // Root jahan se browsing shuru hogi — poora project root
    protected function root()
    {
        return base_path();
    }

    // Backups yahin save/list honge
    protected function backupPath()
    {
        $path = storage_path('app/backups');
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0775, true);
        }
        return $path;
    }

    /*
    ==================================================
    SAFE PATH RESOLVER
    — project root ke bahar kabhi bhi jaane nahi deta
      (path traversal / ../ attack se bachne ke liye)
    ==================================================
    */
    protected function resolvePath($relative)
    {
        $relative = str_replace(['..', "\0"], '', (string) $relative);
        $full = realpath($this->root() . DIRECTORY_SEPARATOR . ltrim($relative, '/\\'));

        if ($full === false || !Str::startsWith($full, realpath($this->root()))) {
            abort(403, 'Invalid path');
        }

        return $full;
    }

    /*
    ==================================================
    INDEX — Backup Manager page
    ==================================================
    */
    public function index()
    {
        return view('admin.pages.backup');
    }

    /*
    ==================================================
    BROWSE — ek folder ki files/folders list karo (AJAX)
    ==================================================
    */
    public function browse(Request $request)
    {
        $relative = $request->get('path', '');
        $dir = $this->resolvePath($relative);

        if (!is_dir($dir)) {
            return response()->json(['status' => false, 'message' => 'Not a directory']);
        }

        // Heavy/regenerable folders browser me skip — listing fast rahe
        $skip = ['.git', 'node_modules', 'vendor'];

        $items = [];

        foreach (scandir($dir) as $entry) {

            if ($entry === '.' || $entry === '..') continue;
            if (in_array($entry, $skip)) continue;

            $fullPath = $dir . DIRECTORY_SEPARATOR . $entry;
            $relPath  = trim(str_replace($this->root(), '', $fullPath), '/\\');
            $isDir    = is_dir($fullPath);

            $items[] = [
                'name'     => $entry,
                'path'     => str_replace('\\', '/', $relPath),
                'is_dir'   => $isDir,
                'size'     => $isDir ? null : filesize($fullPath),
                'modified' => date('d M Y, h:i A', filemtime($fullPath)),
                'ext'      => $isDir ? null : strtolower(pathinfo($entry, PATHINFO_EXTENSION)),
            ];
        }

        // Folders pehle, phir files — dono alphabetically
        usort($items, function ($a, $b) {
            if ($a['is_dir'] !== $b['is_dir']) {
                return $a['is_dir'] ? -1 : 1;
            }
            return strcasecmp($a['name'], $b['name']);
        });

        $currentRel = str_replace('\\', '/', trim(str_replace($this->root(), '', $dir), '/\\'));

        // Breadcrumb banao
        $breadcrumbs = [];
        if ($currentRel !== '') {
            $accum = '';
            foreach (explode('/', $currentRel) as $part) {
                $accum .= ($accum ? '/' : '') . $part;
                $breadcrumbs[] = ['name' => $part, 'path' => $accum];
            }
        }

        return response()->json([
            'status'      => true,
            'items'       => $items,
            'current'     => $currentRel,
            'breadcrumbs' => $breadcrumbs,
        ]);
    }

    /*
    ==================================================
    DOWNLOAD — single file
    ==================================================
    */
    public function downloadFile(Request $request)
    {
        $full = $this->resolvePath($request->get('path'));

        if (!is_file($full)) {
            abort(404, 'File not found');
        }

        return response()->download($full);
    }

    /*
    ==================================================
    DOWNLOAD SELECTED — multiple files/folders ek ZIP me
    ==================================================
    */
    public function downloadZip(Request $request)
    {
        $request->validate([
            'paths'   => 'required|array|min:1',
            'paths.*' => 'string',
        ]);

        set_time_limit(0);

        $zipName = 'selected_' . now()->format('Y-m-d_His') . '.zip';
        $zipPath = storage_path('app/' . $zipName);

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return response()->json(['status' => false, 'message' => 'Could not create zip'], 500);
        }

        foreach ($request->paths as $relative) {
            $full = $this->resolvePath($relative);

            if (is_dir($full)) {
                $this->addFolderToZip($zip, $full, basename($full));
            } elseif (is_file($full)) {
                $zip->addFile($full, basename($full));
            }
        }

        $zip->close();

        return response()->download($zipPath, $zipName)->deleteFileAfterSend(true);
    }

    // Folder ke andar ki har cheez recursively zip me daalta hai
    protected function addFolderToZip(ZipArchive $zip, $folderPath, $zipFolderName)
    {
        $zip->addEmptyDir($zipFolderName);

        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($folderPath, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($files as $file) {
            $filePath     = $file->getRealPath();
            $relativePath = str_replace('\\', '/', $zipFolderName . '/' . substr($filePath, strlen($folderPath) + 1));

            $file->isDir() ? $zip->addEmptyDir($relativePath) : $zip->addFile($filePath, $relativePath);
        }
    }

    /*
    ==================================================
    CREATE FULL BACKUP
    — poore project ka ZIP, heavy/regenerable folders
    skip karke (vendor/node_modules composer/npm install
    se wapas ban jaate hain, isliye backup me nahi chahiye)
    ==================================================
    */
   public function createBackup()
{
    set_time_limit(0);
    ini_set('memory_limit', '-1');

    $backupDir = $this->backupPath();

    if (!is_dir($backupDir)) {
        File::makeDirectory($backupDir, 0775, true);
    }

    if (!is_writable($backupDir)) {
        return response()->json([
            'status' => false,
            'message' => 'Backup folder is not writable: ' . $backupDir,
        ], 500);
    }

    $timestamp = now()->format('Y-m-d_His');

    $fileName = 'backup_' . $timestamp . '.zip';

    /*
    |--------------------------------------------------------------------------
    | TEMP ZIP
    |--------------------------------------------------------------------------
    | Temporary ZIP backup folder ke bahar banega.
    */

    $tempPath = storage_path(
        'app/tmp_backup_' . uniqid('', true) . '.zip'
    );

    $finalPath = $backupDir . DIRECTORY_SEPARATOR . $fileName;

    $zip = new ZipArchive();

    $openResult = $zip->open(
        $tempPath,
        ZipArchive::CREATE | ZipArchive::OVERWRITE
    );

    if ($openResult !== true) {
        return response()->json([
            'status' => false,
            'message' => 'Could not create temporary ZIP file.',
            'zip_error_code' => $openResult,
            'temp_path' => $tempPath,
        ], 500);
    }

    $root = realpath($this->root());

    /*
    |--------------------------------------------------------------------------
    | FOLDERS TO SKIP
    |--------------------------------------------------------------------------
    */

    $skip = [
        'node_modules',
        'vendor',
        '.git',
        'storage/app/backups',
        'storage/framework/cache',
        'storage/framework/sessions',
        'storage/framework/views',
        'storage/logs',
    ];

    $skippedFiles = [];

    try {

        $directoryIterator = new RecursiveDirectoryIterator(
            $root,
            RecursiveDirectoryIterator::SKIP_DOTS
        );

        $filterIterator = new RecursiveCallbackFilterIterator(
            $directoryIterator,
            function ($current) use ($root, $skip) {

                /*
                |--------------------------------------------------------------------------
                | SYMLINK SKIP
                |--------------------------------------------------------------------------
                */

                if ($current->isLink()) {
                    return false;
                }

                $currentPath = $current->getPathname();

                $relativePath = str_replace(
                    '\\',
                    '/',
                    substr(
                        $currentPath,
                        strlen($root) + 1
                    )
                );

                /*
                |--------------------------------------------------------------------------
                | SKIP DIRECTORIES / FILES
                |--------------------------------------------------------------------------
                */

                foreach ($skip as $skipPath) {

                    if (
                        $relativePath === $skipPath ||
                        Str::startsWith(
                            $relativePath,
                            $skipPath . '/'
                        )
                    ) {
                        return false;
                    }
                }

                return true;
            }
        );

        $files = new RecursiveIteratorIterator(
            $filterIterator,
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($files as $file) {

            try {

                /*
                |--------------------------------------------------------------------------
                | SKIP SYMLINK
                |--------------------------------------------------------------------------
                */

                if ($file->isLink()) {
                    continue;
                }

                $filePath = $file->getPathname();

                $relativePath = str_replace(
                    '\\',
                    '/',
                    substr(
                        $filePath,
                        strlen($root) + 1
                    )
                );

                /*
                |--------------------------------------------------------------------------
                | DIRECTORY
                |--------------------------------------------------------------------------
                */

                if ($file->isDir()) {

                    if (!$zip->addEmptyDir($relativePath)) {

                        $skippedFiles[] = [
                            'file' => $relativePath,
                            'error' => 'Could not add directory to ZIP',
                        ];
                    }

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | FILE
                |--------------------------------------------------------------------------
                */

                if (!is_readable($filePath)) {

                    $skippedFiles[] = [
                        'file' => $relativePath,
                        'error' => 'File is not readable',
                    ];

                    continue;
                }

                if (!$zip->addFile($filePath, $relativePath)) {

                    $skippedFiles[] = [
                        'file' => $relativePath,
                        'error' => 'Could not add file to ZIP',
                    ];
                }

            } catch (\Throwable $e) {

                $skippedFiles[] = [
                    'file' => $relativePath ?? 'unknown',
                    'error' => $e->getMessage(),
                ];
            }
        }

    } catch (\Throwable $e) {

        $zip->close();

        if (file_exists($tempPath)) {
            @unlink($tempPath);
        }

        return response()->json([
            'status' => false,
            'message' => 'Backup scan failed.',
            'detail' => $e->getMessage(),
        ], 500);
    }

    /*
    |--------------------------------------------------------------------------
    | CLOSE ZIP
    |--------------------------------------------------------------------------
    */

    try {

        $closed = $zip->close();

    } catch (\Throwable $e) {

        if (file_exists($tempPath)) {
            @unlink($tempPath);
        }

        return response()->json([
            'status' => false,
            'message' => 'ZIP finalize nahi ho paya.',
            'detail' => $e->getMessage(),
            'temp_path' => $tempPath,
        ], 500);
    }

    if (!$closed) {

        if (file_exists($tempPath)) {
            @unlink($tempPath);
        }

        return response()->json([
            'status' => false,
            'message' => 'ZIP close/finalize failed.',
        ], 500);
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFY TEMP ZIP
    |--------------------------------------------------------------------------
    */

    if (
        !file_exists($tempPath) ||
        filesize($tempPath) <= 0
    ) {

        if (file_exists($tempPath)) {
            @unlink($tempPath);
        }

        return response()->json([
            'status' => false,
            'message' => 'ZIP file create hua lekin valid file nahi mili.',
        ], 500);
    }

    /*
    |--------------------------------------------------------------------------
    | MOVE TEMP ZIP TO BACKUP DIRECTORY
    |--------------------------------------------------------------------------
    */

    if (file_exists($finalPath)) {
        @unlink($finalPath);
    }

    if (!@rename($tempPath, $finalPath)) {

        if (!@copy($tempPath, $finalPath)) {

            @unlink($tempPath);

            return response()->json([
                'status' => false,
                'message' => 'Temporary ZIP ko backup folder mein move nahi kar paaye.',
                'temp_path' => $tempPath,
                'final_path' => $finalPath,
            ], 500);
        }

        @unlink($tempPath);
    }

    /*
    |--------------------------------------------------------------------------
    | FINAL VERIFY
    |--------------------------------------------------------------------------
    */

    if (
        !file_exists($finalPath) ||
        filesize($finalPath) <= 0
    ) {

        return response()->json([
            'status' => false,
            'message' => 'Final backup ZIP verify nahi ho paya.',
        ], 500);
    }

    return response()->json([
        'status' => true,
        'message' => 'Backup created successfully',
        'file' => $fileName,
        'size' => $this->formatBytes(filesize($finalPath)),
        'skipped' => $skippedFiles,
    ]);
}

    /*
    ==================================================
    LIST BACKUPS
    ==================================================
    */
    public function listBackups()
    {
        $files = collect(File::files($this->backupPath()))
            ->filter(fn($f) => strtolower($f->getExtension()) === 'zip')
            ->map(fn($f) => [
                'name'    => $f->getFilename(),
                'size'    => $this->formatBytes($f->getSize()),
                'created' => Carbon::createFromTimestamp($f->getMTime())->format('d M Y, h:i A'),
            ])
            ->sortByDesc('created')
            ->values();

        return response()->json(['status' => true, 'backups' => $files]);
    }

    public function downloadBackup($file)
    {
        $file = basename($file); // path traversal se bachne ke liye
        $path = $this->backupPath() . DIRECTORY_SEPARATOR . $file;

        if (!is_file($path)) {
            abort(404, 'Backup not found');
        }

        return response()->download($path);
    }

    public function deleteBackup($file)
    {
        $file = basename($file);
        $path = $this->backupPath() . DIRECTORY_SEPARATOR . $file;

        if (is_file($path)) {
            unlink($path);
        }

        return response()->json(['status' => true]);
    }

    protected function formatBytes($bytes)
    {
        if ($bytes >= 1073741824) return number_format($bytes / 1073741824, 2) . ' GB';
        if ($bytes >= 1048576)    return number_format($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024)       return number_format($bytes / 1024, 2) . ' KB';
        return $bytes . ' B';
    }
}