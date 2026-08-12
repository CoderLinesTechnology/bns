-- Setup script for BNS Consultancy Database

CREATE DATABASE IF NOT EXISTS bns_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bns_db;

-- 1. Create admin_roles
CREATE TABLE IF NOT EXISTS admin_roles (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    label VARCHAR(100) NOT NULL,
    level TINYINT NOT NULL DEFAULT 5,
    description TEXT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Create admin_permissions
CREATE TABLE IF NOT EXISTS admin_permissions (
    id INT NOT NULL AUTO_INCREMENT,
    role_id INT NOT NULL,
    permission VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_role_perm (role_id, permission),
    INDEX idx_role_id (role_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Create admin_users
CREATE TABLE IF NOT EXISTS admin_users (
    id INT NOT NULL AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(200) DEFAULT NULL,
    email VARCHAR(200) NOT NULL,
    role_id INT NOT NULL DEFAULT 2,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    last_login DATETIME DEFAULT NULL,
    login_attempts INT NOT NULL DEFAULT 0,
    locked_until DATETIME DEFAULT NULL,
    created_by INT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_username (username),
    UNIQUE KEY uq_email (email),
    INDEX idx_role_id (role_id),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Create admin_password_resets
CREATE TABLE IF NOT EXISTS admin_password_resets (
    id INT NOT NULL AUTO_INCREMENT,
    admin_id INT NOT NULL,
    token VARCHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    used TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_token (token),
    INDEX idx_admin_id (admin_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Create site_pages
CREATE TABLE IF NOT EXISTS site_pages (
    id INT NOT NULL AUTO_INCREMENT,
    slug VARCHAR(100) NOT NULL,
    title VARCHAR(300) NOT NULL,
    meta_desc VARCHAR(500) DEFAULT NULL,
    content LONGTEXT DEFAULT NULL,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    updated_by INT DEFAULT NULL,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Create mail_settings
CREATE TABLE IF NOT EXISTS mail_settings (
    id INT NOT NULL AUTO_INCREMENT,
    setting_key VARCHAR(100) NOT NULL,
    setting_value TEXT DEFAULT NULL,
    updated_by INT DEFAULT NULL,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Create site_settings
CREATE TABLE IF NOT EXISTS site_settings (
    id INT NOT NULL AUTO_INCREMENT,
    setting_key VARCHAR(100) NOT NULL,
    setting_value TEXT DEFAULT NULL,
    updated_by INT DEFAULT NULL,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Create activity_log
CREATE TABLE IF NOT EXISTS activity_log (
    id INT NOT NULL AUTO_INCREMENT,
    admin_id INT DEFAULT NULL,
    admin_name VARCHAR(200) DEFAULT NULL,
    action VARCHAR(200) NOT NULL,
    target_type VARCHAR(100) DEFAULT NULL,
    target_id INT DEFAULT NULL,
    detail TEXT DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_admin_id (admin_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Create dubai_applications
CREATE TABLE IF NOT EXISTS dubai_applications (
    id INT NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(200) NOT NULL,
    dob DATE DEFAULT NULL,
    place_of_birth VARCHAR(200) DEFAULT NULL,
    nationality VARCHAR(100) DEFAULT NULL,
    gender ENUM('Male','Female','Other') DEFAULT NULL,
    marital_status ENUM('Single','Married','Divorced','Widowed') DEFAULT NULL,
    address TEXT DEFAULT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(200) NOT NULL,
    religion VARCHAR(100) DEFAULT NULL,
    spouse_name VARCHAR(200) DEFAULT NULL,
    children_info TEXT DEFAULT NULL,
    father_name VARCHAR(200) DEFAULT NULL,
    mother_name VARCHAR(200) DEFAULT NULL,
    company VARCHAR(200) DEFAULT NULL,
    position VARCHAR(200) DEFAULT NULL,
    emp_start DATE DEFAULT NULL,
    salary VARCHAR(100) DEFAULT NULL,
    institution VARCHAR(200) DEFAULT NULL,
    study_period VARCHAR(100) DEFAULT NULL,
    travel_history TEXT DEFAULT NULL,
    emergency_contact_name VARCHAR(200) DEFAULT NULL,
    emergency_contact_phone VARCHAR(50) DEFAULT NULL,
    status ENUM('new','reviewed','approved','rejected') NOT NULL DEFAULT 'new',
    admin_notes TEXT DEFAULT NULL,
    submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_submitted_at (submitted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Create business_applications
CREATE TABLE IF NOT EXISTS business_applications (
    id INT NOT NULL AUTO_INCREMENT,
    destination ENUM('Dubai','China','Both') NOT NULL,
    full_name VARCHAR(200) NOT NULL,
    dob DATE DEFAULT NULL,
    place_of_birth VARCHAR(200) DEFAULT NULL,
    nationality VARCHAR(100) DEFAULT NULL,
    gender ENUM('Male','Female','Other') DEFAULT NULL,
    marital_status ENUM('Single','Married','Divorced','Widowed') DEFAULT NULL,
    address TEXT DEFAULT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(200) NOT NULL,
    spouse_name VARCHAR(200) DEFAULT NULL,
    children_info TEXT DEFAULT NULL,
    father_name VARCHAR(200) DEFAULT NULL,
    mother_name VARCHAR(200) DEFAULT NULL,
    company VARCHAR(200) DEFAULT NULL,
    position VARCHAR(200) DEFAULT NULL,
    emp_start DATE DEFAULT NULL,
    salary VARCHAR(100) DEFAULT NULL,
    institution VARCHAR(200) DEFAULT NULL,
    study_period VARCHAR(100) DEFAULT NULL,
    travel_history TEXT DEFAULT NULL,
    emergency_contact_name VARCHAR(200) DEFAULT NULL,
    emergency_contact_phone VARCHAR(50) DEFAULT NULL,
    status ENUM('new','reviewed','approved','rejected') NOT NULL DEFAULT 'new',
    admin_notes TEXT DEFAULT NULL,
    submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_destination (destination),
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_submitted_at (submitted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Create contact_submissions
CREATE TABLE IF NOT EXISTS contact_submissions (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    email VARCHAR(200) NOT NULL,
    phone VARCHAR(30) DEFAULT NULL,
    subject VARCHAR(300) DEFAULT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_is_read (is_read),
    INDEX idx_submitted_at (submitted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Create blog_posts
CREATE TABLE IF NOT EXISTS blog_posts (
    id INT NOT NULL AUTO_INCREMENT,
    title VARCHAR(300) NOT NULL,
    slug VARCHAR(300) NOT NULL,
    category VARCHAR(100) DEFAULT 'General',
    excerpt TEXT DEFAULT NULL,
    content LONGTEXT NOT NULL,
    author VARCHAR(200) DEFAULT 'BNS Consultancy',
    featured_img VARCHAR(500) DEFAULT NULL,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    published_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_slug (slug),
    INDEX idx_is_published (is_published),
    INDEX idx_published_at (published_at),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Create events
CREATE TABLE IF NOT EXISTS events (
    id INT NOT NULL AUTO_INCREMENT,
    title VARCHAR(300) NOT NULL,
    slug VARCHAR(300) NOT NULL,
    description TEXT DEFAULT NULL,
    location VARCHAR(300) DEFAULT NULL,
    event_date DATETIME NOT NULL,
    end_date DATETIME DEFAULT NULL,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_slug (slug),
    INDEX idx_event_date (event_date),
    INDEX idx_is_published (is_published)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. Create page_blocks
-- A row here is an OVERRIDE of the default declared in includes/blocks-registry.php.
-- If no row exists the registry default renders, so pages are never blank.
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

-- 15. Create media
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


-- ==========================================
-- SEED DATA
-- ==========================================

-- Seed admin_roles
INSERT INTO admin_roles (id, name, label, level, description) VALUES
(1, 'super_admin', 'Super Admin', 1, 'Full access to all features including system settings.'),
(2, 'admin', 'Admin', 2, 'Full access except admin management and system settings.'),
(3, 'editor', 'Editor', 3, 'Can manage blog and events. View-only for applications.'),
(4, 'viewer', 'Viewer', 4, 'Read-only access across all sections.'),
(5, 'support', 'Support', 5, 'Contact messages only.')
ON DUPLICATE KEY UPDATE label=VALUES(label), level=VALUES(level), description=VALUES(description);

-- Seed admin_permissions
INSERT IGNORE INTO admin_permissions (role_id, permission) VALUES
(1, 'edit_pages'), (1, 'view_applications'), (1, 'update_application_status'),
(1, 'add_admin_notes'), (1, 'export_applications'), (1, 'delete_applications'),
(1, 'read_messages'), (1, 'reply_messages'), (1, 'manage_blog'),
(1, 'delete_blog'), (1, 'manage_events'), (1, 'delete_events'),
(1, 'manage_admins'), (1, 'manage_roles'), (1, 'configure_mail'),
(1, 'edit_settings'), (1, 'view_activity_log'), (1, 'manage_media'),
-- Admin permissions (Level 2)
(2, 'edit_pages'), (2, 'view_applications'), (2, 'update_application_status'),
(2, 'add_admin_notes'), (2, 'export_applications'), (2, 'read_messages'),
(2, 'reply_messages'), (2, 'manage_blog'), (2, 'delete_blog'),
(2, 'manage_events'), (2, 'delete_events'), (2, 'view_activity_log'),
(2, 'configure_mail'), (2, 'edit_settings'), (2, 'manage_media'),
-- Editor permissions (Level 3)
(3, 'edit_pages'), (3, 'view_applications'), (3, 'manage_blog'),
(3, 'manage_events'), (3, 'manage_media'),
-- Viewer permissions (Level 4)
(4, 'view_applications'), (4, 'read_messages'), (4, 'manage_blog'),
(4, 'manage_events'),
-- Support permissions (Level 5)
(5, 'read_messages'), (5, 'reply_messages');

-- Seed admin_users
-- Default credentials: bnsconsultancy_admin / BnsConsultancy2026!
INSERT INTO admin_users (id, username, password_hash, full_name, email, role_id, is_active) VALUES
(1, 'bnsconsultancy_admin', '$2y$10$q2SM/4KJubuxQaL/SwelcOCbNLWHmbSB3taxL48MD6jiojibhrkfy', 'BNS Admin', 'gyamolidun@gmail.com', 1, 1)
ON DUPLICATE KEY UPDATE password_hash=VALUES(password_hash);

-- Seed mail_settings (Applications account — application@bnsconsultancy.com)
INSERT INTO mail_settings (setting_key, setting_value) VALUES
('smtp_host',   'bnsconsultancy.com'),
('smtp_port',   '465'),
('smtp_user',   'application@bnsconsultancy.com'),
('smtp_pass',   '!Sh(801rubjT4QEy'),
('smtp_secure', 'ssl'),
('from_name',   'BNS Consultancy'),
('from_email',  'application@bnsconsultancy.com'),
('reply_to',    'application@bnsconsultancy.com'),
('admin_email', 'gyamolidun@gmail.com'),
('cc_applicant','1'),
-- Contact account — contact@bnsconsultancy.com
('contact_smtp_host',   'bnsconsultancy.com'),
('contact_smtp_port',   '465'),
('contact_smtp_user',   'contact@bnsconsultancy.com'),
('contact_smtp_pass',   'bArf_Av*w53K==}y'),
('contact_smtp_secure', 'ssl'),
('contact_from_email',  'contact@bnsconsultancy.com'),
('contact_from_name',   'BNS Consultancy'),
('contact_reply_to',    'contact@bnsconsultancy.com'),
('contact_admin_email', 'gyamolidun@gmail.com')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);

-- Seed site_settings
INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_name', 'BNS Consultancy'),
('site_email', 'gyamolidun@gmail.com'),
('phone_gh', '0205602408'),
('phone_uk', '+44 743 522 1725'),
('whatsapp', '2332467185658'),
('address', 'Anaji Queen of Peace Inside, Nhyira Hotel, B0219 Clavier St, WS-443-6548, Takoradi, Ghana'),
('facebook_url', ''),
('twitter_url', ''),
('instagram_url', ''),
('maintenance_mode', '0')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);

-- Seed site_pages
INSERT INTO site_pages (slug, title, meta_desc, content) VALUES
('home', 'BNS Consultancy - Home', 'Your Trusted Partner for Seamless Travel Consultancy and Visa Assistance', '<h1>Home Page</h1>'),
('about', 'About Us - BNS Consultancy', 'Welcome to BNS Consultancy! We are a premier travel consultancy firm based in Takoradi, Ghana.', '<h1>About Us</h1>'),
('services', 'Our Services - BNS Consultancy', 'At BNS Consultancy, we offer a comprehensive range of travel services tailored to meet your unique needs.', '<h1>Our Services</h1>'),
('visa', 'Visa Application Assistance', 'Expert guidance on visa applications for a smooth and successful process.', '<h1>Visa Application Assistance</h1>'),
('airport-pickup', 'Airport Pickup Services', 'Reliable airport pickup services in Accra and Takoradi. Professional drivers, 24/7 availability.', '<h1>Airport Pickup</h1>'),
('car-rentals', 'Car Rentals', 'Convenient car rental services with a range of well-maintained vehicles.', '<h1>Car Rentals</h1>'),
('hotel-reservation', 'Hotel Reservation', 'Personalized hotel booking services - luxury, boutique, budget-friendly, and family-friendly options.', '<h1>Hotel Reservation</h1>'),
('tourism-packages', 'Tourism Packages', 'Carefully curated packages covering Ghana\'s most captivating destinations.', '<h1>Tourism Packages</h1>'),
('passport', 'Passport Application Assistance', 'Comprehensive support for new passports, renewals, and replacements.', '<h1>Passport Application Assistance</h1>'),
('job-recruitment', 'Job Recruitment Assistance', 'Connecting qualified candidates with reputable foreign companies. Industries include IT, healthcare, and engineering.', '<h1>Job Recruitment Assistance</h1>'),
('package-collection', 'Package Collection & Storage', 'Secure package receipt and storage in Accra and Takoradi.', '<h1>Package Collection & Storage</h1>'),
('nurse-recruitment', 'International Nurse Recruitment Programme', 'Gateway to a nursing career in the UK. Full support from NMC registration to job placement.', '<h1>International Nurse Recruitment</h1>'),
('electrical-training', 'Electrical Training Solutions', 'UK Part P compliance training in partnership with Turyhoz Ltd.', '<h1>Electrical Training Solutions</h1>'),
('dubai-tour', 'Dubai Tour Packages', 'Experience the luxury, adventure, and vibrant culture of Dubai with our carefully planned tour packages.', '<h1>Dubai Tour Packages</h1>'),
('business-trip', 'Business Trip - Dubai & China', 'Expand your business beyond borders with BNS Consultancy Business Trip Packages to Dubai and China.', '<h1>Business Trip - Dubai & China</h1>'),
('contact', 'Contact Us - BNS Consultancy', 'Get in touch with BNS Consultancy for travel queries, package storage, and training solutions.', '<h1>Contact Us</h1>'),
('faq', 'Frequently Asked Questions', 'Answers to common questions about visa applications, hotel bookings, package collection, and car rentals.', '<h1>FAQ</h1>'),
('terms', 'Terms and Conditions - BNS Consultancy', 'These Terms and Conditions govern the services provided by BNS CONSULTANCY to its clients.', '<h1>Terms and Conditions</h1>')
ON DUPLICATE KEY UPDATE title=VALUES(title), meta_desc=VALUES(meta_desc);

-- Seed blog_posts
INSERT INTO blog_posts (title, slug, category, excerpt, content, published_at) VALUES
(
    'Dubai Business Trip',
    'dubai-business-trip',
    'Productivity',
    'BNS Consultancy is excited to announce an upcoming trip to Dubai.',
    'Dubai Trip Coming Soon! BNS Consultancy is excited to announce an upcoming trip to Dubai. Planning is currently underway, and details on travel dates, packages, and registration will be shared soon. Stay tuned for an unforgettable Dubai experience with BNS Consultancy!',
    '2026-06-29 10:02:45'
),
(
    'BNS Consultancy China Business Trip',
    'bns-consultancy-china-business-trip',
    'Productivity',
    'BNS Consultancy is preparing an exciting business trip to China.',
    'Every successful business begins with a single decision. BNS Consultancy is preparing an exciting business trip to China, offering entrepreneurs the opportunity to explore world-class factories, meet reliable suppliers, discover profitable products, and learn the secrets of international trade.',
    '2026-06-29 08:50:32'
)
ON DUPLICATE KEY UPDATE content=VALUES(content), excerpt=VALUES(excerpt);
