# Khowatir Logistics

Official multilingual corporate website and freight-quote portal for **Khowatir Logistics** (`khowatirlogistics.com`), built with semantic HTML5, inline CSS3, Vanilla JavaScript, and a PHP contact form handler.

---

## 1. Project Overview

**Khowatir Logistics** is a static-first, 5-language corporate web application designed for global shipping and logistics operations. It presents company services, corporate background, and a localized quote/inquiry workflow across English, Arabic (RTL), Spanish, French, and Chinese.

## 2. Purpose & Objectives

- Present Khowatir Logistics' core freight and customs services to international and regional clients.
- Support seamless multilingual navigation across five languages (`en`, `ar`, `es`, `fr`, `zh`).
- Capture client shipping and freight quote inquiries via a unified backend form endpoint (`send-email.php`) and direct communication channels (WhatsApp, phone, email).
- Deploy cleanly on standard shared hosting (such as Hostinger or cPanel) with zero build pipeline or runtime dependencies.

## 3. Main Features & Functionality

- **5-Language Support**:
  - English (`public_html/`, default LTR)
  - Arabic (`public_html/ar/`, full RTL with `dir="rtl"`)
  - Spanish (`public_html/es/`)
  - French (`public_html/fr/`)
  - Chinese (`public_html/zh/`)
- **Interactive Language Switcher**: Modal language selector (`#langModalOverlay` / `#langModalCard`) accessible from navigation.
- **Light / Dark Theme Toggle**: Persists user preference in `localStorage` (`kl-theme`) and respects `prefers-color-scheme`.
- **Responsive Navigation & Animations**: Sticky scroll-aware navbar, mobile drawer menu, intersection-observer `.fade-up` reveal animations, cursor motion trail, and back-to-top button.
- **Localized Quote & Contact Form**: Client-side email/phone validation (`#contact-form`) submitting via `POST` to `send-email.php`, which detects the source language from `HTTP_REFERER` and returns localized confirmation/error alerts.
- **Direct Contact Channels**: Click-to-call (`tel:+966569393255`), WhatsApp (`wa.me/966569393255`), email (`mailto:contact@khowatirlogistics.com`), and Google Maps location link.

## 4. Technology Stack

| Layer | Technology |
| :--- | :--- |
| **Markup** | HTML5 (20 static pages across 5 locales) |
| **Styling** | Inline CSS3 with CSS Custom Properties (design tokens & dark mode) |
| **Interactivity** | Inline Vanilla JavaScript (ES6+) |
| **Backend Form Handler** | PHP (`public_html/send-email.php` using `mail()`) |
| **Media Assets** | Optimized `.avif` and `.webp` images + `favicon.png` |
| **Hosting Target** | Standard Apache/LiteSpeed/Nginx PHP shared hosting (`public_html/`) |

## 5. Architecture & Project Structure

All CSS and JavaScript are self-contained inside each HTML file (no external `.css` or `.js` bundles).

```text
.
├── .gitignore
├── README.md
├── SECURITY.md
└── public_html/
    ├── index.html              # English Home (default)
    ├── about.html              # English About
    ├── services.html           # English Services
    ├── contact.html            # English Contact / Quote Form
    ├── send-email.php          # PHP POST handler for all 5 language forms
    ├── favicon.png             # Site icon
    ├── images/                 # 16 optimized .avif and .webp assets
    ├── ar/                     # Arabic (RTL) pages (index, about, services, contact)
    ├── es/                     # Spanish pages (index, about, services, contact)
    ├── fr/                     # French pages (index, about, services, contact)
    └── zh/                     # Chinese pages (index, about, services, contact)
```

## 6. Installation Requirements

- **For static preview**: Any modern web browser or local HTTP server.
- **For full form testing**: PHP 8.0+ (with `mail()` / local mail relay configured) or a local PHP environment (e.g., XAMPP, Laragon, Herd, or Docker).
- **No package managers required**: There is no `package.json`, `composer.json`, or build toolchain.

## 7. Setup & Configuration Instructions

1. Clone the repository:
   ```bash
   git clone https://github.com/alkhowatir/khowatir-logistics.git
   cd khowatir-logistics
   ```
2. Review `public_html/send-email.php` if you need to change the recipient (`$to`) or sender (`From:`) email addresses for your hosting domain.

## 8. Environment Variables

This project currently uses **no `.env` files or environment variables**. All configuration is static HTML/CSS/JS and standard PHP `mail()` settings in `php.ini` / hosting MTA.

> If `send-email.php` is later upgraded to use authenticated SMTP (e.g., PHPMailer), store SMTP credentials in environment variables outside `public_html/` and never commit them to Git.

## 9. How to Run Locally

Start PHP's built-in development server pointing at `public_html/` as the document root:

```bash
php -S localhost:8000 -t public_html
```

Then open `http://localhost:8000` in your browser.

*(Note: PHP `mail()` requires a configured local mail server/sendmail or Mailpit to actually deliver messages locally.)*

## 10. How to Build & Deploy

- **Build**: None required (zero build step).
- **Deploy**: Upload the contents of `public_html/` directly to your hosting provider's `public_html` web root (e.g., via Hostinger File Manager, SFTP, or Git deployment).
- Ensure the server has PHP enabled for `send-email.php` and valid SPF/DKIM/DMARC DNS records for `khowatirlogistics.com` so `mail()` submissions are not marked as spam.

## 11. API & Form Endpoint

### `POST /send-email.php`

Handles contact and freight quote submissions from all 5 language `contact.html` pages.

- **Accepted fields** (`application/x-www-form-urlencoded`):
  - `name` (string)
  - `email` (string)
  - `company` (string, optional)
  - `phone` (string, optional)
  - `service` (string)
  - `origin` (string — route)
  - `message` (string)
- **Language detection**: Inspects `$_SERVER['HTTP_REFERER']` for `/ar/`, `/fr/`, `/es/`, or `/zh/` (defaults to `en`).
- **Response**: Returns a JavaScript `alert()` with a localized success or error message and redirects back to the corresponding `contact.html` page. Calling `send-email.php` via `GET` redirects to `contact.html`.

## 12. Dependencies & External Services

No local third-party libraries or npm/Composer packages are installed. External runtime resources loaded by the HTML pages:

- **Google Fonts**: `Cairo` font family (`fonts.googleapis.com` / `fonts.gstatic.com`).
- **FlagCDN**: Language selector flag icons (`https://flagcdn.com/w80/{gb,sa,es,fr,cn}.png`).
- **External Links**: WhatsApp (`wa.me`) and Google Maps (`maps.app.goo.gl`).

## 13. Known Limitations & Outstanding Issues

Observed in the current codebase:

1. **Form Security (`public_html/send-email.php`)**: Currently has no CSRF protection, honeypot, or CAPTCHA/Turnstile verification, and sanitizes `$email` with `FILTER_SANITIZE_EMAIL` without `FILTER_VALIDATE_EMAIL`.
2. **Heading Font Loading**: CSS rules reference `'Syne'` for headings (`h1, h2, h3, h4`), while only `'Cairo'` is loaded from Google Fonts.
3. **Technical SEO Files**: `robots.txt`, `sitemap.xml`, `<link rel="canonical">`, `<link rel="alternate" hreflang="...">`, and JSON-LD structured data are not yet present.
4. **Inline Asset Duplication**: CSS and JavaScript are inlined in each of the 20 HTML files; shared layout updates require updating all language pages.

## 14. Maintenance & Contribution Guidelines

- Keep all 5 language directories (`public_html/`, `ar/`, `es/`, `fr/`, `zh/`) synchronized when updating layout, navigation, or form fields.
- Verify RTL rendering (`public_html/ar/`) after any CSS or layout change.
- Never commit `.env` files, credentials, database dumps, or server logs.
- Use feature/fix branches and pull requests for changes rather than committing directly to `main` once in active maintenance.
