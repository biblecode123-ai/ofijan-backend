<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade12HistorySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Grade 12 History curriculum...');

        $course = DB::table('courses')->where('code', 'G12-SS-HIST')->first();
        if (!$course) {
            $this->command->error('History course (G12-SS-HIST) not found. Run PrimaryLevelSeeder first.');
            return;
        }
        $this->command->info("Found History course: {$course->name} (id: {$course->id})");

        $existingChapters = DB::table('chapters')->where('course_id', $course->id)->pluck('id');
        if ($existingChapters->isNotEmpty()) {
            $existingTopics = DB::table('topics')->whereIn('chapter_id', $existingChapters)->pluck('id');
            if ($existingTopics->isNotEmpty()) {
                DB::table('sub_topics')->whereIn('topic_id', $existingTopics)->delete();
                $this->command->info("  Cleaned " . $existingTopics->count() . " existing subtopics");
            }
            DB::table('topics')->whereIn('chapter_id', $existingChapters)->delete();
            $this->command->info("  Cleaned " . $existingChapters->count() . " existing chapters and topics");
        }

        $units = $this->getCurriculumData();
        $totalTopics = 0;
        $totalSubtopics = 0;

        foreach ($units as $unitIndex => $unit) {
            $chapterId = DB::table('chapters')->insertGetId([
                'course_id'   => $course->id,
                'title'       => $unit['title'],
                'name'        => $unit['title'],
                'description' => $unit['description'],
                'sort_order'  => $unitIndex + 1,
                'order_index' => $unitIndex + 1,
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
            $this->command->info("  Chapter " . ($unitIndex + 1) . ": {$unit['title']} (id: {$chapterId})");

            foreach ($unit['topics'] as $topicData) {
                $topicId = DB::table('topics')->insertGetId([
                    'chapter_id'   => $chapterId,
                    'topic_name'   => $topicData['name'],
                    'description'  => $topicData['description'],
                    'is_active'    => true,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
                $totalTopics++;

                if (!empty($topicData['subtopics'])) {
                    foreach ($topicData['subtopics'] as $subIndex => $subtopic) {
                        DB::table('sub_topics')->insertGetId([
                            'topic_id'    => $topicId,
                            'title'       => $subtopic['name'],
                            'name'        => $subtopic['name'],
                            'content'     => $subtopic['content'],
                            'sort_order'  => $subIndex + 1,
                            'is_active'   => true,
                            'created_at'  => now(),
                            'updated_at'  => now(),
                        ]);
                        $totalSubtopics++;
                    }
                    $this->command->info("    Topic: {$topicData['name']} (" . count($topicData['subtopics']) . " subtopics)");
                } else {
                    $this->command->info("    Topic: {$topicData['name']}");
                }
            }
        }

        $this->command->info("Grade 12 History seeded: {$totalTopics} topics, {$totalSubtopics} subtopics.");
    }

    private function getCurriculumData(): array
    {
        return [
            // ═══════════════════════════════════════════════════════
            // UNIT 1: Development of Capitalism and Nationalism (1815–1914)
            // ═══════════════════════════════════════════════════════
            [
                'title' => 'Unit 1: Development of Capitalism and Nationalism from 1815 to 1914',
                'description' => 'The rise of capitalism, industrialization, nationalism, and the unification movements in Europe and America.',
                'topics' => [
                    [
                        'name' => '1.1 Development of Capitalism',
                        'description' => 'The emergence and spread of the capitalist economic system in 19th-century Europe.',
                        'subtopics' => [
                            ['name' => 'Definition and Features of Capitalism', 'content' => 'Private ownership, free markets, profit motive, competition, and wage labor as defining characteristics.'],
                            ['name' => 'Transition from Feudalism to Capitalism', 'content' => 'How agricultural revolution, enclosure movements, and mercantile trade paved the way for capitalist production.'],
                            ['name' => 'Role of Mercantilism and Colonial Trade', 'content' => 'How overseas expansion, the slave trade, and colonial exploitation accumulated capital for industrial development.'],
                            ['name' => 'Impact of Capitalism on European Society', 'content' => 'Class formation, urbanization, labor exploitation, and the emergence of the bourgeoisie and proletariat.'],
                        ],
                    ],
                    [
                        'name' => '1.2 The Industrial Revolution',
                        'description' => 'The transformative economic and technological revolution that began in Britain.',
                        'subtopics' => [
                            ['name' => 'Causes of the Industrial Revolution', 'content' => 'Availability of raw materials, capital, labor, technological innovation, and supportive government policies in Britain.'],
                            ['name' => 'Key Inventions and Technological Advances', 'content' => 'Spinning jenny, power loom, steam engine, iron and steel production, and railway transportation.'],
                            ['name' => 'Spread of Industrialization to Continental Europe', 'content' => 'How industrialization diffused to Belgium, France, Germany, and Russia at different paces and stages.'],
                            ['name' => 'Social and Economic Consequences', 'content' => 'Factory system, urbanization, child labor, pollution, rising living standards, and emergence of labor movements.'],
                        ],
                    ],
                    [
                        'name' => '1.3 Nationalism',
                        'description' => 'The political ideology that shaped modern nation-states in 19th-century Europe.',
                        'subtopics' => [
                            ['name' => 'Definition and Origins of Nationalism', 'content' => 'Nationalism as an ideology asserting that people sharing language, culture, and history deserve self-governance.'],
                            ['name' => 'The French Revolution and Napoleonic Impact', 'content' => 'How the French Revolution popularized ideas of citizenship, sovereignty, and national identity across Europe.'],
                            ['name' => 'Nationalism in Multi-Ethnic Empires', 'content' => 'Challenges faced by the Ottoman, Austro-Hungarian, and Russian Empires from nationalist movements.'],
                            ['name' => 'Nationalism and Liberalism', 'content' => 'The connection between nationalist aspirations and liberal demands for constitutional government and civil rights.'],
                        ],
                    ],
                    [
                        'name' => '1.4 Unification of Italy',
                        'description' => 'The political process that united the Italian peninsula into a single nation-state.',
                        'subtopics' => [
                            ['name' => 'Italy Before Unification', 'content' => 'The fragmented Italian peninsula divided into multiple states under Austrian, Bourbon, and papal control.'],
                            ['name' => 'Role of Giuseppe Mazzini and Young Italy', 'content' => 'Mazzini\'s visionary nationalism and his advocacy for a unified democratic Italian republic.'],
                            ['name' => 'Count Camillo di Cavour and Diplomatic Unification', 'content' => 'How the Prime Minister of Piedmont-Sardinia used diplomacy, alliances, and wars to expand territory.'],
                            ['name' => 'Giuseppe Garibaldi and the Expedition of the Thousand', 'content' => 'Garibaldi\'s volunteer campaign to liberate southern Italy and hand it over to Victor Emmanuel II.'],
                            ['name' => 'Completion of Unification (1870)', 'content' => 'The annexation of Rome and the declaration of Rome as the capital of united Italy.'],
                        ],
                    ],
                    [
                        'name' => '1.5 Unification of Germany',
                        'description' => 'The process by which German-speaking states were united under Prussian leadership.',
                        'subtopics' => [
                            ['name' => 'Germany Before Unification', 'content' => 'The German Confederation of 39 states and the dominant role of Austria and Prussia.'],
                            ['name' => 'Role of Otto von Bismarck and Realpolitik', 'content' => 'Bismarck\'s strategy of "blood and iron" to achieve unification through wars and diplomacy.'],
                            ['name' => 'The Three Wars of Unification', 'content' => 'The Danish War (1864), Austro-Prussian War (1866), and Franco-Prussian War (1870–71).'],
                            ['name' => 'Proclamation of the German Empire (1871)', 'content' => 'The establishment of the German Empire at Versailles and its constitutional structure.'],
                        ],
                    ],
                    [
                        'name' => '1.6 The American Civil War',
                        'description' => 'The conflict that defined the United States and abolished slavery.',
                        'subtopics' => [
                            ['name' => 'Causes of the Civil War', 'content' => 'Slavery, states\' rights, economic differences between North and South, and the election of Abraham Lincoln.'],
                            ['name' => 'Major Events and Turning Points', 'content' => 'Key battles (Gettysburg, Antietam), the Emancipation Proclamation, and military strategies of both sides.'],
                            ['name' => 'The Abolition of Slavery', 'content' => 'The Thirteenth Amendment and its impact on American society, labor, and civil rights.'],
                            ['name' => 'Reconstruction and Its Legacy', 'content' => 'Post-war efforts to rebuild the South, integrate freed slaves, and the eventual end of Reconstruction.'],
                        ],
                    ],
                    [
                        'name' => '1.7 The Eastern Question',
                        'description' => 'The diplomatic and political problems arising from the decline of the Ottoman Empire.',
                        'subtopics' => [
                            ['name' => 'The Decline of the Ottoman Empire', 'content' => 'Military defeats, internal weakness, and the loss of territories in Europe and North Africa.'],
                            ['name' => 'European Powers and the Ottoman Question', 'content' => 'How Britain, France, Russia, and Austria competed for influence over Ottoman territories.'],
                            ['name' => 'The Crimean War (1853–1856)', 'content' => 'The conflict between Russia and the Ottoman Empire (with British and French intervention) and its outcomes.'],
                            ['name' => 'Impact on the Balkans and the Middle East', 'content' => 'How the Eastern Question fueled nationalism, territorial disputes, and great power rivalries in the region.'],
                        ],
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // UNIT 2: Africa and the Colonial Experience
            // ═══════════════════════════════════════════════════════
            [
                'title' => 'Unit 2: Africa and the Colonial Experience (1880s – 1960s)',
                'description' => 'European trade, colonial conquest, administration, and African resistance.',
                'topics' => [
                    [
                        'name' => '2.1 The Era of "Legitimate Trade" and Colonial Empires',
                        'description' => 'The transition from the slave trade to commercial trade and European imperial expansion in Africa.',
                        'subtopics' => [
                            ['name' => 'End of the Trans-Atlantic Slave Trade', 'content' => 'Abolition movements, the humanitarian campaign, and the shift from forced labor to "legitimate" commerce.'],
                            ['name' => 'European Commercial Penetration of Africa', 'content' => 'Trading companies, missionary activities, and explorations that opened the African interior to European influence.'],
                            ['name' => 'The Berlin Conference (1884–1885)', 'content' => 'How European powers partitioned Africa without African consent, establishing the rules for colonial claims.'],
                            ['name' => 'Forms of Colonial Rule', 'content' => 'Direct rule, indirect rule, and settler colonialism as different systems of European domination in Africa.'],
                        ],
                    ],
                    [
                        'name' => '2.2 African Resistance against Colonial Expansion',
                        'description' => 'How Africans fought back against European conquest and colonization.',
                        'subtopics' => [
                            ['name' => 'Armed Resistance Movements', 'content' => 'Military campaigns against colonial forces: the Mandinka War, Zulu resistance, Maji Maji Rebellion, and Herero revolt.'],
                            ['name' => 'Ethiopia\'s Resistance: The Battle of Adwa (1896)', 'content' => 'How Emperor Menelik II defeated the Italian army and preserved Ethiopian independence.'],
                            ['name' => 'Religious and Cultural Resistance', 'content' => 'Spiritual movements, prophetic resistance, and cultural preservation efforts against colonial assimilation.'],
                            ['name' => 'Early Nationalist Movements', 'content' => 'Emergence of educated African elites demanding rights, representation, and self-governance.'],
                        ],
                    ],
                    [
                        'name' => '2.3 Colonial Administration and the Colonial States',
                        'description' => 'How colonial governments organized and controlled African societies.',
                        'subtopics' => [
                            ['name' => 'Structure of Colonial Governments', 'content' => 'Governors, district officers, and administrative hierarchies used to govern vast African territories.'],
                            ['name' => 'Economic Exploitation under Colonialism', 'content' => 'Forced labor, cash crop economies, mineral extraction, and infrastructure built for resource extraction.'],
                            ['name' => 'Impact on African Education and Social Structures', 'content' => 'Missionary and colonial education, disruption of traditional authority, and creation of new social hierarchies.'],
                            ['name' => 'Forced Labor and Taxation Policies', 'content' => 'Corvée labor, hut taxes, and pass laws that compelled Africans into colonial economic systems.'],
                        ],
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // UNIT 3: Ethiopia Mid-19th Century to 1941
            // ═══════════════════════════════════════════════════════
            [
                'title' => 'Unit 3: Social, Economic and Political Developments in Ethiopia (Mid-19th Century to 1941)',
                'description' => 'Trade, state formation, territorial expansion, Adwa, and Italian occupation in Ethiopia.',
                'topics' => [
                    [
                        'name' => '3.1 Long Distance Trade and Peoples\' Interaction in Ethiopia',
                        'description' => 'The role of trade in connecting diverse Ethiopian peoples and linking the country to external markets.',
                        'subtopics' => [
                            ['name' => 'Routes and Commodities of Long Distance Trade', 'content' => 'Major trade routes connecting the highlands to the lowlands, Red Sea ports, and the Nile Basin.'],
                            ['name' => 'Role of Intermediary Peoples in Trade', 'content' => 'How Afar, Somali, Oromo, and other groups facilitated trade between the highland state and external partners.'],
                            ['name' => 'Trade and Cultural Interaction', 'content' => 'How commerce promoted inter-ethnic contact, intermarriage, religious exchange, and cultural diffusion.'],
                            ['name' => 'External Trade Partners', 'content' => 'Trade connections with the Ottoman Empire, Egypt, European merchants via Zeila, Massawa, and Harar.'],
                        ],
                    ],
                    [
                        'name' => '3.2 Power Rivalry and Consolidation of Central Government (1855–1913)',
                        'description' => 'How Tewodros, Yohannes, and Menelik II unified and strengthened the Ethiopian state.',
                        'subtopics' => [
                            ['name' => 'Emperor Tewodros II and State Modernization', 'content' => 'Tewodros\'s efforts to end Zemene Mesafint, modernize the military, and assert central authority.'],
                            ['name' => 'Emperor Yohannes IV and Foreign Challenges', 'content' => 'Yohannes\'s wars against Egyptians, Mahdists, and Italians, and his death at the Battle of Gallabat.'],
                            ['name' => 'Emperor Menelik II and Territorial Expansion', 'content' => 'Menelik\'s conquest of southern and western territories and the founding of Addis Ababa.'],
                            ['name' => 'The Battle of Adwa (1896)', 'content' => 'Causes, course, and significance of Ethiopia\'s decisive victory over Italian colonialism.'],
                            ['name' => 'Menelik\'s Administration and Legacy', 'content' => 'Establishment of provincial governance, diplomatic treaties with European powers, and infrastructure development.'],
                        ],
                    ],
                    [
                        'name' => '3.3 Territorial Expansion and the Incorporation of Kingdoms',
                        'description' => 'The incorporation of diverse peoples and kingdoms into the modern Ethiopian state.',
                        'subtopics' => [
                            ['name' => 'Southern Conquests', 'content' => 'The military campaigns that brought the Gurage, Kambata, Sidama, Wolayta, and Oromo kingdoms under central control.'],
                            ['name' => 'Western Expansion', 'content' => 'Incorporation of the Benishangul, Gumuz, and western frontier regions.'],
                            ['name' => 'Administrative Integration of Conquered Peoples', 'content' => 'The gult and rist systems, provincial governance, and challenges of ruling diverse ethnic groups.'],
                            ['name' => 'Impact on Indigenous Political Structures', 'content' => 'How traditional kingdoms, chieftaincies, and social systems were transformed or suppressed.'],
                        ],
                    ],
                    [
                        'name' => '3.4 External Relations, Challenges, and Threats (1855–1913)',
                        'description' => 'Ethiopia\'s diplomatic engagement with European powers and existential threats.',
                        'subtopics' => [
                            ['name' => 'The Treaty of Wuchale (1889)', 'content' => 'The disputed treaty between Menelik II and Italy and its role in precipitating the Battle of Adwa.'],
                            ['name' => 'Diplomatic Relations with European Powers', 'content' => 'Treaties and alliances with France, Britain, Russia, and Germany to maintain Ethiopian sovereignty.'],
                            ['name' => 'Threats from Egypt and the Mahdist State', 'content' => 'Egyptian aggression via the Nile and the Mahdist invasion from Sudan.'],
                            ['name' => 'The Harar Question', 'content' => 'The incorporation of the Emirate of Harar into the Ethiopian empire and its significance.'],
                        ],
                    ],
                    [
                        'name' => '3.5 The Victory of Adwa',
                        'description' => 'In-depth analysis of the Battle of Adwa and its global significance.',
                        'subtopics' => [
                            ['name' => 'Causes of the Italo-Ethiopian War', 'content' => 'The Treaty of Wuchale, Italian ambitions of colonization, and Menelik\'s preparations for war.'],
                            ['name' => 'Course of the Battle', 'content' => 'Military strategy, Ethiopian commanders, troop movements, and the decisive Ethiopian victory on March 1, 1896.'],
                            ['name' => 'Treaty of Addis Ababa (1896)', 'content' => 'Italian recognition of Ethiopian sovereignty and the terms of peace.'],
                            ['name' => 'Significance of Adwa for Africa and the World', 'content' => 'Adwa as a symbol of African resistance, its impact on the Pan-African movement, and its meaning for colonized peoples worldwide.'],
                        ],
                    ],
                    [
                        'name' => '3.6 Power Struggle among Ruling Elites (1906–1935)',
                        'description' => 'The political instability and factional rivalries after Menelik II.',
                        'subtopics' => [
                            ['name' => 'The Succession Crisis After Menelik II', 'content' => 'The weak reign of Lij Iyasu, the role of Empress Taytu, and the struggle for power among nobles.'],
                            ['name' => 'The Rise of Ras Tafari (Haile Selassie I)', 'content' => 'How Tafari Makonnen navigated court politics to become regent and eventually emperor.'],
                            ['name' => 'The 1931 Constitution', 'content' => 'Ethiopia\'s first written constitution and its limited provisions for modernization.'],
                            ['name' => 'Growing Italian Threat', 'content' => 'Italian provocations, the Walwal incident, and diplomatic failures at the League of Nations.'],
                        ],
                    ],
                    [
                        'name' => '3.7 The Fascist Italian Aggression and Ethiopian Resistance (1936–1941)',
                        'description' => 'The Italian invasion, occupation, and Ethiopian resistance.',
                        'subtopics' => [
                            ['name' => 'The Second Italo-Ethiopian War (1935–1936)', 'content' => 'Italian military invasion, use of chemical weapons, and the fall of Addis Ababa.'],
                            ['name' => 'Ethiopian Armed Resistance (Arbegnoch)', 'content' => 'The Patriot guerrilla movement led by leaders including Ras Imru, Dejazmach Abba Deboch, and others.'],
                            ['name' => 'Haile Selassie\'s Exile and Appeal to the League of Nations', 'content' => 'The emperor\'s famous speech to the League of Nations and his exile in Britain.'],
                            ['name' => 'Liberation and Restoration (1941)', 'content' => 'The joint British-Ethiopian campaign that liberated Ethiopia and restored Haile Selassie to power.'],
                        ],
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // UNIT 4: World Wars Era
            // ═══════════════════════════════════════════════════════
            [
                'title' => 'Unit 4: Society and Politics in the Age of World Wars (1914 – 1945)',
                'description' => 'World War I, the Russian Revolution, interwar period, and World War II.',
                'topics' => [
                    [
                        'name' => '4.1 World War I and Its Settlement',
                        'description' => 'The causes, course, and consequences of the First World War.',
                        'subtopics' => [
                            ['name' => 'Causes of World War I', 'content' => 'Militarism, alliances (Triple Alliance and Triple Entente), imperialism, and nationalism.'],
                            ['name' => 'Major Events and Turning Points', 'content' => 'Trench warfare, Battle of the Somme, entry of the USA, and the armistice of November 1918.'],
                            ['name' => 'The Treaty of Versailles (1919)', 'content' => 'Terms imposed on Germany, territorial changes, war guilt clause, reparations, and the League of Nations.'],
                            ['name' => 'Consequences of the War', 'content' => 'Collapse of empires (Ottoman, Austro-Hungarian, Russian, German), new nation-states, and the mandate system.'],
                        ],
                    ],
                    [
                        'name' => '4.2 The Russian Revolution of 1917',
                        'description' => 'The revolution that established the world\'s first communist state.',
                        'subtopics' => [
                            ['name' => 'Causes of the Revolution', 'content' => 'Tsarist autocracy, economic backwardness, World War I losses, and social inequality.'],
                            ['name' => 'The February and October Revolutions', 'content' => 'The fall of the Tsar and the Bolshevik seizure of power under Lenin.'],
                            ['name' => 'Building the Soviet State', 'content' => 'Civil war, War Communism, the NEP, and the formation of the USSR.'],
                            ['name' => 'Global Impact of the Russian Revolution', 'content' => 'Inspiration for communist movements worldwide, fear of communism in the West, and the Cold War origins.'],
                        ],
                    ],
                    [
                        'name' => '4.3 The Interwar Period: Capitalist Economy, Fascism, and Nazism',
                        'description' => 'The period between the wars marked by economic crisis and the rise of totalitarianism.',
                        'subtopics' => [
                            ['name' => 'The Great Depression (1929–1939)', 'content' => 'Causes, global impact, and economic devastation of the worst capitalist crisis in history.'],
                            ['name' => 'Rise of Fascism in Italy', 'content' => 'Mussolini\'s March on Rome, fascist ideology, and the corporatist state.'],
                            ['name' => 'Rise of Nazism in Germany', 'content' => 'Hitler\'s rise to power, Nazi ideology, antisemitism, and aggressive expansionism.'],
                            ['name' => 'Appeasement and the Road to War', 'content' => 'The policy of appeasement, Munich Agreement, and failure to prevent Nazi aggression.'],
                        ],
                    ],
                    [
                        'name' => '4.4 World War II',
                        'description' => 'The deadliest conflict in human history and its reshaping of the global order.',
                        'subtopics' => [
                            ['name' => 'Causes and Outbreak of the War', 'content' => 'German invasion of Poland, the Nazi-Soviet Pact, and the declaration of war by Britain and France.'],
                            ['name' => 'Major Theaters and Turning Points', 'content' => 'European theater, Pacific theater, D-Day, Stalingrad, and the atomic bombings of Hiroshima and Nagasaki.'],
                            ['name' => 'The Holocaust', 'content' => 'The Nazi genocide of six million Jews and millions of others.'],
                            ['name' => 'Consequences of World War II', 'content' => 'Devastation, displacement, the United Nations, decolonization, and the beginning of the Cold War.'],
                        ],
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // UNIT 5: Post-WWII Global Developments
            // ═══════════════════════════════════════════════════════
            [
                'title' => 'Unit 5: Post-World War II Global Developments (1945 – 1991)',
                'description' => 'The UN, post-war recovery, the Cold War, conflicts in Asia and the Middle East, and the fall of communism.',
                'topics' => [
                    [
                        'name' => '5.1 The Aftermath and Consequences of World War II',
                        'description' => 'The immediate post-war world order and its lasting impacts.',
                        'subtopics' => [
                            ['name' => 'Destruction and Human Cost', 'content' => 'Physical devastation, population displacement, refugee crises, and the moral reckoning of the war.'],
                            ['name' => 'The Nuremberg and Tokyo Trials', 'content' => 'International justice for war crimes, crimes against humanity, and the precedent of accountability.'],
                            ['name' => 'Decolonization After the War', 'content' => 'How weakened European powers could no longer maintain colonial empires, leading to independence movements.'],
                        ],
                    ],
                    [
                        'name' => '5.2 The United Nations Organization (the UN)',
                        'description' => 'The creation, structure, and role of the UN in global affairs.',
                        'subtopics' => [
                            ['name' => 'Founding and Charter of the UN', 'content' => 'The 1945 San Francisco Conference, the UN Charter, and the organization\'s stated goals of peace and cooperation.'],
                            ['name' => 'Structure of the UN', 'content' => 'The General Assembly, Security Council, Secretariat, International Court of Justice, and specialized agencies.'],
                            ['name' => 'Role in Peacekeeping and Conflict Resolution', 'content' => 'UN peacekeeping missions, mediation efforts, and the challenges of great power politics in the Security Council.'],
                            ['name' => 'Achievements and Limitations', 'content' => 'Successes in decolonization, human rights, and development vs. failures in preventing genocide and great power conflicts.'],
                        ],
                    ],
                    [
                        'name' => '5.3 Post-War Global Socio-Economic Recovery and Developments',
                        'description' => 'How nations rebuilt and the economic systems that emerged after 1945.',
                        'subtopics' => [
                            ['name' => 'The Marshall Plan and European Recovery', 'content' => 'American aid for European reconstruction, the economic miracle, and the foundations of European integration.'],
                            ['name' => 'Capitalist vs. Socialist Economic Models', 'content' => 'The competition between market economies and centrally planned economies in shaping post-war development.'],
                            ['name' => 'Third World Development', 'content' => 'Non-aligned movement, development theories, and the challenges of post-colonial economic growth.'],
                        ],
                    ],
                    [
                        'name' => '5.4 The Cold War Realities and Alliances',
                        'description' => 'The geopolitical rivalry between the USA and USSR and its global ramifications.',
                        'subtopics' => [
                            ['name' => 'Origins of the Cold War', 'content' => 'Ideological differences, the Iron Curtain, containment doctrine, and the Truman Doctrine.'],
                            ['name' => 'NATO and the Warsaw Pact', 'content' => 'The formation of rival military alliances and the arms race.'],
                            ['name' => 'Proxy Wars and Superpower Rivalry', 'content' => 'Korea, Vietnam, Afghanistan, Angola, and other conflicts fueled by US-Soviet competition.'],
                            ['name' => 'The Nuclear Arms Race and Deterrence', 'content' => 'Mutually Assured Destruction (MAD), nuclear proliferation, and arms control negotiations.'],
                        ],
                    ],
                    [
                        'name' => '5.5 Situations in Asia during the Cold War (Japan, Vietnam, India, China, Korea)',
                        'description' => 'Major Asian developments shaped by Cold War dynamics.',
                        'subtopics' => [
                            ['name' => 'Japan\'s Post-War Recovery and Economic Rise', 'content' => 'American occupation, democratic reforms, and Japan\'s transformation into an economic powerhouse.'],
                            ['name' => 'The Vietnam War', 'content' => 'French colonial withdrawal, division of Vietnam, the American war, and reunification under communism.'],
                            ['name' => 'India\'s Independence and Non-Aligned Movement', 'content' => 'Gandhi\'s independence movement, partition, Nehru\'s leadership, and India\'s role in the Non-Aligned Movement.'],
                            ['name' => 'The Chinese Revolution and Communist Rule', 'content' => 'Mao Zedong\'s revolution, the People\'s Republic of China, the Great Leap Forward, and the Cultural Revolution.'],
                            ['name' => 'The Korean War and Division', 'content' => 'North vs. South Korea, Chinese and American intervention, armistice, and the lasting division.'],
                        ],
                    ],
                    [
                        'name' => '5.6 The Middle East Conflicts',
                        'description' => 'The wars, political tensions, and resource disputes in the Middle East.',
                        'subtopics' => [
                            ['name' => 'The Arab-Israeli Conflict', 'content' => 'Creation of Israel (1948), wars of 1956, 1967, 1973, and the ongoing Palestinian question.'],
                            ['name' => 'Oil Politics and Geopolitics', 'content' => 'The strategic importance of Middle Eastern oil, OPEC, and energy geopolitics.'],
                            ['name' => 'The Iranian Revolution (1979)', 'content' => 'The overthrow of the Shah, establishment of Islamic Republic, and regional impact.'],
                            ['name' => 'The Gulf Wars', 'content' => 'Iraq\'s invasion of Kuwait (1990), the US-led coalition, and the 2003 invasion of Iraq.'],
                        ],
                    ],
                    [
                        'name' => '5.7 The Dissolution of the Communist Bloc and the Aftermath',
                        'description' => 'The fall of the Soviet Union and the end of the Cold War.',
                        'subtopics' => [
                            ['name' => 'Reforms in the Soviet Union (Glasnost and Perestroika)', 'content' => 'Gorbachev\'s policies of openness and restructuring and their unintended consequences.'],
                            ['name' => 'The Fall of the Berlin Wall (1989)', 'content' => 'Popular revolutions in Eastern Europe and the symbolic end of the Iron Curtain.'],
                            ['name' => 'Dissolution of the USSR (1991)', 'content' => 'The breakup of the Soviet Union into 15 independent republics and the end of the Cold War.'],
                            ['name' => 'Aftermath and New World Order', 'content' => 'US unipolarity, globalization, ethnic conflicts in the former Yugoslavia, and the spread of democracy.'],
                        ],
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // UNIT 6: Ethiopia 1941–1991
            // ═══════════════════════════════════════════════════════
            [
                'title' => 'Unit 6: Ethiopia: Internal Developments and External Influences (1941 to 1991)',
                'description' => 'Imperial rule, the 1974 revolution, the Derg regime, and its downfall.',
                'topics' => [
                    [
                        'name' => '6.1 The Restoration of Imperial Rule and External Influences',
                        'description' => 'Haile Selassie\'s return to power and Ethiopia\'s position in the post-war world.',
                        'subtopics' => [
                            ['name' => 'Liberation and Reassertion of Sovereignty', 'content' => 'The end of Italian occupation, restoration of Haile Selassie, and reintegration into the international community.'],
                            ['name' => 'The 1955 Revised Constitution', 'content' => 'Concessions to modernization, expanded suffrage, and continued imperial authority.'],
                            ['name' => 'Cold War Alliances and Foreign Aid', 'content' => 'Ethiopia\'s strategic alignment with the West, US military bases, and foreign development assistance.'],
                            ['name' => 'Ethiopia and the Organization of African Unity (OAU)', 'content' => 'Addis Ababa as the headquarters of the OAU and Ethiopia\'s role in African diplomacy.'],
                        ],
                    ],
                    [
                        'name' => '6.2 Socio-Economic Conditions and Social Organizations',
                        'description' => 'The social fabric and economic conditions of Ethiopia under the restored monarchy.',
                        'subtopics' => [
                            ['name' => 'Land Tenure and Rural Society', 'content' => 'Feudal land ownership, tenancy system, and the exploitation of the peasant majority.'],
                            ['name' => 'Urbanization and Social Stratification', 'content' => 'Growth of Addis Ababa, emergence of a modern middle class, and widening urban-rural divide.'],
                            ['name' => 'Education and Modernization', 'content' => 'Expansion of schools, university establishment (1961), and creation of a new educated elite.'],
                            ['name' => 'Labor Movements and Student Politics', 'content' => 'Trade union activism, university student radicalism, and demands for social justice.'],
                        ],
                    ],
                    [
                        'name' => '6.3 Consolidation of Autocracy and Oppositions to the Monarchy',
                        'description' => 'How Haile Selassie centralized power and the growing opposition.',
                        'subtopics' => [
                            ['name' => 'Centralization of Imperial Authority', 'content' => 'Marginalization of regional elites, concentration of power in the palace, and suppression of dissent.'],
                            ['name' => 'The 1960 Coup Attempt', 'content' => 'The failed palace coup led by the imperial bodyguard and its aftermath.'],
                            ['name' => 'Rise of Revolutionary Movements', 'content' => 'Marxist student movements, the Eritrean struggle, and ethnic-based opposition groups.'],
                            ['name' => 'The Feud and the 1972–1974 Famine', 'content' => 'How the devastating famine exposed government incompetence and accelerated revolutionary sentiment.'],
                        ],
                    ],
                    [
                        'name' => '6.4 Oppositions to Imperial Rule and the 1974 Revolution',
                        'description' => 'The forces that toppled the monarchy and the rise of the Derg.',
                        'subtopics' => [
                            ['name' => 'The Ethiopian Revolution (1974)', 'content' => 'Mass protests, strikes, and military mutinies that led to the deposition of Haile Selassie.'],
                            ['name' => 'The Derg: Rise to Power', 'content' => 'How the Provisional Military Administrative Council seized power and eliminated rival factions.'],
                            ['name' => 'Land Reform and Nationalization', 'content' => 'The 1975 land reform proclamation, urban land nationalization, and abolition of feudal structures.'],
                            ['name' => 'The Red Terror (1977–1978)', 'content' => 'The Derg\'s campaign of political repression against perceived enemies and its devastating human cost.'],
                        ],
                    ],
                    [
                        'name' => '6.5 Socio-economic and Political Reforms of the Military Regime (Derg)',
                        'description' => 'The Derg\'s programs of national transformation.',
                        'subtopics' => [
                            ['name' => 'Nationalization and Command Economy', 'content' => 'State control of industry, banking, and commerce; the 10-Year Development Plan.'],
                            ['name' => 'Nationalities Question and Ethnic Federalism', 'content' => 'The Derg\'s approach to ethnic diversity, the question of Eritrea, and the WPE party.'],
                            ['name' => 'The Ethiopia-Somalia War (1977–1978)', 'content' => 'The Ogaden War, Soviet and Cuban intervention, and its aftermath.'],
                            ['name' => 'Famine and International Response (1984–1985)', 'content' => 'The devastating famine, government resettlement programs, and the global humanitarian response.'],
                        ],
                    ],
                    [
                        'name' => '6.6 The Decline and Downfall of the Derg Regime',
                        'description' => 'The internal collapse and external pressures that ended military rule.',
                        'subtopics' => [
                            ['name' => 'Armed Insurgencies', 'content' => 'TPLF, EPLF, OLF, and other guerrilla movements that challenged Derg authority.'],
                            ['name' => 'The EPRDF Coalition', 'content' => 'Formation of the multi-ethnic coalition that would ultimately overthrow the Derg.'],
                            ['name' => 'Fall of Addis Ababa (May 1991)', 'content' => 'The final military campaign, Mengistu\'s flight to Zimbabwe, and the end of the Derg.'],
                            ['name' => 'The Transitional Government', 'content' => 'The 1991 conference, the TGE, and the transition to constitutional governance.'],
                        ],
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // UNIT 7: Africa Since the 1960s
            // ═══════════════════════════════════════════════════════
            [
                'title' => 'Unit 7: Africa Since the 1960s',
                'description' => 'Independence movements, governance, the Cold War impact, apartheid, and Pan-Africanism.',
                'topics' => [
                    [
                        'name' => '7.1 The Road to Independence and the Rise of Independent States',
                        'description' => 'How African nations achieved independence from colonial rule.',
                        'subtopics' => [
                            ['name' => 'Factors Leading to Decolonization', 'content' => 'WWII aftermath, African nationalism, economic pressures, and international opinion against colonialism.'],
                            ['name' => 'Methods of Achieving Independence', 'content' => 'Negotiated transitions, armed struggles, and mass movements in different African countries.'],
                            ['name' => 'Challenges of Early Independence', 'content' => 'Nation-building, ethnic diversity, weak institutions, and economic dependency.'],
                        ],
                    ],
                    [
                        'name' => '7.2 Politics and Governance in Independent African States',
                        'description' => 'The political trajectories of African nations after independence.',
                        'subtopics' => [
                            ['name' => 'One-Party States and Authoritarianism', 'content' => 'Why many African leaders adopted single-party systems and military rule after independence.'],
                            ['name' => 'Democratization Waves', 'content' => 'The push for multi-party democracy in the 1990s and its mixed results across the continent.'],
                            ['name' => 'Governance Challenges', 'content' => 'Corruption, nepotism, weak rule of law, and the struggle for good governance in Africa.'],
                            ['name' => 'Conflict and State Failure', 'content' => 'Civil wars, failed states, and international intervention in cases like Somalia, Liberia, and Rwanda.'],
                        ],
                    ],
                    [
                        'name' => '7.3 The Cold War and Its Impact on Africa',
                        'description' => 'How superpower rivalry affected African politics, economies, and conflicts.',
                        'subtopics' => [
                            ['name' => 'Superpower Competition in Africa', 'content' => 'How the US and USSR backed rival regimes and rebel movements across the continent.'],
                            ['name' => 'Cold War-Driven Conflicts', 'content' => 'Angola, Mozambique, Ethiopia-Somalia, Congo, and other proxy wars fueled by superpower rivalry.'],
                            ['name' => 'Impact on African Development', 'content' => 'Military spending, arms flows, and political distortion caused by Cold War interference.'],
                        ],
                    ],
                    [
                        'name' => '7.4 The End of Apartheid in South Africa',
                        'description' => 'The dismantling of racial segregation in South Africa.',
                        'subtopics' => [
                            ['name' => 'The Apartheid System', 'content' => 'Racial classification, Bantustans, pass laws, and institutionalized discrimination from 1948 to 1994.'],
                            ['name' => 'Anti-Apartheid Movements', 'content' => 'The ANC, PAC, trade unions, international sanctions, and the role of Nelson Mandela.'],
                            ['name' => 'The Transition to Democracy', 'content' => 'Negotiations, the 1994 elections, and the establishment of a non-racial democracy.'],
                            ['name' => 'The Truth and Reconciliation Commission', 'content' => 'Post-apartheid justice, healing, and the challenge of national reconciliation.'],
                        ],
                    ],
                    [
                        'name' => '7.5 Pan-Africanism: From OAU to the African Union',
                        'description' => 'The movement for African unity and its institutional evolution.',
                        'subtopics' => [
                            ['name' => 'Origins of Pan-Africanism', 'content' => 'Early 20th-century intellectuals, the Pan-African Congresses, and the vision of African solidarity.'],
                            ['name' => 'Founding of the OAU (1963)', 'content' => 'The Organization of African Unity, its principles of sovereignty and non-interference.'],
                            ['name' => 'Transformation into the African Union (2002)', 'content' => 'The AU\'s expanded mandate of peace, security, governance, and economic integration.'],
                            ['name' => 'The African Continental Free Trade Area (AfCFTA)', 'content' => 'The vision for a single African market and its potential for continental economic transformation.'],
                        ],
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // UNIT 8: Post-1991 Ethiopia
            // ═══════════════════════════════════════════════════════
            [
                'title' => 'Unit 8: Post-1991 Developments in Ethiopia',
                'description' => 'The transitional government, the 1995 Constitution, and contemporary developments.',
                'topics' => [
                    [
                        'name' => '8.1 The Transitional Government of Ethiopia',
                        'description' => 'The period of transition from military rule to constitutional governance (1991–1995).',
                        'subtopics' => [
                            ['name' => 'The 1991 Conference and TGE Formation', 'content' => 'The establishing conference, the Transitional Charter, and the multi-party Transitional Government.'],
                            ['name' => 'The Eritrean Referendum and Independence (1993)', 'content' => 'The referendum that led to Eritrea\'s secession and its implications for Ethiopia.'],
                            ['name' => 'Economic Liberalization', 'content' => 'The shift from command economy to market-oriented economic policies.'],
                            ['name' => 'Constitutional Process', 'content' => 'The drafting and adoption of the 1995 Constitution and the establishment of ethnic federalism.'],
                        ],
                    ],
                    [
                        'name' => '8.2 Ethiopia after the 1995 Constitution',
                        'description' => 'The political system, economic growth, and challenges under the EPRDF.',
                        'subtopics' => [
                            ['name' => 'Ethnic Federalism and the State Structure', 'content' => 'The nine regional states, two chartered cities, and the federal-regional power dynamic.'],
                            ['name' => 'Economic Growth and the Developmental State', 'content' => 'High GDP growth rates, infrastructure expansion, and the state-led development model.'],
                            ['name' => 'Political Controversies and Opposition', 'content' => 'Electoral disputes, media restrictions, and tensions between the ruling party and opposition.'],
                            ['name' => 'The 2005 Elections and Aftermath', 'content' => 'The contested elections, post-election violence, and their impact on Ethiopian politics.'],
                        ],
                    ],
                    [
                        'name' => '8.3 Socio-Economic Issues: Key Developments and Challenges',
                        'description' => 'Major socio-economic trends and unresolved issues in contemporary Ethiopia.',
                        'subtopics' => [
                            ['name' => 'Poverty Reduction and MDGs/SDGs', 'content' => 'Progress on the Millennium Development Goals and ongoing challenges in meeting SDG targets.'],
                            ['name' => 'Youth Unemployment and Migration', 'content' => 'The "youth bulge," labor migration to the Middle East, and the brain drain challenge.'],
                            ['name' => 'Ethnic Tensions and National Cohesion', 'content' => 'Managing ethnic diversity, inter-communal conflicts, and the search for national unity.'],
                            ['name' => 'Infrastructure and Industrial Development', 'content' => 'Grand Ethiopian Renaissance Dam, industrial parks, and the ambition to become a manufacturing hub.'],
                        ],
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // UNIT 9: Indigenous Knowledge Systems
            // ═══════════════════════════════════════════════════════
            [
                'title' => 'Unit 9: Indigenous Knowledge Systems and Heritages of Ethiopia',
                'description' => 'Traditional knowledge, its characteristics, and its role in development.',
                'topics' => [
                    [
                        'name' => '9.1 Indigenous Knowledge: Definition and Unique Characteristics',
                        'description' => 'Understanding what constitutes indigenous knowledge and its distinctive features.',
                        'subtopics' => [
                            ['name' => 'Definition and Scope of Indigenous Knowledge', 'content' => 'Knowledge systems developed by local communities over generations, transmitted orally, and embedded in cultural practices.'],
                            ['name' => 'Sources of Indigenous Knowledge', 'content' => 'Oral traditions, rituals, folk tales, proverbs, songs, and everyday practices as repositories of knowledge.'],
                            ['name' => 'Characteristics of Indigenous Knowledge', 'content' => 'Holistic, community-based, experiential, intergenerational, and context-specific nature of traditional knowledge.'],
                            ['name' => 'Indigenous Knowledge vs. Modern Science', 'content' => 'Comparing epistemological approaches: empirical vs. experimental, oral vs. written, collective vs. individual.'],
                        ],
                    ],
                    [
                        'name' => '9.2 Indigenous Knowledge and Development',
                        'description' => 'How traditional knowledge contributes to modern development challenges.',
                        'subtopics' => [
                            ['name' => 'Indigenous Knowledge in Agriculture', 'content' => 'Traditional farming practices, crop selection, water management, and soil conservation techniques.'],
                            ['name' => 'Indigenous Knowledge in Medicine', 'content' => 'Traditional herbal medicine, healing practices, and their relevance to modern pharmaceutical research.'],
                            ['name' => 'Indigenous Knowledge in Environmental Conservation', 'content' => 'Community-based natural resource management, sacred groves, and traditional ecological practices.'],
                            ['name' => 'Preserving and Documenting Indigenous Knowledge', 'content' => 'Challenges of erosion, globalization, and methods for preserving and integrating indigenous knowledge with modern education.'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
