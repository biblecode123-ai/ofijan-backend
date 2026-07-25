<?php

namespace App\Services\TutorMarketplace;

use App\Models\TutorProfile;
use App\Models\TutorMarketplace\TutorRequest;
use App\Models\TutorMarketplace\TutorRecommendation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TutorMatchingService
{
    /**
     * Find the best tutors for a given tutor request.
     * Returns an ordered list of recommended tutors with match scores.
     */
    public function findBestMatches(TutorRequest $request, int $limit = 10): array
    {
        $tutors = TutorProfile::where('status', 'active')
            ->with(['user', 'subjects', 'availability'])
            ->get();

        $scoredTutors = [];

        foreach ($tutors as $tutor) {
            $score = $this->calculateMatchScore($request, $tutor);
            if ($score['overall_score'] > 0) {
                $scoredTutors[] = $score;
            }
        }

        // Sort by overall score descending
        usort($scoredTutors, fn($a, $b) => $b['overall_score'] <=> $a['overall_score']);

        return array_slice($scoredTutors, 0, $limit);
    }

    /**
     * Calculate comprehensive match score between a request and a tutor.
     */
    public function calculateMatchScore(TutorRequest $request, TutorProfile $tutor): array
    {
        $weights = [
            'subject_match' => 0.30,
            'grade_match' => 0.15,
            'distance' => 0.20,
            'rating' => 0.10,
            'experience' => 0.10,
            'rate_fit' => 0.15,
        ];

        $subjectScore = $this->calculateSubjectMatchScore($request, $tutor);
        $gradeScore = $this->calculateGradeMatchScore($request, $tutor);
        $distanceScore = $this->calculateDistanceScore($request, $tutor);
        $ratingScore = $this->calculateRatingScore($tutor);
        $experienceScore = $this->calculateExperienceScore($tutor);
        $rateFitScore = $this->calculateRateFitScore($request, $tutor);

        $overallScore = (
            ($subjectScore * $weights['subject_match']) +
            ($gradeScore * $weights['grade_match']) +
            ($distanceScore * $weights['distance']) +
            ($ratingScore * $weights['rating']) +
            ($experienceScore * $weights['experience']) +
            ($rateFitScore * $weights['rate_fit'])
        );

        return [
            'tutor_profile_id' => $tutor->id,
            'tutor' => $tutor,
            'distance_km' => $this->calculateDistance($request, $tutor),
            'subject_match_score' => round($subjectScore, 2),
            'grade_match_score' => round($gradeScore, 2),
            'distance_match_score' => round($distanceScore, 2),
            'rating_score' => round($ratingScore, 2),
            'experience_score' => round($experienceScore, 2),
            'hourly_rate_fit_score' => round($rateFitScore, 2),
            'overall_score' => round($overallScore * 100, 2),
            'hourly_rate' => $tutor->hourly_rate,
            'tutor_rating' => $tutor->average_rating,
            'years_experience' => $tutor->years_experience,
        ];
    }

    /**
     * Calculate subject match score (0-100).
     */
    protected function calculateSubjectMatchScore(TutorRequest $request, TutorProfile $tutor): float
    {
        $requestSubject = strtolower(trim($request->subject));
        $tutorSubjects = $tutor->subjects ?? collect();

        foreach ($tutorSubjects as $subject) {
            if (str_contains(strtolower($subject->subject_name ?? ''), $requestSubject) ||
                str_contains($requestSubject, strtolower($subject->subject_name ?? ''))) {
                return 100;
            }
        }

        return 0;
    }

    /**
     * Calculate grade level match score (0-100).
     */
    protected function calculateGradeMatchScore(TutorRequest $request, TutorProfile $tutor): float
    {
        $requestGrade = $request->grade_level;
        $tutorSubjects = $tutor->subjects ?? collect();
        $requestGradesList = [$requestGrade, $this->normalizeGrade($requestGrade)];

        foreach ($tutorSubjects as $subject) {
            $tutorGrades = is_array($subject->grade_levels) ? $subject->grade_levels : [];
            foreach ($tutorGrades as $tutorGrade) {
                $normalizedTutorGrade = $this->normalizeGrade($tutorGrade);
                if (in_array($normalizedTutorGrade, $requestGradesList)) {
                    return 100;
                }
            }
        }

        return 30; // Partial match if tutor teaches something
    }

    /**
     * Normalize grade representation for comparison.
     */
    protected function normalizeGrade($grade): string
    {
        $grade = trim((string) $grade);

        // Handle "Grade 9" -> "9", "9th" -> "9"
        $grade = preg_replace('/^(Grade|grade|gr|GR)\s*/', '', $grade);
        $grade = preg_replace('/\s*(th|nd|rd|st)$/', '', $grade);

        return trim($grade);
    }

    /**
     * Calculate distance-based score (0-100).
     * Uses GPS coordinates from both request and tutor profile.
     */
    protected function calculateDistanceScore(TutorRequest $request, TutorProfile $tutor): float
    {
        $distance = $this->calculateDistance($request, $tutor);

        if ($distance === null) {
            return 50; // Neutral score when distance unknown
        }

        // Score decreases as distance increases
        // 100% at 0km, 0% at 50km+
        return max(0, 100 - ($distance * 2));
    }

    /**
     * Calculate distance between request location and tutor location.
     */
    protected function calculateDistance(TutorRequest $request, TutorProfile $tutor): ?float
    {
        if (!$request->gps_latitude || !$request->gps_longitude ||
            !$tutor->gps_latitude || !$tutor->gps_longitude) {
            return null;
        }

        $lat1 = deg2rad((float) $request->gps_latitude);
        $lon1 = deg2rad((float) $request->gps_longitude);
        $lat2 = deg2rad((float) $tutor->gps_latitude);
        $lon2 = deg2rad((float) $tutor->gps_longitude);

        // Haversine formula
        $dlat = $lat2 - $lat1;
        $dlon = $lon2 - $lon1;
        $a = sin($dlat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($dlon / 2) ** 2;
        $c = 2 * asin(sqrt($a));

        return round(6371 * $c, 2); // Earth radius in km
    }

    /**
     * Calculate rating score (0-100).
     */
    protected function calculateRatingScore(TutorProfile $tutor): float
    {
        return min(100, ($tutor->average_rating / 5) * 100);
    }

    /**
     * Calculate experience score (0-100).
     */
    protected function calculateExperienceScore(TutorProfile $tutor): float
    {
        // Up to 10+ years = 100%
        return min(100, ($tutor->years_experience ?? 0) * 10);
    }

    /**
     * Calculate hourly rate fit score (0-100).
     */
    protected function calculateRateFitScore(TutorRequest $request, TutorProfile $tutor): float
    {
        $tutorRate = $tutor->hourly_rate;

        if (!$tutorRate) {
            return 50; // Neutral
        }

        if ($request->min_budget_hour && $request->max_budget_hour) {
            if ($tutorRate >= $request->min_budget_hour && $tutorRate <= $request->max_budget_hour) {
                return 100;
            }
            // Tutor rate outside budget range
            $closestEdge = abs($tutorRate - $request->min_budget_hour) < abs($tutorRate - $request->max_budget_hour)
                ? $request->min_budget_hour
                : $request->max_budget_hour;
            $deviation = abs($tutorRate - $closestEdge);
            return max(0, 100 - ($deviation * 10));
        }

        if ($request->max_budget_hour && $tutorRate <= $request->max_budget_hour) {
            return 100;
        }

        return 70; // No budget constraint specified
    }

    /**
     * Save recommendations to the database.
     */
    public function saveRecommendations(TutorRequest $request, array $scoredTutors): void
    {
        // Clear existing recommendations for this request
        TutorRecommendation::where('tutor_request_id', $request->id)->delete();

        foreach ($scoredTutors as $scored) {
            TutorRecommendation::create([
                'tutor_request_id' => $request->id,
                'tutor_profile_id' => $scored['tutor_profile_id'],
                'recommended_by' => null, // System recommendation
                'distance_km' => $scored['distance_km'],
                'subject_match_score' => $scored['subject_match_score'],
                'grade_match_score' => $scored['grade_match_score'],
                'availability_match_score' => $scored['availability_match_score'] ?? 0,
                'rating_score' => $scored['rating_score'],
                'experience_score' => $scored['experience_score'],
                'hourly_rate_fit_score' => $scored['hourly_rate_fit_score'],
                'overall_score' => $scored['overall_score'],
                'hourly_rate' => $scored['hourly_rate'],
                'tutor_rating' => $scored['tutor_rating'],
                'years_experience' => $scored['years_experience'],
            ]);
        }

        // Update request status to matched
        $request->update(['status' => 'matched']);

        Log::info('Tutor recommendations saved', [
            'request_id' => $request->id,
            'tutors_count' => count($scoredTutors),
        ]);
    }

    /**
     * Mark tutors as preferred by the requester.
     */
    public function setPreferredTutors(TutorRequest $request, array $tutorProfileIds): void
    {
        TutorRecommendation::where('tutor_request_id', $request->id)
            ->whereIn('tutor_profile_id', $tutorProfileIds)
            ->update(['is_preferred_by_requester' => true]);

        Log::info('Requester preferred tutors updated', [
            'request_id' => $request->id,
            'preferred_count' => count($tutorProfileIds),
        ]);
    }

    /**
     * Get recommendations for a request.
     */
    public function getRecommendations(TutorRequest $request)
    {
        return TutorRecommendation::where('tutor_request_id', $request->id)
            ->with(['tutorProfile.user', 'tutorProfile.subjects'])
            ->bestMatch()
            ->get();
    }

    /**
     * Get top recommended tutors for a request.
     */
    public function getTopRecommendations(TutorRequest $request, int $limit = 5)
    {
        return TutorRecommendation::where('tutor_request_id', $request->id)
            ->with(['tutorProfile.user', 'tutorProfile.subjects'])
            ->bestMatch()
            ->take($limit)
            ->get();
    }
}
