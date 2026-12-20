# Patrozen

Patrozen is a Laravel 12 application providing a public agency website, service and pricing catalog, SEO content, lead management, project workspaces, invoices, and an AI sales assistant.

## Development

Requirements: PHP 8.2 or newer (CI uses 8.4), Composer 2, Node.js 22, SQLite or MySQL, and PHP extensions required by Composer including MongoDB, mbstring, curl, XML, and PDO.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm install
npm run build
php artisan serve
```

Use `npm run dev` for frontend development and `php artisan test` for the regression suite. Use `php artisan queue:work` when processing queued jobs locally.

## Configuration

Keep the real `.env` outside version control. Configure database access, SMTP, application URL, and cache/session/queue stores for your environment. For production, set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://patrozen.com`, and secure session cookies. Serve only the `public/` directory and ensure `storage/` and `bootstrap/cache/` are writable by the application user.

The assistant uses the Google Gemini Developer API directly. Both chat routes return the same JSON response and share rate limits. Only active services and pricing plans are included in its bounded public catalog. The assistant uses conversational prompts and contextual quick replies; the browser reveals each answer two grapheme characters at a time, with a Show full reply control and reduced-motion support. Run the frontend tests with node --test tests/Frontend/*.test.js.

Add the following settings to your local or production .env (never commit a real key):

```dotenv
GEMINI_API_KEY=
GEMINI_MODEL=gemini-3.5-flash-lite
GEMINI_MAX_OUTPUT_TOKENS=1024
AI_CHAT_TIMEOUT=30
AI_CHAT_CONNECT_TIMEOUT=5
```

Generate an API key in Google AI Studio and set GEMINI_API_KEY in the server environment. The key is sent only in an HTTPS header to Google's fixed API host. The old AI_CHAT_API_URL setting is no longer used. Rebuild the Laravel configuration cache after changing the environment:

```bash
php artisan config:clear
php artisan config:cache
```

The chatbot returns an unavailable response until a key is configured. Set the production key before deploying this revision, test a real enquiry after deployment, and revoke any previously exposed key.

CSV lead imports accept up to 10 MB and process the first 10,000 data rows; split larger files before importing. Spreadsheet-sensitive exported text is prefixed with an apostrophe for safety. Lead listings are capped at 500 per page; CSV export uses the same filters.

New public registrations receive the user role; client assignment is controlled by administrators. Invoice quantities must be positive integers and money inputs limited to two decimal places. Currency is immutable after payment, and dashboard totals are separated by currency.

## CI and deployment

The PATROZEN CI/CD workflow installs dependencies, builds assets, runs the Laravel regression suite, and checks the CloudPanel deployment script. The deployment job runs only on main after CI succeeds and when `DEPLOY_ENABLED=true` and the required production secrets are configured. See `scripts/deploy-cloudpanel.sh` for deployment guards and rollback handling. Do not store SSH credentials or production environment files in Git.

For production changes involving migrations, review database backups and the deployment script's migration guard before deploying. Check the production health endpoint, application logs, and core user journeys after each release.

Use `composer audit --locked` and `npm audit` to review dependency advisories; dependency changes should be tested before release.
