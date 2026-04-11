# Database Schema Documentation

## Overview
This document outlines the complete database schema for the Laravel backend application, including all tables and their relationships.

## Database Tables & Relationships

### 1. Users Table
```sql
CREATE TABLE users (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    role ENUM('student', 'teacher', 'encoder', 'admin') DEFAULT 'student',
    google_id VARCHAR(255) NULL,
    phone_number VARCHAR(20) NULL,
    cv_data TEXT NULL,
    job_preferences JSON NULL,
    telegram_link_code VARCHAR(255) NULL
);
```

**Relationships:**
- `users` hasMany `exam_attempts`
- `users` hasMany `questions` (created_by)
- `users` hasMany `exams` (created_by)
- `users` hasMany `leaderboard` entries

---

### 2. Exam Categories Table
```sql
CREATE TABLE exam_categories (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT NULL,
    is_real_exam BOOLEAN DEFAULT FALSE,
    encrypted_name TEXT NULL,
    encrypted_description TEXT NULL,
    time_limit_minutes INT NULL,
    has_countdown BOOLEAN DEFAULT FALSE,
    countdown_type ENUM('daily', 'weekly', 'monthly') NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);
```

**Relationships:**
- `exam_categories` hasMany `exams`
- `exam_categories` hasMany `daily_quizzes`

---

### 3. Topics Table
```sql
CREATE TABLE topics (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    topic_name VARCHAR(255) NOT NULL,
    description TEXT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    prerequisites JSON NULL,
    learning_objectives JSON NULL,
    tags JSON NULL,
    metadata JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);
```

**Relationships:**
- `topics` hasMany `questions`
- `topics` hasMany `daily_quizzes`

---

### 4. Exams Table
```sql
CREATE TABLE exams (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    exam_title VARCHAR(255) NOT NULL,
    category_id BIGINT NOT NULL,
    description TEXT NULL,
    total_time INT NULL,
    passing_score INT DEFAULT 50,
    is_active BOOLEAN DEFAULT TRUE,
    created_by BIGINT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (category_id) REFERENCES exam_categories(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);
```

**Relationships:**
- `exams` belongsTo `exam_category` (category_id)
- `exams` belongsTo `user` (created_by)
- `exams` hasMany `exam_questions` (via exam_questions table)
- `exams` hasMany `exam_attempts`

---

### 5. Exam Questions Table (Bridge Table)
```sql
CREATE TABLE exam_questions (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    exam_id BIGINT NOT NULL,
    question_id BIGINT NOT NULL,
    order_number INT NULL,
    points INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_exam_question (exam_id, question_id)
);
```

**Relationships:**
- `exam_questions` belongsTo `exam` (exam_id)
- `exam_questions` belongsTo `question` (question_id)

---

### 6. Questions Table
```sql
CREATE TABLE questions (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    question_text TEXT NOT NULL,
    instruction TEXT NULL,
    question_image VARCHAR(255) NULL,
    question_type ENUM('multiple_choice', 'true_false', 'matching', 'essay', 'blank') NOT NULL,
    topic_id BIGINT NULL,
    exam_id BIGINT NULL,
    order_number INT NULL,
    answer TEXT NULL,
    explanation TEXT NULL,
    points INT DEFAULT 1,
    created_by BIGINT NOT NULL,
    approved BOOLEAN DEFAULT FALSE,
    related_questions JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (topic_id) REFERENCES topics(id) ON DELETE SET NULL,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);
```

**Relationships:**
- `questions` belongsTo `topic` (topic_id)
- `questions` belongsTo `exam` (exam_id)
- `questions` belongsTo `user` (created_by)
- `questions` hasMany `question_options`
- `questions` hasMany `student_answers`
- `questions` hasMany `question_images`
- `questions` hasMany `essay_answers`
- `questions` hasMany `blank_answers`
- `questions` hasMany `matching_pairs`

---

### 7. Question Options Table
```sql
CREATE TABLE question_options (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    question_id BIGINT NOT NULL,
    option_text VARCHAR(255) NOT NULL,
    is_correct BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);
```

**Relationships:**
- `question_options` belongsTo `question` (question_id)

---

### 8. Question Images Table
```sql
CREATE TABLE question_images (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    question_id BIGINT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    image_type VARCHAR(50) DEFAULT 'question',
    alt_text VARCHAR(255) NULL,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);
```

**Relationships:**
- `question_images` belongsTo `question` (question_id)

---

### 9. Exam Attempts Table
```sql
CREATE TABLE exam_attempts (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    exam_id BIGINT NOT NULL,
    start_time TIMESTAMP NULL,
    end_time TIMESTAMP NULL,
    status ENUM('started', 'in_progress', 'completed', 'expired', 'abandoned') DEFAULT 'started',
    total_questions INT DEFAULT 0,
    correct_answers INT DEFAULT 0,
    wrong_answers INT DEFAULT 0,
    skipped_answers INT DEFAULT 0,
    score DECIMAL(5,2) DEFAULT 0.00,
    time_taken INT DEFAULT 0,
    extra_time INT DEFAULT 0,
    session_id VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE
);
```

**Relationships:**
- `exam_attempts` belongsTo `user` (user_id)
- `exam_attempts` belongsTo `exam` (exam_id)
- `exam_attempts` hasMany `student_answers`

---

### 10. Student Answers Table
```sql
CREATE TABLE student_answers (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    exam_attempt_id BIGINT NOT NULL,
    question_id BIGINT NOT NULL,
    selected_option_id BIGINT NULL,
    answer_text TEXT NULL,
    is_correct BOOLEAN DEFAULT FALSE,
    time_taken INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (exam_attempt_id) REFERENCES exam_attempts(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);
```

**Relationships:**
- `student_answers` belongsTo `user` (user_id)
- `student_answers` belongsTo `exam_attempt` (exam_attempt_id)
- `student_answers` belongsTo `question` (question_id)
- `student_answers` belongsTo `question_option` (selected_option_id)

---

### 11. Leaderboard Table
```sql
CREATE TABLE leaderboard (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    student_id BIGINT NOT NULL,
    exam_id BIGINT NULL,
    quiz_id BIGINT NULL,
    score DECIMAL(5,2) DEFAULT 0.00,
    rank INT NULL,
    time_taken INT NULL,
    leaderboard_type ENUM('daily', 'weekly', 'monthly', 'lifetime') DEFAULT 'lifetime',
    mode VARCHAR(50) NULL,
    accuracy_rate DECIMAL(5,2) NULL,
    correct_answers INT DEFAULT 0,
    wrong_answers INT DEFAULT 0,
    skipped_answers INT DEFAULT 0,
    total_questions INT DEFAULT 0,
    period_start DATE NULL,
    period_end DATE NULL,
    participation_count INT DEFAULT 1,
    average_score DECIMAL(5,2) NULL,
    total_points INT NULL,
    points_earned INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES exams(id) ON DELETE CASCADE
);
```

**Relationships:**
- `leaderboard` belongsTo `student` (student_id)
- `leaderboard` belongsTo `exam` (exam_id)
- `leaderboard` belongsTo `quiz` (quiz_id)

---

### 12. Daily Quizzes Table
```sql
CREATE TABLE daily_quizzes (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    category_id BIGINT NULL,
    topic_id BIGINT NULL,
    quiz_date DATE NOT NULL,
    number_of_questions INT DEFAULT 0,
    total_time INT NULL,
    source_type ENUM('manual', 'topic', 'exam') DEFAULT 'manual',
    source_id BIGINT NULL,
    is_published BOOLEAN DEFAULT FALSE,
    send_telegram BOOLEAN DEFAULT FALSE,
    telegram_sent_at TIMESTAMP NULL,
    created_by BIGINT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (category_id) REFERENCES exam_categories(id) ON DELETE CASCADE,
    FOREIGN KEY (topic_id) REFERENCES topics(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);
```

**Relationships:**
- `daily_quizzes` belongsTo `exam_category` (category_id)
- `daily_quizzes` belongsTo `topic` (topic_id)
- `daily_quizzes` belongsTo `user` (created_by)
- `daily_quizzes` hasMany `daily_quiz_questions`
- `daily_quizzes` hasMany `daily_quiz_answers`

---

### 13. Daily Quiz Questions Table
```sql
CREATE TABLE daily_quiz_questions (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    daily_quiz_id BIGINT NOT NULL,
    question_id BIGINT NOT NULL,
    order_number INT DEFAULT 0,
    points INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (daily_quiz_id) REFERENCES daily_quizzes(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);
```

**Relationships:**
- `daily_quiz_questions` belongsTo `daily_quiz` (daily_quiz_id)
- `daily_quiz_questions` belongsTo `question` (question_id)

---

### 14. Daily Quiz Answers Table
```sql
CREATE TABLE daily_quiz_answers (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    daily_quiz_id BIGINT NOT NULL,
    question_id BIGINT NOT NULL,
    selected_option_id BIGINT NULL,
    answer_text TEXT NULL,
    is_correct BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (daily_quiz_id) REFERENCES daily_quizzes(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
    FOREIGN KEY (selected_option_id) REFERENCES question_options(id) ON DELETE CASCADE
);
```

**Relationships:**
- `daily_quiz_answers` belongsTo `daily_quiz` (daily_quiz_id)
- `daily_quiz_answers` belongsTo `question` (question_id)
- `daily_quiz_answers` belongsTo `question_option` (selected_option_id)

---

### 15. Essay Answers Table
```sql
CREATE TABLE essay_answers (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    question_id BIGINT NOT NULL,
    answer_text TEXT NOT NULL,
    word_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);
```

**Relationships:**
- `essay_answers` belongsTo `question` (question_id)

---

### 16. Blank Answers Table
```sql
CREATE TABLE blank_answers (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    question_id BIGINT NOT NULL,
    answer_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);
```

**Relationships:**
- `blank_answers` belongsTo `question` (question_id)

---

### 17. Matching Pairs Table
```sql
CREATE TABLE matching_pairs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    question_id BIGINT NOT NULL,
    left_text VARCHAR(255) NOT NULL,
    right_text VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);
```

**Relationships:**
- `matching_pairs` belongsTo `question` (question_id)

---

### 18. Student Activity Logs Table
```sql
CREATE TABLE student_activity_logs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    student_id BIGINT NOT NULL,
    activity_type VARCHAR(100) NOT NULL,
    description TEXT NULL,
    reference_id BIGINT NULL,
    metadata JSON NULL,
    user_agent TEXT NULL,
    ip_address VARCHAR(45) NULL,
    session_id VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);
```

**Relationships:**
- `student_activity_logs` belongsTo `student` (student_id)

---

## Relationship Diagram

```
Users (1) ←→ (many) Exam Attempts
Users (1) ←→ (many) Questions (created_by)
Users (1) ←→ (many) Exams (created_by)
Users (1) ←→ (many) Leaderboard

Exam Categories (1) ←→ (many) Exams
Exam Categories (1) ←→ (many) Daily Quizzes

Topics (1) ←→ (many) Questions
Topics (1) ←→ (many) Daily Quizzes

Exams (1) ←→ (many) Exam Questions (through exam_questions)
Exams (1) ←→ (many) Exam Attempts

Questions (1) ←→ (many) Question Options
Questions (1) ←→ (many) Student Answers
Questions (1) ←→ (many) Question Images
Questions (1) ←→ (many) Essay Answers
Questions (1) ←→ (many) Blank Answers
Questions (1) ←→ (many) Matching Pairs

Daily Quizzes (1) ←→ (many) Daily Quiz Questions
Daily Quizzes (1) ←→ (many) Daily Quiz Answers

Leaderboard (1) ←→ (many) Users (student_id)
Leaderboard (1) ←→ (many) Exams (exam_id)
```

## Key Features

### Quiz System Integration
- **Time-limited quizzes**: Daily, Weekly, Monthly quizzes with countdown timers
- **One-attempt restriction**: Users can only attempt time-limited quizzes once
- **Leaderboard integration**: Automatic submission to leaderboard for quiz results
- **Related questions**: Questions can reference other questions for learning paths

### Content Management
- **Topic-based organization**: Questions organized by topics
- **Flexible question types**: Multiple choice, true/false, matching, essay, blank
- **Media support**: Question images and attachments
- **Version control**: Soft deletes for data recovery

### Security & Performance
- **User authentication**: JWT-based authentication system
- **Role-based access**: Student, Teacher, Admin, Encoder roles
- **Activity logging**: Comprehensive tracking of user actions
- **Rate limiting**: Protection against brute force attacks

This schema provides a robust foundation for the educational quiz and examination system with proper relationships, data integrity, and scalability.
