# Quiz Feature Technical Report

## 1. Overview
The system features a dual approach to quizzes/exams:
- **Exam System:** Structured exams for formal assessment.
- **StudyQuiz System:** Adaptive, learning-focused quizzes for study sessions.

## 2. Data Models
- `Exam`: Defines the exam structure (title, description, category, etc.).
- `ExamAttempt`: Tracks a user's attempt at an exam, including status and score.
- `ExamQuestion`: Questions associated with an exam.
- `StudyQuiz`: Tracks a student's study quiz session, including score and size.
- `StudyQuizAnswer`: Individual answers within a `StudyQuiz`.

## 3. Interaction & Data Flow
The interaction is primarily facilitated through the `TelegramService` for user-facing actions, with `ExamSubmissionService` handling the logic for grading and completion.

### Workflow (Exam Example):
1. **List Exams:** User requests exams; `TelegramService::sendExamList` fetches active exams.
2. **Select & Start:** User selects an exam; `TelegramService::startExam` creates an `ExamAttempt`.
3. **Submission:** User submits; `TelegramService::submitExam` invokes `ExamSubmissionService` to process results and update the `ExamAttempt` status.

### Analytics & Mastery:
- `DashboardService` aggregates data on attempts and completions.
- `MasteryEngineService` calculates student proficiency based on `StudyQuiz` performance.

## 4. League & Leaderboard System
The system includes a dedicated `QuizEngine` for gamification:

- **Models:**
    - `League`: Defines league tiers (e.g., Bronze, Silver, Gold).
    - `LeagueMembership`: Tracks user participation in leagues.
    - `LeagueLeaderboard`: Stores performance snapshots per league, user, and time period (Daily, Weekly, Monthly, All-time).
- **Controllers:**
    - `GamificationController`: API for users to view leagues, join/leave, and check rankings.
    - `AdminLeagueController`: API for managing leagues.
- **Data Flow:**
    - `RebuildQuizEngineLeaderboards`: A scheduled command processes memberships and quiz data to update `LeagueLeaderboard` records periodically.
    - API endpoints in `GamificationController` provide real-time ranking data from the snapshots.

## 5. Summary
The quiz feature is a robust system leveraging both structured exams and flexible study quizzes. It is tightly integrated with Telegram for user interaction and utilizes scheduled jobs for leaderboard management to maintain system performance.
