# Test suite for Ofijan Intelligence Engine
# This file contains tests for the business intelligence API

import pytest
from httpx import AsyncClient, ASGITransport
from app.main import app


@pytest.fixture
def client():
    transport = ASGITransport(app=app)
    return AsyncClient(transport=transport, base_url="http://test")


def test_app_import():
    """Test that the app module can be imported successfully."""
    assert app is not None


def test_competitor_analyzer_import():
    """Test that the competitor analyzer can be imported."""
    from app.analyzers.competitor_analyzer import competitor_analyzer
    assert competitor_analyzer is not None


@pytest.mark.asyncio
async def test_health_endpoint(client):
    """Test the health endpoint."""
    response = await client.get("/health")
    assert response.status_code == 200
    data = response.json()
    assert data["status"] == "ok"
    assert "service" in data


@pytest.mark.asyncio
async def test_api_health_endpoint(client):
    """Test the API v1 health endpoint."""
    response = await client.get("/api/v1/health")
    assert response.status_code == 200
    data = response.json()
    assert data["status"] == "ok"


@pytest.mark.asyncio
async def test_service_import():
    """Test that services can be imported."""
    from app.services.competitor_service import CompetitorService
    from app.services.data_sync_service import DataSyncService
    
    competitor_service = CompetitorService()
    data_sync_service = DataSyncService()
    
    assert competitor_service is not None
    assert data_sync_service is not None


@pytest.mark.asyncio
async def test_analyzer_imports():
    """Test that all analyzer imports work."""
    from app.analyzers.competitor_analyzer import competitor_analyzer
    from app.analyzers.sentiment_analyzer import sentiment_analyzer
    from app.analyzers.trend_analyzer import trend_analyzer
    from app.ai.insight_generator import insight_generator
    
    assert competitor_analyzer is not None
    assert sentiment_analyzer is not None
    assert trend_analyzer is not None
    assert insight_generator is not None
