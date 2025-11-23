-- Chat Messages Table
CREATE TABLE IF NOT EXISTS chat_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    match_id INT NOT NULL,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    sent_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (match_id) REFERENCES matches(match_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- PLMUN Intelligent Lost and Found Platform
-- Database Schema

CREATE DATABASE IF NOT EXISTS plmun_lostfound;
USE plmun_lostfound;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    role ENUM('student', 'faculty', 'staff', 'admin') DEFAULT 'student',
    student_id VARCHAR(20),
    contact_number VARCHAR(15),
    department VARCHAR(100),
    profile_image VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Lost Items Table
CREATE TABLE IF NOT EXISTS lost_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    item_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    lost_date DATE NOT NULL,
    lost_time TIME,
    location_id INT,
    location_description TEXT,
    image_path VARCHAR(255),
    image_features TEXT, -- Store AI-extracted features
    status ENUM('pending', 'matched', 'claimed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_category (category),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Found Items Table
CREATE TABLE IF NOT EXISTS found_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    item_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    found_date DATE NOT NULL,
    found_time TIME,
    location_id INT,
    location_description TEXT,
    image_path VARCHAR(255),
    image_features TEXT, -- Store AI-extracted features
    status ENUM('available', 'matched', 'claimed', 'disposed') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_category (category),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Locations Table
CREATE TABLE IF NOT EXISTS locations (
    location_id INT AUTO_INCREMENT PRIMARY KEY,
    building_name VARCHAR(100) NOT NULL,
    floor_number VARCHAR(10),
    room_number VARCHAR(20),
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Matches Table
CREATE TABLE IF NOT EXISTS matches (
    match_id INT AUTO_INCREMENT PRIMARY KEY,
    lost_item_id INT NOT NULL,
    found_item_id INT NOT NULL,
    match_score DECIMAL(5, 2) NOT NULL,
    image_similarity DECIMAL(5, 2),
    text_similarity DECIMAL(5, 2),
    match_type ENUM('auto', 'manual') DEFAULT 'auto',
    status ENUM('pending', 'approved', 'rejected', 'claimed') DEFAULT 'pending',
    pinged_by_lost TINYINT(1) DEFAULT 0, -- 1 if lost item owner pinged
    pinged_by_found TINYINT(1) DEFAULT 0, -- 1 if found item owner pinged
    admin_notes TEXT,
    matched_by INT, -- admin user_id
    matched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    claimed_at TIMESTAMP NULL,
    FOREIGN KEY (lost_item_id) REFERENCES lost_items(item_id) ON DELETE CASCADE,
    FOREIGN KEY (found_item_id) REFERENCES found_items(item_id) ON DELETE CASCADE,
    FOREIGN KEY (matched_by) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_lost_item (lost_item_id),
    INDEX idx_found_item (found_item_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Notifications Table
CREATE TABLE IF NOT EXISTS notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type ENUM('match_found', 'item_claimed', 'status_update', 'reminder') NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    related_item_id INT,
    related_match_id INT,
    is_read TINYINT(1) DEFAULT 0,
    sent_via_email TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user_read (user_id, is_read),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Audit Logs Table
CREATE TABLE IF NOT EXISTS audit_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    old_values TEXT,
    new_values TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_action (action),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Chatbot FAQs Table
CREATE TABLE IF NOT EXISTS chatbot_faqs (
    faq_id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    answer TEXT NOT NULL,
    keywords TEXT,
    category VARCHAR(50),
    priority INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Default Admin User
INSERT INTO users (email, password, first_name, last_name, role, is_active) 
VALUES ('admin@plmun.edu.ph', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'User', 'admin', 1);
-- Default password: password123

-- Insert Sample Locations
INSERT INTO locations (building_name, floor_number, room_number, description) VALUES
('Main Building', 'Ground Floor', 'Security Office', 'Main Security Office'),
('Main Building', '1st Floor', 'Registrar Office', 'Registrar and Records'),
('Main Building', '2nd Floor', 'Library', 'University Library'),
('CIT Building', 'Ground Floor', 'Lobby', 'CIT Building Entrance'),
('CIT Building', '2nd Floor', 'Computer Lab 1', 'CIT Computer Laboratory'),
('Gymnasium', 'Ground Floor', 'Main Court', 'Sports Gymnasium'),
('Cafeteria', 'Ground Floor', 'Dining Area', 'Student Cafeteria'),
('Admin Building', '1st Floor', 'OSA Office', 'Office of Student Affairs');

-- Insert Sample Chatbot FAQs
INSERT INTO chatbot_faqs (question, answer, keywords, category, priority) VALUES
('How do I report a lost item?', 'Click on "Report Lost Item" in the menu. Fill in the details including item name, description, date lost, and location. Upload a clear photo if available. Submit the form and you will receive email notifications when potential matches are found.', 'report,lost,item,how,submit', 'reporting', 10),
('How do I submit a found item?', 'If you found an item, click "Submit Found Item". Provide details about the item, where and when you found it, and upload a photo. The system will automatically try to match it with lost item reports.', 'found,submit,item,report', 'reporting', 10),
('How does the matching system work?', 'Our AI-powered system uses image recognition and text analysis to compare lost and found items. When a potential match is found (based on appearance, description, location, and timing), both parties are notified via email.', 'matching,ai,how,work,algorithm', 'features', 8),
('How long does it take to find a match?', 'Matches are checked automatically when new items are reported. You will receive an email notification immediately if a potential match is found. Check your dashboard regularly for updates.', 'time,duration,how long,match', 'general', 7),
('Where can I claim my item?', 'Once a match is approved by the admin, you will receive an email with claim instructions. Typically, you need to visit the Security Office with a valid ID to verify ownership and claim your item.', 'claim,where,retrieve,get', 'claiming', 9),
('What information should I include in my report?', 'Include: item name, detailed description (color, brand, size, unique features), date and time lost/found, specific location, and upload a clear photo. More details improve matching accuracy.', 'information,details,what,include', 'reporting', 8),
('Can I edit my report after submission?', 'Yes, go to your dashboard and click "View Details" on your report. You can edit information or add photos before a match is confirmed.', 'edit,update,change,modify', 'general', 6),
('I found a match suggestion, what should I do?', 'Check the match details carefully. If you believe it is your item, click "Confirm Match". An admin will review and approve it. You will then receive instructions on how to claim the item.', 'match,suggestion,notification,found', 'claiming', 9);
