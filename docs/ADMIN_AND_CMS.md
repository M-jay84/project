# Administration and content management

## First administrator

There is no public staff registration. After applying migrations, provision the first administrator from PowerShell:

\`\`\`powershell
$env:ADMIN_PASSWORD = "use-a-long-unique-password-here"
C:\xampp\php\php.exe bin\create-admin.php admin admin@example.com "Site Administrator"
Remove-Item Env:ADMIN_PASSWORD
\`\`\`

Use a unique password of at least 12 characters. The password is supplied through the process environment, not as a command-line argument. The command refuses to create a second initial administrator. Create further staff accounts in the admin area.

Staff sign in at /auth/login. The dashboard is /admin. Password reset tokens are single-use and expire after 30 minutes; configure MAIL_FROM and PHP mail delivery before relying on email resets. Roles and permissions are seeded by migration 002 and checked on the server for each protected route and action.

## Roles

- administrator: all seeded permissions.
- editor: create and edit content and manage editorial metadata.
- reviewer: review and approve content and publish approved content.
- read_only: view the dashboard and content records.

Assign the least privilege required. Disabled staff accounts cannot sign in.

## Editorial workflow

1. Create a draft at /content/create.
2. Choose adult or children's section and content type.
3. Add summary, body, SEO fields, featured image, topics, categories and tags.
4. Add source references one per line using Title | URL. Add topics and section-specific categories through the Topics & Categories admin page.
5. Record rights status, licence, rights holder and attribution.
6. Save the draft and submit it for review.
7. A reviewer approves it. A user with content.publish then publishes it.
8. Archive or restore records from the content list.

Every save creates a content revision. Source references are linked to the content record and rights metadata is stored in rights_records.

## Media

The media form accepts JPG, PNG, WebP and GIF images up to 5 MB. It checks MIME type and image structure, assigns a random filename and stores the file in storage/private/media, outside the public document root. SVG is not accepted. The database stores metadata and the private relative storage path.

The current media phase records uploads and allows them to be selected as featured media. A dedicated authenticated image-delivery and thumbnail endpoint should be added before displaying uploaded files on public pages.

## Security notes

- Use HTTPS in production.
- Keep storage non-public and writable only by the PHP process.
- Do not expose raw storage paths.
- Back up the database and private media together.
- Password-reset email delivery and administrator two-factor authentication remain to be connected to a selected provider.
- Review children's privacy and content approval requirements before launch.

## Scheduled publication

Approved content can be scheduled from the content list. Set APP_TIMEZONE to the timezone used by the admin team; it defaults to UTC. The scheduling form accepts local wall-clock time in that configured timezone and stores the converted UTC timestamp.

Run the scheduled publisher from a hosting cron task or Windows Task Scheduler, for example every minute:

```text
php bin/publish-scheduled.php
```

The command is CLI-only, safely publishes due scheduled items and writes an audit record. Test the task on staging before enabling it in production.

## Audit log

Staff with the audit.view permission can review the latest 200 sign-ins and administrative events at /admin/audit. IP addresses are not stored in the audit log; the schema stores a one-way hash.
