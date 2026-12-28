# SEO implementation log

Work done after [SEO-AUDIT.md](SEO-AUDIT.md). Steps 1 to 4 went live on 28 December 2026. The separate Tag Manager setting was added later that day and is live only after the next deployment.

## Done

| Audit finding | Change | Main files |
|---|---|---|
| H1 wrong addresses | Canonical, `hreflang`, `og:url` and language links use only the parts of the real address. Old `?view=site...` addresses redirect with a 301. | `app/Support/Seo.php`, `SetSiteLocale.php`, `layout.blade.php` |
| H2 analytics | `GOOGLE_ANALYTICS_ID` for Analytics and `GOOGLE_TAG_MANAGER_ID` for Tag Manager. See [SEO-TRACKING.md](SEO-TRACKING.md). | `resources/js/analytics.js` |
| M1, M2 images | Each project photo has versions of 480, 680 and 1080 px, with `srcset`, width and height. The first photo on Projects loads with high priority. | `SitePhoto.php`, `Project.php`, `photo.blade.php` |
| M4 services page | `/{language}/services`, with MEP services and interior fit-out as group names. | `services.blade.php`, `lang/*/seo.php` |
| M7 404 page | Four languages, menu, contact and service links, `noindex`, status 404. | `errors/404.blade.php` |
| L4 breadcrumbs | Same visible trail and structured data on every page except Home. | `breadcrumbs.blade.php` |
| L5 WhatsApp | Button beside "Get a quote" on service pages. | `service.blade.php` |
| L7 3D view | The company confirmed that it is its own project. No change. | |

Fonts: weight 600 is no longer preloaded, so photos start loading sooner.

**Interior fit-out:** the company confirmed that its licence allows it. The nine licensed activities read earlier do not contain this exact term, so it is used only as a group name for ceilings, plaster, tiling, carpentry and wallpaper. It is not a separate service.

## Deployment

`deploy/install.sh` runs the new migration (`width` and `height` on `projects`) and `php artisan lasttouch:photos`, which prepares existing photos once. New photos are prepared when saved in `/admin`.

In the server `.env`:

    GOOGLE_ANALYTICS_ID=G-DJKFVZ7SPM
    GOOGLE_TAG_MANAGER_ID=GTM-K25SQVZ6

## Test results

- 52 automated tests pass. New tests check the declared addresses on all 60 sitemap pages, the 404 page and photo sizes.
- No horizontal overflow at 320, 390 and 1024 px on Services, Projects, Contact, 404 and Electromechanical, in four languages.
- Seven of the eight events were triggered in a browser in both modes, with Google blocked. No event or Google script before consent, and none after refusal. `quote_submit` was not triggered in that test.
- Live crawl after deployment: 60 pages in the sitemap, all with status 200, a correct canonical address and a unique title and description. No duplicate address found.
- Projects on mobile, live Lighthouse (3 runs): LCP 1.7 s, down from 3.2 s; performance 99 to 100.

## Still open

- H3, M3, L2: longer service pages and clearer headings.
- H4, M5, M6: project pages. Needs district, work done and photos for each project.
- M8, M9: SEO fields and redirects in `/admin`.
- M10: blog, after the first approved article.
- L1: long cache for JavaScript, a server setting.
- L3, L6: real sitemap dates, security headers.
