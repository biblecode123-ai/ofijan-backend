"""Trend analysis for detecting market patterns and competitor movements."""

import re
from datetime import datetime, timedelta
from typing import List, Dict, Optional
from collections import Counter, defaultdict
import statistics


class TrendAnalyzer:
    """Analyze trends across competitor data."""

    def analyze_content_trends(self, content_items: List[Dict]) -> Dict:
        """Analyze content trends from competitor posts."""
        if not content_items:
            return {}

        topics = Counter()
        platforms = Counter()
        total_engagement = 0
        daily_posts = defaultdict(int)

        for item in content_items:
            topic = item.get("topic", "unknown")
            topics[topic] += 1

            platform = item.get("channel_name", "unknown")
            platforms[platform] += 1

            total_engagement += (
                item.get("views", 0)
                + item.get("likes", 0)
                + item.get("comments", 0)
            )

            if item.get("published_at"):
                try:
                    date = item["published_at"][:10]
                    daily_posts[date] += 1
                except (ValueError, TypeError):
                    pass

        # Find trending topics (most frequent)
        trending_topics = topics.most_common(5)

        # Calculate posting frequency
        post_frequency = {}
        if daily_posts:
            frequencies = list(daily_posts.values())
            post_frequency = {
                "avg_daily": round(statistics.mean(frequencies), 2),
                "max_daily": max(frequencies),
                "trend": "increasing"
                if len(frequencies) > 1 and frequencies[-1] > frequencies[0]
                else "decreasing"
                if len(frequencies) > 1 and frequencies[-1] < frequencies[0]
                else "stable",
            }

        return {
            "total_content": len(content_items),
            "total_engagement": total_engagement,
            "avg_engagement_per_item": round(total_engagement / len(content_items), 2)
            if content_items
            else 0,
            "trending_topics": [
                {"topic": t, "count": c} for t, c in trending_topics
            ],
            "platform_distribution": dict(platforms.most_common()),
            "posting_frequency": post_frequency,
        }

    def analyze_feature_trends(self, features: List[Dict]) -> Dict:
        """Analyze feature trends across competitors."""
        if not features:
            return {}

        categories = Counter()
        status_changes = defaultdict(list)

        for feature in features:
            category = feature.get("category", "unknown")
            categories[category] += 1

            if feature.get("status") == "REMOVED":
                status_changes["removed"].append(feature["feature_name"])
            elif feature.get("status") == "AVAILABLE":
                status_changes["available"].append(feature["feature_name"])

        return {
            "total_features": len(features),
            "feature_categories": [
                {"category": c, "count": n} for c, n in categories.most_common()
            ],
            "recent_changes": {
                "added": status_changes.get("available", [])[:10],
                "removed": status_changes.get("removed", [])[:10],
            },
            "top_features": [
                f["feature_name"]
                for f in sorted(features, key=lambda x: x.get("ai_confidence", 0), reverse=True)[:10]
            ],
        }

    def analyze_price_trends(self, pricing: List[Dict]) -> Dict:
        """Analyze pricing trends across competitors."""
        if not pricing:
            return {}

        prices = [p.get("price", 0) for p in pricing if p.get("price")]
        avg_price = statistics.mean(prices) if prices else 0
        min_price = min(prices) if prices else 0
        max_price = max(prices) if prices else 0
        median_price = statistics.median(prices) if prices else 0

        billing_cycles = Counter(p.get("billing_cycle", "unknown") for p in pricing)

        # Detect recent price changes (if history available)
        price_changes = []
        for p in pricing:
            if p.get("history"):
                for h in p["history"]:
                    old = h.get("old_price", 0)
                    new = h.get("new_price", 0)
                    if old and new:
                        price_changes.append({
                            "plan": p.get("plan_name", "unknown"),
                            "old_price": old,
                            "new_price": new,
                            "change_pct": round((new - old) / old * 100, 2),
                        })

        return {
            "total_plans": len(pricing),
            "price_range": {
                "min": min_price,
                "max": max_price,
                "avg": round(avg_price, 2),
                "median": round(median_price, 2),
            },
            "billing_cycle_distribution": dict(billing_cycles.most_common()),
            "recent_price_changes": price_changes[:10],
        }

    def analyze_growth_rate(self, metrics_history: List[Dict]) -> Dict:
        """Calculate growth rates from historical metrics."""
        if not metrics_history or len(metrics_history) < 2:
            return {}

        sorted_metrics = sorted(metrics_history, key=lambda x: x.get("recorded_date", ""))
        first = sorted_metrics[0]
        last = sorted_metrics[-1]

        def calc_growth(attr: str) -> float:
            old_val = first.get(attr, 0) or 0
            new_val = last.get(attr, 0) or 0
            if old_val == 0:
                return 0.0
            return round((new_val - old_val) / old_val * 100, 2)

        return {
            "period": f"{first.get('recorded_date')} to {last.get('recorded_date')}",
            "follower_growth_pct": calc_growth("followers"),
            "engagement_growth_pct": calc_growth("engagement_rate"),
            "views_growth_pct": calc_growth("views"),
            "avg_followers": round(
                statistics.mean([m.get("followers", 0) for m in sorted_metrics])
            ),
            "avg_engagement": round(
                statistics.mean([m.get("engagement_rate", 0) for m in sorted_metrics])
            ),
        }


trend_analyzer = TrendAnalyzer()
