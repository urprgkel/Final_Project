-- import this in phpMyAdmin (Import tab)
CREATE DATABASE IF NOT EXISTS pharmacy_db;
USE pharmacy_db;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  username VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE medicines (
  id INT AUTO_INCREMENT PRIMARY KEY,
  medicine_name VARCHAR(255) NOT NULL,
  form VARCHAR(255) NOT NULL,
  quantity INT NOT NULL,
  expiry_date DATE NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- first account  ->  username: admin   password: admin123
INSERT INTO users (name, username, password) VALUES
('Juan Dela Cruz', 'admin', '$2y$10$RNzSTjPwEXmMvbaElykM7ueHFYdmBpMtGetsngz7nh3nVQdHZh8J2');

-- sample medicines (you can delete these)
INSERT INTO medicines (medicine_name, form, quantity, expiry_date, price) VALUES
('Paracetamol 500mg', 'Tablet', 250, '2028-03-15', 2.50),
('Amoxicillin 500mg', 'Capsule', 8, '2027-08-01', 8.75),
('Cetirizine 10mg', 'Tablet', 90, '2027-01-05', 5.00),
('Ambroxol 30mg/5ml', 'Syrup', 34, '2026-10-20', 65.00);
