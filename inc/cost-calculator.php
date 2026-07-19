<?php
/**
 * FAHDAN cost calculator configuration, calculation, and quote submission.
 *
 * Pricing lives in config/cost-calculator.json. Both the browser calculator
 * and the server-side quote handler consume the same source of truth.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Load the centrally managed calculator configuration.
 *
 * @return array<string,mixed>
 */
function fahdan_calculator_config() {
    static $config = null;

    if (is_array($config)) {
        return $config;
    }

    $path = FAHDAN_CALCULATOR_DIR . '/config/cost-calculator.json';
    if (!is_readable($path)) {
        return [];
    }

    $decoded = json_decode((string) file_get_contents($path), true);
    $config  = is_array($decoded) ? $decoded : [];

    return apply_filters('fahdan_calculator_config', $config);
}

/**
 * Find a configured item by id.
 *
 * @param array<int,array<string,mixed>> $items
 * @param string                         $id
 * @return array<string,mixed>|null
 */
function fahdan_calculator_find_item($items, $id) {
    foreach ($items as $item) {
        if (isset($item['id']) && (string) $item['id'] === (string) $id) {
            return $item;
        }
    }

    return null;
}

/**
 * Normalize untrusted calculator selections to known values and boundaries.
 *
 * @param array<string,mixed> $selection
 * @param array<string,mixed>|null $config
 * @return array<string,mixed>
 */
function fahdan_calculator_normalize_selection($selection, $config = null) {
    $config   = is_array($config) ? $config : fahdan_calculator_config();
    $defaults = isset($config['defaults']) && is_array($config['defaults']) ? $config['defaults'] : [];
    $limits   = isset($config['limits']) && is_array($config['limits']) ? $config['limits'] : [];
    $value    = array_merge($defaults, is_array($selection) ? $selection : []);

    $company_ids = array_column($config['companyTypes'] ?? [], 'id');
    $office_ids  = array_column($config['offices'] ?? [], 'id');
    $package_ids = array_column($config['packages'] ?? [], 'id');
    $activity_ids = array_column($config['activities'] ?? [], 'id');

    if (!in_array($value['companyType'] ?? '', $company_ids, true)) {
        $value['companyType'] = $defaults['companyType'] ?? '';
    }
    if (!in_array($value['officeId'] ?? '', $office_ids, true)) {
        $value['officeId'] = $defaults['officeId'] ?? '';
    }
    if (!in_array($value['packageId'] ?? '', $package_ids, true)) {
        $value['packageId'] = $defaults['packageId'] ?? '';
    }

    foreach (['activities' => 'activityCount', 'shareholders' => 'shareholders', 'visas' => 'visas'] as $limit_key => $field) {
        $min = (int) ($limits[$limit_key]['min'] ?? 0);
        $max = (int) ($limits[$limit_key]['max'] ?? 100);
        $raw = isset($value[$field]) && is_numeric($value[$field]) ? (int) $value[$field] : (int) ($defaults[$field] ?? $min);
        $value[$field] = max($min, min($max, $raw));
    }

    $selected = isset($value['selectedActivities']) && is_array($value['selectedActivities']) ? $value['selectedActivities'] : [];
    $selected = array_filter($selected, 'is_scalar');
    $value['selectedActivities'] = array_values(array_unique(array_filter(array_map('sanitize_key', $selected), function ($id) use ($activity_ids) {
        return in_array($id, $activity_ids, true);
    })));

    $service_ids = array_column($config['services'] ?? [], 'id');
    $services    = isset($value['services']) && is_array($value['services']) ? $value['services'] : [];
    $normalized_services = [];
    foreach ($service_ids as $service_id) {
        $raw = $services[$service_id] ?? false;
        $normalized_services[$service_id] = true === $raw || 1 === $raw || '1' === $raw || 'yes' === $raw || 'true' === $raw;
    }
    $value['services'] = $normalized_services;

    $value['currency'] = 'USD' === ($value['currency'] ?? '') ? 'USD' : 'BHD';

    return $value;
}

/**
 * Calculate an estimate using the production rules captured from the live tool.
 *
 * @param array<string,mixed> $selection
 * @param array<string,mixed>|null $config
 * @return array<string,mixed>
 */
function fahdan_calculator_calculate($selection, $config = null) {
    $config = is_array($config) ? $config : fahdan_calculator_config();
    if (!$config) {
        return [];
    }

    $state   = fahdan_calculator_normalize_selection($selection, $config);
    $office  = fahdan_calculator_find_item($config['offices'], $state['officeId']);
    $package = fahdan_calculator_find_item($config['packages'], $state['packageId']);

    $included       = (int) $config['government']['includedActivities'];
    $additional     = max(0, (int) $state['activityCount'] - $included);
    $government_fee = (float) $config['government']['baseFee'] + ($additional * (float) $config['government']['additionalActivityFee']);
    $office_cost    = null !== ($office['annual'] ?? null) ? (float) $office['annual'] : ((float) ($office['monthly'] ?? 0) * 12);
    $professional   = (float) ($package['fee'] ?? 0);
    $shareholders   = (float) $state['shareholders'] * (float) $config['people']['shareholderRate'];
    $visas          = (float) $state['visas'] * (float) $config['people']['visaRate'];
    $vat_service    = fahdan_calculator_find_item($config['services'], 'vat');
    $vat            = !empty($state['services']['vat']) ? (float) ($vat_service['fee'] ?? 0) : 0;

    $total = $government_fee + $professional + $office_cost + $shareholders + $visas + $vat;
    $visa_renewal = (float) $state['visas'] * (float) $config['people']['visaRenewalRate'];
    $annual_renewal = (float) $config['renewal']['license'] + (float) $config['renewal']['bcci'] + $office_cost + $visa_renewal;

    $selected_services = [];
    $quoted_items      = [];
    foreach ($config['services'] as $service) {
        if (empty($state['services'][$service['id']])) {
            continue;
        }
        $selected_services[] = $service;
        if ('quoted_separately' === ($service['pricingMode'] ?? '')) {
            $quoted_items[] = $service;
        }
    }

    return [
        'selection'            => $state,
        'governmentFee'        => $government_fee,
        'professionalFee'      => $professional,
        'officeCost'           => $office_cost,
        'shareholderCost'      => $shareholders,
        'visaCost'             => $visas,
        'vatCost'              => $vat,
        'total'                => $total,
        'licenseRenewal'       => (float) $config['renewal']['license'],
        'bcciRenewal'          => (float) $config['renewal']['bcci'],
        'officeRenewal'        => $office_cost,
        'visaRenewal'          => $visa_renewal,
        'annualRenewal'        => $annual_renewal,
        'timeline'             => !empty($state['services']['bank']) ? $config['timeline']['withBank'] : $config['timeline']['standard'],
        'additionalActivities' => $additional,
        'office'               => $office,
        'package'              => $package,
        'selectedServices'     => $selected_services,
        'quotedItems'          => $quoted_items,
    ];
}

/**
 * Validate submitted state before calculating on the server.
 *
 * @param array<string,mixed> $selection
 * @param array<string,mixed>|null $config
 * @return array<string,string>
 */
function fahdan_calculator_validate_selection($selection, $config = null) {
    $config = is_array($config) ? $config : fahdan_calculator_config();
    $errors = [];

    if (!is_array($selection)) {
        return ['selection' => 'The calculator selections could not be read.'];
    }

    $lookups = [
        'companyType' => $config['companyTypes'] ?? [],
        'officeId'    => $config['offices'] ?? [],
        'packageId'   => $config['packages'] ?? [],
    ];
    foreach ($lookups as $field => $items) {
        $raw = $selection[$field] ?? '';
        if (!is_scalar($raw) || !fahdan_calculator_find_item($items, sanitize_key($raw))) {
            $errors[$field] = 'Please choose a valid option.';
        }
    }

    foreach (['activities' => 'activityCount', 'shareholders' => 'shareholders', 'visas' => 'visas'] as $limit_key => $field) {
        $raw = $selection[$field] ?? null;
        $min = (int) ($config['limits'][$limit_key]['min'] ?? 0);
        $max = (int) ($config['limits'][$limit_key]['max'] ?? 100);
        if (!is_numeric($raw) || (int) $raw < $min || (int) $raw > $max) {
            $errors[$field] = sprintf('Enter a number from %d to %d.', $min, $max);
        }
    }

    return $errors;
}

/**
 * Build a plain-text, server-calculated quote summary.
 *
 * @param array<string,mixed> $result
 * @param array<string,mixed> $config
 * @return string
 */
function fahdan_calculator_quote_summary($result, $config) {
    $state = $result['selection'];
    $type  = fahdan_calculator_find_item($config['companyTypes'], $state['companyType']);

    $activity_names = [];
    foreach ($state['selectedActivities'] as $activity_id) {
        $activity = fahdan_calculator_find_item($config['activities'], $activity_id);
        if ($activity) {
            $activity_names[] = $activity['name'];
        }
    }

    $service_names = array_map(function ($service) {
        return $service['name'];
    }, $result['selectedServices']);

    return implode("\n", [
        'FAHDAN BAHRAIN COMPANY FORMATION ESTIMATE',
        '',
        'Company structure: ' . ($type['name'] ?? $state['companyType']),
        'Activity count: ' . $state['activityCount'],
        'Selected activity categories: ' . ($activity_names ? implode(', ', $activity_names) : 'Not specified'),
        'Office: ' . ($result['office']['name'] ?? $state['officeId']),
        'Shareholders: ' . $state['shareholders'],
        'Employee visas: ' . $state['visas'],
        'Package: ' . ($result['package']['name'] ?? $state['packageId']),
        'Additional services: ' . ($service_names ? implode(', ', $service_names) : 'None selected'),
        '',
        'Government fees: BHD ' . number_format($result['governmentFee'], 0),
        'Professional fees: BHD ' . number_format($result['professionalFee'], 0),
        'Office cost: BHD ' . number_format($result['officeCost'], 0),
        'Shareholder cost: BHD ' . number_format($result['shareholderCost'], 0),
        'Visa cost: BHD ' . number_format($result['visaCost'], 0),
        'VAT registration: BHD ' . number_format($result['vatCost'], 0),
        'Estimated setup investment: BHD ' . number_format($result['total'], 0),
        'Estimated annual renewal: BHD ' . number_format($result['annualRenewal'], 0),
        'Estimated timeline: ' . $result['timeline'],
        'Quoted separately: ' . ($result['quotedItems'] ? implode(', ', array_column($result['quotedItems'], 'name')) : 'None'),
        '',
        'Indicative estimate only. Final costs remain subject to activity approval, documentation, office selection, visa eligibility, government fees, and written confirmation.',
    ]);
}

/**
 * Secure AJAX endpoint for official quotation requests.
 */
function fahdan_handle_calculator_quote() {
    check_ajax_referer('fahdan_calculator_nonce', 'nonce');

    if (!empty($_POST['company_website'])) {
        wp_send_json_error(['message' => 'The request could not be processed.'], 400);
    }

    $name    = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $email   = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $phone   = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $notes   = sanitize_textarea_field(wp_unslash($_POST['notes'] ?? ''));
    $country = sanitize_text_field(wp_unslash($_POST['nationality'] ?? ''));
    $start   = sanitize_text_field(wp_unslash($_POST['start_timeline'] ?? ''));
    $consent = '1' === (string) ($_POST['consent'] ?? '');

    $errors = [];
    if ('' === $name || strlen($name) > 120) {
        $errors['name'] = 'Enter your full name.';
    }
    if (!is_email($email)) {
        $errors['email'] = 'Enter a valid email address.';
    }
    $phone_digits = preg_replace('/\D+/', '', $phone);
    if ('+' !== substr($phone, 0, 1) || strlen($phone_digits) < 7 || strlen($phone_digits) > 15) {
        $errors['phone'] = 'Enter an international phone number including the country code.';
    }
    if (!$consent) {
        $errors['consent'] = 'Consent is required before we can contact you.';
    }
    if (strlen($notes) > 2000) {
        $errors['notes'] = 'Please keep notes under 2,000 characters.';
    }

    $raw_selection = json_decode(wp_unslash($_POST['selection'] ?? ''), true);
    $errors = array_merge($errors, fahdan_calculator_validate_selection($raw_selection));

    if ($errors) {
        wp_send_json_error([
            'message' => 'Please review the highlighted information.',
            'fields'  => $errors,
        ], 422);
    }

    $ip        = sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    $rate_key  = 'fahdan_calc_' . md5($ip);
    $attempts  = (int) get_transient($rate_key);
    if ($attempts >= 5) {
        wp_send_json_error(['message' => 'Too many requests. Please wait a few minutes and try again.'], 429);
    }
    set_transient($rate_key, $attempts + 1, 10 * MINUTE_IN_SECONDS);

    $config = fahdan_calculator_config();
    $result = fahdan_calculator_calculate($raw_selection, $config);
    $summary = fahdan_calculator_quote_summary($result, $config);
    $message = implode("\n", [
        'Name: ' . $name,
        'Email: ' . $email,
        'Phone: ' . $phone,
        'Nationality: ' . ($country ?: 'Not provided'),
        'Preferred start: ' . ($start ?: 'Not provided'),
        'Notes: ' . ($notes ?: 'None'),
        '',
        $summary,
    ]);

    $to      = get_theme_mod('fahdan_email', 'info@fahdan.com');
    $subject = sprintf('[Cost Calculator Quote] From %s', $name);
    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        sprintf('Reply-To: %s <%s>', $name, $email),
    ];

    if (wp_mail($to, $subject, $message, $headers)) {
        wp_send_json_success([
            'message' => 'Your quotation request has been sent. A FAHDAN advisor will review your selections.',
            'estimate' => [
                'total'         => $result['total'],
                'annualRenewal' => $result['annualRenewal'],
                'timeline'      => $result['timeline'],
            ],
        ]);
    }

    wp_send_json_error([
        'message' => 'We could not send the request. Please try again or contact FAHDAN directly.',
    ], 500);
}
add_action('wp_ajax_fahdan_calculator_quote', 'fahdan_handle_calculator_quote');
add_action('wp_ajax_nopriv_fahdan_calculator_quote', 'fahdan_handle_calculator_quote');
