-- ========== CREATE DATABASE ==========
CREATE DATABASE IF NOT EXISTS accessform;
USE accessform;

-- ========== USERS TABLE ==========
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fname VARCHAR(100) NOT NULL,
    lname VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('respondent', 'form_creator', 'admin') NOT NULL DEFAULT 'respondent',
    status ENUM('active', 'blocked', 'inactive') NOT NULL DEFAULT 'active',
    profile_pic VARCHAR(255),
    bio TEXT,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_username (username),
    INDEX idx_role (role),
    INDEX idx_status (status)
);

-- ========== FORMS TABLE ==========
CREATE TABLE IF NOT EXISTS forms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    fields JSON,
    status ENUM('draft', 'active', 'closed', 'archived') NOT NULL DEFAULT 'draft',
    response_count INT DEFAULT 0,
    accessibility_enabled BOOLEAN DEFAULT TRUE,
    screen_reader_support BOOLEAN DEFAULT TRUE,
    keyboard_nav_support BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
);

-- ========== FORM FIELDS TABLE ==========
CREATE TABLE IF NOT EXISTS form_fields (
    id INT PRIMARY KEY AUTO_INCREMENT,
    form_id INT NOT NULL,
    field_type VARCHAR(50) NOT NULL,
    field_label VARCHAR(255) NOT NULL,
    field_name VARCHAR(100) NOT NULL,
    placeholder VARCHAR(255),
    is_required BOOLEAN DEFAULT FALSE,
    options JSON,
    order_index INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (form_id) REFERENCES forms(id) ON DELETE CASCADE,
    INDEX idx_form_id (form_id),
    INDEX idx_field_type (field_type)
);

-- ========== RESPONSES TABLE ==========
CREATE TABLE IF NOT EXISTS responses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    form_id INT NOT NULL,
    user_id INT NOT NULL,
    response_data JSON,
    status ENUM('completed', 'draft', 'abandoned') NOT NULL DEFAULT 'draft',
    ip_address VARCHAR(45),
    user_agent TEXT,
    completed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (form_id) REFERENCES forms(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_form_id (form_id),
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at),
    UNIQUE KEY unique_response (form_id, user_id)
);

-- ========== ACTIVITY LOGS TABLE ==========
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    action VARCHAR(255) NOT NULL,
    action_type ENUM('login', 'logout', 'create_form', 'submit_response', 'edit_form', 'delete_form', 'role_change', 'block_user', 'system') NOT NULL DEFAULT 'system',
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_action_type (action_type),
    INDEX idx_created_at (created_at)
);

-- ========== FORM TEMPLATES TABLE ==========
CREATE TABLE IF NOT EXISTS form_templates (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    fields JSON,
    image_url VARCHAR(255),
    is_public BOOLEAN DEFAULT TRUE,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_category (category),
    INDEX idx_is_public (is_public)
);

-- ========== FORM PERMISSIONS TABLE ==========
CREATE TABLE IF NOT EXISTS form_permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    form_id INT NOT NULL,
    user_id INT,
    role VARCHAR(50),
    permission_type ENUM('view', 'edit', 'delete', 'share') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (form_id) REFERENCES forms(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_form_id (form_id),
    INDEX idx_user_id (user_id)
);

-- ========== NOTIFICATIONS TABLE ==========
CREATE TABLE IF NOT EXISTS notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT,
    type ENUM('form', 'response', 'system', 'alert') NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    related_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at)
);

-- ========== FORM COMMENTS TABLE ==========
CREATE TABLE IF NOT EXISTS form_comments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    form_id INT NOT NULL,
    user_id INT NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (form_id) REFERENCES forms(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_form_id (form_id),
    INDEX idx_user_id (user_id)
);

-- ========== SYSTEM SETTINGS TABLE ==========
CREATE TABLE IF NOT EXISTS system_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_type VARCHAR(50),
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_setting_key (setting_key)
);

-- ========== INSERT DEFAULT ADMIN USER ==========
INSERT INTO users (fname, lname, email, username, password, role, status) 
VALUES (
    'Admin', 
    'User', 
    'admin@accessform.com', 
    'admin', 
    '$2y$10$Iq0KCPyF2lH/K7aHZFqP6uQvQDT7T7T7T7T7T7T7T7T7T7T7T7T7T', 
    'admin', 
    'active'
) 
ON DUPLICATE KEY UPDATE updated_at = CURRENT_TIMESTAMP;

-- ========== INSERT DEFAULT SYSTEM SETTINGS ==========
INSERT INTO system_settings (setting_key, setting_value, setting_type, description) VALUES
('app_name', 'AccessForm', 'text', 'Application Name'),
('app_description', 'Complete Form Management Platform', 'text', 'Application Description'),
('max_forms_per_user', '100', 'number', 'Maximum forms a user can create'),
('session_timeout', '30', 'number', 'Session timeout in minutes'),
('max_login_attempts', '5', 'number', 'Maximum login attempts before lockout'),
('enable_email_notifications', '1', 'boolean', 'Enable email notifications'),
('enable_accessibility', '1', 'boolean', 'Enable accessibility features'),
('smtp_host', 'smtp.gmail.com', 'text', 'SMTP Server Host'),
('smtp_port', '587', 'number', 'SMTP Port'),
('smtp_user', 'your-email@gmail.com', 'text', 'SMTP Username'),
('smtp_password', '', 'text', 'SMTP Password'),
('maintenance_mode', '0', 'boolean', 'Maintenance mode status')
ON DUPLICATE KEY UPDATE updated_at = CURRENT_TIMESTAMP;

-- ========== CREATE VIEWS ==========

-- View for active forms with creator info
CREATE OR REPLACE VIEW active_forms_view AS
SELECT 
    f.id,
    f.title,
    f.description,
    f.created_at,
    CONCAT(u.fname, ' ', u.lname) as creator_name,
    u.email as creator_email,
    COUNT(r.id) as response_count,
    f.status
FROM forms f
JOIN users u ON f.user_id = u.id
LEFT JOIN responses r ON f.id = r.form_id
WHERE f.status = 'active'
GROUP BY f.id;

-- View for user activity summary
CREATE OR REPLACE VIEW user_activity_view AS
SELECT 
    u.id,
    u.username,
    u.email,
    u.role,
    COUNT(f.id) as total_forms,
    COUNT(r.id) as total_responses,
    MAX(al.created_at) as last_activity
FROM users u
LEFT JOIN forms f ON u.id = f.user_id
LEFT JOIN responses r ON u.id = r.user_id
LEFT JOIN activity_logs al ON u.id = al.user_id
WHERE u.status = 'active'
GROUP BY u.id;

-- View for form statistics
CREATE OR REPLACE VIEW form_statistics_view AS
SELECT 
    f.id,
    f.title,
    f.user_id,
    COUNT(r.id) as total_responses,
    SUM(CASE WHEN r.status = 'completed' THEN 1 ELSE 0 END) as completed_responses,
    SUM(CASE WHEN r.status = 'draft' THEN 1 ELSE 0 END) as draft_responses,
    f.created_at,
    f.status
FROM forms f
LEFT JOIN responses r ON f.id = r.form_id
GROUP BY f.id;

-- ========== CREATE INDEXES FOR PERFORMANCE ==========
ALTER TABLE users ADD INDEX idx_created_at (created_at);
ALTER TABLE forms ADD INDEX idx_updated_at (updated_at);
ALTER TABLE responses ADD INDEX idx_updated_at (updated_at);
ALTER TABLE activity_logs ADD INDEX idx_action_type (action_type);

-- ========== CREATE STORED PROCEDURES ==========

-- Procedure to get user dashboard stats
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS get_user_stats(IN p_user_id INT)
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM forms WHERE user_id = p_user_id) as total_forms,
        (SELECT COUNT(*) FROM forms WHERE user_id = p_user_id AND status = 'active') as active_forms,
        (SELECT COUNT(*) FROM responses r JOIN forms f ON r.form_id = f.id WHERE f.user_id = p_user_id) as total_responses;
END //
DELIMITER ;

-- Procedure to get admin stats
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS get_admin_stats()
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM users) as total_users,
        (SELECT COUNT(*) FROM users WHERE role = 'form_creator') as total_creators,
        (SELECT COUNT(*) FROM users WHERE role = 'respondent') as total_respondents,
        (SELECT COUNT(*) FROM forms WHERE status = 'active') as active_forms,
        (SELECT COUNT(*) FROM responses WHERE status = 'completed') as total_responses;
END //
DELIMITER ;

-- Procedure to delete old logs (cleanup)
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS cleanup_old_logs(IN p_days INT)
BEGIN
    DELETE FROM activity_logs 
    WHERE created_at < DATE_SUB(NOW(), INTERVAL p_days DAY);
END //
DELIMITER ;

-- ========== SAMPLE DATA FOR TESTING ==========

-- Insert sample users
INSERT INTO users (fname, lname, email, username, password, role, status) VALUES
('John', 'Respondent', 'john@example.com', 'john', '$2y$10$Iq0KCPyF2lH/K7aHZFqP6uQvQDT7T7T7T7T7T7T7T7T7T7T7T7T7T', 'respondent', 'active'),
('Sarah', 'Creator', 'sarah@example.com', 'sarah', '$2y$10$Iq0KCPyF2lH/K7aHZFqP6uQvQDT7T7T7T7T7T7T7T7T7T7T7T7T7T', 'form_creator', 'active'),
('Mike', 'Admin', 'mike@example.com', 'mike', '$2y$10$Iq0KCPyF2lH/K7aHZFqP6uQvQDT7T7T7T7T7T7T7T7T7T7T7T7T7T', 'admin', 'active')
ON DUPLICATE KEY UPDATE updated_at = CURRENT_TIMESTAMP;

-- Insert sample forms
INSERT INTO forms (user_id, title, description, status) VALUES
(2, 'Customer Feedback Survey', 'Collect customer feedback about our products and services', 'active'),
(2, 'Product Satisfaction', 'Rate your satisfaction with our products', 'active'),
(2, 'Event Registration', 'Register for our upcoming event', 'draft')
ON DUPLICATE KEY UPDATE updated_at = CURRENT_TIMESTAMP;

-- Insert sample form templates
INSERT INTO form_templates (title, description, category, image_url, is_public, created_by) VALUES
('Customer Survey Template', 'Pre-built customer satisfaction survey', 'survey', '/templates/survey.png', 1, 1),
('Contact Form Template', 'Simple contact form template', 'contact', '/templates/contact.png', 1, 1),
('Event Registration Template', 'Event registration form', 'event', '/templates/event.png', 1, 1),
('Job Application Template', 'Job application form', 'recruitment', '/templates/job.png', 1, 1)
ON DUPLICATE KEY UPDATE updated_at = CURRENT_TIMESTAMP;

-- ========== CREATE TRIGGERS ==========

-- Update form response count when new response is added
DELIMITER //
CREATE TRIGGER IF NOT EXISTS update_form_response_count
AFTER INSERT ON responses
FOR EACH ROW
BEGIN
    UPDATE forms SET response_count = response_count + 1 WHERE id = NEW.form_id;
END //
DELIMITER ;

-- Log activity when user is created
DELIMITER //
CREATE TRIGGER IF NOT EXISTS log_user_creation
AFTER INSERT ON users
FOR EACH ROW
BEGIN
    INSERT INTO activity_logs (user_id, action, action_type) 
    VALUES (NEW.id, CONCAT('User created: ', NEW.username), 'system');
END //
DELIMITER ;

-- Update last_login on activity
DELIMITER //
CREATE TRIGGER IF NOT EXISTS update_last_login
AFTER INSERT ON activity_logs
FOR EACH ROW
BEGIN
    IF NEW.action_type = 'login' THEN
        UPDATE users SET last_login = NOW() WHERE id = NEW.user_id;
    END IF;
END //
DELIMITER ;

-- ========== EXPORT SETTINGS ==========
-- To backup database:
-- mysqldump -u root -p accessform > accessform_backup.sql

-- To restore database:
-- mysql -u root -p accessform < accessform_backup.sql