-- ------------------------------
-- Create Database
-- ------------------------------
CREATE DATABASE IF NOT EXISTS sms_db;
USE sms_db;

-- ------------------------------
-- Admin Table
-- ------------------------------
CREATE TABLE IF NOT EXISTS tbladmin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Default admin
INSERT INTO tbladmin (username, password)
VALUES ('admin', MD5('admin123'));

-- ------------------------------
-- Classes Table (No section)
-- ------------------------------
CREATE TABLE IF NOT EXISTS classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_id VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default classes
INSERT INTO classes (class_id) VALUES ('8th'), ('9th'), ('10th');

-- ------------------------------
-- Students Table
-- ------------------------------
CREATE TABLE IF NOT EXISTS tblstudents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    roll_no VARCHAR(50) NOT NULL,
    class_id INT NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------
-- Fees Table
-- ------------------------------
CREATE TABLE IF NOT EXISTS fees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    due_date DATE NOT NULL,
    description VARCHAR(255),
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------
-- Student Fees Table
-- ------------------------------
CREATE TABLE IF NOT EXISTS student_fees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    fee_id INT NOT NULL,
    payment_status ENUM('Pending', 'Paid') DEFAULT 'Pending',
    payment_date DATE,
    FOREIGN KEY (student_id) REFERENCES tblstudents(id) ON DELETE CASCADE,
    FOREIGN KEY (fee_id) REFERENCES fees(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------
-- Homework Table
-- ------------------------------
CREATE TABLE IF NOT EXISTS tblhomework (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NULL,
    class_id INT NULL,
    homework_text TEXT NOT NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES tblstudents(id) ON DELETE SET NULL,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------
-- Homework Submissions Table
-- ------------------------------
CREATE TABLE IF NOT EXISTS tblhomework_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_type VARCHAR(50) NOT NULL,
    file_data LONGBLOB NOT NULL,
    submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES tblstudents(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------
-- Attendance Table
-- ------------------------------
CREATE TABLE IF NOT EXISTS tblattendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    attendance_status ENUM('Present','Absent','Leave') DEFAULT 'Absent',
    marked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_attendance(student_id, attendance_date),
    FOREIGN KEY (student_id) REFERENCES tblstudents(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------
-- Notices Table
-- ------------------------------
CREATE TABLE IF NOT EXISTS notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------
-- Timetables Table
-- ------------------------------
CREATE TABLE IF NOT EXISTS timetables (
    id INT AUTO_INCREMENT PRIMARY KEY,
    standard VARCHAR(10) NOT NULL,
    timetable_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------
-- Leave Requests Table
-- ------------------------------
CREATE TABLE IF NOT EXISTS leave_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    reason TEXT,
    status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES tblstudents(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- ------------------------------
-- Lectures Table
-- ------------------------------
CREATE TABLE IF NOT EXISTS tbllectures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_id INT NOT NULL,
    subject_name VARCHAR(100) NOT NULL,
    chapter_name VARCHAR(200) NOT NULL,
    video_url TEXT NOT NULL,
    uploaded_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

