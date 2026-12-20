CREATE DATABASE IF NOT EXISTS bmds_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bmds_db;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','donor','admin') NOT NULL DEFAULT 'user',
  blood_group ENUM('A+','A-','B+','B-','O+','O-','AB+','AB-') NULL,
  address VARCHAR(255) NULL,
  contact VARCHAR(20) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  phone VARCHAR(20) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS blood_stock (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  blood_group ENUM('A+','A-','B+','B-','O+','O-','AB+','AB-') NOT NULL UNIQUE,
  units INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS donations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  blood_group ENUM('A+','A-','B+','B-','O+','O-','AB+','AB-') NOT NULL,
  units INT UNSIGNED NOT NULL,
  location VARCHAR(255) NOT NULL,
  donation_date DATE NOT NULL,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  CONSTRAINT fk_donations_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS blood_requests (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  patient_name VARCHAR(100) NOT NULL,
  blood_group ENUM('A+','A-','B+','B-','O+','O-','AB+','AB-') NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  required_date DATE NOT NULL,
  contact VARCHAR(20) NOT NULL,
  reason TEXT NOT NULL,
  location VARCHAR(255) NOT NULL,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_requests_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO blood_stock (blood_group, units) VALUES
('A+',0),('A-',0),('B+',0),('B-',0),('O+',0),('O-',0),('AB+',0),('AB-',0)
ON DUPLICATE KEY UPDATE blood_group=VALUES(blood_group);
