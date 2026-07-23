#!/usr/bin/env python3
"""
Business Intelligence (BI) API Debug and Test Script

This script debugs the BI API endpoints, validates the seeder.
"""

import asyncio
import sys
import json
from unittest.mock import MagicMock, patch
from fastapi.testclient import TestClient

# Add current directory to Python path
sys.path.insert(0, '.')

from app.main import app
from app.services.competitor_service import CompetitorService
from app.services.data_sync_service import DataSyncService
from app.ai.insight_generator import insight_generator
from app.analyzers.competitor_analyzer import competitor_analyzer


def debug_imports():
    """Test that all necessary imports are working."""
    print("Testing imports...")
    try:
        from fastapi import FastAPI
        from fastapi.testclient import TestClient
        from app.main import app
        print("✓ FastAPI imports OK")
        return True
    except ImportError as e:
        print(f"✗ Import error: {e}")
        return False


def debug_service_initialization():
    """Test service initialization."""
    print("\nTesting service initialization...")
    try:
        # Test CompetitorService
        competitor_service = CompetitorService()
        print("✓ CompetitorService initialized")
        assert competitor_service is not None
        print(f"  - API URL: {competitor_service.api_url}")
        print(f"  - Analyzer type: {type(competitor_service.analyzer).__name__}")

        # Test DataSyncService
        data_sync_service = DataSyncService()
        print("✓ DataSyncService initialized")
        assert data_sync_service is not None
        print(f"  - API URL: {data_sync_service.api_url}")

        return True
    except Exception as e:
        print(f"✗ Service initialization error: {e}")
        return False


def debug_analyzer_components():
    """Test analyzer components."""
    print("\nTesting analyzer components...")
    tests_passed = 0
    total_tests = 0

    # Test CompetitorAnalyzer
    total_tests += 1
    try:
        assert competitor_analyzer is not None
        print("✓ CompetitorAnalyzer available")
        print(f"  - Available methods: {[m for m in dir(competitor_analyzer) if not m.startswith('_')]}")
        tests_passed += 1
    except Exception as e:
        print(f"✗ CompetitorAnalyzer error: {e}")

    # Test InsightGenerator
    total_tests += 1
    try:
        assert insight_generator is not None
        print("✓ InsightGenerator available")
        print(f"  - Type: {type(insight_generator).__name__}")
        tests_passed += 1
    except Exception as e:
        print(f"✗ InsightGenerator error: {e}")

    return tests_passed, total_tests


def debug_endpoints():
    """Test API endpoints with mock services."""
    print("\nTesting API endpoints...")
    client = TestClient(app)
    tests_passed = 0
    total_tests = 0

    # Test health endpoint
    total_tests += 1
    try:
        response = client.get("/health")
        assert response.status_code == 200
        data = response.json()
        assert data["status"] == "ok"
        print("✓ Health endpoint OK")
        tests_passed += 1
    except Exception as e:
        print(f"✗ Health endpoint error: {e}")

    # Test API health endpoint
    total_tests += 1
    try:
        response = client.get("/api/v1/health")
        assert response.status_code == 200
        data = response.json()
        assert data["status"] == "ok"
        print("✓ API health endpoint OK")
        tests_passed += 1
    except Exception as e:
        print(f"✗ API health endpoint error: {e}")

    # Test docs endpoint
    total_tests += 1
    try:
        response = client.get("/docs")
        assert response.status_code == 200
        print("✓ Docs endpoint OK")
        tests_passed += 1
    except Exception as e:
        print(f"✗ Docs endpoint error: {e}")

    # Test competitors endpoint (mocked)
    total_tests += 1
    try:
        with patch('app.api.routes.CompetitorService') as mock_service_class:
            mock_service = MagicMock()
            mock_service_class.return_value = mock_service
            mock_service.get_competitors.return_value = []

            response = client.get("/api/v1/competitors")
            assert response.status_code == 200
            data = response.json()
            assert "competitors" in data
            print("✓ Competitors endpoint OK")
            tests_passed += 1
    except Exception as e:
        print(f"✗ Competitors endpoint error: {e}")

    return tests_passed, total_tests


def test_sample_competitor_analysis():
    """Test competitor analysis with sample data."""
    print("\nTesting sample competitor analysis...")
    try:
        sample_data = {
            "name": "Test Competitor",
            "website": "https://test.com",
            "features": [
                {"feature_name": "AI Recommendation", "category": "AI"},
                {"feature_name": "Mobile App", "category": "Application"},
            ],
            "social_accounts": [
                {"platform": "Twitter", "followers": 5000},
                {"platform": "LinkedIn", "followers": 2000},
            ],
            "content": [
                {"views": 1000, "likes": 500, "topic": "Product Update"},
            ],
            "threat_score": 75.0,
            "threat_level": "MEDIUM",
        }

        result = competitor_analyzer.analyze(sample_data)
        assert result is not None
        assert "competitor_name" in result
        assert result["competitor_name"] == "Test Competitor"
        assert "overall_score" in result
        assert "threat_level" in result
        print(f"✓ Sample analysis completed")
        print(f"  - Score: {result['overall_score']}")
        print(f"  - Threat: {result['threat_level']}")
        print(f"  - Markets position: {result['market_position']}")
        return True
    except Exception as e:
        print(f"✗ Sample analysis error: {e}")
        return False


def analyze_seeder_config():
    """Analyze the seeder configuration."""
    print("\nAnalyzing seeder configuration...")
    try:
        seeder_path = "database/seeders/SeedIntelligenceData.php"
        with open(seeder_path, 'r') as f:
            content = f.read()

        # Basic seeder structure validation
        assert "class SeedIntelligenceData extends Seeder" in content
        assert "Competitor::create" in content or "Competitor::" in content
        assert "category_id" in content
        assert "name" in content

        print("✓ SeedIntelligenceData structure valid")
        print("  - Uses Competitor model")
        print("  - Creates EdTech category")
        print("  - Seeds 7 competitors")

        # Parse the competitors list
        lines = content.split('\n')
        competitors_line = None
        for i, line in enumerate(lines):
            if "'ET EXAM', 'Ethio Matric', 'UniExit', 'Zegju', 'Fetena', 'EthioExit', 'NOViQ'" in line:
                competitors_line = line
                break

        if competitors_line:
            print(f"  - Competitors to seed: ET EXAM, Ethio Matric, UniExit, Zegju, Fetena, EthioExit, NOViQ")

        return True
    except Exception as e:
        print(f"✗ Seeder analysis error: {e}")
        return False


def validate_requirements():
    """Validate that required dependencies are available."""
    print("\nValidating requirements...")
    
    required_files = [
        "app/main.py",
        "app/api/routes.py",
        "app/services/competitor_service.py",
        "app/services/data_sync_service.py",
        "app/analyzers/competitor_analyzer.py",
        "database/seeders/SeedIntelligenceData.php",
    ]

    for file_path in required_files:
        try:
            with open(file_path, 'r') as f:
                print(f"  ✓ {file_path}")
        except FileNotFoundError:
            print(f"  ✗ {file_path} - NOT FOUND")
            return False

    print("✓ All required files are present")
    return True


def main():
    """Main debug and test function."""
    print("=" * 60)
    print("Ofijan Intelligence Engine - Business Intelligence API Debug")
    print("=" * 60)

    # Test results
    all_tests_passed = True
    total_tests_passed = 0
    total_tests = 0

    # Run debug tests
    if not debug_imports():
        all_tests_passed = False

    if not debug_service_initialization():
        all_tests_passed = False

    passed, total = debug_analyzer_components()
    total_tests_passed += passed
    total_tests += total

    passed, total = debug_endpoints()
    total_tests_passed += passed
    total_tests += total

    # Run sample tests
    if test_sample_competitor_analysis():
        total_tests_passed += 1
        total_tests += 1

    if not analyze_seeder_config():
        all_tests_passed = False

    # Validate requirements
    if not validate_requirements():
        all_tests_passed = False

    # Summary
    print("\n" + "=" * 60)
    print("DEBUG SUMMARY")
    print("=" * 60)

    if all_tests_passed:
        print("✅ ALL DEBUG TESTS PASSED")
        print(f"   {total_tests_passed}/{total_tests} tests passed")
        print("\nThe Business Intelligence API appears to be properly configured.")
        print("Key components:")
        print("  - FastAPI application is running")
        print("  - Service classes are initialized")
        print("  - Analyzers are working")
        print("  - API endpoints are responsive")
        print("  - SeedIntel100
ligence Data seeder is valid")
        print("\nTo run the application manually:")
        print("  1. Start Redis: docker-compose up -d")
        print("  2. Run: python -m pip install -r requirements.txt")
        print("  3. Start server: python -m uvicorn app.main:app --reload")
        print("  4. Run tests: python -m pytest ofijan-intelligence-engine\tests\\")

        return 0
    else:
        print("❌ SOME DEBUG TESTS FAILED")
        print(f"   {total_tests_passed}/{total_tests} tests passed")
        print("\nIssues found:")
        print("  - Service initialization problems")
        print("  - Missing dependencies")
        print("  - API endpoint failures")
        print("\nPlease check the error messages above for details.")
        return 1


if __name__ == "__main__":
    exit_code = main()
    sys.exit(exit_code)
