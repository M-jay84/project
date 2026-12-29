# Publishing Platform Project

A PHP/MySQL publishing and media platform covering religious texts, ancient philosophy, mythology and historical material, with a separately presented children's section.

The immediate objective is to build the complete foundation before producing a regular stream of content. Once the platform is ready, the ongoing workflow should be primarily: create content, add it to the website, prepare platform-specific versions, review, and publish.

**Content volume, audience growth and monetisation are not initial development priorities.** The priority is a reliable, simple system that is ready for future use.

## Project principles

- One main website with a dedicated children's area at `/kids/`.
- One central administration system and content library.
- Modular PHP and MySQL application using **PDO** for database access.
- Build foundations for future revenue streams without activating or paying for every service immediately.
- Prefer third-party services for payments, email delivery, social scheduling, print-on-demand and fulfilment.
- Make routine publishing quick and straightforward.
- Keep adult and children's experiences, data handling and publishing workflows appropriately separated.
- Use drafts, review and explicit approval before external publication.

## Existing application structure

The initial project uses a lightweight controller and method-file structure:

- `public/` is the web document root.
- `App/Controllers/` contains URL controllers.
- `App/Methods/` contains one PHP file per controller action.
- `App/Views/` contains page templates and layouts.
- `App/Helpers/functions.php` contains shared helper functions.
- `App/Libs/` contains shared application classes.
- URL pattern: `/controller/method/parameter`.
- Development database settings and URL are configured in `App/init.php`. Production credentials must not be committed.

Retain this lightweight approach where it remains suitable. Use PDO with prepared statements for database access.

## Website

### Main / adult website

The main website is the central publishing and commercial hub.

Planned areas:

- Articles and research.
- Ancient and historical texts.
- Religion, philosophy and mythology.
- Books and publications.
- Documentaries and videos.
- Podcasts and audio.
- Puzzles and interactive features.
- Downloads and printable resources.
- Shop and merchandise.
- Donations and memberships.
- Newsletter and subscriber content.

### Children's area

The children's experience will be available at `/kids/`, with its own visual identity, navigation and age-appropriate content.

Planned areas:

- Children's stories and storybooks.
- Songs and cartoons.
- Colouring pages.
- Educational activities and puzzles.
- Worksheets and printable packs.
- Children's ebooks and printed books.

The children's area should be privacy-first. Avoid collecting children's personal information or creating child-facing commercial account flows where possible. Parent/guardian involvement is required for relevant purchases, subscriptions and account arrangements. Children's content must be reviewed and correctly designated on external platforms, including YouTube's Made for Kids settings where applicable.

## Administration system

A single admin dashboard should manage the website and its publishing operations.

Planned modules:

- Dashboard and overview.
- Articles, topics, categories and tags.
- Books and publications.
- Products and shop.
- Videos and documentaries.
- Podcasts and audio.
- Children's content.
- Downloads and printable resources.
- Puzzles and activities.
- Newsletter campaigns and subscriber administration.
- Membership plans and access.
- Donations and payment records.
- Advertising placements.
- Social publishing records and links.
- Website settings, users, roles and permissions.
- Sources, citations and copyright/licensing records.

Content should support drafts, scheduled publication, featured images, SEO fields, revisions, related content and publication status.

## Central content library and reuse

Content should be organised around topics and reusable content records rather than isolated pages.

Example: a topic such as the Gospel of Thomas may connect to a main article, short historical facts, social graphics and short-form video, a longer documentary, a podcast episode, an ebook, and related educational material where appropriate.

Each item remains independently editable and publishable, while links between items allow related-content pages and cross-promotion.

Prepare reusable templates for historical articles, biographies, ancient text entries, mythology entries, philosophy explainers, documentary scripts, podcast episodes, social posts, children's stories, educational activities, ebooks and downloadable products.

The system should prepare content for different destinations but require human review and approval before external publication.

## Payments and memberships

Use Stripe as the intended website payment provider, subject to account eligibility and appropriate adult/legal account-holder arrangements.

Prepare support for:

- One-off donations.
- Recurring donations, if enabled.
- Monthly and annual memberships.
- Configurable membership tiers.
- Digital product purchases.
- Physical product orders.
- Payment history and receipts.
- Refunds and failed payments.
- Subscription cancellation and renewal.
- Stripe webhooks and reliable event processing.

Initial membership model:

- **Free:** standard public content.
- **Supporter:** configurable premium articles, newsletters or downloads.
- **VIP:** broader premium library and additional benefits.

Stripe processes payments; the website database controls access. Webhook handling must be idempotent and verify payment events before granting access. Children's access must not depend on children making purchases or managing subscriptions.

## Products and publishing

### Digital products

Ebooks, illustrated publications, printable posters and artwork, worksheets, activity packs, colouring pages and books, digital bundles and premium downloads. Support secure download delivery after confirmed payment.

### Printed books

Prepare for print-on-demand and publishing services such as Amazon KDP. Do not hold stock as a default requirement.

### Merchandise

Prepare for third-party fulfilment of posters, prints, bookmarks, keyrings and other suitable items.

Product records should support title, description, category, images, price, product type, fulfilment method, download file, publication status and rights information.

Maintain a rights record for every publication. A public-domain source text does not automatically make a modern translation, introduction, notes or illustrations public domain.

## Social media and media accounts

### Adult channels

- X.
- Instagram.
- TikTok.
- YouTube.

Use Buffer as the intended scheduling and management service for the three adult social accounts where supported. YouTube uploads will initially be managed manually.

### Children's channel

Prepare a separate, adult-supervised children's YouTube channel and matching branding. Manage uploads manually initially. Apply the correct audience designation and platform requirements.

The website should store links and publishing status for external posts and videos. Do not assume every external platform offers the same publishing API or automation permissions.

## Newsletter

Use a dedicated email/newsletter provider rather than relying on ordinary website email delivery.

Prepare adult newsletter subscriber management, separate parent/guardian-oriented children's updates where needed, consent records and subscription source, welcome messages, segmentation, free and premium editions, scheduled campaigns, unsubscribe and suppression handling, and delivery statistics.

Avoid collecting children's email addresses or directly marketing to children. Use parent/guardian-facing communications and appropriate consent.

## Advertising and future revenue

Prepare the website to support future monetisation without requiring a redesign.

Potential revenue sources:

- Display advertising.
- Sponsored articles and featured content.
- Donations.
- Monthly and annual memberships.
- Premium newsletters.
- Ebooks and downloads.
- Printed books.
- Merchandise.
- Sponsored videos and podcasts.
- Affiliate links.
- Premium educational resources.

Advertising placements should be configurable and switchable in the admin area, including header, sidebar, in-article, between-content, footer and mobile placements.

Do not assume every page view produces revenue. Advertising depends on provider eligibility, impressions, viewability, geography and other factors. Children's pages should not use behavioural advertising or unnecessary tracking.

## Analytics

Prepare a reporting dashboard for website visitors and page views, popular content and search activity, product sales and orders, donations, active memberships, newsletter subscribers and campaign results, YouTube and social performance, and revenue summaries.

Keep external platform analytics distinct from first-party website statistics and only collect data that is necessary and appropriately disclosed.

## Technical direction

- PHP application.
- MySQL database.
- **PDO** for all database access, using prepared statements.
- Modular classes and clear separation of concerns.
- Central configuration outside the public web root where hosting permits.
- Secure authentication, role-based permissions and administrator two-factor authentication where available.
- CSRF protection, output escaping, validation and secure session handling.
- Stripe webhook signature verification and idempotent processing.
- Secure digital download delivery.
- Error logging and audit trails.
- Automated database and file backups.
- SSL.
- Separate staging and production environments.
- Responsive desktop and mobile layouts.

The exact directory structure and database schema will be decided during technical design. Avoid prematurely creating empty modules or tables before their responsibilities and relationships are defined.

## External services and account register

Create an account register recording service, purpose, account owner, setup status, connection status, renewal/cost and notes. Do not store passwords, API secrets or recovery codes in the repository.

| Service | Purpose | Timing |
|---|---|---|
| Domain registrar | Domain ownership | Foundation |
| Hosting provider | Website and database | Foundation |
| Business email | Project communications | Foundation |
| Stripe | Payments and subscriptions | Prepare early; activate when eligible |
| Buffer | Adult social scheduling | Prepare early |
| X | Adult social channel | Prepare early |
| Instagram | Adult social channel | Prepare early |
| TikTok | Adult social channel | Prepare early |
| YouTube | Adult video channel | Prepare early |
| Children's YouTube channel | Children's media | Adult-supervised setup |
| Newsletter provider | Email distribution | Prepare early |
| Google Search Console | Search indexing | Website launch |
| Analytics provider | Traffic reporting | Privacy-reviewed setup |
| Ad provider | Advertising | Later, subject to eligibility |
| Amazon KDP | Book publishing | Later |
| Print-on-demand provider | Printed products and fulfilment | Later |
| Affiliate programmes | Product referrals | Later, subject to eligibility |

Account creation, contracts, payments and platform monetisation must follow each provider's age, identity, legal and eligibility requirements. An adult must own or supervise accounts where required.

## Legal, privacy and rights

Before public launch, prepare and review:

- Privacy notice.
- Cookie notice and consent controls where required.
- Website terms.
- Shop terms and refund policy.
- Digital download terms.
- Newsletter consent and unsubscribe process.
- Data retention and deletion procedures.
- Children's privacy and safeguarding approach.
- Copyright, translation and image licensing records.
- Accessibility checks.
- Appropriate business, tax and record-keeping arrangements.

Use a privacy-first approach, especially in the children's section. Do not launch tracking, advertising or data collection until the relevant compliance requirements have been reviewed.

## Weekly operating workflow

The intended routine is six days of research and production followed by one publishing/administration day.

### Research and production days

- Research subjects and collect reliable sources.
- Draft articles and scripts.
- Prepare images and graphics.
- Produce videos, audio and podcasts.
- Prepare publication and download files.
- Create suitable social content.
- Review rights and accuracy.

### Publishing day

- Publish approved website content.
- Schedule adult social posts through Buffer.
- Upload adult YouTube videos manually.
- Upload reviewed children's content through the supervised channel.
- Add or update products and downloads.
- Prepare and send the newsletter.
- Check links, images and publication status.
- Review statistics and record follow-up work.

The admin dashboard should include a reusable weekly checklist and per-item publishing status.

## Implementation order

### Phase 1 — Project foundation

- Confirm project name and domain.
- Confirm adult/legal ownership arrangements.
- Set up hosting, email and brand assets.
- Establish repository conventions and environments.

### Phase 2 — Core website

- Build application foundation using PHP and PDO.
- Implement authentication, roles and admin layout.
- Design database schema.
- Build content, topic, category and media management.
- Build public adult website and children's section.

### Phase 3 — Commercial foundations

- Build products, orders and digital delivery.
- Integrate Stripe in test mode.
- Implement donations, memberships and webhook processing.
- Add newsletter integration and consent handling.

### Phase 4 — Distribution

- Establish social and video accounts under appropriate ownership.
- Configure Buffer connections.
- Add external post/video records and publishing checklists.
- Configure search indexing and privacy-reviewed analytics.

### Phase 5 — Future services

- Prepare advertising placements.
- Prepare print-on-demand and book publishing workflows.
- Prepare affiliate and sponsorship support.

### Phase 6 — Testing and launch readiness

- Test mobile and desktop.
- Test permissions and security.
- Test payments, refunds and webhook retries in test mode.
- Test membership access and expiry.
- Test downloads and email subscription flows.
- Test backups and restoration.
- Review privacy, children's safeguards and rights records.
- Document routine publishing procedures.

## Definition of ready

The foundation is ready when:

1. The website and children's section work.
2. An administrator can add, edit, review and publish content without editing application code.
3. Content can be linked across articles, media, books and products.
4. Payment and membership workflows have been tested safely in test mode.
5. Newsletter and social publishing workflows are documented and connected where appropriate.
6. Future product, advertising and publishing integrations have clear extension points.
7. Backups, security, privacy and operational documentation are in place.

At that point, content production and publishing can become the main ongoing work.


## Supporting project documents

Use these documents alongside this overview:

- [`docs/IMPLEMENTATION_ROADMAP.md`](docs/IMPLEMENTATION_ROADMAP.md) — the six-stage build plan covering schema, PDO foundation, authentication/admin, CMS, adult and children's layouts, and commercial/publishing integrations.
- [`database/README.md`](database/README.md) — database requirements, migration command, schema overview and PDO usage.
- [`docs/TECHNICAL_ARCHITECTURE.md`](docs/TECHNICAL_ARCHITECTURE.md) — application boundaries, PDO/configuration, content lifecycle, uploads, permissions, payments, integrations, scheduled jobs, privacy, testing and delivery sequence.
- [`docs/SETUP_CHECKLIST.md`](docs/SETUP_CHECKLIST.md) — practical foundation, implementation and launch-readiness checklist.
- [`docs/ACCOUNT_REGISTER_TEMPLATE.md`](docs/ACCOUNT_REGISTER_TEMPLATE.md) — template for tracking external services, ownership and setup status. Keep the completed register private and never record credentials in Git.

The database configuration reads credentials from server environment variables. Configure `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, optional `DB_CHAR` and `APP_URL` in each environment. Do not commit live credentials.


## Administration and CMS

The staff login, admin dashboard, staff account management, content workflow and private image upload are documented in [docs/ADMIN_AND_CMS.md](docs/ADMIN_AND_CMS.md). Provision the first administrator with `bin/create-admin.php` after running the migrations. There is no public staff registration.

Scheduled publishing uses `bin/publish-scheduled.php`; configure it as a recurring CLI task after testing. See docs/ADMIN_AND_CMS.md for setup details.


## Public website and commercial foundations

The public adult website now reads published content from the shared CMS, with article, book, topic, category and search pages. The children's area at `/kids/` uses a separate layout and section-filtered queries. Public media is served through an ID-based endpoint only when attached to published content; originals remain outside the public web root. A sitemap is available at `/sitemap`.

The adult shop catalogue, product administration and private PDF/EPUB/ZIP file storage are in place. Membership plans can be listed and configured, but checkout is not enabled. Stripe webhook handling is test-mode only and verifies signatures, event IDs, order totals and currency before recording a payment. Protected download links are issued after a verified test checkout event.

The adult newsletter signup uses email confirmation and an unsubscribe link. Campaign drafts and external publishing queue records can be managed by staff. Buffer and YouTube provider publishing, newsletter provider delivery, live checkout, recurring subscription lifecycle, advertising delivery, print-on-demand and analytics still require separate provider integrations and testing. Children's pages do not contain shop, newsletter signup or direct purchase flows.

See [Commerce and publishing integrations](docs/COMMERCE_AND_PUBLISHING.md) for route details, environment configuration and the remaining provider work.
