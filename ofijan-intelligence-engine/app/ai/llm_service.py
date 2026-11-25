"""LLM service for AI-powered analysis and insight generation."""

import json
import re
from typing import Optional, List, Dict
import aiohttp
import httpx

from app.config.settings import settings


class LLMService:
    """Service for interacting with LLM APIs."""

    def __init__(self):
        self.provider = settings.LLM_PROVIDER
        self.openai_key = settings.OPENAI_API_KEY
        self.openai_model = settings.OPENAI_MODEL
        self.nvidia_key = settings.NVIDIA_API_KEY
        self.nvidia_url = settings.NVIDIA_API_URL
        self.local_llm_url = settings.LOCAL_LLM_URL

    async def analyze_text(
        self, text: str, task: str = "summarize"
    ) -> Dict:
        """Analyze text using LLM based on specified task."""
        if not text or len(text.strip()) < 10:
            return {"error": "Insufficient text for analysis"}

        prompts = {
            "summarize": f"Summarize the following content in 2-3 sentences:\n\n{text[:3000]}",
            "extract_features": f"Extract product features and capabilities mentioned:\n\n{text[:3000]}",
            "detect_changes": f"Identify what has changed or is new in this content:\n\n{text[:3000]}",
            "competitive_insight": f"What competitive insights can you derive from this?\n\n{text[:3000]}",
        }

        prompt = prompts.get(task, prompts["summarize"])
        return await self._query_llm(prompt)

    async def analyze_review(self, review_text: str) -> Dict:
        """Analyze a single app review for sentiment and problems."""
        prompt = f"""Analyze this app review and return a JSON object with:
- sentiment (POSITIVE/NEUTRAL/NEGATIVE)
- problem_category (if negative, what is the main issue)
- priority (LOW/MEDIUM/HIGH/CRITICAL)
- actionable_insight (what should be improved)

Review: {review_text[:1000]}

Return ONLY valid JSON."""

        response = await self._query_llm(prompt)
        return self._parse_json_response(response)

    async def analyze_reviews_batch(
        self, reviews: List[str]
    ) -> Dict:
        """Analyze multiple reviews for common themes."""
        if not reviews:
            return {}

        combined = "\n---\n".join(reviews[:20])
        prompt = f"""Analyze these app reviews and identify:
1. Top 3 common complaints/problems
2. Top 3 most praised aspects  
3. Overall sentiment trend
4. Recommended actions

Reviews:
{combined[:4000]}

Return ONLY valid JSON with keys: common_problems, praised_aspects, overall_sentiment, recommended_actions"""

        response = await self._query_llm(prompt)
        return self._parse_json_response(response)

    async def generate_competitor_insight(
        self, competitor_name: str, data_summary: str
    ) -> Dict:
        """Generate strategic insight about a competitor."""
        prompt = f"""As a competitive intelligence analyst, analyze this data about {competitor_name}:

{data_summary[:3000]}

Provide strategic insights in JSON format:
- threat_level (LOW/MEDIUM/HIGH/CRITICAL)
- key_strengths (list)
- key_weaknesses (list)
- ofijan_opportunity (specific opportunity for Ofijan)
- recommended_action (specific action Ofijan should take)
- confidence_score (0-100)

Return ONLY valid JSON."""

        response = await self._query_llm(prompt)
        return self._parse_json_response(response)

    async def discover_competitors(
        self, search_data: str
    ) -> List[Dict]:
        """Analyze search results to identify new competitors."""
        prompt = f"""Analyze these search results about Ethiopian EdTech and identify potential competitors:

{search_data[:3000]}

For each potential competitor found, return JSON array:
[{{"name": "...", "url": "...", "description": "...", "confidence": 0-100, "reason": "..."}}]

If none found, return empty array [].

Return ONLY valid JSON."""

        response = await self._query_llm(prompt)
        result = self._parse_json_response(response)

        if isinstance(result, list):
            return result
        if isinstance(result, dict) and "competitors" in result:
            return result["competitors"]
        return []

    async def detect_content_changes(
        self, old_content: str, new_content: str
    ) -> Dict:
        """Detect meaningful changes between old and new content."""
        prompt = f"""Compare these two versions of web content and identify meaningful changes.

OLD:
{old_content[:2000]}

NEW:
{new_content[:2000]}

Return JSON:
- changes_detected (boolean)
- changes (list of changes found)
- change_type (FEATURE_ADDED/FEATURE_REMOVED/PRICE_CHANGE/CONTENT_UPDATE/UNKNOWN)
- significance (LOW/MEDIUM/HIGH/CRITICAL)

Return ONLY valid JSON."""

        response = await self._query_llm(prompt)
        return self._parse_json_response(response)

    async def _query_llm(self, prompt: str) -> str:
        """Query the configured LLM provider."""
        if self.provider == "openai" and self.openai_key:
            return await self._query_openai(prompt)
        elif self.provider == "nvidia" and self.nvidia_key:
            return await self._query_nvidia(prompt)
        elif self.local_llm_url:
            return await self._query_local(prompt)
        else:
            return self._fallback_analysis(prompt)

    async def _query_openai(self, prompt: str) -> str:
        """Query OpenAI API."""
        try:
            async with httpx.AsyncClient(timeout=30) as client:
                response = await client.post(
                    "https://api.openai.com/v1/chat/completions",
                    headers={
                        "Authorization": f"Bearer {self.openai_key}",
                        "Content-Type": "application/json",
                    },
                    json={
                        "model": self.openai_model,
                        "messages": [
                            {
                                "role": "system",
                                "content": "You are an AI competitive intelligence analyst for the Ethiopian EdTech market. Be precise, data-driven, and actionable.",
                            },
                            {"role": "user", "content": prompt},
                        ],
                        "temperature": 0.3,
                        "max_tokens": 1000,
                    },
                )
                result = response.json()
                return result["choices"][0]["message"]["content"]
        except Exception as e:
            return f"LLM query failed: {str(e)}"

    async def _query_nvidia(self, prompt: str) -> str:
        """Query NVIDIA NIM API."""
        try:
            async with httpx.AsyncClient(timeout=30) as client:
                response = await client.post(
                    f"{self.nvidia_url}/chat/completions",
                    headers={
                        "Authorization": f"Bearer {self.nvidia_key}",
                        "Content-Type": "application/json",
                    },
                    json={
                        "model": "meta/llama-3.1-8b-instruct",
                        "messages": [
                            {
                                "role": "system",
                                "content": "You are an AI competitive intelligence analyst.",
                            },
                            {"role": "user", "content": prompt},
                        ],
                        "temperature": 0.3,
                        "max_tokens": 1000,
                    },
                )
                result = response.json()
                return result["choices"][0]["message"]["content"]
        except Exception as e:
            return f"NVIDIA LLM query failed: {str(e)}"

    async def _query_local(self, prompt: str) -> str:
        """Query local LLM."""
        try:
            async with httpx.AsyncClient(timeout=60) as client:
                response = await client.post(
                    f"{self.local_llm_url}/v1/chat/completions",
                    json={
                        "messages": [
                            {
                                "role": "system",
                                "content": "You are an AI competitive intelligence analyst.",
                            },
                            {"role": "user", "content": prompt},
                        ],
                        "temperature": 0.3,
                        "max_tokens": 1000,
                    },
                )
                result = response.json()
                return result["choices"][0]["message"]["content"]
        except Exception as e:
            return f"Local LLM query failed: {str(e)}"

    def _fallback_analysis(self, prompt: str) -> str:
        """Fallback when no LLM is configured - rule-based analysis."""
        prompt_lower = prompt.lower()

        if "sentiment" in prompt:
            return json.dumps({
                "sentiment": "NEUTRAL",
                "problem_category": "unknown",
                "priority": "MEDIUM",
                "actionable_insight": "Enable LLM API for detailed analysis"
            })

        if "competit" in prompt_lower and "insight" in prompt_lower:
            return json.dumps({
                "threat_level": "MEDIUM",
                "key_strengths": ["Data pending - enable LLM API"],
                "key_weaknesses": ["Analysis limited without LLM"],
                "ofijan_opportunity": "Enable LLM integration for detailed insights",
                "recommended_action": "Configure OpenAI or NVIDIA API key",
                "confidence_score": 30,
            })

        return "Analysis requires LLM API configuration. Set OPENAI_API_KEY or NVIDIA_API_KEY."

    def _parse_json_response(self, response: str) -> dict:
        """Parse JSON from LLM response, handling markdown code blocks."""
        if not response:
            return {}

        # Try direct JSON parse
        try:
            return json.loads(response)
        except json.JSONDecodeError:
            pass

        # Try extracting from markdown code block
        json_match = re.search(r'```(?:json)?\s*([\s\S]*?)```', response)
        if json_match:
            try:
                return json.loads(json_match.group(1))
            except json.JSONDecodeError:
                pass

        # Try finding JSON object in text
        json_match = re.search(r'\{[\s\S]*\}', response)
        if json_match:
            try:
                return json.loads(json_match.group(0))
            except json.JSONDecodeError:
                pass

        return {"raw_response": response[:500]}


llm_service = LLMService()
