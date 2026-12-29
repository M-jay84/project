# Database setup and migrations

## Requirements

- MySQL 8.0+ or MariaDB 10.6+.
- PHP 8.1+ CLI with the PDO and PDO MySQL extensions enabled.
- A database and database user created by the hosting administrator.

Use a dedicated database user with access only to this application's database. Do not use the MySQL root account for the running website.

## Environment variables

Set these variables in the PHP/server environment:

| Variable | Purpose |
|---|---|
| DB_HOST | Database server hostname, normally 127.0.0.1 locally |
| DB_USER | Application database username |
| DB_PASS | Application database password; it may be blank for a local-only XAMPP database |
| DB_NAME | Database name |
| DB_CHAR | Optional character set; defaults to utf8mb4 |

The application reads these values through App/Config/database.php. Do not put production passwords in Git or in a public directory.

Check the PDO connection without exposing credentials:

```sh
php bin/check-db.php
```

## Apply migrations

From the repository root, run:

```sh
php bin/migrate.php
```

The runner:

1. Connects through the shared PDO class.
2. Creates schema_migrations if it does not exist.
3. Applies numbered SQL files in filename order.
4. Records each successful migration and its SHA-256 checksum.
5. Skips migrations already applied with the same checksum.
6. Stops if an already-applied migration has been edited.

Do not edit a migration after it has been applied to a database. Add a new numbered migration for every later schema change.

MySQL commits many DDL statements automatically. If a migration fails part-way through, inspect the database and error first. The initial migration uses CREATE TABLE IF NOT EXISTS so it can safely continue through tables already created, but always take a backup before retrying on a database containing important data.

## Initial schema areas

The first migration creates the core structure for:

- Staff users, roles, permissions, password-reset tokens and login attempts. The second migration seeds administrator, editor, reviewer and read-only roles plus their initial permission sets; it does not create a default admin account.
- Topics, categories, tags and adult/children's content records.
- Content revisions, relationships and featured media.
- Media metadata, sources, citations and rights records.
- Site settings and administrative audit logs.
- Products, protected product files, orders, order items and payments.
- Membership plans, subscriptions and entitlements.
- Idempotent provider webhook event records using provider event IDs and payload hashes rather than storing full webhook payloads.
- Newsletter contacts/consents and campaign records.
- External distribution records.
- Disabled-by-default advertising slots and campaigns.
- Expiring/limited-use download tokens.

The newsletter contact model is intended for adult subscribers and parent/guardian communications. Do not collect children's email addresses or create child-facing commercial account flows.

## PDO usage

The shared class is App\Libs\DB:

```php
use App\Libs\DB;

$article = DB::fetch(
    'SELECT id, title FROM content_items WHERE id = :id LIMIT 1',
    ['id' => $contentId]
);

$articles = DB::fetchAll(
    'SELECT id, title FROM content_items WHERE section = :section ORDER BY created_at DESC',
    ['section' => 'adult']
);

DB::transaction(static function (\PDO $pdo): void {
    $statement = $pdo->prepare(
        'UPDATE content_items SET status = :status WHERE id = :id'
    );

    $statement->execute([
        'status' => 'review',
        'id' => 123,
    ]);
});
```

Use prepared statements for all variable values. SQL identifiers such as table and column names cannot be bound as parameters; choose those only from trusted application code, never directly from request input.

The DB::run(), DB::lastInsertId(), DB::beginTransaction(), DB::commit() and DB::rollBack() methods remain available for existing application code. Prefer DB::transaction() for new multi-query operations so rollback is handled consistently.

## Current status

The migration and PDO foundation are committed to the repository. They still need to be run and verified against the actual local MySQL/MariaDB version and PHP environment before this stage can be marked complete.


## Later migration

Migration `003_newsletter_action_tokens.sql` adds hashed, expiring action tokens for adult newsletter email confirmation and unsubscribe. Apply it after migrations 001 and 002 with the normal migration command. Do not edit the numbered migration after it has been applied.
