<?php
/**
 * Business Setup Bahrain Theme Functions
 */

define('BSB_VERSION', '2.1.0');
define('BSB_DIR', get_template_directory());
define('BSB_URI', get_template_directory_uri());

require_once BSB_DIR . '/inc/cost-calculator.php';

function bsb_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 250,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('editor-styles');
    add_theme_support('responsive-embeds');
    add_theme_support('wp-block-styles');

    register_nav_menus([
        'primary'  => __('Primary Menu', 'bsb'),
        'footer-1' => __('Footer Services', 'bsb'),
        'footer-2' => __('Footer Company', 'bsb'),
        'footer-3' => __('Footer Resources', 'bsb'),
    ]);

    add_image_size('blog-card', 600, 400, true);
    add_image_size('hero-image', 1200, 800, true);
}
add_action('after_setup_theme', 'bsb_setup');

function bsb_enqueue_assets() {
    wp_enqueue_style('bsb-fonts', 'https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=JetBrains+Mono:wght@500;700&display=swap', [], null);
    wp_enqueue_style('bsb-style', get_stylesheet_uri(), ['bsb-fonts'], BSB_VERSION);

    wp_enqueue_script('bsb-main', BSB_URI . '/js/main.js', [], BSB_VERSION, true);

    wp_localize_script('bsb-main', 'bsbData', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('bsb_nonce'),
    ]);

    if (is_page_template('page-cost-calculator.php') || is_page('cost-calculator')) {
        wp_enqueue_style(
            'bsb-cost-calculator',
            BSB_URI . '/css/cost-calculator.css',
            ['bsb-style'],
            BSB_VERSION
        );
        wp_enqueue_script(
            'bsb-cost-calculator-engine',
            BSB_URI . '/js/cost-calculator-engine.js',
            [],
            BSB_VERSION,
            true
        );
        wp_enqueue_script(
            'bsb-cost-calculator',
            BSB_URI . '/js/cost-calculator.js',
            ['bsb-cost-calculator-engine'],
            BSB_VERSION,
            true
        );
        wp_localize_script('bsb-cost-calculator', 'bsbCalculatorData', [
            'ajaxUrl'       => admin_url('admin-ajax.php'),
            'nonce'         => wp_create_nonce('bsb_calculator_nonce'),
            'config'        => bsb_calculator_config(),
            'visualUrl'     => BSB_URI . '/js/cost-calculator-3d.js?ver=' . rawurlencode(BSB_VERSION),
            'pdfLibraryUrl' => 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js',
            'contactUrl'    => home_url('/contact/'),
            'privacyUrl'    => home_url('/privacy-policy/'),
            'whatsapp'      => preg_replace('/[^0-9]/', '', get_theme_mod('bsb_whatsapp', '+97317343582')),
            'phone'         => get_theme_mod('bsb_phone', '+971 3360 2509'),
            'email'         => get_theme_mod('bsb_email', 'info@fahdan.com'),
        ]);
    }
}
add_action('wp_enqueue_scripts', 'bsb_enqueue_assets');

function bsb_widgets_init() {
    register_sidebar([
        'name'          => __('Blog Sidebar', 'bsb'),
        'id'            => 'sidebar-blog',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ]);

    register_sidebar([
        'name'          => __('Footer Widget Area', 'bsb'),
        'id'            => 'footer-widgets',
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ]);
}
add_action('widgets_init', 'bsb_widgets_init');

// Custom Post Type: Services
function bsb_register_post_types() {
    register_post_type('bsb_service', [
        'labels' => [
            'name'               => __('Services', 'bsb'),
            'singular_name'      => __('Service', 'bsb'),
            'add_new_item'       => __('Add New Service', 'bsb'),
            'edit_item'          => __('Edit Service', 'bsb'),
            'all_items'          => __('All Services', 'bsb'),
        ],
        'public'       => true,
        'has_archive'  => false,
        // Use 'service' (singular) so the CPT does NOT hijack the /services/
        // page and its child service pages (/services/company-formation/ etc.).
        'rewrite'      => ['slug' => 'service'],
        'menu_icon'    => 'dashicons-portfolio',
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'show_in_rest' => true,
    ]);

    register_post_type('bsb_testimonial', [
        'labels' => [
            'name'               => __('Testimonials', 'bsb'),
            'singular_name'      => __('Testimonial', 'bsb'),
            'add_new_item'       => __('Add New Testimonial', 'bsb'),
            'edit_item'          => __('Edit Testimonial', 'bsb'),
            'all_items'          => __('All Testimonials', 'bsb'),
        ],
        'public'       => true,
        'has_archive'  => false,
        'menu_icon'    => 'dashicons-format-quote',
        'supports'     => ['title', 'editor', 'custom-fields'],
        'show_in_rest' => true,
    ]);
}
add_action('init', 'bsb_register_post_types');

// Theme Customizer
function bsb_customize_register($wp_customize) {
    // Contact Info Section
    $wp_customize->add_section('bsb_contact', [
        'title'    => __('Contact Information', 'bsb'),
        'priority' => 30,
    ]);

    $fields = [
        'bsb_phone'     => ['Phone Number', '+973 1234 5678'],
        'bsb_email'     => ['Email Address', 'info@businessetupbahrain.com'],
        'bsb_address'   => ['Office Address', 'Diplomatic Area, Manama, Kingdom of Bahrain'],
        'bsb_whatsapp'  => ['WhatsApp Number', '+97312345678'],
    ];

    foreach ($fields as $id => [$label, $default]) {
        $wp_customize->add_setting($id, ['default' => $default, 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control($id, [
            'label'   => __($label, 'bsb'),
            'section' => 'bsb_contact',
            'type'    => 'text',
        ]);
    }

    // Social Media Section
    $wp_customize->add_section('bsb_social', [
        'title'    => __('Social Media', 'bsb'),
        'priority' => 35,
    ]);

    $socials = ['facebook', 'linkedin', 'twitter', 'instagram'];
    foreach ($socials as $social) {
        $wp_customize->add_setting("bsb_{$social}", ['default' => '#', 'sanitize_callback' => 'esc_url_raw']);
        $wp_customize->add_control("bsb_{$social}", [
            'label'   => __(ucfirst($social) . ' URL', 'bsb'),
            'section' => 'bsb_social',
            'type'    => 'url',
        ]);
    }

    // CTA Section
    $wp_customize->add_section('bsb_cta', [
        'title'    => __('Call to Action', 'bsb'),
        'priority' => 40,
    ]);

    $wp_customize->add_setting('bsb_cta_heading', ['default' => 'Ready to Start Your Business in Bahrain?', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('bsb_cta_heading', [
        'label'   => __('CTA Heading', 'bsb'),
        'section' => 'bsb_cta',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('bsb_cta_text', ['default' => 'Get a free consultation with our business setup experts and start your journey today.', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('bsb_cta_text', [
        'label'   => __('CTA Text', 'bsb'),
        'section' => 'bsb_cta',
        'type'    => 'textarea',
    ]);
}
add_action('customize_register', 'bsb_customize_register');

// Contact Form Handler
function bsb_handle_contact_form() {
    check_ajax_referer('bsb_nonce', 'nonce');

    $name    = sanitize_text_field($_POST['name'] ?? '');
    $email   = sanitize_email($_POST['email'] ?? '');
    $phone   = sanitize_text_field($_POST['phone'] ?? '');
    $service = sanitize_text_field($_POST['service'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        wp_send_json_error(['message' => 'Please fill in all required fields.']);
    }

    $to      = get_theme_mod('bsb_email', 'info@businessetupbahrain.com');
    $subject = sprintf('[Business Setup Inquiry] From %s', $name);
    $body    = sprintf(
        "Name: %s\nEmail: %s\nPhone: %s\nService: %s\n\nMessage:\n%s",
        $name, $email, $phone, $service, $message
    );
    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        sprintf('Reply-To: %s <%s>', $name, $email),
    ];

    $sent = wp_mail($to, $subject, $body, $headers);

    if ($sent) {
        wp_send_json_success(['message' => 'Thank you! We will get back to you within 24 hours.']);
    } else {
        wp_send_json_error(['message' => 'Something went wrong. Please try again or contact us directly.']);
    }
}
add_action('wp_ajax_bsb_contact', 'bsb_handle_contact_form');
add_action('wp_ajax_nopriv_bsb_contact', 'bsb_handle_contact_form');

// ---------------------------------------------------------------------------
// SEO ENGINE — meta descriptions, Open Graph/Twitter, and schema.org JSON-LD
// ---------------------------------------------------------------------------

/**
 * Hand-written, keyword-led meta descriptions keyed by page slug. Any page not
 * listed falls back to its excerpt, then a templated description (see
 * bsb_get_meta_description). Keep each to ~150–160 characters.
 */
function bsb_meta_descriptions() {
    return [
        'company-formation'       => 'Company formation in Bahrain made simple. We register WLL, SPC, BSC, holding & branch companies with 100% foreign ownership and CR approval in 1–3 days. Free consultation.',
        'commercial-registration' => 'Commercial Registration (CR) in Bahrain — new CR applications, CR renewal, activity additions & amendments via Sijilat. Expert MOICT handling, approval in 1–3 days.',
        'visa-processing'         => 'Bahrain visa & immigration services: work permits, residence visas, dependant & Golden Residency applications via LMRA and NPRA. Fast, fully managed processing.',
        'pro-services'            => 'PRO services in Bahrain: government liaison, document clearing, attestation & ministry approvals handled on your behalf. Save time on every government transaction.',
        'corporate-banking'       => 'Open a corporate bank account in Bahrain with leading local & international banks. Full documentation support, introductions & fast account opening for new companies.',
        'free-zone-setup'         => 'Set up in a Bahrain free zone — BIIP, Bahrain Logistics Zone & FinTech Bay. 0% customs duty, 100% ownership & streamlined licensing from free zone formation experts.',
        'free-zones'              => 'Bahrain free zones explained — BIIP, Bahrain Logistics Zone & Bahrain FinTech Bay. Compare benefits, costs & licensing, then register your free zone company with us.',
        'pricing'                 => 'Transparent business setup pricing in Bahrain. Clear packages for company formation, CR, visas & PRO services with no hidden fees. See what your setup will cost.',
        'cost-calculator'         => 'Estimate Bahrain company formation costs in BHD or USD. Compare government, office, visa and professional fees with an itemised FAHDAN estimate.',
        'about'                   => 'Business Setup Bahrain is a Manama-based company formation consultancy helping investors register, license & launch companies across the Kingdom of Bahrain.',
        'why-choose-us'           => 'Why choose Business Setup Bahrain: local expertise, fast CR approvals, transparent pricing & end-to-end support from formation to bank account and visas.',
        'our-process'             => 'Our 4-step business setup process in Bahrain: free consultation, document preparation, Sijilat registration & operational launch — fully operational in 2–4 weeks.',
        'our-team'                => 'Meet the Business Setup Bahrain team — company formation, PRO & corporate service specialists who deal with Sijilat, LMRA & Bahraini banks every day.',
        'industries'              => 'Business setup in Bahrain by industry — technology, trading, healthcare, hospitality, real estate, retail & more. Sector-specific licensing & formation guidance.',
        'faq'                     => 'FAQs on starting a business in Bahrain — foreign ownership, CR timelines, tax, entity types (WLL, SPC), visas & office requirements, answered by experts.',
        'resources'               => 'Guides & resources on business setup in Bahrain — company formation, commercial registration, visas, tax & free zones. Practical insights for investors.',
        'contact'                 => 'Contact Business Setup Bahrain for a free consultation on company formation, CR, visas & PRO services. Talk to our Manama-based experts today.',
        'services'                => 'End-to-end business setup services in Bahrain: company formation, commercial registration, visa processing, PRO services, corporate banking & free zone setup.',
    ];
}

/**
 * Use a benefit-led, search-friendly title for the calculator page.
 */
function bsb_calculator_document_title($parts) {
    if (is_page_template('page-cost-calculator.php') || is_page('cost-calculator')) {
        $parts['title'] = 'Bahrain Company Formation Cost Calculator';
    }

    return $parts;
}
add_filter('document_title_parts', 'bsb_calculator_document_title');

/**
 * Resolve the best meta description for the current request.
 */
function bsb_get_meta_description() {
    if (is_front_page()) {
        return 'Business Setup Bahrain is your trusted partner for company formation, commercial registration, visa processing & corporate services in the Kingdom of Bahrain. 0% income tax, 100% foreign ownership, CR in 1–3 days.';
    }

    if (is_singular()) {
        $slug = get_post_field('post_name', get_queried_object_id());
        $map  = bsb_meta_descriptions();
        if (isset($map[$slug])) {
            return $map[$slug];
        }
        $excerpt = has_excerpt(get_queried_object_id()) ? get_the_excerpt(get_queried_object_id()) : '';
        if ($excerpt) {
            return wp_trim_words(wp_strip_all_tags($excerpt), 30, '…');
        }
        return sprintf('%s — expert business setup and company formation services in the Kingdom of Bahrain. Get a free consultation with Business Setup Bahrain.', get_the_title(get_queried_object_id()));
    }

    if (is_post_type_archive() || is_home()) {
        return 'Guides and insights on company formation, commercial registration, visas and doing business in the Kingdom of Bahrain, from Business Setup Bahrain.';
    }

    return get_bloginfo('description');
}

/**
 * Output <meta description>, Open Graph and Twitter Card tags.
 * Bails out if an SEO plugin (Yoast / Rank Math) is active, to avoid
 * duplicate tags — the live site uses Yoast SEO.
 */
function bsb_seo_head() {
    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION')) {
        return;
    }
    $desc  = trim(bsb_get_meta_description());
    $title = wp_get_document_title();
    $url   = home_url('/');
    if (is_singular()) {
        $url = get_permalink(get_queried_object_id());
    }

    // Prefer the featured image, then the site icon, then a theme fallback.
    $image = '';
    if (is_singular() && has_post_thumbnail(get_queried_object_id())) {
        $image = get_the_post_thumbnail_url(get_queried_object_id(), 'hero-image');
    }
    if (!$image && function_exists('get_site_icon_url') && get_site_icon_url()) {
        $image = get_site_icon_url(512);
    }
    if (!$image) {
        $image = BSB_URI . '/img/og-image.jpg';
    }

    echo "\n<!-- Business Setup Bahrain SEO -->\n";
    printf('<meta name="description" content="%s">' . "\n", esc_attr($desc));

    if (is_front_page()) {
        echo '<meta name="keywords" content="business setup bahrain, company formation bahrain, commercial registration bahrain, cr bahrain, cr renewal, bahrain visa services, bahrain free zone, start business bahrain, WLL bahrain, SPC bahrain">' . "\n";
    }

    // Open Graph
    printf('<meta property="og:type" content="%s">' . "\n", is_singular() && !is_front_page() ? 'article' : 'website');
    printf('<meta property="og:site_name" content="%s">' . "\n", esc_attr(get_bloginfo('name')));
    printf('<meta property="og:title" content="%s">' . "\n", esc_attr($title));
    printf('<meta property="og:description" content="%s">' . "\n", esc_attr($desc));
    printf('<meta property="og:url" content="%s">' . "\n", esc_url($url));
    printf('<meta property="og:image" content="%s">' . "\n", esc_url($image));
    printf('<meta property="og:locale" content="%s">' . "\n", 'en_US');

    // Twitter
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    printf('<meta name="twitter:title" content="%s">' . "\n", esc_attr($title));
    printf('<meta name="twitter:description" content="%s">' . "\n", esc_attr($desc));
    printf('<meta name="twitter:image" content="%s">' . "\n", esc_url($image));
}
add_action('wp_head', 'bsb_seo_head', 1);

/**
 * Schema.org JSON-LD graph: Organization + WebSite + LocalBusiness site-wide,
 * with BreadcrumbList on inner pages and Service on service pages.
 */
function bsb_schema_output() {
    // Yoast / Rank Math already output an Organization + WebSite + Breadcrumb
    // graph; skip ours when one is active to avoid duplicate schema.
    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION')) {
        return;
    }
    $org_url  = home_url('/');
    $org_id   = $org_url . '#organization';
    $site_id  = $org_url . '#website';
    $logo_url = has_custom_logo() ? wp_get_attachment_image_url(get_theme_mod('custom_logo'), 'full') : BSB_URI . '/img/og-image.jpg';

    // Social profiles (only include ones the client has actually set).
    $sameas = [];
    foreach (['facebook', 'linkedin', 'twitter', 'instagram'] as $s) {
        $val = get_theme_mod("bsb_{$s}", '#');
        if ($val && $val !== '#') {
            $sameas[] = esc_url_raw($val);
        }
    }

    $organization = [
        '@type'       => ['Organization', 'ProfessionalService', 'LocalBusiness'],
        '@id'         => $org_id,
        'name'        => 'Business Setup Bahrain',
        'url'         => $org_url,
        'logo'        => $logo_url,
        'image'       => $logo_url,
        'description' => 'Business setup and company formation consultancy in the Kingdom of Bahrain — company formation, commercial registration, visas, PRO services, corporate banking and free zone setup.',
        'address'     => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => get_theme_mod('bsb_address', 'Diplomatic Area, Manama, Kingdom of Bahrain'),
            'addressLocality' => 'Manama',
            'addressRegion'   => 'Capital Governorate',
            'addressCountry'  => 'BH',
        ],
        'geo'         => [
            '@type'     => 'GeoCoordinates',
            'latitude'  => '26.2317',
            'longitude' => '50.5857',
        ],
        'telephone'   => get_theme_mod('bsb_phone', '+973 1234 5678'),
        'email'       => get_theme_mod('bsb_email', 'info@businessetupbahrain.com'),
        'priceRange'  => 'BHD',
        'areaServed'  => ['Bahrain', 'GCC', 'Middle East'],
        'openingHoursSpecification' => [
            '@type'     => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'],
            'opens'     => '08:00',
            'closes'    => '17:00',
        ],
    ];
    if ($sameas) {
        $organization['sameAs'] = $sameas;
    }

    $website = [
        '@type'           => 'WebSite',
        '@id'             => $site_id,
        'url'             => $org_url,
        'name'            => get_bloginfo('name'),
        'description'     => get_bloginfo('description'),
        'publisher'       => ['@id' => $org_id],
        'inLanguage'      => 'en',
        'potentialAction' => [
            '@type'       => 'SearchAction',
            'target'      => [
                '@type'       => 'EntryPoint',
                'urlTemplate' => home_url('/?s={search_term_string}'),
            ],
            'query-input' => 'required name=search_term_string',
        ],
    ];

    $graph = [$organization, $website];

    // BreadcrumbList on any non-home page.
    if (!is_front_page() && is_singular()) {
        $items = [[
            '@type'    => 'ListItem',
            'position' => 1,
            'name'     => 'Home',
            'item'     => $org_url,
        ]];
        $ancestors = array_reverse(get_post_ancestors(get_queried_object_id()));
        $pos = 2;
        foreach ($ancestors as $ancestor_id) {
            $items[] = [
                '@type'    => 'ListItem',
                'position' => $pos++,
                'name'     => get_the_title($ancestor_id),
                'item'     => get_permalink($ancestor_id),
            ];
        }
        $items[] = [
            '@type'    => 'ListItem',
            'position' => $pos,
            'name'     => get_the_title(get_queried_object_id()),
            'item'     => get_permalink(get_queried_object_id()),
        ];
        $graph[] = [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
    }

    // Service schema on the individual service pages.
    $service_slugs = [
        'company-formation'       => 'Company Formation in Bahrain',
        'commercial-registration' => 'Commercial Registration (CR) in Bahrain',
        'visa-processing'         => 'Visa & Immigration Services in Bahrain',
        'pro-services'            => 'PRO Services in Bahrain',
        'corporate-banking'       => 'Corporate Bank Account Opening in Bahrain',
        'free-zone-setup'         => 'Free Zone Company Setup in Bahrain',
    ];
    if (is_singular()) {
        $slug = get_post_field('post_name', get_queried_object_id());
        if (isset($service_slugs[$slug])) {
            $graph[] = [
                '@type'       => 'Service',
                'name'        => $service_slugs[$slug],
                'serviceType' => $service_slugs[$slug],
                'url'         => get_permalink(get_queried_object_id()),
                'provider'    => ['@id' => $org_id],
                'areaServed'  => ['@type' => 'Country', 'name' => 'Bahrain'],
                'description' => bsb_get_meta_description(),
            ];
        }
    }

    $schema = ['@context' => 'https://schema.org', '@graph' => $graph];
    printf('<script type="application/ld+json">%s</script>' . "\n", wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}
add_action('wp_head', 'bsb_schema_output');

// SVG Helper
function bsb_icon($name) {
    $icons = [
        'arrow-right'  => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>',
        'check'        => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>',
        'chevron-down' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>',
        'star'         => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>',
        'building'     => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>',
        'document'     => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>',
        'globe'        => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/></svg>',
        'users'        => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>',
        'shield'       => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>',
        'banknote'     => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg>',
        'phone'        => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>',
        'mail'         => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>',
        'map-pin'      => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>',
        'clock'        => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        'rocket'       => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.63 8.41m6 6a14.98 14.98 0 01-6-6m0 0a6 6 0 00-7.38 5.84h4.8"/></svg>',
        'scale'        => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v17.25m0 0c-1.472 0-2.882.265-4.185.75M12 20.25c1.472 0 2.882.265 4.185.75M18.75 4.97A48.416 48.416 0 0012 4.5c-2.291 0-4.545.16-6.75.47m13.5 0c1.01.143 2.01.317 3 .52m-3-.52l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.988 5.988 0 01-2.031.352 5.988 5.988 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L18.75 4.971zm-16.5.52c.99-.203 1.99-.377 3-.52m0 0l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.989 5.989 0 01-2.031.352 5.989 5.989 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L5.25 4.971z"/></svg>',
        'briefcase'    => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/></svg>',
        'whatsapp'     => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>',
    ];

    return $icons[$name] ?? '';
}

// Breadcrumbs
function bsb_breadcrumbs() {
    if (is_front_page()) return;

    echo '<nav class="breadcrumb">';
    echo '<a href="' . esc_url(home_url('/')) . '">Home</a>';
    echo '<span>/</span>';

    if (is_single()) {
        $cats = get_the_category();
        if ($cats) {
            echo '<a href="' . esc_url(get_category_link($cats[0]->term_id)) . '">' . esc_html($cats[0]->name) . '</a>';
            echo '<span>/</span>';
        }
        echo '<span>' . esc_html(get_the_title()) . '</span>';
    } elseif (is_page()) {
        echo '<span>' . esc_html(get_the_title()) . '</span>';
    } elseif (is_archive()) {
        echo '<span>' . esc_html(get_the_archive_title()) . '</span>';
    } elseif (is_search()) {
        echo '<span>Search Results</span>';
    } elseif (is_404()) {
        echo '<span>Page Not Found</span>';
    }

    echo '</nav>';
}
