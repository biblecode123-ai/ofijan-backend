# Mobile API Documentation – Student App

**Base URL:** `https://ofijan.barakaagroplc.com/api`  
**Auth:** Laravel Sanctum – `Authorization: Bearer <token>`  
**Primary role:** `student`

This document extracts the **student-focused** endpoints and workflows that a mobile app should use. It is organized by feature area and cross‑references the backend routes in `routes/api.php` and the existing API docs.

---

## 1. Authentication & Session

### 1.1 Register

- **Endpoint**: `POST /register`
- **Auth**: Public
- **Body**:
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```
- **Response (simplified)**:
```json
{
  "success": true,
  "message": "Registration successful",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "student"
    },
    "token": "1|sanctum_token_here"
  }
}
```

### 1.2 Login

- **Endpoint**: `POST /login`
- **Auth**: Public
- **Body**:
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```
- **Response**: Same structure as register (user + `token`).

### 1.3 Password Reset

- **Request reset link**: `POST /forgot-password`
- **Reset password**: `POST /reset-password`

You can follow the payloads in `API_ENDPOINTS_DOCUMENTATION.md` (§2 Password Reset).

### 1.4 Current user & profile

- **Get authenticated user (lightweight)**  
  - `GET /user`
  - **Use for**: getting `id`, `role`, `is_premium`, basic relations.

- **Get full profile**  
  - `GET /profile`
  - **Use for**: profile screen – name, email, avatar, Telegram, etc.

- **Update profile**  
  - `PUT /profile`
  - **Body (example)**:
  ```json
  {
    "name": "Updated Name",
    "telegram_username": "my_telegram",
    "avatar": "https://example.com/avatar.png"
  }
  ```

- **Change password**  
  - `POST /change-password`
  - **Body**:
  ```json
  {
    "current_password": "oldPass",
    "new_password": "newPass",
    "new_password_confirmation": "newPass"
  }
  ```

### 1.5 Logout

- **Logout current device**: `POST /logout`
- **Logout all devices**: `POST /logout-all`

Mobile app should **delete the stored token** on 200 responses.

---

## 2. Exams & Attempts (Student)

### 2.1 Browse exams

There are both **public** and **authenticated** exam listings:

- **Public list** (no token – good for marketing/preview):
  - `GET /exams`
  - `GET /exams/public`
  - `GET /exams/public/categories`
  - `GET /exams/public/category/{categoryId}`
  - `GET /exams/public/{id}`
  - `GET /exams/public/{id}/questions`

- **Authenticated list for students**:
  - `GET /exams` (same endpoint, but with token – can include more data)
  - `GET /exams/available` (via multi‑role group – recommended for “Available exams” in student dashboard).
  - `GET /exam-categories` and `/exam-categories/statistics` for category filters.

For the **mobile app**, a typical pattern:

1. Show categories: `GET /exam-categories`
2. For each category, show exams: `GET /exams/category/{categoryId}` (auth) or `/exams/public/category/{categoryId}` (public).
3. On exam detail screen: `GET /exams/{id}` for metadata, `GET /exams/{id}/questions` for full question set (authenticated).

### 2.2 Start an exam attempt

There are two ways, depending on whether you treat the exam as **public** or **secured student attempt**. For the student app, **prefer the secured exam‑attempt flow**:

- **Secured start for logged‑in student**
  - **Endpoint**: `POST /exam-attempts/start`
  - **Auth**: `auth:sanctum`
  - **Body**:
  ```json
  {
    "exam_id": 1,
    "mode": "normal"
  }
  ```
  - **Response (simplified)**:
  ```json
  {
    "data": {
      "id": 15,
      "exam_id": 1,
      "student_id": 1,
      "status": "ongoing",
      "total_questions": 50
    }
  }
  ```

- **Public start** (no profile/history – less useful for the primary mobile app):
  - `POST /exams/public/{id}/start`

### 2.3 Submit answers during exam

You can either:

- submit per question (**recommended** for mobile), or  
- submit bundled on finalization (used inside submit‑attempt).

**Per‑question submission (student‑secured):**

- **Endpoint**: `POST /student/answers/submit`
- **Auth**: `role:student`
- **Body**:
```json
{
  "attempt_id": 15,
  "question_id": 42,
  "selected_option_id": 7,
  "time_taken_seconds": 30,
  "confidence_level": 4
}
```
- **Response (simplified)**:
```json
{
  "data": {
    "id": 100,
    "attempt_id": 15,
    "question_id": 42,
    "selected_option_id": 7,
    "is_correct": true,
    "points": 1
  }
}
```

### 2.4 Submit exam attempt & get result

- **Endpoint**: `POST /exam-attempts/{id}/submit`
- **Auth**: `auth:sanctum`
- **Body**:
```json
{
  "answers": [
    { "question_id": 1, "selected_option_id": 5 },
    { "question_id": 2, "selected_option_id": 8 }
  ]
}
```
- **Response (simplified)**:
```json
{
  "data": {
    "id": 15,
    "score": 42,
    "total_questions": 50,
    "correct_answers": 42,
    "accuracy_rate": 0.84,
    "time_taken": 1800,
    "status": "completed"
  }
}
```

To fetch full breakdown later:

- `GET /exam-attempts/{id}/result`

### 2.5 View my attempts & answers

- **My exam attempts**: `GET /student/exam-attempts`  
- **My answers list**: `GET /student/answers`  
- **My performance summary**: `GET /student/answers/performance`

Use these for:

- “My exams” / “History” screens
- Detailed result views and analytics.

### 2.6 Abandon / resume exams

- **Ongoing attempts**: `GET /exam-attempts/ongoing`
- **Abandon**: `POST /exam-attempts/{id}/abandon`

Use `ongoing` to show “Resume exam” cards on the dashboard.

---

## 3. Daily Quizzes & Gamification

### 3.1 Fetch daily quizzes

- **List (admin/encoder)**: `GET /daily-quizzes`  
- **Today’s quizzes (mobile‑friendly)**: `GET /daily-quizzes/today`

From mobile, call:

```http
GET /daily-quizzes/today
Authorization: Bearer <token>
```

and show the first active quiz or a list if multiple exist.

### 3.2 Load questions & submit quiz

- **Get quiz with questions**: `GET /daily-quizzes/{id}`
- **Submit full quiz**: `POST /daily-quizzes/{id}/submit`

Body example:

```json
{
  "answers": [
    { "question_id": 1, "selected_option_id": 5 },
    { "question_id": 2, "selected_option_id": 9 }
  ]
}
```

Alternatively, you can submit per‑question using:

- `POST /daily-quiz-answers`

as documented under **Daily Quiz Answers**.

### 3.3 View results & leaderboard

- **Per‑quiz leaderboard**: `GET /daily-quizzes/{id}/leaderboard`
- **My daily quiz answers (student)**: `GET /student/daily-quiz-answers`
- **Global leaderboards** (see §6 below).

---

## 4. Scholarships & Student Preferences

### 4.1 Scholarship list & details

For the mobile student experience you can treat scholarships as **public content** (no login) or authenticated.

- **Public endpoints**:
  - `GET /scholarships`
  - `GET /scholarships/{id}`

- **Authenticated (rich objects)**:
  - Same paths via `auth:sanctum` give more room for personalization in future.

### 4.2 Scholarship types

- `GET /scholarship-types`
- `GET /scholarship-types/{id}`

Use these to build filters (type chips, category dropdowns).

### 4.3 Student scholarship preferences

Student‑owned, secured endpoints:

- **Get my preferences**:
  - `GET /student/scholarship-preferences`
- **Update preferences**:
  - `POST /student-scholarship-preferences`
  - `PUT /student-scholarship-preferences/{id}`

Example body:

```json
{
  "scholarship_type_id": 1,
  "preferred_amount": 50000,
  "education_level": "bachelor",
  "field_of_study": "Engineering"
}
```

To show personalized suggestions:

- `GET /student-scholarship-preferences/{id}/matching-scholarships`

This returns scholarships that match that preference record.

---

## 5. Tutor Marketplace & Messaging

### 5.1 Public tutor discovery

No authentication required (for browse cards):

- `GET /tutors/marketplace`
- `GET /tutors`

Fields include tutor bio, hourly rate, availability, etc.

### 5.2 Student tutor profile (becoming a tutor)

Student‑secured:

- **Create tutor profile**: `POST /tutors/profile`
- **Get a tutor profile**: `GET /tutors/profile/{studentId}`

Profile create body example:

```json
{
  "grade": "Grade 10",
  "bio": "I can tutor maths and physics",
  "hourly_rate": 500,
  "is_available": true
}
```

### 5.3 Messaging

Student‑secured messaging endpoints:

- **List my messages**: `GET /messages`
- **Messages with a specific user**: `GET /messages/{userId}`
- **Send message**: `POST /messages/send`
- **Mark as read**: `PUT /messages/{id}/read`

Send body example:

```json
{
  "receiver_id": 5,
  "message": "Hello, I need help with math"
}
```

---

## 6. Leaderboards & Performance

### 6.1 Global leaderboards

Student‑accessible:

- `GET /leaderboard` – general
- `GET /leaderboard/daily`
- `GET /leaderboard/weekly`
- `GET /leaderboard/monthly`
- `GET /leaderboard/yearly`
- `GET /leaderboard/all-time`
- `GET /leaderboard/top`

Use these for leaderboard screens and badges.

### 6.2 Exam‑specific & per‑user

- **Exam leaderboard**: `GET /leaderboard/exam/{examId}`
- **My positions across leaderboards**: `GET /leaderboard/user/{userId}`

Recommended pattern:

1. After exam submission, call `GET /leaderboard/exam/{examId}` and highlight the current user.
2. On “My achievements” screen, call `GET /leaderboard/user/{userId}`.

---

## 7. Blog / Content

### 7.1 Public blog content

No auth required:

- `GET /posts`
- `GET /posts/{slug}`
- `GET /posts/featured`
- `GET /posts/{slug}/related`
- `GET /posts/{postId}/media`
- `GET /posts/{postId}/comments`
- `GET /categories`, `GET /categories/{slug}`
- `GET /tags`, `GET /tags/{slug}`

### 7.2 Authenticated interactions

Student‑secured:

- **Like/unlike**: `POST /posts/{postId}/like` (toggles like).
- **Check liked**: `GET /posts/{postId}/like/check`.
- **List likes**: `GET /posts/{postId}/likes`.
- **Add comment**: `POST /posts/{postId}/comments`.
- **Update comment**: `PUT /comments/{id}`.
- **Delete comment**: `DELETE /comments/{id}`.

Create comment body:

```json
{
  "content": "Great article!"
}
```

---

## 8. Payments, Plans & Premium

### 8.1 Public payment utilities

- `GET /payments/public-key`
- `GET /payments/verify/{reference}`
- `POST /payments/webhook` (handled by payment provider – not called from mobile).

### 8.2 Initialize payment (Chapa)

There are two flows:

1. **Generic payment initialization** – `POST /payments/initialize`  
2. **Subscription‑oriented flow** – `POST /payments/initiate` plus proof uploads.

For a simple first version, use:

- **Endpoint**: `POST /payments/initialize`
- **Auth**: `auth:sanctum`
- **Body example** (from `API_ENDPOINTS_DOCUMENTATION.md`):
```json
{
  "amount": 1000,
  "currency": "ETB",
  "email": "user@example.com",
  "callback_url": "myapp://payments/callback"
}
```
- **Response (simplified)**:
```json
{
  "data": {
    "checkout_url": "https://chapa.co/pay/...",
    "reference": "CHAPA-REF-123"
  }
}
```

Mobile should open `checkout_url` in a browser/webview and then:

- Poll `GET /payments/verify/{reference}` or
- Show status from `GET /user/payments` and `GET /subscriptions/my`.

### 8.3 Subscription‑oriented endpoints

- **Initiate payment**: `POST /payments/initiate`
- **Upload proof (manual payments)**: `POST /payments/upload-proof`
- **My payments**: `GET /payments/my` or `GET /user/payments`
- **My subscription**: `GET /subscriptions/my`
- **Plans (public)**: `GET /plans`

Use `GET /user` or `/profile` to read:

- `is_premium`
- `premium_expires_at`

and gate premium‑only features in the mobile UI.

---

## 9. Notifications & Activity

### 9.1 In‑app notifications

Student‑accessible:

- `GET /notifications` – list
- `GET /notifications/unread-count`
- `PUT /notifications/{id}/mark-as-read`
- `PUT /notifications/mark-all-as-read`
- `DELETE /notifications/{id}`

Typical mobile pattern:

1. On app start / foreground, call `GET /notifications/unread-count` for badge.
2. On notification screen open, call `GET /notifications`.
3. Mark items read when opened.

### 9.2 Activity logs

Two layers:

- **Student‑convenience endpoints**:
  - `GET /student/activities`
  - `GET /student/activities/summary`

- **General logging endpoints (used by client)**:
  - `POST /activities/log`
  - `GET /activities/recent`
  - `GET /activities/student/{studentId}`
  - `GET /activities/type/{type}`

Mobile can optionally log events such as:

```json
{
  "activity_type": "exam_start",
  "description": "Started Mathematics Practice Exam",
  "reference_id": 1
}
```

---

## 10. Exam & Scholarship Preferences

### 10.1 Exam preferences (personalization)

Student‑secured endpoints:

- `GET /student/exam-preferences`
- `GET /student/exam-preferences/summary`

Admin/encoder‑side reporting endpoints exist, but mobile only needs the **“my preferences”** view and basic update:

- `POST /student-exam-preferences`
- `PUT /student-exam-preferences/{id}`

Example body:

```json
{
  "preferred_difficulty": "medium",
  "preferred_topics": [1, 2, 3],
  "preferred_time_limit": 60
}
```

Use these to customize:

- “Recommended exams”
- “Study suggestions” sections.

### 10.2 Scholarship preferences

See §4.3 for endpoints; they mirror exam preferences but for scholarships.

---

## 11. Delta Sync (Mobile Optimization)

Delta sync endpoints are designed specifically for mobile:

- `POST /exams/sync`
- `POST /competitions/sync`
- `POST /submissions/sync`
- `POST /notifications/sync`
- `GET /sync/status`

Typical usage pattern:

```json
POST /exams/sync
{
  "last_synced_at": "2026-03-31T00:00:00Z"
}
```

Response will include **only changed/new** records since `last_synced_at`.  
Store the latest timestamp on device and reuse for the next sync call.

---

## 12. End‑to‑End Mobile Flows (Student)

### 12.1 Exam flow

1. `POST /login` → store `token`.
2. `GET /exam-categories` → build filters.
3. `GET /exams/available` or `GET /exams` → list exams.
4. `GET /exams/{id}` and `GET /exams/{id}/questions` → exam detail.
5. `POST /exam-attempts/start` → create attempt.
6. Loop per question: `POST /student/answers/submit`.
7. Finalize: `POST /exam-attempts/{id}/submit`.
8. Show result: `GET /exam-attempts/{id}/result`.
9. Show ranking: `GET /leaderboard/exam/{examId}`.

### 12.2 Daily quiz flow

1. `GET /daily-quizzes/today`.
2. `GET /daily-quizzes/{id}` for questions.
3. Submit answers via `POST /daily-quizzes/{id}/submit` (or `POST /daily-quiz-answers` per question).
4. Show quiz leaderboard: `GET /daily-quizzes/{id}/leaderboard`.
5. “My daily results”: `GET /student/daily-quiz-answers`.

### 12.3 Scholarships & notifications

1. `GET /scholarships` + filters from `GET /scholarship-types`.
2. Detail: `GET /scholarships/{id}`.
3. Manage preferences: `GET /student/scholarship-preferences`, `POST /student-scholarship-preferences`.
4. Personalized matches: `GET /student-scholarship-preferences/{id}/matching-scholarships`.
5. Alerts: `GET /notifications`, `GET /notifications/unread-count`.

### 12.4 Tutor marketplace & messaging

1. Browse tutors: `GET /tutors/marketplace`.
2. Detail: `GET /tutors/{id}` (from `GET /tutors` listing).
3. If student is also a tutor, manage profile: `POST /tutors/profile`, `GET /tutors/profile/{studentId}`.
4. Messaging:
   - List: `GET /messages`.
   - Conversation: `GET /messages/{userId}`.
   - Send: `POST /messages/send`.
   - Read: `PUT /messages/{id}/read`.

### 12.5 Payments & premium

1. Show plans: `GET /plans`.
2. Initialize payment: `POST /payments/initialize`.
3. Open external Chapa checkout URL.
4. Backend receives webhook `POST /payments/webhook`.
5. Mobile polls:
   - `GET /payments/verify/{reference}` or
   - `GET /subscriptions/my` and `GET /user/payments`.
6. On success, gate premium features using `user.is_premium` and `user.premium_expires_at`.

### 12.6 Blog/content

1. List: `GET /posts`, `GET /posts/featured`.
2. Detail: `GET /posts/{slug}`, `GET /posts/{postId}/media`.
3. Comments: `GET /posts/{postId}/comments`, `POST /posts/{postId}/comments`.
4. Likes: `POST /posts/{postId}/like`, `GET /posts/{postId}/like/check`.

---

## 13. Identified Gaps / Notes for Backend

- **Public vs auth for scholarships**:  
  Routes mark `/scholarships` as public read, while some docs assume auth. This is fine for mobile; just be aware that scholarship listing is not tied to a logged‑in student unless you use preferences or additional filters.

- **Exam taking via “public exams” vs secured attempts**:  
  Both flows exist (`/exams/public/...` and `/exam-attempts/...`). For a student app you should **standardize on the secured attempt flow** (`ExamAttemptController`) to keep analytics and preferences consistent.

- **Overlapping endpoints**:  
  Some admin/encoder endpoints (e.g., for questions, statistics) are not needed in the student app and should **not be called** from mobile to avoid leaking privileged data.

- **Google login**:  
  Google OAuth endpoints exist (`/auth/google*`), but the mobile‑specific token exchange isn’t documented separately. If you plan to add Google sign‑in from mobile, we should extend the docs with a mobile‑friendly OAuth/token exchange flow.

