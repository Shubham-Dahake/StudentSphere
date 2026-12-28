CREATE DATABASE IF NOT EXISTS student_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_db;
CREATE TABLE IF NOT EXISTS students (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL,
 phone VARCHAR(15) NOT NULL,
 dob DATE NOT NULL,
 gender VARCHAR(30) NOT NULL,
 course VARCHAR(100) NOT NULL,
 address TEXT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_students_name(full_name), INDEX idx_students_email(email), INDEX idx_students_course(course)
) ENGINE=InnoDB;
