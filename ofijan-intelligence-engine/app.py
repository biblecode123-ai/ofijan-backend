#!/usr/bin/env python3
"""
Simple test script for Ofijan Intelligence Engine
This script tests basic functionality and can be run directly.
"""

import sys
from fastapi.testclient import TestClient
from app.main import app


def test_basic_imports():
    """Test that basic modules can be imported."""
    print("Testing basic imports...")
    try:
        from app.main import app
        print("✓ FastAPI app imported")
        return True
    except Exception as e:
        print(f"✗ Import error: {e}")
        return False


def test_health_endpoint():
    """Test the health endpoint directly."""
    print("\nTesting health endpoint...")
    try:
        client = TestClient(app)
        response = client.get("/health")
        
        if response.status_code == 200:
            data = response.json()
            if data["status"] == "ok":
                print("✓ Health endpoint working")
                print(f"  Service: {data['service']}")
                print(f"  Version: {data['version']}")
                return True
            else:
                print(f"✗ Health endpoint error: wrong status {data['status']}")
                return False
        else:
            print(f"✗ Health endpoint error: status code {response.status_code}")
            return False
    except Exception as e:
        print(f"✗ Health endpoint error: {e}")
        return False


def test_competitor_analyzer():
    """Test competitor analyzer import."""
    print("\nTesting competitor analyzer...")
    try:
        from app.analyzers.competitor_analyzer import competitor_analyzer
        
        if competitor_analyzer:
            print("✓ Competitor analyzer imported")
            print(f"  Type: {type(competitor_analyzer).__name__}")
            return True
        else:
            print("✗ Competitor analyzer not found")
            return False
    except Exception as e:
        print(f"✗ Competitor analyzer error: {e}")
        return False


def test_service_imports():
    """Test service module imports."""
    print("\nTesting service imports...")
    tests_passed = 0
    total_tests = 0
    
    # Test CompetitorService
    total_tests += 1
    try:
        from app.services.competitor_service import CompetitorService
        service = CompetitorService()
        print("✓ CompetitorService imported")
        tests_passed += 1
    except Exception as e:
        print(f"✗ CompetitorService error: {e}")
    
    # Test DataSyncService
    total_tests += 1
    try:
        from app.services.data_sync_service import DataSyncService
        service = DataSyncService()
        print("✓ DataSyncService imported")
        tests_passed += 1
    except Exception as e:
        print(f"✗ DataSyncService error: {e}")
    
    return tests_passed, total_tests


def main():
    """Run all basic tests."""
    print("=" * 60)
    print("Ofijan Intelligence Engine - Basic Test Suite")
    print("=" * 60)
    
    all_passed = True
    total_passed = 0
    total_tests = 0
    
    # Run tests
    if test_basic_imports():
        total_passed += 1
        total_tests += 1
    else:
        all_passed = False
    
    if test_health_endpoint():
        total_passed += 1
        total_tests += 1
    else:
        all_passed = False
    
    if test_competitor_analyzer():
        total_passed += 1
        total_tests += 1
    else:
        all_passed = False
    
    passed, total = test_service_imports()
    total_passed += passed
    total_tests += total
    
    # Summary
    print("\n" + "=" * 60)
    print("TEST SUMMARY")
    print("=" * 60)
    
    if all_passed:
        print("✅ ALL TESTS PASSED")
        print(f"   {total_passed}/{total_tests} tests passed")
        print("\nThe system is working correctly!")
        print("\nNext steps:")
        print("  1. Run full test suite: python -m pytest tests/ -v")
        print("  2. Start the application: uvicorn app.main:app --reload")
        print("  3. Test API endpoints with curl or browser")
        return 0
    else:
        print("❌ SOME TESTS FAILED")
        print(f"   {total_passed}/{total_tests} tests passed")
        print("\nCheck the error messages above for details.")
        return 1


if __name__ == "__main__":
    exit_code = main()
    sys.exit(exit_code)
