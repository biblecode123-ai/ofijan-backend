"""FastAPI routes for the intelligence engine."""

from fastapi import APIRouter, HTTPException, BackgroundTasks
from typing import Optional
from pydantic import BaseModel

from app.jobs.crawler_jobs import (
    crawl_website,
    crawl_google_play,
    crawl_telegram_channel,
    crawl_youtube_channel,
    analyze_competitor,
    discover_competitors_task,
    crawl_search,
    discover_new_competitors as discover_competitors_task,
)
from app.services.competitor_service import CompetitorService
from app.config.settings import settings
from app.celery_app import get_task

router = APIRouter()


class CrawlRequest(BaseModel):
    url: str
    competitor_id: Optional[str] = None
    depth: int = 1


class GooglePlayRequest(BaseModel):
    package_name: str
    competitor_id: Optional[str] = None


class TelegramRequest(BaseModel):
    channel_username: str
    competitor_id: Optional[str] = None


class YouTubeRequest(BaseModel):
    channel_id: str
    competitor_id: Optional[str] = None


class CompetitorAnalysisRequest(BaseModel):
    competitor_id: str


@router.get("/health")
async def health_check():
    return {
        "status": "ok",
        "service": settings.APP_NAME,
        "version": settings.APP_VERSION,
    }


@router.post("/crawl/website")
async def start_website_crawl(request: CrawlRequest, background_tasks: BackgroundTasks):
    """Start crawling a competitor website."""
    task = crawl_website.delay(
        url=request.url,
        competitor_id=request.competitor_id,
        depth=request.depth,
    )
    return {"task_id": task.id, "status": "submitted", "url": request.url}


@router.post("/crawl/google-play")
async def start_google_play_crawl(request: GooglePlayRequest):
    """Start crawling a Google Play app."""
    task = crawl_google_play.delay(
        package_name=request.package_name,
        competitor_id=request.competitor_id,
    )
    return {"task_id": task.id, "status": "submitted", "package": request.package_name}


@router.post("/crawl/telegram")
async def start_telegram_crawl(request: TelegramRequest):
    """Start crawling a Telegram channel."""
    task = crawl_telegram_channel.delay(
        channel_username=request.channel_username,
        competitor_id=request.competitor_id,
    )
    return {"task_id": task.id, "status": "submitted", "channel": request.channel_username}


@router.post("/crawl/youtube")
async def start_youtube_crawl(request: YouTubeRequest):
    """Start crawling a YouTube channel."""
    task = crawl_youtube_channel.delay(
        channel_id=request.channel_id,
        competitor_id=request.competitor_id,
    )
    return {"task_id": task.id, "status": "submitted", "channel_id": request.channel_id}


@router.get("/crawl/search")
async def start_search_crawl(query: str):
    """Search for new competitors or intelligence data."""
    task = crawl_search.delay(query=query)
    return {"task_id": task.id, "status": "submitted", "query": query}


@router.post("/analyze/competitor")
async def start_competitor_analysis(request: CompetitorAnalysisRequest):
    """Run full AI analysis on a competitor."""
    task = analyze_competitor.delay(competitor_id=request.competitor_id)
    return {"task_id": task.id, "status": "submitted", "competitor_id": request.competitor_id}


@router.get("/jobs/status/{task_id}")
async def get_job_status(task_id: str):
    """Check the status of a background job."""
    result = get_task(task_id)
    if result is None:
        raise HTTPException(status_code=404, detail="Task not found")
    return result


@router.get("/competitors")
async def list_competitors():
    """Get all tracked competitors from Laravel."""
    service = CompetitorService()
    competitors = await service.get_competitors()
    return {"competitors": competitors}


@router.get("/competitors/{competitor_id}/analysis")
async def get_competitor_analysis(competitor_id: str):
    """Get AI analysis for a specific competitor."""
    service = CompetitorService()
    analysis = await service.get_competitor_analysis(competitor_id)
    return {"analysis": analysis}


@router.get("/discover")
async def discover_new_competitors_endpoint():
    """Trigger AI-powered competitor discovery."""
    task = discover_competitors_task.delay()
    return {"task_id": task.id, "status": "submitted"}


@router.get("/intelligence/dashboard")
async def get_dashboard():
    """Get intelligence dashboard summary."""
    service = CompetitorService()
    dashboard = await service.get_dashboard()
    return dashboard


@router.post("/sync")
async def sync_all_data():
    """Force sync all pending data to Laravel backend."""
    from app.services.data_sync_service import DataSyncService

    sync_service = DataSyncService()
    result = await sync_service.sync_all()
    return result
