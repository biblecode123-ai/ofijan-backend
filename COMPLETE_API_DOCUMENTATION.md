# Complete API Documentation - All New Features

## Overview

This document provides comprehensive API documentation for all new features implemented in the system, including:
- Advanced Exam Shuffling System
- Multiple Choice Question (MCQ) Advanced Controls  
- Enhanced Blog System with Multiple Images
- Blog Categories and Relationships

## Base URL
```
https://your-domain.com/api
```

## Authentication
All endpoints require authentication using Laravel Sanctum. Include the token in the Authorization header:
```
Authorization: Bearer {token}
```

---

# 1. Advanced Exam Shuffling System

## Overview
The exam shuffling system provides comprehensive anti-cheating functionality with granular control over question and option ordering.

## Exam Shuffle Settings API

### 1. Get Exam Shuffle Settings
```http
GET /api/admin/exams/{examId}/shuffle-settings
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "exam_id": 123,
    "shuffle_questions": true,
    "shuffle_options": true,
    "shuffle_type": "specific",
    "shuffle_specific_questions": [1, 3, 5],
    "enabled": true,
    "is_active": true,
    "summary": "Questions shuffled, Options shuffled, Specific questions: 3",
    "created_by": 1,
    "created_at": "2026-04-11T10:00:00.000Z",
    "updated_at": "2026-04-11T10:00:00.000Z",
    "exam": {
      "id": 123,
      "exam_title": "Mathematics Final Exam",
      "is_real_exam": true
    },
    "creator": {
      "id": 1,
      "name": "Admin User",
      "role": "admin"
    }
  }
}
```

### 2. Create/Update Exam Shuffle Settings
```http
POST /api/admin/exams/{examId}/shuffle-settings
```

**Request Body:**
```json
{
  "shuffle_questions": true,
  "shuffle_options": true,
  "shuffle_type": "specific",
  "shuffle_specific_questions": [1, 3, 5, 7],
  "enabled": true
}
```

**Response:**
```json
{
  "success": true,
  "message": "Shuffle settings saved successfully",
  "data": {
    "id": 1,
    "exam_id": 123,
    "shuffle_questions": true,
    "shuffle_options": true,
    "shuffle_type": "specific",
    "shuffle_specific_questions": [1, 3, 5, 7],
    "enabled": true,
    "is_active": true,
    "created_by": 1
  }
}
```

### 3. Delete Exam Shuffle Settings
```http
DELETE /api/admin/exams/{examId}/shuffle-settings
```

**Response:**
```json
{
  "success": true,
  "message": "Shuffle settings deleted successfully"
}
```

## Question Shuffle Rules API

### 1. Get Question Shuffle Rules
```http
GET /api/admin/exams/{examId}/shuffle-question-rules
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "exam_id": 123,
      "question_id": 1,
      "shuffle_options": true,
      "option_groups": {
        "group1": [10, 11],
        "group2": [12, 13]
      },
      "keep_correct_position": false,
      "shuffle_notes": "Advanced shuffle for difficult question",
      "choice_positions": {
        "101": 0,
        "103": null
      },
      "position_constraints": {
        "0": {"is_correct": false}
      },
      "shuffle_strategy": "weighted",
      "shuffle_weights": {
        "102": 3,
        "104": 2
      },
      "position_patterns": {},
      "preserve_relative_order": false,
      "fixed_positions": {
        "101": 0
      },
      "enable_adaptive_shuffling": false,
      "adaptive_rules": {},
      "is_override": true,
      "summary": "Options shuffled, Weighted strategy, 1 fixed positions",
      "created_by": 1,
      "question": {
        "id": 1,
        "question_text": "What is 2 + 2?",
        "question_type": "multiple_choice",
        "options_count": 4
      },
      "creator": {
        "id": 1,
        "name": "Admin User",
        "role": "admin"
      },
      "effective_settings": {
        "strategy": "weighted",
        "choice_positions": {...},
        "position_constraints": {...}
      }
    }
  ]
}
```

### 2. Create/Update Question Shuffle Rule
```http
POST /api/admin/exams/{examId}/questions/{questionId}/shuffle-rule
```

**Request Body (Basic):**
```json
{
  "shuffle_options": true,
  "option_groups": {
    "group1": [10, 11],
    "group2": [12, 13]
  },
  "keep_correct_position": false,
  "shuffle_notes": "Basic shuffle configuration"
}
```

**Request Body (Advanced MCQ):**
```json
{
  "shuffle_options": true,
  "shuffle_strategy": "weighted",
  "choice_positions": {
    "101": 0,
    "103": 2
  },
  "position_constraints": {
    "0": {"is_correct": false},
    "1": {"exclude_from_first": true}
  },
  "shuffle_weights": {
    "102": 3,
    "104": 2
  },
  "fixed_positions": {
    "101": 0
  },
  "enable_adaptive_shuffling": true,
  "adaptive_rules": {
    "difficulty_based": true,
    "performance_threshold": 0.7
  }
}
```

**Response:**
```json
{
  "success": true,
  "message": "Question shuffle rule saved successfully",
  "data": {
    "id": 1,
    "exam_id": 123,
    "question_id": 1,
    "shuffle_options": true,
    "shuffle_strategy": "weighted",
    "choice_positions": {...},
    "position_constraints": {...},
    "shuffle_weights": {...},
    "fixed_positions": {...},
    "enable_adaptive_shuffling": true,
    "created_by": 1
  }
}
```

### 3. Delete Question Shuffle Rule
```http
DELETE /api/admin/exams/{examId}/questions/{questionId}/shuffle-rule
```

### 4. Bulk Update Question Rules
```http
POST /api/admin/exams/{examId}/shuffle-question-rules/bulk
```

**Request Body:**
```json
{
  "rules": [
    {
      "question_id": 1,
      "shuffle_options": true,
      "shuffle_strategy": "weighted",
      "shuffle_weights": {"101": 2, "102": 3}
    },
    {
      "question_id": 2,
      "shuffle_options": true,
      "keep_correct_position": true
    }
  ]
}
```

## Advanced MCQ Shuffle Features

### 1. Get Available Shuffle Strategies
```http
GET /api/admin/shuffle/strategies
```

**Response:**
```json
{
  "success": true,
  "data": {
    "random": {
      "name": "Random Shuffle",
      "description": "Completely random shuffling with optional constraints",
      "features": ["position_constraints", "fixed_positions", "option_groups"]
    },
    "weighted": {
      "name": "Weighted Shuffle",
      "description": "Shuffle based on assigned weights",
      "features": ["shuffle_weights", "position_constraints"]
    },
    "pattern": {
      "name": "Pattern Shuffle",
      "description": "Apply specific patterns to positions",
      "features": ["position_patterns", "position_constraints"]
    },
    "fixed": {
      "name": "Fixed Positions",
      "description": "Place specific options in exact positions",
      "features": ["choice_positions"]
    }
  }
}
```

### 2. Get Suggested Strategy for Question
```http
GET /api/admin/exams/{examId}/questions/{questionId}/shuffle-suggested-strategy
```

**Response:**
```json
{
  "success": true,
  "data": {
    "question_id": 1,
    "question_type": "multiple_choice",
    "options_count": 4,
    "suggested_strategy": "weighted",
    "current_strategy": "random",
    "reason": "Question has 4 options, weighted shuffling provides better distribution"
  }
}
```

### 3. Generate Advanced Shuffle Preview
```http
POST /api/admin/exams/{examId}/questions/{questionId}/shuffle-advanced-preview
```

**Request Body:**
```json
{
  "student_id": 789
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "exam_id": 123,
    "question_id": 1,
    "question_text": "What is 2 + 2?",
    "student_id": 789,
    "shuffle_strategy": "weighted",
    "configuration_summary": "Weighted strategy, 2 fixed positions",
    "preview": {
      "original": [
        {
          "id": 101,
          "option_text": "Option A",
          "is_correct": false
        },
        {
          "id": 102,
          "option_text": "Option B", 
          "is_correct": true
        },
        {
          "id": 103,
          "option_text": "Option C",
          "is_correct": false
        }
      ],
      "shuffled": [
        {
          "id": 102,
          "option_text": "Option B",
          "is_correct": true
        },
        {
          "id": 101,
          "option_text": "Option A",
          "is_correct": false
        },
        {
          "id": 103,
          "option_text": "Option C",
          "is_correct": false
        }
      ],
      "summary": {
        "total_changes": 2,
        "correct_answer_moved": true,
        "strategy_used": "weighted",
        "has_fixed_positions": true,
        "has_constraints": false
      }
    }
  }
}
```

### 4. Validate Advanced Configuration
```http
GET /api/admin/exams/{examId}/questions/{questionId}/shuffle-validate
```

**Response:**
```json
{
  "success": true,
  "data": {
    "valid": true,
    "errors": [],
    "question_type": "multiple_choice",
    "has_advanced_config": true
  }
}
```

## Exam Shuffle Statistics & Preview

### 1. Get Exam Shuffle Statistics
```http
GET /api/admin/exams/{examId}/shuffle-statistics
```

**Response:**
```json
{
  "success": true,
  "data": {
    "exam_id": 123,
    "exam_title": "Mathematics Final Exam",
    "total_questions": 50,
    "shuffle_enabled": true,
    "shuffle_active": true,
    "shuffle_type": "specific",
    "shuffle_questions": true,
    "shuffle_options": true,
    "specific_questions_count": 15,
    "question_rules_count": 8,
    "question_rules_with_option_groups": 3,
    "question_rules_keep_correct_position": 2,
    "mcq_questions_count": 35,
    "advanced_mcq_rules_count": 5,
    "created_by": 1,
    "created_at": "2026-04-11T10:00:00.000Z",
    "updated_at": "2026-04-11T10:00:00.000Z"
  }
}
```

### 2. Preview Shuffled Exam for Student
```http
GET /api/admin/exams/{examId}/shuffle-preview?student_id={id}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "exam_id": 123,
    "student_id": 789,
    "shuffle_enabled": true,
    "shuffle_summary": "Questions shuffled, Options shuffled, Specific questions: 15",
    "questions": [
      {
        "id": 1,
        "question_text": "What is 2 + 2?",
        "question_type": "multiple_choice",
        "options": [
          {
            "id": 101,
            "option_text": "Option B",
            "is_correct": true
          },
          {
            "id": 102,
            "option_text": "Option A",
            "is_correct": false
          }
        ]
      }
    ]
  }
}
```

---

# 2. Enhanced Blog System with Multiple Images

## Blog Categories

### Available Categories
The system supports the following blog categories:
- `news` - Latest news and updates from around the world
- `jobs` - Job opportunities, career advice, and employment trends  
- `business` - Business insights, entrepreneurship, and market analysis
- `finance` - Financial advice, investment tips, and economic news
- `tech-tips` - Technology tutorials, tips, and digital trends
- `science` - Scientific discoveries, research, and innovations
- `research` - Academic research findings and scholarly articles
- `exams-tips` - Study tips, exam preparation strategies, and educational guidance

## Blog Posts API

### 1. Get All Posts (Public)
```http
GET /api/posts
```

**Query Parameters:**
- `status` (optional): Filter by status (`published`, `draft`)
- `category` (optional): Filter by category slug
- `featured` (optional): Filter featured posts (`true`, `false`)
- `limit` (optional): Number of posts per page (default: 10)
- `page` (optional): Page number (default: 1)

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Breaking: Latest Technology Trends in 2026",
      "slug": "latest-technology-trends-2026",
      "excerpt": "Discover the groundbreaking technology trends...",
      "featured_image": "https://example.com/image.jpg",
      "status": "published",
      "is_featured": true,
      "published_at": "2026-04-10T10:00:00.000Z",
      "author": {
        "id": 1,
        "name": "Admin User",
        "role": "admin"
      },
      "category": {
        "id": 1,
        "name": "Tech Tips",
        "slug": "tech-tips"
      },
      "categories": [
        {
          "id": 1,
          "name": "Tech Tips",
          "slug": "tech-tips"
        }
      ],
      "tags": [
        {
          "id": 1,
          "name": "Technology",
          "slug": "technology"
        }
      ],
      "likes_count": 45,
      "comments_count": 12,
      "shares_count": 245,
      "media": [
        {
          "id": 1,
          "media_type": "image",
          "media_url": "https://example.com/image1.jpg",
          "caption": "AI Technology Overview",
          "order": 0
        }
      ]
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 10,
    "total": 25,
    "last_page": 3
  }
}
```

### 2. Create Post with Multiple Images (Admin/Encoder Only)
```http
POST /api/admin/posts
```

**Request Body:**
```json
{
  "title": "New Blog Post",
  "content": "<h2>Content</h2><p>Post content here...</p>",
  "excerpt": "Brief excerpt of the post",
  "featured_image": "https://example.com/featured.jpg",
  "status": "published",
  "is_featured": false,
  "seo_title": "SEO Optimized Title",
  "seo_description": "SEO meta description",
  "seo_keywords": "keyword1, keyword2",
  "category_ids": [1, 2],
  "tag_ids": [1, 3],
  "references": "Reference links and sources",
  "metadata": {},
  "images": [
    {
      "url": "https://example.com/image1.jpg",
      "caption": "First image caption",
      "type": "image",
      "order": 0
    },
    {
      "url": "https://example.com/image2.jpg",
      "caption": "Second image caption",
      "type": "image",
      "order": 1
    },
    {
      "url": "https://example.com/video.mp4",
      "caption": "Video description",
      "type": "video",
      "order": 2
    }
  ]
}
```

**Response:**
```json
{
  "success": true,
  "message": "Post created successfully",
  "data": {
    "id": 123,
    "title": "New Blog Post",
    "slug": "new-blog-post",
    "status": "published",
    "published_at": "2026-04-11T12:00:00.000Z",
    "author": {...},
    "categories": [...],
    "tags": [...],
    "media": [...]
  }
}
```

## Post Image Management API

### 1. Add Images to Post (Admin/Encoder Only)
```http
POST /api/admin/posts/{postId}/images
```

**Request Body:**
```json
{
  "images": [
    {
      "url": "https://example.com/new-image.jpg",
      "caption": "New image caption",
      "type": "image",
      "order": 3
    },
    {
      "url": "https://example.com/another-image.jpg",
      "caption": "Another image",
      "type": "image",
      "order": 4
    }
  ]
}
```

**Response:**
```json
{
  "success": true,
  "message": "Images added successfully",
  "data": [
    {
      "id": 45,
      "post_id": 123,
      "media_type": "image",
      "media_url": "https://example.com/new-image.jpg",
      "caption": "New image caption",
      "order": 3,
      "created_at": "2026-04-11T12:30:00.000Z"
    }
  ]
}
```

### 2. Update Single Image (Admin/Encoder Only)
```http
PUT /api/admin/posts/{postId}/images/{imageId}
```

**Request Body:**
```json
{
  "caption": "Updated caption",
  "order": 1,
  "type": "image"
}
```

### 3. Delete Image (Admin/Encoder Only)
```http
DELETE /api/admin/posts/{postId}/images/{imageId}
```

### 4. Reorder Images (Admin/Encoder Only)
```http
POST /api/admin/posts/{postId}/images/reorder
```

**Request Body:**
```json
{
  "image_orders": [
    {"id": 45, "order": 2},
    {"id": 46, "order": 0},
    {"id": 47, "order": 1}
  ]
}
```

### 5. Get All Images for Post
```http
GET /api/admin/posts/{postId}/images
```

## Blog Categories & Tags API

### 1. Get All Categories
```http
GET /api/categories
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Tech Tips",
      "slug": "tech-tips",
      "description": "Technology tutorials, tips, and digital trends",
      "created_at": "2026-04-11T10:00:00.000Z"
    }
  ]
}
```

### 2. Create Category (Admin/Encoder Only)
```http
POST /api/admin/categories
```

**Request Body:**
```json
{
  "name": "New Category",
  "slug": "new-category",
  "description": "Category description"
}
```

### 3. Get All Tags
```http
GET /api/tags
```

### 4. Create Tag (Admin/Encoder Only)
```http
POST /api/admin/tags
```

**Request Body:**
```json
{
  "name": "New Tag",
  "slug": "new-tag"
}
```

## Blog Interactions API

### 1. Like Post
```http
POST /api/posts/{postId}/like
```

**Response:**
```json
{
  "success": true,
  "message": "Post liked successfully",
  "likes_count": 46
}
```

### 2. Unlike Post
```http
DELETE /api/posts/{postId}/like
```

### 3. Add Comment
```http
POST /api/posts/{postId}/comments
```

**Request Body:**
```json
{
  "content": "Great article! Very informative.",
  "parent_id": null
}
```

### 4. Share Post
```http
POST /api/posts/{postId}/share
```

**Request Body:**
```json
{
  "platform": "facebook"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Post shared successfully",
  "shares_count": 246,
  "platform_counts": {
    "facebook": 121,
    "twitter": 81,
    "linkedin": 44
  }
}
```

---

# 3. Data Models & Schemas

## Exam Shuffle Settings Model
```json
{
  "id": "integer",
  "exam_id": "integer",
  "shuffle_questions": "boolean",
  "shuffle_options": "boolean",
  "shuffle_type": "enum (all, specific, none)",
  "shuffle_specific_questions": "array",
  "enabled": "boolean",
  "created_by": "integer",
  "created_at": "datetime",
  "updated_at": "datetime"
}
```

## Question Shuffle Rule Model
```json
{
  "id": "integer",
  "exam_id": "integer",
  "question_id": "integer",
  "shuffle_options": "boolean",
  "option_groups": "array",
  "keep_correct_position": "boolean",
  "shuffle_notes": "string",
  "choice_positions": "array",
  "position_constraints": "array",
  "shuffle_strategy": "enum (random, weighted, pattern, fixed)",
  "shuffle_weights": "array",
  "position_patterns": "array",
  "preserve_relative_order": "boolean",
  "fixed_positions": "array",
  "enable_adaptive_shuffling": "boolean",
  "adaptive_rules": "array",
  "created_by": "integer",
  "created_at": "datetime",
  "updated_at": "datetime"
}
```

## Post Model
```json
{
  "id": "integer",
  "title": "string (max 255)",
  "slug": "string",
  "content": "text (HTML)",
  "excerpt": "string (max 500)",
  "featured_image": "string (URL)",
  "status": "enum (draft, published, scheduled)",
  "is_featured": "boolean",
  "published_at": "datetime",
  "seo_title": "string (max 70)",
  "seo_description": "string (max 160)",
  "seo_keywords": "string (max 255)",
  "shares_count": "integer",
  "share_platforms": "object",
  "author": "User object",
  "categories": "Category array",
  "tags": "Tag array",
  "media": "PostMedia array",
  "likes_count": "integer (computed)",
  "comments_count": "integer (computed)"
}
```

## PostMedia Model
```json
{
  "id": "integer",
  "post_id": "integer",
  "media_type": "enum (image, video, document)",
  "media_url": "string (URL)",
  "caption": "string (max 255)",
  "order": "integer",
  "created_at": "datetime",
  "updated_at": "datetime"
}
```

## Category Model
```json
{
  "id": "integer",
  "name": "string (max 255)",
  "slug": "string",
  "description": "text",
  "created_at": "datetime",
  "updated_at": "datetime"
}
```

---

# 4. Error Responses

All endpoints return consistent error responses:

```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    "field_name": ["Error message for this field"]
  }
}
```

**Common HTTP Status Codes:**
- `200` - Success
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `422` - Validation Error
- `500` - Server Error

---

# 5. Frontend Integration Examples

## Exam Shuffling System Integration

### JavaScript Example
```javascript
// Get exam shuffle settings
async function getExamShuffleSettings(examId) {
  try {
    const response = await fetch(`/api/admin/exams/${examId}/shuffle-settings`, {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      }
    });
    
    const data = await response.json();
    return data.data;
  } catch (error) {
    console.error('Error fetching shuffle settings:', error);
  }
}

// Create advanced shuffle rule
async function createShuffleRule(examId, questionId, ruleData) {
  try {
    const response = await fetch(`/api/admin/exams/${examId}/questions/${questionId}/shuffle-rule`, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(ruleData)
    });
    
    const result = await response.json();
    return result;
  } catch (error) {
    console.error('Error creating shuffle rule:', error);
  }
}

// Example usage
const advancedRule = {
  shuffle_options: true,
  shuffle_strategy: 'weighted',
  choice_positions: {
    '101': 0,
    '103': 2
  },
  position_constraints: {
    '0': {'is_correct': false}
  },
  shuffle_weights: {
    '102': 3,
    '104': 2
  }
};

createShuffleRule(123, 1, advancedRule);
```

### React Component Example
```jsx
import React, { useState, useEffect } from 'react';

const ExamShuffleManager = ({ examId }) => {
  const [shuffleSettings, setShuffleSettings] = useState(null);
  const [questionRules, setQuestionRules] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchShuffleData();
  }, [examId]);

  const fetchShuffleData = async () => {
    setLoading(true);
    try {
      const [settings, rules] = await Promise.all([
        fetch(`/api/admin/exams/${examId}/shuffle-settings`),
        fetch(`/api/admin/exams/${examId}/shuffle-question-rules`)
      ]);
      
      setShuffleSettings(await settings.json());
      setQuestionRules(await rules.json());
    } catch (error) {
      console.error('Error:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleShuffleRuleCreate = async (questionId, ruleData) => {
    try {
      const response = await fetch(`/api/admin/exams/${examId}/questions/${questionId}/shuffle-rule`, {
        method: 'POST',
        headers: {
          'Authorization': `Bearer ${localStorage.getItem('token')}`,
          'Content-Type': 'application/json'
        },
        body: JSON.stringify(ruleData)
      });
      
      const result = await response.json();
      if (result.success) {
        fetchShuffleData(); // Refresh data
      }
    } catch (error) {
      console.error('Error creating rule:', error);
    }
  };

  if (loading) return <div>Loading shuffle settings...</div>;

  return (
    <div className="shuffle-manager">
      <h2>Exam Shuffle Configuration</h2>
      
      {/* Shuffle Settings Form */}
      <ShuffleSettingsForm 
        settings={shuffleSettings} 
        onSave={handleShuffleSettingsSave}
      />
      
      {/* Question Rules */}
      <div className="question-rules">
        <h3>Question Shuffle Rules</h3>
        {questionRules.map(rule => (
          <QuestionRuleCard 
            key={rule.id} 
            rule={rule} 
            onUpdate={handleRuleUpdate}
          />
        ))}
      </div>
    </div>
  );
};
```

## Blog System Integration

### JavaScript Example
```javascript
// Create post with multiple images
async function createBlogPost(postData) {
  try {
    const response = await fetch('/api/admin/posts', {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(postData)
    });
    
    const result = await response.json();
    return result;
  } catch (error) {
    console.error('Error creating post:', error);
  }
}

// Add images to existing post
async function addImagesToPost(postId, images) {
  try {
    const response = await fetch(`/api/admin/posts/${postId}/images`, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ images })
    });
    
    const result = await response.json();
    return result;
  } catch (error) {
    console.error('Error adding images:', error);
  }
}

// Example usage
const newPost = {
  title: "Technology Trends 2026",
  content: "<h2>Latest Trends</h2><p>Content here...</p>",
  excerpt: "Discover the latest technology trends",
  featured_image: "https://example.com/featured.jpg",
  status: "published",
  category_ids: [1, 2],
  images: [
    {
      url: "https://example.com/image1.jpg",
      caption: "AI Technology",
      type: "image",
      order: 0
    },
    {
      url: "https://example.com/image2.jpg", 
      caption: "Quantum Computing",
      type: "image",
      order: 1
    }
  ]
};

createBlogPost(newPost);
```

### React Component Example
```jsx
import React, { useState, useEffect } from 'react';

const BlogPostEditor = ({ postId }) => {
  const [post, setPost] = useState(null);
  const [images, setImages] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    if (postId) {
      fetchPost();
      fetchImages();
    }
  }, [postId]);

  const fetchPost = async () => {
    try {
      const response = await fetch(`/api/admin/posts/${postId}`, {
        headers: {
          'Authorization': `Bearer ${localStorage.getItem('token')}`
        }
      });
      const data = await response.json();
      setPost(data.data);
    } catch (error) {
      console.error('Error fetching post:', error);
    }
  };

  const fetchImages = async () => {
    try {
      const response = await fetch(`/api/admin/posts/${postId}/images`, {
        headers: {
          'Authorization': `Bearer ${localStorage.getItem('token')}`
        }
      });
      const data = await response.json();
      setImages(data.data);
    } catch (error) {
      console.error('Error fetching images:', error);
    }
  };

  const handleImageUpload = async (newImages) => {
    try {
      const response = await fetch(`/api/admin/posts/${postId}/images`, {
        method: 'POST',
        headers: {
          'Authorization': `Bearer ${localStorage.getItem('token')}`,
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ images: newImages })
      });
      
      const result = await response.json();
      if (result.success) {
        fetchImages(); // Refresh images
      }
    } catch (error) {
      console.error('Error uploading images:', error);
    }
  };

  const handleImageReorder = async (imageOrders) => {
    try {
      const response = await fetch(`/api/admin/posts/${postId}/images/reorder`, {
        method: 'POST',
        headers: {
          'Authorization': `Bearer ${localStorage.getItem('token')}`,
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ image_orders })
      });
      
      const result = await response.json();
      if (result.success) {
        setImages(result.data);
      }
    } catch (error) {
      console.error('Error reordering images:', error);
    }
  };

  if (loading) return <div>Loading...</div>;

  return (
    <div className="blog-post-editor">
      <PostForm post={post} onSave={handlePostSave} />
      
      <ImageGallery 
        images={images}
        onUpload={handleImageUpload}
        onReorder={handleImageReorder}
        onDelete={handleImageDelete}
      />
    </div>
  );
};
```

---

# 6. Testing & Development

## Postman Collection Examples

### Exam Shuffling Endpoints
```json
{
  "info": {
    "name": "Exam Shuffling API"
  },
  "item": [
    {
      "name": "Get Shuffle Settings",
      "request": {
        "method": "GET",
        "header": [
          {
            "key": "Authorization",
            "value": "Bearer {{token}}"
          }
        ],
        "url": "{{base_url}}/api/admin/exams/123/shuffle-settings"
      }
    },
    {
      "name": "Create Advanced Shuffle Rule",
      "request": {
        "method": "POST",
        "header": [
          {
            "key": "Authorization",
            "value": "Bearer {{token}}"
          },
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "body": {
          "mode": "raw",
          "raw": JSON.stringify({
            "shuffle_options": true,
            "shuffle_strategy": "weighted",
            "choice_positions": {"101": 0, "103": 2},
            "position_constraints": {"0": {"is_correct": false}},
            "shuffle_weights": {"102": 3, "104": 2}
          }, null, 2)
        },
        "url": "{{base_url}}/api/admin/exams/123/questions/1/shuffle-rule"
      }
    }
  ]
}
```

### Blog System Endpoints
```json
{
  "info": {
    "name": "Blog API"
  },
  "item": [
    {
      "name": "Create Post with Images",
      "request": {
        "method": "POST",
        "header": [
          {
            "key": "Authorization",
            "value": "Bearer {{token}}"
          },
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "body": {
          "mode": "raw",
          "raw": JSON.stringify({
            "title": "Test Post",
            "content": "<h2>Test Content</h2>",
            "status": "published",
            "category_ids": [1],
            "images": [
              {
                "url": "https://example.com/test.jpg",
                "caption": "Test image",
                "type": "image",
                "order": 0
              }
            ]
          }, null, 2)
        },
        "url": "{{base_url}}/api/admin/posts"
      }
    }
  ]
}
```

---

# 7. Performance & Caching

## Rate Limiting
- **Public endpoints**: 100 requests per minute
- **Authenticated endpoints**: 200 requests per minute  
- **Admin endpoints**: 300 requests per minute

## Caching Strategy
- **Post listings**: Cached for 5 minutes
- **Individual posts**: Cached for 10 minutes
- **Categories and tags**: Cached for 1 hour
- **Shuffle settings**: Cached for 30 minutes
- **Exam statistics**: Cached for 15 minutes

## SEO Optimization
All posts include SEO fields that are automatically used for meta tags:
- `seo_title` - Page title (max 70 characters)
- `seo_description` - Meta description (max 160 characters)
- `seo_keywords` - Meta keywords
- `featured_image` - Open Graph image

---

This comprehensive documentation covers all the new features implemented in the system, providing everything frontend developers need for successful integration of the advanced exam shuffling system and enhanced blog functionality with multiple image support.
