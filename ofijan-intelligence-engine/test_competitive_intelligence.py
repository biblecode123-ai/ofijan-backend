#!/usr/bin/env python3
"""
Comprehensive Business Intelligence API Test Suite

This test suite validates the entire Ofijan Intelligence Engine API,
including all business intelligence endpoints, data pipelines, and
analysis capabilities.
"""

import pytest
import asyncio
import json
from unittest.mock import AsyncMock, MagicMock, patch
from datetime import datetime, timedelta
from typing import Dict, List

from httpx import AsyncClient, ASGITransport
from fastapi.testclient import TestClient

# Import all application components
from app.main import app
from app.api.routes import router
from app.services.competitor_service import CompetitorService
from app.services.data_sync_service import DataSyncService
from app.crawlers.website_crawler import WebsiteCrawler
from app.crawlers.search_crawler import SearchCrawler
from app.analyzers.competitor_analyzer import competitor_analyzer
from app.analyzers.sentiment_analyzer import sentiment_analyzer
from app.analyzers.trend_analyzer import trend_analyzer
from app.ai.llm_service import llm_service
from app.ai.insight_generator import insight_generator
from app.database.models import Competitor, CompetitorFeature, CompetitorApp, SocialAccount


class TestBusinessIntelligenceAPI:
    """Test suite for the entire Business Intelligence API."""

    @pytest.fixture
    def test_client(self):
        """Create a test client for the FastAPI application."""
        transport = ASGITransport(app=app)
        return AsyncClient(transport=transport, base_url="http://test")

    @pytest.fixture
    def mock_competitor_data(self):
        """Generate realistic mock competitor data for testing."""
        return {
            "id": 1,
            "uuid": "550e8400-e29b-41d4-a716-446655440000",
            "name": "EduTech Ethiopia",
            "slug": "edutech-ethiopia",
            "website": "https://edutech.et",
            "description": "AI-powered learning platform for Ethiopian students",
            "logo": "https://edutech.et/logo.png",
            "banner": "https://edutech.et/banner.jpg",
            "founded_year": 2018,
            "employee_count": "50-100",
            "headquarters": "Addis Ababa, Ethiopia",
            "target_market": "East Africa",
            "revenue_range": ["100k-500k"],
            "pricing_model": "Subscription",
            "subscription_price": "ETB 1200/month",
            "threat_score": 87.5,
            "threat_level": "HIGH",
            "is_active": True,
            "is_premium": False,
            "ai_discovered": True,
            "created_at": "2024-01-15T10:00:00Z",
            "updated_at": "2024-12-01T15:30:00Z",
        }

    @pytest.fixture
    def mock_competitor_with_features(self):
        """Generate mock competitor data with features, apps, and social accounts."""
        return {
            "id": 2,
            "uuid": "550e8400-e29b-41d4-a716-446655440001",
            "name": "SkillBridge",
            "website": "https://skillbridge.et",
            "features": [
                {"feature_name": "AI adaptive learning", "category": "Technology", "status": "AVAILABLE"},
                {"feature_name": "Offline mode", "category": "Technology", "status": "AVAILABLE"},
                {"feature_name": "Multi-language support", "category": "Feature", "status": "AVAILABLE"},
                {"feature_name": "Virtual classroom", "category": "Education", "status": "REMOVED"},
                {"feature_name": "Gamification", "category": "Engagement", "status": "AVAILABLE"},
            ],
            "apps": [
                {
                    "app_name": "SkillBridge Mobile",
                    "platform": "Android",
                    "package_name": "com.skillbridge.mobile",
                    "downloads": 125000,
                    "rating": 4.3,
                    "price": 0.0,
                    "store": "Google Play",
                },
                {
                    "app_name": "SkillBridge Web",
                    "platform": "Web",
                    "package_name": "web.skillbridge",
                    "downloads": 45000,
                    "rating": 4.1,
                    "price": 0.0,
                    "store": "Web",
                },
            ],
            "social_accounts": [
                {"channel_name": "@skillbridge_et", "platform": "Telegram", "followers": 8500},
                {"channel_name": "SkillBridgeET", "platform": "Twitter", "followers": 12000},
                {"channel_name": "SkillBridge Official", "platform": "Facebook", "followers": 25000},
            ],
            "content": [
                {
                    "type": "post",
                    "channel_name": "@skillbridge_et",
                    "topic": "New AI course launch",
                    "views": 2500,
                    "likes": 450,
                    "comments": 85,
                    "published_at": "2024-12-20T09:00:00Z",
                },
                {
                    "type": "post",
                    "channel_name": "SkillBridgeET",
                    "topic": "User feedback: feature request",
                    "views": 1800,
                    "likes": 320,
                    "comments": 95,
                    "published_at": "2024-12-19T14:30:00Z",
                },
            ],
            "pricing": [
                {"plan_name": "Basic", "price": 600, "currency": "ETB", "billing_cycle": "month", "duration_days": 30},
                {"plan_name": "Pro", "price": 1200, "currency": "ETB", "billing_cycle": "month", "duration_days": 30},
                {"plan_name": "Enterprise", "price": 3000, "currency": "ETB", "billing_cycle": "quarter", "duration_days": 90},
            ],
            "threat_score": 78.2,
            "threat_level": "HIGH",
            "market_position": "Strong Challenger",
            "social_growth_rate": 12.5,
            "user_scale": "Medium",
            "content_quality": "High",
        }

    @pytest.fixture
    def mock_celery_task(self):
        """Mock a Celery task result."""
        mock_task = MagicMock()
        mock_task.id = "celery-task-id-12345"
        mock_task.state = "PENDING"
        mock_task.result = None
        return mock_task

    # API Endpoint Tests

    @pytest.mark.asyncio
    async def test_health_endpoint(self, test_client):
        """Test the health check endpoint."""
        response = await test_client.get("/health")
        assert response.status_code == 200
        data = response.json()
        assert data["status"] == "ok"
        assert data["service"] == "Ofijan Intelligence Engine"
        assert "version" in data

    @pytest.mark.asyncio
    async def test_api_health_endpoint(self, test_client):
        """Test the API v1 health endpoint."""
        response = await test_client.get("/api/v1/health")
        assert response.status_code == 200
        data = response.json()
        assert data["status"] == "ok"

    @pytest.mark.asyncio
    async def test_docs_endpoint(self, test_client):
        """Test that Swagger docs are accessible."""
        response = await test_client.get("/docs")
        assert response.status_code == 200

    # Competitors API Tests

    @pytest.mark.asyncio
    async def test_get_all_competitors(
        self,
        test_client,
        mock_competitor_data,
        mock_competitor_with_features,
    ):
        """Test fetching all competitors from the API."""
        with patch('app.api.routes.CompetitorService') as mock_service_class:
            mock_service = MagicMock(spec=CompetitorService)
            mock_service_class.return_value = mock_service

            mock_service.get_competitors.return_value = [
                mock_competitor_data,
                mock_competitor_with_features,
            ]

            response = await test_client.get("/api/v1/competitors")
            assert response.status_code == 200
            data = response.json()
            assert "competitors" in data
            assert len(data["competitors"]) == 2

            # Verify specific competitor data
            competitor = data["competitors"][0]
            assert competitor["name"] == "EduTech Ethiopia"
            assert competitor["threat_score"] == 87.5

    @pytest.mark.asyncio
    async def test_get_single_competitor(
        self,
        test_client,
        mock_competitor_data,
    ):
        """Test fetching a single competitor."""
        with patch('app.api.routes.CompetitorService') as mock_service_class:
            mock_service = MagicMock(spec=CompetitorService)
            mock_service_class.return_value = mock_service

            mock_service.get_competitor.return_value = mock_competitor_data

            response = await test_client.get("/api/v1/competitors/1")
            assert response.status_code == 200
            data = response.json()
            assert data["name"] == "EduTech Ethiopia"
            assert data["threat_level"] == "HIGH"

    @pytest.mark.asyncio
    async def test_competitor_analysis_endpoint(
        self,
        test_client,
        mock_competitor_with_features,
    ):
        """Test the competitor analysis endpoint."""
        with patch('app.api.routes.CompetitorService') as mock_service_class:
            mock_service = MagicMock(spec=CompetitorService)
            mock_service_class.return_value = mock_service

            analysis_result = {
                "competitor_name": "SkillBridge",
                "overall_score": 85.3,
                "threat_level": "CRITICAL",
                "market_position": "Market Leader",
                "dimension_scores": {
                    "technology": 90.0,
                    "content": 85.0,
                    "social_growth": 80.0,
                    "user_scale": 75.0,
                    "marketing": 82.0,
                    "revenue": 78.0,
                },
                "strengths": ["Strong AI capabilities", "Large user base"],
                "weaknesses": ["High customer acquisition cost"],
                "recommendations": ["Focus on emerging markets"],
                "analyzed_at": "2024-12-01T15:30:00Z",
            }

            mock_service.get_competitor_analysis.return_value = analysis_result

            response = await test_client.get("/api/v1/competitors/2/analysis")
            assert response.status_code == 200
            data = response.json()
            assert "analysis" in data
            assert data["analysis"]["competitor_name"] == "SkillBridge"

    # Crawling API Tests

    @pytest.mark.asyncio
    async def test_start_website_crawl(self, test_client, mock_celery_task):
        """Test starting a website crawl."""
        crawl_request = {
            "url": "https://competitor.example.com",
            "competitor_id": "test-competitor-123",
            "depth": 2,
        }

        response = await test_client.post("/api/v1/crawl/website", json=crawl_request)
        assert response.status_code == 200
        data = response.json()
        assert "task_id" in data
        assert data["status"] == "submitted"
        assert data["url"] == "https://competitor.example.com"

    @pytest.mark.asyncio
    async def test_start_google_play_crawl(self, test_client):
        """Test starting a Google Play crawl."""
        google_play_request = {
            "package_name": "com.example.app",
            "competitor_id": "test-competitor-456",
        }

        response = await test_client.post("/api/v1/crawl/google-play", json=google_play_request)
        assert response.status_code == 200
        data = response.json()
        assert "task_id" in data
        assert data["status"] == "submitted"
        assert data["package"] == "com.example.app"

    @pytest.mark.asyncio
    async def test_start_telegram_crawl(self, test_client):
        """Test starting a Telegram channel crawl."""
        telegram_request = {
            "channel_username": "@example_channel",
            "competitor_id": "test-competitor-789",
        }

        response = await test_client.post("/api/v1/crawl/telegram", json=telegram_request)
        assert response.status_code == 200
        data = response.json()
        assert "task_id" in data
        assert data["status"] == "submitted"
        assert data["channel"] == "@example_channel"

    @pytest.mark.asyncio
    async def test_start_youtube_crawl(self, test_client):
        """Test starting a YouTube channel crawl."""
        youtube_request = {
            "channel_id": "UC_example_channel_id",
            "competitor_id": "test-competitor-999",
        }

        response = await test_client.post("/api/v1/crawl/youtube", json=youtube_request)
        assert response.status_code == 200
        data = response.json()
        assert "task_id" in data
        assert data["status"] == "submitted"
        assert data["channel_id"] == "UC_example_channel_id"

    @pytest.mark.asyncio
    async def test_start_search_crawl(self, test_client):
        """Test starting a search crawl."""
        response = await test_client.get("/api/v1/crawl/search?query=Ethiopian+EdTech")
        assert response.status_code == 200
        data = response.json()
        assert "task_id" in data
        assert data["status"] == "submitted"
        assert data["query"] == "Ethiopian EdTech"

    @pytest.mark.asyncio
    async def test_analyze_competitor(self, test_client):
        """Test starting a competitor analysis."""
        analysis_request = {
            "competitor_id": "test-competitor-abc",
        }

        response = await test_client.post("/api/v1/analyze/competitor", json=analysis_request)
        assert response.status_code == 200
        data = response.json()
        assert "task_id" in data
        assert data["status"] == "submitted"
        assert data["competitor_id"] == "test-competitor-abc"

    # Discovery API Tests

    @pytest.mark.asyncio
    async def test_discover_new_competitors(self, test_client):
        """Test the discover endpoint."""
        response = await test_client.get("/api/v1/discover")
        assert response.status_code == 200
        data = response.json()
        assert "task_id" in data
        assert data["status"] == "submitted"

    # Dashboard API Tests

    @pytest.mark.asyncio
    async def test_dashboard_endpoint(
        self,
        test_client,
        mock_competitor_data,
        mock_competitor_with_features,
    ):
        """Test the intelligence dashboard endpoint."""
        with patch('app.api.routes.CompetitorService') as mock_service_class:
            mock_service = MagicMock(spec=CompetitorService)
            mock_service_class.return_value = mock_service

            mock_service.get_dashboard.return_value = {
                "total_competitors": 2,
                "top_competitors": [
                    {
                        "name": "SkillBridge",
                        "slug": "skillbridge",
                        "threat_score": 78.2,
                        "threat_level": "HIGH",
                    },
                    {
                        "name": "EduTech Ethiopia",
                        "slug": "edutech-ethiopia",
                        "threat_score": 87.5,
                        "threat_level": "HIGH",
                    },
                ],
                "threat_distribution": {
                    "LOW": 0,
                    "MEDIUM": 0,
                    "HIGH": 2,
                    "CRITICAL": 0,
                },
                "ai_discovered_count": 2,
                "last_updated": "2024-12-01T15:30:00Z",
            }

            response = await test_client.get("/api/v1/intelligence/dashboard")
            assert response.status_code == 200
            data = response.json()
            assert "total_competitors" in data
            assert data["total_competitors"] == 2
            assert data["threat_distribution"]["HIGH"] == 2

    # Sync API Tests

    @pytest.mark.asyncio
    async def test_sync_all_data(self, test_client):
        """Test the sync endpoint."""
        with patch('app.api.routes.DataSyncService') as mock_service_class:
            mock_service = MagicMock(spec=DataSyncService)
            mock_service_class.return_value = mock_service

            mock_service.sync_all.return_value = {
                "synced": 25,
                "failed": 2,
                "errors": [
                    "http://ofijan-backend:8000/api/intelligence/social-metrics",
                    "http://ofijan-backend:8000/api/intelligence/crawler-results",
                ],
            }

            response = await test_client.post("/api/v1/sync")
            assert response.status_code == 200
            data = response.json()
            assert "synced" in data
            assert data["synced"] == 25
            assert data["failed"] == 2

    # Job Status API Tests

    @pytest.mark.asyncio
    async def test_get_job_status(self, test_client):
        """Test getting job status."""
        response = await test_client.get("/api/v1/jobs/status/test-task-123")
        assert response.status_code == 200
        data = response.json()
        assert "task_id" in data
        assert "status" in data


class TestAnalysisComponents:
    """Test the core analysis components."""

    def test_competitor_analyzer_basic(self):
        """Test basic competitor analysis functionality."""
        sample_competitor = {
            "name": "Test Competitor",
            "website": "https://test.com",
            "features": [
                {"feature_name": "AI Recommendation", "category": "AI"},
                {"feature_name": "Mobile App", "category": "Application"},
            ],
            "apps": [
                {"app_name": "Test App", "downloads": 100000, "rating": 4.5, "store": "Google Play"},
            ],
            "social_accounts": [
                {"platform": "Twitter", "followers": 5000},
                {"platform": "LinkedIn", "followers": 2000},
            ],
            "content": [
                {"views": 1000, "likes": 500, "topic": "Product Update"},
            ],
            "pricing": [
                {"plan_name": "Free", "price": 0},
                {"plan_name": "Premium", "price": 9.99},
            ],
            "threat_score": 75.0,
            "threat_level": "MEDIUM",
        }

        result = competitor_analyzer.analyze(sample_competitor)

        assert result is not None
        assert isinstance(result, dict)
        assert "competitor_name" in result
        assert result["competitor_name"] == "Test Competitor"
        assert "overall_score" in result
        assert "threat_level" in result
        assert "dimension_scores" in result
        assert "strengths" in result
        assert "weaknesses" in result
        assert "recommendations" in result

    def test_sentiment_analyzer(self):
        """Test sentiment analysis component."""
        analyzer = sentiment_analyzer

        # Test positive sentiment
        positive_text = "This is excellent! The app works great and I love it!"
        positive_result = analyzer.analyze(positive_text)
        assert positive_result["sentiment"] == "POSITIVE"
        assert positive_result["score"] > 0.0

        # Test negative sentiment
        negative_text = "This is terrible! The app crashes constantly and has bugs!"
        negative_result = analyzer.analyze(negative_text)
        assert negative_result["sentiment"] == "NEGATIVE"
        assert negative_result["score"] < 0.0

        # Test neutral sentiment
        neutral_text = "The product is okay. It's not bad but not great either."
        neutral_result = analyzer.analyze(neutral_text)
        assert neutral_result["sentiment"] == "NEUTRAL"

        # Test review analysis
        reviews = [
            "Great app! Very helpful.",
            "Good features but slow performance.",
            "Terrible experience, crashes all the time.",
        ]
        review_analysis = analyzer.analyze_reviews(reviews)
        assert "total_reviews" in review_analysis
        assert review_analysis["total_reviews"] == 3
        assert "sentiment_distribution" in review_analysis
        assert review_analysis["sentiment_distribution"]["positive"] == 1
        assert review_analysis["sentiment_distribution"]["negative"] == 1

    def test_trend_analyzer(self):
        """Test trend analysis component."""
        analyzer = trend_analyzer

        # Test content trends
        content_items = [
            {
                "topic": "AI in Education",
                "channel_name": "@EdTechNews",
                "views": 1000,
                "likes": 200,
                "comments": 50,
                "published_at": "2024-12-20T09:00:00Z",
            },
            {
                "topic": "Machine Learning",
                "channel_name": "@MLUpdates",
                "views": 1500,
                "likes": 300,
                "comments": 75,
                "published_at": "2024-12-19T14:30:00Z",
            },
        ]

        content_trends = analyzer.analyze_content_trends(content_items)
        assert content_trends is not None
        assert "total_content" in content_trends
        assert content_trends["total_content"] == 2
        assert "trending_topics" in content_trends

        # Test feature trends
        features = [
            {"feature_name": "AI-powered tutoring", "category": "AI", "status": "AVAILABLE"},
            {"feature_name": "Offline mode", "category": "Technology", "status": "AVAILABLE"},
            {"feature_name": "Virtual classroom", "category": "Education", "status": "REMOVED"},
        ]

        feature_trends = analyzer.analyze_feature_trends(features)
        assert feature_trends is not None
        assert "total_features" in feature_trends
        assert feature_trends["total_features"] == 3

    def test_insight_generator(self):
        """Test insight generation component."""
        generator = insight_generator

        # Test competitor insights generation
        competitor_data = {
            "name": "Test Competitor",
            "features": [{"feature_name": "AI tutor", "category": "AI"}],
            "social_accounts": [{"platform": "Twitter", "followers": 1000}],
            "apps": [{"app_name": "Test App", "downloads": 50000, "rating": 4.0}],
        }

        insights = asyncio.run(generator.generate_competitor_insights(competitor_data))
        assert insights is not None
        assert "competitor_name" in insights
        assert insights["competitor_name"] == "Test Competitor"

        # Test market insights
        market_insights = asyncio.run(generator.generate_market_insights([competitor_data]))
        assert market_insights is not None
        assert len(market_insights) > 0


class TestCrawlerComponents:
    """Test the crawler components."""

    def test_website_crawler_structure(self):
        """Test WebsiteCrawler class structure."""
        from app.crawlers.website_crawler import WebsiteCrawler

        crawler = WebsiteCrawler()
        assert crawler is not None
        assert hasattr(crawler, 'session')
        assert hasattr(crawler, 'crawl')

    def test_search_crawler_structure(self):
        """Test SearchCrawler class structure."""
        from app.crawlers.search_crawler import SearchCrawler

        crawler = SearchCrawler()
        assert crawler is not None
        assert hasattr(crawler, 'search_queries')
        assert isinstance(crawler.search_queries, list)
        assert len(crawler.search_queries) > 0


class TestServiceComponents:
    """Test the service components."""

    @pytest.mark.asyncio
    async def test_competitor_service_get_competitors(self):
        """Test CompetitorService.get_competitors method."""
        with patch('app.services.competitor_service.aiohttp') as mock_aiohttp:
            mock_client = MagicMock()
            mock_response = MagicMock()
            mock_response.status = 200
            mock_response.json.return_value = {
                "data": [
                    {
                        "id": 1,
                        "name": "Test Competitor",
                        "website": "https://test.com",
                        "threat_score": 85.0,
                    }
                ]
            }

            mock_client.get.return_value.__aenter__.return_value = mock_response
            mock_aiohttp.ClientSession.return_value = mock_client

            service = CompetitorService()
            result = await service.get_competitors()

            assert result is not None
            assert len(result) == 1
            assert result[0]["name"] == "Test Competitor"

    @pytest.mark.asyncio
    async def test_data_sync_service(self):
        """Test DataSyncService.queue_sync and sync_all methods."""
        sync_service = DataSyncService()

        # Test queue_sync
        sync_service.queue_sync("http://example.com/api", {"data": "test"})
        assert len(sync_service.sync_queue) == 1

        # Test sync_all (mocked)
        with patch.object(sync_service, '_post', AsyncMock(return_value=True)):
            result = await sync_service.sync_all()
            assert result is not None
            assert "synced" in result


class TestLlmService:
    """Test the LLM service components."""

    @pytest.mark.asyncio
    async def test_llm_service_competitor_insight_generation(self):
        """Test LLM service competitor insight generation."""
        with patch.object(llm_service, 'generate_competitor_insight', AsyncMock) as mock_generate:
            mock_generate.return_value = {
                "insight": "Competitor shows strong AI integration with 85% accuracy",
                "confidence": 0.85,
                "impact": "HIGH",
                "sources": ["website_analysis", "social_media"],
                "generated_at": "2024-12-01T15:30:00Z",
            }

            result = await llm_service.generate_competitor_insight("Test Competitor", "AI features analysis")

            assert result is not None
            assert "insight" in result
            assert result["insight"] == "Competitor shows strong AI integration with 85% accuracy"
            assert "confidence" in result
            assert result["confidence"] == 0.85
            assert "impact" in result

    @pytest.mark.asyncio
    async def test_llm_service_review_analysis_batch(self):
        """Test LLM review analysis batch processing."""
        with patch.object(llm_service, 'analyze_reviews_batch', AsyncMock) as mock_analyze:
            mock_analyze.return_value = {
                "sentiment": "MIXED",
                "topics": ["performance", "features", "usability"],
                "common_problems": ["slow loading time", "limited offline support"],
                "confidence": 0.92,
                "generated_at": "2024-12-01T15:30:00Z",
            }

            result = await llm_service.analyze_reviews_batch([
                "The app is great but slow.",
                "Love the features, but can't use it offline.",
                "Excellent performance!"],
                [{"review_text": "Great app"}, {"review_text": "Slow but good"}]
            )

            assert result is not None
            assert "sentiment" in result
            assert result["sentiment"] == "MIXED"
            assert "topics" in result


if __name__ == "__main__":
    pytest.main([__file__, "-v", "--tb=short"])
