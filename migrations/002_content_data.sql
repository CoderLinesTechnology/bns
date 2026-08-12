-- ============================================================================
-- BNS Consultancy — 002: content data (DML only)
--
-- OPTIONAL. Run this only to copy the content edits made in the admin panel
-- from one database to another (e.g. local -> live). It is NOT needed for the
-- feature to work: with no rows here, every page renders the wording and
-- images that ship in includes/blocks-registry.php.
--
-- Run 001_page_blocks_and_media.sql FIRST — this script assumes those tables
-- exist. Safe to re-run: every statement is an upsert.
--
--   mysql -u root -p bns_db < migrations/002_content_data.sql
--
-- NOTE: rows in `media` and any /uploads/... paths below refer to real image
-- files. Copy the uploads/ directory to the target server as well, or those
-- images will 404.
-- ============================================================================

USE bns_db;

START TRANSACTION;

-- ---------------------------------------------------------------------------
-- Content overrides (41 rows). Each row overrides one field of
-- one page; anything absent falls back to the shipped default.
-- ---------------------------------------------------------------------------
INSERT INTO page_blocks (page_slug, block_key, block_value) VALUES
    ('buy-car', 'show.__count', '10'),
    ('buy-car', 'show.1.desc', 'Comfort, performance and prestige in one elegant package.'),
    ('buy-car', 'show.1.image', '/assets/images/cars/bmw-5-series.jpg'),
    ('buy-car', 'show.1.name', 'BMW 5 Series'),
    ('buy-car', 'show.1.type', 'Executive Saloon'),
    ('buy-car', 'show.10.desc', 'Budget-friendly, fuel-efficient and easy to maintain.'),
    ('buy-car', 'show.10.image', '/assets/images/cars/hyundai-accent.avif'),
    ('buy-car', 'show.10.name', 'Hyundai Accent'),
    ('buy-car', 'show.10.type', 'Economy Saloon'),
    ('buy-car', 'show.2.desc', 'The ultimate off-road SUV with legendary reliability.'),
    ('buy-car', 'show.2.image', '/uploads/images-4-20260812-689fe0de.jpg'),
    ('buy-car', 'show.2.name', 'Toyota Land Cruiser'),
    ('buy-car', 'show.2.type', 'Full-Size SUV'),
    ('buy-car', 'show.3.desc', 'Unmatched refinement and cutting-edge tech for every journey.'),
    ('buy-car', 'show.3.image', '/assets/images/cars/toyota-land-cruiser.jpg'),
    ('buy-car', 'show.3.name', 'Mercedes GLE'),
    ('buy-car', 'show.3.type', 'Luxury SUV'),
    ('buy-car', 'show.4.desc', 'Top-tier luxury with exceptional off-road capability.'),
    ('buy-car', 'show.4.image', '/uploads/overtrail-20260812-50be0984.png'),
    ('buy-car', 'show.4.name', 'Lexus LX'),
    ('buy-car', 'show.4.type', 'Premium SUV'),
    ('buy-car', 'show.5.desc', 'Stylish, fuel-efficient and perfect for city and highway.'),
    ('buy-car', 'show.5.image', '/uploads/2023-hyundai-santa-fe-feature-carpro-1404x1112-20260812-55a079ac.webp'),
    ('buy-car', 'show.5.name', 'Hyundai Tucson'),
    ('buy-car', 'show.5.type', 'Compact SUV'),
    ('buy-car', 'show.6.desc', 'Spacious 7-seater built for family adventures.'),
    ('buy-car', 'show.6.image', '/uploads/2023-nissan-pathfinder-platinum-4wd-in-baja-storm-metallic-f-20260812-28c2b2b0.jpg'),
    ('buy-car', 'show.6.name', 'Nissan Pathfinder'),
    ('buy-car', 'show.6.type', 'Family SUV'),
    ('buy-car', 'show.7.desc', 'Sleek styling with a smooth, economical drive.'),
    ('buy-car', 'show.7.image', '/assets/images/cars/chevrolet-cruze.jpg'),
    ('buy-car', 'show.7.name', 'Chevrolet Cruze'),
    ('buy-car', 'show.7.type', 'Compact Saloon'),
    ('buy-car', 'show.8.desc', 'Dependable, roomy and backed by Honda reliability.'),
    ('buy-car', 'show.8.image', '/assets/images/cars/honda-crv.jpg'),
    ('buy-car', 'show.8.name', 'Honda CR-V'),
    ('buy-car', 'show.8.type', 'Crossover SUV'),
    ('buy-car', 'show.9.desc', 'Versatile everyday SUV with modern comfort features.'),
    ('buy-car', 'show.9.image', '/assets/images/cars/chevrolet-equinox.webp'),
    ('buy-car', 'show.9.name', 'Chevrolet Equinox'),
    ('buy-car', 'show.9.type', 'Mid-Size SUV')
ON DUPLICATE KEY UPDATE block_value = VALUES(block_value);

-- ---------------------------------------------------------------------------
-- Media library (6 rows). Remember to copy uploads/ across too.
-- ---------------------------------------------------------------------------
INSERT INTO media (filename, path, original_name, mime, size_bytes, width, height, alt_text) VALUES
    ('images-4-20260812-689fe0de.jpg', '/uploads/images-4-20260812-689fe0de.jpg', 'images (4).jpeg', 'image/jpeg', 39260, 576, 324, NULL),
    ('images-4-20260812-64af933f.jpg', '/uploads/images-4-20260812-64af933f.jpg', 'images (4).jpeg', 'image/jpeg', 39260, 576, 324, NULL),
    ('overtrail-20260812-50be0984.png', '/uploads/overtrail-20260812-50be0984.png', 'OVERTRAIL.png', 'image/png', 295884, 870, 489, NULL),
    ('images-4-20260812-f01166b5.jpg', '/uploads/images-4-20260812-f01166b5.jpg', 'images (4).jpeg', 'image/jpeg', 39260, 576, 324, NULL),
    ('2023-nissan-pathfinder-platinum-4wd-in-baja-storm-metallic-f-20260812-28c2b2b0.jpg', '/uploads/2023-nissan-pathfinder-platinum-4wd-in-baja-storm-metallic-f-20260812-28c2b2b0.jpg', '2023_Nissan_Pathfinder_Platinum_4WD_in_Baja_Storm_Metallic,_front_left.jpg', 'image/jpeg', 309467, 1280, 836, NULL),
    ('2023-hyundai-santa-fe-feature-carpro-1404x1112-20260812-55a079ac.webp', '/uploads/2023-hyundai-santa-fe-feature-carpro-1404x1112-20260812-55a079ac.webp', '2023-hyundai-santa-fe-feature-carpro-1404x1112.webp', 'image/webp', 205788, 1020, 807, NULL)
ON DUPLICATE KEY UPDATE original_name = VALUES(original_name);

-- ---------------------------------------------------------------------------
-- Browser titles and meta descriptions edited in the Pages screen.
-- ---------------------------------------------------------------------------
UPDATE site_pages SET title = 'About BNS Consultancy', meta_desc = 'Welcome to BNS Consultancy! We are a premier travel consultancy firm based in Takoradi, Ghana.' WHERE slug = 'about';
UPDATE site_pages SET title = 'Buy a Car', meta_desc = '' WHERE slug = 'buy-car';
UPDATE site_pages SET title = 'Car Rentals', meta_desc = 'Convenient car rental services with a range of well-maintained vehicles.' WHERE slug = 'car-rentals';
UPDATE site_pages SET title = 'Visa Application Assistance', meta_desc = 'Expert guidance on visa applications for a smooth and successful process.' WHERE slug = 'visa';

COMMIT;


-- ============================================================================
-- Verify
-- ============================================================================
-- SELECT page_slug, COUNT(*) AS overrides FROM page_blocks GROUP BY page_slug;
-- SELECT COUNT(*) AS media_files FROM media;
