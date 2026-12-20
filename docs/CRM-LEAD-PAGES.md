# Admin lead pages and JSON negotiation

The four authenticated GET routes below previously returned JSON even when they were opened as normal browser pages.

| Route | Browser HTML view | JSON response |
| --- | --- | --- |
| `/admin/leads/upcoming-follow-ups` | Paginated upcoming leads, look-ahead and page-size filters | Original Laravel paginator |
| `/admin/leads/overdue-follow-ups` | Paginated overdue leads, page-size filter | Original Laravel paginator |
| `/admin/leads/stats` | Totals, status and priority tables | Existing statistics keys |
| `/admin/leads/duplicate-check` | Email/phone search form and matching leads | Existing duplicate-check response shape |

Normal navigation returns HTML using the existing CRM workspace layout. Send `Accept: application/json` for API use; AJAX requests with `X-Requested-With: XMLHttpRequest` and a wildcard Accept header also retain JSON. The negotiated responses vary on the request headers and are private/no-store. All four routes retain the existing admin-only authentication and authorization.

The duplicate checker also understands the legacy browser `search` parameter when it contains an email or phone. An arbitrary name opens the form with no unintended broad query. Invalid browser filters display inline HTML errors; JSON validation continues to return 422 responses. Pagination preserves validated look-ahead and page-size filters.

Intentional machine endpoints, including the AI chat POST requests, CSV downloads and sitemap XML, are not changed.

Regression coverage: `php artisan test --filter=LeadBrowserPagesTest`.
