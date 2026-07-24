"""AI insight generation pipeline that processes raw intelligence into actionable insights."""

import json
from typing import List, Dict, Optional
from datetime import datetime

from app.ai.llm_service import llm_service
from app.analyzers.sentiment_analyzer import sentiment_analyzer
from app.analyzers.trend_analyzer import trend_analyzer
from app.analyzers.competitor_analyzer import CompetitorAnalyzer


class InsightGenerator:
    """Generate actionable intelligence insights from collected data."""

    def __init__(self):
        self.competitor_analyzer = CompetitorAnalyzer()

    async def generate_competitor_insights(
        self, competitor_data: Dict
    ) -> Dict:
        """Generate comprehensive insights for a competitor."""
        analysis = self.competitor_analyzer.analyze(competitor_data)

        # Try LLM-enhanced insights if available
        try:
            data_summary = self._summarize_competitor_data(competitor_data)
            llm_insight = await llm_service.generate_competitor_insight(
                competitor_data.get("name", "Unknown"), data_summary
            )
            if llm_insight and "error" not in llm_insight:
                analysis["llm_insights"] = llm_insight
        except Exception:
            pass

        return analysis

    async def generate_market_insights(
        self, all_competitors_data: List[Dict]
    ) -> List[Dict]:
        """Generate market-level insights across all competitors."""
        insights = []

        comparison = self.competitor_analyzer.compare_competitors(all_competitors_data)

        insights.append({
            "type": "market_overview",
            "title": "Market Competitive Overview",
            "data": comparison,
            "generated_at": datetime.utcnow().isoformat(),
        })

        # Generate insights for each competitor
        for comp_data in all_competitors_data:
            comp_insight = await self.generate_competitor_insights(comp_data)
            insights.append({
                "type": "competitor_analysis",
                "title": f"Competitor Analysis: {comp_data.get('name', 'Unknown')}",
                "competitor_name": comp_data.get("name"),
                "data": comp_insight,
                "generated_at": datetime.utcnow().isoformat(),
            })

        return insights

    async def generate_review_insights(
        self, reviews: List[Dict]
    ) -> Dict:
        """Generate insights from app reviews."""
        if not reviews:
            return {}

        review_texts = [r.get("review_text", "") for r in reviews if r.get("review_text")]

        # Sentiment analysis
        sentiment_results = sentiment_analyzer.analyze_reviews(review_texts)
        problems = sentiment_analyzer.extract_problems(review_texts)

        insight = {
            "total_reviews": len(reviews),
            "sentiment": sentiment_results,
            "common_problems": problems[:10],
            "problem_categories": self._categorize_problems(problems),
            "generated_at": datetime.utcnow().isoformat(),
        }

        # Try LLM-enhanced review analysis
        try:
            llm_review_insight = await llm_service.analyze_reviews_batch(review_texts)
            if llm_review_insight and "error" not in llm_review_insight:
                insight["llm_analysis"] = llm_review_insight
        except Exception:
            pass

        return insight

    async def generate_content_insights(
        self, content_items: List[Dict]
    ) -> Dict:
        """Generate insights from content performance."""
        content_trends = trend_analyzer.analyze_content_trends(content_items)

        insight = {
            "type": "content_analysis",
            "title": "Content Performance Analysis",
            "data": content_trends,
            "generated_at": datetime.utcnow().isoformat(),
        }

        return insight

    async def generate_change_alerts(
        self, changes: List[Dict]
    ) -> List[Dict]:
        """Generate alerts from detected changes."""
        alerts = []

        for change in changes:
            severity = self._assess_change_severity(change)
            if severity in ["HIGH", "CRITICAL"]:
                alerts.append({
                    "type": "SIGNIFICANT_CHANGE",
                    "severity": severity,
                    "title": f"Change detected: {change.get('change_type', 'UPDATE')}",
                    "description": change.get("change_description", ""),
                    "competitor": change.get("competitor_name", ""),
                    "detected_at": datetime.utcnow().isoformat(),
                })

        return alerts

    def _summarize_competitor_data(self, data: Dict) -> str:
        """Create a text summary of competitor data for LLM analysis."""
        parts = []
        parts.append(f"Name: {data.get('name', 'Unknown')}")
        parts.append(f"Website: {data.get('website', 'N/A')}")

        features = data.get("features", [])
        if features:
            parts.append(f"Features ({len(features)}): {', '.join(f['feature_name'] for f in features[:10])}")

        social = data.get("social_accounts", [])
        if social:
            for s in social:
                parts.append(f"Social: {s.get('channel_name', 'Unknown')} - {s.get('followers', 0)} followers")

        apps = data.get("apps", [])
        if apps:
            for a in apps:
                parts.append(f"App: {a.get('app_name')} - {a.get('downloads', 0)} downloads, Rating: {a.get('rating', 0)}")

        pricing = data.get("pricing", [])
        if pricing:
            for p in pricing[:3]:
                parts.append(f"Pricing: {p.get('plan_name')} - {p.get('currency', 'ETB')} {p.get('price', 0)}/{p.get('billing_cycle', 'month')}")

        return "\n".join(parts)

    def _categorize_problems(self, problems: List[Dict]) -> Dict:
        """Categorize problems by type and count."""
        categories = {}
        for p in problems:
            cat = p.get("category", "other")
            if cat not in categories:
                categories[cat] = {"count": 0, "severity": "LOW"}
            categories[cat]["count"] += 1
            if p.get("severity") == "HIGH":
                categories[cat]["severity"] = "HIGH"
            elif p.get("severity") == "MEDIUM" and categories[cat]["severity"] != "HIGH":
                categories[cat]["severity"] = "MEDIUM"
        return categories

    def _assess_change_severity(self, change: Dict) -> str:
        """Assess severity of a detected change."""
        change_type = change.get("change_type", "UNKNOWN")
        type_severity = {
            "FEATURE_ADDED": "MEDIUM",
            "FEATURE_REMOVED": "HIGH",
            "PRICE_CHANGE": "HIGH",
            "CONTENT_UPDATE": "LOW",
        }
        return type_severity.get(change_type, "LOW")


insight_generator = InsightGenerator()
