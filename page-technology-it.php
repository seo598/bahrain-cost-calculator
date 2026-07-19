<?php
/**
 * Template Name: Industry — Technology & IT
 * Recommended page slug: technology-it (child of "Industries")
 */
$service = [
    'title'         => 'Business Setup for Technology & IT',
    'breadcrumb'    => 'Technology & IT',
    'subtitle'      => 'Launch your software, SaaS, or IT services company in Bahrain — fast registration, the right activity codes, and visas for your tech team.',
    'icon'          => 'rocket',
    'intro_label'   => 'Technology & IT',
    'intro_heading' => 'A Launchpad for Tech Companies',
    'intro_paragraphs' => [
        'Bahrain has positioned itself as a regional technology hub, with a cloud-first government policy, strong connectivity, and a cost base well below neighbouring markets. For software, SaaS, and IT services companies, setup is fast and ownership is fully foreign.',
        'We help founders and scale-ups register the right entity, choose accurate IT and software activity codes, and obtain residence visas for technical talent — so you can ship product instead of chasing paperwork.',
    ],
    'checklist' => [
        'Software development & SaaS activities',
        'IT services and consultancy licences',
        '100% foreign-owned SPC or WLL setup',
        'Investor and employee tech visas',
        'FinTech Bay & startup ecosystem access',
        'Tamkeen support for tech startups',
    ],
    'panel' => [
        'heading'    => 'Why Bahrain for Tech',
        'text'       => 'What makes Bahrain attractive for technology companies.',
        'highlights' => [
            ['Foreign ownership', '100%'],
            ['Corporate tax', '0%'],
            ['Setup time', '1–2 weeks'],
            ['Cloud policy', 'Cloud-first'],
            ['Talent visas', 'Available'],
        ],
    ],
    'offerings_label'   => 'How We Help',
    'offerings_heading' => 'Built for Software & IT Businesses',
    'offerings_intro'   => 'From incorporation to your first hire, we cover the setup needs of technology companies.',
    'offerings' => [
        ['icon' => 'document', 'title' => 'Tech Licensing', 'desc' => 'CR with software development, SaaS, IT services, and consultancy activity codes matched to your product.'],
        ['icon' => 'building', 'title' => 'Entity Structuring', 'desc' => 'SPC for solo founders or WLL for teams and investors, with clean shareholding for future funding.'],
        ['icon' => 'users', 'title' => 'Talent Visas', 'desc' => 'Residence visas and work permits for developers, designers, and technical staff through LMRA.'],
        ['icon' => 'rocket', 'title' => 'Startup Ecosystem', 'desc' => 'Introductions to Bahrain FinTech Bay, incubators, and accelerators where relevant to your business.'],
        ['icon' => 'banknote', 'title' => 'Tamkeen & Funding', 'desc' => 'Guidance on Tamkeen support programmes and EDB incentives available to tech startups.'],
        ['icon' => 'shield', 'title' => 'Compliance', 'desc' => 'Data protection guidance, UBO registration, and ongoing compliance tailored to digital businesses.'],
    ],
    'benefits' => [
        ['icon' => 'rocket', 'title' => 'Fast to Market', 'desc' => 'A tech SPC or WLL can be registered in days, so you can start operating quickly.'],
        ['icon' => 'banknote', 'title' => 'Low Cost Base', 'desc' => 'Competitive operating costs and 0% corporate tax extend your runway.'],
        ['icon' => 'globe', 'title' => 'Regional Gateway', 'desc' => 'A credible base to sell across the GCC, with access to talent and capital.'],
    ],
    'faqs' => [
        ['What activities do I register for a software company?', 'Typically software development, SaaS/cloud services, and IT consultancy activities. We map your product to the correct activity codes so your licence reflects what you actually do.'],
        ['Can I get visas for my development team?', 'Yes. As a registered company you can sponsor investor and employee residence visas for technical staff through LMRA and NPRA. We process the full visa journey.'],
        ['Is Bahrain good for startups?', 'Yes. With 100% foreign ownership, 0% corporate tax, Tamkeen support programmes, and an active startup ecosystem including FinTech Bay, Bahrain is a cost-effective base for tech startups.'],
    ],
];
get_header();
include locate_template('template-parts/service-detail.php');
get_footer();
