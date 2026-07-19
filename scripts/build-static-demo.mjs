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
function bsb_calculator_config() { global $static_config; return $static_config; }
function home_url($path = '/') { return 'https://fahdan.com' . $path; }
function get_theme_mod($name, $default = '') {
    $values = [
        'bsb_whatsapp' => '+97317343582',
        'bsb_phone' => '+971 3360 2509',
        'bsb_email' => 'info@fahdan.com',
    ];
    return $values[$name] ?? $default;
}
function bsb_icon($name) {
    return '<svg class="cc-inline-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
}
function bsb_breadcrumbs() {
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
    <meta name="theme-color" content="#7c3aed">
    <meta property="og:title" content="Bahrain Company Formation Cost Calculator">
    <meta property="og:description" content="Estimate Bahrain company setup and annual renewal costs through an eight-step guided calculator.">
    <meta property="og:type" content="website">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=JetBrains+Mono:wght@500;700&display=swap">
    <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="./css/cost-calculator.css">
</head>
<body>
<header class="site-header scrolled" id="site-header">
    <div class="header-inner">
        <a class="site-logo" href="https://fahdan.com/" aria-label="FAHDAN home"><span class="logo-icon">F</span><span class="logo-text">FAHDAN <span>Business Solutions</span></span></a>
        <nav class="main-nav" aria-label="Primary"><a href="https://fahdan.com/">Home</a><a href="https://fahdan.com/company-formation/bahrain/">Company Formation</a><a href="https://fahdan.com/services/">Services</a><a href="https://fahdan.com/contact/">Contact</a></nav>
        <div class="header-cta"><a class="nav-cta" href="https://fahdan.com/contact/">Speak to an advisor</a></div>
    </div>
</header>
<main id="main">
<?php }
function get_footer() { global $static_config; ?>
</main>
<footer class="site-footer"><div class="container footer-bottom"><p>FAHDAN Business Solutions · Bahrain company formation, licensing and compliance.</p><p><a href="https://fahdan.com/privacy-policy/">Privacy</a> · <a href="https://fahdan.com/contact/">Contact</a></p></div></footer>
<script>
window.bsbCalculatorData = <?php echo json_encode([
    'ajaxUrl' => '',
    'nonce' => '',
    'config' => $static_config,
    'visualUrl' => './js/cost-calculator-3d.js',
    'pdfLibraryUrl' => 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js',
    'contactUrl' => 'https://fahdan.com/contact/',
    'privacyUrl' => 'https://fahdan.com/privacy-policy/',
    'whatsapp' => '97317343582',
    'phone' => '+971 3360 2509',
    'email' => 'info@fahdan.com',
    'quoteUnavailableMessage' => 'This GitHub Pages demo does not transmit personal details. Request an official quotation on fahdan.com.',
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
window.bsbCalculatorData.visualUrl = new URL('./js/cost-calculator-3d.js', window.location.href).href;
</script>
<script src="./js/main.js"></script>
<script src="./js/cost-calculator-engine.js"></script>
<script src="./js/cost-calculator.js"></script>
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
if (!html.includes('data-step="7"') || !html.includes('window.bsbCalculatorData')) {
  throw new Error('Static render is missing the eight-step calculator contract.');
}

await writeFile(path.join(root, 'index.html'), html, 'utf8');
const bytes = (await readFile(path.join(root, 'index.html'))).byteLength;
php.exit(0);
console.log(`Rendered index.html (${bytes} bytes)`);
