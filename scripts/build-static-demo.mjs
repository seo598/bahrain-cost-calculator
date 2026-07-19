import { readFile, writeFile } from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { PHP } from '@php-wasm/universal';
import { loadNodeRuntime } from '@php-wasm/node';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const templatePath = '/internal/page-cost-calculator.php';
const configPath = '/internal/config/cost-calculator.json';

const php = new PHP(await loadNodeRuntime('8.3', {
  emscriptenOptions: {
    processId: 1,
    nativeInternalDirPath: root,
  },
}));
const bootstrap = String.raw`<?php
$static_config = json_decode(file_get_contents('${configPath}'), true);

function esc_html($value) { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function esc_attr($value) { return esc_html($value); }
function esc_url($value) { return esc_attr($value); }
function checked($current, $expected) { if ((string) $current === (string) $expected) echo 'checked'; }
function wp_json_encode($value, $flags = 0) { return json_encode($value, $flags); }
function fahdan_calculator_config() { global $static_config; return $static_config; }
function home_url($path = '/') { return 'https://fahdan.com' . $path; }
function get_theme_mod($name, $default = '') {
    $values = [
        'fahdan_whatsapp' => '+97317343582',
        'fahdan_phone' => '+971 3360 2509',
        'fahdan_email' => 'info@fahdan.com',
    ];
    return $values[$name] ?? $default;
}
function fahdan_calculator_icon($name) {
    return '<svg class="cc-inline-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
}
function fahdan_calculator_breadcrumbs() {
    echo '<nav class="breadcrumb" aria-label="Breadcrumb"><a href="https://fahdan.com/">Home</a><span>/</span><span>Cost Calculator</span></nav>';
}
function get_header() { ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Bahrain Company Formation Cost Calculator | FAHDAN</title>
    <meta name="description" content="Build a live, itemised Bahrain company formation estimate in BHD or USD, including government fees, office, visas, services and renewal costs.">
    <meta name="theme-color" content="#00a29b">
    <meta property="og:title" content="Bahrain Company Formation Cost Calculator">
    <meta property="og:description" content="Estimate Bahrain company setup and annual renewal costs through an eight-step guided calculator.">
    <meta property="og:type" content="website">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="./style.css?v=3.1.0">
    <link rel="stylesheet" href="./css/cost-calculator.css?v=3.1.0">
    <link rel="stylesheet" href="./css/cost-calculator-premium.css?v=3.1.0">
</head>
<body>
<header class="site-header scrolled" id="site-header">
    <div class="header-inner">
        <a class="site-logo" href="https://fahdan.com/" aria-label="FAHDAN home"><img src="./img/fahdan-logo.png" width="176" height="48" alt="FAHDAN Business Solutions"></a>
        <nav class="main-nav" aria-label="Primary"><a href="https://fahdan.com/">Home</a><a href="https://fahdan.com/about-us">About Us</a><a href="https://fahdan.com/company-formation-in-bahrain">Company Formation</a><a href="https://fahdan.com/tools-and-calculators">Tools &amp; Calculators</a><a href="https://fahdan.com/contact">Contact Us</a></nav>
        <div class="header-cta"><a class="nav-cta" href="https://fahdan.com/contact/">Speak to an advisor</a></div>
    </div>
</header>
<main id="main">
<?php }
function get_footer() { global $static_config; ?>
</main>
<footer class="site-footer"><div class="container footer-bottom"><p>FAHDAN Business Solutions &middot; Bahrain company formation, licensing and compliance.</p><p><a href="https://fahdan.com/privacy-policy/">Privacy</a> &middot; <a href="https://fahdan.com/contact/">Contact</a></p></div></footer>
<script>
window.fahdanCalculatorData = <?php echo json_encode([
    'ajaxUrl' => '',
    'nonce' => '',
    'config' => $static_config,
    'visualUrl' => './js/cost-calculator-3d.js?v=3.1.0',
    'pdfLibraryUrl' => 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js',
    'contactUrl' => 'https://fahdan.com/contact/',
    'privacyUrl' => 'https://fahdan.com/privacy-policy/',
    'whatsapp' => '97317343582',
    'phone' => '+971 3360 2509',
    'email' => 'info@fahdan.com',
    'quoteUnavailableMessage' => 'This GitHub Pages demo does not transmit personal details. Request an official quotation on fahdan.com.',
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
window.fahdanCalculatorData.visualUrl = new URL('./js/cost-calculator-3d.js?v=3.1.0', window.location.href).href;
</script>
<script src="./js/site-shell.js?v=3.1.0"></script>
<script src="./js/cost-calculator-engine.js?v=3.1.0"></script>
<script src="./js/cost-calculator.js?v=3.1.0"></script>
</body>
</html>
<?php }

include '${templatePath}';
`;

const result = await php.runStream({ code: bootstrap });
const stderr = await result.stderrText;
if (stderr.trim()) {
  throw new Error(stderr);
}

let html = await result.stdoutText;
html = html.replaceAll('\r\n', '\n');
html = html.replace(/[ \t]+$/gm, '');
if (!html.includes('data-step="7"') || !html.includes('window.fahdanCalculatorData')) {
  throw new Error('Static render is missing the eight-step calculator contract.');
}

await writeFile(path.join(root, 'index.html'), html, 'utf8');
const bytes = (await readFile(path.join(root, 'index.html'))).byteLength;
php.exit(0);
console.log(`Rendered index.html (${bytes} bytes)`);
