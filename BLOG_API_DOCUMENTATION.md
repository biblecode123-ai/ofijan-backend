# Blog System API Documentation

## Overview

This document provides comprehensive API documentation for the enhanced blog system with multiple image support, categories, likes, comments, and shares functionality.

## Base URL
```
https://your-domain.com/api
```

## Authentication
All endpoints require authentication using Laravel Sanctum. Include the token in the Authorization header:
```
Authorization: Bearer {token}
```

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
        },
        {
          "id": 2,
          "name": "News",
          "slug": "news"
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

### 2. Get Single Post
```http
GET /api/posts/{slug}
```

**Parameters:**
- `slug` (required): Post slug or ID

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Breaking: Latest Technology Trends in 2026",
    "slug": "latest-technology-trends-2026",
    "content": "<h2>Technology Trends Shaping 2026</h2><p>...</p>",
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
    "categories": [...],
    "tags": [...],
    "likes_count": 45,
    "comments_count": 12,
    "shares_count": 245,
    "is_liked": false,
    "media": [...],
    "comments": [
      {
        "id": 1,
        "content": "Great article!",
        "user": {
          "id": 2,
          "name": "John Doe"
        },
        "replies": [...]
      }
    ]
  },
  "related_posts": [...]
}
```

### 3. Create Post (Admin/Encoder Only)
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

### 4. Update Post (Admin/Encoder Only)
```http
PUT /api/admin/posts/{id}
```

**Request Body:** Same as create post, but all fields are optional.

**Response:**
```json
{
  "success": true,
  "message": "Post updated successfully",
  "data": {
    "id": 123,
    "title": "Updated Blog Post",
    "slug": "updated-blog-post",
    ...
  }
}
```

### 5. Delete Post (Admin/Encoder Only)
```http
DELETE /api/admin/posts/{id}
```

**Response:**
```json
{
  "success": true,
  "message": "Post deleted successfully"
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

**Response:**
```json
{
  "success": true,
  "message": "Image updated successfully",
  "data": {
    "id": 45,
    "post_id": 123,
    "media_type": "image",
    "media_url": "https://example.com/new-image.jpg",
    "caption": "Updated caption",
    "order": 1,
    "updated_at": "2026-04-11T12:35:00.000Z"
  }
}
```

### 3. Delete Image (Admin/Encoder Only)
```http
DELETE /api/admin/posts/{postId}/images/{imageId}
```

**Response:**
```json
{
  "success": true,
  "message": "Image deleted successfully"
}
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

**Response:**
```json
{
  "success": true,
  "message": "Images reordered successfully",
  "data": [
    {
      "id": 46,
      "media_url": "https://example.com/image2.jpg",
      "order": 0
    },
    {
      "id": 47,
      "media_url": "https://example.com/image3.jpg",
      "order": 1
    },
    {
      "id": 45,
      "media_url": "https://example.com/image1.jpg",
      "order": 2
    }
  ]
}
```

### 5. Get All Images for Post
```http
GET /api/admin/posts/{postId}/images
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 45,
      "post_id": 123,
      "media_type": "image",
      "media_url": "https://example.com/image1.jpg",
      "caption": "First image",
      "order": 0,
      "created_at": "2026-04-11T12:00:00.000Z"
    },
    {
      "id": 46,
      "post_id": 123,
      "media_type": "video",
      "media_url": "https://example.com/video.mp4",
      "caption": "Video content",
      "order": 1,
      "created_at": "2026-04-11T12:01:00.000Z"
    }
  ]
}
```

## Categories API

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
    },
    {
      "id": 2,
      "name": "News",
      "slug": "news",
      "description": "Latest news and updates from around the world",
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

### 3. Update Category (Admin/Encoder Only)
```http
PUT /api/admin/categories/{id}
```

### 4. Delete Category (Admin/Encoder Only)
```http
DELETE /api/admin/categories/{id}
```

## Tags API

### 1. Get All Tags
```http
GET /api/tags
```

### 2. Create Tag (Admin/Encoder Only)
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

### 3. Update Tag (Admin/Encoder Only)
```http
PUT /api/admin/tags/{id}
```

### 4. Delete Tag (Admin/Encoder Only)
```http
DELETE /api/admin/tags/{id}
```

## Post Interactions API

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

**Response:**
```json
{
  "success": true,
  "message": "Comment added successfully",
  "data": {
    "id": 78,
    "content": "Great article! Very informative.",
    "user": {
      "id": 2,
      "name": "John Doe"
    },
    "created_at": "2026-04-11T13:00:00.000Z"
  }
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

## Admin Management Endpoints

### 1. Get All Posts (Admin Panel)
```http
GET /api/admin/posts
```

**Query Parameters:**
- `status` (optional): Filter by status
- `category` (optional): Filter by category
- `author` (optional): Filter by author ID
- `search` (optional): Search in title and content
- `date_from` (optional): Filter posts from date
- `date_to` (optional): Filter posts to date

### 2. Get Post Statistics
```http
GET /api/admin/posts/statistics
```

**Response:**
```json
{
  "success": true,
  "data": {
    "total_posts": 150,
    "published_posts": 120,
    "draft_posts": 30,
    "featured_posts": 25,
    "total_likes": 2340,
    "total_comments": 567,
    "total_shares": 890,
    "posts_by_category": {
      "tech-tips": 45,
      "news": 30,
      "business": 25,
      "finance": 20
    },
    "recent_posts": [...]
  }
}
```

## Error Responses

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

## Data Models

### Post Model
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

### PostMedia Model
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

### Category Model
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

## Usage Examples

### Frontend Integration Example (JavaScript)

```javascript
// Fetch posts with category filter
async function fetchPosts(category = null, page = 1) {
  const params = new URLSearchParams({
    page: page.toString(),
    limit: '10'
  });
  
  if (category) {
    params.append('category', category);
  }
  
  try {
    const response = await fetch(`/api/posts?${params}`, {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      }
    });
    
    const data = await response.json();
    return data;
  } catch (error) {
    console.error('Error fetching posts:', error);
  }
}

// Create post with multiple images
async function createPost(postData) {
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

createPost(newPost);
```

### React Component Example

```jsx
import React, { useState, useEffect } from 'react';

const BlogPostList = ({ category }) => {
  const [posts, setPosts] = useState([]);
  const [loading, setLoading] = useState(true);
  const [page, setPage] = useState(1);

  useEffect(() => {
    fetchPosts(category, page);
  }, [category, page]);

  const fetchPosts = async (cat, pageNum) => {
    setLoading(true);
    try {
      const response = await fetch(`/api/posts?category=${cat}&page=${pageNum}`, {
        headers: {
          'Authorization': `Bearer ${localStorage.getItem('token')}`
        }
      });
      const data = await response.json();
      setPosts(data.data);
    } catch (error) {
      console.error('Error:', error);
    } finally {
      setLoading(false);
    }
  };

  if (loading) return <div>Loading...</div>;

  return (
    <div className="blog-posts">
      {posts.map(post => (
        <article key={post.id} className="blog-post">
          <img src={post.featured_image} alt={post.title} />
          <h2>{post.title}</h2>
          <p>{post.excerpt}</p>
          <div className="meta">
            <span>By {post.author.name}</span>
            <span>{post.likes_count} likes</span>
            <span>{post.comments_count} comments</span>
            <span>{post.shares_count} shares</span>
          </div>
          <div className="categories">
            {post.categories.map(cat => (
              <span key={cat.id} className="category">{cat.name}</span>
            ))}
          </div>
          {post.media.length > 0 && (
            <div className="post-images">
              {post.media.map(media => (
                <img 
                  key={media.id} 
                  src={media.media_url} 
                  alt={media.caption}
                  className="post-media"
                />
              ))}
            </div>
          )}
        </article>
      ))}
    </div>
  );
};
```

## Testing

### Postman Collection Example

```json
{
  "info": {
    "name": "Blog API",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "item": [
    {
      "name": "Get Posts",
      "request": {
        "method": "GET",
        "header": [
          {
            "key": "Authorization",
            "value": "Bearer {{token}}"
          }
        ],
        "url": {
          "raw": "{{base_url}}/api/posts?category=tech-tips&limit=10",
          "host": ["{{base_url}}"],
          "path": ["api", "posts"],
          "query": [
            {"key": "category", "value": "tech-tips"},
            {"key": "limit", "value": "10"}
          ]
        }
      }
    },
    {
      "name": "Create Post",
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
            "content": "<h2>Test Content</h2><p>This is a test post.</p>",
            "excerpt": "Test post excerpt",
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

## Rate Limiting

- **Public endpoints**: 100 requests per minute
- **Authenticated endpoints**: 200 requests per minute  
- **Admin endpoints**: 300 requests per minute

## Caching

- **Post listings**: Cached for 5 minutes
- **Individual posts**: Cached for 10 minutes
- **Categories and tags**: Cached for 1 hour

## SEO Optimization

All posts include SEO fields that are automatically used for meta tags:
- `seo_title` - Page title (max 70 characters)
- `seo_description` - Meta description (max 160 characters)
- `seo_keywords` - Meta keywords
- `featured_image` - Open Graph image

## Webhooks

The system supports webhooks for:
- Post published
- Post updated
- Comment added
- Post liked

Configure webhooks in the admin panel to receive real-time notifications.

---

This documentation covers all the enhanced blog system features including multiple image support, categories, interactions, and comprehensive API endpoints for frontend integration.
