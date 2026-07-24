"""Competitor analysis engine for ranking and threat assessment."""

import statistics
from typing import List, Dict, Optional
from datetime import datetime


class CompetitorAnalyzer:
    """Analyze and rank competitors based on multiple intelligence dimensions."""

    # Weights for competitor scoring
    WEIGHTS = {
        "technology": 0.20,
        "content": 0.20,
        "social_growth": 0.20,
        "user_scale": 0.15,
        "marketing": 0.15,
        "revenue": 0.10,
    }

    def analyze(self, competitor_data: Dict) -> Dict:
        """Run full analysis on a competitor and produce a threat assessment."""
        scores = {}

        scores["technology"] = self._score_technology(competitor_data)
        scores["content"] = self._score_content(competitor_data)
        scores["social_growth"] = self._score_social_growth(competitor_data)
        scores["user_scale"] = self._score_user_scale(competitor_data)
        scores["marketing"] = self._score_marketing(competitor_data)
        scores["revenue"] = self._score_revenue(competitor_data)

        weighted_score = sum(
            scores[dim] * self.WEIGHTS[dim] for dim in self.WEIGHTS
        )

        threat_level = self._determine_threat_level(weighted_score)

        strengths = self._identify_strengths(scores)
        weaknesses = self._identify_weaknesses(scores)

        recommendations = self._generate_recommendations(
            competitor_data, scores, weaknesses
        )

        return {
            "competitor_name": competitor_data.get("name", "Unknown"),
            "overall_score": round(weighted_score, 2),
            "threat_level": threat_level,
            "dimension_scores": {k: round(v, 2) for k, v in scores.items()},
            "strengths": strengths,
            "weaknesses": weaknesses,
            "recommendations": recommendations,
            "market_position": self._determine_position(weighted_score),
            "analyzed_at": datetime.utcnow().isoformat(),
        }

    def _score_technology(self, data: Dict) -> float:
        """Score technology sophistication (0-100)."""
        score = 30  # Base score
        features = data.get("features", [])
        apps = data.get("apps", [])

        if features:
            score += min(len(features) * 3, 30)
            ai_features = [
                f
                for f in features
                if any(
                    kw in f.get("feature_name", "").lower()
                    for kw in ["ai", "intelligent", "smart", "adaptive", "ml"]
                )
            ]
            score += min(len(ai_features) * 5, 20)

        if apps:
            app_types = {a.get("store") for a in apps if a.get("store")}
            score += len(app_types) * 5

        return min(score, 100)

    def _score_content(self, data: Dict) -> float:
        """Score content quality and quantity (0-100)."""
        score = 20
        content = data.get("content", [])

        if content:
            total_engagement = sum(
                c.get("views", 0) + c.get("likes", 0) for c in content
            )
            score += min(len(content) * 2, 20)
            score += min(total_engagement / 1000, 30)

        # Bonus for diverse content types
        content_types = {c.get("content_type") for c in content if c.get("content_type")}
        score += len(content_types) * 5

        return min(score, 100)

    def _score_social_growth(self, data: Dict) -> float:
        """Score social media presence and growth (0-100)."""
        score = 20
        social_accounts = data.get("social_accounts", [])
        social_metrics = data.get("social_metrics", [])

        if social_accounts:
            platform_count = len(social_accounts)
            score += min(platform_count * 8, 40)

            total_followers = sum(
                a.get("followers", 0) for a in social_accounts
            )
            score += min(total_followers / 1000, 20)

        if social_metrics:
            # Growth rate
            sorted_metrics = sorted(
                social_metrics, key=lambda x: x.get("recorded_date", "")
            )
            if len(sorted_metrics) >= 2:
                first = sorted_metrics[0]
                last = sorted_metrics[-1]
                old_followers = first.get("followers", 0) or 1
                new_followers = last.get("followers", 0) or 0
                growth_rate = (new_followers - old_followers) / old_followers * 100
                score += min(growth_rate / 10, 20)

        return min(score, 100)

    def _score_user_scale(self, data: Dict) -> float:
        """Score user base size and scale (0-100)."""
        score = 10
        apps = data.get("apps", [])

        for app in apps:
            downloads = app.get("downloads", 0) or 0
            score += min(downloads / 10000, 40)
            rating = app.get("rating", 0) or 0
            score += rating * 5

        return min(score, 100)

    def _score_marketing(self, data: Dict) -> float:
        """Score marketing effectiveness (0-100)."""
        score = 20
        content = data.get("content", [])

        if content:
            # Engagement rate as a proxy for marketing
            total_views = sum(c.get("views", 0) for c in content) or 1
            total_likes = sum(c.get("likes", 0) for c in content)
            engagement_rate = total_likes / total_views * 100
            score += min(engagement_rate * 2, 40)

        # Website presence
        if data.get("website"):
            score += 20

        return min(score, 100)

    def _score_revenue(self, data: Dict) -> float:
        """Score estimated revenue strength (0-100)."""
        score = 20
        pricing = data.get("pricing", [])

        if pricing:
            price_values = [p.get("price", 0) or 0 for p in pricing]
            avg_price = statistics.mean(price_values) if price_values else 0
            score += min(avg_price * 2, 30)

        # Player count as proxy for revenue
        apps = data.get("apps", [])
        for app in apps:
            downloads = app.get("downloads", 0) or 0
            if downloads > 100000:
                score += 25
            elif downloads > 50000:
                score += 15

        return min(score, 100)

    def _determine_threat_level(self, score: float) -> str:
        """Determine threat level based on score."""
        if score >= 80:
            return "CRITICAL"
        elif score >= 60:
            return "HIGH"
        elif score >= 40:
            return "MEDIUM"
        else:
            return "LOW"

    def _identify_strengths(self, scores: Dict) -> List[str]:
        """Identify competitor strengths."""
        strengths = []
        for dimension, score in scores.items():
            if score >= 70:
                label = dimension.replace("_", " ").title()
                strengths.append(f"Strong {label} ({score:.0f}/100)")
        return strengths[:5]

    def _identify_weaknesses(self, scores: Dict) -> List[str]:
        """Identify competitor weaknesses."""
        weaknesses = []
        for dimension, score in scores.items():
            if score < 40:
                label = dimension.replace("_", " ").title()
                weaknesses.append(f"Weak {label} ({score:.0f}/100)")
        return weaknesses[:5]

    def _generate_recommendations(
        self, data: Dict, scores: Dict, weaknesses: List[str]
    ) -> List[str]:
        """Generate actionable recommendations based on analysis."""
        recommendations = []

        if scores.get("technology", 100) < 50:
            recommendations.append(
                "Prioritize AI/ML feature development to close technology gap"
            )

        if scores.get("content", 100) < 50:
            recommendations.append(
                "Increase content production across all platforms"
            )

        if scores.get("social_growth", 100) < 50:
            recommendations.append(
                "Boost social media presence and engagement strategy"
            )

        if scores.get("user_scale", 100) < 60:
            recommendations.append(
                "Focus on user acquisition and retention programs"
            )

        return recommendations[:5]

    def _determine_position(self, score: float) -> str:
        """Determine market position based on score."""
        if score >= 80:
            return "Market Leader"
        elif score >= 60:
            return "Strong Challenger"
        elif score >= 40:
            return "Emerging Player"
        elif score >= 20:
            return "Niche Player"
        else:
            return "New Entrant"

    def compare_competitors(self, competitors: List[Dict]) -> Dict:
        """Compare multiple competitors side by side."""
        if not competitors:
            return {}

        analyses = [self.analyze(c) for c in competitors]
        sorted_analyses = sorted(
            analyses, key=lambda x: x["overall_score"], reverse=True
        )

        return {
            "competitor_count": len(sorted_analyses),
            "rankings": [
                {
                    "rank": i + 1,
                    "name": a["competitor_name"],
                    "score": a["overall_score"],
                    "threat_level": a["threat_level"],
                    "market_position": a["market_position"],
                }
                for i, a in enumerate(sorted_analyses)
            ],
            "fastest_growing": self._find_fastest_growing(analyses),
            "market_average": round(
                statistics.mean([a["overall_score"] for a in analyses]), 2
            )
            if analyses
            else 0,
        }

    def _find_fastest_growing(self, analyses: List[Dict]) -> Optional[Dict]:
        """Identify the fastest growing competitor."""
        if not analyses:
            return None
        return max(
            analyses,
            key=lambda a: a["dimension_scores"].get("social_growth", 0),
        )


competitor_analyzer = CompetitorAnalyzer()
