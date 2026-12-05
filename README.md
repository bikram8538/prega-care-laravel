# Prega Care by Dr. Khushboo — Laravel maternity learning website

A responsive, peach-themed Laravel website for Prega Care by Dr. Khushboo for a pregnancy, childbirth, postpartum, breastfeeding and newborn-care course.

## Included

- Home / promotional landing page
- Course curriculum with six modules
- About / approach page featuring Dr. Khushboo Saxena (profile details transcribed from the official Prega Care website)
- Contact page with validated enquiry form
- Privacy and medical disclaimer page
- Responsive navigation and WhatsApp shortcut
- Central brand/contact configuration in `config/motherhood.php`
- Descriptive image ALT text
- No database is required for the basic website

## Requirements

- PHP 8.2+
- Composer 2
- A hosting provider that supports Laravel 12
- PHP extensions required by Laravel 12 (including OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath, Fileinfo)

## Local setup

1. Extract the ZIP.
2. In the project folder run:

   ```bash
   composer install --no-dev --optimize-autoloader
   cp .env.example .env
   php artisan key:generate
   ```

3. Edit `.env` and set:
   - `APP_URL`
   - `MOTHERHOOD_BRAND`
   - `MOTHERHOOD_TAGLINE`
   - `MOTHERHOOD_CONTACT_EMAIL`
   - `MOTHERHOOD_PHONE`
   - `MOTHERHOOD_WHATSAPP` (digits only, include country code, e.g. 919876543210)
   - `MOTHERHOOD_LOCATION`
   - `MOTHERHOOD_INSTRUCTORS`
   - SMTP `MAIL_*` values if you want the contact form to email enquiries

4. Start the local server:

   ```bash
   php artisan serve
   ```

5. Open `http://127.0.0.1:8000`.

## Publish to shared hosting / cPanel

1. Confirm the host supports PHP 8.2+ and Laravel 12, and that Composer is available (or run Composer locally and upload the project including `vendor/`).
2. Upload the project files outside `public_html` where possible.
3. Point the domain document root to the project's `public/` directory. This is the recommended and safest deployment method.
4. If the host forces `public_html` as the document root, upload the contents of Laravel's `public/` folder into `public_html`, keep the application folders one level above it, and update the paths in `public_html/index.php` to point to the actual project location. Do not expose `.env`, `vendor`, `app`, `storage` or other application folders publicly.
5. Set production values in `.env`:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://your-domain.com
   ```
6. Generate a unique app key if one is not already set:
   ```bash
   php artisan key:generate
   ```
7. Ensure `storage/` and `bootstrap/cache/` are writable by the web server.
8. Run:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
9. Configure SMTP in `.env` and set `MOTHERHOOD_CONTACT_EMAIL` to the address that should receive contact form messages. The default is khushboosaxena@gmail.com; SMTP still needs to be configured and tested.

If you update `.env` after caching configuration, run `php artisan config:clear` and then rebuild the cache.

## Easy customization

### Brand, phone, WhatsApp and contact email
Edit `.env` values beginning with `MOTHERHOOD_`. Or edit the defaults in `config/motherhood.php`.

### Text and course modules
Edit these Blade templates:

- `resources/views/pages/home.blade.php`
- `resources/views/pages/course.blade.php`
- `resources/views/pages/about.blade.php`
- `resources/views/pages/contact.blade.php`
- `resources/views/pages/privacy.blade.php`

### Colours, typography and layout
Edit CSS variables at the top of `public/css/site.css`:

```css
:root {
  --peach: #f5d4c8;
  --peach-light: #fff4ef;
  --peach-deep: #d98f7c;
  --terracotta: #b86f5e;
  --ink: #3f3834;
  --cream: #fffaf7;
}
```

### Images and ALT text
Replace the image URLs in the Blade templates with your own licensed/owned image URLs or uploaded local image paths. Keep the `alt` text descriptive and accurate for accessibility and SEO. The current demo uses remote Unsplash image URLs; an internet connection is required to display them. Confirm the chosen image licence and hosting suitability before commercial launch.

## Before going live — important checklist

- The starter configuration uses the Prega Care brand, founder name and contact details published on https://pregacarebydrkhushboo.com. The listed phone/WhatsApp number is +91 92177 57054, email is khushboosaxena@gmail.com, and the listed clinic address is Gastro Liver & Maternity Clinic, First Floor, F-54, above HDFC Bank Beta Plaza, Block B, Beta-1, Greater Noida, Noida, Uttar Pradesh 201310. Confirm all details with the business owner before launch.
- Replace the instructor placeholder with verified names, qualifications, roles and written consent.
- Confirm course topics, lesson availability, pricing, enrolment and refund terms.
- Replace or expand the privacy page to accurately describe your actual data handling and comply with applicable law.
- Configure SMTP and test the contact form end-to-end.
- Review every health-related lesson with appropriately qualified clinicians. Avoid promises of medical outcomes.
- Make clear that the course is educational and does not replace personalised medical care.
- Test the website on mobile, desktop and your actual hosting environment.

## Important medical-content note

The course outline follows the topics in the supplied handwritten notes. The site intentionally avoids prescribing individual diets, supplements, exercise routines, delivery choices, medication, vaccination schedules or infant feeding treatment. Those details need review and approval by qualified professionals and should account for individual circumstances.
