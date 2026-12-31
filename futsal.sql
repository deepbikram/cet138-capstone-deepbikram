CREATE DATABASE IF NOT EXISTS futsal CHARACTER SET utf8mb4;
USE futsal;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE courts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price_per_hour INT NOT NULL
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    court_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    booking_date DATE NOT NULL,
    start_time TIME NOT NULL,
    admin_id INT NULL, -- The admin who added it, or NULL if a visitor booked online
    FOREIGN KEY (court_id) REFERENCES courts(id),
    FOREIGN KEY (admin_id) REFERENCES admins(id),
    UNIQUE (court_id, booking_date, start_time)
);

-- Test login for local use: username admin, password futsal123
INSERT INTO admins (username, password_hash) VALUES ('admin', '$2y$12$gUCQeZYvuUh78eukEEbuoeW59jUqXCC8Mt5bb6cIFZ8aujGQmYyfC');

INSERT INTO courts (name, price_per_hour) VALUES
('Court A', 1200),
('Court B', 1000),
('Court C', 1500);

INSERT INTO bookings (court_id, customer_name, phone, booking_date, start_time) VALUES
(1, 'Ram Sharma', '9800000001', '2027-01-02', '07:00'),
(1, 'Sita Thapa', '9800000002', '2027-01-02', '08:00'),
(2, 'Hari Karki', '9800000003', '2027-01-02', '07:00'),
(3, 'Gita Rana', '9800000004', '2027-01-02', '17:00'),
(2, 'Bikash Gurung', '9800000005', '2027-01-03', '16:00'),
(1, 'Anil KC', '9800000006', '2027-01-03', '18:00'),
(3, 'Puja Magar', '9800000007', '2027-01-03', '06:00'),
(2, 'Suman Bhandari', '9800000008', '2027-01-04', '09:00'),
(1, 'Nisha Poudel', '9800000009', '2027-01-04', '17:00'),
(3, 'Ramesh Ale', '9800000010', '2027-01-04', '18:00');
