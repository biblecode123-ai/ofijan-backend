#!/bin/bash
# Backend Verification Script for Ofijan API
# This script verifies that the backend server is running and all critical endpoints are accessible

set -e

# Default values
BASE_URL="${BASE_URL:-http://localhost:8000}"
TIMEOUT="${TIMEOUT:-30}"
FAILED_TESTS=0
PASSED_TESTS=0

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
CYAN='\033[0;36m'
NC='\033[0m' # No Color

log_status() {
    local message="$1"
    local status="$2"
    local timestamp=$(date '+%Y-%m-%d %H:%M:%S')
    
    case "$status" in
        "PASS")
            echo -e "[${timestamp}] [${GREEN}PASS${NC}] $message"
            ((PASSED_TESTS++))
            ;;
        "FAIL")
            echo -e "[${timestamp}] [${RED}FAIL${NC}] $message"
            ((FAILED_TESTS++))
            ;;
        "INFO")
            echo -e "[${timestamp}] [${CYAN}INFO${NC}] $message"
            ;;
        "WARN")
            echo -e "[${timestamp}] [${YELLOW}WARN${NC}] $message"
            ;;
    esac
}

test_endpoint() {
    local endpoint="$1"
    local method="${2:-GET}"
    local expected_status="${3:-200}"
    local url="${BASE_URL}/api${endpoint}"
    
    local start_time=$(date +%s%N)
    local http_code
    local response
    
    response=$(curl -s -o /dev/null -w "%{http_code}" --max-time "$TIMEOUT" -X "$method" "$url" 2>/dev/null || echo "000")
    local end_time=$(date +%s%N)
    local duration=$(( (end_time - start_time) / 1000000 ))
    
    if [ "$response" == "$expected_status" ]; then
        log_status "Endpoint $endpoint responded with $response in ${duration}ms" "PASS"
        return 0
    else
        log_status "Endpoint $endpoint returned status $response, expected $expected_status (took ${duration}ms)" "FAIL"
        return 1
    fi
}

test_health_endpoint() {
    log_status "Testing health endpoint..." "INFO"
    
    local url="${BASE_URL}/api/health"
    local start_time=$(date +%s%N)
    local response
    
    response=$(curl -s --max-time 5 "$url" 2>/dev/null)
    local http_code=$(curl -s -o /dev/null -w "%{http_code}" --max-time 5 "$url" 2>/dev/null || echo "000")
    local end_time=$(date +%s%N)
    local duration=$(( (end_time - start_time) / 1000000 ))
    
    if [ "$http_code" == "200" ]; then
        log_status "Health check passed: API is running (response time: ${duration}ms)" "PASS"
        
        # Check if database is connected
        if echo "$response" | grep -q '"connected":true'; then
            log_status "Database connection: Connected" "PASS"
        elif echo "$response" | grep -q '"connected":false'; then
            log_status "Database connection: Disconnected" "FAIL"
        fi
        return 0
    else
        log_status "Health check failed with status $http_code" "FAIL"
        return 1
    fi
}

# Main verification routine
echo ""
log_status "Starting backend verification..." "INFO"
log_status "Base URL: $BASE_URL" "INFO"
log_status "Timeout: $TIMEOUT seconds" "INFO"
echo ""

# Test 1: Health Check
if ! test_health_endpoint; then
    log_status "CRITICAL: Health check failed. Server may not be running." "FAIL"
    exit 1
fi

echo ""

# Test 2: Public Endpoints
log_status "Testing public endpoints..." "INFO"

test_endpoint "/exam-categories" "GET" 200 || true
test_endpoint "/exams" "GET" 200 || true
test_endpoint "/topics" "GET" 200 || true

echo ""

# Test 3: Protected Endpoints (expecting 401)
log_status "Testing protected endpoints (expecting 401 for unauthenticated)..." "INFO"

test_endpoint "/admin/dashboard" "GET" 401 || true
test_endpoint "/admin/stats" "GET" 401 || true
test_endpoint "/users" "GET" 401 || true

echo ""

# Summary
echo "======================================"
log_status "Verification Summary" "INFO"
echo "======================================"
log_status "Passed: $PASSED_TESTS" "INFO"
log_status "Failed: $FAILED_TESTS" "INFO"
echo ""

if [ $FAILED_TESTS -eq 0 ]; then
    log_status "All backend checks passed!" "PASS"
    exit 0
else
    log_status "Some backend checks failed. Please review the errors above." "FAIL"
    exit 1
fi
