<?php
/**
 * Focused WordPress integration for the FAHDAN cost calculator.
 *
 * Copy this file into the active FAHDAN theme and require it from functions.php.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('FAHDAN_CALCULATOR_VERSION')) {
    define('FAHDAN_CALCULATOR_VERSION', '3.0.1');
}
if (!defined('FAHDAN_CALCULATOR_DIR')) {
    define('FAHDAN_CALCULATOR_DIR', get_stylesheet_directory());
}
if (!defined('FAHDAN_CALCULATOR_URI')) {
    define('FAHDAN_CALCULATOR_URI', get_stylesheet_directory_uri());
}

require_once FAHDAN_CALCULATOR_DIR . '/inc/cost-calculator.php';

/** Load calculator assets only on its page template or canonical slug. */
function fahdan_calculator_enqueue_assets() {
    if (!is_page_template('page-cost-calculator.php') && !is_page('cost-calculator')) {
        return;
    }

    wp_enqueue_style(
        'fahdan-cost-calculator',
        FAHDAN_CALCULATOR_URI . '/css/cost-calculator.css',
        [],
        FAHDAN_CALCULATOR_VERSION
    );
    wp_enqueue_style(
        'fahdan-cost-calculator-premium',
        FAHDAN_CALCULATOR_URI . '/css/cost-calculator-premium.css',
        ['fahdan-cost-calculator'],
        FAHDAN_CALCULATOR_VERSION
    );
    wp_enqueue_script(
        'fahdan-cost-calculator-engine',
        FAHDAN_CALCULATOR_URI . '/js/cost-calculator-engine.js',
        [],
        FAHDAN_CALCULATOR_VERSION,
        true
    );
    wp_enqueue_script(
        'fahdan-cost-calculator',
        FAHDAN_CALCULATOR_URI . '/js/cost-calculator.js',
        ['fahdan-cost-calculator-engine'],
        FAHDAN_CALCULATOR_VERSION,
        true
    );

    wp_localize_script('fahdan-cost-calculator', 'fahdanCalculatorData', [
        'ajaxUrl'                => admin_url('admin-ajax.php'),
        'nonce'                  => wp_create_nonce('fahdan_calculator_nonce'),
        'config'                 => fahdan_calculator_config(),
        'visualUrl'              => FAHDAN_CALCULATOR_URI . '/js/cost-calculator-3d.js?ver=' . rawurlencode(FAHDAN_CALCULATOR_VERSION),
        'pdfLibraryUrl'          => 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js',
        'contactUrl'             => home_url('/contact/'),
        'privacyUrl'             => home_url('/privacy-policy/'),
        'whatsapp'               => preg_replace('/\D+/', '', get_theme_mod('fahdan_whatsapp', '+97317343582')),
        'phone'                  => get_theme_mod('fahdan_phone', '+971 3360 2509'),
        'email'                  => sanitize_email(get_theme_mod('fahdan_email', 'info@fahdan.com')),
        'quoteUnavailableMessage' => 'Quotation requests are temporarily unavailable. Please contact FAHDAN directly.',
    ]);
}
add_action('wp_enqueue_scripts', 'fahdan_calculator_enqueue_assets');

/** Render the small inline icons used by the page template. */
function fahdan_calculator_icon($name) {
    $paths = [
        'arrow-right'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>',
        'check'        => '<path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>',
        'chevron-down' => '<path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>',
        'building'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>',
        'document'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5A3.375 3.375 0 0 0 10.125 2.25H5.625A1.125 1.125 0 0 0 4.5 3.375v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9M8.25 15h7.5m-7.5 3H12"/>',
        'users'        => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128A9.38 9.38 0 0 0 17.625 19.5a9.34 9.34 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128A12.32 12.32 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766a6.375 6.375 0 0 1 11.963-3.179M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/>',
        'shield'       => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.96 11.96 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>',
        'phone'        => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25A2.25 2.25 0 0 0 21.75 19.5v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102A1.125 1.125 0 0 0 5.872 2.25H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/>',
        'mail'         => '<path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/>',
        'map-pin'      => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>',
        'whatsapp'     => '<path fill="currentColor" stroke="none" d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.08-2.55-1.28-4.22-2.28-5.9-5.18-.45-.78.45-.72 1.28-2.4.14-.3.07-.55-.04-.77-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51-1.71-.03-2.96 1.43-2.96 3.57 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49 1.88.81 2.62.88 3.56.74 1.14-.17 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35ZM12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.88 11.88 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.9C23.94 5.34 18.6 0 12.05 0Zm0 21.79a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.89-9.88 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.89 6.99c0 5.45-4.44 9.88-9.89 9.88Z"/>',
    ];

    if (!isset($paths[$name])) {
        return '';
    }

    return '<svg class="cc-inline-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">' . $paths[$name] . '</svg>';
}

/** Render a compact breadcrumb without depending on theme-specific helpers. */
function fahdan_calculator_breadcrumbs() {
    echo '<nav class="breadcrumb" aria-label="Breadcrumb"><a href="' . esc_url(home_url('/')) . '">Home</a><span>/</span><span>Cost Calculator</span></nav>';
}

/** Provide search and social metadata when the host SEO plugin does not override it. */
function fahdan_calculator_document_title($title) {
    return (is_page_template('page-cost-calculator.php') || is_page('cost-calculator'))
        ? 'Bahrain Company Formation Cost Calculator | FAHDAN'
        : $title;
}
add_filter('pre_get_document_title', 'fahdan_calculator_document_title');
