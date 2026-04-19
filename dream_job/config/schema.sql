CREATE DATABASE dream_job_db;

USE dream_job_db;

CREATE TABLE cyber_engineer_applications (
    applicant_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    certifications VARCHAR(255) NOT NULL, 
    clearance_level VARCHAR(50) NOT NULL, 
    years_experience INT NOT NULL,
    date_applied TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);