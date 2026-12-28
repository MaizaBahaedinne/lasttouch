# SEO audit: lasttouch.ae

Audit date: 28 December 2026. Phase 1 only: no application code was changed. Later fixes are listed in [SEO-IMPLEMENTATION.md](SEO-IMPLEMENTATION.md).

**How it was measured.** The live site was crawled from the sitemap and its internal links (68 HTML pages, including 12 duplicate addresses). Lighthouse ran against the live site from one computer. The repository was read at commit `2a5ac77`.

**What was not measured.** Search Console, Google Analytics and Google Business Profile need the owner's account. Rankings, indexed pages, real-user Core Web Vitals and search volumes are therefore unknown.

## Summary

The technical base is good: server-rendered HTML, one address per page, four languages, structured data and fast pages. One error matters now: on About, Contact and Privacy, the canonical address sent to Google is wrong in all four languages. After that, the main limits are content: short service pages, no page per project, no proof photos for six of nine services.

| Severity | Count |
|---|---|
| Critical | 0 |
| High | 4 |
| Medium | 10 |
| Low | 7 |

## Findings

### High

| # | Finding | Evidence | Fix |
|---|---|---|---|
| H1 | Wrong canonical, `hreflang`, `og:url` and language links on About, Contact and Privacy (12 pages) | `/en/about` declares `https://lasttouch.ae/en/about?view=site.about&status=200`. The sitemap lists the clean address, so Google receives two different answers. The language links also create 12 duplicate pages. | Build these addresses from the locale and service only (`layout.blade.php:4`, `footer.blade.php`, header). Redirect the wrong addresses with a 301. Add a test on every page. |
| H2 | Google Analytics is set up with a Tag Manager code | `GOOGLE_ANALYTICS_ID` contains `GTM-57LD6F67`. That container includes the Analytics tag `G-DJKFVZ7SPM`, so page views may be counted after consent. The site's own events (contact clicks, quote sent) are not reliably linked to Analytics. | Choose one method: the `G-` code directly (simpler), or full Tag Manager support. |
| H3 | Service pages are short | 278 to 319 words in English and 217 to 249 in Arabic, including the form labels. | Add original content: signs of a problem, how the work is done, what changes the price, links to related services. |
| H4 | Projects have no page of their own | All photos are on one `/projects` page (49 words). There is no location, description of the work or before/after view. | Add project pages, using facts and photos supplied by the company. |

### Medium

| # | Finding | Evidence | Fix |
|---|---|---|---|
| M1 | Large images on Projects | Mobile LCP is 3.2 s (target 2.5 s). The first photo is 358 KB, sent at full size to phones, and loaded with `loading="lazy"`. | Several image sizes with `srcset`; load the first photo at once with high priority. |
| M2 | Images without `width` and `height` | Project photos on Home, Projects, Tiling, Ceilings and Plaster. CLS is 0 today because CSS reserves the space. | Store and output the dimensions. |
| M3 | Page headings do not match what people search | H1 is "Electrical fittings" or "Plaster works"; the title contains Dubai but the H1 does not. | Clearer H1 with service and Dubai, in four languages. |
| M4 | No services overview page | `/en/services` returns 404 and the breadcrumb goes from Home to the service. | Add `/services` and include it in the breadcrumb. |
| M5 | No photos on six of nine service pages | AC, electromechanical, plumbing, electrical, carpentry and wallpaper show only an illustration. | Real job photos from the company. |
| M6 | Photo descriptions are only short titles | ALT repeats the title, for example "Terrace tiling", without place or detail. No separate ALT field in `/admin`. | Add an optional ALT field per language. |
| M7 | Basic 404 page | It shows "Not Found" in English, without menu, logo or links, in every language. The 404 status itself is correct. | 404 page in four languages with links to services and contact. |
| M8 | SEO text cannot be edited in `/admin` | Titles and descriptions are in `lang/*/seo.php`. | SEO screen with safe default values. |
| M9 | No redirect management | Changing an address requires code. | Redirect list in `/admin`, with loop protection. |
| M10 | No articles | No page answers questions beyond the service FAQs. | Blog, only if the company can approve and maintain real content. |

### Low

| # | Finding | Evidence | Fix |
|---|---|---|---|
| L1 | JavaScript file has no cache time or compression | No `cache-control` or `content-encoding` header on `app-*.js` (6.5 KB). CSS, fonts and images have 7 days. | Long cache for `/build/assets`, whose names change with each version. |
| L2 | Some titles or descriptions are slightly long | 7 titles of 63 to 64 characters; French home description of 162. | Shorten during phase 3. |
| L3 | Sitemap has no `lastmod` and no images | `/sitemap.xml` | Add real modification dates only. |
| L4 | Breadcrumb visible only on service pages | About, Contact and Projects have it only in structured data. | Show the same breadcrumb on these pages. |
| L5 | No WhatsApp button at the top of service pages | Only "Get a quote" is visible first; WhatsApp is lower in the form section and footer. | Add it beside the quote button. |
| L6 | Missing security headers | No HSTS, `X-Content-Type-Options` or `Referrer-Policy` header on `/en`. Little direct SEO effect. | Add in Laravel or CyberPanel, after testing. |
| L7 | A 3D image is shown among completed work | "Villa, 3D view" is published in Projects. | The company should confirm that it is its own project, or unpublish it. |

## Checks that passed

- **Indexability:** 56 sitemap addresses, all with status 200. No broken internal link found. Admin and private documents are excluded in `robots.txt`.
- **One address:** `http`, `www`, `/index.php` and trailing slashes redirect with a 301.
- **Metadata:** unique title and description on every page in the sitemap; one H1 per page; no skipped heading level; all images have an ALT attribute.
- **Languages:** correct `lang`, and `dir="rtl"` in Arabic. `hreflang` is reciprocal on 44 of 56 pages; the other 12 are finding H1.
- **Rendering:** all main text is in the HTML, without JavaScript.
- **Structured data:** valid JSON on every page: company, website, breadcrumb, service and questions. Google no longer shows FAQ rich results, so that part has no visible effect on Google.
- **Compression:** HTML is 88 KB, sent as 14 KB with gzip.
- **Consent:** the Analytics script is absent from the page until the visitor accepts.

### Lighthouse

Laboratory results, live site. Values can change between runs.

| Page | Device | Performance | SEO | Accessibility | LCP | CLS | TBT |
|---|---|---|---|---|---|---|---|
| Home, English (3 runs) | Mobile | 99 to 100 | 100 | 100 | 1.1 to 1.2 s | 0 | 20 to 130 ms |
| Home, Arabic | Mobile | 100 | 100 | 100 | 1.5 s | 0 | 20 ms |
| Air conditioning | Mobile | 99 | 100 | 100 | 0.9 s | 0 | 90 ms |
| Plaster | Mobile | 99 | 100 | 100 | 0.9 s | 0 | 140 ms |
| **Projects** | Mobile | 93 | 100 | 100 | **3.2 s** | 0 | 30 ms |
| Contact | Mobile | 100 | 100 | 100 | 0.9 s | 0 | 40 ms |
| Home, English | Desktop | 100 | 100 | 100 | 0.3 s | 0 | 0 ms |
| Projects | Desktop | 100 | 100 | 100 | 0.7 s | 0 | 0 ms |

INP needs real visitors and cannot be measured this way. A Lighthouse SEO score of 100 is not a ranking: it did not detect finding H1.

## Architecture

| Item | Current state |
|---|---|
| Application | Laravel 13, Filament 5 admin, Blade, Tailwind 4, Vite 8 |
| Routes | `/{en,ar,fr,de}` with home, 9 services, projects, about, contact, privacy; `/brand` for the team (`noindex`) |
| SEO code | `app/Support/Seo.php`, `lang/*/seo.php`, `site/layout.blade.php`, `site/sitemap.blade.php`, `CanonicalUrl` middleware |
| Analytics | `resources/js/analytics.js`, loaded after consent |
| Hosting | CyberPanel, OpenLiteSpeed; deployment by Git and `deploy/install.sh` |

**To preserve:** design and logo, existing addresses, quote form and private client photos, CRM, invoices, calendar, consent, Arabic layout, social links, 49 automated tests.

## Requested services compared with the site

The project rule is to publish only activities on the trade licence.

| Requested | On the site | Decision |
|---|---|---|
| AC maintenance, AC repair, HVAC | Air conditioning | One stronger page. Separate pages only if each has distinct, useful content. |
| Plumbing, tiling, carpentry | Yes | Improve the current pages. |
| Electrical services | "Electrical fittings" | Keep to the licensed scope; do not suggest wider electrical work. |
| MEP services | Covered by four services | Can be used as a group name for these services on the overview page. |
| False ceiling, gypsum partition | Ceilings and partitions | Improve the current page. |
| Wallpaper installation | Yes | Improve the current page. |
| **Interior fit-out** | Not listed | **On hold.** The company must confirm that its licence allows it. "Interior finishing" stays in use. |

## Implementation plan

| Step | Work | Depends on |
|---|---|---|
| 1 | Fix H1, add tests and redirects for the wrong addresses | Nothing |
| 2 | Analytics: one method and the eight requested events, without personal data | H2 choice; default is the `G-` code |
| 3 | Images: sizes, dimensions, priority, cache (M1, M2, L1) | Nothing |
| 4 | 404 page, breadcrumbs, services overview, WhatsApp button (M4, M7, L4, L5) | Nothing |
| 5 | Service pages in four languages (H3, M3, L2) | Company review of the text |
| 6 | Project pages, ALT, before/after (H4, M5, M6) | Real facts and photos |
| 7 | SEO fields and redirects in `/admin` (M8, M9) | Nothing |
| 8 | Blog structure, hidden until the first approved article (M10) | Approved articles |
| 9 | Location pages | Written confirmation of areas and real jobs there |
| 10 | Full tests and the seven remaining documents | Steps above |

**Deliberate choices**

- No location page without real local work: near-identical pages by district can be treated as spam by Google.
- Addresses of the nine services do not change, so existing pages keep their history.
- "Focus keyword" in the admin would be a note for the team only. Google does not read it.
- AVIF is worth adding only if the server supports it and tests show a gain over WebP.
- Nothing is sent to production by this work. The owner approves, pushes and runs the deployment.

## Needed from the company

1. Does the licence allow **interior fit-out**?
2. For each project: district, work done, completed or in progress, and permission to publish.
3. Is "Villa, 3D view" the company's own project?
4. Photos of AC, plumbing, electrical, pumps, carpentry and wallpaper jobs.
5. Areas really served, with one real job for each area that should have a page.
6. Google Business Profile link, once verified.

No ranking can be guaranteed. Results depend on competitors, reviews, links and distance to the customer as well as the site.
