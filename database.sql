-- The FISHERMAN Database Schema
-- Official Student Publication of Batangas State University, ARASOF Nasugbu

CREATE DATABASE IF NOT EXISTS fisherman_db;
USE fisherman_db;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('staff', 'admin') DEFAULT 'staff',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Publications table
CREATE TABLE publications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    type ENUM('magazine', 'tabloid', 'newsletter', 'literary_piece') NOT NULL,
    publication_link VARCHAR(500) NOT NULL,
    cover_image VARCHAR(255),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    submitted_by INT NOT NULL,
    approved_by INT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    approved_at TIMESTAMP NULL,
    featured BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (submitted_by) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id)
);

-- Create indexes for better performance
CREATE INDEX idx_publications_status ON publications(status);
CREATE INDEX idx_publications_type ON publications(type);
CREATE INDEX idx_publications_featured ON publications(featured);
CREATE INDEX idx_users_role ON users(role);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password, full_name, role) VALUES 
('admin', 'admin@fisherman.batstate.edu.ph', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin');

-- Insert sample publication
INSERT INTO publications (title, description, type, publication_link, cover_image, status, submitted_by, approved_by, approved_at, featured) VALUES 
('Ang Lambat', 'The official magazine of The FISHERMAN student publication featuring latest news, literary works, and campus updates.', 'magazine', 'https://heyzine.com/flip-book/sample', 'ang-lambat.jpg', 'approved', 1, 1, NOW(), TRUE);
