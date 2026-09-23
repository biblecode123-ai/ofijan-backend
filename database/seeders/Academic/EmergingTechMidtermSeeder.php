<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmergingTechMidtermSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            $this->command->info('Seeding Emerging Technology Midterm questions...');

            $category = ExamCategory::firstOrCreate(
                ['slug' => 'freshman-exam'],
                [
                    'name' => 'Freshman Exam',
                    'description' => 'Freshman Course Examinations',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $topic = Topic::firstOrCreate(
                ['topic_name' => 'Emerging Technology'],
                ['created_at' => now(), 'updated_at' => now()]
            );

            $exam = Exam::where('exam_title', 'Emerging Technology Midterm Examination')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => 'Emerging Technology Midterm Examination',
                    'category_id' => $category->id,
                    'course_id' => 25,
                    'total_time' => 120,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $questions = $this->getQuestions();
            $order = 0;

            DB::beginTransaction();
            try {
                foreach ($questions as $qData) {
                    $order++;
                    $question = Question::create([
                        'topic_id' => $topic->id,
                        'question_text' => $qData['question_text'],
                        'question_type' => $qData['type'],
                        'points' => $qData['points'] ?? 5,
                        'answer' => $qData['answer'] ?? null,
                        'order_number' => $order,
                        'created_by' => 1,
                        'approved' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::table('exam_questions')->insert([
                        'exam_id' => $exam->id,
                        'question_id' => $question->id,
                        'order_number' => $order,
                        'points' => 1,
                    ]);
                }

                DB::commit();
                $this->command->info("Emerging Technology Midterm seeded successfully with {$order} essay questions!");
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            $this->command->error('Error seeding Emerging Technology Midterm: ' . $e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function getQuestions(): array
    {
        return [
            // ===== CHAPTER ONE: INTRODUCTION TO EMERGING TECHNOLOGIES =====
            [
                'type' => 'essay',
                'question_text' => 'Where did the Industrial Revolution start and why did it begin there?',
                'answer' => 'The Industrial Revolution started in England (Great Britain) during the late 1700s. It began there due to several overlapping historical advantages: an increase in food production resulting from the Agricultural Revolution which served as a crucial precursor and catalyst; a series of innovations that made labor more efficient and productive; and a rich abundance of necessary natural energy sources, specifically coal, to power new factory machines.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'What does "emerging" mean, what are emerging technologies, and how are they found?',
                'answer' => '"Emerging" implies a process of gradual evolution, unfolding, or continuing development out of an existing state. "Emerging technologies" refers to completely new technological advancements or the ongoing disruptive development of existing technologies that are currently developing or expected to become mainstream within the next 5 to 10 years, carrying the potential to generate massive socioeconomic impacts. They emerge through continuous scientific exploration, R&D cycles, digital convergence (like data intersecting with machine learning), and the evolution of existing tools into smarter, autonomous systems.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'What makes "emerging technologies" happen and what impact will they have on Individuals, Society, and Environment?',
                'answer' => 'They are driven by technological evolution—the radical transformation of society powered by compounding innovations such as data proliferation, high-speed networks, and scalable computing power. Impact on Individuals: changes the way individuals work, live, and communicate; moves labor from manual methods to automated systems; introduces pervasive personal assistants. Impact on Society: forces massive cultural and structural shifts, creating a "sharing economy" and transitioning traditional production into interconnected digital record-keeping systems. Impact on Environment: accelerates resource extraction and industrial pollution, while modern emerging tech enables smarter tracking to mitigate ecological damage.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Discuss the economic and ideological causes of the American, the French, and the Chinese Revolutions, and the larger historical contexts in which these events took place.',
                'answer' => 'Revolutions occur when systemic inefficiencies or new capabilities reach a tipping point, fundamentally rearranging the existing order. The American Revolution was driven by colonial opposition to British taxation and desire for self-governance. The French Revolution was fueled by economic inequality, absolute monarchy, and Enlightenment ideals of liberty and equality. The Chinese Revolution arose from social unrest, foreign imperialism, and the failure of the Qing dynasty to modernize. In the context of technology, the shift is from centralized analog governance to distributed, data-driven, autonomous architectures.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Discuss and compare the course of the American, the French, and the Chinese revolutions and analyze the reasons for and significance of the different outcomes of these three revolutions.',
                'answer' => 'The American Revolution resulted in a stable constitutional republic due to its organized colonial leadership and limited, defined objectives. The French Revolution descended into radicalism, the Reign of Terror, and eventually Napoleonic dictatorship due to deep social divisions and economic crises. The Chinese Revolution led to the establishment of a communist state under Mao Zedong, fundamentally restructuring Chinese society. Each outcome reflects the specific historical conditions, class structures, and ideological frameworks of their respective contexts.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Discuss the successes and the shortcomings of the conservative reaction to the French Revolution as seen in the actions of the Congress of Vienna and the Holy Alliance.',
                'answer' => 'The Congress of Vienna (1814-1815) successfully restored the balance of power in Europe and prevented major continental wars for nearly a century. It established a framework for diplomacy through the Concert of Europe. However, its shortcomings included suppressing nationalist and liberal movements, restoring absolute monarchies without addressing underlying social grievances, and ignoring the democratic aspirations that the French Revolution had inspired across Europe.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'How do recent approaches to "embodied interaction" differ from earlier accounts of the role of cognition in human-computer interaction?',
                'answer' => 'Traditional human-computer interaction (HCI) models viewed cognition as an isolated, abstract computational process happening solely inside a user\'s head as they manually operated a machine. In contrast, modern embodied interaction treats interaction as something directly physically integrated into our natural environment and movements. It leverages physical, real-world context through sensors, voice commands, and cyber-physical systems, transforming the computer from an external destination tool into a participatory agent in our physical space.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'What is the reason for taking care to design a good computer-human interface?',
                'answer' => 'A properly designed computer-human interface ensures that complex, data-driven systems become comprehensible, friendly, and usable for human operators. Without an optimized interface, the gap between human intent and machine execution remains too wide, preventing users from safely or efficiently extracting the true value of the technology.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Discuss the pros and cons of human-computer interaction technology.',
                'answer' => 'Pros: Allows humans to control complex algorithms seamlessly; increases accessibility via natural user interfaces (such as voice recognition assistants like Alexa); enhances productivity by streamlining business workflows. Cons: Can lead to a degradation of privacy via persistent sensor monitoring; creates heavy psychological reliance on machines; presents steep learning curves if interfaces are poorly standardized.',
                'points' => 5,
            ],

            // ===== CHAPTER TWO: DATA SCIENCE =====
            [
                'type' => 'essay',
                'question_text' => 'Define data science; what are the roles of a data scientist?',
                'answer' => 'Data Science: The multi-disciplinary field focused on collecting, processing, storing, and analyzing massive sets of data to uncover meaningful value, patterns, and actionable insights. Roles of a Data Scientist: A data scientist manages the full data life cycle, which includes architecting data acquisition pipelines, cleaning and curating unstructured data, running advanced predictive or analytical modeling, and constructing visual frameworks to present data insights to decision-makers.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Discuss data and its types from computer programming and data analytics perspectives.',
                'answer' => 'Computer Programming Perspective: Data is viewed through strict structural constraints required for execution and memory storage, classified by primitive data types such as Integers, Floating-point numbers, Booleans, Characters, and Strings. Data Analytics Perspective: Data is viewed through its level of organization and analytical potential, split into Structured Data (highly organized, easily searchable in fixed fields), Unstructured Data (disorganized, free-form data like raw video, audio, social media streams), and Semi-structured Data (data containing internal tags without rigid formal database structure).',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Discuss a series of steps needed to generate value and useful insights from data.',
                'answer' => 'The Data Value Chain proceeds through sequential stages: 1) Data Acquisition - gathering raw data inputs from distributed sources; 2) Data Analysis - discovering patterns and processing data mathematically; 3) Data Curation - cleaning, verifying, enriching, and formatting data; 4) Data Storage - placing curated data securely into resilient architectures; 5) Data Usage - applying the finalized data to real-world operations or feeding it into AI models.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'What is the principal goal of data science?',
                'answer' => 'The principal goal of data science is to capture raw, massive, and chaotic data pools, process them through organized pipelines, and convert them into valuable, structural insights that drive optimization, smarter decision-making, and automation.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'List out and discuss the characteristics of Big Data.',
                'answer' => 'Big Data is defined by its distinct structural characteristics (the Vs of Big Data): Volume - the sheer scale and massive quantity of data overwhelming standard storage; Velocity - the rapid speed at which new data is generated and requires real-time processing; Variety - the structural diversity spanning structured, semi-structured, and unstructured data; Veracity - the trustworthiness and quality of the data; Value - the ultimate operational or business insights that can be extracted.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'How do we ingest streaming data into Hadoop Cluster?',
                'answer' => 'Streaming data is ingested into a Hadoop Cluster via specialized real-time data frameworks and streaming engines integrated within the Hadoop Ecosystem, such as Apache Spark Streaming, Kafka, or Flume. These platforms intercept fast-moving external data packets, queue them securely, process them in micro-batches, and pipe them directly into the cluster\'s distributed file storage systems.',
                'points' => 5,
            ],

            // ===== CHAPTER THREE: ARTIFICIAL INTELLIGENCE =====
            [
                'type' => 'essay',
                'question_text' => 'Briefly explain intelligence. What is it composed of?',
                'answer' => 'Intelligence is the cognitive capability to acquire knowledge, interpret information, adapt to new environments, and solve complex problems. It is composed of three main foundational stages: 1) Observation/Input - gathering and internalizing data or information from the surrounding environment; 2) Interpretation/Evaluation - evaluating, processing, and understanding the received input; 3) Decision Making/Action - forming a rational reaction, output, or choice based on that evaluation.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Define artificial intelligence.',
                'answer' => 'Artificial Intelligence is a branch of computer science focused on simulating and recreating human cognitive thinking patterns, learning capabilities, and decision-making processes within computational machines and models.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Why do we need artificial intelligence?',
                'answer' => 'We need AI to process massive datasets that exceed human computational limits, handle complex multi-variable optimizations, automate laborious or hazardous tasks, and consistently make evidence-based, objective decisions at rapid speeds.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Write down the driving factors which accelerated the rise of AI.',
                'answer' => 'The modern explosion of AI is driven by several key factors: the Proliferation of Big Data providing massive training grounds for AI algorithms; Cloud Computing and scalable infrastructure offering massive affordable on-demand computational power; and the Emergence of Data Science creating robust mathematical methodologies to clean, pipe, and optimize data assets.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'List down disciplines which artificial intelligence requires.',
                'answer' => 'AI is highly multidisciplinary, relying on fields such as: Computer Science and Software Engineering, Mathematics and Statistics, Cognitive Science and Psychology, Linguistics (for Natural Language Processing), Philosophy and Logic, and Neuroscience.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Write the pros and cons of AI.',
                'answer' => 'Pros: Enhances consistency and accuracy; speeds up complex decision-making workflows; takes the burden off laborious, time-consuming human tasks; introduces powerful tools across critical fields like medical diagnostics and smart farming. Cons: Runs a high risk of replicating historical systemic biases if trained on flawed data; poses a disruptive threat to the job market by potentially replacing human workers; functions as an opaque "black box" if the underlying model logic is not easily explainable.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Who coined the term AI for the first time?',
                'answer' => 'John McCarthy coined the term "Artificial Intelligence" in 1956 at the Dartmouth Conference.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Who is Alan Turing? What is his contribution to AI?',
                'answer' => 'Alan Turing was a brilliant British mathematician, logician, and foundational computer scientist. His cornerstone contribution to AI includes creating the Turing Test (originally the Imitation Game), which established the historical philosophical benchmark for evaluating a machine\'s ability to exhibit intelligent behavior indistinguishable from a human.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'What are the seven stages of AI? Briefly explain each of them.',
                'answer' => 'The seven stages of AI maturity: 1) Reactive Machines - systems reacting strictly to current inputs with no memory; 2) Limited Memory - systems capable of storing past data for a short time to inform current decisions; 3) Theory of Mind - advanced systems that comprehend human emotions and social interactions; 4) Self-Aware - systems with internal consciousness and self-awareness; 5) Artificial Narrow Intelligence (ANI) - systems built for a single specific task; 6) Artificial General Intelligence (AGI) - systems with human-like flexible cognition; 7) Artificial Superintelligence (ASI) - hypothetical intellect vastly outperforming human capability across all fields.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Based on the level of strength, classify AI into three categories. Briefly explain each of them.',
                'answer' => 'Based on strength: 1) Narrow AI (Weak AI) - designed to excel exclusively at a tightly scoped task (e.g., chess computers, facial recognition, voice assistants); 2) General AI (Strong AI) - a theoretical machine with human-like generalized cognition capable of teaching itself new concepts; 3) Super AI - intellectual software that scales far beyond human cognitive capacity in every metric.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Based on the functionality, classify AI into four categories. Briefly explain each of them.',
                'answer' => 'Based on functionality: 1) Reactive Machines - do not form memories, evaluate immediate variables to take the best current action; 2) Limited Memory - retain historical data points over a moving timeline to adapt to changing environments; 3) Theory of Mind - capable of modeling external entities and understanding human emotional triggers; 4) Self-Aware Machines - possess an internal sense of identity and conscious thought.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Briefly explain the mapping of human thinking to artificial intelligence components.',
                'answer' => 'AI researchers structure AI system layers to mimic the natural cognitive loop of a human being: Human Observation maps to AI Input Sensing/Data Ingestion (cameras, text parsers, sensors); Human Interpretation maps to AI Core Models/Neural Networks (algorithms that evaluate and calculate weights); Human Decision/Action maps to AI Actuators/Output Layers (generating text answers, moving a robotic arm, driving a vehicle).',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Why does big data influence the rise of AI?',
                'answer' => 'AI algorithms (specifically Machine Learning and Deep Learning models) require massive training sets to identify patterns and refine their baseline accuracy. Big Data provides the sheer scale, depth, and structural variety of raw data inputs necessary to feed and mature these intelligent architectures.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Write down some applications of AI in agriculture, health, education, and business.',
                'answer' => 'Agriculture: Powering autonomous crop monitoring, analyzing soil chemistry profiles, predicting disease outbreaks, and automating field watering. Health: Reviewing diagnostic medical imagery, acting as early screening tools for pathologies, and analyzing vocal markers for mental health metrics. Education: Serving customized learning pathways, grading assessments objectively, and providing virtual tutoring agents. Business: Optimizing logistics, driving recommendation algorithms, automated customer support chatbots, and flagging fraudulent transactions.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'List down some well-known AI tools and platforms.',
                'answer' => 'Major AI tools and deployment frameworks include Google Cloud AI, Microsoft Azure Machine Learning, Amazon AWS AI tools, TensorFlow, PyTorch, and integrated voice automation environments like Alexa Skill Kit or Cortana developer kits.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'List down some concrete examples of AI in social media, online shopping, and mobile phone usage.',
                'answer' => 'Social Media: Predictive timeline feeds that curate content matching your interactions, automatic facial tag recommendations, and algorithmic filters. Online Shopping: Amazon\'s personalized recommendation engine and automated customer service routing. Mobile Phone Usage: Voice-activated digital smart assistants (Alexa, Cortana, Siri), real-time face unlock authentication, and text predictive auto-correct.',
                'points' => 5,
            ],

            // ===== CHAPTER FOUR: INTERNET OF THINGS (IoT) =====
            [
                'type' => 'essay',
                'question_text' => 'What are the main parts of the IoT system?',
                'answer' => 'An IoT system is built from four foundational building blocks: 1) Sensors/Devices - physical hardware units that gather raw contextual metrics; 2) Connectivity/Networks - communication protocols that pipe sensor data to cloud servers; 3) Data Processing Unit - the computational backend that analyzes incoming data packets; 4) User Interface - the operational gateway where users monitor metrics or send commands back to devices.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'What are the security concerns related to IoT?',
                'answer' => 'The widespread proliferation of unencrypted, edge-level hardware sensors creates massive entry vulnerability vectors for malicious hackers. Cross-platform integrations often risk exposure via systemic digital privacy invasions, unauthorized data collection, and potential physical liabilities if home locks or critical industrial systems are compromised over the network.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Explain the IoT Protocol stack.',
                'answer' => 'The IoT Protocol Stack layers: 1) Physical/Link Layer - manages physical hardware radio configurations (e.g., BLE, Wi-Fi, Zigbee); 2) Network/Routing Layer - handles packet routing paths (e.g., IPv6, 6LoWPAN); 3) Transport Layer - maintains connection integrity (e.g., TCP, UDP); 4) Application Layer - custom, lightweight messaging environments optimized for resource-constrained edge systems (e.g., MQTT, CoAP).',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'What is meant by a smart city regarding the IoT?',
                'answer' => 'A smart city uses a dense grid of interconnected IoT sensors, edge computing networks, and data analytics to optimize public infrastructure. Examples include Smart Parking (real-time monitoring of open spots to reduce traffic congestion) and Waste Management (using containers equipped with RFID tags to track trash levels and optimize collection routes).',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Give examples of the impact of IoT on our lives.',
                'answer' => 'IoT allows home occupants to remotely activate smart locks, dim lights, and manage appliances. It provides wearable medical fitness bands that automatically stream vital signs to healthcare facilities to prevent emergency situations.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'What influence will the IoT have on monetary growth?',
                'answer' => 'IoT drives substantial economic expansion by dramatically lowering industrial asset downtime through predictive maintenance, automating complex logistics loops, optimizing farming crop yields, and enabling entirely new business models like the on-demand sharing economy.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Why will IoT be successful in the coming years?',
                'answer' => 'IoT\'s future success is guaranteed by the decreasing cost of hardware microchips, the global rollout of high-speed wireless telecommunications, the accessibility of unified cloud IoT platforms (like KAA or SiteWhere), and the integration of AI to make sense of incoming data streams.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'What impact will the IoT have on the health care sector?',
                'answer' => 'IoT enables continuous, real-time remote home health tracking, reducing the need for lengthy hospital stays. It enhances hospital operational workflows via smart beds that flag availability. It tracks high-risk elderly patients via fall-detection sensors to instantly summon emergency response teams if a medical crisis occurs.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'What are the main social and cultural impacts of IoT?',
                'answer' => 'IoT shifts human cultural patterns toward an always-on, high-convenience lifestyle. However, it also changes societal perspectives on personal data, creating a cultural tension between maximizing automated convenience and maintaining individual personal privacy boundaries.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'What are the main challenges of IoT?',
                'answer' => 'Establishing a universal standard across competing hardware vendors, maintaining robust cybersecurity defenses against network vulnerabilities, minimizing the energy consumption of remote battery-powered edge hardware, and safely scaling networks to handle billions of new connected endpoints.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'What role does the network play in the Internet of Everything?',
                'answer' => 'The network serves as the foundational communication backbone of the entire system. Without reliable, secure network pathways, isolated edge devices cannot stream their collected data points up to central processing engines or receive operational instructions.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'How might wireless communication affect the development and implementation of IoT?',
                'answer' => 'Advancements in wireless communication directly dictate how far, how fast, and how efficiently IoT systems can scale. Low-power, long-range wireless networks allow engineers to deploy long-lasting sensors across remote agricultural fields or vast urban centers without needing to run physical power or communication lines.',
                'points' => 5,
            ],
        ];
    }
}
