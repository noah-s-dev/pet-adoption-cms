-- Pet Adoption CMS Database Setup
-- Run this script to create the database and tables

CREATE DATABASE IF NOT EXISTS pet_adoption_cms;
USE pet_adoption_cms;

-- Admin users table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Pet types/categories table
CREATE TABLE IF NOT EXISTS pet_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Pets table
CREATE TABLE IF NOT EXISTS pets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    type_id INT NOT NULL,
    breed VARCHAR(100),
    age_years INT,
    age_months INT,
    gender ENUM('Male', 'Female', 'Unknown') DEFAULT 'Unknown',
    size ENUM('Small', 'Medium', 'Large', 'Extra Large') DEFAULT 'Medium',
    color VARCHAR(100),
    description TEXT,
    medical_notes TEXT,
    is_adopted BOOLEAN DEFAULT FALSE,
    is_featured BOOLEAN DEFAULT FALSE,
    adoption_fee DECIMAL(10,2) DEFAULT 0.00,
    photo_filename VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (type_id) REFERENCES pet_types(id) ON DELETE RESTRICT
);

-- Insert default pet types
INSERT INTO pet_types (name, description) VALUES
('Dog', 'Domestic dogs of all breeds and sizes'),
('Cat', 'Domestic cats of all breeds and sizes'),
('Rabbit', 'Domestic rabbits and bunnies'),
('Bird', 'Various bird species suitable for adoption'),
('Small Animal', 'Guinea pigs, hamsters, ferrets, and other small pets'),
('Reptile', 'Snakes, lizards, turtles, and other reptiles'),
('Fish', 'Freshwater and saltwater fish'),
('Other', 'Other animals available for adoption');

-- Insert default admin user (username: admin, password: admin123)
-- Password hash for 'admin123' using PHP password_hash()
INSERT INTO admins (username, email, password_hash) VALUES
('admin', 'admin@petadoption.com', '$2y$10$HlPyV/SMOS9eKf3Fe/uEA.P3g8M205ErYds5rQ3HKYqtcDvLAXzS2');

-- Create indexes for better performance
CREATE INDEX idx_pets_type ON pets(type_id);
CREATE INDEX idx_pets_adopted ON pets(is_adopted);
CREATE INDEX idx_pets_featured ON pets(is_featured);
CREATE INDEX idx_pets_created ON pets(created_at);

