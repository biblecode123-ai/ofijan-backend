# Seeders Update Summary

## Overview
All seeders have been updated to support the new features implemented in the system.

## Updated Seeders

### 1. BlogCategorySeeder.php
**Changes Made:**
- Added new categories: `sport` and `software and App`
- Updated category descriptions for all categories
- Total categories now: 10

**Categories Available:**
- `news` - Latest news and updates from around the world
- `jobs` - Job opportunities, career advice, and employment trends
- `business` - Business insights, entrepreneurship, and market analysis
- `finance` - Financial advice, investment tips, and economic news
- `tech-tips` - Technology tutorials, tips, and digital trends
- `science` - Scientific discoveries, research, and innovations
- `research` - Academic research findings and scholarly articles
- `sport` - Sports news, updates, and athletic events coverage
- `software and App` - Software reviews, app recommendations, and digital tools
- `exams-tips` - Study tips, exam preparation strategies, and educational guidance

### 2. PostSeeder.php
**Changes Made:**
- Added support for new categories (`sport`, `software and App`)
- Created sample posts for new categories:
  - "Breaking: Championship Finals Results 2026" (sport category)
  - "Top 10 Productivity Apps for 2026" (software and App category)
- Enhanced existing posts with proper share counts and platform tracking
- Maintained SEO optimization for all posts

**Sample Posts Added:**
```php
[
    // Sport category post
    [
        'title' => 'Breaking: Championship Finals Results 2026',
        'slug' => 'championship-finals-results-2026',
        'content' => '<h2>Championship Finals Highlights</h2>...',
        'categories' => [$categorySport?->id],
        'shares_count' => 189,
        'share_platforms' => ['facebook' => 95, 'twitter' => 62, 'linkedin' => 32],
    ],
    
    // Software and App category post
    [
        'title' => 'Top 10 Productivity Apps for 2026',
        'slug' => 'top-productivity-apps-2026',
        'content' => '<h2>Essential Productivity Apps</h2>...',
        'categories' => [$categorySoftwareApp?->id],
        'shares_count' => 267,
        'share_platforms' => ['facebook' => 134, 'twitter' => 86, 'linkedin' => 47],
    ],
]
```

### 3. PostMediaSeeder.php
**Changes Made:**
- Enhanced to support multiple media types: `image`, `video`, `document`
- Generates 1-4 media items per post randomly
- Creates appropriate URLs and captions based on media type
- Improved caption generation with contextual variations

**Media Types Supported:**
- **Images**: JPG files with visual content captions
- **Videos**: MP4 files with demonstration/tutorial captions
- **Documents**: PDF files with resource/reference captions

**Sample URLs Generated:**
```
https://example.com/posts/media/post-{id}-image-{index}.jpg
https://example.com/posts/media/post-{id}-video-{index}.mp4
https://example.com/posts/media/post-{id}-doc-{index}.pdf
```

### 4. ExamShuffleSettingsSeeder.php (NEW)
**Created:**
- Seeds exam shuffle settings for 5 existing exams
- Demonstrates different shuffle types: `all`, `specific`, `none`
- Includes example of specific question shuffling
- Created by admin user for testing purposes

**Sample Configuration:**
```php
ExamShuffleSettings::updateOrCreate(
    ['exam_id' => $exam->id],
    [
        'shuffle_questions' => true,
        'shuffle_options' => true,
        'shuffle_type' => ['all', 'specific', 'none'][$index % 3],
        'shuffle_specific_questions' => $index % 2 === 0 ? [1, 3, 5] : null,
        'enabled' => true,
        'created_by' => $admin->id,
    ]
);
```

### 5. QuestionShuffleRuleSeeder.php (NEW)
**Created:**
- Seeds question shuffle rules for 5 multiple choice questions
- Demonstrates all 4 shuffle strategies: `random`, `weighted`, `pattern`, `fixed`
- Includes advanced MCQ controls for each strategy
- Created by admin user for testing purposes

**Advanced Shuffle Examples:**

**Random Strategy:**
```php
'position_constraints' => [
    '0' => ['is_correct' => false], // Correct answer never first
    '3' => ['exclude_from_last' => true], // Wrong answer never last
],
'fixed_positions' => [
    ($index * 10 + 101) => 0, // Fix first option position
],
```

**Weighted Strategy:**
```php
'shuffle_weights' => [
    ($index * 10 + 101) => 3, // Higher weight for specific options
    ($index * 10 + 102) => 2,
    ($index * 10 + 103) => 1,
    ($index * 10 + 104) => 4,
],
'position_constraints' => [
    '1' => ['min_position' => 1], // Minimum position constraint
],
```

**Pattern Strategy:**
```php
'position_patterns' => [
    '0' => ['style' => 'bold'], // First option bold
    '2' => ['prefix' => '★'], // Third option gets star
],
'preserve_relative_order' => true,
```

**Fixed Strategy:**
```php
'choice_positions' => [
    ($index * 10 + 101) => 0, // Exact position control
    ($index * 10 + 102) => 2,
    ($index * 10 + 103) => null, // Can be shuffled
    ($index * 10 + 104) => 3,
],
'enable_adaptive_shuffling' => false,
```

### 6. DatabaseSeeder.php
**Changes Made:**
- Added new seeders to the call sequence:
  - `ExamShuffleSettingsSeeder::class`
  - `QuestionShuffleRuleSeeder::class`
- Maintained proper ordering with blog-related seeders
- Ensures all new features have sample data

## Usage Instructions

### To Run All Seeders:
```bash
# Run all seeders
php artisan db:seed

# Run specific seeders
php artisan db:seed --class=BlogCategorySeeder
php artisan db:seed --class=PostSeeder
php artisan db:seed --class=PostMediaSeeder
php artisan db:seed --class=ExamShuffleSettingsSeeder
php artisan db:seed --class=QuestionShuffleRuleSeeder
```

### Migration Requirements:
Before running seeders, ensure these migrations are executed:
```bash
# Blog system migrations
php artisan migrate
  
# Exam shuffling migrations  
php artisan migrate
```

## Testing Data Created

### Blog System:
- **10 Categories** with proper descriptions
- **10 Sample Posts** with realistic content and share data
- **40+ Media Items** across different types
- **Complete SEO** optimization for all posts

### Exam Shuffling System:
- **5 Exam Shuffle Settings** with different configurations
- **5 Question Shuffle Rules** demonstrating all strategies
- **Advanced MCQ Controls** for comprehensive testing
- **Real-world Examples** for frontend development

## Frontend Testing

### Blog Categories:
```javascript
// Test categories
const response = await fetch('/api/categories');
// Returns: news, jobs, business, finance, tech-tips, science, research, sport, software and App, exams-tips
```

### Blog Posts with Images:
```javascript
// Test posts with multiple images
const response = await fetch('/api/posts');
// Each post includes media array with 1-4 items of different types
```

### Exam Shuffling:
```javascript
// Test shuffle settings
const shuffleResponse = await fetch('/api/admin/exams/123/shuffle-settings');
// Returns complete shuffle configuration

// Test question shuffle rules
const rulesResponse = await fetch('/api/admin/exams/123/shuffle-question-rules');
// Returns advanced MCQ configurations for all strategies

// Test shuffle preview
const previewResponse = await fetch('/api/admin/exams/123/questions/1/shuffle-advanced-preview', {
    method: 'POST',
    body: JSON.stringify({ student_id: 789 })
});
```

All seeders are now fully updated to support the new features and provide comprehensive testing data for frontend development.
