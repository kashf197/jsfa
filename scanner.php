<?php
/**
 * Safe PHP Malware Scanner
 * Scans a directory recursively for suspicious PHP code patterns.
 */

$scan_dir = __DIR__; // Change to the directory you want to scan
$suspicious_patterns = [
    '/eval\s*\(/i',
    '/base64_decode\s*\(/i',
    '/gzinflate\s*\(/i',
    '/shell_exec\s*\(/i',
    '/exec\s*\(/i',
    '/system\s*\(/i',
    '/passthru\s*\(/i',
    '/preg_replace\s*\(.*\/e.*\)/i', // deprecated /e usage
    '/file_get_contents\s*\(.*http.*\)/i', // remote file inclusion
    '/curl_exec\s*\(/i',
];

$results = [];

function scan_directory($dir, $patterns, &$results) {
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        $path = $dir . DIRECTORY_SEPARATOR . $file;
        if (is_dir($path)) {
            scan_directory($path, $patterns, $results);
        } elseif (is_file($path) && strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'php') {
            $contents = file_get_contents($path);
            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $contents)) {
                    $results[] = $path;
                    break;
                }
            }
        }
    }
}

scan_directory($scan_dir, $suspicious_patterns, $results);

if (count($results) > 0) {
    echo "<h2>Suspicious PHP files found:</h2><ul>";
    foreach ($results as $file) {
        echo "<li>" . htmlspecialchars($file) . "</li>";
    }
    echo "</ul>";
} else {
    echo "<h2>No suspicious PHP files detected!</h2>";
}
?>
