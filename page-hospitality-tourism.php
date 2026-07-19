<?php
/**
 * Template Name: Industry — Hospitality & Tourism
 * Recommended page slug: hospitality-tourism (child of "Industries")
 */
$service = [
    'title'         => 'Business Setup for Hospitality & Tourism',
    'breadcrumb'    => 'Hospitality & Tourism',
    'subtitle'      => 'Restaurants, cafés, hotels, and travel businesses in Bahrain — licensed with tourism, municipality, and food-safety approvals handled for you.',
    'icon'          => 'star',
    'intro_label'   => 'Hospitality & Tourism',
    'intro_heading' => 'Open Your Doors to Bahrain\'s Visitors',
    'intro_paragraphs' => [
        'Bahrain\'s vibrant dining, events, and tourism scene makes hospitality a popular sector for entrepreneurs. But restaurants, cafés, and hotels sit at the intersection of several authorities — municipality, tourism, civil defence, and food safety — each with its own approvals.',
        'We set up F&B and tourism businesses with the right activities and coordinate the multiple approvals required, so your venue passes inspection and opens on schedule.',
    ],
    'checklist' => [
        'Restaurant, café, and cloud-kitchen setup',
        'Hotel and serviced-apartment licensing',
        'Travel agency and tour operator licences',
        'Municipality and tourism approvals',
        'Food safety and civil defence clearances',
        'Hospitality staff visas and permits',
    ],
    'panel' => [
        'heading'    => 'Sector Snapshot',
        'text'       => 'Approvals and facts for hospitality businesses.',
        'highlights' => [
            ['Tourism regulator', 'BTEA'],
            ['Premises approval', 'Municipality'],
            ['Food safety', 'Required'],
            ['Foreign ownership', '100%*'],
            ['Income tax', '0%'],
        ],
    ],
    'offerings_label'   => 'How We Help',
    'offerings_heading' => 'F&B and Tourism, Fully Licensed',
    'offerings_intro'   => 'We coordinate every approval a hospitality venue needs to open and operate.',
    'offerings' => [
        ['icon' => 'document', 'title' => 'F&B Licensing', 'desc' => 'CR with restaurant, café, catering, or cloud-kitchen activities and the supporting approvals.'],
        ['icon' => 'building', 'title' => 'Premises Approvals', 'desc' => 'Municipality permits, signage, and civil defence clearances for your location and fit-out.'],
        ['icon' => 'shield', 'title' => 'Food Safety', 'desc' => 'Guidance on food-safety registration and health requirements for food businesses.'],
        ['icon' => 'globe', 'title' => 'Tourism Licences', 'desc' => 'Travel agency, tour operator, and hotel licensing with the relevant tourism authority.'],
        ['icon' => 'users', 'title' => 'Staff Visas', 'desc' => 'Work permits and visas for chefs, servers, and hospitality staff through LMRA.'],
        ['icon' => 'scale', 'title' => 'Renewals', 'desc' => 'Ongoing management of the multiple licences and approvals hospitality venues must maintain.'],
    ],
    'benefits' => [
        ['icon' => 'check', 'title' => 'All Approvals Coordinated', 'desc' => 'We manage municipality, tourism, food-safety, and civil-defence steps as one project.'],
        ['icon' => 'clock', 'title' => 'On-Time Opening', 'desc' => 'Sequencing approvals correctly avoids the delays that push back launch dates.'],
        ['icon' => 'star', 'title' => 'Growing Tourism Market', 'desc' => 'Tap into Bahrain\'s expanding dining, events, and visitor economy.'],
    ],
    'faqs' => [
        ['What approvals does a restaurant need in Bahrain?', 'Beyond the CR with F&B activities, a restaurant typically needs municipality approval for the premises and signage, food-safety registration, and civil defence clearance. We coordinate all of them.'],
        ['Can a foreigner own a restaurant or café?', 'Yes, most F&B activities permit foreign ownership. Specific conditions can apply to certain categories, which we confirm during your activity review.'],
        ['Do I need a separate licence for a travel agency?', 'Yes. Travel agencies and tour operators require tourism-sector licensing in addition to the CR. We handle the activity selection and tourism authority approvals.'],
    ],
];
get_header();
include locate_template('template-parts/service-detail.php');
get_footer();
