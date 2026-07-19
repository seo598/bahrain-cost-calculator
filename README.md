# FAHDAN Bahrain Company Formation Cost Calculator

An eight-step Bahrain company-formation cost calculator designed for FAHDAN, with a standalone GitHub Pages preview and a focused WordPress integration package.

**Live demo:** https://seo598.github.io/bahrain-cost-calculator/

## What is included

- Eight guided steps: company, activities, office, people, services, package, details and result.
- A live BHD/USD estimate with itemised setup, recurring and annual-renewal costs.
- One shared pricing source at `config/cost-calculator.json`, used by the browser engine and the PHP quotation endpoint.
- A motion-aware, selection-responsive 3D formation tower with a semantic fallback.
- A premium formation workspace with live decision progress, responsive configuration signals, and an executive result experience.
- Optional contact details, secure server-side recalculation, nonce validation, sanitisation, honeypot and rate limiting.
- PDF, email, WhatsApp and advisor handoffs with explicit failure fallbacks.
- Responsive, keyboard-accessible and reduced-motion-aware UI.
- SEO title, description and FAQ structured data in the WordPress implementation.

## WordPress installation

This repository is not a replacement theme. Follow [`wordpress/README.md`](wordpress/README.md) to add the calculator to FAHDAN's existing WordPress theme, then create a page using the **Cost Calculator** template with the recommended slug `cost-calculator`.

Production quotation requests are securely recalculated by `inc/cost-calculator.php` and sent through WordPress `wp_mail()`. Verify the production site's mail delivery and contact settings before launch.

## Pricing integrity

The calculator preserves the audited production rules, including the BHD 471 government base, activity fees after the first three activities, annualised office costs, package fees, shareholder and visa costs, VAT registration, renewal costs and BHD/USD conversion. Services without a fixed production price remain quoted separately and are excluded from the automatic total.

## Development

```bash
npm install
npm test
npm run build:demo
```

`npm run build:demo` renders `page-cost-calculator.php` into `index.html` through PHP WebAssembly. The Pages demo deliberately does not transmit personal details; official quotation submission remains a WordPress-only integration.

## Validation

The automated suite includes engine tests, static accessibility and integration contracts, and an exhaustive production-parity sweep across 384,000 supported input combinations.
