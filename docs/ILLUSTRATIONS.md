# Patrozen animated illustrations

This revision replaces the shared-mascot illustrations introduced in commit 8974abc0cb54e83d0e208a032675a26cfb34c269.

## Included

- 62 independently illustrated transparent animated GIFs, 416 × 272, approximately two seconds per loop.
- 62 transparent WebP posters for reduced motion, lazy loading and fallback.
- Distinct role-specific Indian professional characters, diverse ages, genders, clothing, workspaces and poses. No shared mascot.
- Public homepage, service, category, industry, editorial and company-page integration.
- Visibility-aware playback, hover/focus priority, pause/play controls, reduced-motion and data-saver handling.
- Configuration in config/patrozen-motion.php and asset catalog in public/images/motion/manifest.json.

## Preview

After extracting the ZIP, open docs/illustration-preview.html in a browser. Every card can switch between its static poster and animated GIF.

## Update an existing Laravel installation

Back up the application files and database first. Extract to a staging directory, then copy the following files into the existing project (preserve the current .env, vendor, node_modules, storage, database, and user uploads):

- config/patrozen-motion.php
- public/images/motion/
- public/css/public-illustrations.css
- public/js/public-illustrations.js
- resources/views/public/partials/motion-assets.blade.php
- resources/views/public/partials/motion-image.blade.php
- resources/views/public/partials/motion-toggle.blade.php
- resources/views/public/partials/home-expansion.blade.php
- resources/views/public/seo-page.blade.php
- resources/views/welcome.blade.php

From the project root run:

```sh
php artisan optimize:clear
php artisan config:cache
php artisan view:cache
```

No additional database migrations or Composer dependencies are required for the illustration feature itself. If deploying the full source instead of the illustration-only changes, independently follow the base repository deployment and migration instructions.

Run the tests in a staging environment with the normal project dependencies installed:

```sh
php artisan test --filter=PublicIllustrationsTest
php artisan test --filter=LightDesignTest
php artisan test --filter=PublicSeoTest
```

To disable illustrations, set PATROZEN_MOTION_ENABLED=false in the existing .env and rebuild the config cache. Original artwork remains in the source.

GIF files have binary transparency; WebP posters retain smooth alpha edges. The GIFs themselves are looping media; the website's JavaScript handles interactivity. Production deployment must be verified separately. All GIF files, distinct byte hashes, frame count, alpha and corresponding posters were verified locally. Animation uses subtle image deformation and native GIF playback rather than frame-by-frame character acting. PHP/Laravel end-to-end testing and real-browser playback testing were not completed in the build environment.


## Additional illustrated work scenes

Six new image sheets supply 49 additional transparent WebP scenes: four distinct full-body homepage characters, 27 service scenes, four category scenes, four industry scenes and ten company-page scenes. Eight of these scenes also have animated GIF versions. Remaining scenes respond to hover using lightweight CSS. The four homepage illustrations respond to interactions within their corresponding controls and retain static fallback for reduced motion.

The homepage hero uses five configured images and rotates every 10 seconds while visible. Refresh selects a different illustration via tab-session storage. Rotation respects the existing illustration pause control, data saver and reduced-motion preferences.

The new assets live in public/images/scenes/ with their own manifest. The existing public/images/motion/ assets remain intact.
