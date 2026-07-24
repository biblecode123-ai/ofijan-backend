"""Autonomous monitoring agent that watches for competitor changes and alerts."""

import asyncio
from typing import List, Dict, Optional
from datetime import datetime, timedelta

from app.crawlers.website_crawler import crawl_website_sync
from app.services.data_sync_service import DataSyncService
from app.services.competitor_service import CompetitorService


class MonitoringAgent:
    """Autonomous agent for continuous competitor monitoring."""

    def __init__(self):
        self.sync_service = DataSyncService()
        self.competitor_service = CompetitorService()

    async def monitor_competitor_website(self, competitor_id: str, url: str) -> Dict:
        """Monitor a competitor's website for changes."""
        current_data = await crawl_website_sync(url)
        previous_hash = await self._get_previous_hash(competitor_id)

        changes_detected = False
        change_description = ""
        change_type = "NO_CHANGE"

        if previous_hash and current_data.get("content_hash") != previous_hash:
            changes_detected = True
            change_description = "Website content has changed"
            change_type = "CONTENT_UPDATE"

        if changes_detected:
            alert = {
                "competitor_id": competitor_id,
                "alert_type": change_type,
                "title": f"Website change detected for {url}",
                "message": change_description,
                "severity": "MEDIUM",
                "is_read": False,
            }
            await self.sync_service.sync_alert(alert)

        # Store current hash
        await self._store_hash(competitor_id, current_data.get("content_hash"))

        return {
            "competitor_id": competitor_id,
            "url": url,
            "changes_detected": changes_detected,
            "change_type": change_type,
            "content_hash": current_data.get("content_hash"),
            "pages_crawled": len(current_data.get("pages", [])),
        }

    async def _get_previous_hash(self, competitor_id: str) -> Optional[str]:
        """Get previous content hash from local cache."""
        from app.database.models import CrawlCache, db_session

        session = db_session
        try:
            cache = session.query(CrawlCache).filter(
                CrawlCache.source_url == f"competitor:{competitor_id}",
                CrawlCache.crawl_type == "website_monitor",
            ).first()
            return cache.content_hash if cache else None
        except Exception:
            return None

    async def _store_hash(self, competitor_id: str, content_hash: str):
        """Store current content hash to local cache."""
        from app.database.models import CrawlCache, db_session
        from uuid import uuid4

        session = db_session
        try:
            cache = session.query(CrawlCache).filter(
                CrawlCache.source_url == f"competitor:{competitor_id}",
                CrawlCache.crawl_type == "website_monitor",
            ).first()

            if cache:
                cache.content_hash = content_hash
            else:
                cache = CrawlCache(
                    id=str(uuid4()),
                    source_url=f"competitor:{competitor_id}",
                    content_hash=content_hash,
                    crawl_type="website_monitor",
                )
                session.add(cache)
            session.commit()
        except Exception:
            session.rollback()


monitoring_agent = MonitoringAgent()
