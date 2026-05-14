-- ============================================================
--  HopeForward Nonprofit - Database Schema
--  Run this file in phpMyAdmin or MySQL CLI to set up the DB
-- ============================================================

CREATE DATABASE IF NOT EXISTS hopeforward_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE hopeforward_db;

-- ─────────────────────────────────────────────
--  Table: donations
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS donations (
    id            INT UNSIGNED     AUTO_INCREMENT PRIMARY KEY,
    donor_name    VARCHAR(150)     NOT NULL,
    phone         VARCHAR(30)      NOT NULL,
    email         VARCHAR(200)     DEFAULT NULL,
    amount        DECIMAL(12, 2)   NOT NULL,
    message       TEXT             DEFAULT NULL,
    donation_date TIMESTAMP        DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_donation_date (donation_date),
    INDEX idx_email         (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
--  Table: campaigns
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS campaigns (
    id               INT UNSIGNED    AUTO_INCREMENT PRIMARY KEY,
    title            VARCHAR(255)    NOT NULL,
    description      TEXT            NOT NULL,
    goal_amount      DECIMAL(12, 2)  DEFAULT 0.00,
    amount_collected DECIMAL(12, 2)  DEFAULT 0.00,
    people_helped    INT UNSIGNED    DEFAULT 0,
    status           ENUM('active','completed','paused') DEFAULT 'active',
    cover_image      VARCHAR(300)    DEFAULT NULL,
    created_at       TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
--  Table: impact_reports
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS impact_reports (
    id                 INT UNSIGNED  AUTO_INCREMENT PRIMARY KEY,
    campaign_id        INT UNSIGNED  DEFAULT NULL,
    report_title       VARCHAR(255)  NOT NULL,
    report_description TEXT          NOT NULL,
    image_path         VARCHAR(300)  DEFAULT NULL,
    created_at         TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (campaign_id) REFERENCES campaigns(id) ON DELETE SET NULL,
    INDEX idx_campaign (campaign_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
--  Seed Data — Campaigns
-- ─────────────────────────────────────────────
INSERT INTO campaigns (title, description, goal_amount, amount_collected, people_helped, status, cover_image) VALUES
('Winter Food Drive 2024',
 'Providing warm meals and essential food packages to underprivileged families during the harsh winter months across KPK.',
 500000.00, 387500.00, 1240, 'active', 'assets/images/campaign1.jpg'),

('Clean Water Initiative',
 'Installing hand pumps and water filtration units in remote villages where clean drinking water is scarce.',
 750000.00, 750000.00, 3500, 'completed', 'assets/images/campaign2.jpg'),

('Back to School Program',
 'Distributing school bags, stationery, and uniforms to children from low-income families to ensure no child misses out on education.',
 300000.00, 214000.00, 860, 'active', 'assets/images/campaign3.jpg'),

('Emergency Flood Relief 2023',
 'Rapid response relief operation providing food, shelter, and medical aid to flood-affected families in southern districts.',
 1000000.00, 1000000.00, 5200, 'completed', 'assets/images/campaign4.jpg'),

('Orphan Support Fund',
 'Monthly stipends, nutrition packages, and educational support for orphaned children in partner shelters.',
 400000.00, 162000.00, 320, 'active', 'assets/images/campaign5.jpg');

-- ─────────────────────────────────────────────
--  Seed Data — Impact Reports
-- ─────────────────────────────────────────────
INSERT INTO impact_reports (campaign_id, report_title, report_description, image_path) VALUES
(2, 'Clean Water Reaches Village Lachhi',
 'After 3 months of work, two deep-bore hand pumps and a filtration unit were installed, bringing clean water to over 600 residents.',
 'assets/images/report1.jpg'),

(4, 'Flood Relief: 5,200 Families Reached',
 'Our emergency teams deployed within 24 hours, distributing 5,200 relief packages containing food rations, blankets, and hygiene kits.',
 'assets/images/report2.jpg'),

(1, 'Mid-Season Report: Winter Drive Progress',
 '1,240 families have received food packages so far. Distribution continues across Peshawar, Nowshera, and Charsadda districts.',
 'assets/images/report3.jpg');

-- ─────────────────────────────────────────────
--  Seed Data — Sample Donations (anonymised)
-- ─────────────────────────────────────────────
INSERT INTO donations (donor_name, phone, email, amount, message) VALUES
('Ahmad Khan',    '0300-1234567', 'ahmad@example.com',  5000.00,  'Keep up the great work!'),
('Sara Bibi',     '0321-9876543', NULL,                 2500.00,  'For the children'),
('Ali Hassan',    '0333-1122334', 'ali@example.com',    10000.00, 'May Allah accept this sadqa'),
('Anonymous',     '0312-0000000', NULL,                 1000.00,  NULL);
