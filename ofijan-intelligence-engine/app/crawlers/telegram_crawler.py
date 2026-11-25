"""Telegram channel crawler for monitoring competitor channels."""

import re
from typing import Optional, List, Dict
from datetime import datetime

from telethon import TelegramClient
from telethon.tl.functions.messages import GetHistoryRequest
from telethon.tl.types import Message

from app.config.settings import settings


class TelegramCrawler:
    """Crawl Telegram channels for competitor intelligence."""

    def __init__(self):
        self.client = None
        self._connected = False

    async def connect(self):
        """Initialize and connect the Telegram client."""
        if not self._connected:
            self.client = TelegramClient(
                "ofijan_telegram_session",
                settings.TELEGRAM_API_ID,
                settings.TELEGRAM_API_HASH,
            )
            await self.client.start()
            self._connected = True

    async def disconnect(self):
        """Disconnect the Telegram client."""
        if self._connected and self.client:
            await self.client.disconnect()
            self._connected = False

    async def crawl_channel(self, channel_username: str, limit: int = 100) -> dict:
        """Crawl a Telegram channel for intelligence data."""
        result = {
            "channel_username": channel_username,
            "channel_name": "",
            "subscribers": 0,
            "posts": [],
            "metrics": {},
            "errors": [],
        }

        try:
            await self.connect()
            entity = await self.client.get_entity(channel_username)

            result["channel_name"] = entity.title or channel_username
            result["subscribers"] = getattr(entity, "participants_count", 0)

            # Get recent posts
            messages = await self.client.get_messages(
                entity, limit=limit
            )

            for msg in messages:
                if isinstance(msg, Message) and msg.text:
                    post = {
                        "id": msg.id,
                        "date": msg.date.isoformat() if msg.date else None,
                        "text": msg.text,
                        "views": getattr(msg, "views", 0) or 0,
                        "forwards": getattr(msg, "forwards", 0) or 0,
                        "reactions": self._count_reactions(msg),
                        "has_media": bool(msg.media),
                    }
                    result["posts"].append(post)

            # Calculate metrics
            if result["posts"]:
                result["metrics"] = self._calculate_metrics(result["posts"])

        except Exception as e:
            result["errors"].append(str(e))

        return result

    def _count_reactions(self, msg: Message) -> dict:
        """Count reactions on a message."""
        reactions = {}
        try:
            if hasattr(msg, "reactions") and msg.reactions:
                for reaction in msg.reactions.results:
                    if hasattr(reaction, "reaction"):
                        emoji = getattr(reaction.reaction, "emoticon", "unknown")
                        count = getattr(reaction, "count", 0)
                        reactions[emoji] = count
        except Exception:
            pass
        return reactions

    def _calculate_metrics(self, posts: list) -> dict:
        """Calculate aggregate metrics from posts."""
        if not posts:
            return {}

        total_views = sum(p.get("views", 0) for p in posts)
        total_forwards = sum(p.get("forwards", 0) for p in posts)
        avg_views = total_views / len(posts)

        # Engagement rate: (reactions + forwards) / views
        total_reactions = sum(
            sum(r.values()) for r in [p.get("reactions", {}) for p in posts]
        )
        engagement_rate = (
            (total_reactions + total_forwards) / total_views * 100
            if total_views > 0
            else 0
        )

        return {
            "total_posts": len(posts),
            "total_views": total_views,
            "total_forwards": total_forwards,
            "avg_views_per_post": round(avg_views, 2),
            "total_reactions": total_reactions,
            "engagement_rate": round(engagement_rate, 2),
            "period": f"{posts[-1]['date']} to {posts[0]['date']}"
            if len(posts) > 1
            else "N/A",
        }


async def crawl_telegram_sync(channel_username: str, limit: int = 100) -> dict:
    """Convenience function for crawling a Telegram channel."""
    crawler = TelegramCrawler()
    try:
        return await crawler.crawl_channel(channel_username, limit)
    finally:
        await crawler.disconnect()
