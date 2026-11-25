"""Celery tasks for crawling, analysis, and data collection."""

import json
from typing import Optional
from datetime import datetime

from app.celery_app import celery_app
from app.crawlers.website_crawler import crawl_website_sync
from app.crawlers.google_play_crawler import crawl_google_play_sync
from app.crawlers.telegram_crawler import crawl_telegram_sync
from app.crawlers.youtube_crawler import crawl_youtube_sync
from app.crawlers.search_crawler import search_crawl_sync
from app.ai.insight_generator import insight_generator
from app.services.data_sync_service import DataSyncService
from app.services.competitor_service import CompetitorService


@celery_app.task(bind=True, max_retries=3)
def crawl_website(self, url: str, competitor_id: Optional[str] = None, depth: int = 1):
    """Crawl a competitor website."""
    import asyncio

    try:
        result = asyncio.run(crawl_website_sync(url, depth))
        if competitor_id:
            sync_service = DataSyncService()
            asyncio.run(
                sync_service.sync_crawl_result(url, result)
            )
        return result
    except Exception as exc:
        raise self.retry(exc=exc, countdown=60)


@celery_app.task(bind=True, max_retries=3)
def crawl_google_play(self, package_name: str, competitor_id: Optional[str] = None):
    """Crawl a Google Play app."""
    import asyncio

    try:
        result = asyncio.run(crawl_google_play_sync(package_name))
        if result.get("reviews"):
            analyze_reviews.delay(package_name, result["reviews"])
        return result
    except Exception as exc:
        raise self.retry(exc=exc, countdown=60)


@celery_app.task(bind=True, max_retries=3)
def crawl_telegram_channel(self, channel_username: str, competitor_id: Optional[str] = None):
    """Crawl a Telegram channel."""
    import asyncio

    try:
        result = asyncio.run(crawl_telegram_sync(channel_username))
        return result
    except Exception as exc:
        raise self.retry(exc=exc, countdown=60)


@celery_app.task(bind=True, max_retries=3)
def crawl_youtube_channel(self, channel_id: str, competitor_id: Optional[str] = None):
    """Crawl a YouTube channel."""
    import asyncio

    try:
        result = asyncio.run(crawl_youtube_sync(channel_id))
        return result
    except Exception as exc:
        raise self.retry(exc=exc, countdown=60)


@celery_app.task(bind=True, max_retries=2)
def crawl_search(self, query: str = None):
    """Run search discovery crawl."""
    import asyncio

    try:
        result = asyncio.run(search_crawl_sync(query))

        # Analyze discovered entities
        sync_service = DataSyncService()
        for entity in result.get("discovered_entities", []):
            asyncio.run(
                sync_service.sync_discovered_entity(entity)
            )

        return result
    except Exception as exc:
        raise self.retry(exc=exc, countdown=120)


@celery_app.task(bind=True)
def analyze_reviews(self, app_id: str, reviews: list):
    """Analyze app reviews for insights."""
    import asyncio

    try:
        insights = asyncio.run(
            insight_generator.generate_review_insights(
                [{"review_text": r.get("text", r) if isinstance(r, dict) else r} for r in reviews]
            )
        )

        sync_service = DataSyncService()
        asyncio.run(
            sync_service.sync_insight({
                "entity_type": "app_review",
                "entity_id": app_id,
                "insight_type": "review_analysis",
                "title": f"Review Analysis for {app_id}",
                "description": json.dumps(insights, default=str),
                "impact_level": insights.get("sentiment", {}).get("overall_sentiment", "MEDIUM"),
                "confidence_score": 75.0,
                "recommended_action": "Review insights for product improvements",
            })
        )

        return insights
    except Exception as e:
        return {"error": str(e)}


@celery_app.task(bind=True)
def analyze_competitor(self, competitor_id: str):
    """Run full AI analysis on a competitor."""
    import asyncio

    try:
        service = CompetitorService()
        analysis = asyncio.run(
            service.get_competitor_analysis(competitor_id)
        )

        sync_service = DataSyncService()
        asyncio.run(
            sync_service.sync_insight({
                "entity_type": "competitor",
                "entity_id": competitor_id,
                "insight_type": "competitor_analysis",
                "title": f"Analysis Complete",
                "description": json.dumps(analysis, default=str),
                "impact_level": analysis.get("threat_level", "MEDIUM"),
                "confidence_score": analysis.get("overall_score", 50),
                "recommended_action": json.dumps(
                    analysis.get("recommendations", []), default=str
                ),
            })
        )

        return analysis
    except Exception as e:
        return {"error": str(e)}


@celery_app.task(bind=True)
def crawl_all_websites(self):
    """Scheduled task: crawl all competitor websites."""
    import asyncio

    service = CompetitorService()
    competitors = asyncio.run(service.get_competitors())

    results = []
    for comp in competitors[:20]:
        website = comp.get("website")
        if website:
            try:
                result = crawl_website.delay(website, comp.get("id"))
                results.append({"competitor": comp.get("name"), "task_id": result.id})
            except Exception as e:
                results.append({"competitor": comp.get("name"), "error": str(e)})

    return {"crawled": len(results), "results": results}


@celery_app.task(bind=True)
def crawl_all_google_play(self):
    """Scheduled task: crawl all competitor Google Play apps."""
    import asyncio

    service = CompetitorService()
    competitors = asyncio.run(service.get_competitors())

    results = []
    for comp in competitors[:20]:
        comp_id = comp.get("id")
        apps = asyncio.run(service._get_related("apps", comp_id)) if comp_id else []

        for app in apps:
            package = app.get("package_name")
            if package:
                try:
                    result = crawl_google_play.delay(package, comp_id)
                    results.append({"app": app.get("app_name"), "task_id": result.id})
                except Exception as e:
                    results.append({"app": app.get("app_name"), "error": str(e)})

    return {"crawled": len(results), "results": results}


@celery_app.task(bind=True)
def crawl_all_telegram(self):
    """Scheduled task: crawl all competitor Telegram channels."""
    import asyncio

    service = CompetitorService()
    competitors = asyncio.run(service.get_competitors())

    results = []
    for comp in competitors[:20]:
        comp_id = comp.get("id")
        social_accounts = asyncio.run(service._get_related("social-accounts", comp_id)) if comp_id else []

        for account in social_accounts:
            username = account.get("username")
            if username:
                try:
                    result = crawl_telegram_channel.delay(username, comp_id)
                    results.append({"channel": username, "task_id": result.id})
                except Exception as e:
                    results.append({"channel": username, "error": str(e)})

    return {"crawled": len(results), "results": results}


@celery_app.task(bind=True)
def analyze_all_competitors(self):
    """Scheduled task: analyze all competitors."""
    import asyncio

    service = CompetitorService()
    competitors = asyncio.run(service.get_competitors())

    results = []
    for comp in competitors[:20]:
        comp_id = comp.get("id")
        if comp_id:
            try:
                result = analyze_competitor.delay(comp_id)
                results.append({"competitor": comp.get("name"), "task_id": result.id})
            except Exception as e:
                results.append({"competitor": comp.get("name"), "error": str(e)})

    return {"analyzed": len(results), "results": results}


@celery_app.task(bind=True)
def discover_new_competitors(self):
    """Scheduled task: search for and discover new competitors."""
    import asyncio

    try:
        result = asyncio.run(search_crawl_sync())

        sync_service = DataSyncService()
        for entity in result.get("discovered_entities", []):
            asyncio.run(
                sync_service.sync_discovered_entity(entity)
            )

        return {
            "searched": len(result.get("results", [])),
            "discovered": len(result.get("discovered_entities", [])),
        }
    except Exception as e:
        return {"error": str(e)}


@celery_app.task(bind=True)
def check_competitor_changes(self, competitor_id: str):
    """Check if a competitor's website has changed since last crawl."""
    import asyncio
    from app.crawlers.website_crawler import crawl_website_sync
    from app.services.data_sync_service import DataSyncService

    service = CompetitorService()
    competitor = asyncio.run(service.get_competitor(competitor_id))
    if not competitor:
        return {"error": "Competitor not found"}

    website = competitor.get("website")
    if not website:
        return {"error": "No website URL"}

    result = asyncio.run(crawl_website_sync(website))

    # Check previous crawl hash
    sync_service = DataSyncService()
    content_hash = result.get("content_hash")

    return {
        "competitor": competitor.get("name"),
        "url": website,
        "changes_detected": result.get("changes_detected", False),
        "content_hash": content_hash,
        "pages_crawled": len(result.get("pages", [])),
    }
