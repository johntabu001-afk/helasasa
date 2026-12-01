# HELASASA — Laravel 12 starter application

A Laravel 12 foundation for a Kenya-focused sponsored-video reward platform. This package is a **working starter codebase**, not a production-audited payment platform. Test on staging and complete the hardening checklist before handling real money.

## Requirements
- PHP 8.2+ (Spaceship shared hosting currently lists PHP 8.0–8.5; choose PHP 8.2+ in cPanel)
- MySQL/MariaDB, Composer 2, OpenSSL, PDO MySQL, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath, Fileinfo
- SSH/Terminal strongly recommended
- HTTPS enabled

## Local installation
1. Extract this folder.
2. Run `composer install`.
3. Copy `.env.example` to `.env`.
4. Create a MySQL database and set DB_DATABASE, DB_USERNAME and DB_PASSWORD.
5. Run `php artisan key:generate`.
6. Run `php artisan migrate --seed`.
7. Run `php artisan serve` and visit the local URL.
8. Configure mail delivery and verify email addresses. Verified email is required for the authenticated dashboard and withdrawals.
9. Create an administrator account using the seeder environment variables below, then remove those bootstrap credentials from the environment after setup.

For initial admin seed set:
`HELASSA_ADMIN_EMAIL=admin@example.com`
`HELASSA_ADMIN_PHONE=2547XXXXXXXX`
`HELASSA_ADMIN_PASSWORD=Use-A-Long-Unique-Password`
Then run `php artisan db:seed`. Do not leave a default admin password in production.

## Video upload / content setup
This starter expects video files under `storage/app/public/videos` and a relative `video_path` such as `videos/campaign.mp4`. Upload through a protected admin workflow (not supplied in this starter) and store only validated MP4 files. Create each video and exactly three questions using the database/admin tooling. `correct_option` is a zero-based option index. Set `duration_seconds` to the true media duration and reward amount in whole KES.

For a local test:
- `php artisan storage:link`
- create a Video record with status `active`, `duration_seconds`, `reward_amount`, and `video_path`
- create exactly three VideoQuestion records with options JSON and correct_option values.

## Roles
`admin`, `viewer`, `client`. Register creates viewer accounts. Admin/client accounts should be provisioned by a trusted administrator using a secure command or database operation; never expose public role selection.

## Deploying to Spaceship shared hosting
1. In Spaceship Hosting Manager, open Manage → Advanced → PHP and select PHP 8.2 or newer. Enable required extensions.
2. Enable SSH in Hosting Manager → Advanced → Other tools → Manage SSH. SSH is off by default on Spaceship shared hosting. Use the displayed host/port/user.
3. Create a MySQL database and database user in cPanel; grant all privileges.
4. Upload the Laravel project **outside** `public_html`, e.g. `/home/CPANELUSER/helasasa`.
5. Configure the domain document root to `/home/CPANELUSER/helasasa/public` if your plan permits changing it. If not, ask Spaceship support about addon-domain document-root support; do not expose the Laravel project root.
6. SSH into the account; from the project directory run:
   ```
   composer install --no-dev --optimize-autoloader
   cp .env.example .env
   php artisan key:generate
   php artisan migrate --force
   php artisan storage:link
   php artisan optimize
   ```
7. Edit `.env` with production database, URL and mail values. Set `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, `HELASSA_IP_STRICT=false`. Never upload `.env` into the public web root.
8. Ensure `storage` and `bootstrap/cache` are writable by the PHP process. Enable HTTPS and test login, verification, playback and wallet flows.
9. Add a cPanel Cron Job every minute:
   `* * * * * cd /home/CPANELUSER/helasasa && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1`
   Confirm the correct PHP CLI path with Spaceship.
10. For shared hosting, use database/file queues or synchronous jobs. Do not rely on Supervisor/long-running queue workers unless your plan supports them.

If your main domain is fixed to `public_html`, do not simply upload all Laravel files there. The safe fallback is to keep the app above `public_html` and copy only `public/` contents into `public_html`, then carefully update `public_html/index.php` to point to the private app's `vendor/autoload.php` and `bootstrap/app.php`. Keep `.env`, `app`, `vendor`, `storage`, and config outside public_html.

## Important security and product limitations to close before launch
- The viewing controller enforces server timestamps, minimum elapsed duration and round sequence. Browser `watched_seconds` is an additional signal only; it is not proof that a human watched attentively. Use signed playback events/HLS tokenization or a managed video platform for stronger controls.
- IP address is not a person. Strict one-account-per-IP is OFF by default because homes, schools, offices and mobile carrier NAT share IP addresses. Prefer verified phone/email + device registration + risk scoring. Do not automatically ban all users behind a shared IP.
- Device hash in this starter is based on User-Agent and is not a durable hardware identity. Add a privacy-reviewed device attestation/fingerprint provider and device management UI before production.
- VPN/proxy detection is not implemented as a vendor-specific integration. Configure a reputable IP intelligence API, implement its response mapping, caching and false-positive appeal path. Never treat browser geolocation or user-supplied location labels as authoritative. The current location check is a placeholder and must be replaced with a server-side IP geolocation provider and/or consent-based browser coordinates validated for accuracy.
- Add CAPTCHA (Turnstile/reCAPTCHA) to registration/login and a post-video challenge before opening another video. Configure provider secrets server-side. Current code does not claim to defeat bots.
- Add admin CRUD screens for videos/questions/clients/users, moderation, fraud review, withdrawal approval/rejection, CSV/PDF reporting, audit logs and a secure password-reset/email verification UI.
- Add per-video concurrency/idempotency locks, reward ledger reconciliation, withdrawal refund handling, rate limits, monitoring, backups and security testing.
- This starter's quiz flow marks a failed session failed; retry policy requires a new session workflow. Add that workflow before production.
- Review Kenyan data protection obligations (ODPC), privacy notice, retention/deletion policy, age eligibility, tax/accounting and terms for a paid-reward service.

## Wallet and M-Pesa
Wallet amounts are stored as whole KES units. Earnings are ledger entries created inside a database transaction. Withdrawal requests reserve the amount by decrementing balance and creating a pending ledger row. Build admin approve/reject actions with a transactional refund on rejection.

`app/Services/MpesaService.php` contains a credential-driven Daraja STK Push service skeleton. Credentials are empty by default. Before enabling:
1. Register a Safaricom Daraja app and configure sandbox credentials.
2. Implement an authenticated/validated callback endpoint, persist `CheckoutRequestID`/`MerchantRequestID`, and make callbacks idempotent.
3. Reconcile callback result codes and amount/phone/reference against the pending transaction.
4. Never credit a wallet from the browser redirect or an unverified callback.
5. Test sandbox thoroughly before production credentials and production callback URL.
The current wallet supports internal earnings and pending withdrawal requests; automated M-Pesa payouts and a production callback controller are deliberately not enabled.

## Database schema
Migrations create:
- users (role/status, verified email, last IP and device hash)
- videos and video_questions
- view_sessions (round/timing/progress/location/device metadata)
- wallets and wallet_transactions (ledger)
- withdrawals
- fraud_logs
Laravel also creates password reset tokens and sessions.

## Notes
- Do not use fake video progress, simulated payments or client-side balance changes in production.
- Do not store card/payment secrets in source control.
- Back up the database and private video files before every deployment.
