# QR & Barcode Generator

Part of [TechZeeLad](https://github.com/TechZeeLad), built on the shared TZL kit (same admin portal, footer, policy pages, health check and design as Fonts, Icons and Assignment Cover Generator).

A free, open-source, self-hosted **QR code and barcode generator**. Plain PHP, no framework, no database, no tracking. Codes are *static*: they encode your content directly, nothing is redirected through a server and nothing is stored.

## Features
- **QR codes:** versions 1-40, error correction L/M/Q/H, foreground/background/eye colours, gradient, module shapes (square, rounded, dots), eye shapes, frame, caption, centre logo (switches to level H automatically)
- **QR content helpers:** text/URL, Wi-Fi, email, phone, SMS, location, contact (vCard)
- **Barcodes:** Code 128, Code 39, EAN-13, EAN-8, UPC-A, Interleaved 2 of 5, ITF-14, Codabar, MSI Plessey, Pharmacode (check digits added automatically)
- **Export:** SVG, PNG, copy to clipboard
- **Admin portal** at `/admin` (site settings, pages, statistics, backups, health), `/health`, `/sitemap.xml`, `/robots.txt`, PWA manifest
- **Open API:** `POST /api` with the form fields returns an SVG (CORS controlled in Admin > Security)

## Run it
```bash
cp .env.example .env              # set TZL_CONTACT_EMAIL, TZL_BASE_URL ...
docker compose up -d --build      # http://localhost:1026
docker compose logs                # first start prints the admin password once
```
Without Docker (PHP 8.1+ with mbstring): `php bin/seed.php && php -S localhost:8080 -t public public/index.php`

## Settings
Everything is an environment variable. See `.env.example` and `tzl-kit/GUIDE.md` section 6: brand (`TZL_BRAND_NAME`, `TZL_BRAND_HANDLE`, `TZL_BRAND_DOMAIN`), `TZL_CONTACT_EMAIL`, `TZL_ROOT_DOMAIN`, and any admin setting as `TZL_<SETTING>`.

## Project layout
```
src/Qr.php        QR encoder (own implementation, byte mode)
src/Barcode.php   1D barcode encoders
src/Render.php    SVG output and styling
src/Tzl/          shared kit (copied, never edited here: use tzl-kit/tools/sync-kit.sh)
views/            generator page
public/           index.php (front controller), assets/
bin/              seed.php (first-run admin), selftest.php
```

## Not included yet
Data Matrix, PDF417, Aztec, Code 93, UPC-E, QR numeric/alphanumeric/Kanji modes. Always test printed codes with a real scanner.

## License
[GNU AGPL-3.0](LICENSE). If you run a modified version as a network service, offer its source to your users.
