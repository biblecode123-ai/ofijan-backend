<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PsySubTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // 1.1 Definition of Psychology (topic_id=5001)
            ['id' => 701, 'topic_id' => 5001, 'name' => 'Science', 'description' => 'Psychology as a scientific discipline using systematic methods.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 702, 'topic_id' => 5001, 'name' => 'Behavior', 'description' => 'Observable actions and responses of organisms.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 703, 'topic_id' => 5001, 'name' => 'Mental Processes', 'description' => 'Internal experiences such as thoughts, feelings and memories.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 1.2 Goals of Psychology (topic_id=5002)
            ['id' => 704, 'topic_id' => 5002, 'name' => 'Description', 'description' => 'Observing and describing behavior systematically.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 705, 'topic_id' => 5002, 'name' => 'Explanation', 'description' => 'Understanding causes and reasons for behavior.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 706, 'topic_id' => 5002, 'name' => 'Prediction', 'description' => 'Forecasting future behavior based on patterns.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 707, 'topic_id' => 5002, 'name' => 'Control', 'description' => 'Influencing or modifying behavior.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 1.3 Historical Background and Major Perspectives (topic_id=5003)
            ['id' => 708, 'topic_id' => 5003, 'name' => 'Structuralism', 'description' => 'Early school analyzing basic elements of conscious experience through introspection.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 709, 'topic_id' => 5003, 'name' => 'Functionalism', 'description' => 'School focusing on the adaptive functions of mental processes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 710, 'topic_id' => 5003, 'name' => 'Gestalt Psychology', 'description' => 'School emphasizing that the whole experience is greater than the sum of its parts.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 711, 'topic_id' => 5003, 'name' => 'Psychoanalysis', 'description' => 'Freud\'s approach emphasizing unconscious processes and childhood experiences.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 712, 'topic_id' => 5003, 'name' => 'Behaviorism', 'description' => 'School focusing only on observable behavior, ignoring mental processes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 713, 'topic_id' => 5003, 'name' => 'Psychodynamic Perspective', 'description' => 'Modern approach emphasizing unconscious dynamics and early experiences.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 714, 'topic_id' => 5003, 'name' => 'Behavioral Perspective', 'description' => 'Focus on learned behaviors through environmental conditioning.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 715, 'topic_id' => 5003, 'name' => 'Humanistic Perspective', 'description' => 'Emphasizing free will, self-actualization and human potential.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 716, 'topic_id' => 5003, 'name' => 'Cognitive Perspective', 'description' => 'Focus on mental processes like thinking, memory and problem-solving.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 717, 'topic_id' => 5003, 'name' => 'Biological Perspective', 'description' => 'Explaining behavior through biological and neurological processes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 718, 'topic_id' => 5003, 'name' => 'Socio-Cultural Perspective', 'description' => 'Examining how social and cultural contexts influence behavior.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 1.4 Branches of Psychology (topic_id=5004)
            ['id' => 719, 'topic_id' => 5004, 'name' => 'Clinical Psychology', 'description' => 'Assessment and treatment of psychological disorders.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 720, 'topic_id' => 5004, 'name' => 'Counseling Psychology', 'description' => 'Helping individuals with everyday adjustment problems.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 721, 'topic_id' => 5004, 'name' => 'Educational Psychology', 'description' => 'Study of learning processes and educational interventions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 722, 'topic_id' => 5004, 'name' => 'Developmental Psychology', 'description' => 'Study of changes across the human lifespan.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 723, 'topic_id' => 5004, 'name' => 'Industrial/Organizational Psychology', 'description' => 'Psychology applied to workplace and organizational settings.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 724, 'topic_id' => 5004, 'name' => 'Social Psychology', 'description' => 'Study of how people influence and relate to each other.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 1.5 Research Methods (topic_id=5005)
            ['id' => 725, 'topic_id' => 5005, 'name' => 'Observation', 'description' => 'Systematic watching and recording of behavior in natural or controlled settings.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 726, 'topic_id' => 5005, 'name' => 'Case Study', 'description' => 'In-depth examination of a single individual or small group.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 727, 'topic_id' => 5005, 'name' => 'Survey', 'description' => 'Gathering data through questionnaires or interviews from many people.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 728, 'topic_id' => 5005, 'name' => 'Correlational Method', 'description' => 'Measuring the strength and direction of relationships between variables.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 729, 'topic_id' => 5005, 'name' => 'Experimental Method', 'description' => 'Controlled manipulation of variables to establish cause-effect relationships.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 2.1 Meanings of Sensation and Perception (topic_id=5006)
            ['id' => 730, 'topic_id' => 5006, 'name' => 'Sensation', 'description' => 'Detection of physical stimuli by sensory receptors.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 731, 'topic_id' => 5006, 'name' => 'Perception', 'description' => 'Organization and interpretation of sensory information.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 732, 'topic_id' => 5006, 'name' => 'Transduction', 'description' => 'Conversion of physical stimuli into neural signals.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 2.2 Sensory Laws (topic_id=5007)
            ['id' => 733, 'topic_id' => 5007, 'name' => 'Absolute Threshold', 'description' => 'Minimum stimulus intensity detected 50% of the time.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 734, 'topic_id' => 5007, 'name' => 'Difference Threshold (JND)', 'description' => 'Minimum detectable difference between two stimuli.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 735, 'topic_id' => 5007, 'name' => 'Sensory Adaptation', 'description' => 'Decreased sensitivity to constant stimulation over time.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 2.3 Perception Process and Selection (topic_id=5008)
            ['id' => 736, 'topic_id' => 5008, 'name' => 'Attention', 'description' => 'Focusing of awareness on specific stimuli.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 737, 'topic_id' => 5008, 'name' => 'Selective Attention', 'description' => 'Focusing on one stimulus while filtering out others.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 2.4 Organizational Principles (topic_id=5009)
            ['id' => 738, 'topic_id' => 5009, 'name' => 'Proximity', 'description' => 'Gestalt principle: elements close together are perceived as a group.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 739, 'topic_id' => 5009, 'name' => 'Similarity', 'description' => 'Gestalt principle: similar elements are perceived as belonging together.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 740, 'topic_id' => 5009, 'name' => 'Continuity', 'description' => 'Gestalt principle: smooth continuous lines are preferred over broken ones.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 741, 'topic_id' => 5009, 'name' => 'Closure', 'description' => 'Gestalt principle: tendency to complete incomplete figures.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 742, 'topic_id' => 5009, 'name' => 'Pragnanz', 'description' => 'Gestalt principle: perception organized in simplest possible way; law of good figure.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 2.5 Depth and Distance Perception (topic_id=5010)
            ['id' => 743, 'topic_id' => 5010, 'name' => 'Monocular Cues', 'description' => 'Depth cues requiring only one eye; linear perspective, texture gradient, etc.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 744, 'topic_id' => 5010, 'name' => 'Binocular Cues', 'description' => 'Depth cues requiring both eyes; retinal disparity and convergence.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 2.6 Perceptual Illusions and ESP (topic_id=5011)
            ['id' => 745, 'topic_id' => 5011, 'name' => 'Visual Illusions', 'description' => 'Misperceptions of visual stimuli due to perceptual processes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 746, 'topic_id' => 5011, 'name' => 'Extra-Sensory Perception (ESP)', 'description' => 'Alleged perception without sensory input; telepathy, clairvoyance, precognition.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 3.1 Definition and Characteristics of Learning (topic_id=5012)
            ['id' => 747, 'topic_id' => 5012, 'name' => 'Learning Concepts', 'description' => 'Relatively permanent change in behavior through experience.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 748, 'topic_id' => 5012, 'name' => 'Characteristics of Learning', 'description' => 'Key features: experiential, relatively permanent and behaviorally expressed.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 3.2 Classical Conditioning (topic_id=5013)
            ['id' => 749, 'topic_id' => 5013, 'name' => 'Unconditioned Stimulus (UCS)', 'description' => 'Stimulus naturally eliciting a reflexive response.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 750, 'topic_id' => 5013, 'name' => 'Unconditioned Response (UCR)', 'description' => 'Natural reflexive response to unconditioned stimulus.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 751, 'topic_id' => 5013, 'name' => 'Conditioned Stimulus (CS)', 'description' => 'Previously neutral stimulus that triggers conditioned response after pairing.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 752, 'topic_id' => 5013, 'name' => 'Conditioned Response (CR)', 'description' => 'Learned response to conditioned stimulus.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 753, 'topic_id' => 5013, 'name' => 'Acquisition', 'description' => 'Initial learning phase when CS is paired with UCS.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 754, 'topic_id' => 5013, 'name' => 'Extinction', 'description' => 'Weakening of conditioned response when CS is presented without UCS.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 755, 'topic_id' => 5013, 'name' => 'Spontaneous Recovery', 'description' => 'Reappearance of conditioned response after extinction without further pairing.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 756, 'topic_id' => 5013, 'name' => 'Generalization', 'description' => 'Tendency to respond to stimuli similar to CS.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 757, 'topic_id' => 5013, 'name' => 'Discrimination', 'description' => 'Ability to distinguish between CS and similar stimuli.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 3.3 Operant Conditioning (topic_id=5014)
            ['id' => 758, 'topic_id' => 5014, 'name' => 'Reinforcement', 'description' => 'Consequence that increases the likelihood of a behavior recurring.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 759, 'topic_id' => 5014, 'name' => 'Positive Reinforcement', 'description' => 'Adding a desirable stimulus to increase behavior.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 760, 'topic_id' => 5014, 'name' => 'Negative Reinforcement', 'description' => 'Removing an aversive stimulus to increase behavior.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 761, 'topic_id' => 5014, 'name' => 'Punishment', 'description' => 'Consequence that decreases the likelihood of a behavior recurring.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 762, 'topic_id' => 5014, 'name' => 'Reinforcement Schedules', 'description' => 'Patterns of delivering reinforcement; fixed/variable and ratio/interval.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 3.4 Cognitive Learning Theory (topic_id=5015)
            ['id' => 763, 'topic_id' => 5015, 'name' => 'Latent Learning', 'description' => 'Learning that occurs without reinforcement and is not immediately expressed.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 764, 'topic_id' => 5015, 'name' => 'Insight Learning', 'description' => 'Sudden realization or understanding of a problem\'s solution.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 765, 'topic_id' => 5015, 'name' => 'Observational Learning', 'description' => 'Learning by watching and imitating others\' behavior.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 766, 'topic_id' => 5015, 'name' => 'Modeling', 'description' => 'Process of demonstrating behavior for observational learning.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 4.1 Meaning and Processes of Memory (topic_id=5016)
            ['id' => 767, 'topic_id' => 5016, 'name' => 'Encoding', 'description' => 'Converting information into a form usable in memory.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 768, 'topic_id' => 5016, 'name' => 'Storage', 'description' => 'Retaining encoded information over time.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 769, 'topic_id' => 5016, 'name' => 'Retrieval', 'description' => 'Accessing stored information from memory.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 4.2 Structure of Memory (topic_id=5017)
            ['id' => 770, 'topic_id' => 5017, 'name' => 'Sensory Memory', 'description' => 'Brief storage of sensory information lasting fractions of a second.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 771, 'topic_id' => 5017, 'name' => 'Short-Term Memory (STM)', 'description' => 'Limited capacity memory holding information for seconds to minutes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 772, 'topic_id' => 5017, 'name' => 'Long-Term Memory (LTM)', 'description' => 'Unlimited capacity memory storing information for extended periods.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 4.3 Forgetting (topic_id=5018)
            ['id' => 773, 'topic_id' => 5018, 'name' => 'Decay Theory', 'description' => 'Memory fades over time due to disuse.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 774, 'topic_id' => 5018, 'name' => 'Proactive Interference', 'description' => 'Old memories interfere with recall of new information.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 775, 'topic_id' => 5018, 'name' => 'Retroactive Interference', 'description' => 'New memories interfere with recall of old information.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 776, 'topic_id' => 5018, 'name' => 'Motivated Forgetting', 'description' => 'Conscious or unconscious forgetting of disturbing memories.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 777, 'topic_id' => 5018, 'name' => 'Retrieval Failure', 'description' => 'Inability to access stored information due to insufficient cues.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 4.4 Improving Memory (topic_id=5019)
            ['id' => 778, 'topic_id' => 5019, 'name' => 'Mnemonics', 'description' => 'Memory aids using associations, imagery or organizational strategies.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 779, 'topic_id' => 5019, 'name' => 'Chunking', 'description' => 'Organizing information into meaningful groups to aid memory.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 780, 'topic_id' => 5019, 'name' => 'Rehearsal', 'description' => 'Repeating information to maintain it in memory.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 781, 'topic_id' => 5019, 'name' => 'Spaced Practice', 'description' => 'Distributing study sessions over time to improve retention.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 5.1 Concepts and Theories of Motivation (topic_id=5020)
            ['id' => 782, 'topic_id' => 5020, 'name' => 'Instinct Theory', 'description' => 'Motivation from innate, fixed patterns of behavior.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 783, 'topic_id' => 5020, 'name' => 'Drive-Reduction Theory', 'description' => 'Motivation to reduce internal tension from unmet biological needs.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 784, 'topic_id' => 5020, 'name' => 'Arousal Theory', 'description' => 'Motivation to maintain optimal level of arousal.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 785, 'topic_id' => 5020, 'name' => 'Incentive Theory', 'description' => 'Motivation from external rewards or stimuli.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 786, 'topic_id' => 5020, 'name' => 'Cognitive Theory', 'description' => 'Motivation influenced by thoughts, expectations and goals.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 787, 'topic_id' => 5020, 'name' => 'Maslow\'s Hierarchy of Needs', 'description' => 'Hierarchical model of human needs from physiological to self-actualization.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 5.2 Types of Motivation (topic_id=5021)
            ['id' => 788, 'topic_id' => 5021, 'name' => 'Primary Motivation', 'description' => 'Biological motives essential for survival such as hunger and thirst.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 789, 'topic_id' => 5021, 'name' => 'Secondary Motivation', 'description' => 'Learned motives such as achievement, affiliation and power.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 5.3 Nature and Theories of Emotion (topic_id=5022)
            ['id' => 790, 'topic_id' => 5022, 'name' => 'Physiological Components', 'description' => 'Bodily responses associated with emotions like heart rate and sweating.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 791, 'topic_id' => 5022, 'name' => 'Behavioral Components', 'description' => 'Expressive behaviors and actions associated with emotions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 792, 'topic_id' => 5022, 'name' => 'Cognitive Components', 'description' => 'Subjective experience and appraisal of emotional situations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 793, 'topic_id' => 5022, 'name' => 'James-Lange Theory', 'description' => 'Emotion results from physiological responses to stimuli.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 794, 'topic_id' => 5022, 'name' => 'Cannon-Bard Theory', 'description' => 'Physiological and emotional responses occur simultaneously.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 795, 'topic_id' => 5022, 'name' => 'Schachter-Singer Theory', 'description' => 'Emotion arises from physiological arousal plus cognitive interpretation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 6.1 Meaning and Theories of Personality (topic_id=5023)
            ['id' => 796, 'topic_id' => 5023, 'name' => 'Personality Concepts', 'description' => 'Enduring patterns of thought, feeling and behavior distinguishing individuals.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 6.2 Psychoanalytic Theory (topic_id=5024)
            ['id' => 797, 'topic_id' => 5024, 'name' => 'Conscious Mind', 'description' => 'Aware thoughts and perceptions currently in awareness.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 798, 'topic_id' => 5024, 'name' => 'Preconscious Mind', 'description' => 'Thoughts and memories not currently conscious but retrievable.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 799, 'topic_id' => 5024, 'name' => 'Unconscious Mind', 'description' => 'Hidden thoughts, desires and memories influencing behavior.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 800, 'topic_id' => 5024, 'name' => 'Id', 'description' => 'Primitive, instinctual part of personality operating on pleasure principle.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 801, 'topic_id' => 5024, 'name' => 'Ego', 'description' => 'Rational part of personality mediating between id and reality; reality principle.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 802, 'topic_id' => 5024, 'name' => 'Superego', 'description' => 'Moral conscience and ideal standards internalized from society.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 803, 'topic_id' => 5024, 'name' => 'Defense Mechanisms', 'description' => 'Unconscious strategies to reduce anxiety from conflicts.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 804, 'topic_id' => 5024, 'name' => 'Psychosexual Stages', 'description' => 'Freud\'s developmental stages: oral, anal, phallic, latency and genital.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 6.3 Trait Theories (topic_id=5025)
            ['id' => 805, 'topic_id' => 5025, 'name' => 'Allport Theory', 'description' => 'Trait theory distinguishing cardinal, central and secondary traits.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 806, 'topic_id' => 5025, 'name' => 'Cattell Theory', 'description' => '16 personality factors identified through factor analysis.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 807, 'topic_id' => 5025, 'name' => 'Big Five Personality Traits (OCEAN)', 'description' => 'Openness, Conscientiousness, Extraversion, Agreeableness, Neuroticism.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 6.4 Humanistic Theories (topic_id=5026)
            ['id' => 808, 'topic_id' => 5026, 'name' => 'Carl Rogers\' Self Theory', 'description' => 'Personality shaped by self-concept, unconditional positive regard and congruence.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 809, 'topic_id' => 5026, 'name' => 'Maslow\'s Self-Actualization', 'description' => 'Innate drive to reach one\'s full potential as ultimate human need.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 7.1 Nature and Classification of Abnormal Behavior (topic_id=5027)
            ['id' => 810, 'topic_id' => 5027, 'name' => 'Deviance', 'description' => 'Behavior departing from social or cultural norms.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 811, 'topic_id' => 5027, 'name' => 'Distress', 'description' => 'Personal suffering or emotional pain from behavior or condition.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 812, 'topic_id' => 5027, 'name' => 'Dysfunction', 'description' => 'Impairment in daily functioning due to psychological condition.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 813, 'topic_id' => 5027, 'name' => 'Danger', 'description' => 'Risk of harm to self or others from psychological condition.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 814, 'topic_id' => 5027, 'name' => 'DSM Classification', 'description' => 'Diagnostic and Statistical Manual of Mental Disorders categorization.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 7.2 Types of Psychological Disorders (topic_id=5028)
            ['id' => 815, 'topic_id' => 5028, 'name' => 'Anxiety Disorders', 'description' => 'Excessive fear and worry including phobias, GAD and panic disorder.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 816, 'topic_id' => 5028, 'name' => 'Depression', 'description' => 'Persistent sadness, loss of interest and related symptoms.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 817, 'topic_id' => 5028, 'name' => 'Bipolar Disorder', 'description' => 'Mood swings between manic and depressive episodes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 818, 'topic_id' => 5028, 'name' => 'Schizophrenia', 'description' => 'Severe disorder with hallucinations, delusions and cognitive impairment.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 819, 'topic_id' => 5028, 'name' => 'Personality Disorders', 'description' => 'Enduring maladaptive personality patterns causing impairment.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 7.3 Treatment and Psychotherapy (topic_id=5029)
            ['id' => 820, 'topic_id' => 5029, 'name' => 'Insight Therapy', 'description' => 'Psychotherapy exploring thoughts, feelings and past experiences for understanding.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 821, 'topic_id' => 5029, 'name' => 'Behavioral Therapy', 'description' => 'Therapy using learning principles to modify maladaptive behaviors.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 822, 'topic_id' => 5029, 'name' => 'Cognitive Therapy', 'description' => 'Therapy focusing on changing maladaptive thought patterns.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 823, 'topic_id' => 5029, 'name' => 'Biological Therapy', 'description' => 'Medical treatments including medication and brain stimulation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 8.1 Nature, Sources and Types of Stress (topic_id=5030)
            ['id' => 824, 'topic_id' => 5030, 'name' => 'Frustration', 'description' => 'Stress from blocked goals or unmet needs.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 825, 'topic_id' => 5030, 'name' => 'Approach-Approach Conflict', 'description' => 'Choosing between two desirable alternatives.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 826, 'topic_id' => 5030, 'name' => 'Avoidance-Avoidance Conflict', 'description' => 'Choosing between two undesirable alternatives.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 827, 'topic_id' => 5030, 'name' => 'Approach-Avoidance Conflict', 'description' => 'Single option with both attractive and negative aspects.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 828, 'topic_id' => 5030, 'name' => 'Change', 'description' => 'Stress from significant life transitions and adjustments.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 829, 'topic_id' => 5030, 'name' => 'Pressure', 'description' => 'Stress from expectations and demands to perform.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 8.2 Responses to Stress (topic_id=5031)
            ['id' => 830, 'topic_id' => 5031, 'name' => 'Alarm Stage', 'description' => 'Initial fight-or-flight response to stressor.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 831, 'topic_id' => 5031, 'name' => 'Resistance Stage', 'description' => 'Adaptation and coping with ongoing stressor.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 832, 'topic_id' => 5031, 'name' => 'Exhaustion Stage', 'description' => 'Depletion of resources from prolonged stress leading to burnout.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 8.3 Coping Strategies (topic_id=5032)
            ['id' => 833, 'topic_id' => 5032, 'name' => 'Problem-Focused Coping', 'description' => 'Directly addressing the stressor to reduce or eliminate it.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 834, 'topic_id' => 5032, 'name' => 'Emotion-Focused Coping', 'description' => 'Managing emotional distress rather than changing the stressor.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 9.1 Social Cognition and Attribution (topic_id=5033)
            ['id' => 835, 'topic_id' => 5033, 'name' => 'Person Perception', 'description' => 'Process of forming impressions and judgments about others.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 836, 'topic_id' => 5033, 'name' => 'Attitudes', 'description' => 'Evaluative judgments toward people, objects or ideas.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 837, 'topic_id' => 5033, 'name' => 'Attribution Errors', 'description' => 'Biases in explaining causes of behavior; fundamental attribution error, self-serving bias.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 9.2 Social Influence (topic_id=5034)
            ['id' => 838, 'topic_id' => 5034, 'name' => 'Conformity', 'description' => 'Adjusting behavior to match group norms or standards.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 839, 'topic_id' => 5034, 'name' => 'Compliance', 'description' => 'Agreeing to direct requests from others.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 840, 'topic_id' => 5034, 'name' => 'Obedience', 'description' => 'Following orders from authority figures.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 841, 'topic_id' => 5034, 'name' => 'Milgram Experiment', 'description' => 'Study on obedience showing willingness to administer shocks under authority.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 842, 'topic_id' => 5034, 'name' => 'Asch Experiment', 'description' => 'Study on conformity using line judgment tasks.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 9.3 Interpersonal Relations (topic_id=5035)
            ['id' => 843, 'topic_id' => 5035, 'name' => 'Prejudice', 'description' => 'Negative attitudes toward members of a group.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 844, 'topic_id' => 5035, 'name' => 'Stereotypes', 'description' => 'Oversimplified beliefs about members of a group.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 845, 'topic_id' => 5035, 'name' => 'Discrimination', 'description' => 'Unfair behavior toward members of a group.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 846, 'topic_id' => 5035, 'name' => 'Aggression', 'description' => 'Behavior intended to harm others.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 847, 'topic_id' => 5035, 'name' => 'Altruism', 'description' => 'Unselfish helping behavior without expectation of reward.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 10.1 Nature and Principles of Development (topic_id=5036)
            ['id' => 848, 'topic_id' => 5036, 'name' => 'Growth', 'description' => 'Physical increase in size and body changes over time.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 849, 'topic_id' => 5036, 'name' => 'Maturation', 'description' => 'Biologically programmed developmental changes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 850, 'topic_id' => 5036, 'name' => 'Lifespan Development', 'description' => 'Continuous development from conception through old age.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 10.2 Stages of Development (topic_id=5037)
            ['id' => 851, 'topic_id' => 5037, 'name' => 'Prenatal Development', 'description' => 'Development from conception to birth.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 852, 'topic_id' => 5037, 'name' => 'Infancy', 'description' => 'Stage from birth to about 18-24 months.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 853, 'topic_id' => 5037, 'name' => 'Childhood', 'description' => 'Stage from toddler years through adolescence onset.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 854, 'topic_id' => 5037, 'name' => 'Adolescence', 'description' => 'Transitional stage from childhood to adulthood.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 855, 'topic_id' => 5037, 'name' => 'Adulthood', 'description' => 'Stage from late teens/early twenties onward.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 10.3 Dimensions of Development (topic_id=5038)
            ['id' => 856, 'topic_id' => 5038, 'name' => 'Physical Development', 'description' => 'Changes in body structure, motor skills and biological systems.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 857, 'topic_id' => 5038, 'name' => 'Cognitive Development (Piaget)', 'description' => 'Piaget\'s stages: sensorimotor, preoperational, concrete operational and formal operational.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 858, 'topic_id' => 5038, 'name' => 'Socio-Emotional Development (Erikson)', 'description' => 'Erikson\'s psychosocial stages across the lifespan.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 11.1 Industrial and Organizational Psychology (topic_id=5039)
            ['id' => 859, 'topic_id' => 5039, 'name' => 'Workplace Ergonomics', 'description' => 'Designing work environments for efficiency and well-being.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 860, 'topic_id' => 5039, 'name' => 'Employee Selection', 'description' => 'Psychological methods for hiring and placement.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 861, 'topic_id' => 5039, 'name' => 'Workplace Motivation', 'description' => 'Applying motivation theories to enhance job performance.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 11.2 Educational and Forensic Psychology (topic_id=5040)
            ['id' => 862, 'topic_id' => 5040, 'name' => 'Learning Configurations', 'description' => 'Educational arrangements and strategies for effective learning.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 863, 'topic_id' => 5040, 'name' => 'Educational Assessment', 'description' => 'Psychological testing and evaluation in educational settings.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 864, 'topic_id' => 5040, 'name' => 'Criminal Psychology', 'description' => 'Psychological aspects of criminal behavior and justice.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 865, 'topic_id' => 5040, 'name' => 'Psychological Profiling', 'description' => 'Inferring characteristics of offenders from crime scene evidence.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('sub_topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'sub_topics'.");
    }
}
