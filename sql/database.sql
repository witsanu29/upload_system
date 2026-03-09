CREATE DATABASE IF NOT EXISTS filedb CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE filedb;

CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE files (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100),
  last_name VARCHAR(100),
  filename VARCHAR(255),
  total_uploads VARCHAR(255),
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE download_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  file_id INT,
  downloaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  downloaded_by VARCHAR(100) DEFAULT 'anonymous'
);

INSERT INTO admin (username, password) VALUES ('admin', SHA1('admin'));
