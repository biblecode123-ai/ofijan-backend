<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhySubTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // 1.1 Kinematics in One and Two Dimensions (topic_id=4001)
            ['id' => 501, 'topic_id' => 4001, 'name' => 'Displacement Vector', 'description' => 'Change in position represented as a vector quantity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 502, 'topic_id' => 4001, 'name' => 'Velocity Vector', 'description' => 'Rate of change of displacement; vector quantity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 503, 'topic_id' => 4001, 'name' => 'Acceleration Vector', 'description' => 'Rate of change of velocity; vector quantity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 504, 'topic_id' => 4001, 'name' => 'Uniformly Accelerated Motion', 'description' => 'Motion with constant acceleration in a straight line.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 505, 'topic_id' => 4001, 'name' => 'Projectile Motion', 'description' => 'Two-dimensional motion under constant gravitational acceleration.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 1.2 Particle Dynamics and Newton's Laws (topic_id=4002)
            ['id' => 506, 'topic_id' => 4002, 'name' => 'Force', 'description' => 'Push or pull that can cause acceleration of an object.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 507, 'topic_id' => 4002, 'name' => 'Mass', 'description' => 'Measure of an object\'s resistance to acceleration.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 508, 'topic_id' => 4002, 'name' => 'Newton\'s First Law', 'description' => 'Law of inertia: objects maintain constant velocity unless acted upon by a net force.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 509, 'topic_id' => 4002, 'name' => 'Newton\'s Second Law', 'description' => 'Net force equals mass times acceleration (F = ma).', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 510, 'topic_id' => 4002, 'name' => 'Newton\'s Third Law', 'description' => 'For every action force there is an equal and opposite reaction force.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 511, 'topic_id' => 4002, 'name' => 'Friction', 'description' => 'Force opposing relative motion between surfaces in contact.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 512, 'topic_id' => 4002, 'name' => 'Inclined Plane Problems', 'description' => 'Dynamics of objects on angled surfaces resolving forces parallel and perpendicular.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 513, 'topic_id' => 4002, 'name' => 'Tension and Strings', 'description' => 'Force transmitted through strings, cables or ropes under load.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 1.3 Circular Motion (topic_id=4003)
            ['id' => 514, 'topic_id' => 4003, 'name' => 'Uniform Circular Motion', 'description' => 'Circular motion at constant speed with centripetal acceleration.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 515, 'topic_id' => 4003, 'name' => 'Non-Uniform Circular Motion', 'description' => 'Circular motion with changing speed; both centripetal and tangential acceleration.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 516, 'topic_id' => 4003, 'name' => 'Centripetal Acceleration', 'description' => 'Acceleration directed toward the center of circular path.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 517, 'topic_id' => 4003, 'name' => 'Centripetal Force', 'description' => 'Net force directed toward the center causing circular motion.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 1.4 Work, Energy and Power (topic_id=4004)
            ['id' => 518, 'topic_id' => 4004, 'name' => 'Work by Constant Force', 'description' => 'Product of force and displacement in the direction of force.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 519, 'topic_id' => 4004, 'name' => 'Work by Variable Force', 'description' => 'Work done when force varies with position; requires integration.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 520, 'topic_id' => 4004, 'name' => 'Kinetic Energy', 'description' => 'Energy of motion; KE = (1/2)mv².', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 521, 'topic_id' => 4004, 'name' => 'Work-Energy Theorem', 'description' => 'Net work done equals change in kinetic energy.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 522, 'topic_id' => 4004, 'name' => 'Conservative Forces', 'description' => 'Forces where work is path-independent; gravitational and elastic forces.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 523, 'topic_id' => 4004, 'name' => 'Non-Conservative Forces', 'description' => 'Forces where work depends on path; friction and air resistance.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 524, 'topic_id' => 4004, 'name' => 'Gravitational Potential Energy', 'description' => 'Energy stored due to vertical position; PE = mgh.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 525, 'topic_id' => 4004, 'name' => 'Elastic Potential Energy', 'description' => 'Energy stored in deformed elastic materials; PE = (1/2)kx².', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 526, 'topic_id' => 4004, 'name' => 'Conservation of Mechanical Energy', 'description' => 'Total mechanical energy remains constant in absence of non-conservative forces.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 527, 'topic_id' => 4004, 'name' => 'Power', 'description' => 'Rate of doing work or energy transfer per unit time.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 1.5 Linear Momentum and Collisions (topic_id=4005)
            ['id' => 528, 'topic_id' => 4005, 'name' => 'Impulse', 'description' => 'Product of force and time interval; change in momentum.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 529, 'topic_id' => 4005, 'name' => 'Linear Momentum', 'description' => 'Product of mass and velocity; p = mv.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 530, 'topic_id' => 4005, 'name' => 'Conservation of Momentum', 'description' => 'Total momentum of an isolated system remains constant.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 531, 'topic_id' => 4005, 'name' => 'Elastic Collisions', 'description' => 'Collisions where both momentum and kinetic energy are conserved.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 532, 'topic_id' => 4005, 'name' => 'Inelastic Collisions', 'description' => 'Collisions where momentum is conserved but kinetic energy is not.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 533, 'topic_id' => 4005, 'name' => 'Two-Dimensional Collisions', 'description' => 'Collisions occurring in a plane with momentum components in both axes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 2.1 Fluid Statics (topic_id=4006)
            ['id' => 534, 'topic_id' => 4006, 'name' => 'Density', 'description' => 'Mass per unit volume of a substance.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 535, 'topic_id' => 4006, 'name' => 'Pressure in Fluids', 'description' => 'Force per unit area exerted by a fluid.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 536, 'topic_id' => 4006, 'name' => 'Pressure Variation with Depth', 'description' => 'Hydrostatic pressure increases linearly with depth in a fluid.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 537, 'topic_id' => 4006, 'name' => 'Pascal\'s Principle', 'description' => 'Pressure applied to an enclosed fluid is transmitted undiminished throughout.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 538, 'topic_id' => 4006, 'name' => 'Applications of Pascal\'s Principle', 'description' => 'Hydraulic lifts, brakes and presses.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 539, 'topic_id' => 4006, 'name' => 'Archimedes\' Principle', 'description' => 'Buoyant force equals weight of displaced fluid.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 540, 'topic_id' => 4006, 'name' => 'Buoyancy', 'description' => 'Upward force exerted by a fluid on submerged objects.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 2.2 Fluid Dynamics (topic_id=4007)
            ['id' => 541, 'topic_id' => 4007, 'name' => 'Ideal Fluids', 'description' => 'Incompressible, non-viscous fluids with steady, irrotational flow.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 542, 'topic_id' => 4007, 'name' => 'Streamline Flow', 'description' => 'Smooth, laminar flow where fluid particles follow non-intersecting paths.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 543, 'topic_id' => 4007, 'name' => 'Equation of Continuity', 'description' => 'A₁v₁ = A₂v₂ for incompressible fluid in steady flow.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 544, 'topic_id' => 4007, 'name' => 'Bernoulli\'s Equation', 'description' => 'Energy conservation for flowing fluids: P + ½ρv² + ρgh = constant.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 545, 'topic_id' => 4007, 'name' => 'Venturi Tube', 'description' => 'Device using Bernoulli effect to measure fluid flow rate.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 546, 'topic_id' => 4007, 'name' => 'Aerodynamic Lift', 'description' => 'Upward force on airfoils due to pressure difference from Bernoulli effect.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 3.1 Thermal Expansion and Thermometry (topic_id=4008)
            ['id' => 547, 'topic_id' => 4008, 'name' => 'Temperature', 'description' => 'Measure of average kinetic energy of particles in a substance.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 548, 'topic_id' => 4008, 'name' => 'Zeroth Law of Thermodynamics', 'description' => 'If two systems are in thermal equilibrium with a third, they are in equilibrium with each other.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 549, 'topic_id' => 4008, 'name' => 'Thermometers', 'description' => 'Devices that measure temperature using thermal expansion or electrical properties.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 550, 'topic_id' => 4008, 'name' => 'Temperature Scales', 'description' => 'Celsius, Fahrenheit and Kelvin temperature scales.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 551, 'topic_id' => 4008, 'name' => 'Linear Expansion', 'description' => 'Change in length of solids with temperature change; ΔL = αL₀ΔT.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 552, 'topic_id' => 4008, 'name' => 'Areal Expansion', 'description' => 'Change in area of solids with temperature change.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 553, 'topic_id' => 4008, 'name' => 'Volume Expansion', 'description' => 'Change in volume of substances with temperature change; ΔV = βV₀ΔT.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 3.2 Heat and Calorimetry (topic_id=4009)
            ['id' => 554, 'topic_id' => 4009, 'name' => 'Heat', 'description' => 'Energy transferred between systems due to temperature difference.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 555, 'topic_id' => 4009, 'name' => 'Internal Energy', 'description' => 'Total energy stored within a system from molecular motion and interactions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 556, 'topic_id' => 4009, 'name' => 'Specific Heat Capacity', 'description' => 'Heat required to raise temperature of unit mass by one degree.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 557, 'topic_id' => 4009, 'name' => 'Latent Heat', 'description' => 'Heat absorbed or released during phase change at constant temperature.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 558, 'topic_id' => 4009, 'name' => 'Calorimetry', 'description' => 'Measurement of heat transfer using calorimeters.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 3.3 Thermodynamics Laws and Processes (topic_id=4010)
            ['id' => 559, 'topic_id' => 4010, 'name' => 'First Law of Thermodynamics', 'description' => 'Energy conservation: ΔU = Q - W.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 560, 'topic_id' => 4010, 'name' => 'Isobaric Process', 'description' => 'Thermodynamic process at constant pressure.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 561, 'topic_id' => 4010, 'name' => 'Isochoric Process', 'description' => 'Thermodynamic process at constant volume.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 562, 'topic_id' => 4010, 'name' => 'Isothermal Process', 'description' => 'Thermodynamic process at constant temperature.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 563, 'topic_id' => 4010, 'name' => 'Adiabatic Process', 'description' => 'Thermodynamic process with no heat exchange.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 564, 'topic_id' => 4010, 'name' => 'Second Law of Thermodynamics', 'description' => 'Entropy of an isolated system always increases; heat flows from hot to cold.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 565, 'topic_id' => 4010, 'name' => 'Heat Engines', 'description' => 'Devices converting thermal energy into mechanical work.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 4.1 Oscillatory Motion (topic_id=4011)
            ['id' => 566, 'topic_id' => 4011, 'name' => 'Simple Harmonic Motion', 'description' => 'Periodic motion where restoring force is proportional to displacement.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 567, 'topic_id' => 4011, 'name' => 'Mass-Spring Systems', 'description' => 'SHM of a mass attached to a spring; period T = 2π√(m/k).', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 568, 'topic_id' => 4011, 'name' => 'Simple Pendulum', 'description' => 'SHM of a pendulum for small angles; period T = 2π√(L/g).', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 569, 'topic_id' => 4011, 'name' => 'Energy in SHM', 'description' => 'Kinetic and potential energy exchange during simple harmonic motion.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 4.2 Wave Motion (topic_id=4012)
            ['id' => 570, 'topic_id' => 4012, 'name' => 'Mechanical Waves', 'description' => 'Waves requiring a medium for propagation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 571, 'topic_id' => 4012, 'name' => 'Transverse Waves', 'description' => 'Waves where particle displacement is perpendicular to wave direction.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 572, 'topic_id' => 4012, 'name' => 'Longitudinal Waves', 'description' => 'Waves where particle displacement is parallel to wave direction.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 573, 'topic_id' => 4012, 'name' => 'Amplitude', 'description' => 'Maximum displacement from equilibrium in a wave.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 574, 'topic_id' => 4012, 'name' => 'Wavelength', 'description' => 'Distance between consecutive corresponding points of a wave.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 575, 'topic_id' => 4012, 'name' => 'Frequency', 'description' => 'Number of wave cycles per unit time.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 576, 'topic_id' => 4012, 'name' => 'Wave Speed', 'description' => 'Speed at which a wave propagates through a medium; v = fλ.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 577, 'topic_id' => 4012, 'name' => 'Superposition Principle', 'description' => 'When waves overlap, the resultant displacement is the sum of individual displacements.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 578, 'topic_id' => 4012, 'name' => 'Standing Waves', 'description' => 'Stationary wave pattern from interference of two identical waves traveling in opposite directions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 4.3 Optics (topic_id=4013)
            ['id' => 579, 'topic_id' => 4013, 'name' => 'Reflection of Light', 'description' => 'Bouncing of light rays from a surface; angle of incidence equals angle of reflection.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 580, 'topic_id' => 4013, 'name' => 'Refraction of Light', 'description' => 'Bending of light when passing between media of different optical density.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 581, 'topic_id' => 4013, 'name' => 'Snell\'s Law', 'description' => 'Relationship between angles and refractive indices: n₁sinθ₁ = n₂sinθ₂.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 582, 'topic_id' => 4013, 'name' => 'Total Internal Reflection', 'description' => 'Complete reflection of light at boundary when angle exceeds critical angle.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 583, 'topic_id' => 4013, 'name' => 'Mirrors', 'description' => 'Reflective surfaces forming images through reflection.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 584, 'topic_id' => 4013, 'name' => 'Thin Lenses', 'description' => 'Transparent optical elements focusing or diverging light through refraction.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 585, 'topic_id' => 4013, 'name' => 'Image Formation', 'description' => 'Process of creating real or virtual images by optical elements.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 586, 'topic_id' => 4013, 'name' => 'Ray Tracing', 'description' => 'Geometric method to determine image properties from optical systems.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 5.1 Electrostatics (topic_id=4014)
            ['id' => 587, 'topic_id' => 4014, 'name' => 'Electric Charge', 'description' => 'Fundamental property of matter causing electric force.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 588, 'topic_id' => 4014, 'name' => 'Coulomb\'s Law', 'description' => 'Force between two point charges: F = k|q₁q₂|/r².', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 589, 'topic_id' => 4014, 'name' => 'Electric Field', 'description' => 'Force per unit charge at a point in space.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 590, 'topic_id' => 4014, 'name' => 'Electric Potential', 'description' => 'Potential energy per unit charge at a point in an electric field.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 591, 'topic_id' => 4014, 'name' => 'Capacitors', 'description' => 'Devices storing electrical energy using separated charges.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 592, 'topic_id' => 4014, 'name' => 'Capacitance', 'description' => 'Ratio of charge to potential difference for a capacitor; C = Q/V.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 5.2 Current Electricity (topic_id=4015)
            ['id' => 593, 'topic_id' => 4015, 'name' => 'Electric Current', 'description' => 'Flow of electric charge through a conductor; I = ΔQ/Δt.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 594, 'topic_id' => 4015, 'name' => 'Ohm\'s Law', 'description' => 'Current through a conductor is proportional to voltage; V = IR.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 595, 'topic_id' => 4015, 'name' => 'Resistance', 'description' => 'Opposition to current flow measured in ohms.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 596, 'topic_id' => 4015, 'name' => 'Resistivity', 'description' => 'Intrinsic property of materials opposing current; R = ρL/A.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 597, 'topic_id' => 4015, 'name' => 'Series Circuits', 'description' => 'Components connected end-to-end with same current through each.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 598, 'topic_id' => 4015, 'name' => 'Parallel Circuits', 'description' => 'Components connected across common points with same voltage across each.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 599, 'topic_id' => 4015, 'name' => 'Kirchhoff\'s Rules', 'description' => 'Current law (junction rule) and voltage law (loop rule) for circuit analysis.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 5.3 Magnetism (topic_id=4016)
            ['id' => 600, 'topic_id' => 4016, 'name' => 'Magnetic Force', 'description' => 'Force on moving charges or current-carrying wires in magnetic fields.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 601, 'topic_id' => 4016, 'name' => 'Magnetic Fields', 'description' => 'Region around a magnet or current where magnetic forces act.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 602, 'topic_id' => 4016, 'name' => 'Charged Particles in Magnetic Fields', 'description' => 'Circular and helical motion of charged particles in uniform magnetic fields.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 603, 'topic_id' => 4016, 'name' => 'Electromagnetic Induction', 'description' => 'Generation of EMF by changing magnetic flux through a circuit.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 604, 'topic_id' => 4016, 'name' => 'Faraday\'s Law', 'description' => 'Induced EMF equals negative rate of change of magnetic flux.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 6.1 Applications in Health and Medical Sciences (topic_id=4017)
            ['id' => 605, 'topic_id' => 4017, 'name' => 'Biomechanics', 'description' => 'Application of mechanical principles to biological systems.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 606, 'topic_id' => 4017, 'name' => 'Forces on Joints', 'description' => 'Analysis of mechanical forces acting on skeletal joints.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 607, 'topic_id' => 4017, 'name' => 'Physics of Hearing', 'description' => 'Mechanical and wave principles of auditory system.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 608, 'topic_id' => 4017, 'name' => 'Physics of Vision', 'description' => 'Optical principles of the human visual system.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 609, 'topic_id' => 4017, 'name' => 'X-Ray Imaging', 'description' => 'Medical imaging using X-ray radiation and tissue absorption.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 610, 'topic_id' => 4017, 'name' => 'Ultrasound Imaging', 'description' => 'Medical imaging using high-frequency sound waves.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 611, 'topic_id' => 4017, 'name' => 'MRI Principles', 'description' => 'Magnetic resonance imaging using nuclear magnetic resonance.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 6.2 Applications in Earth, Space and Environmental Sciences (topic_id=4018)
            ['id' => 612, 'topic_id' => 4018, 'name' => 'Geophysics', 'description' => 'Physics of Earth including its structure and processes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 613, 'topic_id' => 4018, 'name' => 'Seismic Waves', 'description' => 'Elastic waves traveling through Earth from earthquakes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 614, 'topic_id' => 4018, 'name' => 'Earth\'s Internal Structure', 'description' => 'Layered structure of Earth: crust, mantle, outer and inner core.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 615, 'topic_id' => 4018, 'name' => 'Atmospheric Physics', 'description' => 'Physical processes and properties of Earth\'s atmosphere.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 616, 'topic_id' => 4018, 'name' => 'Greenhouse Effect', 'description' => 'Atmospheric trapping of infrared radiation warming the planet.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 617, 'topic_id' => 4018, 'name' => 'Astrophysics Fundamentals', 'description' => 'Physics of stars, galaxies and the universe.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 6.3 Applications in Electronics and Communication (topic_id=4019)
            ['id' => 618, 'topic_id' => 4019, 'name' => 'Semiconductors', 'description' => 'Materials with electrical conductivity between conductors and insulators.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 619, 'topic_id' => 4019, 'name' => 'P-N Junctions', 'description' => 'Interface between p-type and n-type semiconductors; basis of diodes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 620, 'topic_id' => 4019, 'name' => 'Operational Amplifiers', 'description' => 'High-gain differential voltage amplifiers used in signal processing.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 621, 'topic_id' => 4019, 'name' => 'Digital Logic Gates', 'description' => 'Basic building blocks of digital circuits performing Boolean operations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 622, 'topic_id' => 4019, 'name' => 'Transducers', 'description' => 'Devices converting one form of energy to another.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 623, 'topic_id' => 4019, 'name' => 'Signal Communication Systems', 'description' => 'Systems for transmitting and receiving information via electromagnetic signals.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('sub_topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'sub_topics'.");
    }
}
