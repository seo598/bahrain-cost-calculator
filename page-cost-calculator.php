<?php
/**
 * Template Name: Cost Calculator
 * Recommended page slug: cost-calculator
 *
 * Premium eight-step Bahrain company-formation calculator. All calculations
 * are driven by config/cost-calculator.json and repeated server-side before a
 * quotation request is emailed.
 */

get_header();

$config       = fahdan_calculator_config();
$defaults     = $config['defaults'] ?? [];
$whatsapp     = preg_replace('/[^0-9]/', '', get_theme_mod('fahdan_whatsapp', '+97317343582'));
$phone        = get_theme_mod('fahdan_phone', '+971 3360 2509');
$phone_href   = preg_replace('/[^0-9+]/', '', $phone);
$contact_url  = home_url('/contact/');
$privacy_url  = home_url('/privacy-policy/');
$step_names   = ['Company', 'Activities', 'Office', 'People', 'Services', 'Package', 'Details', 'Result'];
$nationalities = explode('|', 'Afghanistan|Albania|Algeria|Andorra|Angola|Antigua and Barbuda|Argentina|Armenia|Australia|Austria|Azerbaijan|Bahamas|Bahrain|Bangladesh|Barbados|Belarus|Belgium|Belize|Benin|Bhutan|Bolivia|Bosnia and Herzegovina|Botswana|Brazil|Brunei|Bulgaria|Burkina Faso|Burundi|Cabo Verde|Cambodia|Cameroon|Canada|Central African Republic|Chad|Chile|China|Colombia|Comoros|Costa Rica|Croatia|Cuba|Cyprus|Czech Republic|Democratic Republic of the Congo|Denmark|Djibouti|Dominica|Dominican Republic|Ecuador|Egypt|El Salvador|Equatorial Guinea|Eritrea|Estonia|Eswatini|Ethiopia|Fiji|Finland|France|Gabon|Gambia|Georgia|Germany|Ghana|Greece|Grenada|Guatemala|Guinea|Guinea-Bissau|Guyana|Haiti|Honduras|Hungary|Iceland|India|Indonesia|Iran|Iraq|Ireland|Italy|Ivory Coast|Jamaica|Japan|Jordan|Kazakhstan|Kenya|Kiribati|Kuwait|Kyrgyzstan|Laos|Latvia|Lebanon|Lesotho|Liberia|Libya|Liechtenstein|Lithuania|Luxembourg|Madagascar|Malawi|Malaysia|Maldives|Mali|Malta|Marshall Islands|Mauritania|Mauritius|Mexico|Micronesia|Moldova|Monaco|Mongolia|Montenegro|Morocco|Mozambique|Myanmar|Namibia|Nauru|Nepal|Netherlands|New Zealand|Nicaragua|Niger|Nigeria|North Macedonia|Norway|Oman|Pakistan|Palau|Palestine|Panama|Papua New Guinea|Paraguay|Peru|Philippines|Poland|Portugal|Qatar|Republic of the Congo|Romania|Rwanda|Saint Kitts and Nevis|Saint Lucia|Saint Vincent and the Grenadines|Samoa|San Marino|Sao Tome and Principe|Saudi Arabia|Senegal|Serbia|Seychelles|Sierra Leone|Singapore|Slovakia|Slovenia|Solomon Islands|Somalia|South Africa|South Korea|South Sudan|Spain|Sri Lanka|Sudan|Suriname|Sweden|Switzerland|Syria|Taiwan|Tajikistan|Tanzania|Thailand|Timor-Leste|Togo|Tonga|Trinidad and Tobago|Tunisia|Turkey|Turkmenistan|Tuvalu|Uganda|Ukraine|United Arab Emirates|United Kingdom|United States|Uruguay|Uzbekistan|Vanuatu|Vatican City|Venezuela|Vietnam|Yemen|Zambia|Zimbabwe');
?>

<div id="main-content">
    <section class="cc-hero" aria-labelledby="ccHeroTitle">
        <div class="container cc-hero-inner">
            <div class="cc-hero-copy">
                <?php fahdan_calculator_breadcrumbs(); ?>
                <span class="cc-hero-eyebrow"><i aria-hidden="true"></i>Bahrain formation intelligence</span>
                <h1 id="ccHeroTitle">Map your Bahrain business <em>before you commit.</em></h1>
                <p>Configure your company, understand the cost layers, and leave with an executive-ready estimate in BHD or USD.</p>
                <div class="cc-hero-actions">
                    <a class="btn btn-primary" href="#company-cost-calculator" data-cc-start>
                        Build my estimate <?php echo fahdan_calculator_icon('arrow-right'); ?>
                    </a>
                    <a class="btn btn-outline" href="tel:<?php echo esc_attr($phone_href); ?>" data-cc-advisor>
                        <?php echo fahdan_calculator_icon('phone'); ?> Speak to an advisor
                    </a>
                </div>
                <div class="cc-hero-trust" role="list" aria-label="Calculator trust indicators">
                    <span role="listitem"><?php echo fahdan_calculator_icon('check'); ?> 6,000+ companies formed</span>
                    <span role="listitem"><?php echo fahdan_calculator_icon('shield'); ?> No details required</span>
                    <span role="listitem"><?php echo fahdan_calculator_icon('document'); ?> Itemised output</span>
                </div>
                <p class="cc-hero-disclaimer">Indicative planning estimate. Final scope and costs are confirmed in writing.</p>
            </div>
            <div class="cc-hero-proof" role="group" aria-label="Bahrain company formation pathway">
                <div class="cc-console-topline"><span>Bahrain launch route</span><span><i></i> Planning preview</span></div>
                <div class="cc-formation-route">
                    <div class="cc-route-list" role="list" aria-label="Formation workstreams">
                        <button type="button" class="is-active" data-route-stage data-route-agency="MOIC · SIJILAT" data-route-title="Commercial Registration" data-route-copy="Create the company’s legal record and define its legal form through Bahrain’s commercial registration system." data-route-impact="Establishes the CR, company identity and legal structure." aria-pressed="true">
                            <span>01</span><span><small>MOIC · SIJILAT</small><strong>CR & company</strong></span>
                        </button>
                        <button type="button" data-route-stage data-route-agency="LICENSING AUTHORITIES" data-route-title="Activity approvals" data-route-copy="Map the intended business activities and identify any licences or authority approvals required before trading." data-route-impact="Requirements and ownership conditions depend on the selected activity." aria-pressed="false">
                            <span>02</span><span><small>LICENSING</small><strong>Activity licences</strong></span>
                        </button>
                        <button type="button" data-route-stage data-route-agency="ADDRESS · MUNICIPALITY" data-route-title="Registered business address" data-route-copy="Match the activity to an eligible Bahrain address, office or premises option for the company record." data-route-impact="The premises choice changes year-one cost and the renewal forecast." aria-pressed="false">
                            <span>03</span><span><small>ADDRESS</small><strong>Business address</strong></span>
                        </button>
                        <button type="button" data-route-stage data-route-agency="LMRA · WORKFORCE" data-route-title="Workforce planning" data-route-copy="Plan shareholder and employee permit requirements after the company and activity scope are confirmed." data-route-impact="Visa eligibility is confirmed separately; selected visas affect setup and renewal." aria-pressed="false">
                            <span>04</span><span><small>LMRA</small><strong>Workforce permits</strong></span>
                        </button>
                    </div>
                    <div class="cc-route-detail" aria-live="polite">
                        <span id="ccRouteAgency">MOIC · SIJILAT</span>
                        <strong id="ccRouteTitle">Commercial Registration</strong>
                        <p id="ccRouteCopy">Create the company’s legal record and define its legal form through Bahrain’s commercial registration system.</p>
                        <div><small>Plan impact</small><b id="ccRouteImpact">Establishes the CR, company identity and legal structure.</b></div>
                    </div>
                </div>
                <div class="cc-console-signals">
                    <div><span>Legal record</span><strong>CR + licence</strong></div>
                    <div><span>Cost view</span><strong>Setup + renewal</strong></div>
                    <div><span>Privacy</span><strong>No details needed</strong></div>
                </div>
            </div>
        </div>
    </section>

    <?php if (!$config) : ?>
        <section class="cc-unavailable section-padding">
            <div class="container">
                <h2>Calculator temporarily unavailable</h2>
                <p>Please contact a FAHDAN advisor for a tailored company formation estimate.</p>
                <a class="btn btn-primary" href="<?php echo esc_url($contact_url); ?>">Contact FAHDAN</a>
            </div>
        </section>
    <?php else : ?>

    <section class="cc-calculator-section" id="company-cost-calculator" aria-labelledby="ccCalculatorTitle">
        <div class="container">
            <div class="cc-section-intro">
                <div>
                    <span class="section-label">Formation workspace</span>
                    <h2 id="ccCalculatorTitle">Build your setup, one decision at a time.</h2>
                </div>
                <p>Your numbers update instantly. Nothing is submitted until you explicitly request a written quotation.</p>
            </div>

            <nav class="cc-progress" aria-label="Calculator progress">
                <div class="cc-progress-meta">
                    <span id="ccStepCounter">Step 1 of 8</span>
                    <span id="ccProgressPercent">13% complete</span>
                </div>
                <div class="cc-progress-track" aria-hidden="true"><span id="ccProgressFill"></span></div>
                <ol class="cc-progress-list">
                    <?php foreach ($step_names as $index => $name) : ?>
                        <li>
                            <button type="button" class="cc-progress-step<?php echo 0 === $index ? ' is-current' : ''; ?>" data-progress-step="<?php echo esc_attr($index); ?>" <?php echo 0 === $index ? 'aria-current="step"' : 'disabled'; ?>>
                                <span class="cc-progress-number"><?php echo esc_html(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></span>
                                <span class="cc-progress-name"><?php echo esc_html($name); ?></span>
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </nav>

            <div class="cc-layout">
                <div class="cc-workspace">
                    <form id="ccForm" class="cc-form" novalidate>
                        <div class="cc-announcer screen-reader-text" id="ccAnnouncer" role="status" aria-live="polite" aria-atomic="true"></div>

                        <fieldset class="cc-step is-active" data-step="0" aria-labelledby="ccStepTitle0">
                            <legend class="cc-step-heading" tabindex="-1">
                                <span class="cc-step-kicker">Step 01 · Legal structure</span>
                                <span class="cc-step-title" id="ccStepTitle0">What type of company are you setting up?</span>
                                <span class="cc-step-intro">The current calculator does not change the price by legal structure. Your advisor will confirm structure-specific requirements.</span>
                            </legend>
                            <div class="cc-option-grid cc-option-grid--company" role="radiogroup" aria-label="Company type">
                                <?php foreach ($config['companyTypes'] as $type) : ?>
                                    <label class="cc-option-card">
                                        <input type="radio" name="companyType" value="<?php echo esc_attr($type['id']); ?>" <?php checked($type['id'], $defaults['companyType']); ?>>
                                        <span class="cc-option-card-inner">
                                            <span class="cc-option-icon" aria-hidden="true"><?php echo fahdan_calculator_icon('building'); ?></span>
                                            <span class="cc-option-copy">
                                                <strong><?php echo esc_html($type['name']); ?></strong>
                                                <span class="cc-option-badge"><?php echo esc_html($type['badge']); ?></span>
                                                <small><?php echo esc_html($type['description']); ?></small>
                                            </span>
                                            <span class="cc-option-check" aria-hidden="true"><?php echo fahdan_calculator_icon('check'); ?></span>
                                        </span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>

                        <fieldset class="cc-step" data-step="1" aria-labelledby="ccStepTitle1" hidden>
                            <legend class="cc-step-heading" tabindex="-1">
                                <span class="cc-step-kicker">Step 02 · Business activities</span>
                                <span class="cc-step-title" id="ccStepTitle1">Which activities describe your business?</span>
                                <span class="cc-step-intro">Select the closest categories and set the total number of licensed activities. The first <?php echo esc_html($config['government']['includedActivities']); ?> use the existing base licence fee; each additional activity adds BHD <?php echo esc_html(number_format($config['government']['additionalActivityFee'])); ?>.</span>
                            </legend>

                            <div class="cc-activity-toolbar">
                                <div class="cc-search-field">
                                    <label for="ccActivitySearch">Search activity categories</label>
                                    <input type="search" id="ccActivitySearch" placeholder="Search trading, IT, healthcare…" autocomplete="off">
                                </div>
                                <div class="cc-quantity-field">
                                    <span class="cc-control-label" id="ccActivityCountLabel">Licensed activity count</span>
                                    <div class="cc-quantity" data-quantity="activityCount">
                                        <button type="button" data-quantity-action="decrease" aria-label="Decrease licensed activity count">−</button>
                                        <input type="number" id="ccActivityCount" name="activityCount" value="<?php echo esc_attr($defaults['activityCount']); ?>" min="<?php echo esc_attr($config['limits']['activities']['min']); ?>" max="<?php echo esc_attr($config['limits']['activities']['max']); ?>" inputmode="numeric" aria-labelledby="ccActivityCountLabel">
                                        <button type="button" data-quantity-action="increase" aria-label="Increase licensed activity count">+</button>
                                    </div>
                                    <small id="ccActivityFeeNote" aria-live="polite"></small>
                                </div>
                            </div>

                            <div class="cc-activity-filters" role="group" aria-label="Filter activity categories">
                                <button type="button" class="is-active" data-activity-filter="all" aria-pressed="true">All activities</button>
                                <button type="button" data-activity-filter="foreign" aria-pressed="false">100% foreign ownership</button>
                                <button type="button" data-activity-filter="gcc" aria-pressed="false">GCC ownership condition</button>
                            </div>

                            <div class="cc-activity-grid" id="ccActivityGrid">
                                <?php foreach ($config['activities'] as $activity) : ?>
                                    <label class="cc-activity-card" data-activity-rule="<?php echo !empty($activity['gcc']) ? 'gcc' : 'foreign'; ?>" data-activity-search="<?php echo esc_attr(strtolower($activity['name'] . ' ' . $activity['ownership'])); ?>">
                                        <input type="checkbox" name="selectedActivities[]" value="<?php echo esc_attr($activity['id']); ?>">
                                        <span class="cc-activity-card-inner">
                                            <span class="cc-activity-copy">
                                                <strong><?php echo esc_html($activity['name']); ?></strong>
                                                <small><?php echo esc_html($activity['ownership']); ?></small>
                                            </span>
                                            <span class="cc-activity-check" aria-hidden="true"><?php echo fahdan_calculator_icon('check'); ?></span>
                                        </span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <p class="cc-empty-state" id="ccActivityEmpty" hidden>No activity categories match that search.</p>
                            <div class="cc-regulatory-note" id="ccGccNotice" hidden>
                                <?php echo fahdan_calculator_icon('shield'); ?>
                                <p><strong>Ownership condition selected.</strong> One or more chosen categories has an existing GCC-shareholder note. Treat this as an early indicator; FAHDAN will confirm the exact requirement with the relevant authority.</p>
                            </div>
                        </fieldset>

                        <fieldset class="cc-step" data-step="2" aria-labelledby="ccStepTitle2" hidden>
                            <legend class="cc-step-heading" tabindex="-1">
                                <span class="cc-step-kicker">Step 03 · Office</span>
                                <span class="cc-step-title" id="ccStepTitle2">Choose an office arrangement</span>
                                <span class="cc-step-intro">Monthly office rates are annualised in the estimate, matching the current calculator. Availability and final lease terms require confirmation.</span>
                            </legend>
                            <div class="cc-option-grid cc-option-grid--office" role="radiogroup" aria-label="Office arrangement">
                                <?php foreach ($config['offices'] as $office) : ?>
                                    <label class="cc-option-card cc-option-card--compact">
                                        <input type="radio" name="officeId" value="<?php echo esc_attr($office['id']); ?>" <?php checked($office['id'], $defaults['officeId']); ?>>
                                        <span class="cc-option-card-inner">
                                            <span class="cc-option-icon" aria-hidden="true"><?php echo fahdan_calculator_icon('map-pin'); ?></span>
                                            <span class="cc-option-copy">
                                                <strong><?php echo esc_html($office['name']); ?></strong>
                                                <small><?php echo esc_html($office['note']); ?></small>
                                                <span class="cc-cost-impact" data-office-impact="<?php echo esc_attr($office['id']); ?>"></span>
                                            </span>
                                            <span class="cc-option-check" aria-hidden="true"><?php echo fahdan_calculator_icon('check'); ?></span>
                                        </span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>

                        <fieldset class="cc-step" data-step="3" aria-labelledby="ccStepTitle3" hidden>
                            <legend class="cc-step-heading" tabindex="-1">
                                <span class="cc-step-kicker">Step 04 · People</span>
                                <span class="cc-step-title" id="ccStepTitle3">How many people should the estimate cover?</span>
                                <span class="cc-step-intro">The existing calculator applies BHD <?php echo esc_html(number_format($config['people']['shareholderRate'])); ?> per shareholder and BHD <?php echo esc_html(number_format($config['people']['visaRate'])); ?> per employee visa.</span>
                            </legend>
                            <div class="cc-people-grid">
                                <div class="cc-number-card">
                                    <span class="cc-option-icon" aria-hidden="true"><?php echo fahdan_calculator_icon('users'); ?></span>
                                    <div>
                                        <label id="ccShareholderLabel" for="ccShareholders">Company shareholders</label>
                                        <p>Shareholder-related setup cost</p>
                                    </div>
                                    <div class="cc-quantity" data-quantity="shareholders">
                                        <button type="button" data-quantity-action="decrease" aria-label="Decrease shareholder count">−</button>
                                        <input type="number" id="ccShareholders" name="shareholders" value="<?php echo esc_attr($defaults['shareholders']); ?>" min="<?php echo esc_attr($config['limits']['shareholders']['min']); ?>" max="<?php echo esc_attr($config['limits']['shareholders']['max']); ?>" inputmode="numeric" aria-labelledby="ccShareholderLabel">
                                        <button type="button" data-quantity-action="increase" aria-label="Increase shareholder count">+</button>
                                    </div>
                                    <strong class="cc-number-impact" id="ccShareholderImpact"></strong>
                                </div>
                                <div class="cc-number-card">
                                    <span class="cc-option-icon" aria-hidden="true"><?php echo fahdan_calculator_icon('document'); ?></span>
                                    <div>
                                        <label id="ccVisaLabel" for="ccVisas">Employee visas</label>
                                        <p>Employee visa processing</p>
                                    </div>
                                    <div class="cc-quantity" data-quantity="visas">
                                        <button type="button" data-quantity-action="decrease" aria-label="Decrease employee visa count">−</button>
                                        <input type="number" id="ccVisas" name="visas" value="<?php echo esc_attr($defaults['visas']); ?>" min="<?php echo esc_attr($config['limits']['visas']['min']); ?>" max="<?php echo esc_attr($config['limits']['visas']['max']); ?>" inputmode="numeric" aria-labelledby="ccVisaLabel">
                                        <button type="button" data-quantity-action="increase" aria-label="Increase employee visa count">+</button>
                                    </div>
                                    <strong class="cc-number-impact" id="ccVisaImpact"></strong>
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="cc-step" data-step="4" aria-labelledby="ccStepTitle4" hidden>
                            <legend class="cc-step-heading" tabindex="-1">
                                <span class="cc-step-kicker">Step 05 · Additional services</span>
                                <span class="cc-step-title" id="ccStepTitle4">Add only the support you need</span>
                                <span class="cc-step-intro">Each service clearly shows whether it changes this estimate, changes the timeline, or requires a separate quotation.</span>
                            </legend>
                            <div class="cc-service-grid">
                                <?php foreach ($config['services'] as $service) : ?>
                                    <label class="cc-service-card">
                                        <input type="checkbox" name="services[]" value="<?php echo esc_attr($service['id']); ?>">
                                        <span class="cc-service-switch" aria-hidden="true"></span>
                                        <span class="cc-service-copy">
                                            <strong><?php echo esc_html($service['name']); ?></strong>
                                            <small><?php echo esc_html($service['description']); ?></small>
                                        </span>
                                        <span class="cc-service-price cc-status-<?php echo esc_attr(str_replace('_', '-', $service['pricingMode'])); ?>"><?php echo esc_html($service['displayPrice']); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>

                        <fieldset class="cc-step" data-step="5" aria-labelledby="ccStepTitle5" hidden>
                            <legend class="cc-step-heading" tabindex="-1">
                                <span class="cc-step-kicker">Step 06 · FAHDAN support</span>
                                <span class="cc-step-title" id="ccStepTitle5">Choose a professional service package</span>
                                <span class="cc-step-intro">Package fees are one-time professional fees. Government and office costs remain itemised separately.</span>
                            </legend>
                            <div class="cc-package-grid" role="radiogroup" aria-label="Professional service package">
                                <?php foreach ($config['packages'] as $package) : ?>
                                    <label class="cc-package-card">
                                        <input type="radio" name="packageId" value="<?php echo esc_attr($package['id']); ?>" <?php checked($package['id'], $defaults['packageId']); ?>>
                                        <span class="cc-package-card-inner">
                                            <?php if (!empty($package['popular'])) : ?><span class="cc-recommended">Recommended</span><?php endif; ?>
                                            <span class="cc-package-check" aria-hidden="true"><?php echo fahdan_calculator_icon('check'); ?></span>
                                            <strong><?php echo esc_html($package['name']); ?></strong>
                                            <span class="cc-package-price">BHD <?php echo esc_html(number_format($package['fee'])); ?></span>
                                            <small><?php echo esc_html($package['description']); ?></small>
                                            <span class="cc-package-impact" data-package-impact="<?php echo esc_attr($package['id']); ?>"></span>
                                        </span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>

                        <fieldset class="cc-step" data-step="6" aria-labelledby="ccStepTitle6" hidden>
                            <legend class="cc-step-heading" tabindex="-1">
                                <span class="cc-step-kicker">Step 07 · Optional contact details</span>
                                <span class="cc-step-title" id="ccStepTitle6">Save time if you want an official quotation</span>
                                <span class="cc-step-intro">You can view and download the full estimate without sharing personal details. Complete these fields only if you want FAHDAN to contact you.</span>
                            </legend>
                            <div class="cc-demo-notice" id="ccSubmissionNotice" hidden>
                                <strong>Public preview mode</strong>
                                <span>Your details are not transmitted from GitHub Pages. You can finish and download the estimate here, then continue securely on fahdan.com.</span>
                                <a href="<?php echo esc_url($contact_url); ?>">Open FAHDAN contact page <?php echo fahdan_calculator_icon('arrow-right'); ?></a>
                            </div>
                            <div class="cc-contact-grid">
                                <div class="cc-field">
                                    <label for="ccName">Full name <span>Required for quotation</span></label>
                                    <input type="text" id="ccName" name="name" autocomplete="name" maxlength="120" aria-describedby="ccNameError">
                                    <small class="cc-error" id="ccNameError"></small>
                                </div>
                                <div class="cc-field">
                                    <label for="ccEmail">Email address <span>Required for quotation</span></label>
                                    <input type="email" id="ccEmail" name="email" autocomplete="email" maxlength="160" aria-describedby="ccEmailError">
                                    <small class="cc-error" id="ccEmailError"></small>
                                </div>
                                <div class="cc-field">
                                    <label for="ccPhone">International phone <span>Required for quotation</span></label>
                                    <input type="tel" id="ccPhone" name="phone" autocomplete="tel" inputmode="tel" placeholder="+973 1234 5678" maxlength="24" aria-describedby="ccPhoneHint ccPhoneError">
                                    <small id="ccPhoneHint">Include the country code, beginning with +.</small>
                                    <small class="cc-error" id="ccPhoneError"></small>
                                </div>
                                <div class="cc-field">
                                    <label for="ccNationality">Nationality <span>Optional</span></label>
                                    <input type="text" id="ccNationality" name="nationality" list="ccNationalityOptions" autocomplete="country-name" maxlength="100" placeholder="Start typing a country">
                                    <datalist id="ccNationalityOptions">
                                        <?php foreach ($nationalities as $nationality) : ?>
                                            <option value="<?php echo esc_attr($nationality); ?>">
                                        <?php endforeach; ?>
                                    </datalist>
                                </div>
                                <div class="cc-field cc-field--wide">
                                    <label for="ccStartTimeline">When would you like to start? <span>Optional</span></label>
                                    <select id="ccStartTimeline" name="start_timeline">
                                        <option value="">Select a timeframe</option>
                                        <option value="Immediately">Immediately</option>
                                        <option value="Within one month">Within one month</option>
                                        <option value="Within three months">Within three months</option>
                                        <option value="Researching options">Researching options</option>
                                    </select>
                                </div>
                                <div class="cc-field cc-field--wide">
                                    <label for="ccNotes">Notes for your advisor <span>Optional</span></label>
                                    <textarea id="ccNotes" name="notes" rows="4" maxlength="2000" placeholder="Tell us about any special requirements." aria-describedby="ccNotesError"></textarea>
                                    <small class="cc-error" id="ccNotesError"></small>
                                </div>
                                <div class="cc-honeypot" aria-hidden="true">
                                    <label for="ccWebsite">Company website</label>
                                    <input type="text" id="ccWebsite" name="company_website" tabindex="-1" autocomplete="off">
                                </div>
                                <div class="cc-field cc-field--wide cc-consent">
                                    <div class="cc-consent-control">
                                        <input type="checkbox" id="ccConsent" name="consent" value="1" aria-describedby="ccConsentError">
                                        <span><label for="ccConsent">I agree to FAHDAN contacting me about this estimate and accept the</label> <a href="<?php echo esc_url($privacy_url); ?>" target="_blank" rel="noopener">privacy policy</a>. This is not marketing consent.</span>
                                    </div>
                                    <small class="cc-error" id="ccConsentError"></small>
                                </div>
                            </div>
                            <div class="cc-privacy-note">
                                <?php echo fahdan_calculator_icon('shield'); ?>
                                <span>Your contact details are not sent when you continue to the result. They are sent only when you select “Request Official Quotation”.</span>
                            </div>
                        </fieldset>

                        <fieldset class="cc-step cc-result-step" data-step="7" aria-labelledby="ccStepTitle7" hidden>
                            <legend class="screen-reader-text" id="ccStepTitle7">Your Bahrain setup estimate</legend>
                            <div class="cc-result-hero">
                                <span class="cc-step-kicker">Step 08 · Executive estimate</span>
                                <h2 tabindex="-1">Your Bahrain setup estimate</h2>
                                <p>Review the assumptions, download a PDF, or ask FAHDAN to turn this planning estimate into an official written quotation.</p>
                                <div class="cc-result-total">
                                    <small>Estimated setup investment</small>
                                    <strong id="ccResultTotal">—</strong>
                                    <span id="ccResultUsd"></span>
                                </div>
                                <div class="cc-result-metrics">
                                    <div><small>Annual renewal</small><strong id="ccResultRenewal">—</strong></div>
                                    <div><small>Setup timeline</small><strong id="ccResultTimeline">—</strong></div>
                                </div>
                            </div>

                            <div class="cc-result-section">
                                <h3>Selected setup</h3>
                                <dl class="cc-selection-summary" id="ccSelectionSummary"></dl>
                            </div>
                            <div class="cc-result-section">
                                <h3>Itemised cost breakdown</h3>
                                <div class="cc-result-breakdown" id="ccResultBreakdown"></div>
                            </div>
                            <div class="cc-result-section">
                                <h3>Assumptions and exclusions</h3>
                                <ul class="cc-assumptions">
                                    <li>This estimate uses the selections shown above and the calculator configuration version currently published by FAHDAN.</li>
                                    <li>Government fees, approvals, ownership conditions, office availability, documentation and visa eligibility remain subject to confirmation.</li>
                                    <li>Items marked “Quoted separately” are not included in the displayed total.</li>
                                    <li>The USD view is a display conversion; the BHD calculation remains the source amount.</li>
                                </ul>
                            </div>

                            <div class="cc-result-actions">
                                <button type="button" class="btn btn-primary" id="ccRequestQuote"><?php echo fahdan_calculator_icon('document'); ?> Request Official Quotation</button>
                                <button type="button" class="btn btn-outline" id="ccDownloadPdf"><?php echo fahdan_calculator_icon('document'); ?> Download PDF Estimate</button>
                                <a class="btn btn-outline" href="tel:<?php echo esc_attr($phone_href); ?>" data-cc-advisor><?php echo fahdan_calculator_icon('phone'); ?> Speak to an Advisor</a>
                                <a class="btn btn-outline" id="ccResultWhatsApp" href="https://wa.me/<?php echo esc_attr($whatsapp); ?>" target="_blank" rel="noopener"><?php echo fahdan_calculator_icon('whatsapp'); ?> Continue on WhatsApp</a>
                                <a class="btn btn-outline" id="ccEmailEstimate" href="mailto:"><?php echo fahdan_calculator_icon('mail'); ?> Email the Estimate</a>
                                <button type="button" class="btn btn-outline" id="ccEditSelections">Edit Selections</button>
                            </div>
                            <div class="cc-quote-status" id="ccQuoteStatus" role="status" aria-live="polite"></div>
                        </fieldset>

                        <div class="cc-form-nav" id="ccFormNav">
                            <button type="button" class="btn btn-outline" id="ccBack" hidden>Back</button>
                            <button type="button" class="btn btn-primary" id="ccNext">
                                Continue <?php echo fahdan_calculator_icon('arrow-right'); ?>
                            </button>
                        </div>
                    </form>
                </div>

                <aside class="cc-estimate-panel" aria-label="Live estimate">
                    <div class="cc-estimate-card">
                        <div class="cc-build-status">
                            <div class="cc-build-progress" id="ccPanelProgress" aria-hidden="true"><span id="ccPanelProgressValue">13</span></div>
                            <div><span id="ccPanelStep">Decision 01</span><strong id="ccPanelStatus">Legal structure</strong></div>
                            <small>Formation map</small>
                        </div>
                        <div class="cc-estimate-header">
                            <div>
                                <span class="cc-eyebrow">Live investment view</span>
                                <div class="cc-currency-switch" id="ccCurrencySwitch" role="group" aria-label="Estimate currency">
                                    <button type="button" class="is-active" data-currency="BHD" aria-pressed="true">BHD</button>
                                    <button type="button" data-currency="USD" aria-pressed="false">USD</button>
                                </div>
                            </div>
                            <span class="cc-estimate-status"><span></span> Calculated live</span>
                        </div>

                        <div class="cc-estimate-primary" aria-live="polite" aria-atomic="true">
                            <small>Estimated setup investment</small>
                            <strong id="ccTotal">Complete the required selections</strong>
                            <span id="ccAlternateTotal"></span>
                        </div>

                        <div class="cc-cost-mix" role="group" aria-label="Year-one cost composition">
                            <div class="cc-cost-mix-heading">
                                <span>Year-one cost composition</span>
                                <strong id="ccCostMixLead">Calculated from your selections</strong>
                            </div>
                            <div class="cc-cost-mix-bar" id="ccCostMixBar" aria-hidden="true">
                                <i data-cost-segment="government"></i>
                                <i data-cost-segment="office"></i>
                                <i data-cost-segment="people"></i>
                                <i data-cost-segment="support"></i>
                            </div>
                            <div class="cc-cost-mix-key" role="list">
                                <span role="listitem"><i></i><span>Government</span><strong id="ccCostGovernment">—</strong></span>
                                <span role="listitem"><i></i><span>Address</span><strong id="ccCostOffice">—</strong></span>
                                <span role="listitem"><i></i><span>People</span><strong id="ccCostPeople">—</strong></span>
                                <span role="listitem"><i></i><span>FAHDAN & services</span><strong id="ccCostSupport">—</strong></span>
                            </div>
                        </div>

                        <div class="cc-config-snapshot" role="list" aria-label="Current selections">
                            <span role="listitem" id="ccConfigCompany">WLL</span>
                            <span role="listitem" id="ccConfigOffice">Business Center</span>
                            <span role="listitem" id="ccConfigPackage">Executive</span>
                        </div>

                        <div class="cc-estimate-metrics">
                            <div>
                                <small>Annual renewal</small>
                                <strong id="ccRenewal">—</strong>
                            </div>
                            <div>
                                <small>Setup timeline</small>
                                <strong id="ccTimeline">—</strong>
                            </div>
                        </div>

                        <section class="cc-business-file" aria-labelledby="ccBusinessFileTitle">
                            <div class="cc-business-file-heading">
                                <div><small>Bahrain formation file</small><strong id="ccBusinessFileTitle">Your launch requirements</strong></div>
                                <span id="ccReadinessCount">0 mapped · Structure now</span>
                            </div>
                            <div class="cc-requirement-list">
                                <div data-visual-item="legal">
                                    <span class="cc-requirement-code">CR</span>
                                    <span><small>MOIC · Legal form</small><strong id="ccReadinessLegal">WLL</strong></span>
                                    <b class="cc-requirement-state">Now</b>
                                </div>
                                <div data-visual-item="activities">
                                    <span class="cc-requirement-code">01</span>
                                    <span><small>Licensing · Activities</small><strong id="ccReadinessActivities">1 activity · Categories pending</strong></span>
                                    <b class="cc-requirement-state">Next</b>
                                </div>
                                <div data-visual-item="office">
                                    <span class="cc-requirement-code">AD</span>
                                    <span><small>Address · Premises</small><strong id="ccReadinessOffice">Business Center</strong></span>
                                    <b class="cc-requirement-state">Next</b>
                                </div>
                                <div data-visual-item="people">
                                    <span class="cc-requirement-code">PE</span>
                                    <span><small>Ownership · Workforce</small><strong id="ccReadinessPeople">1 shareholder · 0 visas</strong></span>
                                    <b class="cc-requirement-state">Next</b>
                                </div>
                                <div data-visual-item="services">
                                    <span class="cc-requirement-code">SV</span>
                                    <span><small>Tax, bank & compliance</small><strong id="ccReadinessServices">Core setup only</strong></span>
                                    <b class="cc-requirement-state">Next</b>
                                </div>
                                <div data-visual-item="support">
                                    <span class="cc-requirement-code">FA</span>
                                    <span><small>FAHDAN delivery</small><strong id="ccReadinessSupport">Executive support</strong></span>
                                    <b class="cc-requirement-state">Next</b>
                                </div>
                            </div>
                            <p class="cc-business-file-note"><span aria-hidden="true">i</span> Activity, ownership and visa eligibility remain subject to official review.</p>
                        </section>

                        <button type="button" class="cc-breakdown-toggle" id="ccBreakdownToggle" aria-expanded="false" aria-controls="ccBreakdown">
                            <span>Itemised breakdown</span><?php echo fahdan_calculator_icon('chevron-down'); ?>
                        </button>
                        <div class="cc-breakdown" id="ccBreakdown" hidden>
                            <div id="ccBreakdownRows"></div>
                            <div class="cc-breakdown-legend" role="list" aria-label="Breakdown statuses">
                                <span role="listitem"><i class="is-included"></i>Included</span>
                                <span role="listitem"><i class="is-optional"></i>Optional</span>
                                <span role="listitem"><i class="is-quoted"></i>Quoted separately</span>
                            </div>
                        </div>
                        <p class="cc-estimate-disclaimer">Planning estimate only. Final costs remain subject to confirmation.</p>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <div class="cc-mobile-summary" id="ccMobileSummary" aria-hidden="true">
        <div>
            <small>Live setup estimate</small>
            <strong id="ccMobileTotal">—</strong>
        </div>
        <button type="button" class="btn btn-primary" id="ccMobileNext">Continue</button>
    </div>

    <section class="cc-next-section section-padding" aria-labelledby="ccNextTitle">
        <div class="container">
            <div class="section-header">
                <span class="section-label">What happens next</span>
                <h2 id="ccNextTitle">From planning estimate to confirmed proposal</h2>
                <p>Move forward at your pace. The calculator stays useful even if you are not ready to speak with an advisor.</p>
            </div>
            <div class="cc-next-grid">
                <article><span>01</span><h3>Review your estimate</h3><p>Compare the itemised setup and renewal costs, then edit any selection.</p></article>
                <article><span>02</span><h3>Request written confirmation</h3><p>Share your saved selections with FAHDAN only when you are ready for an official quotation.</p></article>
                <article><span>03</span><h3>Confirm requirements</h3><p>An advisor reviews activities, ownership, documents, office and visa eligibility before work begins.</p></article>
            </div>
        </div>
    </section>

    <section class="faq-section section-padding" aria-labelledby="ccFaqTitle">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Calculator questions</span>
                <h2 id="ccFaqTitle">Understand your estimate</h2>
                <p>Clear answers about what the calculator includes and what still requires confirmation.</p>
            </div>
            <?php
            $faqs = [
                ['Is this an official quotation?', 'No. It is an indicative planning estimate based on your selections. FAHDAN confirms the final scope, requirements and costs in writing.'],
                ['What is included in the displayed total?', 'The total combines the configured government fees, selected professional package, annualised office cost, shareholder cost, employee visa cost and VAT registration when selected.'],
                ['Why are some services quoted separately?', 'The current calculator does not assign a fixed price to accounting support or trademark registration. Their scope must be reviewed before a fee can be confirmed.'],
                ['Can I see the estimate without sharing my details?', 'Yes. You can complete the journey, review the result and download a PDF without sending personal information. Details are sent only when you request an official quotation.'],
                ['Why can the final cost differ?', 'Activity approval, ownership conditions, documentation, office availability, visa eligibility and government fee changes can affect the confirmed quotation.'],
            ];
            ?>
            <div class="faq-grid">
                <?php foreach ($faqs as $faq) : ?>
                    <div class="faq-item">
                        <button class="faq-question" type="button" aria-expanded="false"><?php echo esc_html($faq[0]); ?><?php echo fahdan_calculator_icon('chevron-down'); ?></button>
                        <div class="faq-answer"><div class="faq-answer-inner"><?php echo esc_html($faq[1]); ?></div></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php
    $faq_schema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
    foreach ($faqs as $faq) {
        $faq_schema['mainEntity'][] = [
            '@type' => 'Question',
            'name' => $faq[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq[1]],
        ];
    }
    printf('<script type="application/ld+json">%s</script>', wp_json_encode($faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    ?>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
