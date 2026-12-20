# Blog management

Admin: /admin/blog (requires an active admin account). Public: /blog.

- Draft, published, scheduled (future publication date), archived articles; private saved preview.
- Stable slug, Markdown content, excerpt, image upload, alt attribute, category and tag links; SEO title, description, focus keyword and noindex control.
- Public listing, search and pagination; BlogPosting schema and canonical URL. Only published, indexable articles enter XML sitemap. Category, tag, search pages are noindex.
- Legacy editorial articles keep their original URLs and remain available until managed through the explicit import action. Import copies the existing guide to the editor as published.
- Publishing is checked at request time; no cron needed. Date inputs are IST.
- Archive hides article without deleting the row. No bulk deletion is included.

## Deployment

Use the normal tested release process, back up the database first and review pending migrations. Run the new additive blog migration (no existing data changes):
```bash
php artisan migrate:status
php artisan migrate --path=database/migrations/2026_12_19_135000_create_blog_posts_table.php --force
php artisan storage:link
php artisan optimize:clear
```
The public disk must be writable by the site user and the storage link should point to the app's own storage directory. If it already exists, verify rather than overwrite. Do not run migrate:fresh or destructive migrations in production.

## Troubleshooting admin blog 500

The admin blog depends on the `blog_posts` table. A successful GitHub CI job only verifies a fresh test database; it does not prove that the production migration ran. In particular the production deployment job may be skipped. The deployment script deliberately refuses automatic migration changes pending database backup and review.

1. Sign in to the production host as the site owner, change to the application's root, and verify the deployed commit and migration status:
   ```bash
   cd /home/patrozen/htdocs/patrozen.com
   git rev-parse --short HEAD
   php artisan migrate:status --path=database/migrations/2026_12_19_135000_create_blog_posts_table.php
   ```
2. If that migration is **Pending**, take and verify a production database backup before running only the reviewed additive blog migration:
   ```bash
   php artisan migrate --path=database/migrations/2026_12_19_135000_create_blog_posts_table.php --force
   php artisan optimize:clear
   php artisan migrate:status --path=database/migrations/2026_12_19_135000_create_blog_posts_table.php
   ```
3. If it is already marked **Ran**, do not force the create-table migration again. Inspect the first relevant Laravel exception in the deployment's configured log and check the actual database schema/connection. Do not share credentials or sensitive request data.
4. Verify the authenticated blog list, create form and public blog. The admin controller now displays an explicit HTTP 503 setup page if the required storage is absent or incomplete; mutation actions are blocked, and stale article IDs return 404 instead of querying missing storage. The setup page is not a substitute for applying the production migration.

## Rich editor

Milkdown Crepe 7.26.0 (MIT) is self-hosted through Vite, pinned in package.json and package-lock.json. Run `npm ci` and `npm run build` or use the compiled assets from CI. Only admin article forms load it. If the build is missing, the original Markdown textarea remains usable. Visual and Markdown views use the same stored Markdown; the original source is preserved where possible. Built-in tables, lists, links, code blocks and image uploads are enabled; Markdown-only publishing is retained, so MDX, AI, and math-specific extensions are disabled. Inline image uploads require an authenticated admin, CSRF protection and valid JPG, PNG or WebP (4 MB maximum); they are stored on the public disk. Uploaded images may be unused if the article is not saved; no files are automatically deleted.
