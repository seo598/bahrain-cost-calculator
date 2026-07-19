<?php
/**
 * Template Name: Service — PRO Services
 * Recommended page slug: pro-services (child of "Services")
 */
$service = [
    'title'         => 'PRO Services in Bahrain',
    'breadcrumb'    => 'PRO Services',
    'subtitle'      => 'Outsource your government liaison, document clearing, and ministry approvals to a dedicated PRO team — so you never wait in another queue.',
    'icon'          => 'scale',
    'intro_label'   => 'PRO & Government Liaison',
    'intro_heading' => 'Your Government Paperwork, Off Your Desk',
    'intro_paragraphs' => [
        'A Public Relations Officer (PRO) is the link between your business and Bahrain\'s government departments. From document attestation to GOSI registration and licence modifications, the PRO function is essential — but it is time-consuming, procedural, and easy to get wrong.',
        'Our experienced PRO team handles all of it on your behalf: visiting ministries, clearing documents, securing approvals, and keeping your records current. You get a single point of contact and full visibility, without spending your own time on government counters.',
        'This is especially valuable for overseas and GCC-based owners — including Saudi investors managing a Bahrain company from across the causeway — who cannot be present for every ministry visit. Your dedicated PRO acts as your on-the-ground representative in Bahrain for every government transaction, from attestation to licence renewals.',
    ],
    'checklist' => [
        'Ministry and authority document clearing',
        'Document attestation and authentication',
        'GOSI (social insurance) registration',
        'Municipality licensing and renewals',
        'Labour market applications and compliance',
        'Trade licence modifications and approvals',
    ],
    'panel' => [
        'heading'    => 'PRO Coverage',
        'text'       => 'The government bodies our PRO team interacts with on your behalf.',
        'highlights' => [
            ['Commerce', 'MOICT'],
            ['Labour', 'LMRA'],
            ['Social insurance', 'GOSI'],
            ['Residency', 'NPRA'],
            ['Municipality', 'Local councils'],
        ],
    ],
    'offerings_label'   => 'What We Handle',
    'offerings_heading' => 'Complete PRO & Liaison Services',
    'offerings_intro'   => 'Routine and complex government tasks managed by people who know the counters and the process.',
    'offerings' => [
        ['icon' => 'document', 'title' => 'Document Attestation', 'desc' => 'Notarisation, Ministry of Foreign Affairs attestation, and embassy authentication of corporate and personal documents.'],
        ['icon' => 'scale', 'title' => 'Ministry Clearing', 'desc' => 'Submitting and collecting documents across MOICT, LMRA, NPRA, and other authorities — without you leaving your office.'],
        ['icon' => 'users', 'title' => 'GOSI Registration', 'desc' => 'Registering your company and employees with GOSI for social insurance and managing ongoing contributions.'],
        ['icon' => 'building', 'title' => 'Municipality Licensing', 'desc' => 'Signboard permits, shop licences, and municipality approvals required for your premises and activity.'],
        ['icon' => 'check', 'title' => 'Licence Modifications', 'desc' => 'Trade licence updates, activity changes, and approvals processed accurately and on time.'],
        ['icon' => 'clock', 'title' => 'Renewals & Tracking', 'desc' => 'Proactive monitoring of every government renewal date so nothing expires unexpectedly.'],
    ],
    'process_heading' => 'How Our PRO Service Works',
    'process' => [
        ['title' => 'Onboarding & Audit', 'desc' => 'We review your company records, identify pending or upcoming government tasks, and map all renewal dates.'],
        ['title' => 'Task Assignment', 'desc' => 'A dedicated PRO is assigned to your account as your single point of contact for all government interactions.'],
        ['title' => 'Execution', 'desc' => 'We prepare, submit, clear, and collect documents across the relevant ministries and authorities.'],
        ['title' => 'Reporting & Renewals', 'desc' => 'You receive status updates and proactive reminders, keeping your compliance permanently up to date.'],
    ],
    'benefits' => [
        ['icon' => 'clock', 'title' => 'Save Time', 'desc' => 'No more queues or counter visits — your team focuses on the business while we handle the paperwork.'],
        ['icon' => 'shield', 'title' => 'Stay Compliant', 'desc' => 'Every renewal and registration tracked, so you avoid penalties, blocked CRs, and last-minute scrambles.'],
        ['icon' => 'briefcase', 'title' => 'One Point of Contact', 'desc' => 'A dedicated PRO who knows your file, your deadlines, and the fastest route through each department.'],
    ],
    'faqs' => [
        ['What does a PRO do in Bahrain?', 'A PRO (Public Relations Officer) acts on behalf of your company in dealings with government departments — clearing documents, processing visas and permits, registering with GOSI, attesting documents, and renewing licences.'],
        ['Do I need an in-house PRO?', 'Not necessarily. Outsourcing the PRO function gives you experienced coverage without the cost of a full-time employee, and ensures continuity even when your business is small or fluctuating.'],
        ['Can you handle document attestation for overseas documents?', 'Yes. We manage notarisation, Ministry of Foreign Affairs attestation, and embassy authentication for corporate and personal documents originating both inside and outside Bahrain.'],
        ['What is GOSI and do I have to register?', 'GOSI is Bahrain\'s Social Insurance Organisation. Employers must register the company and their employees and pay monthly contributions. We handle registration and ongoing compliance.'],
        ['How are government fees charged?', 'Government and authority fees are charged at cost and itemised transparently. Our PRO service fee is separate and agreed up front, with no hidden mark-ups.'],
        ['Can you handle PRO tasks if I am based outside Bahrain?', 'Yes. Our PRO service is built for owners who are not always in the country, including clients based in Saudi Arabia and the wider GCC. We represent your company at ministries and authorities and update you remotely, so you never need to travel for routine paperwork.'],
        ['Do you attest documents issued in Saudi Arabia or other GCC countries?', 'Yes. We manage attestation and authentication of corporate and personal documents issued in Saudi Arabia and elsewhere for use in Bahrain — including notarisation, Ministry of Foreign Affairs attestation, and embassy legalisation where required.'],
    ],
];
get_header();
include locate_template('template-parts/service-detail.php');
get_footer();
