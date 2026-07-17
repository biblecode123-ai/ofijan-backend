<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade12PhysicsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Grade 12 Physics curriculum...');

        $course = DB::table('courses')->where('code', 'G12-NS-PHY')->first();
        if (!$course) {
            $this->command->error('Physics course (G12-NS-PHY) not found. Run PrimaryLevelSeeder first.');
            return;
        }
        $this->command->info("Found course: {$course->name} (id: {$course->id})");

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

        $this->command->info("Grade 12 Physics seeded: {$totalTopics} topics, {$totalSubtopics} subtopics.");
    }

    private function getCurriculumData(): array
    {
        return [
            [
                'title' => 'Unit 1: Thermodynamics',
                'description' => 'Temperature, heat, the laws of thermodynamics, kinetic theory, and heat engines.',
                'topics' => [
                    [
                        'name' => '1.1 Thermal Equilibrium and Definition of Temperature',
                        'description' => 'Foundational concepts of thermal physics.',
                        'subtopics' => [
                            ['name' => '1.1.1 Atomic Mass, Moles, and Avogadro\'s Number', 'content' => 'The mole concept, Avogadro\'s number (6.022×10²³), and converting between moles and number of particles.'],
                            ['name' => '1.1.2 The Zeroth Law of Thermodynamics', 'content' => 'If A is in thermal equilibrium with B, and B with C, then A is in equilibrium with C; basis for temperature measurement.'],
                            ['name' => '1.1.3 Absolute Scale of Temperature', 'content' => 'The Kelvin scale, absolute zero, and conversion between Celsius, Fahrenheit, and Kelvin.'],
                            ['name' => '1.1.4 Phase Diagrams, Triple Point, and Critical Point', 'content' => 'P-T diagrams showing solid, liquid, gas phases; the triple point where all phases coexist; and the critical point.'],
                        ],
                    ],
                    [
                        'name' => '1.2 Work, Heat, and the First Law of Thermodynamics',
                        'description' => 'Energy conservation in thermal systems.',
                        'subtopics' => [
                            ['name' => '1.2.1 Thermodynamic Processes (Isothermal, Isobaric, Isochoric, Adiabatic)', 'content' => 'Four special processes: constant temperature, constant pressure, constant volume, and no heat exchange.'],
                            ['name' => '1.2.2 p-V Diagrams and Work Calculation', 'content' => 'Work as the area under the curve on a p-V diagram; W = ∫p dV for various processes.'],
                            ['name' => '1.2.3 Internal Energy and Sign Conventions for Q and W', 'content' => 'ΔU = Q - W; conventions for heat added to the system and work done by the system.'],
                        ],
                    ],
                    [
                        'name' => '1.3 Kinetic Theory of Gases',
                        'description' => 'Microscopic model of ideal gases.',
                        'subtopics' => [
                            ['name' => '1.3.1 Assumptions of the Kinetic Theory of an Ideal Gas', 'content' => 'Random motion, negligible molecular volume, elastic collisions, and no intermolecular forces.'],
                            ['name' => '1.3.2 Derivation of Gas Pressure and Mean Kinetic Energy (PV = ⅓Nmv²rms)', 'content' => 'Deriving the pressure equation from molecular collisions and relating temperature to average kinetic energy.'],
                            ['name' => '1.3.3 Root-Mean-Square (rms) Speed of Molecules', 'content' => 'v_rms = √(3kT/m) or √(3RT/M); calculating molecular speeds at given temperatures.'],
                        ],
                    ],
                    [
                        'name' => '1.4 Second Law of Thermodynamics, Efficiency, and Entropy',
                        'description' => 'Irreversibility, entropy, and limits of heat engines.',
                        'subtopics' => [
                            ['name' => '1.4.1 Reversible and Irreversible Processes', 'content' => 'Idealized reversible processes vs. real irreversible processes; entropy increase in irreversible processes.'],
                            ['name' => '1.4.2 Mathematical Definition and Conceptual Logic of Entropy', 'content' => 'ΔS = ∫dQ_rev/T; entropy as a measure of disorder; the Second Law states total entropy always increases.'],
                        ],
                    ],
                    [
                        'name' => '1.5 Heat Engines and Refrigerators',
                        'description' => 'Practical applications of thermodynamic cycles.',
                        'subtopics' => [
                            ['name' => '1.5.1 The Carnot Cycle and Maximum Theoretical Efficiency', 'content' => 'The four-step Carnot cycle and its efficiency η = 1 - T_cold/T_hot as the maximum possible.'],
                            ['name' => '1.5.2 Coefficients of Performance for Refrigerators and Heat Pumps', 'content' => 'COP for refrigerators (Q_cold/W) and heat pumps (Q_hot/W); relationship to Carnot efficiency.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 2: Oscillations and Waves',
                'description' => 'Simple harmonic motion, wave mechanics, sound, and the Doppler effect.',
                'topics' => [
                    [
                        'name' => '2.1 Periodic Motion (Basic Concepts)',
                        'description' => 'The physics of oscillation.',
                        'subtopics' => [
                            ['name' => '2.1.1 Simple Harmonic Motion (SHM) Dynamics', 'content' => 'x(t) = A cos(ωt + φ); restoring force F = -kx; period, frequency, and amplitude relationships.'],
                            ['name' => '2.1.2 Energy in Simple Harmonic Motion (Potential vs. Kinetic)', 'content' => 'Total energy conservation in SHM; interchange between kinetic and potential energy during oscillation.'],
                            ['name' => '2.1.3 Damped and Forced Oscillations (Resonance)', 'content' => 'Damping effects on amplitude; forced oscillations at driving frequency; resonance when driving frequency matches natural frequency.'],
                        ],
                    ],
                    [
                        'name' => '2.2 Wave Motion',
                        'description' => 'Characteristics and behavior of waves.',
                        'subtopics' => [
                            ['name' => '2.2.1 Mathematical Representation of a Traveling Wave', 'content' => 'y(x,t) = A sin(kx - ωt + φ); wave number, angular frequency, wavelength, and wave speed.'],
                            ['name' => '2.2.2 Wave Speed, Reflection, and Refraction', 'content' => 'v = fλ; behavior at boundaries; Snell\'s law for wave refraction between media.'],
                            ['name' => '2.2.3 Interference, Superposition, and Standing Waves on Strings/Pipes', 'content' => 'Principle of superposition; constructive and destructive interference; nodes and antinodes in standing waves.'],
                        ],
                    ],
                    [
                        'name' => '2.3 Sound, Loudness, and the Human Ear',
                        'description' => 'Acoustic phenomena.',
                        'subtopics' => [
                            ['name' => '2.3.1 Speed of Sound in Different Media', 'content' => 'Speed of sound depends on medium density and elasticity; faster in solids, slower in gases.'],
                            ['name' => '2.3.2 Sound Intensity, Decibel Scale, and Loudness', 'content' => 'Intensity (W/m²), decibel level β = 10 log(I/I₀), and human perception of loudness.'],
                            ['name' => '2.3.3 The Doppler Effect Formulas', 'content' => 'f\' = f(v ± v_observer)/(v ∓ v_source); frequency shifts for moving source and/or observer.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 3: Wave Optics',
                'description' => 'Light as a wave: interference, diffraction, and Huygens\'s principle.',
                'topics' => [
                    [
                        'name' => '3.1 Wavefronts and Huygens\'s Principle',
                        'description' => 'The wave model of light.',
                        'subtopics' => [
                            ['name' => 'Wavefront Propagation', 'content' => 'Every point on a wavefront acts as a source of secondary spherical wavelets; the new wavefront is the envelope.'],
                        ],
                    ],
                    [
                        'name' => '3.2 Reflection and Refraction of Plane Wavefronts',
                        'description' => 'How light behaves at interfaces.',
                        'subtopics' => [
                            ['name' => 'Wavefront Model of Reflection and Refraction', 'content' => 'Using Huygens\'s construction to derive laws of reflection and refraction from wavefront geometry.'],
                        ],
                    ],
                    [
                        'name' => '3.3 Proof of the Laws of Reflection and Refraction using Huygens\'s Principle',
                        'description' => 'Rigorous derivation of optical laws.',
                        'subtopics' => [
                            ['name' => 'Geometric Proof of Reflection', 'content' => 'Angle of incidence equals angle of reflection derived from equal travel times on wavefronts.'],
                            ['name' => 'Snell\'s Law Derivation', 'content' => 'n₁ sin θ₁ = n₂ sin θ₂ derived from wavefront speed changes across media boundaries.'],
                        ],
                    ],
                    [
                        'name' => '3.4 Interference',
                        'description' => 'Superposition of light waves.',
                        'subtopics' => [
                            ['name' => '3.4.1 Conditions for Sustained Interference (Coherence)', 'content' => 'Coherent sources with constant phase difference are required for stable, observable interference patterns.'],
                        ],
                    ],
                    [
                        'name' => '3.5 Young\'s Double-Slit Experiment and Expression for Fringe Width',
                        'description' => 'The landmark experiment demonstrating wave nature of light.',
                        'subtopics' => [
                            ['name' => '3.5.1 Constructive and Destructive Path Interference Math', 'content' => 'Path difference = nλ for bright fringes, (n+½)λ for dark fringes; fringe width β = λD/d.'],
                        ],
                    ],
                    [
                        'name' => '3.6 Coherent Sources and Sustained Interference of Light',
                        'description' => 'Methods of creating coherent light sources.',
                        'subtopics' => [
                            ['name' => 'Methods of Producing Coherent Sources', 'content' => 'Division of wavefront (Young\'s slits) and division of amplitude (thin films) methods.'],
                        ],
                    ],
                    [
                        'name' => '3.7 Diffraction Due to a Single Slit and a Diffraction Grating',
                        'description' => 'Bending and spreading of light.',
                        'subtopics' => [
                            ['name' => 'Single Slit Diffraction Pattern', 'content' => 'Central bright fringe with diminishing side fringes; a sin θ = nλ for minima.'],
                            ['name' => 'Diffraction Grating', 'content' => 'Narrow, intense maxima; d sin θ = nλ; resolving power and applications in spectroscopy.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 4: Electrostatics',
                'description' => 'Electric charge, fields, potential, and capacitors.',
                'topics' => [
                    [
                        'name' => '4.1 Electric Charge and Coulomb\'s Law',
                        'description' => 'Fundamental electric interactions.',
                        'subtopics' => [
                            ['name' => '4.1.1 Electric Field Intensity Due to Point Charges', 'content' => 'E = kQ/r²; electric field as force per unit charge; superposition principle for multiple charges.'],
                            ['name' => '4.1.2 Electric Field Lines and Dipoles', 'content' => 'Visual representation of electric fields; field patterns of point charges, dipoles, and parallel plates.'],
                        ],
                    ],
                    [
                        'name' => '4.2 Electric Potential',
                        'description' => 'Energy aspects of electric fields.',
                        'subtopics' => [
                            ['name' => '4.2.1 Potential Energy vs. Electric Potential (V)', 'content' => 'Electric potential V = kQ/r; relationship between potential energy and potential; potential difference.'],
                            ['name' => '4.2.2 Equipotential Surfaces', 'content' => 'Surfaces of constant potential are always perpendicular to electric field lines; no work along equipotentials.'],
                        ],
                    ],
                    [
                        'name' => '4.3 Capacitors and Dielectrics',
                        'description' => 'Energy storage in electric fields.',
                        'subtopics' => [
                            ['name' => '4.3.1 Capacitance Calculation (Parallel Plates)', 'content' => 'C = ε₀A/d; capacitance depends on plate area, separation, and dielectric material.'],
                            ['name' => '4.3.2 Capacitors in Series and Parallel Configurations', 'content' => '1/C_total = 1/C₁ + 1/C₂ + ... for series; C_total = C₁ + C₂ + ... for parallel.'],
                            ['name' => '4.3.3 The Effect of Dielectrics on Energy Storage', 'content' => 'Inserting a dielectric increases capacitance by factor κ; effect on stored energy U = ½CV².'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 5: Steady Electric Current and Circuit Properties',
                'description' => 'Current, resistance, Kirchhoff\'s rules, and circuit measurement.',
                'topics' => [
                    [
                        'name' => '5.1 Basic Principles',
                        'description' => 'Foundation of current electricity.',
                        'subtopics' => [
                            ['name' => '5.1.1 Current Density, Drift Velocity, and Conductivity', 'content' => 'I = nAve (relationship between current and drift velocity); conductivity σ and resistivity ρ.'],
                        ],
                    ],
                    [
                        'name' => '5.2 Kirchhoff\'s Rules',
                        'description' => 'Analyzing complex circuits.',
                        'subtopics' => [
                            ['name' => '5.2.1 The Junction Rule (Conservation of Charge)', 'content' => 'ΣI_in = ΣI_out at any junction; charge cannot accumulate at a node.'],
                            ['name' => '5.2.2 The Loop Rule (Conservation of Energy)', 'content' => 'ΣV = 0 around any closed loop; sum of EMFs equals sum of potential drops.'],
                        ],
                    ],
                    [
                        'name' => '5.3 Measuring Instruments',
                        'description' => 'How electrical measurement devices work.',
                        'subtopics' => [
                            ['name' => '5.3.1 Ammeters and Voltmeters Internal Design', 'content' => 'Ammeters (low resistance, in series) vs. voltmeters (high resistance, in parallel); galvanometer conversion.'],
                        ],
                    ],
                    [
                        'name' => '5.4 The Wheatstone Bridge and the Potentiometer',
                        'description' => 'Precision measurement circuits.',
                        'subtopics' => [
                            ['name' => 'Balanced Wheatstone Bridge', 'content' => 'R₁/R₂ = R₃/R₄ at balance; used for precise resistance measurement.'],
                            ['name' => 'Potentiometer Principle', 'content' => 'Comparing EMFs using a null-deflection method; measuring unknown voltage without drawing current.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 6: Magnetism',
                'description' => 'Magnetic fields, forces on charges and conductors, and Earth\'s magnetism.',
                'topics' => [
                    [
                        'name' => '6.1 Concepts of a Magnetic Field',
                        'description' => 'The nature and representation of magnetic fields.',
                        'subtopics' => [
                            ['name' => 'Magnetic Field Lines and Magnetic Flux Density', 'content' => 'B-field direction, field line patterns of bar magnets and solenoids; Tesla as unit of B.'],
                        ],
                    ],
                    [
                        'name' => '6.2 The Earth and Magnetic Fields',
                        'description' => 'Earth as a magnetic body.',
                        'subtopics' => [
                            ['name' => 'Geomagnetic Field', 'content' => 'Earth\'s magnetic poles, magnetic declination, dip angle, and the geomagnetic field pattern.'],
                        ],
                    ],
                    [
                        'name' => '6.3 Motion of Charged Particles in a Magnetic Field',
                        'description' => 'How magnetic forces affect moving charges.',
                        'subtopics' => [
                            ['name' => '6.3.1 Magnetic Force (Lorentz Force) on Moving Charges', 'content' => 'F = qv × B; force perpendicular to both velocity and field; circular motion of charged particles.'],
                        ],
                    ],
                    [
                        'name' => '6.4 Magnetic Force on Current-Carrying Conductors',
                        'description' => 'Forces on wires in magnetic fields.',
                        'subtopics' => [
                            ['name' => '6.4.1 Forces on Straight Wires, Circular Loops, and Solenoids', 'content' => 'F = BIL sin θ for a straight wire; force on loops creates torque; solenoid field B = μ₀nI.'],
                        ],
                    ],
                    [
                        'name' => '6.5 Ampere\'s Law and Its Application',
                        'description' => 'Relating magnetic fields to electric currents.',
                        'subtopics' => [
                            ['name' => 'Ampere\'s Circuital Law', 'content' => '∮B·dl = μ₀I_enclosed; calculating B fields for symmetric current distributions (long wire, solenoid, toroid).'],
                        ],
                    ],
                    [
                        'name' => '6.6 Earth\'s Magnetism',
                        'description' => 'Magnetic properties of the Earth.',
                        'subtopics' => [
                            ['name' => 'Geomagnetic Poles and Magnetic Declination', 'content' => 'Difference between geographic and magnetic poles; declination, inclination, and horizontal component of Earth\'s field.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 7: Electromagnetic Induction and A.C. Circuits',
                'description' => 'Faraday\'s law, Lenz\'s law, AC generators, transformers, and RLC circuits.',
                'topics' => [
                    [
                        'name' => '7.1 Phenomena of Electromagnetic Induction',
                        'description' => 'Generating electricity from changing magnetic fields.',
                        'subtopics' => [
                            ['name' => '7.1.1 Magnetic Flux, Faraday\'s Law, and Lenz\'s Law', 'content' => 'ε = -dΦ_B/dt; induced EMF opposes the change in flux (Lenz\'s law); direction determination.'],
                            ['name' => '7.1.2 Motional Electromotive Force (emf)', 'content' => 'ε = BLv for a conductor moving through a magnetic field; EMF induced by motion.'],
                        ],
                    ],
                    [
                        'name' => '7.2 Alternating Current (A.C.) Generator and Transformers',
                        'description' => 'Generating and transforming AC power.',
                        'subtopics' => [
                            ['name' => 'AC Generator Principle', 'content' => 'Rotating coil in a magnetic field produces sinusoidal EMF; ε = NBAω sin(ωt).'],
                            ['name' => 'Transformer Theory', 'content' => 'V_s/V_p = N_s/N_p; step-up and step-down transformers; ideal transformer power conservation.'],
                        ],
                    ],
                    [
                        'name' => '7.3 Alternating Current (A.C.)',
                        'description' => 'Behavior of AC in different circuit components.',
                        'subtopics' => [
                            ['name' => '7.3.1 Pure Resistor, Inductor, and Capacitor A.C. Networks', 'content' => 'Phase relationships: V and I in phase (resistor), I lags V by 90° (inductor), I leads V by 90° (capacitor).'],
                            ['name' => '7.3.2 Series RLC Circuits and Impedance (Z)', 'content' => 'Z = √(R² + (X_L - X_C)²); phase angle; voltage and current relationships in RLC circuits.'],
                        ],
                    ],
                    [
                        'name' => '7.4 Power in A.C. Circuits',
                        'description' => 'Energy delivery in AC systems.',
                        'subtopics' => [
                            ['name' => '7.4.1 Power Factors and Resonance in RLC Circuits', 'content' => 'P = VI cos φ (power factor = cos φ); resonance when X_L = X_C, impedance is minimum, current is maximum.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 8: Atomic Physics',
                'description' => 'Dual nature of matter, atomic models, and nuclear physics.',
                'topics' => [
                    [
                        'name' => '8.1 Dual Nature of Matter and Radiation',
                        'description' => 'Wave-particle duality.',
                        'subtopics' => [
                            ['name' => '8.1.1 Photoelectric Effect Einstein Equation', 'content' => 'E = hf = φ + KE_max; photons as particles of light; threshold frequency and work function.'],
                            ['name' => '8.1.2 De Broglie Wavelength', 'content' => 'λ = h/p = h/mv; every moving particle has an associated wavelength; electron diffraction.'],
                        ],
                    ],
                    [
                        'name' => '8.2 Atoms and Nuclei',
                        'description' => 'Atomic structure and nuclear phenomena.',
                        'subtopics' => [
                            ['name' => '8.2.1 Rutherford and Bohr Models of the Atom', 'content' => 'Rutherford\'s nuclear model from alpha scattering; Bohr\'s quantized orbits explaining hydrogen spectrum.'],
                            ['name' => '8.2.2 Nuclear Properties, Radioactivity Alpha/Beta/Gamma Decay', 'content' => 'Nuclear composition, stability, and three types of radioactive decay with their characteristics.'],
                            ['name' => '8.2.3 Binding Energy, Mass Deficit, Fission, and Fusion', 'content' => 'E = mc²; binding energy curve; nuclear fission (splitting heavy nuclei) and fusion (combining light nuclei).'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
