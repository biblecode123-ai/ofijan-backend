"""Service for syncing intelligence data to the Laravel backend."""

import json
from typing import Dict, List, Optional
from datetime import datetime
import aiohttp

from app.config.settings import settings


class DataSyncService:
    """Synchronize collected intelligence data to the Laravel backend."""

    def __init__(self):
        self.api_url = settings.LARAVEL_API_URL
        self.api_key = settings.LARAVEL_API_KEY
        self.sync_queue = []

    async def sync_social_metrics(
        self, competitor_id: str, metrics: Dict
    ) -> bool:
        """Sync social media metrics to Laravel."""
        return await self._post(
            f"{self.api_url}/intelligence/social-metrics",
            {
                "competitor_id": competitor_id,
                "followers": metrics.get("followers"),
                "engagement_rate": metrics.get("engagement_rate"),
                "recorded_date": datetime.utcnow().date().isoformat(),
                "source_data": metrics,
            },
        )

    async def sync_crawl_result(
        self, source_url: str, result: Dict
    ) -> bool:
        """Sync website crawl results to Laravel."""
        return await self._post(
            f"{self.api_url}/intelligence/crawler-results",
            {
                "source_url": source_url,
                "content_hash": result.get("content_hash"),
                "pages_crawled": len(result.get("pages", [])),
                "changes_detected": result.get("changes_detected", False),
                "extracted_features": result.get("features", []),
                "extracted_pricing": result.get("pricing", []),
            },
        )

    async def sync_reviews(
        self, app_id: str, reviews: List[Dict]
    ) -> bool:
        """Sync app reviews to Laravel."""
        return await self._post(
            f"{self.api_url}/intelligence/app-reviews",
            {"app_id": app_id, "reviews": reviews},
        )

    async def sync_insight(self, insight: Dict) -> bool:
        """Sync AI-generated insight to Laravel."""
        return await self._post(
            f"{self.api_url}/intelligence/insights",
            insight,
        )

    async def sync_alert(self, alert: Dict) -> bool:
        """Sync intelligence alert to Laravel."""
        return await self._post(
            f"{self.api_url}/intelligence/alerts",
            alert,
        )

    async def sync_discovered_entity(self, entity: Dict) -> bool:
        """Sync discovered entity to Laravel."""
        return await self._post(
            f"{self.api_url}/intelligence/discovered-entities",
            entity,
        )

    async def sync_all(self) -> Dict:
        """Sync all queued data to Laravel."""
        results = {"synced": 0, "failed": 0, "errors": []}

        while self.sync_queue:
            item = self.sync_queue.pop(0)
            success = await self._post(item["url"], item["data"])
            if success:
                results["synced"] += 1
            else:
                results["failed"] += 1
                results["errors"].append(item["url"])

        return results

    def queue_sync(self, url: str, data: Dict):
        """Queue data for later syncing."""
        self.sync_queue.append({"url": url, "data": data})

    async def _post(self, url: str, data: Dict) -> bool:
        """Send POST request to Laravel backend."""
        try:
            async with aiohttp.ClientSession() as session:
                async with session.post(
                    url,
                    headers=self._get_headers(),
                    json=data,
                    timeout=30,
                ) as response:
                    return response.status in [200, 201, 202]
        except Exception:
            return False

    def _get_headers(self) -> Dict:
        headers = {"Content-Type": "application/json"}
        if self.api_key:
            headers["Authorization"] = f"Bearer {self.api_key}"
        return headers
