# Exam and Question Database Tables Documentation

This document provides a comprehensive overview of all database tables related to Exams and Questions in the Ofijan Backend application.

---

## Table of Contents

1. [Primary Tables](#primary-tables)
2. [Related Tables](#related-tables)
3. [Table Relationships](#table-relationships)
4. [Seeding Order](#seeding-order)
5. [Entity Relationship Diagram](#entity-relationship-diagram)

---

## Primary Tables

### 1. Questions Table

The `questions` table stores all quiz/exam questions.

```sql
CREATE TABLE questions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question_text TEXT NOT NULL,
    question_image VARCHAR(255) NULL,
    question_type ENUM('multiple_choice', 'true_false', 'matching', 'essay') NOT NULL,
    topic_id BIGINT UNSIGNED NOT NULL,
    created_by BIGINT UNSIGNED NOT NULL,
    approved TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (topic_id) REFERENCES topics(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);
```

| Column | Type | Nullable | Default | Description |
|--------|------|----------|---------|-------------|
| id | bigint | No | AUTO_INCREMENT | Primary key |
| question_text | text | No | - | The question content |
| question_image | varchar(255) | Yes | NULL | URL to question image |
| question_type | enum | No | - | Type: multiple_choice, true_false, matching, essay |
| topic_id | bigint | No | - | Foreign key to topics table |
| created_by | bigint | No | - | Foreign key to users table (creator) |
| approved | boolean | No | false | Whether question is approved |
| created_at | timestamp | Yes | NULL | Creation timestamp |
| updated_at | timestamp | Yes | NULL | Update timestamp |

**Relationships:**
- Many-to-One with `topics` (via topic_id)
- Many-to-One with `users` (via created_by)
- One-to-Many with `question_options`
- One-to-Many with `question_images`
- One-to-Many with `question_statistics`
- Many-to-Many with `exams` (via exam_questions pivot table)
- One-to-Many with `daily_quiz_questions`

---

### 2. Exams Table

The `exams` table stores exam/quiz configurations.

```sql
CREATE TABLE exams (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    exam_title VARCHAR(255) NOT NULL,
    category_id BIGINT UNSIGNED NOT NULL,
    exam_type ENUM('normal', 'gaming') NOT NULL,
    total_time INT NOT NULL,
    points_per_question INT NULL,
    created_by BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (category_id) REFERENCES exam_categories(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);
```

| Column | Type | Nullable | Default | Description |
|--------|------|----------|---------|-------------|
| id | bigint | No | AUTO_INCREMENT | Primary key |
| exam_title | varchar(255) | No | - | Exam title |
| category_id | bigint | No | - | Foreign key to exam_categories |
| exam_type | enum | No | - | Type: normal, gaming |
| total_time | int | No | - | Total time in seconds |
| points_per_question | int | Yes | NULL | Points per question |
| created_by | bigint | No | - | Foreign key to users (creator) |
| created_at | timestamp | Yes | NULL | Creation timestamp |
| updated_at | timestamp | Yes | NULL | Update timestamp |

**Relationships:**
- Many-to-One with `exam_categories` (via category_id)
- Many-to-One with `users` (via created_by)
- One-to-Many with `exam_questions`
- One-to-Many with `exam_attempts`

---

### 3. Question Options Table

The `question_options` table stores answer options for multiple choice questions.

```sql
CREATE TABLE question_options (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question_id BIGINT UNSIGNED NOT NULL,
    option_text TEXT NOT NULL,
    is_correct TINYINT(1) DEFAULT 0,
    
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);
```

| Column | Type | Nullable | Default | Description |
|--------|------|----------|---------|-------------|
| id | bigint | No | AUTO_INCREMENT | Primary key |
| question_id | bigint | No | - | Foreign key to questions |
| option_text | text | No | - | The option content |
| is_correct | boolean | No | false | Whether this is the correct answer |

**Relationships:**
- Many-to-One with `questions` (via question_id)

---

### 4. Exam Questions Table (Pivot)

The `exam_questions` is a pivot table linking exams to questions.

```sql
CREATE TABLE exam_questions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    exam_id BIGINT UNSIGNED NOT NULL,
    question_id BIGINT UNSIGNED NOT NULL,
    order_number INT NULL,
    
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);
```

| Column | Type | Nullable | Default | Description |
|--------|------|----------|---------|-------------|
| id | bigint | No | AUTO_INCREMENT | Primary key |
| exam_id | bigint | No | - | Foreign key to exams |
| question_id | bigint | No | - | Foreign key to questions |
| order_number | int | Yes | NULL | Display order in exam |

**Relationships:**
- Many-to-One with `exams` (via exam_id)
- Many-to-One with `questions` (via question_id)

---

## Related Tables

### 5. Exam Categories Table

The `exam_categories` table groups exams by category.

```sql
CREATE TABLE exam_categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

| Column | Type | Nullable | Default | Description |
|--------|------|----------|---------|-------------|
| id | bigint | No | AUTO_INCREMENT | Primary key |
| name | varchar(255) | No | - | Category name |
| description | text | Yes | NULL | Category description |
| created_at | timestamp | Yes | NULL | Creation timestamp |
| updated_at | timestamp | Yes | NULL | Update timestamp |

**Relationships:**
- One-to-Many with `exams`
- One-to-Many with `topics`

---

### 6. Topics Table

The `topics` table defines subjects/tags for questions.

```sql
CREATE TABLE topics (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (category_id) REFERENCES exam_categories(id) ON DELETE CASCADE
);
```

| Column | Type | Nullable | Default | Description |
|--------|------|----------|---------|-------------|
| id | bigint | No | AUTO_INCREMENT | Primary key |
| name | varchar(255) | No | - | Topic name |
| category_id | bigint | No | - | Foreign key to exam_categories |
| created_at | timestamp | Yes | NULL | Creation timestamp |
| updated_at | timestamp | Yes | NULL | Update timestamp |

**Relationships:**
- Many-to-One with `exam_categories` (via category_id)
- One-to-Many with `questions`

---

### 7. Exam Attempts Table

The `exam_attempts` table tracks student exam attempts.

```sql
CREATE TABLE exam_attempts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id BIGINT UNSIGNED NULL,
    exam_id BIGINT UNSIGNED NOT NULL,
    mode ENUM('study', 'test', 'gaming') NOT NULL,
    score DECIMAL(8,2) NULL,
    start_time TIMESTAMP NULL,
    end_time TIMESTAMP NULL,
    
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE
);
```

| Column | Type | Nullable | Default | Description |
|--------|------|----------|---------|-------------|
| id | bigint | No | AUTO_INCREMENT | Primary key |
| student_id | bigint | Yes | NULL | Foreign key to users (student) |
| exam_id | bigint | No | - | Foreign key to exams |
| mode | enum | No | - | Attempt mode: study, test, gaming |
| score | decimal(8,2) | Yes | NULL | Achieved score |
| start_time | timestamp | Yes | NULL | When attempt started |
| end_time | timestamp | Yes | NULL | When attempt ended |

**Relationships:**
- Many-to-One with `users` (via student_id)
- Many-to-One with `exams` (via exam_id)
- One-to-Many with `student_answers`

---

### 8. Daily Quiz Questions Table

The `daily_quiz_questions` table links daily quizzes to questions.

```sql
CREATE TABLE daily_quiz_questions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    quiz_id BIGINT UNSIGNED NOT NULL,
    question_id BIGINT UNSIGNED NOT NULL,
    
    FOREIGN KEY (quiz_id) REFERENCES daily_quizzes(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);
```

| Column | Type | Nullable | Default | Description |
|--------|------|----------|---------|-------------|
| id | bigint | No | AUTO_INCREMENT | Primary key |
| quiz_id | bigint | No | - | Foreign key to daily_quizzes |
| question_id | bigint | No | - | Foreign key to questions |

**Relationships:**
- Many-to-One with `daily_quizzes` (via quiz_id)
- Many-to-One with `questions` (via question_id)

---

### 9. Question Images Table

The `question_images` table stores additional images for questions.

```sql
CREATE TABLE question_images (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question_id BIGINT UNSIGNED NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);
```

| Column | Type | Nullable | Default | Description |
|--------|------|----------|---------|-------------|
| id | bigint | No | AUTO_INCREMENT | Primary key |
| question_id | bigint | No | - | Foreign key to questions |
| image_url | varchar(255) | No | - | URL to image |
| created_at | timestamp | Yes | NULL | Creation timestamp |

**Relationships:**
- Many-to-One with `questions` (via question_id)

---

### 10. Question Statistics Table

The `question_statistics` table tracks question performance metrics.

```sql
CREATE TABLE question_statistics (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question_id BIGINT UNSIGNED NOT NULL,
    total_attempts INT DEFAULT 0,
    correct_attempts INT DEFAULT 0,
    average_time DECIMAL(10,2) DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);
```

| Column | Type | Nullable | Default | Description |
|--------|------|----------|---------|-------------|
| id | bigint | No | AUTO_INCREMENT | Primary key |
| question_id | bigint | No | - | Foreign key to questions |
| total_attempts | int | No | 0 | Total times answered |
| correct_attempts | int | No | 0 | Times answered correctly |
| average_time | decimal(10,2) | No | 0 | Average time to answer |
| created_at | timestamp | Yes | NULL | Creation timestamp |
| updated_at | timestamp | Yes | NULL | Update timestamp |

**Relationships:**
- One-to-One with `questions` (via question_id)

---

## Table Relationships

### Summary of All Relationships

| Parent Table | Child Table | Relationship Type | Foreign Key |
|--------------|------------|------------------|-------------|
| exam_categories | exams | One-to-Many | category_id |
| exam_categories | topics | One-to-Many | category_id |
| topics | questions | One-to-Many | topic_id |
| users | questions | One-to-Many | created_by |
| questions | question_options | One-to-Many | question_id |
| questions | question_images | One-to-Many | question_id |
| questions | question_statistics | One-to-One | question_id |
| questions | exam_questions | Many-to-Many | question_id |
| questions | daily_quiz_questions | One-to-Many | question_id |
| exams | exam_questions | One-to-Many | exam_id |
| exams | exam_attempts | One-to-Many | exam_id |
| users | exams | One-to-Many | created_by |
| users | exam_attempts | One-to-Many | student_id |
| daily_quizzes | daily_quiz_questions | One-to-Many | quiz_id |

---

### Relationship Details

#### 1. exam_categories → topics (One-to-Many)
```
exam_categories (1) ──────► (N) topics
```
- One category can have many topics
- Each topic belongs to exactly one category

#### 2. exam_categories → exams (One-to-Many)
```
exam_categories (1) ──────► (N) exams
```
- One category can have many exams
- Each exam belongs to exactly one category

#### 3. topics → questions (One-to-Many)
```
topics (1) ──────► (N) questions
```
- One topic can have many questions
- Each question belongs to exactly one topic

#### 4. users → questions (One-to-Many)
```
users (1) ──────► (N) questions
```
- One user (creator/encoder) can create many questions
- Each question is created by exactly one user

#### 5. questions → question_options (One-to-Many)
```
questions (1) ──────► (N) question_options
```
- One question can have many answer options
- Each option belongs to exactly one question

#### 6. questions → exam_questions (Many-to-Many via Pivot)
```
questions (N) ◄─────► (1) exam_questions (1) ◄─────► (N) exams
```
- One question can appear in many exams
- One exam can have many questions

#### 7. exams → exam_attempts (One-to-Many)
```
exams (1) ──────► (N) exam_attempts
```
- One exam can have many attempt records
- Each attempt belongs to exactly one exam

#### 8. users → exam_attempts (One-to-Many)
```
users (1) ──────► (N) exam_attempts
```
- One student can have many exam attempts
- Each attempt belongs to exactly one student

---

## Seeding Order

When creating seeders, follow this order to maintain referential integrity:

1. **`exam_categories`** - Top-level categories (no dependencies)
2. **`topics`** - Requires exam_categories
3. **`users`** - Required for created_by references
4. **`questions`** - Requires topics and users
5. **`question_options`** - Requires questions
6. **`question_images`** - Requires questions (optional)
7. **`question_statistics`** - Requires questions (optional)
8. **`exams`** - Requires exam_categories and users
9. **`exam_questions`** - Requires exams and questions
10. **`exam_attempts`** - Requires exams and users (optional)
11. **`daily_quizzes`** - (if applicable)
12. **`daily_quiz_questions`** - Requires daily_quizzes and questions

---

## Entity Relationship Diagram

```
┌─────────────────────────┐       ┌─────────────────────────┐
│    exam_categories      │       │         topics          │
├─────────────────────────┤       ├─────────────────────────┤
│ PK id                   │       │ PK id                   │
│     name                │       │     name                │
│     description         │       │ FK category_id ────────┼──┼──►
│     created_at          │       │     created_at         │  │
│     updated_at          │       │     updated_at         │  │
└───────────┬─────────────┘       └────────────┬────────────┘  │
            │ 1:N                               │              │
            │                                   │ 1:N          │
            ▼                                   ▼              │
┌─────────────────────────┐       ┌─────────────────────────┐
│         exams           │       │       questions         │
├─────────────────────────┤       ├─────────────────────────┤
│ PK id                   │       │ PK id                   │
│     exam_title          │       │     question_text       │
│ FK category_id ────────┼──────►│     question_image      │
│     exam_type           │       │     question_type       │
│     total_time          │       │ FK topic_id ────────────┼──┘
│ FK created_by ─────────┼──────►│ FK created_by ──────────┼──►
│     created_at         │       │     approved            │
│     updated_at         │       │     created_at          │
└───────────┬─────────────┘       │     updated_at          │
            │                     └────────────┬────────────┘
            │ 1:N                              │ 1:N
            │                                   │
            ▼                                   ▼
┌─────────────────────────┐       ┌─────────────────────────┐
│     exam_questions      │       │    question_options    │
├─────────────────────────┤       ├─────────────────────────┤
│ PK id                   │       │ PK id                   │
│ FK exam_id ────────────┼──────►│ FK question_id ────────┼───►
│ FK question_id ────────┼──────►│     option_text         │
│     order_number       │       │     is_correct          │
└─────────────────────────┘       └─────────────────────────┘


┌─────────────────────────┐       ┌─────────────────────────┐
│     exam_attempts      │       │    question_images      │
├─────────────────────────┤       ├─────────────────────────┤
│ PK id                   │       │ PK id                   │
│ FK student_id ─────────┼──►    │ FK question_id ────────┼───►
│ FK exam_id ────────────┼───►   │     image_url           │
│     mode               │       │     created_at          │
│     score              │       └─────────────────────────┘
│     start_time         │
│     end_time          │
└───────────┬────────────┘
            │
            ▼
┌─────────────────────────┐
│     question_statistics│
├─────────────────────────┤
│ PK id                   │
│ FK question_id ────────┼───► (One-to-One)
│     total_attempts     │
│     correct_attempts   │
│     average_time       │
│     created_at         │
│     updated_at         │
└─────────────────────────┘


┌─────────────────────────┐       ┌─────────────────────────┐
│      daily_quizzes     │       │  daily_quiz_questions  │
├─────────────────────────┤       ├─────────────────────────┤
│ PK id                   │       │ PK id                   │
│     quiz_title          │       │ FK quiz_id ────────────┼───►
│     scheduled_date     │       │ FK question_id ───────┼───►
│     is_active          │       └─────────────────────────┘
│     created_at         │
└─────────────────────────┘


┌─────────────────────────┐
│         users          │
├─────────────────────────┤
│ PK id                   │
│     name                │
│     email               │
│     password            │
│     role                │
│     telegram_username   │
│     profile_image       │
└─────────────────────────┘
         ▲
         │ 1:N (created_by)
         │
    ┌────┴────┐
    │         │
    ▼         ▼
┌───────┐ ┌────────┐
│questions│ │ exams │
└───────┘ └────────┘
```

---

## Question Types

| Type | Description | Requires Options |
|------|-------------|------------------|
| multiple_choice | Standard MCQ with multiple options | Yes (min 2) |
| true_false | Binary true/false question | No (2 implicit options) |
| matching | Match items to their pairs | Yes (even number of options) |
| essay | Open-ended text answer | No |

---

## Exam Types

| Type | Description |
|------|-------------|
| normal | Standard exam mode |
| gaming | Gamified exam with points/badges |

---

## Exam Attempt Modes

| Mode | Description |
|------|-------------|
| study | Practice mode with hints enabled |
| test | Official exam mode, graded |
| gaming | Gamified attempt with achievements |

---

*Generated for Ofijan Backend - Laravel Application*
