-- Migration 001: editable page blocks + media library
-- Safe to run on an existing bns_db. Does not touch mail_settings or site_settings.
--   mysql -u root -p bns_db < migrations/001_page_blocks_and_media.sql

USE bns_db;

-- Per-page editable content blocks.
-- A row here is an OVERRIDE. If no row exists, the default from
-- includes/blocks-registry.php is used, so the site never renders empty.
CREATE TABLE IF NOT EXISTS page_blocks (
    id INT NOT NULL AUTO_INCREMENT,
    page_slug VARCHAR(100) NOT NULL,
    block_key VARCHAR(150) NOT NULL,
    block_value LONGTEXT DEFAULT NULL,
    updated_by INT DEFAULT NULL,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_page_block (page_slug, block_key),
    INDEX idx_page_slug (page_slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Uploaded images available to the media picker.
CREATE TABLE IF NOT EXISTS media (
    id INT NOT NULL AUTO_INCREMENT,
    filename VARCHAR(255) NOT NULL,
    path VARCHAR(500) NOT NULL,
    original_name VARCHAR(255) DEFAULT NULL,
    mime VARCHAR(100) DEFAULT NULL,
    size_bytes INT DEFAULT NULL,
    width INT DEFAULT NULL,
    height INT DEFAULT NULL,
    alt_text VARCHAR(300) DEFAULT NULL,
    uploaded_by INT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_path (path),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Grant the new permissions to any role that can already edit pages.
INSERT IGNORE INTO admin_permissions (role_id, permission)
    SELECT role_id, 'manage_media' FROM admin_permissions WHERE permission = 'edit_pages';
