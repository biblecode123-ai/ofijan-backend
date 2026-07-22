"""Search crawler for discovering new competitors and intelligence data."""

import re
from typing import Optional

import aiohttp
from bs4 import BeautifulSoup

from app.config.settings import settings


class SearchCrawler:
    """Search for new competitors, websites, and market intelligence."""

    def __init__(self):
        self.search_queries = [
            "Ethiopia exam preparation app",
            "Grade 12 exam Ethiopia",
            "Exit exam Ethiopia preparation",
            "GAT preparation Ethiopia",
            "AI education Ethiopia",
            "best exam app Ethiopia",
            "Ethiopian EdTech startup",
            "university entrance exam Ethiopia",
            "Ethiopian educational technology",
            "online learning Ethiopia",
        ]

    async def search(self, query: str = None, max_results: int = 10) -> dict:
        """Search for intelligence data using the configured search API or fallback."""
        if query:
            queries = [query]
        else:
            queries = self.search_queries

        result = {
            "query": query or "all",
            "results": [],
            "discovered_entities": [],
            "errors": [],
        }

        for q in queries:
            try:
                search_results = await self._search_engine(q, max_results)
                result["results"].extend(search_results)

                # Analyze results for potential new competitors
                entities = self._extract_entities(search_results)
                result["discovered_entities"].extend(entities)

            except Exception as e:
                result["errors"].append(f"Search '{q}' failed: {str(e)}")

        result["results"] = result["results"][:max_results * 3]
        result["discovered_entities"] = result["discovered_entities"][:20]

        return result

    async def _search_engine(self, query: str, num_results: int) -> list:
        """Perform search using available API or fallback to scraping."""
        results = []

        # Try Google Custom Search if configured
        if settings.GOOGLE_API_KEY and settings.GOOGLE_CSE_ID:
            results = await self._google_search(query, num_results)
        
        # Fallback: scrape search results
        if not results:
            results = await self._scrape_search(query, num_results)

        return results

    async def _google_search(self, query: str, num_results: int) -> list:
        """Search using Google Custom Search API."""
        url = "https://www.googleapis.com/customsearch/v1"
        params = {
            "key": settings.GOOGLE_API_KEY,
            "cx": settings.GOOGLE_CSE_ID,
            "q": query,
            "num": min(num_results, 10),
        }

        try:
            async with aiohttp.ClientSession() as session:
                async with session.get(url, params=params) as response:
                    if response.status != 200:
                        return []
                    data = await response.json()

            results = []
            for item in data.get("items", []):
                results.append({
                    "title": item.get("title", ""),
                    "url": item.get("link", ""),
                    "description": item.get("snippet", ""),
                    "source": "google",
                })
            return results

        except Exception:
            return []

    async def _scrape_search(self, query: str, num_results: int) -> list:
        """Fallback: scrape search results from DuckDuckGo."""
        results = []
        url = f"https://duckduckgo.com/html/?q={query}"

        try:
            async with aiohttp.ClientSession() as session:
                async with session.get(
                    url,
                    headers={"User-Agent": settings.USER_AGENT},
                    timeout=aiohttp.ClientTimeout(total=10),
                ) as response:
                    if response.status != 200:
                        return []
                    html = await response.text()

            soup = BeautifulSoup(html, "html.parser")
            for result_div in soup.select(".result")[:num_results]:
                title_el = result_div.select_one(".result__title a")
                snippet_el = result_div.select_one(".result__snippet")

                if title_el:
                    results.append({
                        "title": title_el.get_text().strip(),
                        "url": title_el.get("href", ""),
                        "description": snippet_el.get_text().strip() if snippet_el else "",
                        "source": "duckduckgo",
                    })

        except Exception:
            pass

        return results

    def _extract_entities(self, search_results: list) -> list:
        """Extract potential new competitor entities from search results."""
        entities = []
        known_keywords = ["app", "exam", "education", "learning", "tutor", "test", "prep", "academy"]

        for result in search_results:
            title = result.get("title", "").lower()
            url = result.get("url", "")

            # Check if this looks like a relevant entity
            relevant = any(kw in title for kw in known_keywords)
            if not relevant:
                continue

            # Extract domain name
            domain_match = re.search(r'https?://([^/]+)', url)
            if not domain_match:
                continue

            domain = domain_match.group(1)
            name = domain.replace("www.", "").split(".")[0].title()

            # Calculate a confidence score
            confidence = 50.0
            if any(kw in title for kw in ["best", "top", "leading"]):
                confidence += 20
            if "app" in title:
                confidence += 15
            if ".com" in domain:
                confidence += 10

            entities.append({
                "name": name,
                "url": url,
                "title": result.get("title", ""),
                "description": result.get("description", ""),
                "confidence_score": min(confidence, 99.0),
            })

        return entities


async def search_crawl_sync(query: str = None, max_results: int = 10) -> dict:
    """Convenience function for search crawling."""
    crawler = SearchCrawler()
    return await crawler.search(query, max_results)
