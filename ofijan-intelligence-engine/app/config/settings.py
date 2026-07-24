"""Application configuration loaded from environment variables."""

from pydantic_settings import BaseSettings
from typing import Optional
import os


class Settings(BaseSettings):
    # App
    APP_NAME: str = "Ofijan Intelligence Engine"
    APP_VERSION: str = "1.0.0"
    DEBUG: bool = False
    ENVIRONMENT: str = "production"

    # Server
    HOST: str = "0.0.0.0"
    PORT: int = 8000

    # Redis (Celery broker)
    REDIS_URL: str = "redis://redis:6379/0"

    # Celery
    CELERY_BROKER_URL: str = "redis://redis:6379/0"
    CELERY_RESULT_BACKEND: str = "redis://redis:6379/0"

    # Laravel API
    LARAVEL_API_URL: str = "http://ofijan-backend:8000/api"
    LARAVEL_API_KEY: str = ""

    # LLM API
    LLM_PROVIDER: str = "openai"  # openai | nvidia | local
    OPENAI_API_KEY: Optional[str] = None
    OPENAI_MODEL: str = "gpt-4o-mini"
    NVIDIA_API_KEY: Optional[str] = None
    NVIDIA_API_URL: str = "https://integrate.api.nvidia.com/v1"
    LOCAL_LLM_URL: Optional[str] = None

    # Telegram
    TELEGRAM_API_ID: Optional[int] = None
    TELEGRAM_API_HASH: Optional[str] = None
    TELEGRAM_PHONE: Optional[str] = None

    # YouTube
    YOUTUBE_API_KEY: Optional[str] = None

    # Google Play
    GOOGLE_PLAY_COUNTRY: str = "et"

    # Search
    GOOGLE_API_KEY: Optional[str] = None
    GOOGLE_CSE_ID: Optional[str] = None

    # Proxy (optional)
    PROXY_URL: Optional[str] = None
    PROXY_ENABLED: bool = False

    # Crawler defaults
    REQUEST_TIMEOUT: int = 30
    MAX_RETRIES: int = 3
    RATE_LIMIT_DELAY: float = 1.0
    USER_AGENT: str = (
        "Mozilla/5.0 (Windows NT 10.0; Win64; x64) "
        "AppleWebKit/537.36 (KHTML, like Gecko) "
        "Chrome/120.0.0.0 Safari/537.36"
    )

    # Cache
    CACHE_TTL: int = 3600  # 1 hour

    # Database (local temp storage)
    DATABASE_URL: Optional[str] = None

    class Config:
        env_file = ".env"
        case_sensitive = True


settings = Settings()

# Override from environment
for key, value in os.environ.items():
    if hasattr(settings, key):
        setattr(settings, key, value)
