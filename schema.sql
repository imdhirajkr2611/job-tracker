-- Job Application Tracker — Database Schema
-- Run this in phpMyAdmin or via: mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS job_tracker;
USE job_tracker;

CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(100) NOT NULL,
    role_title VARCHAR(100) NOT NULL,
    job_link VARCHAR(255) DEFAULT NULL,
    applied_date DATE NOT NULL,
    status ENUM('Applied', 'Interview', 'Offer', 'Rejected', 'No Response') DEFAULT 'Applied',
    source VARCHAR(50) DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS follow_ups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,
    follow_up_date DATE NOT NULL,
    done BOOLEAN DEFAULT 0,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
);

-- A couple of sample rows so the dashboard isn't empty on first run
INSERT INTO applications (company_name, role_title, job_link, applied_date, status, source, notes) VALUES
('TCS', 'Software Engineer Trainee', 'https://careers.tcs.com', '2026-06-10', 'Applied', 'LinkedIn', 'Applied via campus drive portal'),
('Zoho', 'Associate Developer', 'https://zoho.com/careers', '2026-06-15', 'Interview', 'Company Website', 'First round scheduled');
