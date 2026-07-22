"""Google Play Store crawler for monitoring competitor mobile apps."""

import re
from typing import Optional

import aiohttp
from bs4 import BeautifulSoup

from app.config.settings import settings


class GooglePlayCrawler:
    """Crawl Google Play Store for app intelligence."""

    def __init__(self):
        self.base_url = "https://play.google.com/store/apps/details"

    async def crawl_app(self, package_name: str) -> dict:
        """Crawl a Google Play app page for details."""
        result = {
            "package_name": package_name,
            "app_name": "",
            "developer": "",
            "category": "",
            "rating": 0.0,
            "review_count": 0,
            "downloads": "",
            "version": "",
            "last_update": "",
            "description": "",
            "reviews": [],
            "features": [],
            "errors": [],
        }

        try:
            # Get app details
            app_details = await self._get_app_details(package_name)
            result.update(app_details)

            # Get reviews
            reviews = await self._get_reviews(package_name)
            result["reviews"] = reviews

        except Exception as e:
            result["errors"].append(str(e))

        return result

    async def _get_app_details(self, package_name: str) -> dict:
        """Fetch app details from Google Play."""
        url = f"{self.base_url}?id={package_name}&hl=en&gl={settings.GOOGLE_PLAY_COUNTRY}"
        
        async with aiohttp.ClientSession() as session:
            async with session.get(url, headers={"User-Agent": settings.USER_AGENT}) as response:
                if response.status != 200:
                    return {}
                html = await response.text()

        soup = BeautifulSoup(html, "html.parser")

        return {
            "app_name": self._extract_meta_property(soup, "og:title"),
            "description": self._extract_meta_property(soup, "og:description"),
            "rating": self._parse_rating(soup),
            "review_count": self._parse_review_count(soup),
            "downloads": self._parse_downloads(soup),
            "version": self._parse_version(soup),
            "last_update": self._parse_last_update(soup),
            "developer": self._parse_developer(soup),
            "category": self._parse_category(soup),
        }

    def _extract_meta_property(self, soup, property_name: str) -> str:
        tag = soup.find("meta", property=property_name)
        return tag.get("content", "").strip() if tag else ""

    def _parse_rating(self, soup) -> float:
        rating_div = soup.find("div", class_="TT9eCd")
        if rating_div:
            text = rating_div.get_text().strip()
            try:
                return float(text)
            except ValueError:
                pass
        return 0.0

    def _parse_review_count(self, soup) -> int:
        review_span = soup.find("span", class_="EymY4b")
        if review_span:
            text = review_span.get_text().strip().replace(",", "").replace(".", "")
            try:
                return int(text)
            except ValueError:
                pass
        return 0

    def _parse_downloads(self, soup) -> str:
        downloads_div = soup.find("div", string=re.compile(r"downloads", re.I))
        if downloads_div:
            return downloads_div.get_text().strip()
        return ""

    def _parse_version(self, soup) -> str:
        version_div = soup.find("div", string=re.compile(r"version", re.I))
        if version_div:
            parent = version_div.find_next("div")
            return parent.get_text().strip() if parent else ""
        return ""

    def _parse_last_update(self, soup) -> str:
        update_div = soup.find("div", string=re.compile(r"updated", re.I))
        if update_div:
            parent = update_div.find_next("div")
            return parent.get_text().strip() if parent else ""
        return ""

    def _parse_developer(self, soup) -> str:
        dev_link = soup.find("a", class_="hrTbpR8")
        return dev_link.get_text().strip() if dev_link else ""

    def _parse_category(self, soup) -> str:
        cat_link = soup.find("a", class_="hrTbpR8")
        if cat_link:
            return cat_link.get_text().strip()
        return ""

    async def _get_reviews(self, package_name: str, limit: int = 50) -> list:
        """Get recent app reviews."""
        reviews = []
        url = f"https://play.google.com/store/getreviews"
        
        payload = {
            "id": package_name,
            "reviewSortOrder": 1,
            "pageNum": 0,
            "hl": "en",
        }

        try:
            async with aiohttp.ClientSession() as session:
                async with session.post(url, data=payload, headers={"User-Agent": settings.USER_AGENT}) as response:
                    if response.status == 200:
                        data = await response.json()
                        reviews = self._parse_reviews_response(data, limit)
        except Exception:
            pass

        return reviews

    def _parse_reviews_response(self, data: dict, limit: int) -> list:
        """Parse reviews from Google Play API response."""
        reviews = []
        try:
            # Simplified parsing - actual implementation depends on Google Play response format
            if isinstance(data, list):
                for item in data[:limit]:
                    if isinstance(item, dict):
                        reviews.append({
                            "text": item.get("text", ""),
                            "rating": item.get("score", 0),
                            "date": item.get("date", ""),
                        })
        except Exception:
            pass
        return reviews


async def crawl_google_play_sync(package_name: str) -> dict:
    """Convenience function for crawling a Google Play app."""
    crawler = GooglePlayCrawler()
    return await crawler.crawl_app(package_name)
