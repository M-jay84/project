# Technical architecture and operational requirements

This document supplements the project overview in the root README. It defines cross-cutting requirements that should be followed while implementing modules. It does not prescribe a large framework or require every future integration to be built in the first release.

## 1. Application boundaries

The shared database layer is `App/Libs/DB.php`. It exposes `DB::instance()` / `DB::connection()`, `DB::run()`, `DB::fetch()`, `DB::fetchAll()`, `DB::insert()` and `DB::transaction()`. Existing `run()`, last-insert-ID and explicit transaction methods remain supported. New multi-query writes should use `DB::transaction()` so exceptions trigger rollback.

Database changes live in numbered SQL files under `database/migrations/` and are applied from the repository root with `php bin/migrate.php`. The runner records a SHA-256 checksum for each applied migration and refuses modified applied migrations. Add a new migration for every schema change. See [database/README.md](../database/README.md) for setup and operational notes.

- Keep `public/` as the only web document root.
- Keep controllers thin: validate the request, check permissions, call a service/model and select a view.
- Keep database access in the existing PDO layer and purpose-specific repositories/models. Use prepared statements for all variable values.
- Keep business rules in service classes rather than duplicating them in controllers or templates.
- Keep templates focused on presentation and escape output by default.
- Keep third-party integrations behind small provider-specific adapters so a provider can be changed without rewriting content or membership logic.
- Keep adult and children's routes, layouts, navigation and permissions distinct while sharing safe common infrastructure.

## 2. Configuration and secrets

Configuration is read from server environment variables. Do not commit live credentials. The repository's `App/Config/database.php` uses environment variables and intentionally has no usable database password fallback. Local developers must set `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` and optionally `DB_CHAR`. Set `APP_URL` for the public application URL.

Keep Stripe secret keys, webhook secrets, newsletter API keys and social provider tokens in server environment variables. Never send them to the browser, write them to logs, or store them in source control. Use separate test and live credentials.

## 3. Content lifecycle

Recommended states:

1. Idea
2. Researching
3. Draft
4. In review
5. Approved
6. Scheduled
7. Published
8. Archived or withdrawn

A content record should track its type, title, slug, summary, body or structured payload, status, audience area, author, reviewer, timestamps, featured media, SEO fields and revision history. Keep source references and rights records linked to content and media. A published item should retain a clear correction history.

Topics are the central relationship layer. A topic can link articles, source texts, biographies, books, videos, audio, social posts, products and activities. Linked items remain separately editable. Avoid storing copies of the same content in multiple unrelated tables just to show it in different places.

## 4. Media and uploads

- Keep private originals and paid files outside the public document root.
- Validate actual MIME type, extension, size and dimensions; generate a safe server-side filename.
- Use an allowlist per upload purpose and prevent server-side execution in upload directories.
- Generate web-friendly image sizes and thumbnails.
- Store alt text, creator, source, licence, rights holder and attribution where applicable.
- Serve paid files only after checking the relevant order or entitlement. Use controlled or expiring download URLs and rate limits.
- Record upload, processing and delivery failures for administrators without exposing private file paths.

## 5. Permissions and administration

Use least-privilege roles, for example administrator, editor, reviewer, finance/operator and read-only analyst. The exact roles can be configured later. Check permissions server-side for every protected action; hiding a button is not access control.

Use CSRF protection for state-changing requests, output escaping, input validation, secure password hashing, session ID regeneration after login, login throttling and secure cookie settings. Add two-factor authentication for privileged accounts when supported. Record important admin actions in an audit log. Do not log secrets or unnecessary personal/payment data.

Require explicit confirmation for destructive or financially significant actions. Prefer archive/restore over permanent deletion where practical.

## 6. Payments and entitlements

Keep these records distinct:
- Order: what was requested or purchased.
- Payment: provider transaction and financial state.
- Subscription: recurring provider agreement and its state.
- Entitlement: what the website currently permits the account to access.

A browser return URL is not proof of payment. Verify Stripe webhook signatures, persist provider event IDs, process events idempotently, and handle retries, duplicate delivery and out-of-order events. Grant or revoke entitlements from verified server-side payment/subscription state. Store provider IDs and minimum reconciliation data only; never store card details.

Build and test in Stripe test mode. Before live transactions, the responsible adult/legal account holder must complete provider onboarding and eligibility checks. Keep child-facing areas free of direct purchase or subscription flows; parent/guardian-facing purchasing must be separate.

## 7. Newsletter and social distribution

Store the approved source content separately from platform-specific adaptations. A distribution record should include destination, content reference, prepared text/media, approval status, scheduled time, provider ID, published URL, attempt count and last error.

Use explicit approval before sending or publishing externally. Check provider capabilities and account eligibility rather than assuming an API exists. Handle provider rate limits, outages and token expiry. Keep a pause switch for scheduled publishing and integrations. Store adult and parent/guardian-facing children's communications separately, with consent and unsubscribe/suppression records.

## 8. Scheduled jobs

Use hosting cron or a simple application scheduler for work that should not depend on a visitor loading a page. Examples include scheduled publication, email queue processing, retrying failed integration events, subscription reconciliation, expiring temporary download links, cleanup and routine reports.

Each job should be safe to retry, prevent overlapping runs where necessary, log start/end and outcome, and expose failures to administrators. Do not put long-running video processing or large file work inside ordinary page requests.

## 9. Privacy and children's safeguards

Collect only information needed for a stated purpose. Define retention periods and deletion procedures. Document processors and external services. Provide a process for privacy requests. Avoid child accounts, profiling, behavioural advertising and unnecessary tracking. Children's content and external destinations must be reviewed before publication. Communications about children's material should be directed to parents/guardians where appropriate.

Review applicable UK privacy, consumer, advertising, accessibility and children's requirements before launch. Technical implementation alone does not establish legal compliance.

## 10. Reliability and release process

- Keep development, staging and production separate.
- Use versioned SQL migrations or schema scripts.
- Test changes on staging before production.
- Back up both database and files and test restoration periodically.
- Keep a rollback procedure for deployments and database changes.
- Disable detailed PHP error display in production and log errors privately.
- Add automated syntax checks and tests for routing, permissions, CSRF, uploads, downloads, publishing and webhook processing.
- Test against the actual production PHP version and extensions.
- Document cron jobs, environment variables, backup locations, restore steps and emergency shutdown of external integrations.

## 11. Recommended delivery sequence

1. Secure configuration, routing, error handling and PDO foundation.
2. Authentication, roles, admin shell and audit logging.
3. Content, topic, category, source, rights and media management.
4. Adult public site and separate children's experience.
5. Search, SEO, accessibility and publishing workflow.
6. Product catalogue, orders and protected downloads.
7. Stripe test integration and membership entitlements.
8. Newsletter and external publishing records/integrations.
9. Scheduled jobs, reporting and operational controls.
10. Advertising, print-on-demand, affiliates and sponsorship extensions.

This sequence produces a useful content platform before adding every commercial integration. It also keeps future services possible without building unused complexity too early.


## 12. Public website and commercial modules

The public content repository is `App/Libs/PublicContent.php`. It applies the adult/kids section and published-state filters in every query. Public templates escape body content as text; rich HTML is not executed. Public image delivery uses `/media/view/{id}` and checks that the image belongs to published content before reading from private storage.

The shop is adult-section only. Product files are private PDF, EPUB or ZIP documents. Download access is granted only through a hashed, expiring token linked to an order item, a paid order and a successful payment record. The Stripe webhook endpoint accepts signed test-mode checkout completion events only; it checks the provider amount and currency against the order and records the provider event idempotently. No card data is stored and this increment does not create checkout sessions.

Newsletter signups are adult-only and remain pending until the email confirmation token is used. Unsubscribe tokens are separate and can withdraw consent. External distribution items are prepared and approved in the admin queue but are not sent to external providers. Membership plans are catalogue records only; subscription checkout and entitlement lifecycle processing are not active.

Environment variables used by the integrations:
- `MAIL_FROM`: validated sender address for confirmation and download emails; configure PHP mail delivery or replace it with a provider adapter.
- `STRIPE_WEBHOOK_SECRET`: Stripe test-mode webhook signing secret. The handler rejects events marked as live mode.
- `APP_URL`: full public base URL, used when constructing links.
- `SITE_NAME`: optional public site label.

Never commit provider credentials. Do not enable live payments until an eligible account holder completes the provider's onboarding and the full payment/refund/subscription test suite is in place.
