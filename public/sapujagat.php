<?php
/**
 * SIBOOK V3 - SAPU JAGAT DEPLOYMENT SCRIPT
 * Digunakan untuk pembersihan cache, sinkronisasi storage, dan optimasi di Hostinger.
 */

// SECURITY TOKEN (Akses: domain.com/sapujagat.php?token=sibook330)
$secretToken = 'sibook330';

if (!isset($_GET['token']) || $_GET['token'] !== $secretToken) {
    header('HTTP/1.1 403 Forbidden');
    die('<div style="font-family:monospace; padding:50px; text-align:center;"><h2>Akses Ditolak.</h2><p>Gunakan token keamanan yang valid.</p></div>');
}

// Load Laravel
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

$reports = [];

function executeTask($command, $title) {
    global $reports;
    try {
        $exitCode = Artisan::call($command);
        $output = Artisan::output();
        $reports[] = [
            'title' => $title,
            'success' => $exitCode === 0,
            'output' => $output ?: 'Success (No Output)'
        ];
    } catch (\Exception $e) {
        $reports[] = [
            'title' => $title,
            'success' => false,
            'output' => $e->getMessage()
        ];
    }
}

// --- EXECUTION STEPS ---

// 1. Storage Link Check — deteksi broken symlink + fallback direktori fisik untuk Hostinger
$storagePath    = public_path('storage');
$storageTarget  = storage_path('app/public');
$isBroken       = is_link($storagePath) && !is_dir(readlink($storagePath));
$isMissing      = !file_exists($storagePath) && !is_link($storagePath);
$forcePhysical  = isset($_GET['force_physical']) && $_GET['force_physical'] == '1';

if ($isMissing || $isBroken || $forcePhysical) {
    if (is_link($storagePath) || file_exists($storagePath)) {
        if (PHP_OS_FAMILY === 'Windows') {
            @rmdir($storagePath); // Windows junction deletion
        } else {
            @unlink($storagePath); // Linux symlink deletion
        }
    }

    if (!$forcePhysical) {
        // Coba buat symlink dulu jika tidak dipaksa physical
        executeTask('storage:link', 'Storage Symlink Creation');
    }

    // Verifikasi apakah symlink berhasil dan bisa diakses
    $symlinkWorked = is_link($storagePath) && is_dir(readlink($storagePath));

    if (!$symlinkWorked) {
        // FALLBACK untuk hosting yang tidak support symlink (Hostinger shared)
        // Buat public/storage sebagai direktori fisik, salin semua file yang ada
        @mkdir($storagePath, 0755, true);

        $copiedCount = 0;
        $failedCount = 0;
        $subDirs = ['perizinan', 'presensiManual', 'presensi_faces'];

        foreach ($subDirs as $dir) {
            $src  = $storageTarget . '/' . $dir;
            $dest = $storagePath . '/' . $dir;
            if (!is_dir($src)) continue;
            @mkdir($dest, 0755, true);
            foreach (glob($src . '/*') as $file) {
                $destFile = $dest . '/' . basename($file);
                if (!file_exists($destFile)) {
                    copy($file, $destFile) ? $copiedCount++ : $failedCount++;
                }
            }
        }

        $reports[] = [
            'title'   => 'Storage Fallback (Direktori Fisik)',
            'success' => $failedCount === 0,
            'output'  => "Symlink tidak didukung hosting.\n"
                       . "Fallback: public/storage dibuat sebagai real directory.\n"
                       . "File disalin: {$copiedCount} OK, {$failedCount} GAGAL.\n"
                       . "⚠️ Upload baru akan tersimpan di storage/app/public — jalankan ulang script ini\n"
                       . "   setiap kali ada upload baru agar terkopi ke public/storage.",
        ];
    }
} else {
    // Symlink sudah valid — tampilkan diagnostik
    $targetPath = is_link($storagePath) ? readlink($storagePath) : 'Real Directory';
    $appUrl     = env('APP_URL');
    $testUrl    = $appUrl . '/storage/.gitignore';

    // Hitung jumlah file tersimpan
    $totalFiles = 0;
    foreach (['perizinan', 'presensiManual', 'presensi_faces'] as $dir) {
        $totalFiles += count(glob($storageTarget . '/' . $dir . '/*') ?: []);
    }

    $reports[] = [
        'title'   => 'Storage Symlink',
        'success' => true,
        'output'  => "Status    : OK — Symlink valid\n"
                   . "Target    : {$targetPath}\n"
                   . "Public URL: {$appUrl}/storage/\n"
                   . "Total File: {$totalFiles} file tersimpan di storage/app/public/",
    ];
}

// 2. Fix File Permissions — SOLUSI 403 FORBIDDEN
// PHP di Hostinger sering menulis file dengan umask 600 (owner-only read).
// Web server butuh 644 untuk file dan 755 untuk direktori.
$permDirs = [
    storage_path('app/public'),
    public_path('storage'),
];

$changedFiles = 0;
$changedDirs  = 0;
$permErrors   = 0;

foreach ($permDirs as $baseDir) {
    if (!is_dir($baseDir)) continue;

    // Rekursif menggunakan RecursiveIteratorIterator
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($baseDir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    // Fix permission direktori induk terlebih dahulu
    if (!@chmod($baseDir, 0755)) $permErrors++;
    else $changedDirs++;

    foreach ($iterator as $item) {
        if ($item->isDir()) {
            @chmod($item->getPathname(), 0755) ? $changedDirs++ : $permErrors++;
        } else {
            @chmod($item->getPathname(), 0644) ? $changedFiles++ : $permErrors++;
        }
    }
}

$reports[] = [
    'title'   => 'Fix File Permissions (403 Forbidden Fix)',
    'success' => $permErrors === 0,
    'output'  => "File diubah ke 644 : {$changedFiles} file\n"
               . "Folder diubah ke 755: {$changedDirs} folder\n"
               . "Gagal diubah        : {$permErrors} item\n"
               . ($permErrors > 0
                    ? '⚠️ Ada item yang gagal diubah — cek permission folder melalui Hostinger File Manager.'
                    : '✅ Semua file dan folder kini dapat diakses oleh web server.'),
];

// 3. Comprehensive cache clear
executeTask('optimize:clear', 'Artisan Optimize Clear');

// 4. Performance Caching
executeTask('config:cache', 'Configuration Caching');
executeTask('route:cache', 'Route Caching');
executeTask('view:cache', 'View (Blade) Caching');

// 5. Database Migration
executeTask('migrate --force', 'Database Migration Force');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sapujagat Deployment | SiBook V3</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #2C1F14;
            --cream: #FDF8F0;
            --terra: #D35B3D;
            --sage: #A8B5A2;
        }
        body {
            background: var(--cream);
            color: var(--ink);
            font-family: 'Outfit', sans-serif;
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }
        .container {
            max-width: 800px;
            width: 100%;
        }
        .header {
            text-align: center;
            margin-bottom: 50px;
        }
        h1 {
            font-family: 'Instrument Serif', serif;
            font-size: 4rem;
            font-style: italic;
            margin: 0;
        }
        h1 span { font-style: normal; color: var(--terra); }
        .grid {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .card {
            background: white;
            border: 3px solid var(--ink);
            box-shadow: 8px 8px 0 var(--ink);
            padding: 25px;
            transition: all 0.2s;
        }
        .card:hover { transform: translate(-2px, -2px); box-shadow: 10px 10px 0 var(--ink); }
        .status-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .badge {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            padding: 4px 10px;
            border: 2px solid var(--ink);
            background: var(--sage);
        }
        .badge.error { background: var(--terra); color: white; }
        .card-title {
            font-family: 'Instrument Serif', serif;
            font-size: 1.8rem;
            font-weight: bold;
            font-style: italic;
        }
        pre {
            background: var(--ink);
            color: #C0C0C0;
            padding: 15px;
            font-family: 'monospace';
            font-size: 11px;
            overflow-x: auto;
            border: 2px solid var(--ink);
            margin: 0;
        }
        footer {
            margin-top: 60px;
            text-align: center;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3em;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Sapu<span>jagat</span></h1>
            <p style="font-weight:bold; color:var(--terra); opacity:0.7;">V3.3.0 DEPLOYMENT SYSTEM</p>
        </div>

        <div class="grid">
            <?php foreach ($reports as $r): ?>
            <div class="card">
                <div class="status-header">
                    <span class="card-title"><?php echo $r['title']; ?></span>
                    <span class="badge <?php echo $r['success'] ? '' : 'error'; ?>">
                        <?php echo $r['success'] ? 'OK' : 'FAILED'; ?>
                    </span>
                </div>
                <pre><?php echo trim($r['output']); ?></pre>
            </div>
            <?php endforeach; ?>
        </div>

        <footer>
            &copy; 2026 Admin Panel SIBOOK V3.
        </footer>
    </div>
</body>
</html>
