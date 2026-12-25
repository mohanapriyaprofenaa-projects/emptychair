CREATE DATABASE IF NOT EXISTS empty_chair_db CHARACTER SET utf8mb4;
USE empty_chair_db;
CREATE TABLE admins(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL, last_login_at DATETIME NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE posters(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, title VARCHAR(255) NOT NULL, category VARCHAR(100), description TEXT,
 image_path VARCHAR(500) NOT NULL, enable_enquiry BOOLEAN DEFAULT 0, session_topic VARCHAR(255), publish_at DATETIME NOT NULL,
 status ENUM('draft','published','inactive') DEFAULT 'draft', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, KEY(status,publish_at,id)) ENGINE=InnoDB;
CREATE TABLE videos(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, title VARCHAR(255) NOT NULL, platform ENUM('instagram','youtube') NOT NULL,
 video_url VARCHAR(500) NOT NULL, video_id VARCHAR(100) NOT NULL, category VARCHAR(100), description TEXT, thumbnail VARCHAR(500),
 duration VARCHAR(20), publish_at DATETIME NOT NULL, status ENUM('draft','published','inactive') DEFAULT 'draft',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 KEY(platform,status,publish_at)) ENGINE=InnoDB;
CREATE TABLE enquiries(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, reference_number VARCHAR(50) NOT NULL UNIQUE,
 submission_token VARCHAR(100) NOT NULL UNIQUE, full_name VARCHAR(150) NOT NULL, mobile VARCHAR(25) NOT NULL, email VARCHAR(150),
 session_topic VARCHAR(255), session_mode ENUM('online','in_person','flexible') NOT NULL, preferred_date DATE, message TEXT,
 source_page VARCHAR(100), source_type VARCHAR(100), poster_id INT UNSIGNED, consent_given BOOLEAN NOT NULL, consent_at DATETIME NOT NULL,
 status ENUM('new','contacted','confirmed','completed','cancelled') DEFAULT 'new', whatsapp_status VARCHAR(50) DEFAULT 'Not Initiated',
 whatsapp_message_id VARCHAR(255), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, KEY(status), KEY(mobile), KEY(created_at),
 FOREIGN KEY(poster_id) REFERENCES posters(id) ON DELETE SET NULL) ENGINE=InnoDB;
INSERT INTO posters(title,image_path,enable_enquiry,publish_at,status) VALUES
('What is your destination? Academic and profession','uploads/posters/destination.jpg',1,UTC_TIMESTAMP() - INTERVAL 1 DAY,'published'),
('Dear Empty Nesters, are you feeling lonely?','uploads/posters/empty-nesters.jpg',1,UTC_TIMESTAMP(),'published');
