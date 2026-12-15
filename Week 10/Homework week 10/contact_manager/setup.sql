-- =============================================================
-- Contact Manager - Homework 10 (INS3064)
-- setup.sql : creates the database, the contacts table and
--             sample data.
-- Run with:   mysql -u root < setup.sql
--          or paste into phpMyAdmin -> SQL tab.
-- =============================================================

DROP DATABASE IF EXISTS contact_manager;
CREATE DATABASE contact_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE contact_manager;

CREATE TABLE contacts (
    id          INT           NOT NULL AUTO_INCREMENT,
    name        VARCHAR(100)  NOT NULL,
    email       VARCHAR(150)  NOT NULL,
    phone       VARCHAR(20)   NULL DEFAULT NULL,
    group_name  VARCHAR(50)   NOT NULL DEFAULT 'General',
    notes       TEXT          NULL,
    created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_contacts_email (email),
    KEY idx_contacts_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO contacts (name, email, phone, group_name, notes) VALUES
    ('Nguyen Van An',    'an.nguyen@example.com',  '0912345678', 'Family',  'Elder brother, lives in Hanoi.'),
    ('Tran Thi Binh',    'binh.tran@example.com',  '0987654321', 'Friends', 'University classmate, birthday 12 March.'),
    ('Le Minh Cuong',    'cuong.le@example.com',   '0903111222', 'Work',    'Backend team lead, prefers email over phone.'),
    ('Pham Thu Dung',    'dung.pham@example.com',  '0913888999', 'General', 'Landlord contact for the new apartment.'),
    ('Hoang Ngoc Ha',    'ha.hoang@example.com',   '0947777888', 'Work',    'HR representative, recruitment window opens in June.'),
    ('Vu Quan Nam',      'nam.vu@example.com',     NULL,         'Friends', NULL);
