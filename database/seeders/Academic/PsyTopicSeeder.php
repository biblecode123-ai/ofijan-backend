<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PsyTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 31 (Essence of Psychology)
            ['id' => 5001, 'topic_name' => 'Definition of Psychology and Related Concepts', 'chapter_id' => 31, 'course_id' => 13, 'description' => 'Psychology as science, behavior and mental processes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5002, 'topic_name' => 'Goals of Psychology', 'chapter_id' => 31, 'course_id' => 13, 'description' => 'Description, explanation, prediction and control of behavior.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5003, 'topic_name' => 'Historical Background and Major Perspectives', 'chapter_id' => 31, 'course_id' => 13, 'description' => 'Structuralism, functionalism, behaviorism and major contemporary perspectives.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5004, 'topic_name' => 'Branches of Psychology', 'chapter_id' => 31, 'course_id' => 13, 'description' => 'Clinical, counseling, educational, developmental, I/O and social psychology.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5005, 'topic_name' => 'Research Methods in Psychology', 'chapter_id' => 31, 'course_id' => 13, 'description' => 'Observation, case study, survey, correlational and experimental methods.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 32 (Sensation and Perception)
            ['id' => 5006, 'topic_name' => 'Meanings of Sensation and Perception', 'chapter_id' => 32, 'course_id' => 13, 'description' => 'Sensation, perception and transduction processes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5007, 'topic_name' => 'Sensory Laws', 'chapter_id' => 32, 'course_id' => 13, 'description' => 'Absolute threshold, difference threshold and sensory adaptation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5008, 'topic_name' => 'Perception Process and Selection', 'chapter_id' => 32, 'course_id' => 13, 'description' => 'Attention and selective attention in perceptual processing.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5009, 'topic_name' => 'Organizational Principles of Perception', 'chapter_id' => 32, 'course_id' => 13, 'description' => 'Gestalt principles: proximity, similarity, continuity, closure and pragnanz.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5010, 'topic_name' => 'Depth and Distance Perception', 'chapter_id' => 32, 'course_id' => 13, 'description' => 'Monocular and binocular depth cues.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5011, 'topic_name' => 'Perceptual Illusions and ESP', 'chapter_id' => 32, 'course_id' => 13, 'description' => 'Visual illusions and claims of extra-sensory perception.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 33 (Learning and Conditioning)
            ['id' => 5012, 'topic_name' => 'Definition and Characteristics of Learning', 'chapter_id' => 33, 'course_id' => 13, 'description' => 'Concepts and key characteristics of learning.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5013, 'topic_name' => 'Classical Conditioning', 'chapter_id' => 33, 'course_id' => 13, 'description' => 'UCS, UCR, CS, CR, acquisition, extinction, generalization and discrimination.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5014, 'topic_name' => 'Operant Conditioning', 'chapter_id' => 33, 'course_id' => 13, 'description' => 'Reinforcement, punishment and reinforcement schedules.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5015, 'topic_name' => 'Cognitive Learning Theory', 'chapter_id' => 33, 'course_id' => 13, 'description' => 'Latent learning, insight learning, observational learning and modeling.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 34 (Memory and Forgetting)
            ['id' => 5016, 'topic_name' => 'Meaning and Processes of Memory', 'chapter_id' => 34, 'course_id' => 13, 'description' => 'Encoding, storage and retrieval processes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5017, 'topic_name' => 'Structure of Memory', 'chapter_id' => 34, 'course_id' => 13, 'description' => 'Sensory memory, short-term memory and long-term memory.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5018, 'topic_name' => 'Forgetting: Meaning, Theories and Causes', 'chapter_id' => 34, 'course_id' => 13, 'description' => 'Decay theory, interference, motivated forgetting and retrieval failure.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5019, 'topic_name' => 'Improving Memory', 'chapter_id' => 34, 'course_id' => 13, 'description' => 'Mnemonics, chunking, rehearsal and spaced practice.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 35 (Motivation and Emotion)
            ['id' => 5020, 'topic_name' => 'Concepts and Theories of Motivation', 'chapter_id' => 35, 'course_id' => 13, 'description' => 'Instinct, drive-reduction, arousal, incentive, cognitive theories and Maslow\'s hierarchy.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5021, 'topic_name' => 'Types of Motivation', 'chapter_id' => 35, 'course_id' => 13, 'description' => 'Primary and secondary motivation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5022, 'topic_name' => 'Nature and Theories of Emotion', 'chapter_id' => 35, 'course_id' => 13, 'description' => 'Physiological, behavioral and cognitive components; James-Lange, Cannon-Bard and Schachter-Singer theories.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 36 (Personality)
            ['id' => 5023, 'topic_name' => 'Meaning and Theories of Personality', 'chapter_id' => 36, 'course_id' => 13, 'description' => 'Personality concepts and major theoretical approaches.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5024, 'topic_name' => 'Psychoanalytic Theory', 'chapter_id' => 36, 'course_id' => 13, 'description' => 'Conscious, preconscious and unconscious mind; id, ego, superego; defense mechanisms and psychosexual stages.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5025, 'topic_name' => 'Trait Theories', 'chapter_id' => 36, 'course_id' => 13, 'description' => 'Allport, Cattell and Big Five (OCEAN) personality traits.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5026, 'topic_name' => 'Humanistic Theories', 'chapter_id' => 36, 'course_id' => 13, 'description' => 'Carl Rogers\' self theory and Maslow\'s self-actualization.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 37 (Psychological Disorders and Treatment)
            ['id' => 5027, 'topic_name' => 'Nature and Classification of Abnormal Behavior', 'chapter_id' => 37, 'course_id' => 13, 'description' => 'Deviance, distress, dysfunction, danger and DSM classification.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5028, 'topic_name' => 'Types of Psychological Disorders', 'chapter_id' => 37, 'course_id' => 13, 'description' => 'Anxiety disorders, depression, bipolar disorder, schizophrenia and personality disorders.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5029, 'topic_name' => 'Treatment and Psychotherapy', 'chapter_id' => 37, 'course_id' => 13, 'description' => 'Insight, behavioral, cognitive and biological therapies.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 38 (Stress, Coping and Health)
            ['id' => 5030, 'topic_name' => 'Nature, Sources and Types of Stress', 'chapter_id' => 38, 'course_id' => 13, 'description' => 'Frustration, approach-avoidance conflicts, change and pressure.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5031, 'topic_name' => 'Responses to Stress', 'chapter_id' => 38, 'course_id' => 13, 'description' => 'General adaptation syndrome: alarm, resistance and exhaustion stages.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5032, 'topic_name' => 'Coping Strategies', 'chapter_id' => 38, 'course_id' => 13, 'description' => 'Problem-focused and emotion-focused coping.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 39 (Social Psychology)
            ['id' => 5033, 'topic_name' => 'Social Cognition and Attribution', 'chapter_id' => 39, 'course_id' => 13, 'description' => 'Person perception, attitudes and attribution errors.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5034, 'topic_name' => 'Social Influence', 'chapter_id' => 39, 'course_id' => 13, 'description' => 'Conformity, compliance, obedience; Milgram and Asch experiments.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5035, 'topic_name' => 'Interpersonal Relations', 'chapter_id' => 39, 'course_id' => 13, 'description' => 'Prejudice, stereotypes, discrimination, aggression and altruism.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 40 (Lifespan Development)
            ['id' => 5036, 'topic_name' => 'Nature and Principles of Development', 'chapter_id' => 40, 'course_id' => 13, 'description' => 'Growth, maturation and lifespan development principles.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5037, 'topic_name' => 'Stages of Development', 'chapter_id' => 40, 'course_id' => 13, 'description' => 'Prenatal, infancy, childhood, adolescence and adulthood.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5038, 'topic_name' => 'Dimensions of Development', 'chapter_id' => 40, 'course_id' => 13, 'description' => 'Physical, cognitive (Piaget) and socio-emotional (Erikson) development.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 41 (Applied Psychology)
            ['id' => 5039, 'topic_name' => 'Industrial and Organizational Psychology', 'chapter_id' => 41, 'course_id' => 13, 'description' => 'Workplace ergonomics, employee selection and workplace motivation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5040, 'topic_name' => 'Educational and Forensic Psychology', 'chapter_id' => 41, 'course_id' => 13, 'description' => 'Learning configurations, educational assessment, criminal psychology and profiling.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'topics'.");
    }
}
