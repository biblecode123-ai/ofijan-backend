"""Celery worker configuration."""

from celery import Celery
from app.config.settings import settings

celery_app = Celery(
    "ofijan_intelligence",
    broker=settings.CELERY_BROKER_URL,
    backend=settings.CELERY_RESULT_BACKEND,
)

celery_app.conf.update(
    task_serializer="json",
    accept_content=["json"],
    result_serializer="json",
    timezone="UTC",
    enable_utc=True,
    task_track_started=True,
    task_acks_late=True,
    worker_prefetch_multiplier=1,
    task_soft_time_limit=300,
    task_time_limit=600,
    beat_schedule={
        "crawl-websites-every-6-hours": {
            "task": "app.jobs.crawler_jobs.crawl_all_websites",
            "schedule": 21600.0,
        },
        "crawl-google-play-every-12-hours": {
            "task": "app.jobs.crawler_jobs.crawl_all_google_play",
            "schedule": 43200.0,
        },
        "crawl-telegram-daily": {
            "task": "app.jobs.crawler_jobs.crawl_all_telegram",
            "schedule": 86400.0,
        },
        "analyze-competitors-daily": {
            "task": "app.jobs.crawler_jobs.analyze_all_competitors",
            "schedule": 86400.0,
        },
        "discover-competitors-weekly": {
            "task": "app.jobs.crawler_jobs.discover_new_competitors",
            "schedule": 604800.0,
        },
    },
)


def get_task(task_id: str) -> dict:
    """Get task status from Celery."""
    async_result = celery_app.AsyncResult(task_id)
    return {
        "task_id": task_id,
        "status": async_result.state,
        "result": async_result.result if async_result.ready() else None,
    }
