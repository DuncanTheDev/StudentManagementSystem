CREATE DATABASE tafe;
use tafe;

CREATE TABLE users(
    id INT PRIMARY KEY AUTO_INCREMENT,
    userCode VARCHAR(8) NOT NULL UNIQUE, --store studentID(S), teacherID(T), adminID(A)
    fullName VARCHAR(150) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'teacher', 'student') NOT NULL
);

CREATE TABLE courses(
    id INT PRIMARY KEY AUTO_INCREMENT,
    courseCode VARCHAR(8) NOT NULL UNIQUE,
    courseName VARCHAR(100) NOT NULL,
);

CREATE TABLE course_assignment(
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT NOT NULL,
    teacher_id INT NOT NULL,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id)REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE subjects(
    id INT PRIMARY KEY AUTO_INCREMENT,
    subjectCode VARCHAR(10) NOT NULL UNIQUE,
    subjectName VARCHAR(100) NOT NULL,
    course_id INT NOT NULL,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE subject_assignment(
    id INT PRIMARY KEY AUTO_INCREMENT,
    subject_id INT NOT NULL,
    teacher_id INT NOT NULL,
    FOREIGN KEY (subject_id)REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id)REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE enrollments(
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    date_enrolled DATE NOT NULL DEFAULT CURRENT_DATE,
    FOREIGN KEY (student_id)REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE (student_id, course_id)
);

CREATE TABLE student_subjects(
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    FOREIGN KEY (student_id)REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id)REFERENCES subjects(id) ON DELETE CASCADE
);

CREATE TABLE activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(255),
    description TEXT,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE grades(
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    grade ENUM('Pass', 'Fail'),
    FOREIGN KEY (student_id)REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id)REFERENCES subjects(id) ON DELETE CASCADE
);

