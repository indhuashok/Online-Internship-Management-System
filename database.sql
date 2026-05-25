-- ============================================
-- Internship Management System - Database SQL
-- Import this file into phpMyAdmin or MySQL CLI
-- ============================================

CREATE DATABASE IF NOT EXISTS internship_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE internship_db;

-- ==========================================
-- Table: students
-- ==========================================
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    register_no VARCHAR(50) NOT NULL UNIQUE,
    department VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    skills TEXT,
    resume_path VARCHAR(255),
    phone VARCHAR(20),
    college VARCHAR(150) DEFAULT 'ABC Engineering College',
    cgpa VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- Table: internships
-- ==========================================
CREATE TABLE IF NOT EXISTS internships (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(100) NOT NULL,
    company_logo VARCHAR(255),
    role VARCHAR(100) NOT NULL,
    duration VARCHAR(50) NOT NULL,
    stipend VARCHAR(50) NOT NULL,
    skills_required TEXT NOT NULL,
    description TEXT,
    location VARCHAR(100) DEFAULT 'Remote',
    openings INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- Table: applications
-- ==========================================
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    internship_id INT NOT NULL,
    status ENUM('Applied','Under Review','Selected','Rejected') DEFAULT 'Applied',
    resume_path VARCHAR(255),
    cover_letter TEXT,
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (internship_id) REFERENCES internships(id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (student_id, internship_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- Table: admin
-- ==========================================
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- Sample: Admin Account
-- Password: password (bcrypt hashed)
-- ==========================================
INSERT INTO admin (username, email, password) VALUES
('admin', 'admin@internportal.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ==========================================
-- Sample: Internship Data
-- ==========================================
INSERT INTO internships (company_name, role, duration, stipend, skills_required, description, location, openings) VALUES
('Google', 'Software Engineer Intern', '3 Months', '₹50,000/month', 'Python, JavaScript, Data Structures', 'Join the world-class engineering team at Google and work on cutting-edge products used by billions worldwide. You will collaborate with senior engineers on real projects.', 'Bangalore', 5),
('Microsoft', 'Cloud Developer Intern', '6 Months', '₹45,000/month', 'Azure, C#, .NET, SQL', 'Be part of the Azure cloud team at Microsoft. Contribute to cloud infrastructure solutions and develop scalable applications used globally.', 'Hyderabad', 3),
('Amazon', 'Data Analyst Intern', '3 Months', '₹40,000/month', 'SQL, Python, Excel, Tableau', 'Work with Amazon supply chain data analytics team. Analyze massive datasets and derive insights to optimize logistics and delivery systems.', 'Remote', 4),
('Infosys', 'Java Developer Intern', '6 Months', '₹20,000/month', 'Java, Spring Boot, MySQL, REST API', 'Gain hands-on Java development experience at one of India leading IT companies. Work on enterprise-grade applications and learn agile methodologies.', 'Chennai', 10),
('TCS', 'Frontend Developer Intern', '3 Months', '₹18,000/month', 'HTML, CSS, JavaScript, React', 'Develop modern web interfaces for TCS clients. Collaborate with the design and backend teams to deliver beautiful and functional web applications.', 'Mumbai', 8),
('Wipro', 'Machine Learning Intern', '6 Months', '₹30,000/month', 'Python, TensorFlow, Scikit-learn, ML', 'Research and develop machine learning models for Wipro AI Labs. Work on NLP, computer vision, and predictive analytics use cases.', 'Bangalore', 2),
('Accenture', 'Business Analyst Intern', '3 Months', '₹25,000/month', 'MS Excel, PowerPoint, SQL, Tableau', 'Join Accenture consulting team and assist senior consultants in delivering strategic insights for Fortune 500 clients. Develop your business analytical skills.', 'Delhi', 6),
('Flipkart', 'Android Developer Intern', '4 Months', '₹35,000/month', 'Kotlin, Android SDK, Firebase, REST API', 'Build next-generation Android features for the Flipkart app, used by millions of Indian shoppers. Work with talented mobile engineers on real production features.', 'Bangalore', 3),
('IBM', 'Cybersecurity Intern', '6 Months', '₹28,000/month', 'Network Security, Linux, Python, SIEM', 'Join IBM Security team to identify vulnerabilities and protect enterprise infrastructure. Gain certifications and work on real security incidents.', 'Pune', 4),
('Zomato', 'UI/UX Design Intern', '3 Months', '₹22,000/month', 'Figma, Adobe XD, Photoshop, CSS', 'Design intuitive user experiences for millions of Zomato users. Work with the product design team on high-impact features and conduct usability research.', 'Gurugram', 5),
('HCL', 'DevOps Intern', '6 Months', '₹24,000/month', 'Docker, Kubernetes, Jenkins, Linux', 'Work on CI/CD pipelines and cloud infrastructure automation. Gain experience with modern DevOps tools and practices at one of India largest IT companies.', 'Noida', 7),
('Swiggy', 'Backend Developer Intern', '4 Months', '₹38,000/month', 'Node.js, MongoDB, Redis, REST API', 'Build scalable backend systems that power food delivery for millions. Work on real-time systems, microservices architecture, and performance optimization.', 'Bangalore', 3);

-- ==========================================
-- Sample: Student Accounts
-- Password for all: password
-- (bcrypt of the word "password")
-- ==========================================
INSERT INTO students (name, register_no, department, email, password, skills, phone, cgpa) VALUES
('Arjun Sharma', 'CS2021001', 'Computer Science', 'arjun@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Python, JavaScript, React, MySQL', '9876543210', '8.5'),
('Priya Patel', 'IT2021002', 'Information Technology', 'priya@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Java, Spring Boot, HTML, CSS', '9876543211', '9.0'),
('Rahul Verma', 'EC2021003', 'Electronics', 'rahul@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'C, C++, Embedded Systems', '9876543212', '7.8');

-- ==========================================
-- Sample: Applications
-- ==========================================
INSERT INTO applications (student_id, internship_id, status) VALUES
(1, 1, 'Under Review'),
(1, 3, 'Selected'),
(1, 5, 'Applied'),
(2, 2, 'Rejected'),
(2, 4, 'Applied'),
(3, 6, 'Under Review');
