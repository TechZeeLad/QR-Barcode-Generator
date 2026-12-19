<?php
/** First-run setup: creates the admin account and prints the generated password once. */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/../src/Tzl/Kit.php';
Tzl\Kit::boot(['root' => dirname(__DIR__), 'service' => 'qr', 'name' => 'QR & Barcode Generator']);
$pw = Tzl\Auth::ensureAdmin();
if ($pw !== null) {
    $a = Tzl\Auth::admin();
    fwrite(STDOUT, "\n== First run ==\n   Admin user    : " . ($a['username'] ?? 'admin') . "\n   Admin password: " . $pw . "\n   Change it after signing in at /admin\n\n");
}
