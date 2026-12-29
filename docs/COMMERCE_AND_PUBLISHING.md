# Commerce and publishing integrations

This document describes the implemented foundation and the integrations that remain deliberately inactive.

## Public routes

- /shop and /shop/view/{slug} — active adult-section products.
- /membership — active membership plan descriptions; there is no checkout.
- /newsletter — adult newsletter request with email confirmation.
- /newsletter/confirm/{token} — confirms a pending newsletter address.
- /newsletter/unsubscribe/{token} — asks the recipient to confirm withdrawal.
- /download/get/{token} — protected download endpoint.
- /sitemap — XML sitemap for published content and active products.

The /kids/ experience has no shop, membership checkout or newsletter signup.

## Administration

- /commerce — adult product catalogue, membership plan form and recent order records.
- /commerce/create and /commerce/edit/{id} — product records and private PDF/EPUB/ZIP uploads.
- /distribution — prepared external publishing records and approval/pause controls.
- /newsletter/manage — newsletter campaign drafts and contact-status counts.

Product prices are integer minor currency units (pence for GBP). Product file uploads are limited to PDF, EPUB and ZIP, validated using the detected MIME type and stored in storage/private/products. The public product page does not expose the private file path.

## Email configuration

Set APP_URL to the complete public application URL and MAIL_FROM to a valid sender address. The current newsletter confirmation and download notification use PHP mail() as a minimal adapter. The host must have working outbound email configured. For production use, replace this with a dedicated email provider adapter and add delivery/retry reporting.

Newsletter contacts remain pending until the confirmation link is used. Confirmation and unsubscribe tokens are stored as SHA-256 hashes. Newsletter signup is adult-only; do not add child email collection. Any children's updates should be designed for parents/guardians and reviewed separately.

## Stripe webhook — test mode only

The endpoint is /webhook/stripe. Set STRIPE_WEBHOOK_SECRET to the signing secret for a Stripe test-mode webhook. The handler:

- Verifies the Stripe-Signature HMAC and timestamp tolerance.
- Records the provider event ID and payload hash.
- Handles duplicate delivery idempotently.
- Accepts checkout.session.completed only when Stripe marks the session paid and livemode is false.
- Matches metadata.order_reference, amount and currency against an existing order.
- Records the payment and marks the order paid only after those checks.
- Issues expiring, limited-use download tokens for eligible downloadable order items.

This repository increment does not create checkout sessions or orders. The webhook is therefore an integration endpoint, not a complete payment journey. Subscription renewals, cancellation, failed invoices, refunds, chargebacks, reconciliation, receipt handling and entitlement lifecycle still need implementation and tests. Do not switch this handler to live payments.

Before any real payment processing, the eligible account holder must complete provider onboarding and review the complete payment, consumer, tax, refund and privacy requirements. Never store card numbers or security codes in this application.

## External publishing

The distribution queue stores a content reference, destination, section, prepared text, approval status, provider ID and resulting URL. Approving a record does not send it anywhere. Buffer and YouTube API adapters, token storage, provider error handling and result callbacks are not connected. YouTube is a manual workflow for now.

Children's content can only be queued to the manual destination through this screen. It must be separately reviewed and audience-labelled by the responsible publisher before any external upload.

## Advertising, print and analytics

The existing advertising tables are disabled by default. No advertising is rendered by these layouts. Do not add behavioural advertising or unnecessary tracking to the children's area. Sponsorship, affiliate disclosure, print-on-demand, KDP metadata export and analytics/reporting are future modules.

## Required test checklist

1. Apply migration 003 on a disposable test database.
2. Create an adult product with a private PDF/EPUB/ZIP file; verify the file cannot be requested by guessing a URL.
3. Verify the product cannot be activated as a downloadable product without an attached file.
4. Create a pending newsletter signup; confirm it remains pending until the email token is used.
5. Test unsubscribe and verify the contact and consent records change to withdrawn.
6. Use Stripe test fixtures with valid and invalid signatures, old timestamps, mismatched amounts, duplicate event IDs and livemode=true.
7. Verify a download token fails before payment, after expiry, after revocation and after its download limit.
8. Verify adult pages never query or display children's content and the children's layout has no commercial signup/navigation.
9. Test the external queue without provider credentials and confirm approval does not make an external API call.
10. Test all routes, uploads and emails on staging before public release.
