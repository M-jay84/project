# Implementation roadmap

This is the working build plan for turning the starter repository into the complete publishing platform. Work through the six stages in order. Each stage must be implemented and tested before the next one is treated as complete.

The aim is a straightforward PHP/MySQL application that is easy to maintain. Keep the existing lightweight controller, method and view approach where it fits; do not introduce a large framework without a clear need.

## Stage 1 — Establish the database schema

**Outcome:** a versioned, documented MySQL schema that supports the website now and leaves clear extension points for future publishing and commercial features.

### Core tables

- users — administrator and staff accounts, login identity, password hash, status and timestamps.
- roles, permissions, role_permissions, user_roles — server-enforced role-based access.
- topics, categories, tags — the subject taxonomy and navigation structure.
- content — common content record with type, audience area, title, slug, summary, body, status, author, reviewer, publication dates and SEO fields.
- content_revisions — revision history and editorial changes.
- content_relations — links between related content records.
- media — image/audio/video metadata, alt text, storage location and rights metadata.
- sources and content_sources — research references and citations.
- rights_records — copyright status, licence, rights holder, attribution and permitted uses.
- settings — controlled application settings.
- audit_logs — security-sensitive and administrative actions.

### Commercial and publishing tables

Design these relationships in the schema, even if their integrations are activated later:

- products, product_files, orders, order_items, payments.
- membership_plans, subscriptions, entitlements.
- provider_events — unique provider event IDs for webhook idempotency.
- newsletter_contacts, newsletter_consents, newsletter_campaigns.
- distribution_items — prepared external posts, destination, approval, schedule, provider ID and published URL.
- advertising_slots and advertising_campaigns.
- download_tokens or an equivalent controlled download record.

### Schema rules

- Use InnoDB, utf8mb4, foreign keys and appropriate indexes.
- Use integer primary keys unless a specific relationship requires otherwise.
- Store money as integer minor units with an ISO currency code; never use floating point for money.
- Store timestamps consistently in UTC.
- Use explicit status fields and document their allowed values.
- Keep adult and children's content identifiable by an explicit audience/section field. Do not rely on URL alone for access control.
- Do not create child-facing accounts or purchase records as a default requirement.
- Keep payment provider IDs and minimum reconciliation data; never store card details.
- Keep private file paths and download assets outside the public web root.
- Use numbered, repeatable SQL migrations. Never rely on manually editing a production database.

### Completion checks

- A clean database can be created from the migration files.
- Migrations can be applied in order and their status is recorded.
- Foreign keys, unique constraints and indexes are tested.
- A documented entity relationship overview explains the main tables.
- A rollback or forward-fix approach is documented for each migration.

## Stage 2 — Finish the application foundation using PDO

**Outcome:** every application database operation uses one consistent, secure PDO layer.

### Deliverables

- A single PDO connection factory using the existing environment-based configuration.
- PDO exception mode, associative fetch mode, native prepared statements where supported, and explicit connection charset.
- A small, consistent database API for queries, single-row fetches, row sets and transactions.
- Prepared statements for every variable value; no SQL interpolation of user input.
- Central request/bootstrap flow, routing, shared helpers and error handling.
- Production-safe error pages and private error logging.
- Environment configuration for development, staging and production.
- A health check that confirms the app can connect without exposing credentials or database details.

### Completion checks

- No legacy mysqli or ad-hoc database connections remain.
- Database errors are logged privately and are not shown to visitors.
- Transactions roll back correctly after failures.
- The application starts with valid environment configuration and fails safely when required configuration is missing.
- PHP syntax checks pass on the supported PHP version.

## Stage 3 — Build authentication and administration

**Outcome:** authorised staff can securely sign in and manage the platform from one admin area.

### Authentication

- Registration is disabled by default; administrator accounts are provisioned deliberately.
- Login and logout, secure password hashing and password verification.
- Password reset using expiring, single-use tokens.
- Session ID regeneration after login and privilege changes.
- Secure, HTTP-only, SameSite cookies and HTTPS in production.
- CSRF protection on all state-changing requests.
- Login throttling and generic authentication errors.
- Optional administrator two-factor authentication when a suitable provider or implementation is selected.

### Administration

- Admin dashboard and navigation.
- Roles and permissions, checked on the server for every protected action.
- Initial roles: administrator, editor, reviewer and read-only/reporting user. Add finance/operator permissions only when the workflow needs them.
- User and staff management.
- Audit log for sign-ins, permission changes, publishing, payment administration and destructive actions.
- Confirmation and archive/restore flows for high-impact actions.
- Admin settings for site identity, navigation, feature switches and integrations.

### Completion checks

- Anonymous visitors cannot access admin routes or actions.
- A user cannot gain permissions by changing a URL or form field.
- CSRF, session expiry, throttling and password reset tests pass.
- Important actions appear in the audit log.
- Least-privilege roles have been tested.

## Stage 4 — Build the content management system

**Outcome:** content can be researched, created, reviewed, related and published without editing PHP.

### Content management

- Create, edit, preview, duplicate, archive and restore content.
- Content types for articles, ancient texts, biographies, mythology, philosophy, books, documentaries, videos, podcasts, stories, activities, puzzles and downloads.
- Audience/section designation for adult or children's content.
- Draft, in-review, approved, scheduled, published and archived states.
- Author and reviewer assignment, publication dates and revision history.
- Categories, tags, topics and related-content links.
- SEO title, description, canonical URL and social sharing metadata.
- Search and filtering in the admin area.
- Source/citation management and rights/licence records.
- Media library with safe upload validation, thumbnails, alt text and attribution.
- Secure preview links and protected delivery for private or paid files.

### Editorial workflow

1. Create an idea or research record.
2. Add sources and rights information.
3. Draft the content and attach media.
4. Preview the page.
5. Submit for review.
6. Approve and publish now or schedule it.
7. Record external distribution separately.
8. Correct, archive or withdraw while retaining the revision trail.

External social, email or video publication must require explicit approval. Automation may prepare content and schedules, but it must not silently publish unreviewed material.

### Completion checks

- An editor can complete the full workflow without database access or PHP edits.
- Revisions and source/rights records remain attached to the correct content.
- Upload validation rejects disallowed files.
- Private downloads cannot be accessed by guessing a file URL.
- Adult and children's content permissions are enforced server-side.

## Stage 5 — Build the adult and children's website layouts

**Outcome:** two clearly distinct public experiences use the same well-managed content platform.

### Main website

- Main navigation, homepage and topic landing pages.
- Article and text reading layouts.
- Search, category and tag pages.
- Related content and featured content.
- Books, products, downloads and media pages.
- Responsive layouts, accessible navigation and readable typography.
- SEO metadata, sitemap, canonical URLs and social previews.

### Children's section at /kids/

- Separate visual identity, navigation and age-appropriate templates.
- Children's stories, songs, cartoons, colouring pages, activities, puzzles and printable resources.
- No behavioural advertising, profiling or unnecessary tracking.
- No direct child-facing purchase, subscription or newsletter signup flows.
- Parent/guardian-facing information and purchasing routes kept separate.
- Children's content reviewed before publication and external distribution.
- Correct audience designation applied when publishing to external platforms.

### Shared requirements

- Reuse common safe components without merging the two experiences.
- Keep section-specific navigation and content queries explicit.
- Escape output and validate all route parameters.
- Test keyboard use, mobile layout, contrast, accessibility and performance.
- Add privacy-respecting analytics only after the privacy review.

### Completion checks

- Both sections work on desktop and mobile.
- Children's pages do not expose adult-only products or account controls.
- Content appears in the correct section and search results.
- Navigation, metadata, sitemap and accessibility checks pass.

## Stage 6 — Add commercial and publishing integrations

**Outcome:** the site is ready to accept eligible payments, distribute approved content and support future publishing and revenue streams.

Build integrations behind provider adapters and feature switches. Use sandbox/test environments first. Do not activate live transactions until the responsible adult/legal account holder has completed the provider's eligibility and onboarding requirements.

### Payments and memberships

- Stripe test-mode integration.
- One-off donations and recurring membership plans.
- Products, orders, order items, payment records and receipts.
- Subscription lifecycle and membership entitlements.
- Verified webhook signatures, unique event IDs, idempotent processing and retry handling.
- Refund, cancellation, renewal and failed-payment handling.
- Admin reconciliation and audit trail.
- No card details stored by this application.

### Digital products and physical publishing

- Paid ebook, artwork, printable and resource downloads.
- Protected file delivery with expiring or limited-use links.
- Product catalogue and order fulfilment status.
- Print-on-demand provider adapter for posters, prints and merchandise.
- Book publishing workflow and metadata export for services such as KDP.
- Rights checks for source texts, translations, introductions, notes, artwork and fonts.

### Newsletter and distribution

- Newsletter provider adapter, consent records, unsubscribe and suppression handling.
- Adult newsletter and parent/guardian-facing children's updates kept distinct.
- Campaign preparation, review, scheduling and reporting.
- Buffer integration for supported adult social channels, subject to provider access.
- YouTube upload/publishing records; begin with a documented manual workflow.
- Separate supervised workflow for children's media and platform audience settings.
- Provider tokens stored only in server environment/secret storage.

### Advertising and other revenue

- Configurable advertising placements, disabled by default.
- Sponsorship and affiliate records with clear disclosure fields.
- Membership and premium content access.
- Reporting for sales, donations, memberships, campaign status and site usage.
- Children's pages excluded from behavioural advertising and unnecessary tracking.

### Completion checks

- Payment test cases cover success, failure, duplicate events, delayed events, refunds and subscription changes.
- Entitlements change only after verified server-side provider events.
- Newsletter consent, unsubscribe and suppression are tested.
- External publishing requires approval and records the resulting provider ID/URL.
- Integrations can be paused independently without taking down the website.
- No secrets are committed to the repository or exposed to the browser.

## Definition of complete

The platform is ready for routine publishing when all six stages have passed their completion checks, backups and restore procedures are tested, the privacy and rights reviews are complete, and an administrator can manage the complete content lifecycle without editing application code.

## Working rule

Implement one stage at a time. Commit working increments, include migration and test changes with the feature they support, and update this document as each completion check is verified. A planned feature is not complete merely because its table, route or placeholder screen exists.


## Implementation status — December 2026

The initial implementation of stages 5 and 6 has been added to the repository. This is a development increment, not a claim that all completion checks or external provider integrations have passed.

### Stage 5 implemented foundations
- Adult homepage, article list/search, article detail, books, topics and category pages read from published CMS records.
- Separate `/kids/` homepage, article, topic, category and search pages use a dedicated layout and section-filtered repository queries.
- Responsive adult and children's stylesheets, keyboard-operable mobile navigation, skip links and reduced-motion support.
- Escaped content output, source lists, related content, canonical metadata, Open Graph basics and an XML sitemap.
- Public image delivery checks that the image is attached to published content; private originals remain outside the document root.

### Stage 6 implemented foundations
- Adult-only product catalogue, admin product management and private PDF/EPUB/ZIP upload.
- Membership plan administration and public plan listing; checkout is not enabled.
- Stripe webhook signature verification, event idempotency, order amount/currency matching and test-mode-only checkout completion handling.
- Expiring, limited-use download tokens and a protected download endpoint that checks paid order/payment records.
- Adult newsletter double opt-in and unsubscribe token workflow; campaign draft records.
- External distribution draft/approval/pause queue; it does not publish to Buffer or YouTube.
- Advertising tables remain disabled by default and no advertising code is shown in the children's area.

### Not yet complete / must be tested
- Run migration 003 and verify all migrations on the actual MySQL/MariaDB installation.
- Test public routes and section isolation with real adult and children's published records.
- Test product upload, test-mode webhook events, paid order matching, duplicate events and protected downloads.
- Configure mail delivery and verify confirmation/unsubscribe emails.
- Add provider-specific Buffer, YouTube and newsletter adapters; configure print-on-demand and book-export workflows if required.
- Implement subscription lifecycle events, membership entitlements, refunds, cancellations and reconciliation before any live payment use.
- Add ad provider controls, analytics and operational reporting only after privacy and eligibility review.
- Run accessibility, responsive, privacy, rights and security reviews.

Do not enable live payments or real provider publishing from this increment. Payment-provider onboarding and any live transaction setup must be handled by an eligible account holder. Children's areas must remain free of direct purchase flows, behavioural advertising and child email signup.
