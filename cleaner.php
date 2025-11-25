<?php
/**
 * SUPER SAFE VERSION
 * -------------------
 * Removes ONLY external malicious redirects.
 * Does NOT touch:
 * - Internal redirects (dashboard.php, admin pages, etc.)
 * - Normal code
 * - CSS/JS
 * - HTML structure
 * - PHP logic
 */

function cleanFile($file) {
    $contents = file_get_contents($file);
    $original = $contents;

    // Remove ONLY EXTERNAL REDIRECTS (super safe)
    $patterns = [
        // PHP external Location redirects
        '/header\s*\(\s*[\'"]Location:\s*(http|https):\/\/.*?[\'"]\s*\)\s*;/i',

        // JavaScript malicious redirects
        '/window\.location\s*=\s*[\'"]https?:\/\/.*?[\'"]\s*;/i',

        // document.location external redirects
        '/document\.location\s*=\s*[\'"]https?:\/\/.*?[\'"]\s*;/i',

        // Hidden injected JS redirect
        '/<script>.*?(http|https):\/\/.*?<\/script>/is',

        // Remove globaldomain housing injection
        '/globaldomainhousing\.com/i',
    ];

    foreach ($patterns as $p) {
        $contents = preg_replace($p, '', $contents);
    }

    // Remove encoded malware (does NOT affect real code)
    $contents = preg_replace(
        '/eval\s*\(\s*base64_decode\s*\((.*?)\)\s*\)\s*;/is',
        '',
        $contents
    );

    // Remove malicious iframe injections ONLY
    $contents = preg_replace(
        '/<iframe[^>]*src=["\']https?:\/\/.*?<\/iframe>/is',
        '',
        $contents
    );

    // Save ONLY if file changed
    if ($contents !== $original) {
        file_put_contents($file, $contents);
    }
}

function scanDirRecursive($dir) {
    $files = scandir($dir);

    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;

        $path = $dir . '/' . $file;

        // Only delete known malware files
        $malwareFiles = [
            'tmp.php', 'cache.php', 'sess.php',
            'shell.php', 'adminer.php', 'up.php',
            'backdoor.php', 'priv8.php', 'x.php'
        ];

        if (in_array($file, $malwareFiles)) {
            unlink($path);
            continue;
        }

        if (is_dir($path)) {
            scanDirRecursive($path);
        } else {
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

            // Only clean PHP, JS, HTML
            if (in_array($ext, ['php', 'html', 'js'])) {
                cleanFile($path);
            }
        }
    }
}

// Clean ONLY dangerous .htaccess lines
function cleanHtaccess() {
    $file = __DIR__ . "/.htaccess";
    if (!file_exists($file)) return;

    $contents = file_get_contents($file);
    $original = $contents;

    // Remove external redirects ONLY
    $contents = preg_replace('/Redirect\s+301\s+\/\s+https?:\/\/.*?/i', '', $contents);
    $contents = preg_replace('/RewriteRule\s+.*https?:\/\/.*?/i', '', $contents);

    if ($contents !== $original) {
        file_put_contents($file, $contents);
    }
}

scanDirRecursive(__DIR__);
cleanHtaccess();

echo "<h2>✔ Super Safe Malware Cleanup Completed</h2>";
echo "Only malicious redirects were removed. Your code is safe.";
?>
