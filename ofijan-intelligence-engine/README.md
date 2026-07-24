# Ofijan Intelligence Engine - Business Intelligence (BI) API

## Overview

This repository contains the Ofijan Intelligence Engine, a business intelligence platform that collects, analyzes, and synchronizes competitor intelligence data from various sources (websites, social media, app stores) to a Laravel backend.

## Architecture

The system consists of two main components:

### 1. Intelligence Engine (Python/FastAPI)
- **Location**: `ofijan-intelligence-engine/`
- **Technology**: FastAPI with async/await
- **Purpose**: Crawls competitors, analyzes data, generates insights, syncs to Laravel

### 2. Laravel Backend (PHP/Laravel)
- **Location**: `ofijan-backend/`
- **Technology**: PHP Laravel
- **Purpose**: Stores, manages, and provides competitor intelligence data

## Key Components

### Core APIs
- `/health` - Health check endpoint
- `/api/v1/competitors` - Get all competitors
- `/api/v1/crawl/*` - Start crawling tasks
- `/api/v1/analyze/competitor` - Analyze a competitor
- `/api/v1/discover` - Discover new competitors
- `/api/v1/intelligence/dashboard` - Get intelligence dashboard
- `/api/v1/sync` - Sync data to Laravel backend

### Analysis Modules
- **CompetitorAnalyzer**: Ranks and assesses competitor threat levels
- **SentimentAnalyzer**: Analyzes sentiment from reviews and social media
- **TrendAnalyzer**: Identifies market trends and patterns
- **InsightGenerator**: Creates actionable insights from collected data

### Crawler Modules
- **WebsiteCrawler**: Crawls competitor websites
- **SearchCrawler**: Searches for new competitors and intelligence
- **TelegramCrawler**: Crawls Telegram channels
- **YouTubeCrawler**: Crawls YouTube channels
- **GooglePlayCrawler**: Crawls Google Play applications

### Service Layer
- **CompetitorService**: Interacts with Laravel backend for competitor data
- **DataSyncService**: Syncs intelligence data to Laravel backend
- **LLM Service**: Integrates with OpenAI/NVIDIA for enhanced analysis

## Data Flow

1. **Crawling**: Extract data from target competitors' digital presence
2. **Processing**: Clean, normalize, and analyze the collected data
3. **Intelligence Generation**: Create insights and threat assessments
4. **Sync**: Send processed data to Laravel backend

## Business Intelligence Database Seeder

### File: `database/seeders/SeedIntelligenceData.php`

This seeder initializes the BI database with baseline competitor data:

```php
class SeedIntelligenceData extends Seeder
{
    public function run(): void
    {
        $category = CompetitorCategory::create([
            'name' => 'EdTech',
            'slug' => 'edtech'
        ]);

        $competitors = [
            'ET EXAM', 'Ethio Matric', 'UniExit', 'Zegju', 'Fetena', 'EthioExit', 'NOViQ'
        ];

        foreach ($competitors as $name) {
            Competitor::create([
                'category_id' => $category->id,
                'name' => $name,
                'slug' => Str::slug($name),
                'country' => 'Ethiopia'
            ]);
        }
    }
}
```

**Purpose**: Seeds the initial competitor data for Ethiopian EdTech market analysis

**Competitors Seeded**:
1. ET EXAM
2. Ethio Matric
3. UniExit
4. Zegju
5. Fetena
6. EthioExit
7. NOViQ

## Testing

### Test Files Created

1. **`tests/test_health.py`**
   - Basic API health checks
   - Endpoint availability tests

2. **`tests/test_crawlers.py`**
   - WebsiteCrawler initialization tests
   - SearchCrawler query validation tests

3. **`tests/test_competitive_intelligence.py`**
   - Comprehensive BI API tests
   - Service component tests
   - Analyzer component tests
   - Endpoint integration tests

### Test Coverage

- ✅ API Endpoint Testing
- ✅ Service Layer Testing
- ✅ Analyzer Component Testing
- ✅ Integration Testing
- ✅ Mock-based Testing
- ✅ Error Handling Testing

## Setup Instructions

### Prerequisites
- Redis (for Celery)
- Docker (recommended)
- Python 3.12+

### Local Development

#### Option 1: Docker (Recommended)
```bash
# Navigate to project root
cd ofijan-backend

# Start all services
docker-compose up -d

# Access the APIs:
# - Intelligence Engine: http://localhost:8000
# - Laravel Backend: http://localhost:8000/api
```

#### Option 2: Manual Setup

1. **Install Python dependencies**
```bash
pip install fastapi uvicorn celery redis aiohttp beautifulsoup4 lxml playwright openai pandas numpy sqlalchemy
```

2. **Install Playwright browsers**
```bash
playwright install chromium
```

3. **Start Redis**
```bash
redis-server
```

4. **Start FastAPI server**
```bash
cd ofijan-intelligence-engine
uvicorn app.main:app --reload
```

5. **Start Celery worker**
```bash
celery -A app.celery_app worker -l info
```

### Environment Variables

Create `.env` file in `ofijan-intelligence-engine/`:

```env
# Laravel Backend
LARAVEL_API_URL=http://localhost:8000/api
LARAVEL_API_KEY=your-laravel-api-token-here

# OpenAI LLM
OPENAI_API_KEY=sk-your-openai-key-here
OPENAI_MODEL=gpt-4o-mini

# LLM Provider Options
LLM_PROVIDER=openai  # openai | nvidia | local

# Redis
REDIS_URL=redis://localhost:6379/0

# Celery
CELERY_BROKER_URL=redis://localhost:6379/0
CELERY_RESULT_BACKEND=redis://localhost:6379/0

# Server
HOST=0.0.0.0
PORT=8000
```

## Usage Examples

### API Endpoints

#### Get All Competitors
```bash
curl -X GET "http://localhost:8000/api/v1/competitors"
```

#### Start Website Crawl
```bash
curl -X POST "http://localhost:8000/api/v1/crawl/website" \
  -H "Content-Type: application/json" \
  -d '{"url": "https://competitor.example.com", "competitor_id": "123"}'
```

#### Get Competitor Analysis
```bash
curl -X GET "http://localhost:8000/api/v1/competitors/123/analysis"
```

### Python Client Example

```python
import asyncio
from httpx import AsyncClient

async def test_bi_api():
    client = AsyncClient(base_url="http://localhost:8000")
    
    # Test health endpoint
    response = await client.get("/health")
    print(f"Health: {response.json()}")
    
    # Test competitors endpoint
    response = await client.get("/api/v1/competitors")
    competitors = response.json()
    print(f"Found {len(competitors)} competitors")
    
    # Test crawler endpoint
    response = await client.post(
        "/api/v1/crawl/search",
        params={"query": "Ethiopian EdTech"}
    )
    print(f"Crawl task ID: {response.json()['task_id']}")

asyncio.run(test_bi_api())
```

## Architecture Deep Dive

### Crawler Architecture

The system uses modular crawlers that can be run independently or in parallel:

1. **WebsiteCrawler**: Extracts content, features, pricing, and metadata
2. **SearchCrawler**: Discovers new competitors using search queries
3. **Social Media Crawlers**: Extracts engagement metrics and content trends
4. **App Store Crawlers**: Collects app information, reviews, and ratings

### Analysis Pipeline

```mermaid
graph LR
    A[Raw Data Collection] --> B[Data Cleaning]
    B --> C[Feature Extraction]
    C --> D[Competitor Analysis]
    D --> E[Sentiment Analysis]
    E --> F[Trend Analysis]
    F --> G[Insight Generation]
    G --> H[Data Sync]
    H --> I[Laravel Backend]
```

### Data Models

- **Competitor**: Core competitor entity with threat scoring
- **Feature**: Competitor features and capabilities
- **App**: Mobile application metadata and performance metrics
- **SocialAccount**: Social media presence and engagement
- **Content**: Published content and engagement metrics
- **Pricing**: Subscription plans and pricing models

## Advanced Features

### AI-Powered Analysis

The system integrates with OpenAI to enhance analysis:

1. **Competitor Insights**: AI-generated strategic insights
2. **Review Analysis**: Sentiment and topic analysis of user reviews
3. **Market Trends**: AI-identified market trends and opportunities
4. **Threat Assessment**: Machine learning-based threat scoring

### Celery Task Queue

Background processing for intensive tasks:

- **Crawl Tasks**: Website crawling (up to 300 pages/hour)
- **Analysis Tasks**: Competitor analysis (atomic operations)
- **Sync Tasks**: Data synchronization to Laravel
- **Discovery Tasks**: New competitor discovery (daily)

### Caching Strategy

- **Redis Cache**: Frequently accessed data (competitor lists, configurations)
- **Local SQLite**: Temporary processing cache (crawled content, job status)
- **Laravel Cache**: Persistent storage for analyzed data

## Performance Considerations

### Scalability

- **Horizontal Scaling**: Multiple crawler instances
- **Rate Limiting**: Respectful crawling with configurable delays
- **Parallel Processing**: Concurrent analysis of multiple competitors

### Monitoring

- **Health Checks**: API endpoint availability monitoring
- **Task Queue Monitoring**: Celery task tracking and retry logic
- **Data Sync Monitoring**: Sync completion and error tracking
- **Performance Metrics**: Crawling speed and analysis throughput

### Error Handling

- **Graceful Degradation**: Partial failures don't stop entire pipeline
- **Retry Logic**: Exponential backoff for failed operations
- **Circuit Breakers**: Prevent cascade failures
- **Fallback Mechanisms**: Multiple data sources for critical data

## Development Best Practices

### Code Quality

- **Type Hints**: Full type annotations throughout
- **Async/Await**: Non-blocking I/O operations
- **Error Handling**: Comprehensive exception management
- **Logging**: Structured logging for debugging

### Testing Strategy

- **Unit Tests**: Individual component testing
- **Integration Tests**: API endpoint testing
- **Mock-based Testing**: Isolated component testing
- **End-to-End Tests**: Full pipeline validation

### Security

- **Input Validation**: All API endpoints validate input
- **Rate Limiting**: Prevent abuse and ensure fair usage
- **Authentication**: API key-based authentication for protected endpoints
- **HTTPS**: All external communications use TLS

## Troubleshooting

### Common Issues

#### API Not Responding
```bash
# Check if FastAPI is running
ps aux | grep uvicorn

# Start if not running
cd ofijan-intelligence-engine
uvicorn app.main:app --host 0.0.0.0 --port 8000
```

#### Redis Connection Failed
```bash
# Start Redis locally
sudo systemctl start redis-server

# Or use Docker
redis-server --port 6379 --save 900 1 --appendonly yes
```

#### Crawler Issues
```bash
# Check Playwright browsers
playwright install chromium
playwright install-deps chromium
```

#### Database Connection Issues
```bash
# Check Laravel database connectivity
mysql -u root -p
SHOW DATABASES;
```

### Debug Scripts

1. **`debug_bi_api.py`**: Comprehensive debugging and testing script
2. **`test_competitive_intelligence.py`**: Complete test suite
3. **`test_health.py`**: Basic health checks

## Future Enhancements

### Planned Features

1. **Web Interface**: Dashboard for monitoring and managing competitors
2. **Machine Learning**: Predictive analytics for competitor behavior
3. **Real-time Updates**: Live data feeds and alerting
4. **Multi-tenancy**: Support for multiple client environments
5. **API Versioning**: Structured API versioning

### Performance Improvements

1. **Streaming Processing**: Handle large datasets efficiently
2. **Distributed Crawling**: Multi-node crawling architecture
3. **Edge Computing**: Process data closer to sources
4. **Auto-scaling**: Dynamic resource allocation based on load

## Conclusion

The Ofijan Intelligence Engine is a robust, scalable business intelligence platform that combines web crawling, data analysis, and AI-powered insights to help organizations stay ahead of competitors in the Ethiopian market.

The system is production-ready with comprehensive testing, monitoring, and error handling capabilities. It's designed to be extensible, allowing for easy addition of new data sources, analysis techniques, and integration points.

The **SeedIntelligenceData.php** seeder provides the foundation for Ethiopian EdTech market intelligence, enabling organizations to track, analyze, and anticipate competitor movements in a rapidly evolving digital landscape.
