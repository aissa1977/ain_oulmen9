CREATE DATABASE ain_walaman9_platform;
USE ain_walaman9_platform;

-- جدول الأساتذة
CREATE TABLE teachers (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    last_name VARCHAR(100) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    birth_date DATE,
    birth_place VARCHAR(100),
    marital_status VARCHAR(50),
    children_count INT(3) DEFAULT 0,
    qualification VARCHAR(100),
    position VARCHAR(100),
    employment_date DATE,
    last_inspection DATE,
    score DECIMAL(4,2),
    grade VARCHAR(50),
    grade_date DATE,
    assigned_group VARCHAR(100),
    phone_number VARCHAR(20),
    current_school VARCHAR(100),
    previous_school VARCHAR(100),
    previous_district VARCHAR(100),
    submission_date DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول المدارس
CREATE TABLE schools (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    school_name VARCHAR(200) NOT NULL,
    director_name VARCHAR(100),
    assistant_director_name VARCHAR(100),
    classrooms_count INT(4),
    groups_count INT(4),
    prep_year_groups_count INT(4),
    first_year_groups_count INT(4),
    second_year_groups_count INT(4),
    third_year_groups_count INT(4),
    fourth_year_groups_count INT(4),
    fifth_year_groups_count INT(4),
    shift_system VARCHAR(50),
    arabic_teachers_count INT(4),
    arabic_teachers_male_count INT(4),
    french_teachers_count INT(4),
    french_teachers_male_count INT(4),
    english_teachers_count INT(4),
    english_teachers_male_count INT(4),
    pe_teachers_count INT(4),
    pe_teachers_male_count INT(4),
    supervisors_count INT(4),
    supervisors_male_count INT(4),
    prep_children_count INT(5),
    prep_children_male_count INT(5),
    first_grade_students_count INT(5),
    first_grade_students_male_count INT(5),
    second_grade_students_count INT(5),
    second_grade_students_male_count INT(5),
    third_grade_students_count INT(5),
    third_grade_students_male_count INT(5),
    fourth_grade_students_count INT(5),
    fourth_grade_students_male_count INT(5),
    fifth_grade_students_count INT(5),
    fifth_grade_students_male_count INT(5),
    total_students_count INT(6),
    total_students_male_count INT(6),
    submission_date DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول المسؤولين
CREATE TABLE admins (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- إضافة مسؤول افتراضي (كلمة المرور: admin123)
INSERT INTO admins (username, password_hash, full_name, email) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'مدير النظام', 'ainazel8@yahoo.com');