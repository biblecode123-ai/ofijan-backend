# Premium PPT Template System Documentation

## Overview

This document describes the Premium PPT Template System integrated with the Ofijan subscription system. The system allows premium users to download PowerPoint templates while non-premium users can only browse and preview.

---

## 🎯 Features

1. **Template Categories**: Organized by category (Business, Education, Marketing, etc.)
2. **Premium Access Control**: Only premium subscribers can download premium templates
3. **Free Templates**: Some templates are available for free
4. **Secure Downloads**: File URLs are not exposed directly; downloads go through controller
5. **Download Tracking**: Tracks user downloads with unique constraint (one record per user per template)

---

## 🗄️ Database Schema

### Tables Created

#### 1. `template_categories`
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| name | string | Unique category name |
| slug | string | Unique slug for URL |
| description | text | Optional description |
| timestamps | datetime | Created/updated times |

**Indexes:**
- Unique on `name`
- Unique on `slug`

#### 2. `templates`
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| title | string | Template title |
| description | text | Optional description |
| category_id | bigint | FK to template_categories |
| file_path | string | Storage path to PPT file |
| preview_images | json | Array of preview image paths |
| is_premium | boolean | Default true |
| downloads_count | bigint | Download counter |
| timestamps | datetime | Created/updated times |

**Indexes:**
- `idx_templates_category` on category_id
- `idx_templates_premium` on is_premium
- `idx_templates_category_premium` on (category_id, is_premium)
- Foreign key with CASCADE DELETE

#### 3. `template_downloads`
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | FK to users |
| template_id | bigint | FK to templates |
| downloaded_at | timestamp | When downloaded |
| timestamps | datetime | Created/updated times |

**Indexes:**
- Unique constraint on (user_id, template_id) - prevents duplicate download records
- `idx_downloads_user` on user_id
- `idx_downloads_template` on template_id
- `idx_downloads_date` on downloaded_at
- Foreign keys with CASCADE DELETE

---

## 📊 Model Relationships

### TemplateCategory
```php
public function templates(): HasMany
```

### Template
```php
public function category(): BelongsTo
public function downloads(): HasMany
public function hasUserDownloaded(int $userId): bool
public function incrementDownloads(): void
```

### TemplateDownload
```php
public function user(): BelongsTo
public function template(): BelongsTo
```

### User (existing model extended)
```php
public function templateDownloads(): HasMany
```

---

## 🔐 Premium Access Logic

The system uses the existing `isPremium()` method on the User model:

```php
// Check if user is premium
if (!$user->isPremium()) {
    return response()->json([
        'success' => false,
        'message' => 'Premium subscription required',
        'error' => 'This is a premium template. Please upgrade your subscription to download.',
    ], 403);
}
```

**Premium determination:**
1. Check `is_premium` flag + valid `premium_expires_at` date
2. OR check active subscription in `subscriptions` table

---

## 🚀 API Endpoints

### Public Endpoints (No Authentication Required)

#### List Template Categories
```
GET /api/template-categories
```
**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Business",
      "slug": "business",
      "description": "Professional business presentation templates",
      "templates_count": 3
    }
  ]
}
```

#### Get Single Category
```
GET /api/template-categories/{id}
```

#### List All Templates
```
GET /api/templates
```
**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Corporate Annual Report",
      "description": "Professional annual report template",
      "category": "Business",
      "preview_images": ["previews/business/report_1.jpg"],
      "is_premium": true,
      "downloads_count": 150,
      "created_at": "2026-04-15T10:00:00.000000Z"
    }
  ]
}
```

#### Get Single Template
```
GET /api/templates/{id}
```
**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Corporate Annual Report",
    "description": "Professional annual report template with charts",
    "category": {
      "id": 1,
      "name": "Business"
    },
    "preview_images": ["previews/business/report_1.jpg", "previews/business/report_2.jpg"],
    "is_premium": true,
    "downloads_count": 150,
    "created_at": "2026-04-15T10:00:00.000000Z"
  }
}
```

#### Get Templates by Category
```
GET /api/templates/category/{categoryId}
```

---

### Authenticated Endpoints (Require Login)

#### Request Download
```
POST /api/templates/{id}/download
Authorization: Bearer {token}
```

**Success Response (Premium User):**
```json
{
  "success": true,
  "message": "Download ready",
  "data": {
    "template_id": 1,
    "title": "Corporate Annual Report",
    "file_url": "/api/templates/1/download-file"
  }
}
```

**Error Response (Non-Premium User):**
```json
{
  "success": false,
  "message": "Premium subscription required",
  "error": "This is a premium template. Please upgrade your subscription to download."
}
```
**Status:** 403 Forbidden

#### Download File (Secure)
```
GET /api/templates/{id}/download-file
Authorization: Bearer {token}
```

**Security Flow:**
1. User must first call `/templates/{id}/download` endpoint
2. This creates a download record in `template_downloads`
3. Then user can access the file download endpoint
4. File is served via `Storage::download()` - not direct URL

#### Get User's Download History
```
GET /api/my-template-downloads
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "template_id": 1,
      "title": "Corporate Annual Report",
      "category": "Business",
      "preview_images": ["previews/business/report_1.jpg"],
      "downloaded_at": "2026-04-15T14:30:00.000000Z"
    }
  ]
}
```

---

## 📁 File Storage

### Storage Structure
```
storage/app/
├── templates/
│   ├── business/
│   │   ├── corporate_annual_report.pptx
│   │   ├── pitch_deck.pptx
│   │   └── company_profile.pptx
│   ├── education/
│   ├── marketing/
│   ├── technology/
│   ├── creative/
│   └── finance/
└── previews/
    ├── business/
    ├── education/
    └── ...
```

### Security
- Files are stored in `storage/app` (not publicly accessible)
- Downloads are served through Laravel controller using `Storage::download()`
- No direct file URLs are exposed to users
- Download authorization is checked on every request

---

## 🌱 Seeder Data

### Categories Seeded
1. Business
2. Education
3. Marketing
4. Technology
5. Creative
6. Finance

### Sample Templates
- **Premium**: Corporate Annual Report, Business Pitch Deck, Research Presentation
- **Free**: Company Profile, Lesson Plan Template, Software Demo

---

## 🔄 Seeding Instructions

### Seed Template System
```bash
php artisan db:seed --class=TemplateCategorySeeder
php artisan db:seed --class=TemplateSeeder
```

### Or seed all in one command
```bash
php artisan db:seed --class=TemplateCategorySeeder && php artisan db:seed --class=TemplateSeeder
```

---

## ⚙️ Migration Instructions

### Run Template Migrations
```bash
php artisan migrate --path=database/migrations/2026_04_15_000004_create_template_categories_table.php
php artisan migrate --path=database/migrations/2026_04_15_000005_create_templates_table.php
php artisan migrate --path=database/migrations/2026_04_15_000006_create_template_downloads_table.php
```

### Or run all migrations
```bash
php artisan migrate
```

---

## 🧪 Testing Examples

### Test Public Endpoints
```bash
# List categories
curl http://localhost:8000/api/template-categories

# List templates
curl http://localhost:8000/api/templates

# Get single template
curl http://localhost:8000/api/templates/1
```

### Test Premium Download (Non-Premium User)
```bash
curl -X POST http://localhost:8000/api/templates/1/download \
  -H "Authorization: Bearer {non_premium_token}"

# Expected: 403 Forbidden with premium required message
```

### Test Premium Download (Premium User)
```bash
curl -X POST http://localhost:8000/api/templates/1/download \
  -H "Authorization: Bearer {premium_token}"

# Expected: 200 OK with download URL
```

---

## 📋 Implementation Checklist

- ✅ Database migrations created
- ✅ Models with relationships implemented
- ✅ Controllers with premium check created
- ✅ Secure file download implemented
- ✅ API routes added
- ✅ Seeders created
- ✅ Documentation completed

---

## 🔄 Integration Points

### Uses Existing Systems:
1. **Authentication**: Laravel Sanctum (`auth:sanctum`)
2. **Premium Check**: `User::isPremium()` method
3. **Subscription**: `Subscription` model for premium validation
4. **File Storage**: Laravel Storage facade

### Files Created:
1. `database/migrations/2026_04_15_000004_create_template_categories_table.php`
2. `database/migrations/2026_04_15_000005_create_templates_table.php`
3. `database/migrations/2026_04_15_000006_create_template_downloads_table.php`
4. `app/Models/TemplateCategory.php`
5. `app/Models/Template.php`
6. `app/Models/TemplateDownload.php`
7. `app/Http/Controllers/TemplateController.php`
8. `app/Http/Controllers/TemplateCategoryController.php`
9. `database/seeders/TemplateCategorySeeder.php`
10. `database/seeders/TemplateSeeder.php`

### Modified Files:
1. `app/Models/User.php` - Added `templateDownloads()` relationship
2. `routes/api.php` - Added template routes

---

## 🔒 Security Features

1. **Premium Validation**: Every download request checks premium status
2. **No Direct URLs**: File paths are never exposed to frontend
3. **Download Authorization**: User must call `/download` before `/download-file`
4. **Unique Constraint**: Prevents duplicate download records
5. **CASCADE DELETE**: Removing user/template cleans up download records

---

*Document Version: 1.0*  
*Last Updated: April 15, 2026*  
*Author: Cascade AI Assistant*
