-- Double opt-in and unsubscribe tokens. Tokens are stored as SHA-256 hashes only.
CREATE TABLE IF NOT EXISTS newsletter_action_tokens (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
 contact_id BIGINT UNSIGNED NOT NULL,
 purpose VARCHAR(24) NOT NULL,
 token_hash CHAR(64) NOT NULL,
 expires_at DATETIME NOT NULL,
 used_at DATETIME NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY (id),
 UNIQUE KEY uq_newsletter_action_token_hash (token_hash),
 KEY idx_newsletter_action_contact (contact_id,purpose),
 KEY idx_newsletter_action_expiry (expires_at),
 CONSTRAINT fk_newsletter_action_contact FOREIGN KEY (contact_id) REFERENCES newsletter_contacts (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
