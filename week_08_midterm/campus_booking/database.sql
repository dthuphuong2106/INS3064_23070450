CREATE DATABASE IF NOT EXISTS campus_booking
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE campus_booking;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS resources;

CREATE TABLE resources (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resource_code VARCHAR(20) NOT NULL UNIQUE,
    resource_name VARCHAR(100) NOT NULL,
    resource_type VARCHAR(50) NOT NULL,
    location VARCHAR(100) NOT NULL,
    capacity INT NOT NULL,
    hourly_rate DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('Available','Maintenance','Inactive') NOT NULL DEFAULT 'Available'
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resource_id INT NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    student_email VARCHAR(120) NOT NULL,
    booking_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    status ENUM('Pending','Approved','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
    CONSTRAINT fk_bookings_resource
        FOREIGN KEY (resource_id) REFERENCES resources(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

INSERT INTO resources
(resource_code, resource_name, resource_type, location, capacity, hourly_rate, status)
VALUES
('ROOM-A101','Study Room A101','Study Room','Building A - 1st Floor',8,2.00,'Available'),
('ROOM-A102','Study Room A102','Study Room','Building A - 1st Floor',8,2.00,'Available'),
('ROOM-B201','Meeting Room B201','Meeting Room','Building B - 2nd Floor',12,5.00,'Available'),
('LAB-C301','Computer Lab C301','Computer Lab','Building C - 3rd Floor',30,10.00,'Available'),
('HALL-D001','Seminar Hall D001','Hall','Building D - Ground Floor',80,25.00,'Available'),
('ROOM-E105','Discussion Room E105','Discussion Room','Building E - 1st Floor',6,1.50,'Maintenance'),
('STUDY-F210','Study Area F210','Study Area','Building F - 2nd Floor',20,3.00,'Available'),
('ROOM-G110','Project Room G110','Project Room','Building G - 1st Floor',10,4.00,'Available'),
('LAB-H205','Media Lab H205','Media Lab','Building H - 2nd Floor',25,8.00,'Available'),
('ROOM-I310','Interview Room I310','Interview Room','Building I - 3rd Floor',4,2.50,'Inactive');

INSERT INTO bookings
(resource_id, student_name, student_email, booking_date, start_time, end_time, status)
VALUES
(1,'Nguyen An','an.nguyen@example.com','2026-11-04','08:00:00','10:00:00','Approved'),
(1,'Tran Binh','binh.tran@example.com','2026-11-05','13:00:00','15:00:00','Completed'),
(2,'Le Chi','chi.le@example.com','2026-11-06','09:00:00','11:00:00','Pending'),
(3,'Pham Duy','duy.pham@example.com','2026-11-07','14:00:00','16:00:00','Approved'),
(4,'Vo Ha','ha.vo@example.com','2026-11-08','08:00:00','12:00:00','Completed'),
(4,'Do Khoa','khoa.do@example.com','2026-11-09','13:00:00','15:00:00','Approved'),
(5,'Bui Lan','lan.bui@example.com','2026-11-10','09:00:00','11:00:00','Pending'),
(7,'Hoang Minh','minh.hoang@example.com','2026-11-11','10:00:00','12:00:00','Approved'),
(8,'Dang Nam','nam.dang@example.com','2026-11-12','15:00:00','17:00:00','Cancelled'),
(9,'Mai Yen','yen.mai@example.com','2026-11-13','08:00:00','10:00:00','Completed');
