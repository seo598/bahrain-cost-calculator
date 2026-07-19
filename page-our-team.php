<?php
/**
 * Template Name: Our Team
 * Recommended page slug: our-team (top-level page; grouped under the About menu)
 */
get_header(); ?>

<section class="page-header">
    <div class="container">
        <?php bsb_breadcrumbs(); ?>
        <h1>Our Professionals</h1>
        <p>Meet the experts behind Business Setup Bahrain — a passionate team dedicated to simplifying company formation, corporate services, and business growth across Bahrain.</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">Our People</span>
            <h2>The Team Behind Your Setup</h2>
            <p>Business consultants, PRO specialists, legal experts, and visa advisors with deep experience in Bahrain's regulatory landscape.</p>
        </div>
        <div class="values-grid stagger-children">
            <?php
            // Team roster. Update names/roles or add photos via the WordPress editor.
            $team = [
                ['Abdul Nisar Kollath', 'Founder', 'AN'],
                ['Saif', 'Strategic Advisor', 'S'],
                ['Vineet Menon', 'Business Launch & GTM Advisor', 'VM'],
                ['Ashiq', 'Senior Business Consultant', 'A'],
                ['Alaa Alhusaini', 'Business Ecosystem Strategist', 'AA'],
                ['Hasib Azees', 'Commercial Manager', 'HA'],
                ['Hamad Saeed', 'Strategy & Growth', 'HS'],
                ['Sinjith Kare Kuniyil', 'Financial Consultant', 'SK'],
                ['Krishani', 'Project Manager', 'K'],
                ['Ansh Choudhary', 'Business Analyst', 'AC'],
                ['Sebin', 'Talent Consultant', 'S'],
                ['Jasim', 'PRO', 'J'],
                ['CMA Fasil', 'Business Consultant', 'CF'],
                ['Needa AlHabib', 'PR Specialist', 'NA'],
                ['Lara', 'Lawyer', 'L'],
                ['Alya', 'Legal & Notary Affairs Consultant', 'A'],
                ['Khudhair', 'PRO', 'K'],
                ['Rabab', 'Notary Support & Translation Specialist', 'R'],
                ['Noora', 'Corporate Visa Consultant', 'N'],
                ['Hiba', 'Business Growth Consultant', 'H'],
                ['Gayathri', 'Head of Operations', 'G'],
                ['Midhun Babu', 'Visa Consultant', 'MB'],
                ['Zahra', 'Business Consultant', 'Z'],
                ['Kahleefa', 'Business License Application', 'K'],
                ['Beneta', 'Business License Application', 'B'],
            ];
            $gradients = [
                'linear-gradient(135deg,var(--violet),var(--violet-dark))',
                'linear-gradient(135deg,var(--cyan),var(--cyan-dark))',
                'linear-gradient(135deg,var(--rose),var(--rose-light))',
            ];
            foreach ($team as $i => $member) :
                list($name, $role, $initials) = $member;
                $bg = $gradients[$i % 3];
            ?>
                <div class="value-card fade-up" style="text-align:center;">
                    <div style="width:84px; height:84px; border-radius:50%; margin:0 auto 16px; display:flex; align-items:center; justify-content:center; color:#fff; font-family:var(--font-heading); font-weight:700; font-size:26px; background:<?php echo $bg; ?>;">
                        <?php echo esc_html($initials); ?>
                    </div>
                    <h3 style="margin-bottom:2px;"><?php echo esc_html($name); ?></h3>
                    <div style="font-size:13px; font-weight:600; color:var(--violet);"><?php echo esc_html($role); ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Culture band -->
<section class="section-padding" style="background:var(--bg-light);">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">Our Culture</span>
            <h2>Built on Trust, Speed, and Expertise</h2>
            <p>Our team shares a single goal: to make establishing your business in Bahrain as simple and transparent as possible. We measure our success by your launch.</p>
        </div>
    </div>
</section>

<?php get_footer();
