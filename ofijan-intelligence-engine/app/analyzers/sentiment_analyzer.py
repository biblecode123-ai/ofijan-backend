"""Sentiment analysis for app reviews and social media content."""

import re
from typing import List, Dict, Tuple
from collections import Counter


class SentimentAnalyzer:
    """Analyze sentiment of text content including app reviews and social posts."""

    def __init__(self):
        self.positive_words = {
            "good", "great", "excellent", "amazing", "awesome", "fantastic",
            "wonderful", "best", "love", "perfect", "helpful", "useful",
            "easy", "fast", "reliable", "effective", "brilliant", "superb",
            "outstanding", "impressive", "intuitive", "clean", "smooth",
            "beautiful", "excited", "happy", "satisfied", "recommend",
            "thank", "thanks", "improved", "better", "nice", "cool",
            "informative", "educational", "comprehensive", "detailed",
            "clear", "simple", "organized", "efficient", "fun", "engaging",
        }

        self.negative_words = {
            "bad", "terrible", "awful", "horrible", "worst", "hate",
            "useless", "boring", "slow", "bug", "bugs", "crash", "crashes",
            "error", "errors", "problem", "problems", "issue", "issues",
            "frustrating", "annoying", "difficult", "confusing", "broken",
            "poor", "waste", "disappointed", "disappointing", "terrible",
            "horrible", "stupid", "ugly", "expensive", "overpriced",
            "wrong", "incorrect", "misleading", "fake", "scam", "spam",
            "glitch", "freeze", "lag", "stuck", "unresponsive", "crashing",
            "buggy", "inaccurate", "incomplete", "outdated", "unreliable",
        }

        self.intensifiers = {
            "very", "extremely", "incredibly", "absolutely", "totally",
            "completely", "really", "highly", "so", "too", "super",
        }

    def analyze(self, text: str) -> Dict:
        """Analyze sentiment of a text."""
        if not text:
            return {"sentiment": "NEUTRAL", "score": 0.0, "confidence": 0.0}

        words = self._tokenize(text.lower())
        word_count = len(words)

        if word_count == 0:
            return {"sentiment": "NEUTRAL", "score": 0.0, "confidence": 0.0}

        positive_count = sum(1 for w in words if w in self.positive_words)
        negative_count = sum(1 for w in words if w in self.negative_words)

        # Check for intensifiers
        intensifier_count = sum(1 for w in words if w in self.intensifiers)
        
        net_score = (positive_count - negative_count) / word_count
        net_score *= (1 + intensifier_count * 0.2)

        max_possible = len(words) / word_count if word_count > 0 else 1
        net_score = max(-1.0, min(1.0, net_score))

        if net_score > 0.1:
            sentiment = "POSITIVE"
        elif net_score < -0.1:
            sentiment = "NEGATIVE"
        else:
            sentiment = "NEUTRAL"

        confidence = min(abs(net_score) * 100 + 20, 99.0)
        if word_count < 5:
            confidence = min(confidence, 50.0)

        return {
            "sentiment": sentiment,
            "score": round(net_score, 4),
            "confidence": round(confidence, 2),
            "positive_words": positive_count,
            "negative_words": negative_count,
        }

    def analyze_reviews(self, reviews: List[str]) -> Dict:
        """Analyze sentiment across multiple reviews."""
        if not reviews:
            return {}

        results = [self.analyze(r) for r in reviews]
        sentiments = [r["sentiment"] for r in results]

        sentiment_dist = Counter(sentiments)
        avg_score = sum(r["score"] for r in results) / len(results)

        return {
            "total_reviews": len(reviews),
            "sentiment_distribution": {
                "positive": sentiment_dist.get("POSITIVE", 0),
                "neutral": sentiment_dist.get("NEUTRAL", 0),
                "negative": sentiment_dist.get("NEGATIVE", 0),
            },
            "average_sentiment_score": round(avg_score, 4),
            "overall_sentiment": "POSITIVE" if avg_score > 0.1 else "NEGATIVE" if avg_score < -0.1 else "NEUTRAL",
        }

    def extract_problems(self, reviews: List[str]) -> List[Dict]:
        """Extract problem categories from negative reviews."""
        problems = []
        problem_patterns = {
            "accuracy": r"wrong|incorrect|inaccurate|error|mistake|misleading",
            "performance": r"slow|lag|crashes|freeze|bug|crash|glitch|stuck",
            "content": r"missing|incomplete|outdated|not enough|lacking|limited",
            "usability": r"confus|difficult|hard|complicated|not intuitive|complex",
            "pricing": r"expensive|overpriced|cost|price|subscription|payment|money",
            "ads": r"ad|advertisement|pop.up|distract|spam",
            "login": r"login|sign.in|password|auth|account|register",
        }

        for review in reviews:
            review_lower = review.lower()
            for category, pattern in problem_patterns.items():
                if re.search(pattern, review_lower):
                    problems.append({
                        "category": category,
                        "text": review[:200],
                        "severity": self._assess_severity(review),
                    })

        return problems[:20]

    def _assess_severity(self, text: str) -> str:
        """Assess problem severity based on language intensity."""
        high_severity = {"unusable", "terrible", "awful", "dangerous", "critical", "urgent"}
        medium_severity = {"problem", "issue", "bug", "broken", "poor", "bad"}

        words = set(self._tokenize(text.lower()))
        if words & high_severity:
            return "HIGH"
        if words & medium_severity:
            return "MEDIUM"
        return "LOW"

    def _tokenize(self, text: str) -> List[str]:
        """Tokenize text into words."""
        return re.findall(r'\b[a-z]+\b', text.lower())


sentiment_analyzer = SentimentAnalyzer()
