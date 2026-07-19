<?php
/**
 * Template Name: Industry — Retail & E-commerce
 * Recommended page slug: retail-ecommerce (child of "Industries")
 */
$service = [
    'title'         => 'Business Setup for Retail & E-commerce',
    'breadcrumb'    => 'Retail & E-commerce',
    'subtitle'      => 'Physical stores and online businesses in Bahrain — set up with retail and e-commerce activities, payment gateways, and the right licensing.',
    'icon'          => 'banknote',
    'intro_label'   => 'Retail & E-commerce',
    'intro_heading' => 'Sell In-Store and Online',
    'intro_paragraphs' => [
        'Whether you are opening a shop, scaling a brand, or launching an online store, Bahrain offers a fast, low-cost setup and a tech-ready consumer market. The essentials are the correct retail or e-commerce activity codes and, for online sellers, a compliant payment-gateway and fulfilment arrangement.',
        'We register retail and e-commerce companies, advise on premises versus online-only models, and connect you with banking and payment partners so you can start selling quickly.',
    ],
    'checklist' => [
        'Retail shop and showroom licensing',
        'E-commerce and online-store activities',
        'Payment gateway and merchant accounts',
        'Wholesale and trading add-ons',
        'Warehousing and fulfilment guidance',
        'Staff visas and work permits',
    ],
    'panel' => [
        'heading'    => 'Sector Snapshot',
        'text'       => 'What retail and online businesses should know.',
        'highlights' => [
            ['Foreign ownership', '100%'],
            ['Income tax', '0%'],
            ['VAT', '10%'],
            ['Online activities', 'Available'],
            ['Setup time', '1–3 weeks'],
        ],
    ],
    'offerings_label'   => 'How We Help',
    'offerings_heading' => 'Retail & Online Setup',
    'offerings_intro'   => 'Everything you need to trade across physical and digital channels.',
    'offerings' => [
        ['icon' => 'document', 'title' => 'Retail Licensing', 'desc' => 'CR with retail, showroom, and e-commerce activities matched to your products and channels.'],
        ['icon' => 'check', 'title' => 'E-commerce Activities', 'desc' => 'Correct online-trading activity codes so your store operates compliantly from launch.'],
        ['icon' => 'banknote', 'title' => 'Payment Gateways', 'desc' => 'Guidance on merchant accounts and payment-gateway setup for online and card payments.'],
        ['icon' => 'building', 'title' => 'Premises & Address', 'desc' => 'Shop, showroom, or registered-address solutions compliant with your activity.'],
        ['icon' => 'globe', 'title' => 'Logistics & Fulfilment', 'desc' => 'Warehousing and fulfilment introductions for online retailers shipping across the GCC.'],
        ['icon' => 'users', 'title' => 'Staff Visas', 'desc' => 'Work permits and visas for sales, warehouse, and support staff through LMRA.'],
    ],
    'benefits' => [
        ['icon' => 'rocket', 'title' => 'Quick Launch', 'desc' => 'Retail and e-commerce companies can be registered in a matter of days to weeks.'],
        ['icon' => 'banknote', 'title' => 'Tax-Efficient', 'desc' => '0% income tax and full foreign ownership keep more margin in your business.'],
        ['icon' => 'globe', 'title' => 'GCC Customer Base', 'desc' => 'Reach customers across Bahrain and the wider Gulf through online channels.'],
    ],
    'faqs' => [
        ['Do I need a licence to sell online in Bahrain?', 'Yes. Online sellers need a Commercial Registration with e-commerce/online-trading activities. We select the correct activity codes so your store is fully compliant.'],
        ['Can I run an online-only business without a shop?', 'Yes. Many e-commerce activities can operate from a registered address or warehouse without a retail storefront. We advise on the right setup for an online-only model.'],
        ['How do I accept online payments?', 'You will need a merchant account and payment gateway, which banks and payment providers offer to licensed companies. We guide you through banking and gateway setup.'],
    ],
];
get_header();
include locate_template('template-parts/service-detail.php');
get_footer();
