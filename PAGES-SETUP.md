# Business Setup Bahrain — Pages Setup Guide

These page **templates** ship with the theme, but WordPress only shows them once you
create matching **Pages** in the admin. Create each page below in
**Dashboard → Pages → Add New**, set the **slug** (Permalink) and **Parent**
(Page Attributes → Parent) exactly as shown, then publish.

> Templates apply automatically by slug (`page-{slug}.php`). You usually do **not**
> need to pick a template manually — just match the slug. Each template is also
> listed under **Page Attributes → Template** if you ever need to assign it by hand.

After creating the pages, go to **Settings → Permalinks → Save** once to flush
rewrite rules so the URLs resolve.

---

## 1. Services (parent + 6 children)

| Page Title | Slug | Parent | Template | Final URL |
|---|---|---|---|---|
| Services | `services` | — | Services Page | `/services/` |
| Company Formation | `company-formation` | Services | Service — Company Formation | `/services/company-formation/` |
| Commercial Registration | `commercial-registration` | Services | Service — Commercial Registration | `/services/commercial-registration/` |
| Visa & Immigration | `visa-processing` | Services | Service — Visa & Immigration | `/services/visa-processing/` |
| PRO Services | `pro-services` | Services | Service — PRO Services | `/services/pro-services/` |
| Corporate Banking | `corporate-banking` | Services | Service — Corporate Banking | `/services/corporate-banking/` |
| Free Zone Setup | `free-zone-setup` | Services | Service — Free Zone Setup | `/services/free-zone-setup/` |

## 2. Industries (parent + 6 children)

| Page Title | Slug | Parent | Template | Final URL |
|---|---|---|---|---|
| Industries | `industries` | — | Industries Overview | `/industries/` |
| Trading & Distribution | `trading-distribution` | Industries | Industry — Trading & Distribution | `/industries/trading-distribution/` |
| Technology & IT | `technology-it` | Industries | Industry — Technology & IT | `/industries/technology-it/` |
| Healthcare & Medical | `healthcare-medical` | Industries | Industry — Healthcare & Medical | `/industries/healthcare-medical/` |
| Real Estate & Construction | `real-estate-construction` | Industries | Industry — Real Estate & Construction | `/industries/real-estate-construction/` |
| Hospitality & Tourism | `hospitality-tourism` | Industries | Industry — Hospitality & Tourism | `/industries/hospitality-tourism/` |
| Retail & E-commerce | `retail-ecommerce` | Industries | Industry — Retail & E-commerce | `/industries/retail-ecommerce/` |

## 3. Pricing, Resources & FAQ (top-level)

| Page Title | Slug | Parent | Template | Final URL |
|---|---|---|---|---|
| Pricing | `pricing` | — | Pricing | `/pricing/` |
| Resources | `resources` | — | Resources Hub | `/resources/` |
| FAQ | `faq` | — | FAQ Hub | `/faq/` |

## 4. About sub-pages (top-level; grouped under the About menu)

| Page Title | Slug | Parent | Template | Final URL |
|---|---|---|---|---|
| Why Choose Us | `why-choose-us` | — | Why Choose Us | `/why-choose-us/` |
| Our Process | `our-process` | — | Our Process | `/our-process/` |
| Our Team | `our-team` | — | Our Team | `/our-team/` |

## 5. Already-existing pages (confirm these exist)

| Page Title | Slug | Template | Final URL |
|---|---|---|---|
| About Us | `about` | About Page | `/about/` |
| Contact Us | `contact` | Contact Page | `/contact/` |
| Free Zones | `free-zones` | Free Zones Page | `/free-zones/` |
| Blog | `blog` | (Posts page — set in Settings → Reading) | `/blog/` |

---

## Notes & content to personalise

- **Team page** (`page-our-team.php`) uses placeholder names/initials — replace with
  your real team and add photos via the editor.
- **Pricing** figures in `page-pricing.php` are indicative — update the prices and
  package contents to your actual offer.
- **Phone, email, address, social links, WhatsApp** are pulled from
  **Appearance → Customize → Contact Information / Social Media**.
- **Privacy Policy** (`/privacy-policy/`) and **Terms** (`/terms/`) are linked in the
  footer — create them as normal pages using the default template and add your text.
- Every service/industry page outputs **FAQ schema (JSON-LD)** automatically for rich
  results. The pages also reuse the homepage's animations, so no extra setup is needed.
