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
