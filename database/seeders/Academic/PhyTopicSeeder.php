<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhyTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 25 (Kinematics and Dynamics)
            ['id' => 4001, 'topic_name' => 'Kinematics in One and Two Dimensions', 'chapter_id' => 25, 'course_id' => 12, 'description' => 'Displacement, velocity, acceleration, uniformly accelerated motion and projectile motion.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4002, 'topic_name' => 'Particle Dynamics and Newton\'s Laws', 'chapter_id' => 25, 'course_id' => 12, 'description' => 'Force, mass, Newton\'s three laws, friction, inclined planes and tension.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4003, 'topic_name' => 'Circular Motion', 'chapter_id' => 25, 'course_id' => 12, 'description' => 'Uniform and non-uniform circular motion, centripetal acceleration and force.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4004, 'topic_name' => 'Work, Energy and Power', 'chapter_id' => 25, 'course_id' => 12, 'description' => 'Work by constant and variable forces, kinetic/potential energy, conservation and power.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4005, 'topic_name' => 'Linear Momentum and Collisions', 'chapter_id' => 25, 'course_id' => 12, 'description' => 'Impulse, momentum, conservation of momentum, elastic and inelastic collisions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 26 (Fluid Mechanics)
            ['id' => 4006, 'topic_name' => 'Fluid Statics', 'chapter_id' => 26, 'course_id' => 12, 'description' => 'Density, pressure, Pascal\'s principle, Archimedes\' principle and buoyancy.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4007, 'topic_name' => 'Fluid Dynamics', 'chapter_id' => 26, 'course_id' => 12, 'description' => 'Ideal fluids, continuity equation, Bernoulli\'s equation and applications.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 27 (Heat and Thermodynamics)
            ['id' => 4008, 'topic_name' => 'Thermal Expansion and Thermometry', 'chapter_id' => 27, 'course_id' => 12, 'description' => 'Temperature, zeroth law, thermometers, temperature scales and expansion.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4009, 'topic_name' => 'Heat and Calorimetry', 'chapter_id' => 27, 'course_id' => 12, 'description' => 'Heat, internal energy, specific heat capacity, latent heat and calorimetry.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4010, 'topic_name' => 'Thermodynamics Laws and Processes', 'chapter_id' => 27, 'course_id' => 12, 'description' => 'First and second laws, isobaric/isochoric/isothermal/adiabatic processes and heat engines.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 28 (Oscillations, Waves and Optics)
            ['id' => 4011, 'topic_name' => 'Oscillatory Motion', 'chapter_id' => 28, 'course_id' => 12, 'description' => 'Simple harmonic motion, mass-spring systems, simple pendulum and energy in SHM.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4012, 'topic_name' => 'Wave Motion', 'chapter_id' => 28, 'course_id' => 12, 'description' => 'Mechanical, transverse and longitudinal waves; wave properties, superposition and standing waves.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4013, 'topic_name' => 'Optics', 'chapter_id' => 28, 'course_id' => 12, 'description' => 'Reflection, refraction, Snell\'s law, mirrors, lenses and image formation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 29 (Electricity and Magnetism)
            ['id' => 4014, 'topic_name' => 'Electrostatics', 'chapter_id' => 29, 'course_id' => 12, 'description' => 'Electric charge, Coulomb\'s law, electric field, potential, capacitors and capacitance.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4015, 'topic_name' => 'Current Electricity', 'chapter_id' => 29, 'course_id' => 12, 'description' => 'Current, Ohm\'s law, resistance, resistivity, series/parallel circuits and Kirchhoff\'s rules.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4016, 'topic_name' => 'Magnetism', 'chapter_id' => 29, 'course_id' => 12, 'description' => 'Magnetic force and fields, charged particles in fields, electromagnetic induction and Faraday\'s law.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 30 (Cross-Disciplinary Applications)
            ['id' => 4017, 'topic_name' => 'Applications in Health and Medical Sciences', 'chapter_id' => 30, 'course_id' => 12, 'description' => 'Biomechanics, forces on joints, hearing, vision, X-ray, ultrasound and MRI.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4018, 'topic_name' => 'Applications in Earth, Space and Environmental Sciences', 'chapter_id' => 30, 'course_id' => 12, 'description' => 'Geophysics, seismic waves, Earth\'s structure, atmospheric physics, greenhouse effect and astrophysics.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4019, 'topic_name' => 'Applications in Electronics and Communication', 'chapter_id' => 30, 'course_id' => 12, 'description' => 'Semiconductors, P-N junctions, operational amplifiers, logic gates, transducers and signal communication.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'topics'.");
    }
}
