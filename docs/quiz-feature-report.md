# Quiz Engine & Gamification Feature Report

## Overview
The Quiz Engine is a dedicated, time-bound quiz system designed to be independent of legacy study quizzes and exam attempts. It supports a full quiz lifecycle, league tiers, and dynamic leaderboards based on student performance.

## Architecture

### API Structure
The system distinguishes between admin and student-facing endpoints under the `/quiz-engine/` route prefix (v1 API).

*   **Public**: List available quizzes.
*   **Admin (`/quiz-engine/admin`)**: Full CRUD lifecycle for quizzes and league tiers.
*   **Student (`/quiz-engine/quizzes/`, `/quiz-engine/attempts/`, `/quiz-engine/leagues/`)**: Start/resume quizzes, submit answers, check results, manage league memberships, and view leaderboards.

### Key Controllers
*   **`QuizEngineController`**: Manages the quiz lifecycle (start, answer, submit, result) and student stats/history.
*   **`GamificationController`**: Handles league tier lookups, memberships (join/leave), and leaderboard reading.
*   **`AdminQuizController` / `AdminLeagueController`**: Handles admin lifecycle management for quizzes and leagues.

### Models
*   **`Quiz` / `Attempt` / `Answer`**: Core quiz execution entities.
*   **`League` / `LeagueMembership`**: Manages league definitions and student participation.
*   **`LeagueLeaderboard`**: Pre-calculated leaderboard data.
*   **`XpAward` / `Streak`**: Tracks student progression and engagement.

## Data Flow

### Quiz Workflow
1.  **Start**: Student initiates a quiz, creating an `Attempt` record.
2.  **Answer**: `Answer` records are created for each option selection. The `answer` endpoint is rate-limited to prevent hammering.
3.  **Submit**: Quiz is marked as submitted.
4.  **Result/XP**: Upon submission, XP is awarded (`XpAward`), potentially influencing league progression.

### League & Leaderboard Flow
1.  **Membership**: Students join/leave leagues via `GamificationController`.
2.  **Participation**: XP earned from quizzes is attributed to the student's active leagues.
3.  **Leaderboard Calculation**:
    *   Leaderboards are **pre-calculated** and stored in the `league_leaderboards` table.
    *   An automated command (not explicitly explored, but mentioned in controllers) rebuilds these tables.
    *   `GamificationController` reads directly from the `league_leaderboards` table to provide fast, ranked data for daily/weekly/monthly/all-time periods.
    *   **Speed Leaderboard**: A dynamic calculation based on response times for *correct* answers, derived from `Answer` and `Attempt` data within a time window.
