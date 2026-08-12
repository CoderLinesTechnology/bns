-- ============================================================================
-- BNS Consultancy — 001: editable page blocks + media library
--
-- Everything the editable-pages feature needs, as DDL plus the one permission
-- row it adds. Run this once on an existing database:
--
--   mysql -u root -p bns_db < migrations/001_page_blocks_and_media.sql
--
-- Safe to re-run: tables use IF NOT EXISTS and the permission grant uses
-- INSERT IGNORE. It does not touch mail_settings, site_settings, applications,
-- messages, blog posts or events, and it deletes nothing.
--
-- A fresh install does not need this file — setup.sql already contains these
-- tables and the permission.
-- ============================================================================

USE bns_db;

START TRANSACTION;

-- ---------------------------------------------------------------------------
-- DDL
-- ---------------------------------------------------------------------------

-- Per-page editable content.
--
-- A row here is an OVERRIDE of the default declared in
-- includes/blocks-registry.php. If no row exists the shipped wording/photo is
-- used, so pages render correctly on an empty table and clearing a row resets
-- that field to the original.
--
-- Two key shapes are stored:
--   'hero.title'        a single field
--   'fleet.3.name'      field of item 3 of the 'fleet' repeater
--   'fleet.__count'     how many items that repeater currently has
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

-- Images uploaded through Admin → Media Library, offered by the image picker.
-- `path` is the public URL (/uploads/...); the file itself lives on disk.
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

-- ---------------------------------------------------------------------------
-- DML
-- ---------------------------------------------------------------------------

-- Let every role that can already edit pages use the media library too.
-- Grants to Super Admin, Admin and Editor on a standard install.
INSERT IGNORE INTO admin_permissions (role_id, permission)
    SELECT role_id, 'manage_media' FROM admin_permissions WHERE permission = 'edit_pages';

COMMIT;


-- ============================================================================
-- Verify — all three should return rows
-- ============================================================================
-- SHOW TABLES LIKE 'page_blocks';
-- SHOW TABLES LIKE 'media';
-- SELECT role_id, permission FROM admin_permissions WHERE permission = 'manage_media';

-- ============================================================================
-- Roll back (destroys all content edits and the media index; the image files
-- in uploads/ are left alone)
-- ============================================================================
-- DROP TABLE IF EXISTS page_blocks;
-- DROP TABLE IF EXISTS media;
-- DELETE FROM admin_permissions WHERE permission = 'manage_media';
