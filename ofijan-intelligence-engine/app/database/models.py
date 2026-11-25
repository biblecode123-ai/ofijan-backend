"""SQLAlchemy models for local temporary storage.

This database is ONLY for caching and logging.
Main data storage is in the Laravel MySQL database.
"""

from datetime import datetime
from sqlalchemy import create_engine, Column, String, Text, DateTime, Boolean, Integer, Float, JSON
from sqlalchemy.ext.declarative import declarative_base
from sqlalchemy.orm import sessionmaker

from app.config.settings import settings

Base = declarative_base()


class CrawlCache(Base):
    """Cache for crawl results to avoid duplicate processing."""

    __tablename__ = "crawl_cache"

    id = Column(String(36), primary_key=True)
    source_url = Column(String(500), index=True)
    content_hash = Column(String(255))
    content = Column(Text, nullable=True)
    crawl_type = Column(String(50), index=True)
    created_at = Column(DateTime, default=datetime.utcnow)
    expires_at = Column(DateTime, nullable=True)


class CrawlLog(Base):
    """Log of all crawl operations."""

    __tablename__ = "crawl_logs"

    id = Column(String(36), primary_key=True)
    crawl_type = Column(String(50), index=True)
    target = Column(String(500))
    status = Column(String(20), default="pending")
    pages_crawled = Column(Integer, default=0)
    errors = Column(JSON, nullable=True)
    started_at = Column(DateTime, default=datetime.utcnow)
    completed_at = Column(DateTime, nullable=True)
    duration_seconds = Column(Float, nullable=True)


class ProcessingJob(Base):
    """Track processing jobs and their results."""

    __tablename__ = "processing_jobs"

    id = Column(String(36), primary_key=True)
    job_type = Column(String(50), index=True)
    status = Column(String(20), default="queued")
    input_data = Column(JSON, nullable=True)
    output_data = Column(JSON, nullable=True)
    error_message = Column(Text, nullable=True)
    created_at = Column(DateTime, default=datetime.utcnow)
    completed_at = Column(DateTime, nullable=True)


class SyncQueue(Base):
    """Queue for data waiting to be synced to Laravel."""

    __tablename__ = "sync_queue"

    id = Column(String(36), primary_key=True)
    endpoint = Column(String(255))
    payload = Column(JSON)
    status = Column(String(20), default="pending")
    retry_count = Column(Integer, default=0)
    created_at = Column(DateTime, default=datetime.utcnow)
    last_attempt_at = Column(DateTime, nullable=True)


def init_db():
    """Initialize the local database."""
    database_url = settings.DATABASE_URL or "sqlite:///data/intelligence_cache.db"
    engine = create_engine(database_url)
    Base.metadata.create_all(engine)
    Session = sessionmaker(bind=engine)
    return Session()


db_session = init_db()
