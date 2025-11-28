-- Database creation script for NiceAdmin Events Registration System

-- Create database
CREATE DATABASE IF NOT EXISTS niceadmin;

-- Use the database
USE niceadmin;

-- Create table for events registrations
CREATE TABLE IF NOT EXISTS events_registrations (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(50) NOT NULL,
    middleName VARCHAR(50),
    lastName VARCHAR(50) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    email VARCHAR(100) NOT NULL,
    eventAddress VARCHAR(50) NOT NULL,
    events VARCHAR(50) NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Optional: Insert sample data (uncomment to use)
-- INSERT INTO events_registrations (firstName, middleName, lastName, gender, email, eventAddress, events) VALUES
-- ('John', 'Doe', 'Smith', 'male', 'john@example.com', '12345', 'Science Fair'),
-- ('Jane', '', 'Doe', 'female', 'jane@example.com', '67890', 'Palakasan');
