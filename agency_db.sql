CREATE DATABASE IF NOT EXISTS agency_db;
USE agency_db;

CREATE TABLE IF NOT EXISTS agency_info (
    id INT NOT NULL AUTO_INCREMENT,
    agency_name VARCHAR(150) NOT NULL,
    agency_city VARCHAR(100) NOT NULL,
    agency_phone VARCHAR(50) NOT NULL,
    agency_country VARCHAR(100) DEFAULT NULL,
    agency_contacts VARCHAR(150) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

SELECT 'Database and table created successfully.' AS status;
