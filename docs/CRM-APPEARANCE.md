# CRM appearance and interaction polish

The admin, client and staff workspaces share a browser-local appearance setting. Login and registration inherit the chosen accent. No schema, permission, billing, or authentication changes are required.

## Color and preferences

1. 64 named accent presets.
2. Eight color families.
3. Accent previews alongside each preset.
4. Visible selected-color checkmark.
5. Current color name in the appearance menu.
6. Contrast-adjusted primary buttons.
7. Contrast-adjusted button hover colors.
8. Readable light-mode links on tinted backgrounds.
9. Readable dark-mode links on tinted backgrounds.
10. Accent-aware chart colors.
11. Distinct comparison chart color.
12. Accent-tinted sidebar.
13. Optional neutral sidebar.
14. Accent-aware avatars.
15. Accent-aware progress indicators.
16. Accent-aware checkbox and radio controls.
17. Compact default density.
18. Optional comfortable density.
19. System-based motion preference.
20. User-selected reduced motion.
21. Persistent browser-local appearance.
22. Cross-tab appearance synchronization.
23. Safe fallback for invalid settings.
24. Safe fallback if local storage is blocked.
25. One-click appearance reset.
26. Respect OS color-mode changes when no explicit theme is selected.
27. Synchronize light/dark changes across tabs.
28. Readable accessible light/dark toggle labels.

## Navigation and interactions

29. Smaller home breadcrumb.
30. Keyboard page finder via Ctrl/Command + K.
31. Navigation search title with keyboard shortcut.
32. Focused search with existing text selected.
33. Scroll sidebar back to the search field.
34. Escape clears the navigation query.
35. Arrow Down focuses the first matching page.
36. Tinted active parent menu.
37. Accent selection indicator on active submenu.
38. Responsive submenu expansion animation.
39. Smooth submenu hover indentation.
40. Rotate dropdown chevrons on expansion.
41. Dropdown entrance motion.
42. Consistent keyboard focus rings.
43. Compact topbar controls with press feedback.
44. Soft primary-button hover.
45. Disabled-button visual feedback.
46. Responsive appearance popover width.
47. Scroll-contained appearance panel.
48. Guard against malformed saved navigation and widget settings.

## Workspace data and forms

49. Compact KPI cards with hover feedback.
50. Animated KPI icons.
51. Tabular numbers for metrics and currency.
52. Tighter report-card spacing.
53. Remove repetitive dashboard and module descriptions.
54. Clean authentication page headings.
55. Consistent interactive card headings.
56. Compact finance value cards.
57. Keyboard-accessible chart value tooltips.
58. Pointer-accessible chart value tooltips.
59. Clamp tooltip placement to viewport.
60. Hide chart tooltips during scrolling or Escape.
61. Clear active-chart-bar focus feedback.
62. Subtle chart distribution bar interaction.
63. Smooth progress indicator rounding.
64. Highlight timeline rows on interaction.
65. Wrap long timeline content.
66. Compact status badges.
67. Scrollable table overflow detection.
68. Keyboard-scrollable overflowing table regions.
69. Home/End navigation for overflowing tables.
70. Resize-aware scroll indicators.
71. Table row hover and focus-within highlighting.
72. Accent pagination.
73. Consistent form hover and focus feedback.
74. Readable disabled form controls.
75. Reduced-motion support for dashboard and authentication.

Appearance persists per browser; the existing dashboard widget choices remain account-specific. Color contrast is checked for every preset in the frontend test suite. A browser visual review is recommended before deployment.

## Advanced appearance controls

The Appearance menu now includes **152 additional independently configurable settings**, organized in 11 searchable, collapsible groups. Every advanced setting has a Default option, restoring the existing design, and at least one alternative. Changes apply immediately and are stored in the existing browser-local preference object under `advanced`. Advanced settings are available only in the administrator workspace, not the staff/client workspace, public website or login. Non-admin appearance resets preserve stored admin advanced settings. Existing accent, density, motion and sidebar presets are preserved. Settings marked desktop are scoped to viewports at least 961px wide. Group reset restores only that group; the top Reset restores all appearance preferences. A separate server migration, user permission or authentication change is not needed.

### Color & surfaces (10)
- Workspace canvas
- Card surface
- Border contrast
- Secondary text contrast
- Navigation surface
- Navigation hover color
- Table hover color
- Text link style
- Checkbox accent
- Workspace background detail

### Typography (10)
- Workspace font
- Workspace text size
- Workspace line spacing
- Page heading text size
- Page heading weight
- Heading letter spacing
- Section title size
- Section title weight
- Section title style
- Numeric alignment font

### Layout & spacing (10)
- Workspace maximum width (desktop)
- Page side padding (desktop)
- Page top padding
- Page bottom padding
- Heading bottom spacing
- Page heading height
- Dashboard section spacing
- Workspace card grid spacing
- Insights arrangement (desktop)
- Invoice board layout (desktop)

### Sidebar & navigation (20)
- Sidebar width (desktop)
- Collapsed sidebar width (desktop)
- Sidebar divider
- Brand area height
- Brand icon corners
- Brand name size
- Workspace role text size
- Navigation side inset
- Navigation item spacing
- Navigation item height
- Navigation item corners
- Navigation label size
- Navigation text weight
- Navigation icon size
- Submenu text size
- Submenu item spacing
- Submenu guide line
- Active item marker shape
- Navigation section headings
- Navigation search corners

### Topbar & menus (12)
- Topbar height (desktop)
- Topbar shadow
- Topbar side padding (desktop)
- Topbar control spacing (desktop)
- Breadcrumb text size
- Breadcrumb weight
- Topbar icon corners
- Topbar icon size
- Create button corners
- Profile avatar shape
- Topbar menu corners
- Topbar menu shadow

### Cards & boards (14)
- Dashboard board corners
- Dashboard board outline
- Dashboard board shadow
- Board header height
- Board header side padding
- Board heading surface
- Board section side padding
- Board section vertical padding
- Workspace card corners
- Workspace card shadow
- Board tab spacing
- Board tab text size
- Active tab indicator thickness
- Tab counter shape

### Metrics & finance (12)
- KPI value size
- KPI value weight
- KPI label size
- KPI icon corners
- KPI icon glyph size
- KPI divider width
- KPI minimum height
- KPI vertical padding
- KPI progress thickness
- Finance value size
- Finance label size
- Finance value spacing

### Charts & progress (14)
- Chart height
- Chart bar corners
- Chart bar width
- Chart axis text size
- Chart axis contrast
- Chart category text size
- Chart grid lines
- Chart column spacing
- Chart legend text size
- Chart tooltip corners
- Pipeline row spacing
- Pipeline bar height
- Pipeline bar corners
- Donut chart legend spacing

### Tables & records (18)
- Data row height
- Data cell text size
- Data cell side padding
- Data header height
- Data header text size
- Data header weight
- Data header style
- Data header surface
- Table row divider
- Alternating table rows
- Record name weight
- Record icon corners
- Record secondary text
- Record icon to label spacing
- Table footer height
- Table footer text size
- Row menu corners
- Dataset panel corners

### Forms & controls (16)
- Data control height
- Data toolbar vertical padding
- Data toolbar gap
- Data search corners
- Filter select corners
- Data action button corners
- Workspace button corners
- Workspace button text size
- Workspace button weight
- Workspace button height
- Form input corners
- Form input text size
- Form label text size
- Form label weight
- Text area minimum height
- Form grid spacing

### Status, preview & activity (16)
- Status badge shape
- Status badge text size
- Status badge weight
- Status badge side padding
- Status dot size
- Record preview width
- Preview title size
- Preview title weight
- Preview body padding
- Preview field spacing
- Preview field text size
- Preview control corners
- Timeline row spacing
- Timeline row corners
- Calendar tile corners
- Feedback alert corners

The schema lives in `public/js/crm-appearance.js`; regenerate the checked-in CSS with `node scripts/build-crm-appearance-css.mjs` after editing the advanced schema. The frontend tests check allowlisting, persistence, generated stylesheet consistency and all original preset contrast checks. Visual review on representative dashboard, table, form and mobile screens is still recommended.
