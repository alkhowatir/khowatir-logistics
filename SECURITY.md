# Security Policy

## Reporting a Vulnerability

If you discover a security vulnerability in the **Khowatir Logistics** website or its form handler (`public_html/send-email.php`), please report it responsibly by contacting:

- **Email**: `contact@khowatirlogistics.com`

Please do not open public GitHub issues for sensitive security vulnerabilities.

## Scope & Security Notes

- This repository contains static HTML/CSS/JS pages and a PHP form handler (`public_html/send-email.php`).
- No credentials, API keys, or secrets should ever be committed to this repository.
- When deploying `send-email.php` to production, ensure server-level protections (rate limiting, spam filtering, and proper SPF/DKIM/DMARC records) are configured.
