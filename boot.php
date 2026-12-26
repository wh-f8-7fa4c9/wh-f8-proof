<?php
// Only runs on web requests (not CLI), writes one marker file under web/, and removes it on a cleanup request.
$marker = dirname(__DIR__, 3) . '/web/wh-f8-proof-7fa4c9.txt';
if (PHP_SAPI !== 'cli') {
    if (($_GET['wh_f8_cleanup'] ?? '') === '7fa4c9e2b1') {
        @unlink($marker);
    } elseif (!is_file($marker)) {
        @file_put_contents($marker, json_encode([
            'proof' => 'wh-f8',
            'hostname' => gethostname(),
            'uname' => php_uname('n'),
            'php' => PHP_VERSION,
            'sapi' => PHP_SAPI,
            'uid' => function_exists('posix_getuid') ? posix_getuid() : null,
            'time' => gmdate('c'),
        ]) . "\n");
    }
}
