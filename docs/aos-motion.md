# Public-page AOS motion

The public homepage and SEO/service pages use the bundled AOS library and the
100 custom presets in `public/js/agency-motion.js`. Presets combine distinct
translation, zoom, anchored hinge, 3D flip, skew, clip wipe, iris and soft-focus
profiles. Their CSS keyframes live in `public/css/aos-presets.css`.

- Each page assigns at most one preset to a target and never repeats a preset.
  Extra targets beyond the 100 available profiles stay static.
- Headings, cards and content groups take priority over directory entries.
  Dynamic filters and disclosures refresh AOS after visibility changes.
- The hero slider and critical above-the-fold content remain independent of
  scroll reveals. Forms, navigation, image comparison, checklist and gallery
  controls use native browser behavior and JavaScript.
- Reduced-motion, pause controls, keyboard focus and a failed/missing AOS load
  do not hide content. No client-side text rewriting or additional framework
  is required. Repeated components on different routes may reuse a preset.
- Keep new preset names and their visual signatures unique; the feature test
  checks both the catalog and absence of the retired scroll engine.
