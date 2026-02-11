# School Admission Portal

## Setup Instructions (XAMPP)

1. Install XAMPP.
2. Copy the SchoolPortal folder to htdocs.
3. Start Apache and MySQL.
4. Open phpMyAdmin.
5. Create database named school_portal.
6. Run the SQL below:

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100),
    father_name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    gender VARCHAR(10),
    dob DATE,
    class VARCHAR(20),
    address TEXT,
    photo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

7. Visit: http://localhost/SchoolPortal/home.php
