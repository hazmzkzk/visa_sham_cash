CREATE DATABASE IF NOT EXISTS visa_db;
USE visa_db;
CREATE TABLE requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  visa_type VARCHAR(50),
  phone VARCHAR(20),
  fullname VARCHAR(100),
  city VARCHAR(100),
  address VARCHAR(255),
  transaction_id VARCHAR(100),
  status VARCHAR(50) DEFAULT 'قيد المراجعة',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
