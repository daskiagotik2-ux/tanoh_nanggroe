# Tanoh Nanggroe

Tanoh Nanggroe is a local-products marketplace landing page built with Laravel Blade, Tailwind CSS, Alpine.js, GSAP ScrollTrigger, and Lenis. The landing page is served at `/`; the existing clickable mobile prototype remains available at `/prototype`.

## Run locally

1. Install PHP dependencies with `composer install`.
2. Copy `.env.example` to `.env` and run `php artisan key:generate`. SQLite is the local default; set `DB_DATABASE` to an absolute path if needed.
3. Install frontend dependencies with `npm install`.
4. Build the production assets with `npm run build`.
5. Run `php artisan migrate --seed` to create the database tables and seed the categories/products used on the marketing page.
6. Run `php artisan storage:link` to make uploaded product images publicly accessible.
7. Start the app with `php artisan serve`.

For frontend development, run `npm run dev` in a second terminal alongside `php artisan serve`.

## Hosting and persistent data

The application needs a MySQL-compatible database and persistent object storage in production. A host's local `.env`, filesystem, and database are separate from the local development setup; changing local settings does not move existing data to the host.

### Preserve the existing database

1. Create an empty MySQL database with the hosting provider or a managed database provider.
2. Export the **current local MySQL database, including structure and data**, from phpMyAdmin. Import that export into the empty hosted database. Do not import into a database that already contains these tables, and do not run `migrate:fresh`.
3. Configure the hosted app's environment variables with the hosted database's `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`. Set `DB_CONNECTION=mysql`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` to the public site URL, and set a secure `APP_KEY`.

If creating a brand-new database instead, run `php artisan migrate --force`. The project's default seeder contains demo data and should not be run on a live database.

### Keep uploaded photos available

For production, configure an S3-compatible object-storage service (for example, Cloudflare R2). Create a public bucket for product/QRIS images and a separate **private** bucket for payment proofs. Upload the existing files from `storage/app/public/products` (and `qris`, if configured) to the public bucket with the same relative paths. Upload existing files from `storage/app/public/payment-proofs` to the private bucket under the same relative paths. Keep the bucket credentials private.

Set these hosting environment variables:

```text
FILESYSTEM_DISK=public
FILESYSTEM_PUBLIC_DRIVER=s3
FILESYSTEM_PRIVATE_DRIVER=s3
FILESYSTEM_PUBLIC_URL=https://your-public-image-domain
FILESYSTEM_PUBLIC_VISIBILITY=public
AWS_ACCESS_KEY_ID=your-storage-access-key
AWS_SECRET_ACCESS_KEY=your-storage-secret
AWS_DEFAULT_REGION=auto
AWS_BUCKET=your-public-image-bucket
AWS_PRIVATE_BUCKET=your-private-payment-proof-bucket
AWS_ENDPOINT=https://your-account-id.r2.cloudflarestorage.com
AWS_USE_PATH_STYLE_ENDPOINT=true
```

Use the endpoint, region, credentials, and public image URL supplied by your storage provider. Configure public read access only for the public image bucket; do not make the payment-proof bucket public. Product images use the configured public URL. Payment-proof uploads are stored privately and can only be opened by a signed-in admin. Existing product and payment-proof files must be uploaded separately; importing database rows alone does not move image files.

If using local filesystem storage instead, set both filesystem drivers to `local` and run `php artisan storage:link`. Local files on a host may be erased during redeploy/restart, so use persistent storage for production uploads.

Run database migrations with `php artisan migrate --force` only when deploying new migrations to the hosted database. Build assets with `npm ci` and `npm run build`, then deploy the Laravel app with `public` as the web root.

## Project map

- `app/Http/Controllers/WebController.php` — loads catalog data and each verified shop's own storefront from the database.
- `resources/views/layouts/app.blade.php` — shared page layout, navigation, and footer.
- `resources/views/home.blade.php` — marketing page composition.
- `resources/views/sections/` — reusable section partials.
- `resources/css/landing.css` — responsive visual system and motion-safe styles.
- `resources/js/landing.js` — Alpine.js cart and favorite state, product search, GSAP, ScrollTrigger, and Lenis.
- `resources/views/prototype.blade.php` — eight-screen mobile app prototype.
- `routes/web.php` — `/` marketing page, `/umkm` verified shop directory, `/toko/{shop:slug}` shop-specific storefront, and `/prototype` preview.

## Images and brand assets

Product and lifestyle photography uses optimized Unsplash image URLs. Product image fallbacks are mapped in `WebController`; replace the remote URLs with approved local WebP/AVIF assets when final Pidie product and UMKM photography is available. Merchant cards are illustrative until verified merchant records are connected. Review cards are explicitly placeholders and do not claim to represent real customers.

The six category cards are presentation content. Featured product cards are loaded from the product database. Checkout supports cash on delivery and a manual demo flow for bank transfer and QRIS: buyers upload payment proof, then an admin reviews it from the admin dashboard. This is not a payment-gateway integration and does not automatically verify or collect funds.

Configure manual payment details in the server environment before presenting:

```text
PAYMENT_BANK_NAME=Bank tujuan
PAYMENT_BANK_ACCOUNT_NUMBER=Nomor rekening tujuan
PAYMENT_BANK_ACCOUNT_HOLDER=Nama pemilik rekening
PAYMENT_QRIS_IMAGE=qris/toko.png
```

Place the QRIS image at `storage/app/public/qris/toko.png` and run `php artisan storage:link`. Only use a QRIS issued for the merchant; do not present a placeholder as a real payment code. Merchant profiles and customer reviews remain limited to the data available in the project.

## API

The Laravel API is documented in the route table and protected endpoints use Sanctum bearer tokens. Sample login after seeding:

```text
POST /api/login
{"email":"james.avora@email.com","password":"password"}
```
