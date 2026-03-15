# Ofijan CMS API Documentation

**Production Base URL:** `https://ofijan.barakaagroplc.com/api`

---

## Table of Contents

1. [Database Tables & Columns](#database-tables--columns)
2. [Admin CMS API](#admin-cms-api)
3. [Data Encoder CMS API](#data-encoder-cms-api)
4. [Authentication](#authentication)

---

# PART 1: DATABASE TABLES & COLUMNS

This section shows all database tables with their columns and data types for frontend development.

---

## 1. Users Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| name | VARCHAR(255) | User's full name | Yes |
| email | VARCHAR(255) | Unique email | Yes |
| password | VARCHAR(255) | Hashed password | Yes |
| role | ENUM | student, encoder, admin | Yes |
| telegram_username | VARCHAR(255) | Telegram username | No |
| telegram_chat_id | VARCHAR(255) | Telegram chat ID | No |
| is_premium | BOOLEAN | Premium status | No |
| premium_expires_at | DATETIME | Premium expiration | No |
| google_id | VARCHAR(255) | Google OAuth ID | No |
| avatar | VARCHAR(255) | Profile image URL | No |
| email_verified | BOOLEAN | Email verified | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 2. Exam Categories Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| category_name | VARCHAR(255) | Category name | Yes |
| description | TEXT | Category description | No |
| icon | VARCHAR(255) | Category icon | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 3. Topics Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| topic_name | VARCHAR(255) | Topic name | Yes |
| difficulty | ENUM | beginner, intermediate, advanced | No |
| is_active | BOOLEAN | Active status | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 4. Questions Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| question_text | TEXT | Question content | Yes |
| question_type | ENUM | multiple_choice, essay, blank, matching | Yes |
| topic_id | INTEGER | Foreign key to topics | Yes |
| created_by | INTEGER | Foreign key to users | Yes |
| approved | BOOLEAN | Approval status | No |
| explanation | TEXT | Answer explanation | No |
| answer | TEXT | Correct answer | No |
| points | INTEGER | Points for question | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 5. Question Options Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| question_id | INTEGER | Foreign key to questions | Yes |
| option_text | TEXT | Option content | Yes |
| is_correct | BOOLEAN | Correct answer flag | No |
| order | INTEGER | Display order | No |
| image_url | VARCHAR(255) | Option image | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 6. Exams Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| exam_title | VARCHAR(255) | Exam title | Yes |
| exam_type | ENUM | test, practice, gaming | Yes |
| category_id | INTEGER | Foreign key to exam_categories | Yes |
| total_time | INTEGER | Time in minutes | No |
| points_per_question | DECIMAL | Points per question | No |
| created_by | INTEGER | Foreign key to users | Yes |
| is_active | BOOLEAN | Active status | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 7. Exam Questions Table (Junction)

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| exam_id | INTEGER | Foreign key to exams | Yes |
| question_id | INTEGER | Foreign key to questions | Yes |
| order | INTEGER | Question order | No |
| points | INTEGER | Points for this question | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 8. Exam Attempts Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| exam_id | INTEGER | Foreign key to exams | Yes |
| student_id | INTEGER | Foreign key to users | Yes |
| started_at | DATETIME | Start timestamp | Auto |
| submitted_at | DATETIME | Submit timestamp | No |
| score | DECIMAL | Final score | No |
| total_points | DECIMAL | Total possible points | No |
| status | ENUM | ongoing, completed, abandoned | No |
| mode | ENUM | study, test, gaming | No |
| session_id | VARCHAR(255) | Session identifier | No |
| extra_time | INTEGER | Extra time granted | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 9. Student Answers Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| exam_attempt_id | INTEGER | Foreign key to exam_attempts | Yes |
| question_id | INTEGER | Foreign key to questions | Yes |
| selected_option_id | INTEGER | Foreign key to question_options | No |
| answer_text | TEXT | Essay/blank answer | No |
| is_correct | BOOLEAN | Correct flag | No |
| points_earned | DECIMAL | Points earned | No |
| time_taken | INTEGER | Time in seconds | No |
| confidence | ENUM | high, medium, low | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 10. Daily Quizzes Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| title | VARCHAR(255) | Quiz title | Yes |
| description | TEXT | Quiz description | No |
| quiz_date | DATE | Quiz date | Yes |
| category_id | INTEGER | Foreign key to exam_categories | No |
| topic_id | INTEGER | Foreign key to topics | No |
| total_time | INTEGER | Time in minutes | No |
| status | ENUM | draft, published | No |
| created_by | INTEGER | Foreign key to users | Yes |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 11. Daily Quiz Questions Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| daily_quiz_id | INTEGER | Foreign key to daily_quizzes | Yes |
| question_id | INTEGER | Foreign key to questions | Yes |
| order | INTEGER | Question order | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 12. Daily Quiz Answers Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| daily_quiz_id | INTEGER | Foreign key to daily_quizzes | Yes |
| daily_quiz_question_id | INTEGER | Foreign key to daily_quiz_questions | Yes |
| student_id | INTEGER | Foreign key to users | Yes |
| selected_option_id | INTEGER | Foreign key to question_options | No |
| answer_text | TEXT | Essay answer | No |
| is_correct | BOOLEAN | Correct flag | No |
| points_earned | DECIMAL | Points earned | No |
| answered_at | DATETIME | Answer timestamp | Auto |

---

## 13. Scholarship Types Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| type_name | VARCHAR(255) | Type name | Yes |
| description | TEXT | Type description | No |
| is_active | BOOLEAN | Active status | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 14. Scholarships Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| scholarship_name | VARCHAR(255) | Scholarship name | Yes |
| scholarship_type_id | INTEGER | Foreign key to scholarship_types | Yes |
| description | TEXT | Description | No |
| eligibility | TEXT | Eligibility criteria | No |
| amount | DECIMAL | Scholarship amount | No |
| deadline | DATE | Application deadline | No |
| requirements | TEXT | Requirements | No |
| education_level | VARCHAR(255) | Required education level | No |
| is_active | BOOLEAN | Active status | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 15. Student Scholarship Preferences Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| student_id | INTEGER | Foreign key to users | Yes |
| scholarship_type_id | INTEGER | Foreign key to scholarship_types | No |
| education_level | VARCHAR(255) | Preferred education level | No |
| preferred_amount | DECIMAL | Preferred scholarship amount | No |
| deadline_preference | VARCHAR(255) | Deadline preference | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 16. Student Exam Preferences Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| student_id | INTEGER | Foreign key to users | Yes |
| category_id | INTEGER | Foreign key to exam_categories | No |
| topic_id | INTEGER | Foreign key to topics | No |
| difficulty | ENUM | Preferred difficulty | No |
| exam_type | ENUM | Preferred exam type | No |
| question_amount | INTEGER | Preferred question count | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 17. Student Activity Logs Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| student_id | INTEGER | Foreign key to users | Yes |
| activity_type | VARCHAR(255) | Type of activity | Yes |
| description | TEXT | Activity description | No |
| metadata | JSON | Additional data | No |
| session_id | VARCHAR(255) | Session identifier | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 18. Leaderboards Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| student_id | INTEGER | Foreign key to users | Yes |
| exam_id | INTEGER | Foreign key to exams | No |
| score | DECIMAL | Leaderboard score | Yes |
| rank | INTEGER | Current rank | No |
| time_taken | INTEGER | Time in seconds | No |
| date | DATE | Activity date | Yes |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 19. Telegram Campaigns Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| campaign_name | VARCHAR(255) | Campaign name | Yes |
| message | TEXT | Telegram message | Yes |
| campaign_type | ENUM | exam, scholarship, quiz, announcement | No |
| target_audience | VARCHAR(255) | Target audience | No |
| status | ENUM | draft, scheduled, sent, cancelled | No |
| scheduled_at | DATETIME | Schedule timestamp | No |
| sent_at | DATETIME | Sent timestamp | No |
| creator_id | INTEGER | Foreign key to users | Yes |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 20. Telegram Scholarship Notifications Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| scholarship_id | INTEGER | Foreign key to scholarships | Yes |
| scholarship_type_id | INTEGER | Foreign key to scholarship_types | No |
| message | TEXT | Notification message | Yes |
| notification_type | ENUM | new, deadline, update | No |
| priority | ENUM | high, medium, low | No |
| status | ENUM | draft, scheduled, sent, failed | No |
| scheduled_at | DATETIME | Schedule timestamp | No |
| sent_at | DATETIME | Sent timestamp | No |
| sender_id | INTEGER | Foreign key to users | Yes |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 21. Ads Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| title | VARCHAR(255) | Ad title | Yes |
| description | TEXT | Ad description | No |
| image_url | VARCHAR(255) | Ad image URL | No |
| link_url | VARCHAR(255) | Target URL | No |
| is_active | BOOLEAN | Active status | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 22. Feedback Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| user_id | INTEGER | Foreign key to users | Yes |
| exam_id | INTEGER | Foreign key to exams | No |
| question_id | INTEGER | Foreign key to questions | No |
| feedback_type | ENUM | bug, suggestion, complaint, compliment | Yes |
| message | TEXT | Feedback message | Yes |
| status | ENUM | pending, reviewed, resolved | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 23. Posts Table (Blog)

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| title | VARCHAR(255) | Post title | Yes |
| slug | VARCHAR(255) | URL slug | Yes |
| content | TEXT | Post content | Yes |
| excerpt | TEXT | Short description | No |
| featured_image | VARCHAR(255) | Featured image URL | No |
| status | ENUM | draft, published | No |
| seo_title | VARCHAR(255) | SEO title | No |
| seo_description | TEXT | SEO description | No |
| seo_keywords | VARCHAR(255) | SEO keywords | No |
| is_featured | BOOLEAN | Featured flag | No |
| published_at | DATETIME | Publish timestamp | No |
| author_id | INTEGER | Foreign key to users | Yes |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 24. Categories Table (Blog)

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| name | VARCHAR(255) | Category name | Yes |
| slug | VARCHAR(255) | URL slug | Yes |
| description | TEXT | Category description | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 25. Tags Table (Blog)

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| name | VARCHAR(255) | Tag name | Yes |
| slug | VARCHAR(255) | URL slug | Yes |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 26. Post Media Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| post_id | INTEGER | Foreign key to posts | Yes |
| media_type | ENUM | image, video, file | Yes |
| media_url | VARCHAR(255) | Media URL | Yes |
| caption | VARCHAR(255) | Media caption | No |
| order | INTEGER | Display order | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 27. Post Comments Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| post_id | INTEGER | Foreign key to posts | Yes |
| user_id | INTEGER | Foreign key to users | Yes |
| comment | TEXT | Comment content | Yes |
| parent_id | INTEGER | Parent comment ID (for replies) | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 28. Post Likes Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| post_id | INTEGER | Foreign key to posts | Yes |
| user_id | INTEGER | Foreign key to users | Yes |
| created_at | DATETIME | Creation timestamp | Auto |

---

## 29. Payment Settings Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| payment_type | VARCHAR(255) | Payment type identifier | Yes |
| display_name | VARCHAR(255) | Display name | Yes |
| description | TEXT | Payment description | No |
| amount | DECIMAL | Payment amount | Yes |
| currency | VARCHAR(10) | Currency code (ETB) | No |
| duration_days | INTEGER | Subscription days | No |
| is_active | BOOLEAN | Active status | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 30. Payments Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| reference | VARCHAR(255) | Payment reference | Yes |
| amount | DECIMAL | Payment amount | Yes |
| currency | VARCHAR(10) | Currency code | No |
| status | ENUM | pending, completed, failed | No |
| payment_type | VARCHAR(255) | Payment type | No |
| customer_id | INTEGER | Foreign key to users | Yes |
| transaction_id | VARCHAR(255) | External transaction ID | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 31. Feature Settings Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| feature_name | VARCHAR(255) | Feature identifier | Yes |
| display_name | VARCHAR(255) | Display name | Yes |
| description | TEXT | Feature description | No |
| is_active | BOOLEAN | Active status | No |
| is_premium | BOOLEAN | Premium requirement | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 32. Tutor Profiles Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| student_id | INTEGER | Foreign key to users | Yes |
| bio | TEXT | Tutor bio | No |
| expertise | TEXT | Areas of expertise | No |
| hourly_rate | DECIMAL | Hourly rate | No |
| availability | VARCHAR(255) | Availability schedule | No |
| is_verified | BOOLEAN | Verified status | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

## 33. Showcased Students Table

| Column | Type | Description | Required |
|--------|------|-------------|----------|
| id | INTEGER | Primary key | Auto |
| student_id | INTEGER | Foreign key to users | Yes |
| showcase_title | VARCHAR(255) | Showcase title | Yes |
| description | TEXT | Showcase description | No |
| image_url | VARCHAR(255) | Showcase image | No |
| is_active | BOOLEAN | Active status | No |
| created_at | DATETIME | Creation timestamp | Auto |
| updated_at | DATETIME | Update timestamp | Auto |

---

# PART 2: ADMIN CMS API

**Base URL:** `https://ofijan.barakaagroplc.com/api`

### Authentication Required: `role:admin`

---

## 1. User Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/users` | Get all users |
| POST | `/users` | Create user |
| GET | `/users/{id}` | Get user |
| PUT | `/users/{id}` | Update user |
| DELETE | `/users/{id}` | Delete user |

---

## 2. Dashboard

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/admin/dashboard` | Admin dashboard |
| GET | `/admin/stats` | System statistics |

---

## 3. Exam Categories

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/exam-categories` | All categories |
| POST | `/exam-categories` | Create |
| GET | `/exam-categories/{id}` | Get by ID |
| PUT | `/exam-categories/{id}` | Update |
| DELETE | `/exam-categories/{id}` | Delete |
| GET | `/exam-categories/statistics` | Statistics |
| GET | `/exam-categories/dashboard` | Dashboard |

---

## 4. Topics

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/topics` | All topics |
| POST | `/topics` | Create |
| GET | `/topics/{id}` | Get by ID |
| PUT | `/topics/{id}` | Update |
| DELETE | `/topics/{id}` | Delete |
| POST | `/topics/{id}/activate` | Activate |
| POST | `/topics/{id}/deactivate` | Deactivate |
| GET | `/topics/active` | Active topics |
| GET | `/topics/category/{categoryId}` | By category |
| GET | `/topics/difficulty/{difficulty}` | By difficulty |

---

## 5. Questions

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/questions` | All questions |
| POST | `/questions` | Create |
| GET | `/questions/{id}` | Get by ID |
| PUT | `/questions/{id}` | Update |
| DELETE | `/questions/{id}` | Delete |
| POST | `/questions/{id}/approve` | Approve |
| POST | `/questions/{id}/reject` | Reject |
| POST | `/questions/bulk-approve` | Bulk approve |
| POST | `/questions/bulk-reject` | Bulk reject |
| GET | `/questions/topic/{topicId}` | By topic |
| GET | `/questions/approved` | Approved |
| GET | `/questions/pending` | Pending |
| GET | `/questions/creator/{creatorId}` | By creator |
| GET | `/questions/search` | Search |
| GET | `/questions/statistics` | Statistics |

---

## 6. Question Options

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/question-options` | All options |
| POST | `/question-options` | Create |
| GET | `/question-options/{id}` | Get by ID |
| PUT | `/question-options/{id}` | Update |
| DELETE | `/question-options/{id}` | Delete |
| GET | `/question-options/question/{questionId}` | By question |
| GET | `/question-options/correct/{questionId}` | Correct options |
| POST | `/question-options/set-correct` | Set correct |
| POST | `/question-options/bulk-create` | Bulk create |
| POST | `/question-options/bulk-delete` | Bulk delete |

---

## 7. Exams

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/exams` | All exams |
| POST | `/exams` | Create |
| GET | `/exams/{id}` | Get by ID |
| PUT | `/exams/{id}` | Update |
| DELETE | `/exams/{id}` | Delete |
| GET | `/exams/category/{categoryId}` | By category |
| GET | `/exams/type/{type}` | By type |
| GET | `/exams/statistics` | Statistics |
| GET | `/exams/dashboard` | Dashboard |
| GET | `/exams/available` | Available exams |
| GET | `/exams/{id}/questions` | With questions |
| GET | `/exams/{id}/statistics` | Performance stats |

---

## 8. Exam Questions

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/exam-questions` | All exam questions |
| POST | `/exam-questions` | Create |
| GET | `/exam-questions/{id}` | Get by ID |
| PUT | `/exam-questions/{id}` | Update |
| DELETE | `/exam-questions/{id}` | Delete |

---

## 9. Exam Attempts

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/exam-attempts` | All attempts |
| POST | `/exam-attempts/start` | Start exam |
| POST | `/exam-attempts/{id}/submit` | Submit |
| POST | `/exam-attempts/{id}/abandon` | Abandon |
| GET | `/exam-attempts/{id}/result` | Result |
| GET | `/exam-attempts/student/{studentId}` | By student |
| GET | `/exam-attempts/exam/{examId}` | By exam |
| GET | `/exam-attempts/ongoing` | Ongoing |
| GET | `/exam-attempts/statistics/{examId}` | Statistics |
| GET | `/exam-attempts/performance/{studentId}` | Student performance |

---

## 10. Daily Quizzes

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/daily-quizzes` | All quizzes |
| POST | `/daily-quizzes` | Create |
| GET | `/daily-quizzes/{id}` | Get by ID |
| PUT | `/daily-quizzes/{id}` | Update |
| DELETE | `/daily-quizzes/{id}` | Delete |
| GET | `/daily-quizzes/today` | Today's quizzes |
| GET | `/daily-quizzes/statistics` | Statistics |
| POST | `/daily-quizzes/{id}/publish` | Publish |
| POST | `/daily-quizzes/{id}/send-telegram` | Send via Telegram |
| GET | `/daily-quizzes/{id}/leaderboard` | Leaderboard |

---

## 11. Daily Quiz Questions

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/daily-quiz-questions` | All quiz questions |
| POST | `/daily-quiz-questions` | Create |
| GET | `/daily-quiz-questions/{id}` | Get by ID |
| PUT | `/daily-quiz-questions/{id}` | Update |
| DELETE | `/daily-quiz-questions/{id}` | Delete |

---

## 12. Scholarship Types

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/scholarship-types` | All types |
| POST | `/scholarship-types` | Create |
| GET | `/scholarship-types/{id}` | Get by ID |
| PUT | `/scholarship-types/{id}` | Update |
| DELETE | `/scholarship-types/{id}` | Delete |
| PUT | `/scholarship-types/{id}/activate` | Activate |
| PUT | `/scholarship-types/{id}/deactivate` | Deactivate |
| GET | `/scholarship-types/active` | Active types |
| GET | `/scholarship-types/statistics` | Statistics |

---

## 13. Scholarships

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/scholarships` | All scholarships |
| POST | `/scholarships` | Create |
| GET | `/scholarships/{id}` | Get by ID |
| PUT | `/scholarships/{id}` | Update |
| DELETE | `/scholarships/{id}` | Delete |
| PUT | `/scholarships/{id}/activate` | Activate |
| PUT | `/scholarships/{id}/deactivate` | Deactivate |

---

## 14. Telegram Campaigns

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/telegram-campaigns` | All campaigns |
| POST | `/telegram-campaigns` | Create |
| GET | `/telegram-campaigns/{id}` | Get by ID |
| PUT | `/telegram-campaigns/{id}` | Update |
| DELETE | `/telegram-campaigns/{id}` | Delete |
| POST | `/telegram-campaigns/{id}/send` | Send |
| POST | `/telegram-campaigns/{id}/schedule` | Schedule |
| POST | `/telegram-campaigns/{id}/cancel` | Cancel |
| GET | `/telegram-campaigns/active` | Active |
| GET | `/telegram-campaigns/scheduled` | Scheduled |
| GET | `/telegram-campaigns/sent` | Sent |
| GET | `/telegram-campaigns/statistics` | Statistics |

---

## 15. Telegram Notifications

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/telegram-scholarship-notifications` | All notifications |
| POST | `/telegram-scholarship-notifications` | Create |
| GET | `/telegram-scholarship-notifications/{id}` | Get by ID |
| PUT | `/telegram-scholarship-notifications/{id}` | Update |
| DELETE | `/telegram-scholarship-notifications/{id}` | Delete |
| POST | `/telegram-scholarship-notifications/{id}/send` | Send |
| POST | `/telegram-scholarship-notifications/{id}/schedule` | Schedule |
| POST | `/telegram-scholarship-notifications/{id}/resend` | Resend |

---

## 16. Ads

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/ads` | All ads |
| POST | `/ads` | Create |
| GET | `/ads/{id}` | Get by ID |
| PUT | `/ads/{id}` | Update |
| DELETE | `/ads/{id}` | Delete |

---

## 17. Leaderboard

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/leaderboard` | All entries |
| POST | `/leaderboard` | Create |
| GET | `/leaderboard/{id}` | Get by ID |
| PUT | `/leaderboard/{id}` | Update |
| DELETE | `/leaderboard/{id}` | Delete |
| GET | `/leaderboard/daily` | Daily |
| GET | `/leaderboard/weekly` | Weekly |
| GET | `/leaderboard/monthly` | Monthly |
| GET | `/leaderboard/all-time` | All-time |
| GET | `/leaderboard/top` | Top performers |

---

## 18. Feedback

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/feedback` | All feedback |
| GET | `/feedback/{id}` | Get by ID |
| PUT | `/feedback/{id}` | Update |
| DELETE | `/feedback/{id}` | Delete |
| PUT | `/feedback/{id}/status` | Update status |

---

## 19. Student Activity Logs

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/student-activity-logs` | All logs |
| POST | `/student-activity-logs` | Create |
| GET | `/student-activity-logs/{id}` | Get by ID |
| PUT | `/student-activity-logs/{id}` | Update |
| DELETE | `/student-activity-logs/{id}` | Delete |
| GET | `/student-activity-logs/student/{studentId}` | By student |
| GET | `/student-activity-logs/recent` | Recent |
| GET | `/student-activity-logs/statistics` | Statistics |
| GET | `/student-activity-logs/dashboard` | Dashboard |

---

## 20. Student Answers

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/student-answers` | All answers |
| GET | `/student-answers/{id}` | Get by ID |
| PUT | `/student-answers/{id}` | Update |
| DELETE | `/student-answers/{id}` | Delete |
| GET | `/student-answers/student/{studentId}` | By student |
| GET | `/student-answers/question/{questionId}` | By question |
| GET | `/student-answers/correct` | Correct |
| GET | `/student-answers/incorrect` | Incorrect |
| GET | `/student-answers/statistics` | Statistics |
| GET | `/student-answers/dashboard` | Dashboard |

---

## 21. Payment Settings

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/admin/payment-settings` | All settings |
| POST | `/admin/payment-settings` | Create |
| PUT | `/admin/payment-settings/{id}` | Update |
| DELETE | `/admin/payment-settings/{id}` | Delete |

---

## 22. Feature Settings

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/admin/feature-settings` | All features |
| POST | `/admin/feature-settings` | Create |
| PUT | `/admin/feature-settings/{id}` | Update |
| DELETE | `/admin/feature-settings/{id}` | Delete |
| POST | `/admin/feature-settings/{id}/toggle` | Toggle |
| POST | `/admin/feature-settings/{id}/set-premium` | Set premium |
| POST | `/admin/feature-settings/{id}/set-free` | Set free |

---

## 23. Blog Posts

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/posts` | All posts |
| POST | `/posts` | Create |
| GET | `/posts/{id}` | Get by ID |
| PUT | `/posts/{id}` | Update |
| DELETE | `/posts/{id}` | Delete |

---

## 24. Blog Categories

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/categories` | All categories |
| POST | `/categories` | Create |
| PUT | `/categories/{id}` | Update |
| DELETE | `/categories/{id}` | Delete |

---

## 25. Blog Tags

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/tags` | All tags |
| POST | `/tags` | Create |
| PUT | `/tags/{id}` | Update |
| DELETE | `/tags/{id}` | Delete |

---

## 26. Tutor Showcase

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/admin/showcased-students` | All showcased |
| POST | `/admin/showcased-students` | Create |
| PUT | `/admin/showcased-students/{id}` | Update |
| DELETE | `/admin/showcased-students/{id}` | Delete |

---

# PART 3: DATA ENCODER CMS API

**Base URL:** `https://ofijan.barakaagroplc.com/api`

### Authentication Required: `role:encoder`

---

## 1. Dashboard

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/encoder/dashboard` | Encoder dashboard |

---

## 2. Questions (Create/Edit/Delete)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/content/questions` | View all |
| POST | `/questions` | Create |
| PUT | `/questions/{id}` | Update |
| DELETE | `/questions/{id}` | Delete |
| GET | `/questions/{id}` | View |

---

## 3. Question Options

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/content/question-options` | View all |
| POST | `/question-options` | Create |
| PUT | `/question-options/{id}` | Update |
| DELETE | `/question-options/{id}` | Delete |

---

## 4. Exams

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/content/exams` | View all |
| POST | `/exams` | Create |
| PUT | `/exams/{id}` | Update |
| DELETE | `/exams/{id}` | Delete |
| GET | `/exams/{id}` | View |

---

## 5. Exam Questions

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/content/exam-questions` | View all |
| POST | `/exam-questions` | Create |
| PUT | `/exam-questions/{id}` | Update |
| DELETE | `/exam-questions/{id}` | Delete |

---

## 6. Daily Quizzes

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/content/daily-quizzes` | View all |
| POST | `/daily-quizzes` | Create |
| PUT | `/daily-quizzes/{id}` | Update |
| DELETE | `/daily-quizzes/{id}` | Delete |
| GET | `/daily-quizzes/{id}` | View |

---

## 7. Daily Quiz Questions

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/content/daily-quiz-questions` | View all |
| POST | `/daily-quiz-questions` | Create |

---

## 8. View Exam Attempts

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/exam-attempts` | All attempts |
| GET | `/exam-attempts/student/{studentId}` | By student |
| GET | `/exam-attempts/exam/{examId}` | By exam |
| GET | `/exam-attempts/ongoing` | Ongoing |
| GET | `/exam-attempts/statistics/{examId}` | Statistics |

---

## 9. Blog Posts

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/posts` | All posts |
| POST | `/posts` | Create |
| PUT | `/posts/{id}` | Update |
| DELETE | `/posts/{id}` | Delete |

---

## 10. Blog Categories & Tags

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/categories` | Create category |
| PUT | `/categories/{id}` | Update category |
| DELETE | `/categories/{id}` | Delete category |
| POST | `/tags` | Create tag |
| PUT | `/tags/{id}` | Update tag |
| DELETE | `/tags/{id}` | Delete tag |

---

# PART 4: AUTHENTICATION

## Login

```bash
POST https://ofijan.barakaagroplc.com/api/login
Content-Type: application/json

{
  "email": "admin@example.com",
  "password": "password123"
}
```

## Response

```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "Admin User",
      "email": "admin@example.com",
      "role": "admin"
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
  }
}
```

## Using the Token

Include the token in all API requests:

```bash
Authorization: Bearer <your_token_here>
```

---

# ERROR CODES

| Code | Description |
|------|-------------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 422 | Validation Error |
| 500 | Server Error |

---

*Last Updated: 2026-03-13*
*API Version: 1.0*
*Production Base URL: https://ofijan.barakaagroplc.com/api*
