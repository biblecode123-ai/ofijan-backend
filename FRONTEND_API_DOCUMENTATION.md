# Ofijan Backend API Documentation

## Table of Contents

1. [Overview](#overview)
2. [Database Tables & Columns](#database-tables--columns)
3. [API Endpoints](#api-endpoints)
4. [System Workflow](#system-workflow)

---

## Overview

This document provides comprehensive API documentation for the Ofijan Backend application - an exam preparation and scholarship platform. The API is built with Laravel and uses Laravel Sanctum for authentication.

### Base URL

```
https://ofijan.barakaagroplc.com/api
```

### Authentication

The API uses token-based authentication via Laravel Sanctum. Include the token in the `Authorization` header:

```
Authorization: Bearer <your_token>
```

### User Roles

| Role | Description |
|------|-------------|
| `admin` | Full system access |
| `encoder` | Content management (questions, exams, scholarships) |
| `student` | Exam taking, scholarship applications |

---

## Database Tables & Columns

### 1. Users Table (`users`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `name` | string | User's full name |
| `email` | string | User's email (unique) |
| `password` | string | Hashed password |
| `role` | enum | User role: 'admin', 'encoder', 'student' |
| `telegram_username` | string | Telegram username (optional) |
| `telegram_chat_id` | string | Telegram chat ID (optional) |
| `is_premium` | boolean | Premium status |
| `premium_expires_at` | datetime | Premium expiration date |
| `google_id` | string | Google OAuth ID (optional) |
| `avatar` | string | Profile avatar URL |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 2. Exam Categories Table (`exam_categories`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `name` | string | Category name |
| `description` | string | Category description |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 3. Topics Table (`topics`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `topic_name` | string | Topic name |
| `category_id` | bigint | Foreign key to exam_categories |
| `prerequisites` | json | Prerequisites array |
| `learning_objectives` | json | Learning objectives array |
| `tags` | json | Tags array |
| `metadata` | json | Additional metadata |
| `is_active` | boolean | Active status |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 4. Questions Table (`questions`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `question_text` | text | Question content |
| `question_image` | string | Question image URL (optional) |
| `question_type` | string | Type: 'mcq', 'true_false', 'blank', 'text', 'essay', 'matching' |
| `topic_id` | bigint | Foreign key to topics |
| `created_by` | bigint | Foreign key to users |
| `approved` | boolean | Approval status |
| `answer` | text | Correct answer (for fill-in-blank) |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 5. Question Options Table (`question_options`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `question_id` | bigint | Foreign key to questions |
| `option_text` | text | Option content |
| `is_correct` | boolean | Correct answer flag |

---

### 6. Exams Table (`exams`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `exam_title` | string | Exam title |
| `category_id` | bigint | Foreign key to exam_categories |
| `exam_type` | string | Type: 'practice', 'mock', 'live' |
| `total_time` | integer | Total time in minutes |
| `points_per_question` | integer | Points for each question |
| `created_by` | bigint | Foreign key to users |
| `deleted_at` | timestamp | Soft delete timestamp |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 7. Exam Questions Table (`exam_questions`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `exam_id` | bigint | Foreign key to exams |
| `question_id` | bigint | Foreign key to questions |
| `order_number` | integer | Question order in exam |
| `points` | integer | Points for this question |

---

### 8. Exam Attempts Table (`exam_attempts`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `student_id` | bigint | Foreign key to users |
| `exam_id` | bigint | Foreign key to exams |
| `mode` | string | 'practice', 'exam', 'mock' |
| `score` | decimal | Total score |
| `start_time` | datetime | Exam start time |
| `end_time` | datetime | Exam end time |
| `session_id` | string | Session identifier |
| `extra_time_used` | integer | Extra time used in minutes |
| `time_expired` | boolean | Time expired flag |
| `status` | string | 'ongoing', 'completed', 'abandoned' |
| `total_questions` | integer | Total questions count |
| `correct_answers` | integer | Correct answers count |
| `wrong_answers` | integer | Wrong answers count |
| `skipped_answers` | integer | Skipped questions count |
| `time_taken` | integer | Time taken in seconds |
| `deleted_at` | timestamp | Soft delete timestamp |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 9. Student Answers Table (`student_answers`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `attempt_id` | bigint | Foreign key to exam_attempts |
| `question_id` | bigint | Foreign key to questions |
| `selected_option` | text | Selected option text |
| `selected_option_id` | bigint | Foreign key to question_options |
| `answer_text` | text | Written answer text |
| `is_correct` | boolean | Correctness flag |
| `points` | integer | Points earned |
| `answered_at` | datetime | Answer timestamp |
| `time_taken_seconds` | integer | Time taken to answer |
| `confidence_level` | integer | Confidence level 1-5 |
| `metadata` | json | Additional metadata |

---

### 10. Daily Quizzes Table (`daily_quizzes`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `category_id` | bigint | Foreign key to exam_categories |
| `topic_id` | bigint | Foreign key to topics |
| `quiz_date` | date | Quiz date |
| `number_of_questions` | integer | Number of questions |
| `total_time` | integer | Total time in minutes |
| `source_type` | string | Source: 'exam', 'topic', 'manual' |
| `source_id` | bigint | Source ID if applicable |
| `is_published` | boolean | Published status |
| `send_telegram` | boolean | Send to Telegram flag |
| `telegram_sent_at` | datetime | Telegram send timestamp |
| `created_by` | bigint | Foreign key to users |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 11. Daily Quiz Questions Table (`daily_quiz_questions`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `daily_quiz_id` | bigint | Foreign key to daily_quizzes |
| `question_id` | bigint | Foreign key to questions |

---

### 12. Daily Quiz Answers Table (`daily_quiz_answers`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `daily_quiz_id` | bigint | Foreign key to daily_quizzes |
| `student_id` | bigint | Foreign key to users |
| `question_id` | bigint | Foreign key to questions |
| `selected_option_id` | bigint | Foreign key to question_options |
| `is_correct` | boolean | Correctness flag |
| `answered_at` | datetime | Answer timestamp |

---

### 13. Scholarships Table (`scholarships`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `title` | string | Scholarship title |
| `description` | text | Scholarship description |
| `country` | string | Country |
| `deadline` | date | Application deadline |
| `application_link` | string | Application URL |
| `scholarship_type_id` | bigint | Foreign key to scholarship_types |
| `created_by` | bigint | Foreign key to users |
| `is_active` | boolean | Active status |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 14. Scholarship Types Table (`scholarship_types`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `name` | string | Type name |
| `type_name` | string | Type identifier |
| `description` | string | Type description |
| `icon` | string | Icon name |
| `color` | string | Color code |
| `is_active` | boolean | Active status |

---

### 15. Student Exam Preferences Table (`student_exam_preferences`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `student_id` | bigint | Foreign key to users |
| `category_id` | bigint | Foreign key to exam_categories |
| `topic_id` | bigint | Foreign key to topics |
| `preferred_difficulty` | string | 'easy', 'medium', 'hard' |
| `preferred_topics` | json | Preferred topics array |
| `preferred_time_limit` | integer | Preferred time in minutes |
| `notification_settings` | json | Notification preferences |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 16. Student Scholarship Preferences Table (`student_scholarship_preferences`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `student_id` | bigint | Foreign key to users |
| `scholarship_type_id` | bigint | Foreign key to scholarship_types |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 17. Student Activity Logs Table (`student_activity_logs`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `student_id` | bigint | Foreign key to users |
| `activity_type` | string | Activity type |
| `reference_id` | bigint | Reference ID |
| `description` | text | Activity description |
| `activity_description` | text | Detailed description |
| `ip_address` | string | IP address |
| `user_agent` | string | Browser/User agent |
| `session_id` | string | Session ID |
| `duration_seconds` | integer | Duration in seconds |
| `metadata` | json | Additional metadata |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 18. Leaderboard Table (`leaderboard`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `student_id` | bigint | Foreign key to users |
| `exam_id` | bigint | Foreign key to exams |
| `score` | decimal | Score |
| `rank` | integer | Rank position |
| `time_taken` | integer | Time taken in seconds |
| `leaderboard_type` | string | 'daily', 'weekly', 'monthly', 'all_time' |
| `accuracy_rate` | decimal | Accuracy percentage |
| `deleted_at` | timestamp | Soft delete timestamp |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 19. Payments Table (`payments`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `user_id` | bigint | Foreign key to users |
| `service_name` | string | Service name |
| `amount` | decimal | Payment amount |
| `currency` | string | Currency code |
| `transaction_reference` | string | Transaction reference |
| `chapa_tx_id` | string | Chapa transaction ID |
| `payment_status` | string | 'pending', 'completed', 'failed', 'cancelled' |
| `paid_at` | datetime | Payment completion time |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 20. Posts Table (`posts`) - Blog/Content

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `title` | string | Post title |
| `slug` | string | URL slug |
| `content` | longtext | Post content |
| `excerpt` | text | Short excerpt |
| `featured_image` | string | Featured image URL |
| `author_id` | bigint | Foreign key to users |
| `status` | string | 'draft', 'published' |
| `seo_title` | string | SEO title |
| `seo_description` | text | SEO description |
| `seo_keywords` | string | SEO keywords |
| `is_featured` | boolean | Featured flag |
| `published_at` | datetime | Publish timestamp |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 21. Post Comments Table (`post_comments`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `post_id` | bigint | Foreign key to posts |
| `user_id` | bigint | Foreign key to users |
| `comment` | text | Comment text |
| `parent_id` | bigint | Parent comment (for replies) |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 22. Post Likes Table (`post_likes`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `post_id` | bigint | Foreign key to posts |
| `user_id` | bigint | Foreign key to users |
| `created_at` | timestamp | Creation timestamp |

---

### 23. Post Media Table (`post_media`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `post_id` | bigint | Foreign key to posts |
| `media_type` | string | 'image', 'video', 'file' |
| `media_url` | string | Media URL |
| `caption` | string | Media caption |
| `order` | integer | Display order |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 24. Categories Table (`categories`) - Blog Categories

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `name` | string | Category name |
| `slug` | string | URL slug |
| `description` | text | Category description |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 25. Tags Table (`tags`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `name` | string | Tag name |
| `slug` | string | URL slug |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 26. Feedback Table (`feedback`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `student_id` | bigint | Foreign key to users |
| `exam_id` | bigint | Foreign key to exams |
| `feedback_text` | text | Feedback content |
| `rating` | integer | Rating 1-5 |
| `status` | string | 'pending', 'reviewed', 'resolved' |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 27. Ads Table (`ads`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `title` | string | Ad title |
| `description` | text | Ad description |
| `ad_type` | string | 'banner', 'popup', 'video' |
| `media_url` | string | Media URL |
| `placement` | string | Placement position |
| `start_date` | date | Start date |
| `expiration_date` | date | Expiration date |
| `created_by` | bigint | Foreign key to users |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 28. Feature Settings Table (`feature_settings`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `feature_name` | string | Feature identifier |
| `description` | string | Feature description |
| `access_type` | string | 'free' or 'premium' |
| `price` | decimal | Premium price |
| `is_active` | boolean | Active status |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 29. Telegram Campaigns Table (`telegram_campaigns`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `admin_id` | bigint | Foreign key to users |
| `category_id` | bigint | Foreign key to exam_categories |
| `topic_id` | bigint | Foreign key to topics |
| `number_of_questions` | integer | Number of questions |
| `message_text` | text | Campaign message |
| `status` | string | 'draft', 'scheduled', 'sent', 'cancelled' |
| `scheduled_at` | datetime | Scheduled time |
| `sent_at` | datetime | Sent time |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 30. Tutor Profiles Table (`tutor_profiles`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `student_id` | bigint | Foreign key to users |
| `bio` | text | Tutor bio |
| `status` | string | 'active', 'inactive' |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 31. Tutor Messages Table (`tutor_messages`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `sender_id` | bigint | Foreign key to users |
| `receiver_id` | bigint | Foreign key to users |
| `message` | text | Message content |
| `is_read` | boolean | Read status |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

### 32. Showcased Students Table (`showcased_students`)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `student_id` | bigint | Foreign key to users |
| `tutor_profile_id` | bigint | Foreign key to tutor_profiles |
| `created_at` | timestamp | Creation timestamp |
| `updated_at` | timestamp | Last update timestamp |

---

## API Endpoints

### Authentication Routes (Public)

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/register` | Register new user account |
| POST | `/api/login` | User login |
| POST | `/api/forgot-password` | Request password reset |
| POST | `/api/reset-password` | Reset password with token |
| GET | `/api/auth/google` | Redirect to Google OAuth |
| GET | `/api/auth/google/callback` | Google OAuth callback |

---

### Public Content Routes

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/exams/public` | List public exams |
| GET | `/api/exams/public/categories` | Get exam categories |
| GET | `/api/exams/public/category/{categoryId}` | Get exams by category |
| GET | `/api/exams/public/{id}` | Get exam details |
| GET | `/api/exams/public/{id}/questions` | Get exam questions |
| POST | `/api/exams/public/{id}/start` | Start exam attempt |
| POST | `/api/exams/public/attempt/{id}/submit` | Submit exam attempt |
| GET | `/api/tutors/marketplace` | List tutors in marketplace |
| GET | `/api/tutors` | List all tutors |
| GET | `/api/posts` | List blog posts |
| GET | `/api/posts/{slug}` | Get post by slug |
| GET | `/api/posts/featured` | Get featured posts |
| GET | `/api/posts/{slug}/related` | Get related posts |
| GET | `/api/posts/{postId}/media` | Get post media |
| GET | `/api/posts/{postId}/comments` | Get post comments |
| GET | `/api/categories` | List blog categories |
| GET | `/api/categories/{slug}` | Get category by slug |
| GET | `/api/tags` | List tags |
| GET | `/api/tags/{slug}` | Get tag by slug |
| GET | `/api/scholarships` | List scholarships |
| GET | `/api/scholarships/{id}` | Get scholarship details |
| GET | `/api/features/active` | Get active features |
| GET | `/api/features/{feature_name}` | Get feature details |

---

### Payment Routes (Public)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/payments/public-key` | Get payment public key |
| GET | `/api/payments/verify/{reference}` | Verify payment status |
| POST | `/api/payments/webhook` | Payment webhook handler |

---

### Protected Routes - All Authenticated Users

#### User Profile

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/profile` | Get current user profile |
| PUT | `/api/profile` | Update user profile |
| POST | `/api/change-password` | Change password |
| POST | `/api/logout` | Logout current device |
| POST | `/api/logout-all` | Logout all devices |
| GET | `/api/user` | Get authenticated user info |

#### Google Account Linking

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/auth/google/link` | Link Google account |
| GET | `/api/auth/google/link/callback` | Link callback |
| POST | `/api/auth/google/unlink` | Unlink Google account |
| POST | `/api/auth/google/check` | Check Google link status |

#### Exam Categories & Topics (Read)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/exam-categories` | List exam categories |
| GET | `/api/exam-categories/{id}` | Get category details |
| GET | `/api/exam-categories/statistics` | Get category statistics |
| GET | `/api/topics` | List topics |
| GET | `/api/topics/{id}` | Get topic details |

#### Scholarship Types (Read)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/scholarship-types` | List scholarship types |
| GET | `/api/scholarship-types/{id}` | Get scholarship type |

#### Feedback

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/feedback` | Submit feedback |
| GET | `/api/feedback/user/{userId}` | Get user feedback |
| GET | `/api/feedback/exam/{examId}` | Get exam feedback |
| GET | `/api/feedback/question/{questionId}` | Get question feedback |

#### Activity Logs

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/activities/log` | Log activity |
| GET | `/api/activities/recent` | Get recent activities |
| GET | `/api/activities/student/{studentId}` | Get student activities |
| GET | `/api/activities/type/{type}` | Get activities by type |

#### Leaderboard

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/leaderboard` | Get overall leaderboard |
| GET | `/api/leaderboard/{id}` | Get leaderboard entry |
| GET | `/api/leaderboard/daily` | Get daily leaderboard |
| GET | `/api/leaderboard/weekly` | Get weekly leaderboard |
| GET | `/api/leaderboard/monthly` | Get monthly leaderboard |
| GET | `/api/leaderboard/all-time` | Get all-time leaderboard |
| GET | `/api/leaderboard/exam/{examId}` | Get exam leaderboard |
| GET | `/api/leaderboard/user/{userId}` | Get user positions |
| GET | `/api/leaderboard/top` | Get top performers |

#### Blog Interactions

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/posts/{postId}/like` | Toggle like on post |
| GET | `/api/posts/{postId}/like/check` | Check if liked |
| GET | `/api/posts/{postId}/likes` | Get post likes |
| POST | `/api/posts/{postId}/comments` | Add comment |
| PUT | `/api/comments/{id}` | Update comment |
| DELETE | `/api/comments/{id}` | Delete comment |

#### Payments

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/payments/initialize` | Initialize payment |
| GET | `/api/user/payments` | Get user payments |

#### Daily Quiz Answers

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/daily-quiz-answers` | List daily quiz answers |
| GET | `/api/daily-quiz-answers/{id}` | Get answer details |
| GET | `/api/daily-quiz-answers/student/{studentId}` | Get student answers |

---

### Student-Only Routes

#### Dashboard

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/student/dashboard` | Get student dashboard |

#### Exam Attempts

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/student/exam-attempts` | Get student's exam attempts |

#### Student Answers

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/student/answers` | Get student's answers |
| GET | `/api/student/answers/performance` | Get performance stats |
| POST | `/api/student/answers/submit` | Submit answer |

#### Student Activities

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/student/activities` | Get student's activities |
| GET | `/api/student/activities/summary` | Get activity summary |

#### Student Exam Preferences

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/student/exam-preferences` | Get exam preferences |
| GET | `/api/student/exam-preferences/summary` | Get preference summary |

#### Student Scholarship Preferences

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/student/scholarship-preferences` | Get scholarship preferences |
| GET | `/api/student/scholarship-preferences/summary` | Get preference summary |

#### Daily Quiz Answers

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/student/daily-quiz-answers` | Get daily quiz answers |

#### Tutor Features

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/tutors/profile` | Create tutor profile |
| GET | `/api/tutors/profile/{studentId}` | Get tutor profile |
| GET | `/api/messages` | Get my messages |
| POST | `/api/messages/send` | Send message |
| PUT | `/api/messages/{id}/read` | Mark message as read |

---

### Encoder-Only Routes

#### Dashboard

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/encoder/dashboard` | Get encoder dashboard |

#### Scholarship Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/scholarships` | Create scholarship |
| PUT | `/api/scholarships/{id}` | Update scholarship |
| DELETE | `/api/scholarships/{id}` | Delete scholarship |
| PUT | `/api/scholarships/{id}/activate` | Activate scholarship |
| PUT | `/api/scholarships/{id}/deactivate` | Deactivate scholarship |

#### Question Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/questions` | Create question |
| PUT | `/api/questions/{id}` | Update question |
| DELETE | `/api/questions/{id}` | Delete question |
| PUT | `/api/questions/{id}/approve` | Approve question |
| PUT | `/api/questions/{id}/reject` | Reject question |

#### Question Options Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/question-options` | Create question option |
| PUT | `/api/question-options/{id}` | Update option |
| DELETE | `/api/question-options/{id}` | Delete option |

#### Exam Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/exams` | Create exam |
| PUT | `/api/exams/{id}` | Update exam |
| DELETE | `/api/exams/{id}` | Delete exam |

#### Exam Questions Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/exam-questions` | Add question to exam |
| PUT | `/api/exam-questions/{id}` | Update exam question |
| DELETE | `/api/exam-questions/{id}` | Remove question from exam |

#### Daily Quiz Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/daily-quizzes` | Create daily quiz |
| PUT | `/api/daily-quizzes/{id}` | Update daily quiz |
| DELETE | `/api/daily-quizzes/{id}` | Delete daily quiz |

#### Daily Quiz Questions Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/daily-quiz-questions` | Add question to quiz |
| PUT | `/api/daily-quiz-questions/{id}` | Update quiz question |
| DELETE | `/api/daily-quiz-questions/{id}` | Remove question |

#### Exam Attempts (View All)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/exam-attempts` | List all attempts |
| GET | `/api/exam-attempts/student/{studentId}` | Student attempts |
| GET | `/api/exam-attempts/exam/{examId}` | Exam attempts |
| GET | `/api/exam-attempts/ongoing` | Get ongoing attempts |
| GET | `/api/exam-attempts/statistics/{examId}` | Exam statistics |
| GET | `/api/exam-attempts/performance/{studentId}` | Student performance |
| POST | `/api/exam-attempts/start` | Start exam |
| POST | `/api/exam-attempts/{id}/submit` | Submit exam |
| POST | `/api/exam-attempts/{id}/abandon` | Abandon attempt |
| GET | `/api/exam-attempts/{id}/result` | Get exam result |

#### Answers (View All)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/answers` | List all answers |

---

### Admin-Only Routes

#### Dashboard & Stats

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/admin/dashboard` | Get admin dashboard |
| GET | `/api/admin/stats` | Get system statistics |

#### User Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/users` | List users |
| POST | `/api/users` | Create user |
| GET | `/api/users/{id}` | Get user details |
| PUT | `/api/users/{id}` | Update user |
| DELETE | `/api/users/{id}` | Delete user |

#### Tutor Marketplace Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/admin/showcased-students` | List showcased students |
| POST | `/api/admin/showcased-students` | Create showcase |
| PUT | `/api/admin/showcased-students/{id}` | Update showcase |
| DELETE | `/api/admin/showcased-students/{id}` | Delete showcase |

#### Feedback Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| PUT | `/api/feedback/{id}` | Update feedback |
| DELETE | `/api/feedback/{id}` | Delete feedback |
| PUT | `/api/feedback/{id}/status` | Update feedback status |

#### Leaderboard Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/leaderboard` | Create leaderboard entry |
| PUT | `/api/leaderboard/{id}` | Update entry |
| DELETE | `/api/leaderboard/{id}` | Delete entry |
| GET | `/api/leaderboard/date-range` | Get by date range |

#### Payment Settings

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/admin/payment-settings` | Get payment settings |
| POST | `/api/admin/payment-settings` | Create setting |
| PUT | `/api/admin/payment-settings/{id}` | Update setting |
| DELETE | `/api/admin/payment-settings/{id}` | Delete setting |

#### Feature Settings

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/admin/feature-settings` | Get feature settings |
| POST | `/api/admin/feature-settings` | Create feature |
| PUT | `/api/admin/feature-settings/{id}` | Update feature |
| DELETE | `/api/admin/feature-settings/{id}` | Delete feature |
| POST | `/api/admin/feature-settings/{id}/toggle` | Toggle feature |
| POST | `/api/admin/feature-settings/{id}/set-premium` | Set as premium |
| POST | `/api/admin/feature-settings/{id}/set-free` | Set as free |
| POST | `/api/admin/feature-settings/seed-defaults` | Seed defaults |

#### Exam Categories (Full CRUD)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/exam-categories` | List categories |
| POST | `/api/exam-categories` | Create category |
| GET | `/api/exam-categories/{id}` | Get category |
| PUT | `/api/exam-categories/{id}` | Update category |
| DELETE | `/api/exam-categories/{id}` | Delete category |

#### Topics (Full CRUD)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/topics` | List topics |
| POST | `/api/topics` | Create topic |
| GET | `/api/topics/{id}` | Get topic |
| PUT | `/api/topics/{id}` | Update topic |
| DELETE | `/api/topics/{id}` | Delete topic |
| POST | `/api/topics/{id}/activate` | Activate topic |
| POST | `/api/topics/{id}/deactivate` | Deactivate topic |
| GET | `/api/topics/with-questions-count` | Topics with question counts |
| POST | `/api/topics/by-tags` | Get topics by tags |
| GET | `/api/topics/{id}/analytics` | Get topic analytics |
| GET | `/api/topics/{id}/questions` | Get topic questions |
| GET | `/api/topics/{id}/questions/approved` | Approved questions |
| GET | `/api/topics/{id}/questions/difficulty/{difficulty}` | By difficulty |

#### Scholarship Types (Full CRUD)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/scholarship-types` | List types |
| POST | `/api/scholarship-types` | Create type |
| GET | `/api/scholarship-types/{id}` | Get type |
| PUT | `/api/scholarship-types/{id}` | Update type |
| DELETE | `/api/scholarship-types/{id}` | Delete type |
| PUT | `/api/scholarship-types/{id}/activate` | Activate |
| PUT | `/api/scholarship-types/{id}/deactivate` | Deactivate |

#### Daily Quizzes (Full CRUD & More)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/daily-quizzes` | List quizzes |
| POST | `/api/daily-quizzes` | Create quiz |
| GET | `/api/daily-quizzes/{id}` | Get quiz |
| PUT | `/api/daily-quizzes/{id}` | Update quiz |
| DELETE | `/api/daily-quizzes/{id}` | Delete quiz |
| GET | `/api/daily-quizzes/today` | Get today's quizzes |
| GET | `/api/daily-quizzes/by-date-range` | By date range |
| GET | `/api/daily-quizzes/category/{categoryId}` | By category |
| GET | `/api/daily-quizzes/topic/{topicId}` | By topic |
| GET | `/api/daily-quizzes/statistics` | Get statistics |
| POST | `/api/daily-quizzes/from-exam` | Create from exam |
| POST | `/api/daily-quizzes/from-topic` | Create from topic |
| POST | `/api/daily-quizzes/{id}/publish` | Publish quiz |
| POST | `/api/daily-quizzes/{id}/send-telegram` | Send via Telegram |
| GET | `/api/daily-quizzes/available-questions` | Available questions |
| POST | `/api/daily-quizzes/create-questions` | Create questions |
| POST | `/api/daily-quizzes/add-questions` | Add questions |
| POST | `/api/daily-quizzes/{id}/submit` | Submit quiz |
| GET | `/api/daily-quizzes/{id}/leaderboard` | Quiz leaderboard |

#### Telegram Campaigns (Full CRUD)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/telegram-campaigns` | List campaigns |
| POST | `/api/telegram-campaigns` | Create campaign |
| GET | `/api/telegram-campaigns/{id}` | Get campaign |
| PUT | `/api/telegram-campaigns/{id}` | Update campaign |
| DELETE | `/api/telegram-campaigns/{id}` | Delete campaign |
| GET | `/api/telegram-campaigns/type/{type}` | By type |
| GET | `/api/telegram-campaigns/audience/{audience}` | By audience |
| GET | `/api/telegram-campaigns/active` | Active campaigns |
| GET | `/api/telegram-campaigns/scheduled` | Scheduled |
| GET | `/api/telegram-campaigns/sent` | Sent |
| GET | `/api/telegram-campaigns/creator/{id}` | By creator |
| GET | `/api/telegram-campaigns/search` | Search |
| GET | `/api/telegram-campaigns/statistics` | Statistics |
| GET | `/api/telegram-campaigns/dashboard` | Dashboard |
| POST | `/api/telegram-campaigns/{id}/send` | Send campaign |
| POST | `/api/telegram-campaigns/{id}/schedule` | Schedule |
| POST | `/api/telegram-campaigns/{id}/cancel` | Cancel |
| POST | `/api/telegram-campaigns/{id}/duplicate` | Duplicate |

#### Telegram Scholarship Notifications (Full CRUD)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/telegram-scholarship-notifications` | List |
| POST | `/api/telegram-scholarship-notifications` | Create |
| GET | `/api/telegram-scholarship-notifications/{id}` | Get |
| PUT | `/api/telegram-scholarship-notifications/{id}` | Update |
| DELETE | `/api/telegram-scholarship-notifications/{id}` | Delete |
| GET | `/api/telegram-scholarship-notifications/scholarship/{id}` | By scholarship |
| GET | `/api/telegram-scholarship-notifications/type/{id}` | By type |
| GET | `/api/telegram-scholarship-notifications/priority/{priority}` | By priority |
| GET | `/api/telegram-scholarship-notifications/sent` | Sent |
| GET | `/api/telegram-scholarship-notifications/scheduled` | Scheduled |
| GET | `/api/telegram-scholarship-notifications/failed` | Failed |
| POST | `/api/telegram-scholarship-notifications/{id}/send` | Send |
| POST | `/api/telegram-scholarship-notifications/{id}/schedule` | Schedule |
| POST | `/api/telegram-scholarship-notifications/{id}/cancel` | Cancel |
| POST | `/api/telegram-scholarship-notifications/{id}/resend` | Resend |

#### Ads Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/ads` | List ads |
| POST | `/api/ads` | Create ad |
| GET | `/api/ads/{id}` | Get ad |
| PUT | `/api/ads/{id}` | Update ad |
| DELETE | `/api/ads/{id}` | Delete ad |

#### Student Activity Logs (Full CRUD)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/student-activity-logs` | List logs |
| POST | `/api/student-activity-logs` | Create log |
| GET | `/api/student-activity-logs/{id}` | Get log |
| PUT | `/api/student-activity-logs/{id}` | Update log |
| DELETE | `/api/student-activity-logs/{id}` | Delete log |
| GET | `/api/student-activity-logs/student/{id}` | Student logs |
| GET | `/api/student-activity-logs/type/{type}` | By type |
| GET | `/api/student-activity-logs/date-range` | By date range |
| GET | `/api/student-activity-logs/recent` | Recent |
| GET | `/api/student-activity-logs/session/{id}` | By session |
| GET | `/api/student-activity-logs/search` | Search |
| GET | `/api/student-activity-logs/statistics` | Statistics |
| GET | `/api/student-activity-logs/dashboard` | Dashboard |

#### Student Answers (Full CRUD)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/student-answers` | List answers |
| POST | `/api/student-answers` | Create answer |
| GET | `/api/student-answers/{id}` | Get answer |
| PUT | `/api/student-answers/{id}` | Update answer |
| DELETE | `/api/student-answers/{id}` | Delete answer |
| GET | `/api/student-answers/student/{id}` | Student answers |
| GET | `/api/student-answers/question/{id}` | Question answers |
| GET | `/api/student-answers/exam-attempt/{id}` | Attempt answers |
| GET | `/api/student-answers/correct` | Correct answers |
| GET | `/api/student-answers/incorrect` | Incorrect answers |
| GET | `/api/student-answers/confidence/{level}` | By confidence |
| GET | `/api/student-answers/statistics` | Statistics |
| GET | `/api/student-answers/dashboard` | Dashboard |

#### Student Exam Preferences (Full CRUD)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/student-exam-preferences` | List preferences |
| POST | `/api/student-exam-preferences` | Create preference |
| GET | `/api/student-exam-preferences/{id}` | Get preference |
| PUT | `/api/student-exam-preferences/{id}` | Update |
| DELETE | `/api/student-exam-preferences/{id}` | Delete |
| GET | `/api/student-exam-preferences/student/{id}` | Student prefs |
| GET | `/api/student-exam-preferences/category/{id}` | By category |
| GET | `/api/student-exam-preferences/topic/{id}` | By topic |
| GET | `/api/student-exam-preferences/difficulty/{diff}` | By difficulty |
| GET | `/api/student-exam-preferences/exam-type/{type}` | By exam type |
| GET | `/api/student-exam-preferences/statistics` | Statistics |
| GET | `/api/student-exam-preferences/dashboard` | Dashboard |

#### Student Scholarship Preferences (Full CRUD)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/student-scholarship-preferences` | List |
| POST | `/api/student-scholarship-preferences` | Create |
| GET | `/api/student-scholarship-preferences/{id}` | Get |
| PUT | `/api/student-scholarship-preferences/{id}` | Update |
| DELETE | `/api/student-scholarship-preferences/{id}` | Delete |
| GET | `/api/student-scholarship-preferences/student/{id}` | Student prefs |
| GET | `/api/student-scholarship-preferences/type/{id}` | By type |
| GET | `/api/student-scholarship-preferences/education-level/{level}` | By education |
| GET | `/api/student-scholarship-preferences/amount` | By amount |
| GET | `/api/student-scholarship-preferences/statistics` | Statistics |
| GET | `/api/student-scholarship-preferences/{id}/matching-scholarships` | Matching scholarships |

---

### Encoder + Admin Routes (Content Management)

#### View Content

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/content/questions` | List all questions |
| GET | `/api/content/question-options` | List options |
| GET | `/api/content/exams` | List exams |
| GET | `/api/content/exam-questions` | List exam questions |
| GET | `/api/content/daily-quizzes` | List quizzes |
| GET | `/api/content/daily-quiz-questions` | List quiz questions |

#### Additional Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/scholarship-types/active` | Active types |
| GET | `/api/scholarship-types/with-scholarships` | With scholarships |
| GET | `/api/scholarship-types/search` | Search |
| GET | `/api/scholarship-types/statistics` | Statistics |
| GET | `/api/scholarship-types/dashboard` | Dashboard |
| GET | `/api/scholarship-types/status/{status}` | By status |
| GET | `/api/questions/topic/{id}` | Questions by topic |
| GET | `/api/questions/type/{type}` | Questions by type |
| GET | `/api/questions/approved` | Approved questions |
| GET | `/api/questions/pending` | Pending questions |
| GET | `/api/questions/creator/{id}` | By creator |
| GET | `/api/questions/search` | Search |
| GET | `/api/questions/with-options` | With options |
| GET | `/api/questions/without-options` | Without options |
| GET | `/api/questions/statistics` | Statistics |
| GET | `/api/questions/random` | Random questions |
| GET | `/api/questions/exam-prep` | Exam prep questions |
| POST | `/api/questions/bulk-approve` | Bulk approve |
| POST | `/api/questions/bulk-reject` | Bulk reject |
| GET | `/api/question-options/question/{id}` | Options by question |
| GET | `/api/question-options/correct/{id}` | Correct options |
| GET | `/api/question-options/incorrect/{id}` | Incorrect options |
| GET | `/api/question-options/exam/{id}` | For exam |
| GET | `/api/question-options/statistics` | Statistics |
| GET | `/api/question-options/validate/{id}` | Validate options |
| POST | `/api/question-options/bulk-create` | Bulk create |
| POST | `/api/question-options/bulk-delete` | Bulk delete |
| POST | `/api/question-options/set-correct` | Set correct option |
| GET | `/api/exams/statistics` | Exam statistics |
| GET | `/api/exams/search` | Search exams |
| GET | `/api/exams/category/{id}` | By category |
| GET | `/api/exams/type/{type}` | By type |
| GET | `/api/exams/available` | Available exams |
| GET | `/api/exams/dashboard` | Dashboard |
| GET | `/api/exams/creator/{id}` | By creator |
| GET | `/api/exams/{id}/questions` | Exam questions |
| GET | `/api/exams/{id}/statistics` | Exam statistics |
| GET | `/api/exams/{id}/question-analytics` | Question analytics |
| GET | `/api/topics/category/{id}` | By category |
| GET | `/api/topics/difficulty/{diff}` | By difficulty |
| GET | `/api/topics/active` | Active topics |
| GET | `/api/topics/search` | Search |
| GET | `/api/topics/statistics` | Statistics |
| GET | `/api/topics/dashboard` | Dashboard |

#### Blog Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/posts` | Create post |
| PUT | `/api/posts/{id}` | Update post |
| DELETE | `/api/posts/{id}` | Delete post |
| POST | `/api/categories` | Create category |
| PUT | `/api/categories/{id}` | Update category |
| DELETE | `/api/categories/{id}` | Delete category |
| POST | `/api/tags` | Create tag |
| PUT | `/api/tags/{id}` | Update tag |
| DELETE | `/api/tags/{id}` | Delete tag |
| POST | `/api/posts/{postId}/media` | Add media |
| PUT | `/api/post-media/{id}` | Update media |
| DELETE | `/api/post-media/{id}` | Delete media |

---

### Delta Sync Routes (Mobile Optimization)

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/exams/sync` | Sync exams (delta) |
| POST | `/api/competitions/sync` | Sync competitions |
| POST | `/api/submissions/sync` | Sync submissions |
| POST | `/api/notifications/sync` | Sync notifications |
| GET | `/api/sync/status` | Get sync status |

---

## System Workflow

### 1. Authentication Flow

```
User Registration
    │
    ▼
┌─────────────────┐
│ POST /register  │
└────────┬────────┘
         │
         ▼
┌─────────────────────────┐
│ Validate & Create User │
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│ Return Sanctum Token    │
└────────┬────────────────┘
         │
         ▼
    User Logged In
```

### 2. Exam Taking Flow

```
Student Views Public Exams
    │
    ▼
┌──────────────────────────────┐
│ GET /api/exams/public        │
└───────────────┬──────────────┘
               │
               ▼
┌──────────────────────────────┐
│ Select Exam                 │
└───────────────┬──────────────┘
               │
               ▼
┌──────────────────────────────┐
│ GET /api/exams/public/{id}   │
│ /questions                   │
└───────────────┬──────────────┘
               │
               ▼
┌──────────────────────────────┐
│ POST /api/exams/public/{id}  │
│ /start                       │
└───────────────┬──────────────┘
               │
               ▼
┌──────────────────────────────┐
│ Create ExamAttempt           │
│ (status: ongoing)             │
└───────────────┬──────────────┘
               │
               ▼
    Student Answers Questions
               │
               ▼
┌──────────────────────────────┐
│ POST /api/exams/public/      │
│ attempt/{id}/submit         │
└───────────────┬──────────────┘
               │
               ▼
┌──────────────────────────────┐
│ Process Submission           │
│ - Calculate score            │
│ - Create student_answers     │
│ - Update leaderboard         │
│ - Update exam_attempt        │
│   (status: completed)        │
└───────────────┬──────────────┘
               │
               ▼
         Return Results
```

### 3. Scholarship Application Flow

```
Student Views Scholarships
    │
    ▼
┌──────────────────────────────┐
│ GET /api/scholarships        │
└───────────────┬──────────────┘
               │
               ▼
┌──────────────────────────────┐
│ View Scholarship Details    │
└───────────────┬──────────────┘
               │
               ▼
┌──────────────────────────────┐
│ GET /api/scholarships/{id}   │
└───────────────┬──────────────┘
               │
               ▼
    Student Sets Preferences
               │
               ▼
┌──────────────────────────────┐
│ POST /api/student/           │
│ scholarship-preferences      │
└───────────────┬──────────────┘
               │
               ▼
┌──────────────────────────────┐
│ Student Applies via          │
│ External Link                │
└───────────────┬──────────────┘
               │
               ▼
    Optional: Receive Telegram
    Notifications
```

### 4. Content Management Flow (Encoder/Admin)

```
Encoder Creates Question
    │
    ▼
┌──────────────────────────────┐
│ POST /api/questions          │
│ (status: pending)            │
└───────────────┬──────────────┘
               │
               ▼
┌──────────────────────────────┐
│ Add Question Options         │
│ POST /api/question-options   │
└───────────────┬──────────────┘
               │
               ▼
    Admin Reviews Question
               │
               ▼
┌──────────────────────────────┐
│ PUT /api/questions/{id}/    │
│ approve OR reject            │
└───────────────┬──────────────┘
               │
               ▼
    Approved Question Available
    for Exam Creation
```

### 5. Payment Flow

```
User Initiates Payment
    │
    ▼
┌──────────────────────────────┐
│ POST /api/payments/          │
│ initialize                   │
└───────────────┬──────────────┘
               │
               ▼
┌──────────────────────────────┐
│ Create Payment Record        │
│ (status: pending)             │
│ Return Checkout URL          │
└───────────────┬──────────────┘
               │
               ▼
    User Completes Payment
    on Chapa Portal
               │
               ▼
┌──────────────────────────────┐
│ POST /api/payments/webhook   │
│ (Chapa callback)              │
└───────────────┬──────────────┘
               │
               ▼
┌──────────────────────────────┐
│ Verify & Update Payment       │
│ - Update payment status      │
│ - If completed: activate      │
│   premium for user            │
└───────────────┬──────────────┘
               │
               ▼
    User Can Verify Payment
               │
               ▼
┌──────────────────────────────┐
│ GET /api/payments/verify/    │
│ {reference}                  │
└──────────────────────────────┘
```

### 6. Daily Quiz Flow

```
Admin Creates Daily Quiz
    │
    ▼
┌──────────────────────────────┐
│ POST /api/daily-quizzes      │
│ OR create from exam/topic    │
└───────────────┬──────────────┘
               │
               ▼
┌──────────────────────────────┐
│ Add Questions to Quiz        │
└───────────────┬──────────────┘
               │
               ▼
┌──────────────────────────────┐
│ POST /api/daily-quizzes/{id} │
│ /publish                     │
└───────────────┬──────────────┘
               │
               ▼
    Optional: Send to Telegram
               │
               ▼
┌──────────────────────────────┐
│ POST /api/daily-quizzes/{id} │
│ /send-telegram                │
└───────────────┬──────────────┘
               │
               ▼
    Students Take Quiz
               │
               ▼
┌──────────────────────────────┐
│ POST /api/daily-quizzes/{id} │
│ /submit                      │
└───────────────┬──────────────┘
               │
               ▼
┌──────────────────────────────┐
│ Record Answers               │
│ Update Leaderboard            │
└───────────────┬──────────────┘
               │
               ▼
    View Leaderboard
```

### 7. Tutor Marketplace Flow

```
Student Creates Tutor Profile
    │
    ▼
┌──────────────────────────────┐
│ POST /api/tutors/profile    │
└───────────────┬──────────────┘
               │
               ▼
    Admin Showcases Student
               │
               ▼
┌──────────────────────────────┐
│ POST /api/admin/            │
│ showcased-students          │
└───────────────┬──────────────┘
               │
               ▼
    Other Students View
    Marketplace
               │
               ▼
┌──────────────────────────────┐
│ GET /api/tutors/marketplace │
└───────────────┬──────────────┘
               │
               ▼
    Send Message to Tutor
               │
               ▼
┌──────────────────────────────┐
│ POST /api/messages/send     │
└──────────────────────────────┘
```

---

## Request/Response Examples

### Registration Request

```json
POST /api/register
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "role": "student"
}
```

### Login Request

```json
POST /api/login
{
    "email": "john@example.com",
    "password": "password123"
}
```

### Login Response

```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "role": "student"
        },
        "token": "1|abcdefghijklmnopqrstuvwxyz1234567890"
    }
}
```

### Get Exams (Public)

```json
GET /api/exams/public

{
    "data": [
        {
            "id": 1,
            "exam_title": "Mathematics Practice",
            "category_id": 1,
            "exam_type": "practice",
            "total_time": 30,
            "points_per_question": 1
        }
    ]
}
```

### Start Exam Attempt

```json
POST /api/exams/public/1/start

{
    "mode": "practice"
}

Response:
{
    "data": {
        "id": 15,
        "exam_id": 1,
        "student_id": 1,
        "mode": "practice",
        "status": "ongoing",
        "start_time": "2024-01-15T10:00:00Z"
    }
}
```

### Submit Answer

```json
POST /api/student/answers/submit

{
    "attempt_id": 15,
    "question_id": 1,
    "selected_option_id": 2,
    "time_taken_seconds": 30,
    "confidence_level": 4
}

Response:
{
    "data": {
        "id": 100,
        "attempt_id": 15,
        "question_id": 1,
        "selected_option_id": 2,
        "is_correct": true,
        "points": 1
    }
}
```

---

## Error Handling

All API responses follow a consistent error format:

```json
{
    "success": false,
    "message": "Error description",
    "errors": {
        "field": ["Validation error message"]
    }
}
```

### Common HTTP Status Codes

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

## Rate Limiting

The API implements rate limiting to prevent abuse:

- Login/Register: 5 requests per minute
- Password Reset: 10 requests per minute
- General endpoints: 60 requests per minute

Rate limit headers are included in responses:
- `X-RateLimit-Limit`
- `X-RateLimit-Remaining`
- `X-RateLimit-Reset`

---

## Notes for Frontend Developers

1. **Authentication**: Store the token securely (use httpOnly cookies or secure storage). Include it in the Authorization header for protected routes.

2. **Role-Based Access**: Check user role from profile response to determine which UI elements to show.

3. **Delta Sync**: For mobile apps, use the delta sync endpoints to efficiently fetch only changed data.

4. **Payment Flow**: After initializing payment, redirect user to the checkout URL returned. The webhook will update payment status automatically.

5. **Exam Timer**: Track time on the client side as well since server time tracking can be affected by network latency.

6. **Optimistic Updates**: For likes/comments, implement optimistic UI updates for better user experience.

7. **Caching**: Implement caching for public content (exams, posts, scholarships) to reduce API calls.

---

*Document Version: 1.0*
*Last Updated: 2024*
*API Base URL: https://ofijan.barakaagroplc.com/api*
