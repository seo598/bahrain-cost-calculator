# Add the calculator to the FAHDAN WordPress theme

This package adds one page template and its supporting assets. It does not replace FAHDAN's existing theme.

1. Copy these repository paths into the active FAHDAN theme, preserving their folders:
   - `page-cost-calculator.php`
   - `config/cost-calculator.json`
   - `css/cost-calculator.css`
   - `css/cost-calculator-premium.css`
   - `inc/cost-calculator.php`
   - `js/cost-calculator-engine.js`
   - `js/cost-calculator.js`
   - `js/cost-calculator-3d.js`
2. Copy `wordpress/functions-calculator.php` into the theme, for example at `inc/functions-calculator.php`.
3. Add this line to the active theme's `functions.php`:

   ```php
   require_once get_stylesheet_directory() . '/inc/functions-calculator.php';
   ```

4. In WordPress, create a page named **Cost Calculator**, select the **Cost Calculator** template, and use the slug `cost-calculator`.
5. Verify the recipient email, WhatsApp number, phone number, privacy URL, and `wp_mail()` delivery on staging before publishing.

The integration loads calculator assets only on the calculator page. All submitted pricing is recalculated on the server from `config/cost-calculator.json`; browser totals are never trusted.
