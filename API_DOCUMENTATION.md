# Ofijan API Documentation

**Base URL:** `https://ofijan.barakaagroplc.com/api`

---

## Table of Contents

1. [Authentication](#authentication)
2. [Public Exam Endpoints](#public-exam-endpoints)
3. [Tutor Endpoints](#tutor-endpoints)
4. [Blog/Posts Public Endpoints](#blogposts-public-endpoints)
5. [Category Endpoints](#category-endpoints)
6. [Tag Endpoints](#tag-endpoints)
7. [Post Media Endpoints](#post-media-endpoints)
8. [Comment Endpoints](#comment-endpoints)
9. [User Profile Endpoints](#user-profile-endpoints)
10. [Student Endpoints](#student-endpoints)
11. [Encoder Endpoints](#encoder-endpoints)
12. [Admin User Management](#admin-user-management)
13. [Admin Exam Categories](#admin-exam-categories)
14. [Admin Topics](#admin-topics)
15. [Admin Questions](#admin-questions)
16. [Admin Question Options](#admin-question-options)
17. [Admin Exams](#admin-exams)
18. [Admin Exam Questions](#admin-exam-questions)
19. [Admin Daily Quizzes](#admin-daily-quizzes)
20. [Admin Daily Quiz Questions](#admin-daily-quiz-questions)
21. [Admin Daily Quiz Answers](#admin-daily-quiz-answers)
22. [Admin Scholarship Types](#admin-scholarship-types)
23. [Admin Scholarships](#admin-scholarships)
24. [Admin Telegram Campaigns](#admin-telegram-campaigns)
25. [Admin Telegram Notifications](#admin-telegram-notifications)
26. [Admin Ads](#admin-ads)
27. [Admin Leaderboard](#admin-leaderboard)
28. [Admin Feedback](#admin-feedback)
29. [Admin Student Activity Logs](#admin-student-activity-logs)
30. [Admin Student Answers](#admin-student-answers)
31. [Admin Student Exam Preferences](#admin-student-exam-preferences)
32. [Admin Student Scholarship Preferences](#admin-student-scholarship-preferences)
33. [Admin/Encoder Content Endpoints](#adminencoder-content-endpoints)
34. [Admin/Student Exam Attempts](#adminstudent-exam-attempts)
35. [All Authenticated Users - General](#all-authenticated-users---general)
36. [All Authenticated Users - Blog](#all-authenticated-users---blog)
37. [Admin/Encoder Blog Management](#adminencoder-blog-management)
38. [Google OAuth](#google-oauth)
39. [Payment Endpoints](#payment-endpoints)
40. [Feature Settings (Public)](#feature-settings-public)
41. [Admin Feature Settings](#admin-feature-settings)
42. [Admin Payment Settings](#admin-payment-settings)

---

## Payment Endpoints

### GET /payments/public-key
Get Chapa public key for frontend integration.

**Full URL:** `https://ofijan.barakaagroplc.com/api/payments/public-key`

**Authentication:** Not required

**Example Response:**
```json
{
    "success": true,
    "data": {
        "public_key": "CHAPUBK_TEST-xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx"
    }
}
```

---

### POST /payments/initialize
Initialize a payment with Chapa.

**Full URL:** `https://ofijan.barakaagroplc.com/api/payments/initialize`

**Authentication:** Required (Bearer token)

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| payment_type | string | Yes | Type of payment (premium_monthly, premium_yearly, premium_subscription) |
| callback_url | string | No | URL to redirect after payment |

**Example Request:**
```json
{
    "payment_type": "premium_monthly",
    "callback_url": "https://example.com/payment/callback"
}
```

**Example Response:**
```json
{
    "success": true,
    "message": "Payment initialized successfully",
    "data": {
        "payment_id": 1,
        "reference": "EPSDK-20260312ABC123",
        "checkout_url": "https://checkout.chapa.co/EPSDK-20260312ABC123",
        "amount": 299,
        "currency": "ETB"
    }
}
```

---

### GET /payments/verify/{reference}
Verify payment status by reference.

**Full URL:** `https://ofijan.barakaagroplc.com/api/payments/verify/{reference}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| reference | string | Yes | Payment reference code |

**Authentication:** Not required

**Example Response:**
```json
{
    "success": true,
    "message": "Payment verified successfully",
    "data": {
        "id": 1,
        "reference": "EPSDK-20260312ABC123",
        "amount": 299,
        "currency": "ETB",
        "status": "completed",
        "payment_type": "premium_monthly",
        "customer_id": 5,
        "created_at": "2026-03-12T10:00:00Z"
    }
}
```

---

### POST /payments/webhook
Handle Chapa webhook callback.

**Full URL:** `https://ofijan.barakaagroplc.com/api/payments/webhook`

**Authentication:** Not required (uses webhook secret for verification)

**Example Request Body:**
```json
{
    "event": "payment.completed",
    "data": {
        "reference": "EPSDK-20260312ABC123",
        "status": "success",
        "amount": 299,
        "currency": "ETB"
    }
}
```

**Example Response:**
```json
{
    "success": true,
    "message": "Webhook processed successfully"
}
```

---

### GET /user/payments
Get authenticated user's payment history.

**Full URL:** `https://ofijan.barakaagroplc.com/api/user/payments`

**Authentication:** Required (Bearer token)

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| per_page | integer | No | Items per page (default: 15) |
| status | string | No | Filter by status (pending, completed, failed) |

**Example Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "reference": "EPSDK-20260312ABC123",
            "amount": 299,
            "currency": "ETB",
            "status": "completed",
            "payment_type": "premium_monthly",
            "created_at": "2026-03-12T10:00:00Z"
        }
    ],
    "meta": {
        "current_page": 1,
        "last_page": 1,
        "per_page": 15,
        "total": 1
    }
}
```

---

## Feature Settings (Public)

### GET /features/active
Get all active features with their access type.

**Full URL:** `https://ofijan.barakaagroplc.com/api/features/active`

**Authentication:** Not required

**Example Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "feature_name": "gaming_mode",
            "display_name": "Gaming Mode",
            "description": "Access to gaming mode features",
            "is_active": true,
            "is_premium": true,
            "access_type": "premium"
        },
        {
            "id": 2,
            "feature_name": "daily_quiz",
            "display_name": "Daily Quiz",
            "description": "Access to daily quiz",
            "is_active": true,
            "is_premium": true,
            "access_type": "premium"
        },
        {
            "id": 3,
            "feature_name": "exam_statistics",
            "display_name": "Exam Statistics",
            "description": "View detailed exam statistics",
            "is_active": true,
            "is_premium": false,
            "access_type": "free"
        }
    ]
}
```

---

### GET /features/{feature_name}
Check status of a specific feature.

**Full URL:** `https://ofijan.barakaagroplc.com/api/features/{feature_name}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| feature_name | string | Yes | Feature identifier (e.g., gaming_mode, daily_quiz) |

**Authentication:** Not required

**Example Response:**
```json
{
    "success": true,
    "data": {
        "feature_name": "daily_quiz",
        "display_name": "Daily Quiz",
        "is_active": true,
        "is_premium": true,
        "access_type": "premium"
    }
}
```

---

## Admin Feature Settings

### GET /admin/feature-settings
Get all feature settings (Admin only).

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/feature-settings`

**Authentication:** Required (Bearer token, role: admin)

**Example Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "feature_name": "gaming_mode",
            "display_name": "Gaming Mode",
            "description": "Access to gaming mode features",
            "is_active": true,
            "is_premium": true,
            "created_at": "2026-03-12T08:00:00Z",
            "updated_at": "2026-03-12T08:00:00Z"
        }
    ]
}
```

---

### POST /admin/feature-settings
Create a new feature setting (Admin only).

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/feature-settings`

**Authentication:** Required (Bearer token, role: admin)

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| feature_name | string | Yes | Unique feature identifier |
| display_name | string | Yes | Human-readable name |
| description | string | No | Feature description |
| is_active | boolean | No | Whether feature is active (default: true) |
| is_premium | boolean | No | Whether feature requires premium (default: false) |

**Example Request:**
```json
{
    "feature_name": "new_feature",
    "display_name": "New Feature",
    "description": "Description of new feature",
    "is_active": true,
    "is_premium": true
}
```

**Example Response:**
```json
{
    "success": true,
    "message": "Feature setting created successfully",
    "data": {
        "id": 8,
        "feature_name": "new_feature",
        "display_name": "New Feature",
        "description": "Description of new feature",
        "is_active": true,
        "is_premium": true,
        "created_at": "2026-03-12T10:00:00Z"
    }
}
```

---

### PUT /admin/feature-settings/{id}
Update a feature setting (Admin only).

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/feature-settings/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Feature setting ID |

**Authentication:** Required (Bearer token, role: admin)

**Example Request:**
```json
{
    "display_name": "Updated Name",
    "description": "Updated description",
    "is_active": false
}
```

---

### DELETE /admin/feature-settings/{id}
Delete a feature setting (Admin only).

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/feature-settings/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Feature setting ID |

**Authentication:** Required (Bearer token, role: admin)

**Example Response:**
```json
{
    "success": true,
    "message": "Feature setting deleted successfully"
}
```

---

### POST /admin/feature-settings/{id}/toggle
Toggle feature active status (Admin only).

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/feature-settings/{id}/toggle`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Feature setting ID |

**Authentication:** Required (Bearer token, role: admin)

**Example Response:**
```json
{
    "success": true,
    "message": "Feature toggled successfully",
    "data": {
        "id": 1,
        "feature_name": "gaming_mode",
        "is_active": false,
        "is_premium": true
    }
}
```

---

### POST /admin/feature-settings/{id}/set-premium
Set feature as premium (Admin only).

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/feature-settings/{id}/set-premium`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Feature setting ID |

**Authentication:** Required (Bearer token, role: admin)

**Example Response:**
```json
{
    "success": true,
    "message": "Feature set to premium successfully",
    "data": {
        "id": 1,
        "feature_name": "gaming_mode",
        "is_premium": true,
        "access_type": "premium"
    }
}
```

---

### POST /admin/feature-settings/{id}/set-free
Set feature as free (Admin only).

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/feature-settings/{id}/set-free`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Feature setting ID |

**Authentication:** Required (Bearer token, role: admin)

**Example Response:**
```json
{
    "success": true,
    "message": "Feature set to free successfully",
    "data": {
        "id": 3,
        "feature_name": "exam_statistics",
        "is_premium": false,
        "access_type": "free"
    }
}
```

---

### POST /admin/feature-settings/seed-defaults
Seed default feature settings (Admin only).

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/feature-settings/seed-defaults`

**Authentication:** Required (Bearer token, role: admin)

**Example Response:**
```json
{
    "success": true,
    "message": "Default feature settings seeded successfully",
    "data": {
        "created": 7,
        "updated": 0
    }
}
```

---

## Admin Payment Settings

### GET /admin/payment-settings
Get all payment settings (Admin only).

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/payment-settings`

**Authentication:** Required (Bearer token, role: admin)

**Example Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "payment_type": "premium_monthly",
            "display_name": "Premium Monthly",
            "description": "Monthly premium subscription",
            "amount": 299,
            "currency": "ETB",
            "duration_days": 30,
            "is_active": true,
            "created_at": "2026-03-12T08:00:00Z"
        },
        {
            "id": 2,
            "payment_type": "premium_yearly",
            "display_name": "Premium Yearly",
            "description": "Yearly premium subscription",
            "amount": 2499,
            "currency": "ETB",
            "duration_days": 365,
            "is_active": true,
            "created_at": "2026-03-12T08:00:00Z"
        }
    ]
}
```

---

### POST /admin/payment-settings
Create a new payment setting (Admin only).

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/payment-settings`

**Authentication:** Required (Bearer token, role: admin)

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| payment_type | string | Yes | Unique payment type identifier |
| display_name | string | Yes | Human-readable name |
| description | string | No | Payment description |
| amount | numeric | Yes | Payment amount |
| currency | string | No | Currency code (default: ETB) |
| duration_days | integer | No | Subscription duration in days |
| is_active | boolean | No | Whether payment option is active (default: true) |

**Example Request:**
```json
{
    "payment_type": "premium_quarterly",
    "display_name": "Premium Quarterly",
    "description": "Quarterly premium subscription",
    "amount": 799,
    "currency": "ETB",
    "duration_days": 90,
    "is_active": true
}
```

**Example Response:**
```json
{
    "success": true,
    "message": "Payment setting created successfully",
    "data": {
        "id": 3,
        "payment_type": "premium_quarterly",
        "display_name": "Premium Quarterly",
        "description": "Quarterly premium subscription",
        "amount": 799,
        "currency": "ETB",
        "duration_days": 90,
        "is_active": true,
        "created_at": "2026-03-12T10:00:00Z"
    }
}
```

---

### PUT /admin/payment-settings/{id}
Update a payment setting (Admin only).

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/payment-settings/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Payment setting ID |

**Authentication:** Required (Bearer token, role: admin)

**Example Request:**
```json
{
    "amount": 349,
    "is_active": false
}
```

**Example Response:**
```json
{
    "success": true,
    "message": "Payment setting updated successfully",
    "data": {
        "id": 1,
        "payment_type": "premium_monthly",
        "display_name": "Premium Monthly",
        "amount": 349,
        "is_active": false
    }
}
```

---

### DELETE /admin/payment-settings/{id}
Delete a payment setting (Admin only).

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/payment-settings/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Payment setting ID |

**Authentication:** Required (Bearer token, role: admin)

**Example Response:**
```json
{
    "success": true,
    "message": "Payment setting deleted successfully"
}
```

---

## Authentication

### POST /register
Register a new user account.

**Full URL:** `https://ofijan.barakaagroplc.com/api/register`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| name | string | Yes | User's full name |
| email | string | Yes | User's email address |
| password | string | Yes | User's password (min 8 characters) |
| password_confirmation | string | Yes | Confirm password |
| role | string | No | User role (student, encoder, admin) |

**Example Request:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "student"
}
```

**Example Response:**
```json
{
    "success": true,
    "message": "User registered successfully",
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "role": "student",
        "created_at": "2026-03-12T08:00:00Z"
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
}
```

---

### POST /login
Authenticate a user and get an access token.

**Full URL:** `https://ofijan.barakaagroplc.com/api/login`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| email | string | Yes | User's email address |
| password | string | Yes | User's password |

**Example Request:**
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Example Response:**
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
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
    }
}
```

---

### POST /forgot-password
Send a password reset link to the user's email.

**Full URL:** `https://ofijan.barakaagroplc.com/api/forgot-password`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| email | string | Yes | User's registered email |

**Example Request:**
```json
{
    "email": "john@example.com"
}
```

**Example Response:**
```json
{
    "message": "We have emailed your password reset link to your registered email address!"
}
```

**Rate Limit:** 5 requests per minute

---

### POST /reset-password
Reset user password using the reset token.

**Full URL:** `https://ofijan.barakaagroplc.com/api/reset-password`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| email | string | Yes | User's registered email |
| password | string | Yes | New password (min 8 characters) |
| password_confirmation | string | Yes | Confirm new password |
| token | string | Yes | Password reset token from email |

**Example Request:**
```json
{
    "email": "john@example.com",
    "password": "newpassword123",
    "password_confirmation": "newpassword123",
    "token": "reset_token_from_email"
}
```

**Rate Limit:** 10 requests per minute

---

## Public Exam Endpoints

### GET /exams/public
Get all available public exams.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/public`

**Authentication:** Not required

**Example Response:**
```json
{
    "exams": [
        {
            "id": 1,
            "exam_title": "Grade 12 Mathematics",
            "exam_type": "test",
            "total_time": 60,
            "points_per_question": 1,
            "category": {
                "id": 1,
                "category_name": "Mathematics"
            },
            "question_count": 50,
            "created_at": "2026-03-10T08:00:00Z"
        }
    ]
}
```

---

### GET /exams/public/categories
Get all exam categories.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/public/categories`

**Authentication:** Not required

---

### GET /exams/public/category/{categoryId}
Get exams by category.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/public/category/{categoryId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| categoryId | integer | Yes | Category ID |

**Authentication:** Not required

---

### GET /exams/public/{id}
Get details of a specific public exam.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/public/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Exam ID |

**Authentication:** Not required

---

### GET /exams/public/{id}/questions
Get questions for a specific exam (with limit enforcement).

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/public/{id}/questions`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Exam ID |

**Authentication:** Not required

---

### POST /exams/public/{id}/start
Start an exam attempt.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/public/{id}/start`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Exam ID |
| mode | string | No | Exam mode (study, test, gaming) |

**Authentication:** Optional (guest users supported)

---

### POST /exams/public/attempt/{id}/submit
Submit an exam attempt.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/public/attempt/{id}/submit`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Attempt ID |
| answers | array | No | Array of answers |
| answers[].question_id | integer | Yes | Question ID |
| answers[].selected_option_id | integer | No | Selected option ID |
| answers[].answer_text | string | No | Answer text (for essay) |
| time_taken | integer | No | Time taken in seconds |

**Authentication:** Optional

---

## Tutor Endpoints

### GET /tutors/marketplace
Get tutor marketplace.

**Full URL:** `https://ofijan.barakaagroplc.com/api/tutors/marketplace`

**Authentication:** Not required

---

### GET /tutors
Get all tutors.

**Full URL:** `https://ofijan.barakaagroplc.com/api/tutors`

**Authentication:** Not required

---

## Blog/Posts Public Endpoints

### GET /posts
Get all published posts.

**Full URL:** `https://ofijan.barakaagroplc.com/api/posts`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| status | string | No | Filter by status (draft, published) |
| category | string | No | Filter by category slug |
| tag | string | No | Filter by tag slug |
| featured | boolean | No | Get featured posts only |
| sort | string | No | Sort field (published_at, created_at) |
| order | string | No | Sort order (asc, desc) |
| per_page | integer | No | Items per page (default: 15) |

**Authentication:** Not required

---

### GET /posts/{slug}
Get a single post by slug.

**Full URL:** `https://ofijan.barakaagroplc.com/api/posts/{slug}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| slug | string | Yes | Post slug |

**Authentication:** Not required

---

### GET /posts/featured
Get featured posts for homepage.

**Full URL:** `https://ofijan.barakaagroplc.com/api/posts/featured`

**Authentication:** Not required

---

### GET /posts/{slug}/related
Get related posts.

**Full URL:** `https://ofijan.barakaagroplc.com/api/posts/{slug}/related`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| slug | string | Yes | Post slug |

**Authentication:** Not required

---

## Category Endpoints

### GET /categories
Get all blog categories.

**Full URL:** `https://ofijan.barakaagroplc.com/api/categories`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| sort | string | No | Sort field (name, created_at) |
| order | string | No | Sort order (asc, desc) |
| per_page | integer | No | Items per page |

**Authentication:** Not required

---

### GET /categories/{slug}
Get category by slug with posts.

**Full URL:** `https://ofijan.barakaagroplc.com/api/categories/{slug}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| slug | string | Yes | Category slug |

**Authentication:** Not required

---

## Tag Endpoints

### GET /tags
Get all blog tags.

**Full URL:** `https://ofijan.barakaagroplc.com/api/tags`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| sort | string | No | Sort field (name, created_at) |
| order | string | No | Sort order (asc, desc) |
| per_page | integer | No | Items per page |

**Authentication:** Not required

---

### GET /tags/{slug}
Get tag by slug with posts.

**Full URL:** `https://ofijan.barakaagroplc.com/api/tags/{slug}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| slug | string | Yes | Tag slug |

**Authentication:** Not required

---

## Post Media Endpoints

### GET /posts/{postId}/media
Get media for a post.

**Full URL:** `https://ofijan.barakaagroplc.com/api/posts/{postId}/media`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| postId | integer | Yes | Post ID |

**Authentication:** Not required

---

## Comment Endpoints

### GET /posts/{postId}/comments
Get comments for a post.

**Full URL:** `https://ofijan.barakaagroplc.com/api/posts/{postId}/comments`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| postId | integer | Yes | Post ID |
| per_page | integer | No | Items per page (default: 15) |

**Authentication:** Not required

---

## User Profile Endpoints

### GET /profile
Get the authenticated user's profile.

**Full URL:** `https://ofijan.barakaagroplc.com/api/profile`

**Authentication:** Required (Bearer token)

---

### PUT /profile
Update the authenticated user's profile.

**Full URL:** `https://ofijan.barakaagroplc.com/api/profile`

**Authentication:** Required (Bearer token)

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| name | string | No | User's full name |
| email | string | No | User's email |
| telegram_username | string | No | Telegram username |
| telegram_chat_id | string | No | Telegram chat ID |

---

### POST /change-password
Change the current user's password.

**Full URL:** `https://ofijan.barakaagroplc.com/api/change-password`

**Authentication:** Required (Bearer token)

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| current_password | string | Yes | Current password |
| password | string | Yes | New password |
| password_confirmation | string | Yes | Confirm new password |

---

### POST /logout
Logout the current user.

**Full URL:** `https://ofijan.barakaagroplc.com/api/logout`

**Authentication:** Required (Bearer token)

---

### POST /logout-all
Logout from all devices.

**Full URL:** `https://ofijan.barakaagroplc.com/api/logout-all`

**Authentication:** Required (Bearer token)

---

## Student Endpoints

### GET /student/dashboard
Access student dashboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student/dashboard`

**Authentication:** Required (Bearer token, role: student)

---

### GET /student/exam-attempts
Get student's exam attempts.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student/exam-attempts`

**Authentication:** Required (Bearer token, role: student)

---

### GET /student/answers
Get student's answers.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student/answers`

**Authentication:** Required (Bearer token, role: student)

---

### POST /student/answers/submit
Submit student answer.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student/answers/submit`

**Authentication:** Required (Bearer token, role: student)

---

### POST /tutors/profile
Create tutor profile.

**Full URL:** `https://ofijan.barakaagroplc.com/api/tutors/profile`

**Authentication:** Required (Bearer token, role: student)

---

### GET /tutors/profile/{studentId}
Get tutor profile.

**Full URL:** `https://ofijan.barakaagroplc.com/api/tutors/profile/{studentId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| studentId | integer | Yes | Student ID |

**Authentication:** Required (Bearer token)

---

### GET /messages/{userId}
Get messages.

**Full URL:** `https://ofijan.barakaagroplc.com/api/messages/{userId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| userId | integer | Yes | User ID |

**Authentication:** Required (Bearer token)

---

### POST /messages/send
Send a message.

**Full URL:** `https://ofijan.barakaagroplc.com/api/messages/send`

**Authentication:** Required (Bearer token)

---

### PUT /messages/{id}/read
Mark message as read.

**Full URL:** `https://ofijan.barakaagroplc.com/api/messages/{id}/read`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Message ID |

**Authentication:** Required (Bearer token)

---

## Encoder Endpoints

### GET /encoder/dashboard
Access encoder dashboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/encoder/dashboard`

**Authentication:** Required (Bearer token, role: encoder)

---

### GET /questions
Get all questions (Encoder).

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions`

**Authentication:** Required (Bearer token, role: encoder)

---

### POST /questions
Create a new question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions`

**Authentication:** Required (Bearer token, role: encoder)

---

### PUT /questions/{id}
Update a question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Question ID |

**Authentication:** Required (Bearer token, role: encoder)

---

### DELETE /questions/{id}
Delete a question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Question ID |

**Authentication:** Required (Bearer token, role: encoder)

---

### GET /question-options
Get all question options (Encoder).

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options`

**Authentication:** Required (Bearer token, role: encoder)

---

### POST /question-options
Create a new question option.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options`

**Authentication:** Required (Bearer token, role: encoder)

---

### PUT /question-options/{id}
Update a question option.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Question Option ID |

**Authentication:** Required (Bearer token, role: encoder)

---

### DELETE /question-options/{id}
Delete a question option.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Question Option ID |

**Authentication:** Required (Bearer token, role: encoder)

---

### GET /exams
Get all exams (Encoder).

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams`

**Authentication:** Required (Bearer token, role: encoder)

---

### POST /exams
Create a new exam.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams`

**Authentication:** Required (Bearer token, role: encoder)

---

### PUT /exams/{id}
Update an exam.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Exam ID |

**Authentication:** Required (Bearer token, role: encoder)

---

### DELETE /exams/{id}
Delete an exam.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Exam ID |

**Authentication:** Required (Bearer token, role: encoder)

---

### GET /exam-questions
Get all exam questions (Encoder).

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-questions`

**Authentication:** Required (Bearer token, role: encoder)

---

### POST /exam-questions
Create exam question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-questions`

**Authentication:** Required (Bearer token, role: encoder)

---

### PUT /exam-questions/{id}
Update exam question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-questions/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Exam Question ID |

**Authentication:** Required (Bearer token, role: encoder)

---

### DELETE /exam-questions/{id}
Delete exam question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-questions/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Exam Question ID |

**Authentication:** Required (Bearer token, role: encoder)

---

### GET /daily-quizzes
Get all daily quizzes (Encoder).

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes`

**Authentication:** Required (Bearer token, role: encoder)

---

### POST /daily-quizzes
Create daily quiz.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes`

**Authentication:** Required (Bearer token, role: encoder)

---

### PUT /daily-quizzes/{id}
Update daily quiz.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Daily Quiz ID |

**Authentication:** Required (Bearer token, role: encoder)

---

### DELETE /daily-quizzes/{id}
Delete daily quiz.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Daily Quiz ID |

**Authentication:** Required (Bearer token, role: encoder)

---

### GET /daily-quiz-questions
Get all daily quiz questions (Encoder).

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quiz-questions`

**Authentication:** Required (Bearer token, role: encoder)

---

### POST /daily-quiz-questions
Create daily quiz question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quiz-questions`

**Authentication:** Required (Bearer token, role: encoder)

---

### GET /exam-attempts
Get all exam attempts.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-attempts`

**Authentication:** Required (Bearer token, role: encoder)

---

### GET /answers
Get all student answers.

**Full URL:** `https://ofijan.barakaagroplc.com/api/answers`

**Authentication:** Required (Bearer token, role: encoder)

---

### GET /exam-attempts/student/{studentId}
Get exam attempts for a student.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-attempts/student/{studentId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| studentId | integer | Yes | Student ID |

**Authentication:** Required (Bearer token, role: encoder)

---

### GET /exam-attempts/exam/{examId}
Get exam attempts for an exam.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-attempts/exam/{examId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| examId | integer | Yes | Exam ID |

**Authentication:** Required (Bearer token, role: encoder)

---

### GET /exam-attempts/ongoing
Get ongoing exam attempts.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-attempts/ongoing`

**Authentication:** Required (Bearer token, role: encoder)

---

### GET /exam-attempts/statistics/{examId}
Get exam statistics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-attempts/statistics/{examId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| examId | integer | Yes | Exam ID |

**Authentication:** Required (Bearer token, role: encoder)

---

### GET /exam-attempts/performance/{studentId}
Get student performance.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-attempts/performance/{studentId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| studentId | integer | Yes | Student ID |

**Authentication:** Required (Bearer token, role: encoder)

---

### POST /exam-attempts/start
Start an exam.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-attempts/start`

**Authentication:** Required (Bearer token, role: encoder)

---

### POST /exam-attempts/{id}/submit
Submit an exam attempt.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-attempts/{id}/submit`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Attempt ID |

**Authentication:** Required (Bearer token, role: encoder)

---

### POST /exam-attempts/{id}/abandon
Abandon an exam attempt.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-attempts/{id}/abandon`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Attempt ID |

**Authentication:** Required (Bearer token, role: encoder)

---

### GET /exam-attempts/{id}/result
Get exam attempt result.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-attempts/{id}/result`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Attempt ID |

**Authentication:** Required (Bearer token, role: encoder)

---

## Admin User Management

### GET /users
Get all users.

**Full URL:** `https://ofijan.barakaagroplc.com/api/users`

**Authentication:** Required (Bearer token, role: admin)

---

### POST /users
Create a new user.

**Full URL:** `https://ofijan.barakaagroplc.com/api/users`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /users/{id}
Get user details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/users/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | User ID |

**Authentication:** Required (Bearer token, role: admin)

---

### PUT /users/{id}
Update user.

**Full URL:** `https://ofijan.barakaagroplc.com/api/users/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | User ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /users/{id}
Delete user.

**Full URL:** `https://ofijan.barakaagroplc.com/api/users/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | User ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /admin/dashboard
Access admin dashboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/dashboard`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /admin/stats
Get system statistics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/stats`

**Authentication:** Required (Bearer token, role: admin)

---

## Admin Exam Categories

### GET /exam-categories
Get all exam categories.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-categories`

**Authentication:** Required (Bearer token)

---

### POST /exam-categories
Create exam category.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-categories`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /exam-categories/{id}
Get exam category details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-categories/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Category ID |

**Authentication:** Required (Bearer token)

---

### PUT /exam-categories/{id}
Update exam category.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-categories/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Category ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /exam-categories/{id}
Delete exam category.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-categories/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Category ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /exam-categories/statistics
Get exam category statistics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-categories/statistics`

**Authentication:** Required (Bearer token)

---

### GET /exam-categories/search
Search exam categories.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-categories/search`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| q | string | No | Search query |

**Authentication:** Required (Bearer token)

---

### GET /exam-categories/name/{name}
Get exam category by name.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-categories/name/{name}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| name | string | Yes | Category name |

**Authentication:** Required (Bearer token)

---

### GET /exam-categories/topics-questions
Get categories with topics and questions.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-categories/topics-questions`

**Authentication:** Required (Bearer token)

---

### GET /exam-categories/exams-questions
Get categories with exams and questions.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-categories/exams-questions`

**Authentication:** Required (Bearer token)

---

### GET /exam-categories/available-exams
Get categories with available exams.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-categories/available-exams`

**Authentication:** Required (Bearer token)

---

### GET /exam-categories/dashboard
Get exam category dashboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-categories/dashboard`

**Authentication:** Required (Bearer token)

---

### GET /exam-categories/{id}/statistics
Get performance statistics for category.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-categories/{id}/statistics`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Category ID |

**Authentication:** Required (Bearer token)

---

## Admin Topics

### GET /topics
Get all topics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics`

**Authentication:** Required (Bearer token)

---

### POST /topics
Create a new topic.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /topics/{id}
Get topic details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Topic ID |

**Authentication:** Required (Bearer token)

---

### PUT /topics/{id}
Update topic.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Topic ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /topics/{id}
Delete topic.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Topic ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /topics/category/{categoryId}
Get topics by category.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics/category/{categoryId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| categoryId | integer | Yes | Category ID |

**Authentication:** Required (Bearer token)

---

### GET /topics/difficulty/{difficulty}
Get topics by difficulty.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics/difficulty/{difficulty}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| difficulty | string | Yes | beginner, intermediate, advanced |

**Authentication:** Required (Bearer token)

---

### GET /topics/active
Get active topics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics/active`

**Authentication:** Required (Bearer token)

---

### GET /topics/search
Search topics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics/search`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| query | string | Yes | Search query |

**Authentication:** Required (Bearer token)

---

### GET /topics/statistics
Get topic statistics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics/statistics`

**Authentication:** Required (Bearer token)

---

### GET /topics/dashboard
Get topic dashboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics/dashboard`

**Authentication:** Required (Bearer token)

---

### POST /topics/{id}/activate
Activate a topic.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics/{id}/activate`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Topic ID |

**Authentication:** Required (Bearer token, role: admin)

---

### POST /topics/{id}/deactivate
Deactivate a topic.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics/{id}/deactivate`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Topic ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /topics/with-questions-count
Get topics with question count.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics/with-questions-count`

**Authentication:** Required (Bearer token)

---

### POST /topics/by-tags
Get topics by tags.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics/by-tags`

**Authentication:** Required (Bearer token)

---

### GET /topics/{id}/analytics
Get topic analytics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics/{id}/analytics`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Topic ID |

**Authentication:** Required (Bearer token)

---

### GET /topics/{id}/questions
Get all questions for a topic.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics/{id}/questions`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Topic ID |

**Authentication:** Required (Bearer token)

---

### GET /topics/{id}/questions/approved
Get approved questions for a topic.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics/{id}/questions/approved`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Topic ID |

**Authentication:** Required (Bearer token)

---

### GET /topics/{id}/questions/difficulty/{difficulty}
Get questions by difficulty for a topic.

**Full URL:** `https://ofijan.barakaagroplc.com/api/topics/{id}/questions/difficulty/{difficulty}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Topic ID |
| difficulty | string | Yes | beginner, intermediate, advanced |

**Authentication:** Required (Bearer token)

---

## Admin Questions

### GET /questions
Get all questions.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions`

**Authentication:** Required (Bearer token)

---

### POST /questions
Create a new question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /questions/{id}
Get question details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Question ID |

**Authentication:** Required (Bearer token)

---

### PUT /questions/{id}
Update a question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Question ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /questions/{id}
Delete a question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Question ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /questions/topic/{topicId}
Get questions by topic.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/topic/{topicId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| topicId | integer | Yes | Topic ID |

**Authentication:** Required (Bearer token)

---

### GET /questions/type/{type}
Get questions by type.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/type/{type}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| type | string | Yes | Question type |

**Authentication:** Required (Bearer token)

---

### GET /questions/approved
Get approved questions.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/approved`

**Authentication:** Required (Bearer token)

---

### GET /questions/pending
Get pending questions.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/pending`

**Authentication:** Required (Bearer token)

---

### GET /questions/creator/{creatorId}
Get questions by creator.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/creator/{creatorId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| creatorId | integer | Yes | Creator User ID |

**Authentication:** Required (Bearer token)

---

### GET /questions/search
Search questions.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/search`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| q | string | Yes | Search query |

**Authentication:** Required (Bearer token)

---

### GET /questions/with-options
Get questions with options.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/with-options`

**Authentication:** Required (Bearer token)

---

### GET /questions/without-options
Get questions without options.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/without-options`

**Authentication:** Required (Bearer token)

---

### GET /questions/statistics
Get question statistics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/statistics`

**Authentication:** Required (Bearer token)

---

### GET /questions/random
Get random questions.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/random`

**Authentication:** Required (Bearer token)

---

### GET /questions/exam-prep
Get questions for exam prep.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/exam-prep`

**Authentication:** Required (Bearer token)

---

### POST /questions/{id}/approve
Approve a question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/{id}/approve`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Question ID |

**Authentication:** Required (Bearer token, role: admin)

---

### POST /questions/{id}/reject
Reject a question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/{id}/reject`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Question ID |

**Authentication:** Required (Bearer token, role: admin)

---

### POST /questions/bulk-approve
Bulk approve questions.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/bulk-approve`

**Authentication:** Required (Bearer token, role: admin)

---

### POST /questions/bulk-reject
Bulk reject questions.

**Full URL:** `https://ofijan.barakaagroplc.com/api/questions/bulk-reject`

**Authentication:** Required (Bearer token, role: admin)

---

## Admin Question Options

### GET /question-options
Get all question options.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options`

**Authentication:** Required (Bearer token)

---

### POST /question-options
Create question option.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /question-options/{id}
Get question option details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Question Option ID |

**Authentication:** Required (Bearer token)

---

### PUT /question-options/{id}
Update question option.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Question Option ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /question-options/{id}
Delete question option.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Question Option ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /question-options/question/{questionId}
Get options for a question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options/question/{questionId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| questionId | integer | Yes | Question ID |

**Authentication:** Required (Bearer token)

---

### GET /question-options/correct/{questionId}
Get correct options for a question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options/correct/{questionId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| questionId | integer | Yes | Question ID |

**Authentication:** Required (Bearer token)

---

### GET /question-options/incorrect/{questionId}
Get incorrect options for a question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options/incorrect/{questionId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| questionId | integer | Yes | Question ID |

**Authentication:** Required (Bearer token)

---

### GET /question-options/exam/{questionId}
Get options for exam question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options/exam/{questionId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| questionId | integer | Yes | Question ID |

**Authentication:** Required (Bearer token)

---

### GET /question-options/search
Search question options.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options/search`

**Authentication:** Required (Bearer token)

---

### GET /question-options/statistics
Get question option statistics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options/statistics`

**Authentication:** Required (Bearer token)

---

### GET /question-options/validate/{questionId}
Validate question options.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options/validate/{questionId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| questionId | integer | Yes | Question ID |

**Authentication:** Required (Bearer token)

---

### GET /question-options/with-images
Get options with images.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options/with-images`

**Authentication:** Required (Bearer token)

---

### POST /question-options/bulk-create
Bulk create options.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options/bulk-create`

**Authentication:** Required (Bearer token, role: admin)

---

### POST /question-options/bulk-delete
Bulk delete options.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options/bulk-delete`

**Authentication:** Required (Bearer token, role: admin)

---

### POST /question-options/set-correct
Set correct option.

**Full URL:** `https://ofijan.barakaagroplc.com/api/question-options/set-correct`

**Authentication:** Required (Bearer token, role: admin)

---

## Admin Exams

### GET /exams
Get all exams.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams`

**Authentication:** Required (Bearer token)

---

### POST /exams
Create a new exam.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /exams/{id}
Get exam details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Exam ID |

**Authentication:** Required (Bearer token)

---

### PUT /exams/{id}
Update exam.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Exam ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /exams/{id}
Delete exam.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Exam ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /exams/statistics
Get exam statistics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/statistics`

**Authentication:** Required (Bearer token)

---

### GET /exams/search
Search exams.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/search`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| q | string | Yes | Search query |

**Authentication:** Required (Bearer token)

---

### GET /exams/category/{categoryId}
Get exams by category.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/category/{categoryId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| categoryId | integer | Yes | Category ID |

**Authentication:** Required (Bearer token)

---

### GET /exams/type/{type}
Get exams by type.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/type/{type}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| type | string | Yes | Exam type |

**Authentication:** Required (Bearer token)

---

### GET /exams/topic/{topicId}/category/{categoryId}/questions
Get questions by topic and category.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/topic/{topicId}/category/{categoryId}/questions`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| topicId | integer | Yes | Topic ID |
| categoryId | integer | Yes | Category ID |

**Authentication:** Required (Bearer token)

---

### GET /exams/questions/by-title/{title}
Get questions by exam title.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/questions/by-title/{title}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| title | string | Yes | Exam title |

**Authentication:** Required (Bearer token)

---

### GET /exams/{examId}/questions/by-topic
Get questions by topic for exam.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/{examId}/questions/by-topic`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| examId | integer | Yes | Exam ID |

**Authentication:** Required (Bearer token)

---

### GET /exams/questions-by-topic
Get questions with same topic across all exams with counts.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/questions-by-topic`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| topic_id | integer | No | Filter by specific topic ID |
| category_id | integer | No | Filter by specific category ID |

**Authentication:** Required (Bearer token)

---

### GET /exams/topics-with-counts
Get all unique topics with question counts across all exams.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/topics-with-counts`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| category_id | integer | No | Filter by specific category ID |

**Authentication:** Required (Bearer token)

---

### POST /exams/from-questions
Create an exam from selected questions. Exam title defaults to "{Topic Name} Exam".

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/from-questions`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| question_ids | array | Yes | Array of question IDs to add to exam |
| category_id | integer | Yes | The exam category ID |
| exam_title | string | No | Custom exam title (defaults to "{Topic Name} Exam") |
| exam_type | string | No | Type: normal, gaming, or daily_quiz (default: normal) |
| total_time | integer | No | Time in minutes (default: 30) |
| points_per_question | integer | No | Points per question (default: 1) |
| is_active | boolean | No | Whether exam is active (default: true) |

**Example Request:**
```json
{
    "question_ids": [101, 102, 103],
    "category_id": 1,
    "exam_title": "Advanced Math Exam",
    "exam_type": "normal",
    "total_time": 45,
    "points_per_question": 2
}
```

**Authentication:** Required (Bearer token, role: encoder)

---

### GET /exams/category/{categoryId}/top-topics
Get top topics by category.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/category/{categoryId}/top-topics`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| categoryId | integer | Yes | Category ID |

**Authentication:** Required (Bearer token)

---

### GET /exams/available
Get available exams.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/available`

**Authentication:** Required (Bearer token)

---

### GET /exams/dashboard
Get exam dashboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/dashboard`

**Authentication:** Required (Bearer token)

---

### GET /exams/creator/{userId}
Get exams by creator.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/creator/{userId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| userId | integer | Yes | User ID |

**Authentication:** Required (Bearer token)

---

### GET /exams/by-questions
Get exams by question count.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/by-questions`

**Authentication:** Required (Bearer token)

---

### GET /exams/{id}/questions
Get exam with questions.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/{id}/questions`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Exam ID |

**Authentication:** Required (Bearer token)

---

### GET /exams/{id}/statistics
Get exam performance statistics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/{id}/statistics`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Exam ID |

**Authentication:** Required (Bearer token)

---

### GET /exams/{id}/question-analytics
Get exam question analytics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exams/{id}/question-analytics`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Exam ID |

**Authentication:** Required (Bearer token)

---

## Admin Exam Questions

### GET /exam-questions
Get all exam questions.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-questions`

**Authentication:** Required (Bearer token)

---

### POST /exam-questions
Create exam question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-questions`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /exam-questions/{id}
Get exam question details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-questions/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Exam Question ID |

**Authentication:** Required (Bearer token)

---

### PUT /exam-questions/{id}
Update exam question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-questions/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Exam Question ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /exam-questions/{id}
Delete exam question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-questions/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Exam Question ID |

**Authentication:** Required (Bearer token, role: admin)

---

### POST /exam-questions/batch
Add multiple questions to an exam.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-questions/batch`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| exam_id | integer | Yes | The exam ID |
| question_ids | array | Yes | Array of question IDs to add |

**Example Request:**
```json
{
    "exam_id": 15,
    "question_ids": [101, 102, 103, 104]
}
```

**Authentication:** Required (Bearer token, role: admin)

---

## Admin Daily Quizzes

### GET /daily-quizzes
Get all daily quizzes.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes`

**Authentication:** Required (Bearer token)

---

### POST /daily-quizzes
Create daily quiz.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /daily-quizzes/{id}
Get daily quiz details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Daily Quiz ID |

**Authentication:** Required (Bearer token)

---

### PUT /daily-quizzes/{id}
Update daily quiz.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Daily Quiz ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /daily-quizzes/{id}
Delete daily quiz.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Daily Quiz ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /daily-quizzes/today
Get today's quizzes.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/today`

**Authentication:** Required (Bearer token)

---

### GET /daily-quizzes/by-date-range
Get quizzes by date range.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/by-date-range`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| start_date | date | Yes | Start date (YYYY-MM-DD) |
| end_date | date | Yes | End date (YYYY-MM-DD) |

**Authentication:** Required (Bearer token)

---

### GET /daily-quizzes/category/{categoryId}
Get quizzes by category.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/category/{categoryId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| categoryId | integer | Yes | Category ID |

**Authentication:** Required (Bearer token)

---

### GET /daily-quizzes/topic/{topicId}
Get quizzes by topic.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/topic/{topicId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| topicId | integer | Yes | Topic ID |

**Authentication:** Required (Bearer token)

---

### GET /daily-quizzes/statistics
Get quiz statistics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/statistics`

**Authentication:** Required (Bearer token)

---

### POST /daily-quizzes/from-exam
Create quiz from exam.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/from-exam`

**Authentication:** Required (Bearer token, role: admin)

---

### POST /daily-quizzes/from-topic
Create quiz from topic.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/from-topic`

**Authentication:** Required (Bearer token, role: admin)

---

### POST /daily-quizzes/{id}/publish
Publish a quiz.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/{id}/publish`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Daily Quiz ID |

**Authentication:** Required (Bearer token, role: admin)

---

### POST /daily-quizzes/{id}/send-telegram
Send quiz via Telegram.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/{id}/send-telegram`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Daily Quiz ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /daily-quizzes/available-questions
Get available questions for quiz.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/available-questions`

**Authentication:** Required (Bearer token)

---

### POST /daily-quizzes/create-questions
Create quiz questions.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/create-questions`

**Authentication:** Required (Bearer token, role: admin)

---

### POST /daily-quizzes/add-questions
Add questions to quiz.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/add-questions`

**Authentication:** Required (Bearer token, role: admin)

---

### POST /daily-quizzes/{id}/submit
Submit quiz.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/{id}/submit`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Daily Quiz ID |

**Authentication:** Required (Bearer token)

---

### GET /daily-quizzes/{id}/leaderboard
Get quiz leaderboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quizzes/{id}/leaderboard`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Daily Quiz ID |

**Authentication:** Required (Bearer token)

---

## Admin Daily Quiz Questions

### GET /daily-quiz-questions
Get all daily quiz questions.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quiz-questions`

**Authentication:** Required (Bearer token)

---

### POST /daily-quiz-questions
Create daily quiz question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quiz-questions`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /daily-quiz-questions/{id}
Get daily quiz question details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quiz-questions/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Daily Quiz Question ID |

**Authentication:** Required (Bearer token)

---

### PUT /daily-quiz-questions/{id}
Update daily quiz question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quiz-questions/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Daily Quiz Question ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /daily-quiz-questions/{id}
Delete daily quiz question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quiz-questions/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Daily Quiz Question ID |

**Authentication:** Required (Bearer token, role: admin)

---

## Admin Daily Quiz Answers

### GET /daily-quiz-answers
Get all daily quiz answers.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quiz-answers`

**Authentication:** Required (Bearer token)

---

### GET /daily-quiz-answers/{id}
Get daily quiz answer details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quiz-answers/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Daily Quiz Answer ID |

**Authentication:** Required (Bearer token)

---

### GET /daily-quiz-answers/student/{studentId}
Get student quiz answers.

**Full URL:** `https://ofijan.barakaagroplc.com/api/daily-quiz-answers/student/{studentId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| studentId | integer | Yes | Student ID |

**Authentication:** Required (Bearer token)

---

## Admin Scholarship Types

### GET /scholarship-types
Get all scholarship types.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarship-types`

**Authentication:** Required (Bearer token)

---

### POST /scholarship-types
Create scholarship type.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarship-types`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /scholarship-types/{id}
Get scholarship type details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarship-types/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Scholarship Type ID |

**Authentication:** Required (Bearer token)

---

### PUT /scholarship-types/{id}
Update scholarship type.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarship-types/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Scholarship Type ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /scholarship-types/{id}
Delete scholarship type.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarship-types/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Scholarship Type ID |

**Authentication:** Required (Bearer token, role: admin)

---

### PUT /scholarship-types/{id}/activate
Activate scholarship type.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarship-types/{id}/activate`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Scholarship Type ID |

**Authentication:** Required (Bearer token, role: admin)

---

### PUT /scholarship-types/{id}/deactivate
Deactivate scholarship type.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarship-types/{id}/deactivate`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Scholarship Type ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /scholarship-types/active
Get active scholarship types.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarship-types/active`

**Authentication:** Required (Bearer token)

---

### GET /scholarship-types/with-scholarships
Get scholarship types with scholarships.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarship-types/with-scholarships`

**Authentication:** Required (Bearer token)

---

### GET /scholarship-types/search
Search scholarship types.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarship-types/search`

**Authentication:** Required (Bearer token)

---

### GET /scholarship-types/statistics
Get scholarship type statistics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarship-types/statistics`

**Authentication:** Required (Bearer token)

---

### GET /scholarship-types/dashboard
Get scholarship type dashboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarship-types/dashboard`

**Authentication:** Required (Bearer token)

---

### GET /scholarship-types/status/{status}
Get scholarship types by status.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarship-types/status/{status}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| status | string | Yes | Status (active, inactive) |

**Authentication:** Required (Bearer token)

---

## Admin Scholarships

### GET /scholarships
Get all scholarships.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarships`

**Authentication:** Required (Bearer token)

---

### POST /scholarships
Create scholarship.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarships`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /scholarships/{id}
Get scholarship details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarships/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Scholarship ID |

**Authentication:** Required (Bearer token)

---

### PUT /scholarships/{id}
Update scholarship.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarships/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Scholarship ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /scholarships/{id}
Delete scholarship.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarships/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Scholarship ID |

**Authentication:** Required (Bearer token, role: admin)

---

### PUT /scholarships/{id}/activate
Activate scholarship.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarships/{id}/activate`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Scholarship ID |

**Authentication:** Required (Bearer token, role: admin)

---

### PUT /scholarships/{id}/deactivate
Deactivate scholarship.

**Full URL:** `https://ofijan.barakaagroplc.com/api/scholarships/{id}/deactivate`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Scholarship ID |

**Authentication:** Required (Bearer token, role: admin)

---

## Admin Telegram Campaigns

### GET /telegram-campaigns
Get all telegram campaigns.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns`

**Authentication:** Required (Bearer token, role: admin)

---

### POST /telegram-campaigns
Create telegram campaign.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-campaigns/{id}
Get telegram campaign details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Campaign ID |

**Authentication:** Required (Bearer token, role: admin)

---

### PUT /telegram-campaigns/{id}
Update telegram campaign.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Campaign ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /telegram-campaigns/{id}
Delete telegram campaign.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Campaign ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-campaigns/type/{campaignType}
Get campaigns by type.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns/type/{campaignType}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| campaignType | string | Yes | Campaign type |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-campaigns/audience/{targetAudience}
Get campaigns by target audience.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns/audience/{targetAudience}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| targetAudience | string | Yes | Target audience |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-campaigns/active
Get active campaigns.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns/active`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-campaigns/scheduled
Get scheduled campaigns.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns/scheduled`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-campaigns/sent
Get sent campaigns.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns/sent`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-campaigns/creator/{creatorId}
Get campaigns by creator.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns/creator/{creatorId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| creatorId | integer | Yes | Creator User ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-campaigns/search
Search campaigns.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns/search`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-campaigns/statistics
Get campaign statistics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns/statistics`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-campaigns/dashboard
Get campaign dashboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns/dashboard`

**Authentication:** Required (Bearer token, role: admin)

---

### POST /telegram-campaigns/{id}/send
Send campaign.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns/{id}/send`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Campaign ID |

**Authentication:** Required (Bearer token, role: admin)

---

### POST /telegram-campaigns/{id}/schedule
Schedule campaign.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns/{id}/schedule`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Campaign ID |

**Authentication:** Required (Bearer token, role: admin)

---

### POST /telegram-campaigns/{id}/cancel
Cancel campaign.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns/{id}/cancel`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Campaign ID |

**Authentication:** Required (Bearer token, role: admin)

---

### POST /telegram-campaigns/{id}/duplicate
Duplicate campaign.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-campaigns/{id}/duplicate`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Campaign ID |

**Authentication:** Required (Bearer token, role: admin)

---

## Admin Telegram Notifications

### GET /telegram-scholarship-notifications
Get all telegram scholarship notifications.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications`

**Authentication:** Required (Bearer token, role: admin)

---

### POST /telegram-scholarship-notifications
Create telegram scholarship notification.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-scholarship-notifications/{notification}
Get notification details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/{notification}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| notification | integer | Yes | Notification ID |

**Authentication:** Required (Bearer token, role: admin)

---

### PUT /telegram-scholarship-notifications/{notification}
Update notification.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/{notification}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| notification | integer | Yes | Notification ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /telegram-scholarship-notifications/{notification}
Delete notification.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/{notification}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| notification | integer | Yes | Notification ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-scholarship-notifications/scholarship/{scholarshipId}
Get notifications by scholarship.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/scholarship/{scholarshipId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| scholarshipId | integer | Yes | Scholarship ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-scholarship-notifications/type/{typeId}
Get notifications by type.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/type/{typeId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| typeId | integer | Yes | Type ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-scholarship-notifications/notification-type/{type}
Get notifications by notification type.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/notification-type/{type}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| type | string | Yes | Notification type |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-scholarship-notifications/priority/{priority}
Get notifications by priority.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/priority/{priority}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| priority | string | Yes | Priority level |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-scholarship-notifications/sent
Get sent notifications.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/sent`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-scholarship-notifications/scheduled
Get scheduled notifications.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/scheduled`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-scholarship-notifications/failed
Get failed notifications.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/failed`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-scholarship-notifications/sender/{senderId}
Get notifications by sender.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/sender/{senderId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| senderId | integer | Yes | Sender User ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-scholarship-notifications/search
Search notifications.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/search`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-scholarship-notifications/statistics
Get notification statistics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/statistics`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /telegram-scholarship-notifications/dashboard
Get notification dashboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/dashboard`

**Authentication:** Required (Bearer token, role: admin)

---

### POST /telegram-scholarship-notifications/{notification}/send
Send notification.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/{notification}/send`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| notification | integer | Yes | Notification ID |

**Authentication:** Required (Bearer token, role: admin)

---

### POST /telegram-scholarship-notifications/{notification}/schedule
Schedule notification.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/{notification}/schedule`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| notification | integer | Yes | Notification ID |

**Authentication:** Required (Bearer token, role: admin)

---

### POST /telegram-scholarship-notifications/{notification}/cancel
Cancel notification.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/{notification}/cancel`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| notification | integer | Yes | Notification ID |

**Authentication:** Required (Bearer token, role: admin)

---

### POST /telegram-scholarship-notifications/{notification}/resend
Resend notification.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/{notification}/resend`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| notification | integer | Yes | Notification ID |

**Authentication:** Required (Bearer token, role: admin)

---

### POST /telegram-scholarship-notifications/{notification}/duplicate
Duplicate notification.

**Full URL:** `https://ofijan.barakaagroplc.com/api/telegram-scholarship-notifications/{notification}/duplicate`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| notification | integer | Yes | Notification ID |

**Authentication:** Required (Bearer token, role: admin)

---

## Admin Ads

### GET /ads
Get all ads.

**Full URL:** `https://ofijan.barakaagroplc.com/api/ads`

**Authentication:** Required (Bearer token, role: admin)

---

### POST /ads
Create ad.

**Full URL:** `https://ofijan.barakaagroplc.com/api/ads`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /ads/{id}
Get ad details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/ads/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Ad ID |

**Authentication:** Required (Bearer token, role: admin)

---

### PUT /ads/{id}
Update ad.

**Full URL:** `https://ofijan.barakaagroplc.com/api/ads/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Ad ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /ads/{id}
Delete ad.

**Full URL:** `https://ofijan.barakaagroplc.com/api/ads/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Ad ID |

**Authentication:** Required (Bearer token, role: admin)

---

## Admin Leaderboard

### GET /leaderboard
Get all leaderboard entries.

**Full URL:** `https://ofijan.barakaagroplc.com/api/leaderboard`

**Authentication:** Required (Bearer token)

---

### POST /leaderboard
Create leaderboard entry.

**Full URL:** `https://ofijan.barakaagroplc.com/api/leaderboard`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /leaderboard/{id}
Get leaderboard entry details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/leaderboard/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Leaderboard ID |

**Authentication:** Required (Bearer token)

---

### PUT /leaderboard/{id}
Update leaderboard entry.

**Full URL:** `https://ofijan.barakaagroplc.com/api/leaderboard/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Leaderboard ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /leaderboard/{id}
Delete leaderboard entry.

**Full URL:** `https://ofijan.barakaagroplc.com/api/leaderboard/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Leaderboard ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /leaderboard/date-range
Get leaderboard by date range.

**Full URL:** `https://ofijan.barakaagroplc.com/api/leaderboard/date-range`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /leaderboard/daily
Get daily leaderboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/leaderboard/daily`

**Authentication:** Required (Bearer token)

---

### GET /leaderboard/weekly
Get weekly leaderboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/leaderboard/weekly`

**Authentication:** Required (Bearer token)

---

### GET /leaderboard/monthly
Get monthly leaderboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/leaderboard/monthly`

**Authentication:** Required (Bearer token)

---

### GET /leaderboard/all-time
Get all-time leaderboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/leaderboard/all-time`

**Authentication:** Required (Bearer token)

---

### GET /leaderboard/exam/{examId}
Get exam leaderboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/leaderboard/exam/{examId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| examId | integer | Yes | Exam ID |

**Authentication:** Required (Bearer token)

---

### GET /leaderboard/user/{userId}
Get user positions in leaderboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/leaderboard/user/{userId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| userId | integer | Yes | User ID |

**Authentication:** Required (Bearer token)

---

### GET /leaderboard/top
Get top performers.

**Full URL:** `https://ofijan.barakaagroplc.com/api/leaderboard/top`

**Authentication:** Required (Bearer token)

---

### POST /leaderboards/generate-period
Generate or update leaderboard for a specific period. This endpoint calculates aggregated statistics from all exam attempts within the specified period.

**Full URL:** `https://ofijan.barakaagroplc.com/api/leaderboards/generate-period`


| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| leaderboard_type | string | Yes | Type: daily, weekly, monthly, yearly, or lifetime |
| period_date | date | No | Reference date for period (defaults to current date) |

**Example Request:**
```json
{
    "leaderboard_type": "weekly",
    "period_date": "2024-01-15"
}
```

**Response Example:**
```json
{
    "message": "Leaderboard generated successfully",
    "leaderboard_type": "weekly",
    "period_start": "2024-01-08",
    "period_end": "2024-01-14",
    "total_participants": 25
}
```

**Authentication:** Required (Bearer token, role: admin)


---

### GET /leaderboards/user/{userId}/statistics
Get detailed statistics for a specific user in a leaderboard type. This provides comprehensive participation and performance data.

**Full URL:** `https://ofijan.barakaagroplc.com/api/leaderboards/user/{userId}/statistics`


| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| userId | integer | Yes | User ID |
| leaderboard_type | string | No | Type: daily, weekly, monthly, yearly, or lifetime (defaults to lifetime) |

**Example Request:**
```
GET /leaderboards/user/5/statistics?leaderboard_type=weekly
```

**Response Example:**
```json
{
    "user_id": 5,
    "leaderboard_type": "weekly",
    "rank": 3,
    "total_score": 450,
    "statistics": {
        "participation_count": 12,
        "total_correct_answers": 85,
        "total_wrong_answers": 23,
        "total_skipped_answers": 7,
        "total_questions_answered": 115,
        "average_score": 37.5,
        "average_correct_answers": 7.08,
        "average_time_taken": 245,
        "accuracy_rate": 73.91,
        "best_score": 50,
        "worst_score": 25
    },
    "period": {
        "start": "2024-01-08",
        "end": "2024-01-14"
    }
}
```

**Response Fields Explanation:**
- `rank`: User's position in the leaderboard (1 = top)
- `total_score`: Sum of all scores in the period
- `participation_count`: Number of quizzes/tests user participated in
- `total_correct_answers`: Total number of correct answers
- `total_wrong_answers`: Total number of wrong answers
- `total_skipped_answers`: Total number of skipped answers
- `total_questions_answered`: Total questions attempted (correct + wrong + skipped)
- `average_score`: Mean score per quiz/test
- `average_correct_answers`: Mean correct answers per quiz/test
- `average_time_taken`: Mean time in seconds per quiz/test
- `accuracy_rate`: Percentage of correct answers (0-100)
- `best_score`: Highest score achieved
- `worst_score`: Lowest score achieved

**Authentication:** Required (Bearer token)

---

### GET /leaderboards/summary
Get aggregated statistics for all leaderboard types at once. This provides a quick overview of participation and performance across all periods.

**Full URL:** `https://ofijan.barakaagroplc.com/api/leaderboards/summary`

**Example Request:**
```
GET /leaderboards/summary
```

**Response Example:**
```json
{
    "summaries": {
        "daily": {
            "period_start": "2024-01-14",
            "period_end": "2024-01-14",
            "total_quizzes_participated": 45,
            "total_participants": 18,
            "total_correct_answers": 320,
            "total_wrong_answers": 95,
            "total_questions_answered": 415,
            "accuracy_rate": 77.11
        },
        "weekly": {
            "period_start": "2024-01-08",
            "period_end": "2024-01-14",
            "total_quizzes_participated": 280,
            "total_participants": 25,
            "total_correct_answers": 2100,
            "total_wrong_answers": 650,
            "total_questions_answered": 2750,
            "accuracy_rate": 76.36
        },
        "monthly": {
            "period_start": "2024-01-01",
            "period_end": "2024-01-31",
            "total_quizzes_participated": 1200,
            "total_participants": 42,
            "total_correct_answers": 8500,
            "total_wrong_answers": 2800,
            "total_questions_answered": 11300,
            "accuracy_rate": 75.22
        },
        "yearly": {
            "period_start": "2024-01-01",
            "period_end": "2024-12-31",
            "total_quizzes_participated": 15000,
            "total_participants": 85,
            "total_correct_answers": 105000,
            "total_wrong_answers": 35000,
            "total_questions_answered": 140000,
            "accuracy_rate": 75.0
        },
        "lifetime": {
            "period_start": null,
            "period_end": null,
            "total_quizzes_participated": 25000,
            "total_participants": 120,
            "total_correct_answers": 175000,
            "total_wrong_answers": 58000,
            "total_questions_answered": 233000,
            "accuracy_rate": 75.11
        }
    }
}
```

**Authentication:** Required (Bearer token)

---

### GET /leaderboards/ranked
Get paginated and ranked leaderboard with proper tie handling. This provides detailed leaderboard data with pagination support.

**Full URL:** `https://ofijan.barakaagroplc.com/api/leaderboards/ranked`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| leaderboard_type | string | Yes | Type: daily, weekly, monthly, yearly, lifetime, or exam_specific |
| exam_id | integer | No | Required if leaderboard_type is exam_specific |
| page | integer | No | Page number (default: 1) |
| per_page | integer | No | Results per page (default: 20, max: 100) |
| include_user_rank | boolean | No | Include current user's rank in response |
| user_id | integer | No | User ID for rank inclusion |

**Example Request:**
```
GET /leaderboards/ranked?leaderboard_type=weekly&page=1&per_page=20
```
**Response Example:**
```json
{
    "success": true,
    "data": [
        {
            "id": 15,
            "student_id": 5,
            "score": 450,
            "rank": 1,
            "time_taken": 1200,
            "leaderboard_type": "weekly",
            "accuracy_rate": 85.5,
            "correct_answers": 45,
            "wrong_answers": 5,
            "total_questions": 50,
            "participation_count": 10,
            "average_score": 45,
            "student": {
                "id": 5,
                "name": "John Doe",
                "email": "john@example.com"
            }
        }
    ],
    "meta": {
        "current_page": 1,
        "per_page": 20,
        "total": 25,
        "total_pages": 2,
        "leaderboard_type": "weekly",
        "exam_id": null
    },
    "user_rank": {
        "rank": 3,
        "score": 380
    }
}
```

**Authentication:** Required (Bearer token)


---

## Admin Feedback

### GET /feedback
Get all feedback.

**Full URL:** `https://ofijan.barakaagroplc.com/api/feedback`

**Authentication:** Required (Bearer token)

---

### POST /feedback
Submit feedback.

**Full URL:** `https://ofijan.barakaagroplc.com/api/feedback`

**Authentication:** Required (Bearer token)

---

### GET /feedback/{id}
Get feedback details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/feedback/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Feedback ID |

**Authentication:** Required (Bearer token)

---

### PUT /feedback/{id}
Update feedback.

**Full URL:** `https://ofijan.barakaagroplc.com/api/feedback/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Feedback ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /feedback/{id}
Delete feedback.

**Full URL:** `https://ofijan.barakaagroplc.com/api/feedback/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Feedback ID |

**Authentication:** Required (Bearer token, role: admin)

---

### PUT /feedback/{id}/status
Update feedback status.

**Full URL:** `https://ofijan.barakaagroplc.com/api/feedback/{id}/status`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Feedback ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /feedback/user/{userId}
Get user feedback.

**Full URL:** `https://ofijan.barakaagroplc.com/api/feedback/user/{userId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| userId | integer | Yes | User ID |

**Authentication:** Required (Bearer token)

---

### GET /feedback/exam/{examId}
Get exam feedback.

**Full URL:** `https://ofijan.barakaagroplc.com/api/feedback/exam/{examId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| examId | integer | Yes | Exam ID |

**Authentication:** Required (Bearer token)

---

### GET /feedback/question/{questionId}
Get question feedback.

**Full URL:** `https://ofijan.barakaagroplc.com/api/feedback/question/{questionId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| questionId | integer | Yes | Question ID |

**Authentication:** Required (Bearer token)

---

## Admin Student Activity Logs

### GET /student-activity-logs
Get all student activity logs.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-activity-logs`

**Authentication:** Required (Bearer token, role: admin)

---

### POST /student-activity-logs
Create student activity log.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-activity-logs`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /student-activity-logs/{id}
Get student activity log details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-activity-logs/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Activity Log ID |

**Authentication:** Required (Bearer token, role: admin)

---

### PUT /student-activity-logs/{id}
Update student activity log.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-activity-logs/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Activity Log ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /student-activity-logs/{id}
Delete student activity log.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-activity-logs/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Activity Log ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /student-activity-logs/student/{studentId}
Get student activity logs.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-activity-logs/student/{studentId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| studentId | integer | Yes | Student ID |

**Authentication:** Required (Bearer token)

---

### GET /student-activity-logs/type/{type}
Get activity logs by type.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-activity-logs/type/{type}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| type | string | Yes | Activity type |

**Authentication:** Required (Bearer token)

---

### GET /student-activity-logs/date-range
Get activity logs by date range.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-activity-logs/date-range`

**Authentication:** Required (Bearer token)

---

### GET /student-activity-logs/recent
Get recent activity logs.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-activity-logs/recent`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /student-activity-logs/session/{sessionId}
Get activity logs by session.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-activity-logs/session/{sessionId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| sessionId | string | Yes | Session ID |

**Authentication:** Required (Bearer token)

---

### GET /student-activity-logs/search
Search activity logs.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-activity-logs/search`

**Authentication:** Required (Bearer token)

---

### GET /student-activity-logs/statistics
Get activity log statistics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-activity-logs/statistics`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /student-activity-logs/student/{studentId}/summary
Get student activity summary.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-activity-logs/student/{studentId}/summary`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| studentId | integer | Yes | Student ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /student-activity-logs/dashboard
Get activity log dashboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-activity-logs/dashboard`

**Authentication:** Required (Bearer token, role: admin)

---

## Admin Student Answers

### GET /student-answers
Get all student answers.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers`

**Authentication:** Required (Bearer token, role: admin)

---

### POST /student-answers
Create student answer.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers`

**Authentication:** Required (Bearer token)

---

### GET /student-answers/{id}
Get student answer details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Student Answer ID |

**Authentication:** Required (Bearer token)

---

### PUT /student-answers/{id}
Update student answer.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Student Answer ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /student-answers/{id}
Delete student answer.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Student Answer ID |

**Authentication:** Required (Bearer token, role: admin)

---

### GET /student-answers/student/{studentId}
Get student answers.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers/student/{studentId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| studentId | integer | Yes | Student ID |

**Authentication:** Required (Bearer token)

---

### GET /student-answers/question/{questionId}
Get answers for question.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers/question/{questionId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| questionId | integer | Yes | Question ID |

**Authentication:** Required (Bearer token)

---

### GET /student-answers/exam-attempt/{examAttemptId}
Get answers for exam attempt.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers/exam-attempt/{examAttemptId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| examAttemptId | integer | Yes | Exam Attempt ID |

**Authentication:** Required (Bearer token)

---

### GET /student-answers/correct
Get correct answers.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers/correct`

**Authentication:** Required (Bearer token)

---

### GET /student-answers/incorrect
Get incorrect answers.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers/incorrect`

**Authentication:** Required (Bearer token)

---

### GET /student-answers/confidence/{level}
Get answers by confidence level.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers/confidence/{level}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| level | string | Yes | Confidence level |

**Authentication:** Required (Bearer token)

---

### GET /student-answers/date-range
Get answers by date range.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers/date-range`

**Authentication:** Required (Bearer token)

---

### GET /student-answers/search
Search student answers.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers/search`

**Authentication:** Required (Bearer token)

---

### GET /student-answers/statistics
Get answer statistics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers/statistics`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /student-answers/student/{studentId}/performance
Get student performance.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers/student/{studentId}/performance`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| studentId | integer | Yes | Student ID |

**Authentication:** Required (Bearer token)

---

### GET /student-answers/dashboard
Get answer dashboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers/dashboard`

**Authentication:** Required (Bearer token, role: admin)

---

## Admin Student Exam Preferences

### GET /student-exam-preferences
Get all student exam preferences.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-exam-preferences`

**Authentication:** Required (Bearer token, role: admin)

---

### POST /student-exam-preferences
Create student exam preference.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-exam-preferences`

**Authentication:** Required (Bearer token)

---

### GET /student-exam-preferences/{id}
Get student exam preference details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-exam-preferences/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Preference ID |

**Authentication:** Required (Bearer token)

---

### PUT /student-exam-preferences/{id}
Update student exam preference.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-exam-preferences/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Preference ID |

**Authentication:** Required (Bearer token)

---

### DELETE /student-exam-preferences/{id}
Delete student exam preference.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-exam-preferences/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Preference ID |

**Authentication:** Required (Bearer token)

---

### GET /student-exam-preferences/student/{studentId}
Get student exam preferences.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-exam-preferences/student/{studentId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| studentId | integer | Yes | Student ID |

**Authentication:** Required (Bearer token)

---

### GET /student-exam-preferences/category/{categoryId}
Get preferences by category.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-exam-preferences/category/{categoryId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| categoryId | integer | Yes | Category ID |

**Authentication:** Required (Bearer token)

---

### GET /student-exam-preferences/topic/{topicId}
Get preferences by topic.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-exam-preferences/topic/{topicId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| topicId | integer | Yes | Topic ID |

**Authentication:** Required (Bearer token)

---

### GET /student-exam-preferences/difficulty/{difficulty}
Get preferences by difficulty.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-exam-preferences/difficulty/{difficulty}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| difficulty | string | Yes | Difficulty level |

**Authentication:** Required (Bearer token)

---

### GET /student-exam-preferences/exam-type/{examType}
Get preferences by exam type.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-exam-preferences/exam-type/{examType}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| examType | string | Yes | Exam type |

**Authentication:** Required (Bearer token)

---

### GET /student-exam-preferences/amount
Get preferences by amount.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-exam-preferences/amount`

**Authentication:** Required (Bearer token)

---

### GET /student-exam-preferences/search
Search preferences.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-exam-preferences/search`

**Authentication:** Required (Bearer token)

---

### GET /student-exam-preferences/statistics
Get preference statistics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-exam-preferences/statistics`

**Authentication:** Required (Bearer token, role: admin)

---

### GET /student-exam-preferences/student/{studentId}/summary
Get student preference summary.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-exam-preferences/student/{studentId}/summary`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| studentId | integer | Yes | Student ID |

**Authentication:** Required (Bearer token)

---

### GET /student-exam-preferences/dashboard
Get preference dashboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-exam-preferences/dashboard`

**Authentication:** Required (Bearer token, role: admin)

---

## Admin Student Scholarship Preferences

### GET /student-scholarship-preferences
Get all student scholarship preferences.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-scholarship-preferences`

**Authentication:** Required (Bearer token)

---

### POST /student-scholarship-preferences
Create student scholarship preference.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-scholarship-preferences`

**Authentication:** Required (Bearer token)

---

### GET /student-scholarship-preferences/{id}
Get preference details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-scholarship-preferences/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Preference ID |

**Authentication:** Required (Bearer token)

---

### PUT /student-scholarship-preferences/{id}
Update preference.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-scholarship-preferences/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Preference ID |

**Authentication:** Required (Bearer token)

---

### DELETE /student-scholarship-preferences/{id}
Delete preference.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-scholarship-preferences/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Preference ID |

**Authentication:** Required (Bearer token)

---

### GET /student-scholarship-preferences/student/{studentId}
Get student scholarship preferences.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-scholarship-preferences/student/{studentId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| studentId | integer | Yes | Student ID |

**Authentication:** Required (Bearer token)

---

### GET /student-scholarship-preferences/type/{typeId}
Get preferences by type.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-scholarship-preferences/type/{typeId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| typeId | integer | Yes | Scholarship Type ID |

**Authentication:** Required (Bearer token)

---

### GET /student-scholarship-preferences/education-level/{level}
Get preferences by education level.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-scholarship-preferences/education-level/{level}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| level | string | Yes | Education level |

**Authentication:** Required (Bearer token)

---

### GET /student-scholarship-preferences/deadline-range/{range}
Get preferences by deadline range.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-scholarship-preferences/deadline-range/{range}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| range | string | Yes | Deadline range |

**Authentication:** Required (Bearer token)

---

### GET /student-scholarship-preferences/amount
Get preferences by amount.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-scholarship-preferences/amount`

**Authentication:** Required (Bearer token)

---

### GET /student-scholarship-preferences/search
Search preferences.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-scholarship-preferences/search`

**Authentication:** Required (Bearer token)

---

### GET /student-scholarship-preferences/statistics
Get preference statistics.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-scholarship-preferences/statistics`

**Authentication:** Required (Bearer token)

---

### GET /student-scholarship-preferences/student/{studentId}/summary
Get student preference summary.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-scholarship-preferences/student/{studentId}/summary`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| studentId | integer | Yes | Student ID |

**Authentication:** Required (Bearer token)

---

### GET /student-scholarship-preferences/dashboard
Get preference dashboard.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-scholarship-preferences/dashboard`

**Authentication:** Required (Bearer token)

---

### GET /student-scholarship-preferences/{id}/matching-scholarships
Get matching scholarships.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-scholarship-preferences/{id}/matching-scholarships`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Preference ID |

**Authentication:** Required (Bearer token)

---

## Admin/Encoder Content Endpoints

### GET /content/questions
Get all questions (view).

**Full URL:** `https://ofijan.barakaagroplc.com/api/content/questions`

**Authentication:** Required (Bearer token, role: admin or encoder)

---

### GET /content/question-options
Get all question options (view).

**Full URL:** `https://ofijan.barakaagroplc.com/api/content/question-options`

**Authentication:** Required (Bearer token, role: admin or encoder)

---

### GET /content/exams
Get all exams (view).

**Full URL:** `https://ofijan.barakaagroplc.com/api/content/exams`

**Authentication:** Required (Bearer token, role: admin or encoder)

---

### GET /content/exam-questions
Get all exam questions (view).

**Full URL:** `https://ofijan.barakaagroplc.com/api/content/exam-questions`

**Authentication:** Required (Bearer token, role: admin or encoder)

---

### GET /content/daily-quizzes
Get all daily quizzes (view).

**Full URL:** `https://ofijan.barakaagroplc.com/api/content/daily-quizzes`

**Authentication:** Required (Bearer token, role: admin or encoder)

---

### GET /content/daily-quiz-questions
Get all daily quiz questions (view).

**Full URL:** `https://ofijan.barakaagroplc.com/api/content/daily-quiz-questions`

**Authentication:** Required (Bearer token, role: admin or encoder)

---

## Admin/Student Exam Attempts

### GET /exam-attempts
Get all exam attempts.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-attempts`

**Authentication:** Required (Bearer token, role: admin or student)

---

### GET /student-answers
Get all student answers.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers`

**Authentication:** Required (Bearer token, role: admin or student)

---

### GET /exam-attempts/{id}
Get exam attempt details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/exam-attempts/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Exam Attempt ID |

**Authentication:** Required (Bearer token, role: admin or student)

---

### GET /student-answers/{id}
Get student answer details.

**Full URL:** `https://ofijan.barakaagroplc.com/api/student-answers/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Student Answer ID |

**Authentication:** Required (Bearer token, role: admin or student)

---

## All Authenticated Users - General

### GET /general/info
Get general information.

**Full URL:** `https://ofijan.barakaagroplc.com/api/general/info`

**Authentication:** Required (Bearer token)

---

### GET /reports/performance
Get performance reports.

**Full URL:** `https://ofijan.barakaagroplc.com/api/reports/performance`

**Authentication:** Required (Bearer token, role: admin or student)

---

### POST /activities/log
Log activity.

**Full URL:** `https://ofijan.barakaagroplc.com/api/activities/log`

**Authentication:** Required (Bearer token)

---

### GET /activities/recent
Get recent activities.

**Full URL:** `https://ofijan.barakaagroplc.com/api/activities/recent`

**Authentication:** Required (Bearer token)

---

### GET /activities/student/{studentId}
Get student activities.

**Full URL:** `https://ofijan.barakaagroplc.com/api/activities/student/{studentId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| studentId | integer | Yes | Student ID |

**Authentication:** Required (Bearer token)

---

### GET /activities/type/{type}
Get activities by type.

**Full URL:** `https://ofijan.barakaagroplc.com/api/activities/type/{type}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| type | string | Yes | Activity type |

**Authentication:** Required (Bearer token)

---

## All Authenticated Users - Blog

### POST /posts/{postId}/like
Like or unlike a post.

**Full URL:** `https://ofijan.barakaagroplc.com/api/posts/{postId}/like`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| postId | integer | Yes | Post ID |

**Authentication:** Required (Bearer token)

---

### GET /posts/{postId}/like/check
Check if user liked post.

**Full URL:** `https://ofijan.barakaagroplc.com/api/posts/{postId}/like/check`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| postId | integer | Yes | Post ID |

**Authentication:** Required (Bearer token)

---

### GET /posts/{postId}/likes
Get likes for a post.

**Full URL:** `https://ofijan.barakaagroplc.com/api/posts/{postId}/likes`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| postId | integer | Yes | Post ID |

**Authentication:** Required (Bearer token)

---

### POST /posts/{postId}/comments
Add comment to post.

**Full URL:** `https://ofijan.barakaagroplc.com/api/posts/{postId}/comments`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| postId | integer | Yes | Post ID |
| comment | string | Yes | Comment content |
| parent_id | integer | No | Parent comment ID |

**Authentication:** Required (Bearer token)

---

### PUT /comments/{id}
Update comment.

**Full URL:** `https://ofijan.barakaagroplc.com/api/comments/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Comment ID |

**Authentication:** Required (Bearer token)

---

### DELETE /comments/{id}
Delete comment.

**Full URL:** `https://ofijan.barakaagroplc.com/api/comments/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Comment ID |

**Authentication:** Required (Bearer token)

---

## Admin/Encoder Blog Management

### POST /posts
Create a new post.

**Full URL:** `https://ofijan.barakaagroplc.com/api/posts`

**Authentication:** Required (Bearer token, role: admin or encoder)

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| title | string | Yes | Post title |
| content | string | Yes | Post content |
| excerpt | string | No | Post excerpt |
| featured_image | string | No | Featured image URL |
| status | string | No | draft or published |
| seo_title | string | No | SEO title |
| seo_description | string | No | SEO description |
| seo_keywords | string | No | SEO keywords |
| is_featured | boolean | No | Featured flag |
| category_ids | array | No | Category IDs |
| tag_ids | array | No | Tag IDs |

---

### PUT /posts/{id}
Update a post.

**Full URL:** `https://ofijan.barakaagroplc.com/api/posts/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Post ID |

**Authentication:** Required (Bearer token, role: admin or encoder)

---

### DELETE /posts/{id}
Delete a post.

**Full URL:** `https://ofijan.barakaagroplc.com/api/posts/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Post ID |

**Authentication:** Required (Bearer token, role: admin or encoder)

---

### POST /categories
Create a category.

**Full URL:** `https://ofijan.barakaagroplc.com/api/categories`

**Authentication:** Required (Bearer token, role: admin or encoder)

---

### PUT /categories/{id}
Update a category.

**Full URL:** `https://ofijan.barakaagroplc.com/api/categories/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Category ID |

**Authentication:** Required (Bearer token, role: admin or encoder)

---

### DELETE /categories/{id}
Delete a category.

**Full URL:** `https://ofijan.barakaagroplc.com/api/categories/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Category ID |

**Authentication:** Required (Bearer token, role: admin or encoder)

---

### POST /tags
Create a tag.

**Full URL:** `https://ofijan.barakaagroplc.com/api/tags`

**Authentication:** Required (Bearer token, role: admin or encoder)

---

### PUT /tags/{id}
Update a tag.

**Full URL:** `https://ofijan.barakaagroplc.com/api/tags/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Tag ID |

**Authentication:** Required (Bearer token, role: admin or encoder)

---

### DELETE /tags/{id}
Delete a tag.

**Full URL:** `https://ofijan.barakaagroplc.com/api/tags/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Tag ID |

**Authentication:** Required (Bearer token, role: admin or encoder)

---

### POST /posts/{postId}/media
Add media to post.

**Full URL:** `https://ofijan.barakaagroplc.com/api/posts/{postId}/media`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| postId | integer | Yes | Post ID |
| media_type | string | Yes | image, video, or file |
| media_url | string | Yes | Media URL |
| caption | string | No | Caption |
| order | integer | No | Display order |

**Authentication:** Required (Bearer token, role: admin or encoder)

---

### PUT /post-media/{id}
Update post media.

**Full URL:** `https://ofijan.barakaagroplc.com/api/post-media/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Media ID |

**Authentication:** Required (Bearer token, role: admin or encoder)

---

### DELETE /post-media/{id}
Delete post media.

**Full URL:** `https://ofijan.barakaagroplc.com/api/post-media/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Media ID |

**Authentication:** Required (Bearer token, role: admin or encoder)

---

## Google OAuth

### GET /auth/google
Redirect to Google for authentication.

**Full URL:** `https://ofijan.barakaagroplc.com/api/auth/google`

**Authentication:** Not required

---

### GET /auth/google/callback
Handle Google callback.

**Full URL:** `https://ofijan.barakaagroplc.com/api/auth/google/callback`

**Authentication:** Not required

---

### GET /auth/google/link
Link Google account to existing account.

**Full URL:** `https://ofijan.barakaagroplc.com/api/auth/google/link`

**Authentication:** Required (Bearer token)

---

### GET /auth/google/link/callback
Handle Google link callback.

**Full URL:** `https://ofijan.barakaagroplc.com/api/auth/google/link/callback`

**Authentication:** Required (Bearer token)

---

### POST /auth/google/unlink
Unlink Google account.

**Full URL:** `https://ofijan.barakaagroplc.com/api/auth/google/unlink`

**Authentication:** Required (Bearer token)

---

### POST /auth/google/check
Check Google account link status.

**Full URL:** `https://ofijan.barakaagroplc.com/api/auth/google/check`

**Authentication:** Required (Bearer token)

---

## Admin Showcase Students

### GET /admin/showcased-students
Get showcased students.

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/showcased-students`

**Authentication:** Required (Bearer token, role: admin)

---

### POST /admin/showcased-students
Create showcased student.

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/showcased-students`

**Authentication:** Required (Bearer token, role: admin)

---

### PUT /admin/showcased-students/{id}
Update showcased student.

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/showcased-students/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Showcase ID |

**Authentication:** Required (Bearer token, role: admin)

---

### DELETE /admin/showcased-students/{id}
Delete showcased student.

**Full URL:** `https://ofijan.barakaagroplc.com/api/admin/showcased-students/{id}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | Showcase ID |

**Authentication:** Required (Bearer token, role: admin)

---

## Authentication Headers

For protected endpoints, include the token in the Authorization header:

```
Authorization: Bearer <your_token_here>
```

---

## Response Codes

| Code | Description |
|------|-------------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 422 | Validation Error |
| 429 | Too Many Requests |
| 500 | Server Error |

---

## Rate Limits

| Endpoint | Limit |
|----------|-------|
| POST /forgot-password | 5 requests/minute |
| POST /reset-password | 10 requests/minute |

---

*Last Updated: 2026-03-12*
*API Version: 1.0*
*Base URL: https://ofijan.barakaagroplc.com/api*
