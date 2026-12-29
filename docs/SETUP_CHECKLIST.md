# Setup and launch-readiness checklist

Tick items only after they have actually been completed and tested.

The implementation sequence and completion gates are defined in [IMPLEMENTATION_ROADMAP.md](IMPLEMENTATION_ROADMAP.md). Use that document as the build order; this checklist is the operational and launch-readiness companion.

## A. Ownership and identity
- [ ] Confirm project name and domain.
- [ ] Confirm adult/legal ownership arrangements for domain, hosting, payments and platform accounts.
- [ ] Create business email and role-based aliases.
- [ ] Create logo, favicon, profile images, banners and a small brand guide.
- [ ] Set up a password manager and multi-factor authentication.
- [ ] Keep the real account register private; never put credentials or recovery codes in Git.

## B. Hosting and application foundation
- [ ] Confirm supported PHP version and required extensions (PDO MySQL, mbstring, fileinfo, openssl, curl and GD/Imagick as needed).
- [ ] Separate development, staging and production configurations.
- [ ] Point the web document root to `public/`.
- [ ] Configure HTTPS and secure production session cookies.
- [ ] Set database and service credentials through server environment variables.
- [ ] Ensure configuration, logs, backups and private uploads cannot be reached from the web.
- [ ] Configure database and file backups and perform a restore test.
- [ ] Configure private error logging and production-safe error pages.

## C. Core website
- [ ] Finish routing, error handling and shared helpers.
- [ ] Build authentication, password reset and role-based permissions.
- [ ] Build admin navigation and dashboard.
- [ ] Build content, topic, category and tag management.
- [ ] Build media library and safe upload handling.
- [ ] Build source, citation and rights records.
- [ ] Build drafts, previews, review, scheduling, publishing and revision history.
- [ ] Build adult public layouts and navigation.
- [ ] Build separate `/kids/` layout, navigation and content permissions.
- [ ] Build search, related content, sitemap and SEO metadata.
- [ ] Check keyboard accessibility, mobile layouts and page performance.

## D. Commercial foundations
- [ ] Define products, orders, order items and fulfilment records.
- [ ] Build secure digital download delivery.
- [ ] Build configurable membership plans and entitlements.
- [ ] Integrate Stripe in test mode only.
- [ ] Verify webhook signatures and idempotent event processing.
- [ ] Test successful, failed, duplicate, delayed and refunded payment events.
- [ ] Test membership renewal, cancellation, expiry and access revocation.
- [ ] Document adult account-holder and provider eligibility requirements.
- [ ] Review business, tax, refund and consumer-rights arrangements before live sales.

## E. Newsletter and distribution
- [ ] Select a suitable newsletter provider.
- [ ] Configure consent, unsubscribe and suppression handling.
- [ ] Keep adult communications separate from parent/guardian-facing children's updates.
- [ ] Establish adult social accounts under appropriate ownership.
- [ ] Establish adult YouTube channel.
- [ ] Establish any children's channel only with adult supervision and correct platform settings.
- [ ] Connect Buffer where supported and eligible.
- [ ] Document manual YouTube upload steps.
- [ ] Store outbound post status and links in the admin system.
- [ ] Test provider failure, retry and duplicate-prevention behaviour.

## F. Products and future income
- [ ] Prepare ebook and download product types.
- [ ] Prepare print-on-demand product and fulfilment fields.
- [ ] Document book publishing workflow.
- [ ] Prepare configurable advertising placements, disabled by default.
- [ ] Prepare affiliate and sponsorship records, disabled until suitable agreements and disclosures exist.
- [ ] Confirm rights and licences for every product and media asset.

## G. Privacy, safety and operations
- [ ] Review privacy, cookie and data-retention requirements.
- [ ] Review children's privacy and safeguarding requirements.
- [ ] Review accessibility and content moderation arrangements.
- [ ] Add admin audit logs and destructive-action confirmations.
- [ ] Document data access, correction and deletion request handling.
- [ ] Document scheduled jobs and monitor their success.
- [ ] Document incident response and integration shutdown.
- [ ] Test backup restoration and deployment rollback.
- [ ] Write weekly publishing procedure and reusable checklist.

## Ready-to-operate test

The platform is not ready merely because pages load. An administrator must be able to create a draft, add sources and media, preview it, approve and publish it, connect related content, and see publication status without editing PHP. Payment and email flows must pass sandbox tests, and privacy, backup and recovery procedures must be documented.
