-- Seed the default least-privilege staff roles and permission keys.
-- No default administrator account or password is created.

INSERT IGNORE INTO roles (name, description) VALUES
    ('administrator', 'Full access to application administration.'),
    ('editor', 'Create and edit content and manage editorial metadata.'),
    ('reviewer', 'Review content and approve it for publication.'),
    ('read_only', 'Read-only access to permitted administration and reports.');

INSERT IGNORE INTO permissions (permission_key, description) VALUES
    ('dashboard.view', 'View the administration dashboard.'),
    ('content.view', 'View content records.'),
    ('content.create', 'Create content records.'),
    ('content.edit', 'Edit content records.'),
    ('content.review', 'Review submitted content.'),
    ('content.publish', 'Publish and schedule approved content.'),
    ('content.archive', 'Archive and restore content.'),
    ('media.manage', 'Manage media library records and uploads.'),
    ('taxonomy.manage', 'Manage topics, categories and tags.'),
    ('sources.manage', 'Manage research sources and rights records.'),
    ('users.manage', 'Manage staff users, roles and permissions.'),
    ('settings.manage', 'Manage application settings.'),
    ('audit.view', 'View administrative audit records.'),
    ('commerce.view', 'View products, orders and payment records.'),
    ('commerce.manage', 'Manage products and order administration.'),
    ('distribution.approve', 'Approve external distribution items.'),
    ('newsletter.manage', 'Manage newsletter campaigns and consent records.');

INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT roles.id, permissions.id
FROM roles
CROSS JOIN permissions
WHERE roles.name = 'administrator';

INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT roles.id, permissions.id
FROM roles
INNER JOIN permissions
    ON permissions.permission_key IN (
        'dashboard.view',
        'content.view',
        'content.create',
        'content.edit',
        'media.manage',
        'taxonomy.manage',
        'sources.manage'
    )
WHERE roles.name = 'editor';

INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT roles.id, permissions.id
FROM roles
INNER JOIN permissions
    ON permissions.permission_key IN (
        'dashboard.view',
        'content.view',
        'content.review',
        'content.publish'
    )
WHERE roles.name = 'reviewer';

INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT roles.id, permissions.id
FROM roles
INNER JOIN permissions
    ON permissions.permission_key IN (
        'dashboard.view',
        'content.view'
    )
WHERE roles.name = 'read_only';
