# Adgraph.in — Platform Architecture & Redevelopment Blueprint

Project: Adgraph Media Pvt. Ltd.
Product: Hybrid advertising agency website + India-wide media marketplace
Stack: Laravel 13, PHP 8.3+, MySQL 8, Blade, Bootstrap 5/custom CSS, JavaScript
Deployment target: Hostinger Business Web Hosting, subject to capability checks.
Status: Architecture baseline; implementation not yet deployed.

## 1. Product vision

Adgraph.in will combine an agency-led service experience with structured media discovery and campaign workflows. Visitors can discover advertising services and media placements across India, shortlist options, submit a campaign brief, receive a human-reviewed quotation, and track enquiries. Adgraph staff manage inventory, rates, suppliers, leads, proposals and campaign execution.

The product is inspired by category discovery, media search, planning and enquiry patterns of established media marketplaces. It must use original Adgraph branding, copy, information architecture and interface design. Do not copy third-party text, assets, trademarks or proprietary data.

## 2. Product surfaces

1. Public website: Homepage, service landing pages, media catalogue, media detail pages, locations, case studies, insights/blog, about, contact and campaign brief.
2. Client portal: Profile, saved media shortlist, campaign briefs, quote history, quote review/approval, documents and campaign status.
3. Vendor portal (phase 2): Supplier profile, submitted inventory, rate submissions, availability updates and booking requests. Vendor submissions require staff approval before publication.
4. Admin/operations: Dashboard, CMS, taxonomy, locations, inventory, rate cards, suppliers, leads, clients, quotes, bookings, campaigns, reports, users, roles, audit log and settings.

## 3. Navigation and information architecture

- Home
- Explore Media: Outdoor & OOH, Transit & Mobility, Cinema, Audio & Radio, Print, Digital & Social, Influencer Marketing, BTL & Experiential, Custom Media
- Services: Media Planning & Buying, Outdoor Advertising, Digital Marketing, Influencer Campaigns, Creative & Activations
- Locations (India → State → District → City → Locality)
- Our Work / Case Studies
- Insights
- About Adgraph
- Contact / Plan a Campaign
- Client login

Yumma! remains a distinct group-company/brand destination and is not an advertising media category.

## 4. Core user journeys

Visitor → enquiry: Homepage/category → search/filter media → inspect details → shortlist or submit brief → contact verification → CRM lead → acknowledgement → sales follow-up.

Client → quotation: Login or secure enquiry link → create campaign brief → select media or request recommendations → staff prepares quote → quote version shared → client accepts/requests revision → booking confirmation handled by staff.

Admin → delivery: Lead qualification → requirements validation → inventory/rate check → quote preparation → approval → booking/vendor confirmation → campaign execution → proof-of-performance upload → completion and feedback.

An enquiry or quote acceptance is not an inventory booking. Availability and final commercial terms must be confirmed by Adgraph staff until a reliable inventory/booking integration exists.

## 5. Media inventory model

Use a flexible catalogue rather than hardcoding one table per advertising format.

- media_categories: hierarchical categories and slugs.
- media_products: reusable media formats (hoarding, wall painting, cinema slide).
- media_listings: individual sellable placements or packages.
- media_listing_locations: normalized links to service locations.
- media_assets: images, maps, specifications and proof examples.
- media_attributes and media_attribute_values: extensible typed specifications (size, illumination, traffic side, screen duration, language).
- vendors and vendor_media_listings: supplier records and optional ownership relationship.
- rate_cards: effective-dated rates and pricing rules.
- availability_periods: optional availability windows; never imply live availability unless maintained.
- listing_enquiries: enquiry association and selected-listing/rate snapshot.

A listing supports public ID, title, slug, category, format, description, audience/context, location, dimensions/specifications, pricing unit, base rate, minimum quantity/duration, taxes/fees notes, vendor, media assets, status, approval status and SEO fields.

### Pricing principles

- Store money consistently as integer minor units (paise) or DECIMAL(12,2); use INR initially.
- Store unit separately: per sq ft, per week, per screen, per insertion, per vehicle, per day, per month or package.
- Store minimum quantity/duration and effective dates.
- Make public display pricing configurable: exact rate, starting-from, indicative or quote-only.
- Quote line items snapshot title, description, unit, quantity, rate, discount, tax and total so later rate changes do not rewrite historic quotes.
- Never expose vendor net rates or internal margins to clients.

## 6. India location architecture

Use a self-referencing locations hierarchy with parent_id, type, name, slug, optional code, latitude, longitude, is_active and sort_order.

Initial hierarchy: India → State/Union Territory → District → City/Town → Locality/Area (optional).

Use canonical names and stable codes where available. Keep locality optional because not every media format needs it. Media can be linked at the most precise supported level. Avoid duplicating city/state text in listing records; use relational IDs.

## 7. Suggested database domains

### Identity and access
- users, roles, permissions and role/permission pivot tables
- client_profiles, vendor_profiles, user_activity_logs

Roles: super_admin, admin, sales_manager, sales_executive, media_manager, operations, content_editor, vendor, client. Enforce policies server-side; hiding buttons is not authorization.

### Catalogue and geography
- media_categories, media_products, media_listings
- media_attributes, media_attribute_values, media_assets
- locations, media_listing_locations
- vendors, vendor_media_listings
- rate_cards, availability_periods

### Sales and campaign operations
- leads, campaign_briefs, campaign_brief_media
- quotes, quote_versions, quote_items, quote_approvals
- bookings, booking_items, campaigns, campaign_tasks, campaign_assets
- invoices and payments (optional later phase)
- lead_activities, notes, notifications

### CMS and platform
- pages, page_sections, banners, case_studies
- blogs, blog_categories, testimonials, faqs, menus
- redirects, seo_metadata, settings, audit_logs

Add foreign keys, indexes, unique constraints and soft deletes where appropriate. Use database transactions for quote versioning and booking state changes.

## 8. Laravel application structure

Organize by business domain while keeping Laravel conventions:

- app/Models
- app/Http/Controllers/Public, Client, Vendor, Admin
- app/Http/Requests
- app/Policies
- app/Services/MediaCatalog, Pricing, Campaigns, Quotations, CRM
- app/Actions, app/Jobs, app/Notifications, app/Enums
- resources/views/public, client, vendor, admin, components
- routes/web.php
- routes/admin.php, routes/client.php, routes/vendor.php (loaded explicitly)
- routes/api.php (only where needed)

Keep controllers thin. Put pricing, quote calculations and workflow transitions in tested services/actions. Use Form Requests for validation, Policies for authorization, Events/Listeners for notifications and audit trails. Use queued jobs only where the host supports reliable workers; otherwise use database queue with scheduler or synchronous fallback.

## 9. Public routes (proposed)

- GET /
- GET /media
- GET /media/{category}
- GET /media/{listing}
- GET /services and GET /services/{service}
- GET /locations/{location}
- GET /work and GET /work/{caseStudy}
- GET /insights and GET /insights/{post}
- GET /plan-your-campaign and POST /campaign-briefs
- GET /about, GET /contact, POST /contact

Client routes under /account; vendor routes under /partner; admin routes under /admin. Protect each route group with authentication, role middleware and policies. Add throttling to public forms, login, OTP and search endpoints as appropriate.

## 10. Search and filtering

First release: indexed MySQL queries with pagination and query-string filters:
- category and media format
- state, district, city and optional locality
- budget band
- price type and pricing unit
- format/specification attributes
- availability (only if verified)
- sort by relevance, rate or recently updated

Add indexes for category, status, slug, location joins, price and common filter columns. Consider Meilisearch/OpenSearch only after real search volume and hosting capability justify it.

## 11. Quotation engine

Campaign brief fields: business/brand, contact person, campaign objective, target audience, locations, dates/duration, budget range, preferred channels, notes and attachments.

Quote lifecycle: draft → internal_review → sent → viewed → revision_requested → accepted / rejected / expired.

Quote versioning is mandatory. Each sent version is immutable. Store quote totals and line-item snapshots. Acceptance records user, timestamp, version and terms acknowledgement. Final booking requires a separate staff confirmation.

## 12. Admin screens

1. Overview dashboard and task queue
2. Media category/product management
3. Media listing CRUD with image gallery and location picker
4. Vendor and supplier management
5. India location manager
6. Rate cards and effective dates
7. Leads and CRM pipeline
8. Campaign briefs and shortlist review
9. Quote builder, PDF generation and version history
10. Booking and campaign operations
11. CMS pages, banners, case studies, blog and FAQs
12. Users, roles and permissions
13. SEO, redirects, settings and audit log
14. CSV import/export with validation report

## 13. UI and brand system

Design direction: premium, modern, high-trust media-tech platform.

- Primary: deep navy/ink; accent: vivid purple; restrained teal/lime for status only.
- Surfaces: warm white and pale grey.
- Typography: modern sans-serif with readable hierarchy.
- Photography: real Indian media placements and campaign execution wherever possible.
- Layout: generous whitespace, clear category cards, prominent search, sticky navigation and mobile-first filters.
- Accessibility: semantic HTML, keyboard focus, labels, contrast and reduced-motion support.

Homepage sections:
1. Header with Explore Media, Services, Our Work, About and CTA
2. Hero: “Every Media. One Partner. Greater Impact.”
3. Search media by category and location
4. Explore advertising channels
5. Featured media opportunities
6. How Adgraph works
7. Campaign capabilities and service advantages
8. Selected case studies
9. Pan-India coverage and local expertise
10. Campaign consultation CTA
11. Insights and footer

## 14. Security, privacy and reliability

- Keep .env, storage and source outside the public document root where hosting allows; web root must point only to Laravel public/.
- HTTPS, secure cookies, CSRF, validation, rate limiting and password hashing.
- Role-based authorization and policies for every private action.
- Validate uploads by MIME, size and allowed extensions; randomize stored names.
- Never accept client-supplied totals as authoritative; calculate prices server-side.
- Audit sensitive changes to rates, quotes, permissions and booking states.
- Backups before migrations and releases; test restore procedures.
- APP_DEBUG=false in production; never commit secrets.
- Add automated tests for pricing, quote snapshots, authorization and workflow transitions.
- Publish privacy policy, terms, consent and retention rules before collecting client/vendor data.

## 15. Performance and hosting constraints

Initial deployment should be compatible with shared hosting:
- PHP 8.3+, MySQL 8 and required PHP extensions.
- Build frontend assets before deployment.
- Use route/config/view caching where supported.
- Optimize images to WebP/AVIF and responsive sizes.
- Paginate catalogue and admin tables.
- Avoid mandatory Redis, long-running workers or WebSockets in phase 1.
- Use database queue and cron-driven scheduler if supported; verify Hostinger cron and process limits.
- Store public media efficiently and plan object storage/CDN if catalogue volume grows.

Laravel 13 requires PHP 8.3 or newer. Confirm active domain PHP, CLI PHP, Composer platform and required extensions before installation.

## 16. Delivery roadmap

### Phase 0 — Discovery and safety
Inspect current website source, hosting paths, database and existing admin. Take full files and database backups. Identify current URLs, SEO metadata and content to preserve. Build staging; never replace production during initial development.

### Phase 1 — Design system and public website
Responsive homepage, navigation, category/service pages, media catalogue/detail templates, work/case studies, about, contact, campaign brief, CMS and SEO controls.

### Phase 2 — Inventory and media discovery
Category/product/listing models, India location hierarchy, listing management, assets, specifications, rate cards, search, filters, shortlist and CSV import/export.

### Phase 3 — CRM and quotations
Lead pipeline, campaign brief workflow, quote builder, versioning, PDF, email notifications and client enquiry history.

### Phase 4 — Client and vendor portals
Client dashboard and quote acceptance, vendor onboarding and listing submission, staff approval and vendor workflow.

### Phase 5 — Campaign operations and scale
Booking and execution tracking, proof-of-performance reports, analytics, advanced search, integrations, performance and security review.

## 17. First-release acceptance criteria

- Existing production website remains available until cutover is approved.
- Key pages are responsive and tested on mobile.
- Admin can create and publish a media listing with location, assets and rate.
- Visitors can search and filter published listings.
- Visitors can submit a campaign brief and receive acknowledgement.
- Admin can view, assign and update leads.
- Admin can generate a quote with immutable line-item snapshots.
- SEO titles, descriptions, canonical URLs, sitemap and redirects work.
- No private admin/client data is publicly accessible.
- Backups, rollback and deployment checklist are verified.

## 18. Open implementation dependencies

Before coding against production, confirm:
- Existing Adgraph source repository or Hostinger project folder
- Current Laravel/PHP version and database schema, if an existing app is present
- Staging subdomain and database
- Brand logo files, approved colors and image assets
- Whether initial media rates should be public, indicative or quote-only
- Initial media inventory spreadsheet / supplier data

Implementation rule: Start in a separate staging project and preserve the live site. Do not overwrite production files or run destructive migrations until backups and a tested deployment plan exist.
