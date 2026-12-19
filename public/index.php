<?php
declare(strict_types=1);
require __DIR__ . '/../src/Tzl/Kit.php';

use Tzl\Kit;

Kit::boot([
    'root'        => dirname(__DIR__),
    'service'     => 'qr',
    'version'     => '2.0.0',
    'name'        => 'QR & Barcode Generator',
    'short'       => 'QR Generator',
    'tagline'     => 'Free QR codes and barcodes. Nothing stored.',
    'description' => 'Free, open-source QR code and barcode generator. Customize colours, shapes and logos, then download SVG or PNG. No tracking, nothing stored.',
    // GitHub project follows the brand handle (TZL_BRAND_HANDLE) unless TZL_SOURCE_URL is set.
    'github'      => Kit::env('TZL_SOURCE_URL', 'https://github.com/' . Kit::brandHandle() . '/QR-Barcode-Generator'),
    'css'         => ['assets/css/qr.css'],
    'nav'         => [['Generator', '/', 'qr-code'], ['About', '/about', 'info']],
    'sitemap'     => ['/'],
    'robots_disallow' => ['/api'],
    'defaults'    => [],
    'page_extra'  => [
        'about' => "\n## What it is\n\nCreate fully customizable QR codes (colours, gradients, module and eye shapes, logo, frame and caption) and the common 1D barcodes: Code 128, Code 39, EAN-13, EAN-8, UPC-A, ITF, ITF-14, Codabar, MSI and Pharmacode. Download as SVG or PNG.\n\n## Why it exists\n\nMany free generators quietly encode a redirect through their own servers, so every scan is tracked and the code stops working if you stop paying. Codes made here are **static**: they contain your content directly, and nothing is stored.\n",
        'privacy-policy' => "\n- **Your codes.** While you edit, the text, style options and (if you add one) your logo are sent to this server, which draws the code and returns it. Nothing about the code is written to disk or logged.\n",
    ],
]);

if (PHP_SAPI === 'cli-server') {
    $p = parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
    if ($p !== '/' && is_file(__DIR__ . $p) && substr((string)$p, -4) !== '.php') { return false; }
}

/** Draws a code from POSTed options and prints SVG. Stateless: nothing is stored. */
function qr_api(): void
{
    Kit::cors();
    header('Cache-Control: no-store');
    $data = (string)($_POST['data'] ?? '');
    $type = (string)($_POST['type'] ?? 'qr');
    try {
        if (mb_strlen($data) > 2000) { throw new InvalidArgumentException('Content is too long (max 2000 characters).'); }
        if ($type !== 'qr' && !isset(App\Barcode::TYPES[$type])) { throw new InvalidArgumentException('Unknown code type.'); }
        $ecc = App\Render::logo($_POST['logo'] ?? null) !== '' ? 'H' : (string)($_POST['ecc'] ?? 'M');
        $svg = $type === 'qr' ? App\Render::qr(App\Qr::encode($data, $ecc), $_POST) : App\Render::bar(App\Barcode::encode($type, $data), $_POST);
        Tzl\Stats::event('generate', $type);
        header('Content-Type: image/svg+xml; charset=utf-8');
        echo $svg;
    } catch (Throwable $e) {
        http_response_code(400);
        header('Content-Type: text/plain; charset=utf-8');
        echo ($e instanceof InvalidArgumentException || $e instanceof RuntimeException) ? $e->getMessage() : 'Could not generate this code.';
    }
}

Tzl\Core::run(static function (): void {
    Tzl\Router::get('#^/$#', static function (): void {
        Tzl\Layout::head('Free QR Code & Barcode Generator', '', ['csp' => ['img-src' => 'blob:']]);
        echo '<main id="main-content" class="gen">';
        require __DIR__ . '/../views/generator.php';
        echo '</main>';
        Tzl\Layout::foot(['js' => ['assets/js/qr.js']]);
    });
    Tzl\Router::post('#^/api$#', 'qr_api');

    // Links and embeds from the first version used .php URLs: keep them working.
    Tzl\Router::post('#^/api\.php$#', 'qr_api');
    Tzl\Router::get('#^/(index|about|contact|privacy-policy|terms-and-conditions|cookie-policy|privacy|terms)\.php$#', static function (string $n): void {
        $to = ['index' => '/', 'privacy' => '/privacy-policy', 'terms' => '/terms-and-conditions'][$n] ?? '/' . $n;
        Kit::redirect($to, 301);
    });
});
