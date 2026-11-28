CREATE DATABASE IF NOT EXISTS course_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE course_management;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student', 'teacher', 'admin') NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS courses (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  code VARCHAR(16) NOT NULL,
  title VARCHAR(140) NOT NULL,
  description VARCHAR(500) NOT NULL DEFAULT '',
  credits TINYINT UNSIGNED NOT NULL DEFAULT 3,
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_courses_code (code),
  CONSTRAINT fk_courses_creator FOREIGN KEY (created_by) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS course_sections (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  course_id INT UNSIGNED NOT NULL,
  teacher_id INT UNSIGNED NOT NULL,
  term VARCHAR(40) NOT NULL,
  meeting_days VARCHAR(40) NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  room VARCHAR(80) NOT NULL DEFAULT '',
  capacity SMALLINT UNSIGNED NOT NULL DEFAULT 30,
  status ENUM('open', 'closed') NOT NULL DEFAULT 'open',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_sections_course_term (course_id, term),
  KEY idx_sections_teacher_term (teacher_id, term),
  CONSTRAINT fk_sections_course FOREIGN KEY (course_id) REFERENCES courses (id) ON DELETE CASCADE,
  CONSTRAINT fk_sections_teacher FOREIGN KEY (teacher_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS enrollments (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_id INT UNSIGNED NOT NULL,
  section_id INT UNSIGNED NOT NULL,
  enrolled_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_student_section (student_id, section_id),
  KEY idx_enrollments_section (section_id),
  CONSTRAINT fk_enrollments_student FOREIGN KEY (student_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_enrollments_section FOREIGN KEY (section_id) REFERENCES course_sections (id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT IGNORE INTO courses (code, title, description, credits) VALUES
  ('CSE101', 'Introduction to Programming', 'Learn programming fundamentals, problem solving, and the building blocks of software.', 3),
  ('CSE202', 'Data Structures', 'Explore the structures and algorithms used to organize and process data efficiently.', 3),
  ('CSE220', 'Database Systems', 'Design relational databases and work with queries, normalization, and transactions.', 3),
  ('MAT115', 'Calculus I', 'Build confidence with limits, derivatives, and their applications.', 4),
  ('MAT210', 'Linear Algebra', 'Study vectors, matrices, linear transformations, and systems of equations.', 3),
  ('BUS130', 'Principles of Management', 'An introduction to teams, organizations, leadership, and decision making.', 3),
  ('ECO201', 'Microeconomics', 'Understand markets, consumer choices, firms, and resource allocation.', 3),
  ('ENG105', 'Academic Writing', 'Practice clear academic writing, research, argument, and revision.', 2),
  ('PHY101', 'General Physics I', 'Explore mechanics, motion, energy, and the physical world.', 4),
  ('STA205', 'Statistics for Decision Making', 'Use descriptive statistics, probability, and inference to interpret data.', 3);
ALTER TABLE users MODIFY role ENUM('student', 'teacher', 'admin') NOT NULL;