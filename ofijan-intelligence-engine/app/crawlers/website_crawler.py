"""Website crawler for monitoring competitor websites."""

import hashlib
import re
from typing import Optional
from urllib.parse import urljoin, urlparse

import aiohttp
from bs4 import BeautifulSoup
from playwright.async_api import async_playwright

from app.config.settings import settings


class WebsiteCrawler:
    """Crawl competitor websites for intelligence data."""

    def __init__(self):
        self.session = None
        self.seen_urls = set()

    async def __aenter__(self):
        self.session = aiohttp.ClientSession(
            headers={"User-Agent": settings.USER_AGENT},
            timeout=aiohttp.ClientTimeout(total=settings.REQUEST_TIMEOUT),
        )
        return self

    async def __aexit__(self, *args):
        if self.session:
            await self.session.close()

    async def crawl(self, url: str, depth: int = 1) -> dict:
        """Crawl a website and extract intelligence data."""
        result = {
            "url": url,
            "domain": urlparse(url).netloc,
            "pages": [],
            "features": [],
            "pricing": [],
            "blog_posts": [],
            "meta": {},
            "content_hash": None,
            "errors": [],
        }

        try:
            await self._crawl_page(url, result, depth=0, max_depth=depth)
            full_text = " ".join(p.get("text", "") for p in result["pages"])
            result["content_hash"] = hashlib.sha256(full_text.encode()).hexdigest()
        except Exception as e:
            result["errors"].append(str(e))

        return result

    async def _crawl_page(self, url: str, result: dict, depth: int, max_depth: int):
        """Recursively crawl a single page."""
        if url in self.seen_urls or depth > max_depth:
            return
        self.seen_urls.add(url)

        try:
            async with self.session.get(url, allow_redirects=True) as response:
                if response.status != 200:
                    return
                html = await response.text()

            soup = BeautifulSoup(html, "html.parser")

            page_data = {
                "url": url,
                "title": self._extract_title(soup),
                "meta_description": self._extract_meta(soup, "description"),
                "meta_keywords": self._extract_meta(soup, "keywords"),
                "headings": self._extract_headings(soup),
                "text": self._clean_text(soup.get_text()),
                "word_count": len(self._clean_text(soup.get_text()).split()),
                "links": self._extract_links(soup, url),
            }

            result["pages"].append(page_data)

            if not result["meta"]:
                result["meta"] = {
                    "title": page_data["title"],
                    "description": page_data["meta_description"],
                }

            # Extract features from the page
            features = self._extract_features(soup)
            result["features"].extend(features)

            # Extract pricing if found
            pricing = self._extract_pricing(soup)
            result["pricing"].extend(pricing)

            # Extract blog post links
            blog_links = self._extract_blog_links(soup, url)
            result["blog_posts"].extend(blog_links)

            # Recursively crawl linked pages
            if depth < max_depth:
                for link in page_data["links"][:10]:
                    if self._should_crawl(link, url):
                        await self._crawl_page(link, result, depth + 1, max_depth)

        except Exception as e:
            result["errors"].append(f"Failed to crawl {url}: {str(e)}")

    def _extract_title(self, soup: BeautifulSoup) -> str:
        return soup.title.string.strip() if soup.title else ""

    def _extract_meta(self, soup: BeautifulSoup, name: str) -> str:
        tag = soup.find("meta", attrs={"name": name})
        return tag.get("content", "").strip() if tag else ""

    def _extract_headings(self, soup: BeautifulSoup) -> list:
        headings = []
        for tag in ["h1", "h2", "h3"]:
            for h in soup.find_all(tag):
                text = h.get_text().strip()
                if text:
                    headings.append({"level": tag, "text": text})
        return headings

    def _clean_text(self, text: str) -> str:
        text = re.sub(r'\s+', ' ', text)
        text = re.sub(r'[^\w\s.,;:!?()-]', '', text)
        return text.strip()

    def _extract_links(self, soup: BeautifulSoup, base_url: str) -> list:
        links = []
        for a in soup.find_all("a", href=True):
            href = a["href"]
            full_url = urljoin(base_url, href)
            if full_url.startswith(("http://", "https://")):
                links.append(full_url)
        return links

    def _should_crawl(self, url: str, base_url: str) -> bool:
        """Determine if a URL should be crawled based on domain and path."""
        parsed = urlparse(url)
        base_parsed = urlparse(base_url)
        if parsed.netloc != base_parsed.netloc:
            return False
        skip_extensions = {".pdf", ".zip", ".png", ".jpg", ".jpeg", ".gif", ".mp4", ".mp3"}
        if any(url.endswith(ext) for ext in skip_extensions):
            return False
        return True

    def _extract_features(self, soup: BeautifulSoup) -> list:
        """Extract product features from page content."""
        features = []
        feature_keywords = ["feature", "ability", "capability", "support", "built-in"]
        
        # Look for feature lists or sections
        for tag in ["ul", "ol", "div"]:
            elements = soup.find_all(tag)
            for el in elements:
                text = el.get_text().lower()
                if any(kw in text for kw in feature_keywords):
                    for li in el.find_all("li"):
                        feature_text = li.get_text().strip()
                        if len(feature_text) > 10:
                            features.append(feature_text)
        return features[:20]

    def _extract_pricing(self, soup: BeautifulSoup) -> list:
        """Extract pricing information from page."""
        pricing = []
        price_pattern = re.compile(r'(\$\d+[\.,]?\d*|\d+[\.,]?\d*\s*(birr|ETB|USD|\$))', re.IGNORECASE)
        
        price_elements = soup.find_all(string=price_pattern)
        for el in price_elements[:10]:
            parent = el.parent
            context = parent.get_text().strip() if parent else el.strip()
            pricing.append(context[:200])
        return pricing

    def _extract_blog_links(self, soup: BeautifulSoup, base_url: str) -> list:
        """Extract blog/article post links."""
        blog_links = []
        blog_indicators = ["/blog", "/news", "/article", "/post", "/updates"]
        
        for a in soup.find_all("a", href=True):
            href = a["href"]
            if any(indicator in href.lower() for indicator in blog_indicators):
                full_url = urljoin(base_url, href)
                title = a.get_text().strip()
                if title and full_url not in [b["url"] for b in blog_links]:
                    blog_links.append({"title": title, "url": full_url})
        return blog_links[:20]


async def crawl_website_sync(url: str, depth: int = 1) -> dict:
    """Convenience function for crawling a website."""
    async with WebsiteCrawler() as crawler:
        return await crawler.crawl(url, depth)
