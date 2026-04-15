-- Medical College Counseling Database Schema

-- Create Database
USE getmedic_main;

-- Admins Table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    reset_token VARCHAR(255) NULL,
    token_expiry DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- States Table
CREATE TABLE IF NOT EXISTS states (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Cities Table
CREATE TABLE IF NOT EXISTS cities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    state_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (state_id) REFERENCES states(id) ON DELETE CASCADE,
    UNIQUE KEY unique_city_state (name, state_id)
);

-- Courses Table
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    duration VARCHAR(50),
    eligibility TEXT,
    career_opportunities TEXT,
    icon VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Colleges Table
CREATE TABLE IF NOT EXISTS colleges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    state_id INT NOT NULL,
    city_id INT NOT NULL,
    established_year INT,
    college_type ENUM('government', 'private') NOT NULL DEFAULT 'private',
    description TEXT,
    fees TEXT,
    seats TEXT,
    images JSON,
    is_featured BOOLEAN DEFAULT FALSE,
    is_top_college BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (state_id) REFERENCES states(id) ON DELETE CASCADE,
    FOREIGN KEY (city_id) REFERENCES cities(id) ON DELETE CASCADE
);

-- College Courses Junction Table
CREATE TABLE IF NOT EXISTS college_courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    college_id INT NOT NULL,
    course_id INT NOT NULL,
    FOREIGN KEY (college_id) REFERENCES colleges(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_college_course (college_id, course_id)
);

-- News Table
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(300) NOT NULL,
    slug VARCHAR(300) NOT NULL UNIQUE,
    image VARCHAR(255),
    pdf_file VARCHAR(255),
    external_link VARCHAR(500),
    is_new BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Enquiries Table
CREATE TABLE IF NOT EXISTS enquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    state_id INT,
    course_id INT,
    college_id INT,
    form_type ENUM('popup', 'college', 'contact') NOT NULL DEFAULT 'popup',
    status ENUM('new', 'contacted', 'resolved') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (state_id) REFERENCES states(id) ON DELETE SET NULL,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL,
    FOREIGN KEY (college_id) REFERENCES colleges(id) ON DELETE SET NULL
);

-- Contacts Table
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Default Admins (password: admin123)
-- Use this PHP to generate hash: password_hash('admin123', PASSWORD_BCRYPT)
INSERT INTO admins (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@webcolleges.com'),
('manager', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manager@webcolleges.com');

-- Insert Sample States (3 states)
INSERT INTO states (name, slug) VALUES
('Madhya Pradesh', 'madhya-pradesh'),
('Uttar Pradesh', 'uttar-pradesh'),
('Rajasthan', 'rajasthan');

-- Insert Sample Cities
INSERT INTO cities (state_id, name, slug) VALUES
(1, 'Bhopal', 'bhopal'),
(1, 'Indore', 'indore'),
(1, 'Gwalior', 'gwalior'),
(2, 'Lucknow', 'lucknow'),
(2, 'Kanpur', 'kanpur'),
(2, 'Varanasi', 'varanasi'),
(3, 'Jaipur', 'jaipur'),
(3, 'Jodhpur', 'jodhpur'),
(3, 'Udaipur', 'udaipur');

-- Insert Courses
INSERT INTO courses (name, slug, description, duration, eligibility, career_opportunities, icon) VALUES
('MBBS', 'mbbs', 'Bachelor of Medicine and Bachelor of Surgery is a professional degree in medical science. The MBBS course is one of the most sought-after medical degrees in India.', '5.5 years (4.5 years + 1 year internship)', '10+2 with Physics, Chemistry, Biology and English. Must qualify NEET exam.', 'Doctor, Surgeon, Medical Researcher, Hospital Administrator, Medical Professor, Public Health Specialist'),
('BDS', 'bds', 'Bachelor of Dental Surgery is the primary dental degree in India. It focuses on dental and oral health care.', '5 years (4 years + 1 year internship)', '10+2 with Physics, Chemistry, Biology and English. Must qualify NEET exam.', 'Dentist, Dental Surgeon, Orthodontist, Oral Pathologist, Dental Hygienist, Dental Professor'),
('BAMS', 'bams', 'Bachelor of Ayurvedic Medicine and Surgery is an integrated degree in traditional Indian medicine. It combines modern medicine with Ayurveda.', '5.5 years (4.5 years + 1 year internship)', '10+2 with Physics, Chemistry, Biology and English. Must qualify NEET exam.', 'Ayurvedic Doctor, Panchakarma Specialist, Ayurvedic Researcher, Wellness Consultant, Ayurvedic Pharmacist'),
('BHMS', 'bhms', 'Bachelor of Homeopathic Medicine and Surgery is a professional degree in homeopathic medical science.', '5.5 years (4.5 years + 1 year internship)', '10+2 with Physics, Chemistry, Biology and English. Must qualify NEET exam.', 'Homeopathic Doctor, Homeopathic Consultant, Medical Officer, Researcher, Homeopathic Pharmacist'),
('BUMS', 'bums', 'Bachelor of Unani Medicine and Surgery is a professional degree in Unani medicine, a traditional Greco-Arabic medical system.', '5.5 years (4.5 years + 1 year internship)', '10+2 with Physics, Chemistry, Biology and English. Must qualify NEET exam.', 'Unani Doctor, Hakim, Unani Pharmacist, Research Scientist, Medical Officer'),
('BPT', 'bpt', 'Bachelor of Physiotherapy is a professional degree focused on physical therapy and rehabilitation.', '4.5 years (4 years + 6 months internship)', '10+2 with Physics, Chemistry, Biology and English.', 'Physiotherapist, Sports Therapist, Rehabilitation Specialist, Orthopedic Physiotherapist, Pediatric Physiotherapist'),
('Nursing', 'nursing', 'Bachelor of Science in Nursing is a professional degree that prepares students for a career in nursing and healthcare.', '4 years', '10+2 with Physics, Chemistry, Biology and English.', 'Registered Nurse, Nurse Administrator, Nurse Educator, ICU Nurse, Pediatric Nurse, Community Health Nurse');

-- Insert Sample Colleges
INSERT INTO colleges (name, slug, state_id, city_id, established_year, college_type, description, fees, seats, is_featured, is_top_college) VALUES
('AIIMS Bhopal', 'aiims-bhopal', 1, 1, 2012, 'government', 'All India Institute of Medical Sciences, Bhopal is one of the premier medical institutions in India. Established by the Ministry of Health and Family Welfare, it offers world-class medical education and healthcare services.', '₹5,000 - ₹10,000 per year', '100 MBBS, 50 BDS', TRUE, TRUE),
('Gandhi Medical College', 'gandhi-medical-college-bhopal', 1, 1, 1955, 'government', 'Gandhi Medical College is one of the oldest and most prestigious medical colleges in Madhya Pradesh. It has a rich history of producing excellent healthcare professionals.', '₹15,000 - ₹25,000 per year', '200 MBBS', TRUE, TRUE),
('King George Medical University', 'king-george-medical-university-lucknow', 2, 4, 1911, 'government', 'KGMU is one of the oldest medical universities in India. It is renowned for its excellence in medical education, research, and patient care.', '₹20,000 - ₹35,000 per year', '250 MBBS, 100 BDS, 50 BAMS', TRUE, TRUE),
('SMS Medical College', 'sms-medical-college-jaipur', 3, 7, 1947, 'government', 'Sawai Man Singh Medical College is a premier medical institution in Rajasthan. It offers comprehensive medical education and specialized healthcare services.', '₹18,000 - ₹30,000 per year', '200 MBBS, 80 BDS', TRUE, FALSE),
('Chirayu Medical College', 'chirayu-medical-college-bhopal', 1, 1, 2009, 'private', 'Chirayu Medical College and Hospital is a leading private medical institution offering quality medical education with modern facilities and experienced faculty.', '₹12,00,000 - ₹15,00,000 per year', '150 MBBS', TRUE, FALSE),
('Peoples College of Medical Sciences', 'peoples-college-medical-sciences-bhopal', 1, 1, 2005, 'private', 'Peoples College of Medical Sciences and Research Centre offers excellent medical education with state-of-the-art infrastructure and clinical training.', '₹10,00,000 - ₹13,00,000 per year', '150 MBBS, 50 BDS', FALSE, FALSE);

-- Link Colleges with Courses
INSERT INTO college_courses (college_id, course_id) VALUES
(1, 1), (1, 2), -- AIIMS - MBBS, BDS
(2, 1), (2, 2), (2, 3), -- Gandhi - MBBS, BDS, BAMS
(3, 1), (3, 2), (3, 3), (3, 4), -- KGMU - MBBS, BDS, BAMS, BHMS
(4, 1), (4, 2), (4, 5), -- SMS - MBBS, BDS, BUMS
(5, 1), -- Chirayu - MBBS
(6, 1), (6, 2); -- Peoples - MBBS, BDS

-- Create Testimonials Table
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    course VARCHAR(100) NOT NULL,
    college VARCHAR(100) NOT NULL,
    feedback TEXT NOT NULL,
    rating INT DEFAULT 5,
    student_image VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert Sample Testimonials
INSERT INTO testimonials (student_name, course, college, feedback, rating, is_active) VALUES
('Priya Sharma', 'MBBS', 'GMC Bhopal', 'Get Medical Seat helped me secure admission in a top government college. Their expert guidance through the counseling process was invaluable. Highly recommended!', 5, 1),
('Rahul Patel', 'BDS', 'Government Dental College', 'The team provided excellent support throughout my admission journey. From college selection to document verification, they were always available to help.', 5, 1),
('Anita Gupta', 'BAMS', 'Ayurvedic College', 'Thanks to their WhatsApp support, I never missed any important update about counseling dates. They made the entire process stress-free for me and my family.', 5, 1);

-- Insert Sample News
INSERT INTO news (title, slug, external_link, is_new) VALUES
('NEET 2025 Registration Started - Apply Now', 'neet-2025-registration-started', 'https://neet.nta.nic.in', TRUE),
('New Medical College Approved in Madhya Pradesh', 'new-medical-college-approved-mp', NULL, TRUE),
('Updated Fee Structure for Government Medical Colleges', 'updated-fee-structure-govt-colleges', NULL, FALSE);
