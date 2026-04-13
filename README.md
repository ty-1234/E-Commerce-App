# PHP E-Commerce App (MVP)

A practical starter e-commerce app using PHP + MySQL.
<img width="1914" height="909" alt="image" src="https://github.com/user-attachments/assets/402acbc7-6548-41fb-9ebf-2f49545937e8" />

## Features included
- Product catalog with category filter, search, sorting, pagination
- Cart with quantity updates, subtotal/tax/shipping/total
- Checkout (guest or signed-in), order placement, payment method selection
- User registration/login/logout + password hashing
- Forgot-password flow with token-based reset
- User order history and reorder
- Admin product CRUD + order status updates

## Tech
- PHP 8+
- MySQL 8+
- Bootstrap 5 (CDN)

## Quick start
1. Copy env file:
   - `copy .env.example .env`
2. Create DB and import schema (choose one):
   - **Option A (recommended)**: `php .\scripts\init-db.php`
   - **Option B**: `mysql -u root -p < database/schema.sql`
3. Start server (choose one):
   - **Option A (recommended)**: `php -S localhost:8000 serve.php`
   - **Option B**: `php -S localhost:8000 -t public`
4. Open:
   - `http://localhost:8000`

## Admin access
- Register a user from `/?route=register`.
- Promote that user to admin in MySQL:
  - `UPDATE users SET role='admin' WHERE email='your-email@example.com';`

## Notes
- Payment integration is scaffolded as selectable methods (`stripe`, `paypal`, `cod`) with safe stubs.
- For real Stripe/PayPal usage, add SDK calls in `src/Services/PaymentService.php`.
- Product images are local files under `public/assets/products`.
- You can upload real product photos from `/?route=admin-products` (stored in `public/uploads/products`).
 - Ensure your `.env` `DB_NAME` matches the schema (default: `ecommerce_app`).

## Bulk product image import
1. Put your real product photos in `imports/product-images`.
2. Name files either:
   - `ID.jpg` (example: `1.jpg`, `17.png`)
   - `ID-any-name.jpg` (example: `5-keyboard.webp`)
   - `product-slug.jpg` (example: `wireless-headphones.jpg`)
3. Run:
   - `powershell -ExecutionPolicy Bypass -File .\scripts\bulk-import-product-images.ps1`
4. Optional dry-run first:
   - `powershell -ExecutionPolicy Bypass -File .\scripts\bulk-import-product-images.ps1 -DryRun`

The script copies images to `public/assets/products` and updates `products.image_url` in MySQL.
