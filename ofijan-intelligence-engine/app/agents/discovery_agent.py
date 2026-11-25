"""Autonomous AI agent that continuously discovers new competitors and market intelligence."""

import asyncio
import json
from typing import List, Dict, Optional
from datetime import datetime

from app.crawlers.search_crawler import SearchCrawler
from app.crawlers.website_crawler import crawl_website_sync
from app.ai.llm_service import llm_service
from app.services.data_sync_service import DataSyncService


class DiscoveryAgent:
    """Autonomous agent for discovering new competitors and opportunities."""

    def __init__(self):
        self.searcher = SearchCrawler()
        self.sync_service = DataSyncService()
        self.discovered_urls = set()

    async def run_discovery_cycle(self) -> Dict:
        """Run a complete discovery cycle."""
        results = {
            "searches_performed": 0,
            "entities_discovered": [],
            "websites_analyzed": 0,
            "errors": [],
        }

        # Phase 1: Search for new entities
        for query in self.searcher.search_queries:
            try:
                search_result = await self.searcher.search(query, max_results=10)
                results["searches_performed"] += 1

                # Phase 2: Analyze each result
                for entity in search_result.get("discovered_entities", []):
                    if entity["url"] not in self.discovered_urls:
                        self.discovered_urls.add(entity["url"])

                        # Phase 3: Quick website analysis
                        try:
                            site_data = await crawl_website_sync(entity["url"], depth=1)
                            results["websites_analyzed"] += 1
                            entity["pages_found"] = len(site_data.get("pages", []))
                            entity["features_found"] = len(site_data.get("features", []))
                        except Exception as e:
                            entity["crawl_error"] = str(e)

                        results["entities_discovered"].append(entity)

                        # Sync to Laravel
                        await self.sync_service.sync_discovered_entity(entity)

            except Exception as e:
                results["errors"].append(f"Query '{query}' failed: {str(e)}")

        # Phase 4: AI analysis of discoveries
        if results["entities_discovered"]:
            try:
                # Get LLM insights on discovered entities
                discovery_summary = json.dumps(
                    [{"name": e.get("name"), "description": e.get("description")}
                     for e in results["entities_discovered"][:10]],
                    default=str,
                )
                insights = await llm_service.discover_competitors(discovery_summary)
                if insights:
                    results["ai_insights"] = insights
            except Exception as e:
                results["ai_error"] = str(e)

        return results


    async def analyze_market_opportunity(self, query: str) -> Dict:
        """Analyze a specific market opportunity."""
        search_result = await self.searcher.search(query, max_results=20)

        # Analyze competitor landscape
        competitors_found = []
        for entity in search_result.get("discovered_entities", []):
            if entity["url"] not in self.discovered_urls:
                self.discovered_urls.add(entity["url"])
                try:
                    site_data = await crawl_website_sync(entity["url"], depth=1)
                    competitors_found.append({
                        "name": entity["name"],
                        "url": entity["url"],
                        "description": entity.get("description", ""),
                        "confidence": entity.get("confidence_score", 0),
                        "features": site_data.get("features", [])[:5],
                        "pages": len(site_data.get("pages", [])),
                    })
                except Exception:
                    competitors_found.append(entity)

        return {
            "query": query,
            "total_results": len(search_result.get("results", [])),
            "competitors_found": competitors_found[:15],
            "market_density": len(competitors_found),
        }


discovery_agent = DiscoveryAgent()
