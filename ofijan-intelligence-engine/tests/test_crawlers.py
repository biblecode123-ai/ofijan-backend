import pytest
from app.crawlers.website_crawler import WebsiteCrawler
from app.crawlers.search_crawler import SearchCrawler


def test_website_crawler_import():
    from app.crawlers.website_crawler import WebsiteCrawler
    crawler = WebsiteCrawler()
    assert crawler is not None


def test_search_crawler_import():
    from app.crawlers.search_crawler import SearchCrawler
    crawler = SearchCrawler()
    assert crawler is not None
    assert len(crawler.search_queries) > 0
