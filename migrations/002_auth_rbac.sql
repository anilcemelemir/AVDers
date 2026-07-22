-- Authentication & RBAC Migration
-- Version: 1.0.0

-- Add role and auth columns to users table
ALTER TABLE users 
ADD COLUMN role ENUM('admin', 'customer', 'instructor') DEFAULT 'customer' NOT NULL AFTER locale,
ADD COLUMN google_id VARCHAR(255) NULL AFTER password_hash,
ADD COLUMN email_verified_at DATETIME NULL,
ADD COLUMN remember_token VARCHAR(100) NULL,
ADD INDEX idx_google_id (google_id),
ADD INDEX idx_role (role);

-- Modify password_hash to be nullable (for OAuth-only users)
ALTER TABLE users MODIFY COLUMN password_hash VARCHAR(255) NULL;

-- Add instructor_id column to sections (links to users with instructor role)
ALTER TABLE sections
ADD COLUMN instructor_id INT UNSIGNED NULL AFTER instructor,
ADD CONSTRAINT fk_section_instructor FOREIGN KEY (instructor_id) REFERENCES users(id) ON DELETE SET NULL,
ADD INDEX idx_instructor_id (instructor_id);

-- Create database-backed sessions table
CREATE TABLE sessions (
    id VARCHAR(128) PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent VARCHAR(500),
    payload TEXT NOT NULL,
    last_activity INT UNSIGNED NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_last_activity (last_activity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create password reset tokens table (for future use)
CREATE TABLE password_resets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    token VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_token (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: admin123 - change immediately!)
INSERT INTO users (email, password_hash, name, locale, role) VALUES (
    'admin@example.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'Administrator',
    'tr',
    'admin'
);
