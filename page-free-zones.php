<?php
/**
 * Template Name: Free Zones Page
 */
get_header(); ?>

<section class="page-header">
    <div class="container">
        <?php bsb_breadcrumbs(); ?>
        <h1>Bahrain Free Zones</h1>
        <p>Set up your business in Bahrain's designated free zones with customs exemptions, purpose-built infrastructure, and streamlined regulations.</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Free Zone Options</span>
            <h2>Choose the Right Free Zone for Your Business</h2>
            <p>Bahrain's free zones offer distinct advantages depending on your industry. We help you select and set up in the zone that best matches your business needs.</p>
        </div>

        <div class="zones-grid stagger-children">
            <div class="zone-card fade-up">
                <div class="service-icon" style="margin-bottom:16px;"><?php echo bsb_icon('building'); ?></div>
                <h3>Bahrain International Investment Park (BIIP)</h3>
                <p>The premier industrial and light manufacturing free zone in Bahrain, offering world-class infrastructure and logistics connectivity.</p>
                <div class="zone-benefits">
                    <div class="zone-benefit"><?php echo bsb_icon('check'); ?> 100% foreign ownership</div>
                    <div class="zone-benefit"><?php echo bsb_icon('check'); ?> Zero customs duty on imports/exports</div>
                    <div class="zone-benefit"><?php echo bsb_icon('check'); ?> Ready-built industrial facilities</div>
                    <div class="zone-benefit"><?php echo bsb_icon('check'); ?> Strategic location near port & airport</div>
                    <div class="zone-benefit"><?php echo bsb_icon('check'); ?> Long-term land leases available</div>
                </div>
                <div style="margin-top:20px; padding-top:16px; border-top:1px solid var(--border);">
                    <strong style="font-size:13px; color:var(--text-light);">Best for:</strong>
                    <span style="font-size:13px; color:var(--text);">Manufacturing, industrial, logistics, and warehousing businesses</span>
                </div>
            </div>

            <div class="zone-card fade-up">
                <div class="service-icon" style="margin-bottom:16px;"><?php echo bsb_icon('globe'); ?></div>
                <h3>Bahrain Logistics Zone (BLZ)</h3>
                <p>Located adjacent to Khalifa Bin Salman Port, BLZ is purpose-built for distribution, warehousing, and supply chain operations serving the GCC.</p>
                <div class="zone-benefits">
                    <div class="zone-benefit"><?php echo bsb_icon('check'); ?> Direct port and airport access</div>
                    <div class="zone-benefit"><?php echo bsb_icon('check'); ?> Customs-bonded warehousing</div>
                    <div class="zone-benefit"><?php echo bsb_icon('check'); ?> Multi-modal transport links</div>
                    <div class="zone-benefit"><?php echo bsb_icon('check'); ?> Gateway to Saudi Arabia via causeway</div>
                    <div class="zone-benefit"><?php echo bsb_icon('check'); ?> Flexible lease and build-to-suit options</div>
                </div>
                <div style="margin-top:20px; padding-top:16px; border-top:1px solid var(--border);">
                    <strong style="font-size:13px; color:var(--text-light);">Best for:</strong>
                    <span style="font-size:13px; color:var(--text);">Logistics, distribution, e-commerce fulfillment, and trade businesses</span>
                </div>
            </div>

            <div class="zone-card fade-up">
                <div class="service-icon" style="margin-bottom:16px;"><?php echo bsb_icon('rocket'); ?></div>
                <h3>Bahrain FinTech Bay</h3>
                <p>The MENA region's leading fintech hub, offering a unique ecosystem with CBB regulatory sandbox access and a vibrant community of innovators.</p>
                <div class="zone-benefits">
                    <div class="zone-benefit"><?php echo bsb_icon('check'); ?> CBB regulatory sandbox access</div>
                    <div class="zone-benefit"><?php echo bsb_icon('check'); ?> Fintech community and networking</div>
                    <div class="zone-benefit"><?php echo bsb_icon('check'); ?> Mentorship and acceleration programs</div>
                    <div class="zone-benefit"><?php echo bsb_icon('check'); ?> Co-working and office spaces</div>
                    <div class="zone-benefit"><?php echo bsb_icon('check'); ?> Crypto-asset licensing pathway</div>
                </div>
                <div style="margin-top:20px; padding-top:16px; border-top:1px solid var(--border);">
                    <strong style="font-size:13px; color:var(--text-light);">Best for:</strong>
                    <span style="font-size:13px; color:var(--text);">Fintech startups, payment platforms, blockchain companies, and digital banking</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Comparison -->
<section class="section-padding" style="background:var(--bg-light);">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Comparison</span>
            <h2>Free Zone vs. Mainland Company</h2>
            <p>Understanding the key differences helps you choose the right setup for your business goals.</p>
        </div>

        <div style="max-width:900px; margin:0 auto; overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; background:var(--bg); border-radius:var(--radius-lg); overflow:hidden; box-shadow:var(--shadow-sm);">
                <thead>
                    <tr style="background:var(--primary);">
                        <th style="padding:16px 24px; text-align:left; color:var(--text-white); font-size:14px; font-weight:600;">Feature</th>
                        <th style="padding:16px 24px; text-align:center; color:var(--text-white); font-size:14px; font-weight:600;">Free Zone</th>
                        <th style="padding:16px 24px; text-align:center; color:var(--text-white); font-size:14px; font-weight:600;">Mainland</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $rows = [
                        ['Foreign Ownership', '100%', '100% (most sectors)'],
                        ['Customs Duty', 'Exempt', 'Standard rates apply'],
                        ['Trade with Local Market', 'Through agent/distributor', 'Direct — no restrictions'],
                        ['Office Requirement', 'Within free zone', 'Any commercial address'],
                        ['Visa Allocation', 'Based on space/activity', 'Based on office size'],
                        ['Setup Timeline', '2-4 weeks', '1-3 weeks'],
                        ['Government Fees', 'Zone-specific fees', 'Standard MOICT fees'],
                        ['Best For', 'Import/export, manufacturing', 'Services, retail, consulting'],
                    ];
                    foreach ($rows as $i => $row) :
                        $bg = ($i % 2 === 0) ? 'var(--bg)' : 'var(--bg-light)';
                    ?>
                        <tr style="background:<?php echo $bg; ?>;">
                            <td style="padding:14px 24px; font-size:14px; font-weight:600; color:var(--primary); border-bottom:1px solid var(--border);"><?php echo esc_html($row[0]); ?></td>
                            <td style="padding:14px 24px; font-size:14px; text-align:center; color:var(--text); border-bottom:1px solid var(--border);"><?php echo esc_html($row[1]); ?></td>
                            <td style="padding:14px 24px; font-size:14px; text-align:center; color:var(--text); border-bottom:1px solid var(--border);"><?php echo esc_html($row[2]); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="text-align:center; margin-top:40px;">
            <p style="color:var(--text-light); font-size:16px; margin-bottom:20px;">Not sure which option is right for you?</p>
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-primary btn-lg">
                Get Expert Advice
                <span class="btn-icon"><?php echo bsb_icon('arrow-right'); ?></span>
            </a>
        </div>
    </div>
</section>

<?php get_footer();
