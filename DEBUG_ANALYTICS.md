# Debugging Guide for /api/admin/detailed-analytics 500 Error

## 1. Check Laravel Logs

### Primary Log Location
```bash
# Check the most recent errors
tail -50 storage/logs/laravel.log

# Filter for analytics-related errors
grep -n "detailed-analytics\|AdminController::getDetailedAnalytics" storage/logs/laravel.log

# Check for database errors
grep -n "SQLSTATE\|Column not found\|PDOException" storage/logs/laravel.log
```

### Enable Debug Mode
```bash
# Set in .env
APP_DEBUG=true
APP_LOG_LEVEL=debug

# Clear config cache
php artisan config:clear
php artisan cache:clear
```

## 2. Test API Directly

### Using curl
```bash
# Test the endpoint directly
curl -X GET "http://localhost:8000/api/admin/detailed-analytics" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -v

# Test without authentication (should get 401)
curl -X GET "http://localhost:8000/api/admin/detailed-analytics" \
  -H "Accept: application/json" \
  -v
```

### Using Browser/Postman
1. Open browser to: `http://localhost:8000/api/admin/detailed-analytics`
2. Check Network tab for response details
3. Look at Response Headers and Body

## 3. Database Schema Verification

### Check Tables Exist
```bash
# In Laravel Tinker
php artisan tinker
>>> Schema::hasTable('questions');
>>> Schema::hasTable('topics');
>>> Schema::hasTable('exam_categories');
>>> Schema::hasTable('exams');
>>> Schema::hasTable('exam_attempts');
```

### Check Columns
```bash
# In Laravel Tinker
>>> Schema::getColumnListing('questions');
>>> Schema::getColumnListing('topics');
>>> Schema::hasColumn('questions', 'exam_id'); // Should return false
>>> Schema::hasColumn('questions', 'topic_id'); // Should return true
```

### Test Query Manually
```bash
# In Laravel Tinker
>>> \DB::table('questions')->join('topics', 'questions.topic_id', '=', 'topics.id')->count();
>>> \DB::table('exam_categories')->count();
>>> \DB::table('exam_attempts')->count();
```

## 4. Model Relationship Testing

### Test Relationships in Tinker
```bash
# Test category relationships
>>> $category = \App\Models\ExamCategory::first();
>>> $category->exams()->count();
>>> $category->topics()->count();

# Test question-topic relationship
>>> $question = \App\Models\Question::first();
>>> $question->topic;
>>> $question->topic->category;
```

## 5. Controller Method Isolation

### Create Test Route
```php
// Add to routes/api.php temporarily
Route::get('/debug-analytics', function () {
    try {
        $categories = \App\Models\ExamCategory::all();
        return response()->json(['categories_count' => $categories->count()]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});
```

### Test Step by Step
```php
// Add to routes/api.php temporarily
Route::get('/debug-analytics-step1', function () {
    try {
        $now = \Carbon\Carbon::now();
        return response()->json(['now' => $now->toDateTimeString()]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::get('/debug-analytics-step2', function () {
    try {
        $stats = [
            'daily' => \App\Models\ExamAttempt::whereDate('created_at', \Carbon\Carbon::now()->toDateString())->count(),
        ];
        return response()->json($stats);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});
```

## 6. Migration Status Check

### Check Migration Status
```bash
# Show all migrations and their status
php artisan migrate:status

# Check if the critical migration ran
php artisan migrate:status | grep "2026_04_11_070000_fix_critical_schema_issues"
```

### Rollback and Re-run if Needed
```bash
# WARNING: This will rollback the last migration
php artisan migrate:rollback --step=1

# Re-run the migration
php artisan migrate
```

## 7. Performance Monitoring

### Enable Query Log
```php
// Add to controller method temporarily
\DB::enableQueryLog();
// ... your code here
$queries = \DB::getQueryLog();
\Log::info('Queries executed:', $queries);
```

### Check Memory Usage
```php
// Add to controller method
$memoryUsage = memory_get_usage(true);
\Log::info('Memory usage: ' . $memoryUsage / 1024 / 1024 . ' MB');
```

## 8. Frontend Debugging

### Browser Console
```javascript
// Test API call directly
fetch('/api/admin/detailed-analytics')
  .then(response => response.json())
  .then(data => console.log('Success:', data))
  .catch(error => console.error('Error:', error));

// Check network tab for:
// - Request URL
// - Request headers (especially Authorization)
// - Response status
// - Response body
```

### Use Enhanced Analytics API
```typescript
// Import the enhanced API
import { getDetailedAnalytics } from '@/lib/analytics-api';

// Use with better error handling
try {
  const data = await getDetailedAnalytics();
  console.log('Analytics loaded:', data);
} catch (error) {
  console.error('Analytics failed:', error.message);
}
```

## 9. Common Issues and Solutions

### Issue: "Column not found: exam_id"
**Solution**: The exam_id column was dropped. Use topic-based relationships instead.

### Issue: "Connection refused"
**Solution**: Check if Laravel server is running on correct port.

### Issue: "Authentication required"
**Solution**: Provide valid Bearer token in Authorization header.

### Issue: "SQLSTATE[HY000] [2002] Connection refused"
**Solution**: Check database connection in .env file.

## 10. Quick Fix Checklist

1. [ ] Laravel server running (`php artisan serve`)
2. [ ] Database connection working
3. [ ] Migration `2026_04_11_070000_fix_critical_schema_issues` applied
4. [ ] No `exam_id` references in code
5. [ ] Proper authentication token provided
6. [ ] Route exists and is accessible
7. [ ] Error logging enabled

## 11. Production Debugging

### Check Production Logs
```bash
# On production server
tail -f storage/logs/laravel.log | grep "detailed-analytics"

# Check web server logs
tail -f /var/log/nginx/error.log
tail -f /var/log/apache2/error.log
```

### Health Check Endpoint
```php
// Add to routes/api.php
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'database' => \Schema::hasTable('questions'),
        'timestamp' => now()->toISOString(),
    ]);
});
```

## 12. Monitoring Setup

### Add Monitoring to Controller
```php
// Add to getDetailedAnalytics method
$start = microtime(true);
\Log::info('Analytics request started', ['user_id' => auth()->id()]);

// ... your code here

$duration = microtime(true) - $start;
\Log::info('Analytics request completed', [
    'duration' => $duration,
    'categories_count' => count($stats['categories'])
]);
```

This comprehensive debugging guide should help identify and resolve any issues with the `/api/admin/detailed-analytics` endpoint.
