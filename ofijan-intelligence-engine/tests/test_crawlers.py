"""Tests for crawler modules."""

import pytest
from app.crawlers.website_crawler import WebsiteCrawler
from app.crawlers.search_crawler import SearchCrawler


@pytest.mark.asyncio
async def test_website_crawler_initialization():
    """Test that WebsiteCrawler can be initialized."""
    crawler = WebsiteCrawler()
    assert crawler is not None
    assert crawler.session is None


@pytest.mark.asyncio
async def test_search_crawler_queries():
    """Test SearchCrawler has default queries."""
    crawler = SearchCrawler()
    assert len(crawler.search_queries) > 0
    assert "Ethiopia exam preparation" in crawler.search_queries[0]
