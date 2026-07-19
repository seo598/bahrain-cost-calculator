<?php
/**
 * Template Name: Contact Page
 */
get_header(); ?>

<section class="page-header">
    <div class="container">
        <?php bsb_breadcrumbs(); ?>
        <h1>Contact Us</h1>
        <p>Get a free consultation with our business setup experts. We respond within 24 hours.</p>
    </div>
</section>

<section class="contact-section section-padding">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <h2>Let's Discuss Your Business Plans</h2>
                <p>Whether you're ready to incorporate or just exploring options, our team is here to provide expert guidance tailored to your needs.</p>

                <div class="contact-details">
                    <div class="contact-detail">
                        <div class="contact-detail-icon"><?php echo bsb_icon('phone'); ?></div>
                        <div>
                            <h4>Phone</h4>
                            <a href="tel:<?php echo esc_attr(get_theme_mod('bsb_phone', '+973 1234 5678')); ?>">
                                <?php echo esc_html(get_theme_mod('bsb_phone', '+973 1234 5678')); ?>
                            </a>
                        </div>
                    </div>
                    <div class="contact-detail">
                        <div class="contact-detail-icon"><?php echo bsb_icon('mail'); ?></div>
                        <div>
                            <h4>Email</h4>
                            <a href="mailto:<?php echo esc_attr(get_theme_mod('bsb_email', 'info@businessetupbahrain.com')); ?>">
                                <?php echo esc_html(get_theme_mod('bsb_email', 'info@businessetupbahrain.com')); ?>
                            </a>
                        </div>
                    </div>
                    <div class="contact-detail">
                        <div class="contact-detail-icon"><?php echo bsb_icon('map-pin'); ?></div>
                        <div>
                            <h4>Office</h4>
                            <p><?php echo esc_html(get_theme_mod('bsb_address', 'Diplomatic Area, Manama, Kingdom of Bahrain')); ?></p>
                        </div>
                    </div>
                    <div class="contact-detail">
                        <div class="contact-detail-icon" style="background:rgba(37,211,102,0.1);">
                            <svg style="width:22px;height:22px;color:#25D366;" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </div>
                        <div>
                            <h4>WhatsApp</h4>
                            <a href="https://wa.me/<?php echo esc_attr(get_theme_mod('bsb_whatsapp', '+97312345678')); ?>" target="_blank" rel="noopener">
                                Chat with us on WhatsApp
                            </a>
                        </div>
                    </div>
                </div>

                <div style="background:var(--bg-light); border-radius:var(--radius-md); padding:20px; border:1px solid var(--border);">
                    <h4 style="font-size:15px; margin-bottom:8px;"><?php echo bsb_icon('clock'); ?> Business Hours</h4>
                    <p style="font-size:14px; color:var(--text-light); margin-bottom:0;">
                        Sunday - Thursday: 8:00 AM - 5:00 PM<br>
                        Friday - Saturday: Closed<br>
                        <span style="color:var(--secondary); font-weight:600;">WhatsApp: Available 7 days a week</span>
                    </p>
                </div>
            </div>

            <div class="contact-form-card">
                <h3 style="margin-bottom:4px;">Get a Free Consultation</h3>
                <p style="color:var(--text-light); font-size:14px; margin-bottom:24px;">Fill in the form below and our team will get back to you within 24 hours.</p>

                <form id="bsb-contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact-name">Full Name *</label>
                            <input type="text" id="contact-name" name="name" required placeholder="Your full name">
                        </div>
                        <div class="form-group">
                            <label for="contact-email">Email Address *</label>
                            <input type="email" id="contact-email" name="email" required placeholder="your@email.com">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact-phone">Phone / WhatsApp</label>
                            <input type="tel" id="contact-phone" name="phone" placeholder="+973 XXXX XXXX">
                        </div>
                        <div class="form-group">
                            <label for="contact-service">Service Needed</label>
                            <select id="contact-service" name="service">
                                <option value="">Select a service...</option>
                                <option value="Company Formation">Company Formation</option>
                                <option value="Commercial Registration">Commercial Registration</option>
                                <option value="Visa & Immigration">Visa & Immigration</option>
                                <option value="PRO Services">PRO Services</option>
                                <option value="Corporate Banking">Corporate Banking</option>
                                <option value="Free Zone Setup">Free Zone Setup</option>
                                <option value="Compliance & Legal">Compliance & Legal</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="contact-message">Tell us about your project *</label>
                        <textarea id="contact-message" name="message" required placeholder="Brief description of your business plans, preferred entity type, timeline, etc."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg">
                        Send Message
                        <span class="btn-icon"><?php echo bsb_icon('arrow-right'); ?></span>
                    </button>

                    <div id="form-status" style="margin-top:16px; font-size:14px; display:none;"></div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section style="height:400px; background:var(--bg-light); display:flex; align-items:center; justify-content:center; border-top:1px solid var(--border);">
    <div style="text-align:center; color:var(--text-light);">
        <div style="font-size:48px; margin-bottom:12px;"><?php echo bsb_icon('map-pin'); ?></div>
        <p style="font-size:15px;">Embed your Google Map here<br>
        <code style="font-size:12px; background:var(--bg); padding:4px 8px; border-radius:4px; border:1px solid var(--border);">Appearance > Customize > Contact</code></p>
    </div>
</section>

<?php get_footer();
