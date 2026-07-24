"""Service for interacting with the Laravel backend competitor data."""

import json
from typing import List, Dict, Optional
import aiohttp

from app.config.settings import settings
from app.analyzers.competitor_analyzer import CompetitorAnalyzer
from app.ai.insight_generator import insight_generator


class CompetitorService:
    """Service for competitor data operations and analysis."""

    def __init__(self):
        self.api_url = settings.LARAVEL_API_URL
        self.api_key = settings.LARAVEL_API_KEY
        self.analyzer = CompetitorAnalyzer()

    async def get_competitors(self) -> List[Dict]:
        """Fetch all competitors from Laravel backend."""
        try:
            async with aiohttp.ClientSession() as session:
                async with session.get(
                    f"{self.api_url}/competitors",
                    headers=self._get_headers(),
                    timeout=30,
                ) as response:
                    if response.status == 200:
                        data = await response.json()
                        return data.get("data", data.get("competitors", []))
                    return []
        except Exception as e:
            return []

    async def get_competitor(self, competitor_id: str) -> Optional[Dict]:
        """Fetch a single competitor by ID."""
        try:
            async with aiohttp.ClientSession() as session:
                async with session.get(
                    f"{self.api_url}/competitors/{competitor_id}",
                    headers=self._get_headers(),
                    timeout=30,
                ) as response:
                    if response.status == 200:
                        data = await response.json()
                        return data.get("data", data)
                    return None
        except Exception:
            return None

    async def get_competitor_analysis(self, competitor_id: str) -> Dict:
        """Run full analysis on a competitor."""
        competitor = await self.get_competitor(competitor_id)
        if not competitor:
            return {"error": "Competitor not found"}

        # Fetch related data
        competitor["features"] = await self._get_related("features", competitor_id)
        competitor["social_accounts"] = await self._get_related("social-accounts", competitor_id)
        competitor["apps"] = await self._get_related("apps", competitor_id)
        competitor["pricing"] = await self._get_related("pricing", competitor_id)
        competitor["content"] = await self._get_related("content", competitor_id)

        analysis = await insight_generator.generate_competitor_insights(competitor)
        return analysis

    async def compare_all_competitors(self) -> Dict:
        """Compare all tracked competitors."""
        competitors = await self.get_competitors()
        enriched_competitors = []

        for comp in competitors[:20]:
            comp_id = comp.get("id", comp.get("uuid", ""))
            if comp_id:
                comp_data = await self._enrich_competitor(comp, comp_id)
                enriched_competitors.append(comp_data)

        if enriched_competitors:
            return self.analyzer.compare_competitors(enriched_competitors)
        return {"error": "No competitors to compare"}

    async def get_dashboard(self) -> Dict:
        """Get intelligence dashboard summary data."""
        competitors = await self.get_competitors()

        # Get top competitors by threat score
        sorted_comps = sorted(
            competitors,
            key=lambda c: float(c.get("threat_score", 0)),
            reverse=True,
        )

        # Count threat levels
        threat_counts = {"LOW": 0, "MEDIUM": 0, "HIGH": 0, "CRITICAL": 0}
        for c in competitors:
            level = c.get("threat_level", "LOW")
            threat_counts[level] = threat_counts.get(level, 0) + 1

        return {
            "total_competitors": len(competitors),
            "top_competitors": [
                {
                    "name": c.get("name"),
                    "slug": c.get("slug"),
                    "threat_score": float(c.get("threat_score", 0)),
                    "threat_level": c.get("threat_level", "LOW"),
                }
                for c in sorted_comps[:10]
            ],
            "threat_distribution": threat_counts,
            "ai_discovered_count": sum(
                1 for c in competitors if c.get("ai_discovered", False)
            ),
            "last_updated": None,
        }

    async def send_crawl_result(self, competitor_id: str, data: Dict) -> bool:
        """Send crawl results to Laravel backend."""
        try:
            async with aiohttp.ClientSession() as session:
                async with session.post(
                    f"{self.api_url}/intelligence/crawler-results",
                    headers=self._get_headers(),
                    json={
                        "competitor_id": competitor_id,
                        "data": data,
                    },
                    timeout=30,
                ) as response:
                    return response.status in [200, 201]
        except Exception:
            return False

    async def send_insight(self, insight: Dict) -> bool:
        """Send AI insight to Laravel backend."""
        try:
            async with aiohttp.ClientSession() as session:
                async with session.post(
                    f"{self.api_url}/intelligence/insights",
                    headers=self._get_headers(),
                    json=insight,
                    timeout=30,
                ) as response:
                    return response.status in [200, 201]
        except Exception:
            return False

    async def _get_related(self, endpoint: str, competitor_id: str) -> List[Dict]:
        """Fetch related data for a competitor from Laravel."""
        try:
            async with aiohttp.ClientSession() as session:
                async with session.get(
                    f"{self.api_url}/competitors/{competitor_id}/{endpoint}",
                    headers=self._get_headers(),
                    timeout=15,
                ) as response:
                    if response.status == 200:
                        data = await response.json()
                        if isinstance(data, dict):
                            return data.get("data", data.get(endpoint, []))
                        if isinstance(data, list):
                            return data
                    return []
        except Exception:
            return []

    async def _enrich_competitor(self, competitor: Dict, competitor_id: str) -> Dict:
        """Enrich competitor data with related information."""
        enriched = dict(competitor)
        enriched["features"] = await self._get_related("features", competitor_id)
        enriched["social_accounts"] = await self._get_related("social-accounts", competitor_id)
        enriched["apps"] = await self._get_related("apps", competitor_id)
        enriched["pricing"] = await self._get_related("pricing", competitor_id)
        enriched["content"] = await self._get_related("content", competitor_id)
        return enriched

    def _get_headers(self) -> Dict:
        """Get request headers with auth."""
        headers = {"Content-Type": "application/json"}
        if self.api_key:
            headers["Authorization"] = f"Bearer {self.api_key}"
        return headers
