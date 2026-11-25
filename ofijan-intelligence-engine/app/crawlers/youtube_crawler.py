"""YouTube channel crawler for monitoring competitor channels."""

import re
from typing import Optional
from datetime import datetime

import aiohttp

from app.config.settings import settings


class YouTubeCrawler:
    """Crawl YouTube channels for competitor intelligence."""

    def __init__(self):
        self.api_key = settings.YOUTUBE_API_KEY
        self.base_url = "https://www.googleapis.com/youtube/v3"

    async def crawl_channel(self, channel_id: str, max_videos: int = 50) -> dict:
        """Crawl a YouTube channel for intelligence data."""
        result = {
            "channel_id": channel_id,
            "channel_name": "",
            "subscribers": 0,
            "total_views": 0,
            "total_videos": 0,
            "videos": [],
            "metrics": {},
            "errors": [],
        }

        if not self.api_key:
            result["errors"].append("YouTube API key not configured")
            return result

        try:
            # Get channel details
            channel_data = await self._get_channel_details(channel_id)
            if channel_data:
                result.update(channel_data)

            # Get recent videos
            videos = await self._get_channel_videos(channel_id, max_videos)
            result["videos"] = videos

            # Calculate metrics
            if videos:
                result["metrics"] = self._calculate_metrics(videos)

        except Exception as e:
            result["errors"].append(str(e))

        return result

    async def _get_channel_details(self, channel_id: str) -> dict:
        """Fetch channel details from YouTube API."""
        url = f"{self.base_url}/channels"
        params = {
            "part": "snippet,statistics",
            "id": channel_id,
            "key": self.api_key,
        }

        async with aiohttp.ClientSession() as session:
            async with session.get(url, params=params) as response:
                if response.status != 200:
                    return {}
                data = await response.json()

        if not data.get("items"):
            return {}

        item = data["items"][0]
        snippet = item.get("snippet", {})
        stats = item.get("statistics", {})

        return {
            "channel_name": snippet.get("title", ""),
            "description": snippet.get("description", ""),
            "subscribers": int(stats.get("subscriberCount", 0)),
            "total_views": int(stats.get("viewCount", 0)),
            "total_videos": int(stats.get("videoCount", 0)),
        }

    async def _get_channel_videos(self, channel_id: str, max_results: int) -> list:
        """Fetch recent videos from a channel."""
        # Get upload playlist ID
        url = f"{self.base_url}/channels"
        params = {
            "part": "contentDetails",
            "id": channel_id,
            "key": self.api_key,
        }

        async with aiohttp.ClientSession() as session:
            async with session.get(url, params=params) as response:
                if response.status != 200:
                    return []
                data = await response.json()

        if not data.get("items"):
            return []
        upload_playlist = data["items"][0]["contentDetails"]["relatedPlaylists"]["uploads"]

        # Get videos from playlist
        playlist_url = f"{self.base_url}/playlistItems"
        playlist_params = {
            "part": "snippet,contentDetails",
            "playlistId": upload_playlist,
            "maxResults": min(max_results, 50),
            "key": self.api_key,
        }

        async with aiohttp.ClientSession() as session:
            async with session.get(playlist_url, params=playlist_params) as response:
                if response.status != 200:
                    return []
                playlist_data = await response.json()

        video_ids = [
            item["contentDetails"]["videoId"]
            for item in playlist_data.get("items", [])
        ]

        if not video_ids:
            return []

        # Get video statistics
        video_url = f"{self.base_url}/videos"
        video_params = {
            "part": "snippet,statistics",
            "id": ",".join(video_ids),
            "key": self.api_key,
        }

        async with aiohttp.ClientSession() as session:
            async with session.get(video_url, params=video_params) as response:
                if response.status != 200:
                    return []
                video_data = await response.json()

        videos = []
        for item in video_data.get("items", []):
            snippet = item.get("snippet", {})
            stats = item.get("statistics", {})

            videos.append({
                "video_id": item["id"],
                "title": snippet.get("title", ""),
                "description": snippet.get("description", ""),
                "published_at": snippet.get("publishedAt", ""),
                "views": int(stats.get("viewCount", 0)),
                "likes": int(stats.get("likeCount", 0)),
                "comments": int(stats.get("commentCount", 0)),
                "category": snippet.get("categoryId", ""),
                "tags": snippet.get("tags", []),
            })

        return videos

    def _calculate_metrics(self, videos: list) -> dict:
        """Calculate aggregate metrics from videos."""
        if not videos:
            return {}

        total_views = sum(v.get("views", 0) for v in videos)
        total_likes = sum(v.get("likes", 0) for v in videos)
        total_comments = sum(v.get("comments", 0) for v in videos)
        avg_views = total_views / len(videos)
        avg_likes = total_likes / len(videos)

        return {
            "total_videos_analyzed": len(videos),
            "total_views": total_views,
            "total_likes": total_likes,
            "total_comments": total_comments,
            "avg_views_per_video": round(avg_views, 2),
            "avg_likes_per_video": round(avg_likes, 2),
            "engagement_rate": round(
                (total_likes + total_comments) / total_views * 100, 2
            )
            if total_views > 0
            else 0,
        }


async def crawl_youtube_sync(channel_id: str, max_videos: int = 50) -> dict:
    """Convenience function for crawling a YouTube channel."""
    crawler = YouTubeCrawler()
    return await crawler.crawl_channel(channel_id, max_videos)
