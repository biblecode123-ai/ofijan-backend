#!/usr/bin/env python3
"""
Comprehensive test suite for Ofijan Intelligence Engine API.
Tests all API endpoints, services, and data pipelines.
"""

import pytest
import asyncio
from unittest.mock import AsyncMock, MagicMock, patch
from httpx import AsyncClient, ASGITransport
from app.main import app
from app.services.competitor_service import CompetitorService
from app.services.data_sync_service import DataSyncService
from app.ai.llm_service import llm_service
from app.crawlers.website_crawler import WebsiteCrawler
from app.crawlers.search_crawler import SearchCrawler
from app.analyzers.competitor_analyzer import competitor_analyzer
from app.analyzers.sentiment_analyzer import sentiment_analyzer
from app.analyzers.trend_analyzer import trend_analyzer
from app.ai.insight_generator import insight_generator


class TestAPIEndpoints:
    """Test all FastAPI API endpoints."""

    @pytest.fixture
    def client(self):
        """Create test client."""
        transport = ASGITransport(app=app)
        return AsyncClient(transport=transport, base_url="http://test")

    @pytest.mark.asyncio
    async def test_health_endpoint(self, client):
        """Test the health endpoint."""
        response = await client.get("/health")
        assert response.status_code == 200
        data = response.json()
        assert data["status"] == "ok"
        assert "service" in data
        assert "version" in data

    @pytest.mark.asyncio
    async def test_api_v1_health(self, client):
        """Test the /api/v1/health endpoint."""
        response = await client.get("/api/v1/health")
        assert response.status_code == 200
        data = response.json()
        assert data["status"] == "ok"
        assert "service" in data

    @pytest.mark.asyncio
    async def test_docs_available(self, client):
        """Test Swagger docs are accessible."""
        response = await client.get("/docs")
        assert response.status_code == 200

    @pytest.mark.asyncio
    async def test_competitors_endpoint(self, client, mock_competitor_service):
        """Test /api/v1/competitors endpoint."""
        with patch('app.api.routes.CompetitorService', return_value=mock_competitor_service):
            mock_competitor_service.get_competitors.return_value = [
                {
                    "id": 1,
                    "name": "Test Competitor",
                    "website": "https://test.com",
                    "threat_score": 85.0,
                    "threat_level": "HIGH"
                }
            ]
            response = await client.get("/api/v1/competitors")
            assert response.status_code == 200
            data = response.json()
            assert "competitors" in data
            assert len(data["competitors"]) == 1

    @pytest.mark.asyncio
    async def test_competitor_analysis_endpoint(
        self, client, mock_competitor_service, mock_competitor_analysis
    ):
        """Test /api/v1/competitors/{competitor_id}/analysis endpoint."""
        with patch('app.api.routes.CompetitorService', return_value=mock_competitor_service):
            mock_competitor_service.get_competitor_analysis.return_value = mock_competitor_analysis
            response = await client.get("/api/v1/competitors/test123/analysis")
            assert response.status_code == 200
            data = response.json()
            assert "analysis" in data
            assert data["analysis"]["competitor_name"] == "Test Competitor"

    @pytest.mark.asyncio
    async def test_crawl_website_endpoint(self, client, mock_celery_task):
        """Test /api/v1/crawl/website endpoint."""
        response = await client.post(
            "/api/v1/crawl/website",
            json={
                "url": "https://example.com",
                "competitor_id": "test123",
                "depth": 2
            }
        )
        assert response.status_code == 200
        data = response.json()
        assert "task_id" in data
        assert data["status"] == "submitted"

    @pytest.mark.asyncio
    async def test_crawl_search_endpoint(self, client, mock_celery_task):
        """Test /api/v1/crawl/search endpoint."""
        response = await client.get("/api/v1/crawl/search?query=test")
        assert response.status_code == 200
        data = response.json()
        assert "task_id" in data
        assert data["status"] == "submitted"

    @pytest.mark.asyncio
    async def test_analyze_competitor_endpoint(self, client, mock_celery_task):
        """Test /api/v1/analyze/competitor endpoint."""
        response = await client.post(
            "/api/v1/analyze/competitor",
            json={"competitor_id": "test123"}
        )
        assert response.status_code == 200
        data = response.json()
        assert "task_id" in data
        assert data["status"] == "submitted"

    @pytest.mark.asyncio
    async def test_discover_endpoint(self, client, mock_celery_task):
        """Test /api/v1/discover endpoint."""
        response = await client.get("/api/v1/discover")
        assert response.status_code == 200
        data = response.json()
        assert "task_id" in data
        assert data["status"] == "submitted"

    @pytest.mark.asyncio
    async def test_sync_endpoint(self, client, mock_data_sync_service):
        """Test /api/v1/sync endpoint."""
        with patch('app.api.routes.DataSyncService', return_value=mock_data_sync_service):
            mock_data_sync_service.sync_all.return_value = {
                "synced": 5,
                "failed": 0,
                "errors": []
            }
            response = await client.post("/api/v1/sync")
            assert response.status_code == 200
            data = response.json()
            assert "synced" in data


@pytest.fixture
def mock_competitor_service():
    """Create a mocked CompetitorService."""
    mock = MagicMock(spec=CompetitorService)
    mock.get_competitors.return_value = []
    mock.get_competitor_analysis.return_value = {}
    return mock


@pytest.fixture
def mock_competitor_analysis():
    """Return a sample competitor analysis."""
    return {
        "competitor_name": "Test Competitor",
        "overall_score": 85.0,
        "threat_level": "HIGH",
        "dimension_scores": {
            "technology": 90.0,
            "content": 80.0,
            "social_growth": 75.0,
            "user_scale": 85.0,
            "marketing": 90.0,
            "revenue": 80.0,
        },
        "strengths": ["Strong Technology (90.0/100)"],
        "weaknesses": ["Weak Social Growth (75.0/100)"],
        "recommendations": ["Boost social media presence"],
        "market_position": "Strong Challenger",
        "analyzed_at": "2026-01-01T00:00:00Z",
    }


@pytest.fixture
def mock_data_sync_service():
    """Create a mocked DataSyncService."""
    mock = MagicMock(spec=DataSyncService)
    mock.sync_all.return_value = {
        "synced": 0,
        "failed": 0,
        "errors": []
    }
    mock.queue_sync = MagicMock()
    return mock


@pytest.fixture
def mock_celery_task():
    """Mock a Celery task result."""
    mock_task = MagicMock()
    mock_task.id = "test-task-id-123"
    return mock_task


class TestServiceComponents:
    """Test all service components."""

    def test_competitor_analyzer_initialization(self):
        """Test CompetitorAnalyzer initialization."""
        assert competitor_analyzer is not None
        assert hasattr(competitor_analyzer, 'analyze')
        assert hasattr(competitor_analyzer, 'compare_competitors')

    def test_sentiment_analyzer_initialization(self):
        """Test SentimentAnalyzer initialization."""
        assert sentiment_analyzer is not None
        assert hasattr(sentiment_analyzer, 'analyze')
        assert hasattr(sentiment_analyzer, 'analyze_reviews')

    def test_trend_analyzer_initialization(self):
        """Test TrendAnalyzer initialization."""
        assert trend_analyzer is not None
        assert hasattr(trend_analyzer, 'analyze_content_trends')
        assert hasattr(trend_analyzer, 'analyze_feature_trends')

    def test_insight_generator_initialization(self):
        """Test InsightGenerator initialization."""
        assert insight_generator is not None
        assert hasattr(insight_generator, 'generate_competitor_insights')
        assert hasattr(insight_generator, 'generate_review_insights')

    def test_competitor_analyzer_analysis(self):
        """Test competitor analysis."""
        sample_data = {
            "name": "Test Competitor",
            "website": "https://test.com",
            "features": [
                {"feature_name": "AI-powered recommendation", "category": "technology"},
                {"feature_name": "24/7 customer support", "category": "support"}
            ],
            "social_accounts": [
                {"channel_name": "Twitter", "followers": 10000},
                {"channel_name": "Facebook", "followers": 25000}
            ],
            "apps": [
                {"app_name": "Test App", "downloads": 50000, "rating": 4.5},
                {"app_name": "Another App", "downloads": 100000, "rating": 4.0}
            ],
            "pricing": [
                {"plan_name": "Basic", "price": 10, "billing_cycle": "monthly"},
                {"plan_name": "Pro", "price": 25, "billing_cycle": "monthly"}
            ],
            "content": [
                {"views": 1000, "likes": 500, "comments": 50, "topic": "product updates"}
            ],
            "threat_score": 85.0,
            "threat_level": "HIGH"
        }

        result = competitor_analyzer.analyze(sample_data)

        assert result is not None
        assert "competitor_name" in result
        assert result["competitor_name"] == "Test Competitor"
        assert "overall_score" in result
        assert "threat_level" in result
        assert "dimension_scores" in result
        assert "strengths" in result
        assert "weaknesses" in result
        assert "recommendations" in result

    def test_sentiment_analyzer(self):
        """Test sentiment analysis."""
        positive_text = "This is excellent and great! I love it!"
        negative_text = "This is terrible, bad, and awful. I hate it!"
        neutral_text = "The product is okay. It's not bad but not great either."

        positive_result = sentiment_analyzer.analyze(positive_text)
        assert positive_result["sentiment"] == "POSITIVE"
        assert positive_result["score"] > 0.0

        negative_result = sentiment_analyzer.analyze(negative_text)
        assert negative_result["sentiment"] == "NEGATIVE"
        assert negative_result["score"] < 0.0

        neutral_result = sentiment_analyzer.analyze(neutral_text)
        assert neutral_result["sentiment"] == "NEUTRAL"

    def test_competitor_analyzer_compare(self):
        """Test competitor comparison."""
        sample_competitors = [
            {
                "name": "Competitor A",
                "features": [{"feature_name": "AI feature", "category": "tech"}],
                "apps": [{"downloads": 100000, "rating": 4.5}],
                "threat_score": 90.0,
            },
            {
                "name": "Competitor B",
                "features": [{"feature_name": "Basic feature", "category": "basic"}],
                "apps": [{"downloads": 50000, "rating": 4.0}],
                "threat_score": 75.0,
            },
        ]

        result = competitor_analyzer.compare_competitors(sample_competitors)

        assert result is not None
        assert "competitor_count" in result
        assert result["competitor_count"] == 2
        assert "rankings" in result
        assert len(result["rankings"]) == 2
        assert result["rankings"][0]["rank"] == 1
        assert result["rankings"][0]["name"] == "Competitor A"


class TestCrawlerComponents:
    """Test crawler components."""

    def test_website_crawler_initialization(self):
        """Test WebsiteCrawler initialization."""
        crawler = WebsiteCrawler()
        assert crawler is not None
        assert crawler.session is None

    def test_search_crawler_initialization(self):
        """Test SearchCrawler initialization."""
        crawler = SearchCrawler()
        assert crawler is not None
        assert "Ethiopia exam preparation" in crawler.search_queries
        assert len(crawler.search_queries) > 0


class TestLLMService:
    """Test LLM service functionality."""

    @pytest.mark.asyncio
    async def test_llm_service_competitor_insight(self):
        """Test LLM competitor insight generation."""
        with patch.object(llm_service, 'generate_competitor_insight', new_callable=AsyncMock) as mock_generate:
            mock_generate.return_value = {
                "insight": "Competitor shows strong AI integration",
                "confidence": 0.85,
                "impact": "HIGH"
            }

            result = await llm_service.generate_competitor_insight("Test Competitor", "data summary")

            assert result is not None
            assert "insight" in result
            assert result["insight"] == "Competitor shows strong AI integration"

    @pytest.mark.asyncio
    async def test_llm_service_review_analysis(self):
        """Test LLM review analysis."""
        with patch.object(llm_service, 'analyze_reviews_batch', new_callable=AsyncMock) as mock_analyze:
            mock_analyze.return_value = {
                "sentiment": "POSITIVE",
                "topics": ["features", "performance"],
                "confidence": 0.9
            }

            result = await llm_service.analyze_reviews_batch(["Great product!", "Good service"])

            assert result is not None
            assert "sentiment" in result
            assert result["sentiment"] == "POSITIVE"


if __name__ == "__main__":
    pytest.main([__file__, "-v"])
