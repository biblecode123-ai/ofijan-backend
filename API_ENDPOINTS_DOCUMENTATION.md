# API Endpoints Documentation

**Base URL:** `https://ofijan.barakaagroplc.com/api`

---

## Table of Contents
1. [Public APIs (No Authentication Required)](#public-apis-no-authentication-required)
2. [Protected APIs (Authentication Required)](#protected-apis-authentication-required)
3. [Admin Only APIs](#admin-only-apis)
4. [Data Encoder Only APIs](#data-encoder-only-apis)
5. [Student Only APIs](#student-only-apis)
6. [Multi-Role APIs](#multi-role-apis)

---

## 1. Public APIs (No Authentication Required)

These endpoints can be accessed without authentication:

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/register` | Register a new user account |
| POST | `/api/login` | Login with email and password |
| POST | `/api/forgot-password` | Request password reset link |
| POST | `/api/reset-password` | Reset password using token |
| GET | `/api/auth/google` | Redirect to Google OAuth |
| GET | `/api/auth/google/callback` | Handle Google OAuth callback |
| GET | `/api/exams/public` | List public exams |
| GET | `/api/exams/public/categories` | List exam categories for public view |
| GET | `/api/exams/public/{id}` | Get public exam details |
| GET | `/api/exams/public/{id}/questions` | Get exam questions (public) |
| POST | `/api/exams/public/attempt/{id}/submit` | Submit public exam attempt |
| POST | `/api/exams/public/attempt/{id}/start` | Start a public exam attempt |
| GET | `/api/features/{feature_name}` | Get feature setting by name |
| GET | `/api/features/active` | Get all active features |
| GET | `/api/tutors` | List all tutors |
| GET | `/api/tutors/marketplace` | View tutor marketplace |
| GET | `/api/tutors/profile/{studentId}` | Get tutor profile |
| GET | `/api/payments/public-key` | Get payment public key |

---

## 2. Protected APIs (Authentication Required)

All these endpoints require a valid Bearer token:
`Authorization: Bearer {your_token}`

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/logout` | Logout current user |
| POST | `/api/logout-all` | Logout from all devices |
| GET | `/api/profile` | Get current user profile |
| PUT | `/api/profile` | Update current user profile |
| POST | `/api/change-password` | Change password |
| GET | `/api/user` | Get authenticated user info |
| GET | `/api/user/payments` | Get user payment history |
| GET | `/api/general/info` | Get general application info |
| GET | `/api/leaderboard` | Get leaderboard |
| GET | `/api/leaderboard/all-time` | Get all-time leaderboard |
| GET | `/api/leaderboard/daily` | Get daily leaderboard |
| GET | `/api/leaderboard/weekly` | Get weekly leaderboard |
| GET | `/api/leaderboard/monthly` | Get monthly leaderboard |
| GET | `/api/leaderboard/top` | Get top performers |
| GET | `/api/leaderboard/user/{userId}` | Get user positions in leaderboard |
| GET | `/api/leaderboard/exam/{examId}` | Get leaderboard for specific exam |
| GET | `/api/leaderboard/date-range` | Get leaderboard by date range |
| POST | `/api/posts/{postId}/like` | Toggle like on a post |
| GET | `/api/posts/{postId}/like/check` | Check if user liked post |
| GET | `/api/posts/{postId}/likes` | Get likes for a post |
| POST | `/api/posts/{postId}/comments` | Add comment to post |
| POST | `/api/payments/initialize` | Initialize payment |
| GET | `/api/payments/verify/{reference}` | Verify payment status |
| POST | `/api/payments/webhook` | Handle payment webhook |
| POST | `/api/auth/google/link` | Link Google account |
| GET | `/api/auth/google/link/callback` | Handle link callback |
| POST | `/api/auth/google/unlink` | Unlink Google account |
| POST | `/api/auth/google/check` | Check Google link status |

---

## 3. Admin Only APIs

These endpoints require `role:admin` middleware:

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/admin/dashboard` | Get admin dashboard overview |
| GET | `/api/admin/stats` | Get application statistics |
| GET | `/api/admin/feature-settings` | List all feature settings |
| POST | `/api/admin/feature-settings` | Create feature setting |
| PUT | `/api/admin/feature-settings/{id}` | Update feature setting |
| DELETE | `/api/admin/feature-settings/{id}` | Delete feature setting |
| POST | `/api/admin/feature-settings/{id}/toggle` | Toggle feature on/off |
| POST | `/api/admin/feature-settings/{id}/set-free` | Set feature as free |
| POST | `/api/admin/feature-settings/{id}/set-premium` | Set feature as premium |
| POST | `/api/admin/feature-settings/seed-defaults` | Seed default features |
| GET | `/api/admin/payment-settings` | Get payment settings |
| POST | `/api/admin/payment-settings` | Create payment setting |
| PUT | `/api/admin/payment-settings/{id}` | Update payment setting |
| DELETE | `/api/admin/payment-settings/{id}` | Delete payment setting |
| GET | `/api/admin/showcased-students` | List showcased students |
| POST | `/api/admin/showcased-students` | Create showcased student |
| PUT | `/api/admin/showcased-students/{id}` | Update showcased student |
| DELETE | `/api/admin/showcased-students/{id}` | Delete showcased student |
| GET | `/api/users` | List all users |
| POST | `/api/users` | Create new user |
| GET | `/api/users/{user}` | Get user details |
| PUT | `/api/users/{user}` | Update user |
| DELETE | `/api/users/{user}` | Delete user |
| GET | `/api/reports/performance` | Get performance reports |
| GET | `/api/encoder/dashboard` | Get encoder dashboard |
| GET | `/api/telegram-campaigns` | List all Telegram campaigns |
| POST | `/api/telegram-campaigns` | Create Telegram campaign |
| GET | `/api/telegram-campaigns/{telegram_campaign}` | Get campaign details |
| PUT | `/api/telegram-campaigns/{telegram_campaign}` | Update campaign |
| DELETE | `/api/telegram-campaigns/{telegram_campaign}` | Delete campaign |
| GET | `/api/telegram-campaigns/active` | Get active campaigns |
| GET | `/api/telegram-campaigns/scheduled` | Get scheduled campaigns |
| GET | `/api/telegram-campaigns/sent` | Get sent campaigns |
| GET | `/api/telegram-campaigns/statistics` | Get campaign statistics |
| GET | `/api/telegram-campaigns/dashboard` | Get campaign dashboard |
| GET | `/api/telegram-campaigns/search` | Search campaigns |
| GET | `/api/telegram-campaigns/creator/{creatorId}` | Get campaigns by creator |
| GET | `/api/telegram-campaigns/type/{campaignType}` | Get campaigns by type |
| GET | `/api/telegram-campaigns/audience/{targetAudience}` | Get campaigns by audience |
| POST | `/api/telegram-campaigns/{id}/send` | Send campaign immediately |
| POST | `/api/telegram-campaigns/{id}/schedule` | Schedule campaign |
| POST | `/api/telegram-campaigns/{id}/cancel` | Cancel scheduled campaign |
| POST | `/api/telegram-campaigns/{id}/duplicate` | Duplicate campaign |
| GET | `/api/telegram-scholarship-notifications` | List all notifications |
| POST | `/api/telegram-scholarship-notifications` | Create notification |
| GET | `/api/telegram-scholarship-notifications/{notification}` | Get notification |
| PUT | `/api/telegram-scholarship-notifications/{notification}` | Update notification |
| DELETE | `/api/telegram-scholarship-notifications/{notification}` | Delete notification |
| GET | `/api/telegram-scholarship-notifications/scheduled` | Get scheduled notifications |
| GET | `/api/telegram-scholarship-notifications/sent` | Get sent notifications |
| GET | `/api/telegram-scholarship-notifications/failed` | Get failed notifications |
| GET | `/api/telegram-scholarship-notifications/statistics` | Get notification statistics |
| GET | `/api/telegram-scholarship-notifications/dashboard` | Get notification dashboard |
| GET | `/api/telegram-scholarship-notifications/search` | Search notifications |
| GET | `/api/telegram-scholarship-notifications/sender/{senderId}` | Get by sender |
| GET | `/api/telegram-scholarship-notifications/scholarship/{scholarshipId}` | Get by scholarship |
| GET | `/api/telegram-scholarship-notifications/type/{typeId}` | Get by type |
| GET | `/api/telegram-scholarship-notifications/priority/{priority}` | Get by priority |
| POST | `/api/telegram-scholarship-notifications/{notification}/send` | Send notification |
| POST | `/api/telegram-scholarship-notifications/{notification}/schedule` | Schedule notification |
| POST | `/api/telegram-scholarship-notifications/{notification}/cancel` | cancel notification |
| POST | `/api/telegram-scholarship-notifications/{notification}/resend` | Resend notification |
| POST | `/api/telegram-scholarship-notifications/{notification}/duplicate` | Duplicate notification |

---

## 4. Data Encoder Only APIs

These endpoints require `role:encoder` middleware:

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/questions` | List all questions |
| POST | `/api/questions` | Create new question |
| GET | `/api/questions/{question}` | Get question details |
| PUT | `/api/questions/{question}` | Update question |
| DELETE | `/api/questions/{question}` | Delete question |
| GET | `/api/questions/pending` | Get pending approval questions |
| GET | `/api/questions/approved` | Get approved questions |
| GET | `/api/questions/creator/{creatorId}` | Get questions by creator |
| GET | `/api/questions/search` | Search questions |
| GET | `/api/questions/statistics` | Get question statistics |
| GET | `/api/questions/topic/{topicId}` | Get questions by topic |
| GET | `/api/questions/type/{type}` | Get questions by type |
| GET | `/api/questions/random` | Get random questions |
| GET | `/api/questions/exam-prep` | Get exam preparation questions |
| GET | `/api/questions/with-options` | Get questions with options |
| GET | `/api/questions/without-options` | Get questions without options |
| PUT | `/api/questions/{id}/approve` | Approve a question |
| PUT | `/api/questions/{id}/reject` | Reject a question |
| POST | `/api/questions/bulk-approve` | Bulk approve questions |
| POST | `/api/questions/bulk-reject` | Bulk reject questions |
| GET | `/api/question-options` | List all question options |
| POST | `/api/question-options` | Create question option |
| GET | `/api/question-options/{question_option}` | Get option details |
| PUT | `/api/question-options/{question_option}` | Update option |
| DELETE | `/api/question-options/{question_option}` | Delete option |
| GET | `/api/question-options/question/{questionId}` | Get options for question |
| GET | `/api/question-options/correct/{questionId}` | Get correct options |
| GET | `/api/question-options/incorrect/{questionId}` | Get incorrect options |
| GET | `/api/question-options/exam/{questionId}` | Get options for exam |
| GET | `/api/question-options/statistics` | Get option statistics |
| GET | `/api/question-options/validate/{questionId}` | Validate question options |
| GET | `/api/question-options/with-images` | Get options with images |
| POST | `/api/question-options/set-correct` | Set correct option |
| POST | `/api/question-options/bulk-create` | Bulk create options |
| POST | `/api/question-options/bulk-delete` | Bulk delete options |
| GET | `/api/question-options/search` | Search question options |
| GET | `/api/exam-questions` | List exam questions |
| POST | `/api/exam-questions` | Add question to exam |
| GET | `/api/exam-questions/{exam_question}` | Get exam question |
| PUT | `/api/exam-questions/{exam_question}` | Update exam question |
| DELETE | `/api/exam-questions/{exam_question}` | Remove question from exam |
| GET | `/api/exams` | List all exams |
| POST | `/api/exams` | Create new exam |
| GET | `/api/exams/{exam}` | Get exam details |
| PUT | `/api/exams/{exam}` | Update exam |
| DELETE | `/api/exams/{exam}` | Delete exam |
| GET | `/api/exams/available` | Get available exams |
| GET | `/api/exams/dashboard` | Get exam dashboard |
| GET | `/api/exams/statistics` | Get exam statistics |
| GET | `/api/exams/search` | Search exams |
| GET | `/api/exams/by-questions` | Get exams by question count |
| GET | `/api/exams/category/{categoryId}` | Get exams by category |
| GET | `/api/exams/type/{type}` | Get exams by type |
| GET | `/api/exams/creator/{userId}` | Get exams by creator |
| GET | `/api/exams/{id}/questions` | Get exam with questions |
| GET | `/api/exams/{id}/statistics` | Get exam statistics |
| GET | `/api/exams/{id}/question-analytics` | Get question analytics |
| GET | `/api/exams/questions/by-title/{title}` | Get questions by exam title |
| GET | `/api/exams/topic/{topicId}/category/{categoryId}/questions` | Get questions by topic and category |
| GET | `/api/exams/{id}/questions/by-topic` | Get questions grouped by topic |
| GET | `/api/exams/{id}/top-topics` | Get top topics for exam |
| GET | `/api/exam-categories` | List exam categories |
| POST | `/api/exam-categories` | Create exam category |
| GET | `/api/exam-categories/{exam_category}` | Get category details |
| PUT | `/api/exam-categories/{exam_category}` | Update category |
| DELETE | `/api/exam-categories/{exam_category}` | Delete category |
| GET | `/api/exam-categories/dashboard` | Get category dashboard |
| GET | `/api/exam-categories/statistics` | Get category statistics |
| GET | `/api/exam-categories/available-exams` | Get available exams by category |
| GET | `/api/exam-categories/exams-questions` | Get exams and questions |
| GET | `/api/exam-categories/topics-questions` | Get topics and questions |
| GET | `/api/exam-categories/search` | Search categories |
| GET | `/api/exam-categories/name/{name}` | Get category by name |
| GET | `/api/exam-categories/{id}/statistics` | Get category performance stats |
| GET | `/api/topics` | List all topics |
| POST | `/api/topics` | Create new topic |
| GET | `/api/topics/{topic}` | Get topic details |
| PUT | `/api/topics/{topic}` | Update topic |
| DELETE | `/api/topics/{topic}` | Delete topic |
| GET | `/api/topics/active` | Get active topics |
| GET | `/api/topics/statistics` | Get topic statistics |
| GET | `/api/topics/dashboard` | Get topic dashboard |
| GET | `/api/topics/search` | Search topics |
| GET | `/api/topics/difficulty/{difficulty}` | Get topics by difficulty |
| GET | `/api/topics/with-questions-count` | Get topics with question count |
| GET | `/api/topics/by-tags` | Get topics by tags |
| GET | `/api/topics/{id}/questions` | Get questions for topic |
| GET | `/api/topics/{id}/questions/approved` | Get approved questions |
| GET | `/api/topics/{id}/questions/difficulty/{difficulty}` | Get by difficulty |
| GET | `/api/topics/{id}/analytics` | Get topic analytics |
| POST | `/api/topics/{id}/activate` | Activate topic |
| POST | `/api/topics/{id}/deactivate` | Deactivate topic |
| GET | `/api/daily-quizzes` | List all daily quizzes |
| POST | `/api/daily-quizzes` | Create daily quiz |
| GET | `/api/daily-quizzes/{daily_quiz}` | Get quiz details |
| PUT | `/api/daily-quizzes/{daily_quiz}` | Update quiz |
| DELETE | `/api/daily-quizzes/{daily_quiz}` | Delete quiz |
| GET | `/api/daily-quizzes/today` | Get today's quizzes |
| GET | `/api/daily-quizzes/statistics` | Get quiz statistics |
| GET | `/api/daily-quizzes/topic/{topicId}` | Get quizzes by topic |
| GET | `/api/daily-quizzes/category/{categoryId}` | Get quizzes by category |
| GET | `/api/daily-quizzes/available-questions` | Get available questions |
| GET | `/api/daily-quizzes/by-date-range` | Get quizzes by date range |
| GET | `/api/daily-quizzes/{id}/leaderboard` | Get quiz leaderboard |
| POST | `/api/daily-quizzes/{id}/publish` | Publish quiz |
| POST | `/api/daily-quizzes/{id}/send-telegram` | Send via Telegram |
| POST | `/api/daily-quizzes/add-questions` | Add questions to quiz |
| POST | `/api/daily-quizzes/create-questions` | Create quiz questions |
| POST | `/api/daily-quizzes/create-from-exam` | Create quiz from exam |
| POST | `/api/daily-quizzes/create-from-topic` | Create quiz from topic |
| GET | `/api/daily-quiz-questions` | List daily quiz questions |
| POST | `/api/daily-quiz-questions` | Create quiz question |
| GET | `/api/daily-quiz-questions/{daily_quiz_question}` | Get question |
| PUT | `/api/daily-quiz-questions/{daily_quiz_question}` | Update question |
| DELETE | `/api/daily-quiz-questions/{daily_quiz_question}` | Delete question |
| GET | `/api/daily-quiz-answers` | List quiz answers |
| POST | `/api/daily-quiz-answers` | Submit quiz answer |
| GET | `/api/daily-quiz-answers/{daily_quiz_answer}` | Get answer details |
| PUT | `/api/daily-quiz-answers/{daily_quiz_answer}` | Update answer |
| DELETE | `/api/daily-quiz-answers/{daily_quiz_answer}` | Delete answer |
| GET | `/api/daily-quiz-answers/student/{studentId}` | Get student answers |
| GET | `/api/feedback` | List all feedback |
| POST | `/api/feedback` | Submit feedback |
| GET | `/api/feedback/{feedback}` | Get feedback details |
| PUT | `/api/feedback/{feedback}` | Update feedback |
| DELETE | `/api/feedback/{feedback}` | Delete feedback |
| GET | `/api/feedback/exam/{examId}` | Get feedback for exam |
| GET | `/api/feedback/question/{questionId}` | Get feedback for question |
| GET | `/api/feedback/user/{userId}` | Get user feedback |
| PUT | `/api/feedback/{id}` | Update feedback |
| DELETE | `/api/feedback/{id}` | Delete feedback |
| PUT | `/api/feedback/{id}/status` | Update feedback status |
| GET | `/api/scholarship-types` | List scholarship types |
| POST | `/api/scholarship-types` | Create scholarship type |
| GET | `/api/scholarship-types/{scholarship_type}` | Get type details |
| PUT | `/api/scholarship-types/{scholarship_type}` | Update type |
| DELETE | `/api/scholarship-types/{scholarship_type}` | Delete type |
| GET | `/api/scholarship-types/active` | Get active types |
| GET | `/api/scholarship-types/statistics` | Get type statistics |
| GET | `/api/scholarship-types/dashboard` | Get dashboard |
| GET | `/api/scholarship-types/search` | Search types |
| GET | `/api/scholarship-types/status/{status}` | Get by status |
| GET | `/api/scholarship-types/with-scholarships` | Get with scholarships |
| PUT | `/api/scholarship-types/{id}/activate` | Activate type |
| PUT | `/api/scholarship-types/{id}/deactivate` | Deactivate type |
| GET | `/api/scholarships` | List all scholarships |
| POST | `/api/scholarships` | Create scholarship |
| GET | `/api/scholarships/{scholarship}` | Get scholarship details |
| PUT | `/api/scholarships/{scholarship}` | Update scholarship |
| DELETE | `/api/scholarships/{scholarship}` | Delete scholarship |
| PUT | `/api/scholarships/{id}/activate` | Activate scholarship |
| PUT | `/api/scholarships/{id}/deactivate` | Deactivate scholarship |
| GET | `/api/ads` | List all ads |
| POST | `/api/ads` | Create new ad |
| GET | `/api/ads/{ad}` | Get ad details |
| PUT | `/api/ads/{ad}` | Update ad |
| DELETE | `/api/ads/{ad}` | Delete ad |
| GET | `/api/categories` | List all categories |
| POST | `/api/categories` | Create category |
| GET | `/api/categories/{id}` | Get category details |
| PUT | `/api/categories/{id}` | Update category |
| DELETE | `/api/categories/{id}` | Delete category |
| GET | `/api/categories/{slug}` | Get category by slug |
| GET | `/api/tags` | List all tags |
| POST | `/api/tags` | Create tag |
| GET | `/api/tags/{slug}` | Get tag by slug |
| PUT | `/api/tags/{id}` | Update tag |
| DELETE | `/api/tags/{id}` | Delete tag |
| GET | `/api/posts` | List all posts |
| POST | `/api/posts` | Create new post |
| GET | `/api/posts/{slug}` | Get post by slug |
| PUT | `/api/posts/{id}` | Update post |
| DELETE | `/api/posts/{id}` | Delete post |
| GET | `/api/posts/featured` | Get featured posts |
| GET | `/api/posts/{postId}/comments` | Get post comments |
| GET | `/api/posts/{postId}/media` | Get post media |
| POST | `/api/posts/{postId}/media` | Upload post media |
| PUT | `/api/post-media/{id}` | Update media |
| DELETE | `/api/post-media/{id}` | Delete media |
| GET | `/api/posts/{slug}/related` | Get related posts |
| GET | `/api/messages/{userId}` | Get tutor messages |
| POST | `/api/messages/send` | Send tutor message |
| PUT | `/api/messages/{id}/read` | Mark message as read |
| POST | `/api/tutors/profile` | Create tutor profile |

---

## 5. Student Only APIs

These endpoints require `role:student` middleware:

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/student/dashboard` | Get student dashboard |
| GET | `/api/student/exam-attempts` | Get student's exam attempts |
| POST | `/api/student/answers/submit` | Submit student answer |
| GET | `/api/student/answers` | Get student's answers |
| GET | `/api/exam-attempts/start` | Start an exam attempt |
| POST | `/api/exam-attempts/{id}/submit` | Submit exam attempt |
| GET | `/api/exam-attempts/{id}/result` | Get exam attempt result |
| POST | `/api/exam-attempts/{id}/abandon` | Abandon exam attempt |
| GET | `/api/exam-attempts/ongoing` | Get ongoing attempts |
| GET | `/api/exam-attempts/student/{studentId}` | Get student attempts |
| GET | `/api/exam-attempts/performance/{studentId}` | Get student performance |
| GET | `/api/exam-attempts/exam/{examId}` | Get attempts for exam |
| GET | `/api/exam-attempts/statistics/{examId}` | Get exam attempt statistics |
| GET | `/api/daily-quizzes/{id}/submit` | Submit daily quiz |
| GET | `/api/student-activity-logs` | Get student activity logs |
| POST | `/api/student-activity-logs` | Create activity log |
| GET | `/api/student-activity-logs/student/{studentId}` | Get student logs |
| GET | `/api/student-activity-logs/recent` | Get recent activities |
| GET | `/api/student-activity-logs/type/{type}` | Get by activity type |
| GET | `/api/student-activity-logs/statistics` | Get activity statistics |
| GET | `/api/student-activity-logs/dashboard` | Get activity dashboard |
| GET | `/api/student-activity-logs/search` | Search activities |
| GET | `/api/student-activity-logs/date-range` | Get by date range |
| GET | `/api/student-activity-logs/session/{sessionId}` | Get by session |
| GET | `/api/student-activity-logs/student/{studentId}/summary` | Get student summary |
| GET | `/api/student-answers` | Get student answers |
| POST | `/api/student-answers` | Submit student answer |
| GET | `/api/student-answers/{student_answer}` | Get answer details |
| PUT | `/api/student-answers/{student_answer}` | Update answer |
| DELETE | `/api/student-answers/{student_answer}` | Delete answer |
| GET | `/api/student-answers/student/{studentId}` | Get student answers |
| GET | `/api/student-answers/question/{questionId}` | Get answers for question |
| GET | `/api/student-answers/exam-attempt/{examAttemptId}` | Get attempt answers |
| GET | `/api/student-answers/correct` | Get correct answers |
| GET | `/api/student-answers/incorrect` | Get incorrect answers |
| GET | `/api/student-answers/confidence/{level}` | Get by confidence |
| GET | `/api/student-answers/statistics` | Get answer statistics |
| GET | `/api/student-answers/dashboard` | Get dashboard |
| GET | `/api/student-answers/search` | Search answers |
| GET | `/api/student-answers/date-range` | Get by date range |
| GET | `/api/student-answers/student/{studentId}/performance` | Get student performance |
| GET | `/api/student-exam-preferences` | List student exam preferences |
| POST | `/api/student-exam-preferences` | Create exam preference |
| GET | `/api/student-exam-preferences/{student_exam_preference}` | Get preference |
| PUT | `/api/student-exam-preferences/{student_exam_preference}` | Update preference |
| DELETE | `/api/student-exam-preferences/{student_exam_preference}` | Delete preference |
| GET | `/api/student-exam-preferences/student/{studentId}` | Get student preferences |
| GET | `/api/student-exam-preferences/category/{categoryId}` | Get by category |
| GET | `/api/student-exam-preferences/topic/{topicId}` | Get by topic |
| GET | `/api/student-exam-preferences/difficulty/{difficulty}` | Get by difficulty |
| GET | `/api/student-exam-preferences/exam-type/{examType}` | Get by exam type |
| GET | `/api/student-exam-preferences/amount/{amount}` | Get by amount |
| GET | `/api/student-exam-preferences/statistics` | Get statistics |
| GET | `/api/student-exam-preferences/dashboard` | Get dashboard |
| GET | `/api/student-exam-preferences/search` | Search preferences |
| GET | `/api/student-exam-preferences/student/{studentId}/summary` | Get student summary |
| GET | `/api/student-scholarship-preferences` | List scholarship preferences |
| POST | `/api/student-scholarship-preferences` | Create scholarship preference |
| GET | `/api/student-scholarship-preferences/{student_scholarship_preference}` | Get preference |
| PUT | `/api/student-scholarship-preferences/{student_scholarship_preference}` | Update preference |
| DELETE | `/api/student-scholarship-preferences/{student_scholarship_preference}` | Delete preference |
| GET | `/api/student-scholarship-preferences/student/{studentId}` | Get student preferences |
| GET | `/api/student-scholarship-preferences/type/{typeId}` | Get by type |
| GET | `/api/student-scholarship-preferences/amount/{amount}` | Get by amount |
| GET | `/api/student-scholarship-preferences/education-level/{level}` | Get by education level |
| GET | `/api/student-scholarship-preferences/statistics` | Get statistics |
| GET | `/api/student-scholarship-preferences/dashboard` | Get dashboard |
| GET | `/api/student-scholarship-preferences/search` | Search preferences |
| GET | `/api/student-scholarship-preferences/student/{studentId}/summary` | Get student summary |
| GET | `/api/student-scholarship-preferences/{id}/matching-scholarships` | Get matching scholarships |

---

## 6. Multi-Role APIs

### Admin and Encoder (roles:admin,encoder)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/content/questions` | Get content questions |
| GET | `/api/content/exams` | Get content exams |
| GET | `/api/content/exam-questions` | Get content exam questions |
| GET | `/api/content/daily-quizzes` | Get content daily quizzes |
| GET | `/api/content/daily-quiz-questions` | Get content quiz questions |
| GET | `/api/content/question-options` | Get content options |
| GET | `/api/answers` | Get all answers |
| GET | `/api/exam-attempts` | Get all exam attempts |
| GET | `/api/exam-attempts/{exam_attempt}` | Get attempt details |
| GET | `/api/exam-attempts/{id}/question-analytics` | Get question analytics |

### Admin and Student (roles:admin,student)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/reports/performance` | Get performance reports |

---

## Authentication Example

```bash
# Login to get token
curl -X POST https://ofijan.barakaagroplc.com/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"email":"user@example.com","password":"password"}'

# Use token in requests
curl -X GET https://ofijan.barakaagroplc.com/api/profile \
  -H "Authorization: Bearer YOUR_ACCESS_TOKEN" \
  -H "Accept: application/json"
```

---

## Error Responses

| Status Code | Description |
|-------------|-------------|
| 401 | Unauthorized - Invalid or missing token |
| 403 | Forbidden - User doesn't have required role |
| 404 | Not Found - Resource doesn't exist |
| 422 | Validation Error - Invalid input data |
| 500 | Server Error - Internal server error |
