-- Events Management Database Schema
-- Run this SQL in your MySQL database

CREATE DATABASE IF NOT EXISTS events_db;
USE events_db;

CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample data for testing (optional)
INSERT INTO events (name, location, event_date, description) VALUES
('Tech Conference 2025', 'Accra Convention Center', '2025-03-15', 'Annual technology conference'),
('Music Festival', 'Independence Square', '2025-04-20', 'Live music and performances');
