<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CivilEngineeringModelExitExamQuestionsSeeder extends Seeder
{
    public function run(): void
    {

            $questions = [
                ['text' => 'Select the behavior of Stress-Strain curve for low concrete grade', 'options' => ['Sharper the peak of the curve', 'High failure strain', 'Less failure strain', 'The Behavior cannot be affected by the strength of the concrete'], 'answer' => 2],
                ['text' => 'Which of the following design philosophy uses factor of safety for materials and loads?', 'options' => ['Working Stress Method', 'Ultimate Load Method', 'Limit state Design Method', 'Working Stress & Ultimate Load Method'], 'answer' => 2],
                ['text' => 'A RC beam with 250 mm width and 400mm effective depth is provided with 8 mm – 2 legged stirrups at 150 mm c/c spacing at a particular section. Calculate the shear resistance at that particular section. If the shear capacity of the concrete is 30.58kN and steel having fyd = 300MPa is used.', 'options' => ['51kN', '28kN', '81kN', '111kN'], 'answer' => 3],
                ['text' => 'Which type of beam is selected when the depth of the beam is limited by the architect', 'options' => ['Singly reinforced', 'T beam', 'Doubly reinforced', 'Inverted L beam'], 'answer' => 2],
                ['text' => 'When moment redistribution at the interior supports of a slab is done the sum of distribution factors of all the members meeting at any joint is always', 'options' => ['Zero', 'Equal', 'Less than 1', 'Equal to 1'], 'answer' => 3],
                ['text' => 'As per EBCS which one of the following statements is not correct about the curtailment of positive reinforcement in a continuous member?', 'options' => ['Minimum two bards should extend throughout.', 'At least one third bards should extend into the support for a ¾ rd development of length.', 'Cut-off bars shall extend for a distance not less than effective depth of the member beyond theoretical cut-off point.', 'Cut-off bars shall extend for a distance not less than 12 times the bar diameter beyond theoretical cut-off point.'], 'answer' => 1],
                ['text' => 'The length between points of inflection of columns is', 'options' => ['Span length', 'Face to face length', 'Center to center length', 'Effective buckling length'], 'answer' => 3],
                ['text' => 'Second order effect is considered for', 'options' => ['Braced columns', 'Slender column', 'Short columns', 'Circular column'], 'answer' => 1],
                ['text' => 'Which of the following is NOT advantage of applying flat slabs?', 'options' => ['Maximum depth', 'Flexibility in design layout', 'Increased speed of construction', 'Flat soffit'], 'answer' => 0],
                ['text' => 'Plastic hinges will not be formed at a points of', 'options' => ['Maximum shear', 'Supports', 'Under concentrated loads', 'Maximum bending moment'], 'answer' => 0],
                ['text' => 'Which one of the following is applicable when the shape of slabs is irregular, there is presence of openings and having varied support conditions?', 'options' => ['Direct Design Method', 'Strip Method', 'Equivalent Frame Method', 'Yield Line Method'], 'answer' => 3],
                ['text' => 'Which one of the following is not the reason behind commonly using rolled steel I-sections as beams?', 'options' => ['large moment of inertia with less cross-sectional area', 'large moment of resistance as compared to other section', 'greater lateral stability', 'Low Mass to volume ratio'], 'answer' => 3],
                ['text' => 'For structural collapse and structural component failure during design of steel structures, which limit state category is applied?', 'options' => ['Load factor method', 'Ultimate limit state', 'Permissible stress design method', 'Serviceability limit state'], 'answer' => 1],
                ['text' => 'The most economical section for a column, is', 'options' => ['rectangular', 'solid round', 'flat strip', 'tubular section'], 'answer' => 3],
                ['text' => 'Web crippling generally occurs at the point where', 'options' => ['bending moment is maximum', 'shearing force is minimum', 'concentrated loads act', 'deflection is maximum'], 'answer' => 2],
                ['text' => 'Select the true statement about beam-column members', 'options' => ['They only resist flexural actions', 'Are inclined members', 'They only resist axial actions', 'They resist both Flexural ad axial actions'], 'answer' => 3],
                ['text' => 'Strength of bolt is', 'options' => ['minimum of shear strength and bearing capacity of bolt', 'maximum of shear strength and bearing capacity of bolt', 'shear strength of bolt', 'bearing capacity of bolt'], 'answer' => 0],
                ['text' => 'What design state must be considered to limit crack growth under repetitive loads to prevent fracture during the design life of the bridge?', 'options' => ['Service limit state', 'Extreme event limit state', 'Fatigue and Fracture limit State', 'Strength limit state'], 'answer' => 2],
                ['text' => 'Which one of the following is not a requirement for bridge site selection', 'options' => ['reasonably straight approach roads', 'minimum disturbing influence of larger tributaries', 'permits parallel crossing as possible', 'well defined banks'], 'answer' => 2],
                ['text' => 'For Which loads do you consider dynamic load allowance factor', 'options' => ['Design Truck', 'Design lane load', 'Pedestrian load', 'Dead load of wearing surface'], 'answer' => 0],
                ['text' => 'Which is true about loading on Bridge?', 'options' => ['Wind load consideration in Small and low bridge', 'Add dynamic effect to Pedestrian load', 'Avoid dynamic effect to Design Truck load', 'Wind load consideration in Longer span bridge'], 'answer' => 3],
                ['text' => 'The governing action effect which is observed only in Box-Girder bridge is', 'options' => ['Bending Moment', 'Torsion', 'Shear Force', 'Axial Force'], 'answer' => 1],
                ['text' => 'What is the roll of Bearing in bridge structure?', 'options' => ['Accommodate relative movements between superstructure and substructure', 'It is a wall constructed on both sides of the abutment to support it', 'As a communication Route', 'Retains lateral earth pressure'], 'answer' => 0],
                ['text' => 'Which one of the following is NOT the behavior of a beam cross section having larger plastic moment and elastic moment ratio?', 'options' => ['Longer warning before collapse', 'High ductility', 'Greater deflection at collapse', 'Low Ductility'], 'answer' => 3],
                ['text' => 'Which statement is not true about a strong band', 'options' => ['It is an internal beam usually having the same depth as the remainder of the slab', 'Contains less concentration of reinforcement', 'It is a strip at unsupported edge', 'It acts as a support at the edge of opening'], 'answer' => 1],
                ['text' => 'Which of the following factors does not influence earthquake resistance design?', 'options' => ['geographical location of structure', 'wind of location', 'site soil', 'strength of structure'], 'answer' => 1],
                ['text' => 'Structures should be designed such that: -', 'options' => ['Minor and frequent earthquakes can collapse the structure', 'Moderate earthquakes can cause damage to the structure', 'Major earthquakes should not cause any damage to the structure and the structure should be functional', 'Minor earthquake should not cause any damage to the structure and the structure should be functional'], 'answer' => 3],
                ['text' => 'Identify the correct wind load transferring system of a building?', 'options' => ['Truss- Purlins-Roof-Girder', 'Roof-Truss-Purlins-Girder', 'Roof-Purlins-Truss-Girder', 'Roof-Girder-Purlins-Truss'], 'answer' => 2],
                ['text' => 'Which of the following load combination is not possible?', 'options' => ['Dead load + imposed load + wind load', 'Dead load + imposed load + earthquake load', 'Dead load + wind load + earthquake load', 'Dead load + imposed load'], 'answer' => 2],
                ['text' => 'The following criteria should not be considered when selecting the Highway alignment and locating the route.', 'options' => ['The alignment should be economical', 'The alignment between two terminal control points should be short', 'Obstructions such as cemeteries, places of worship, and archaeological and historical monuments should be steered through.', 'The location should pass through agricultural land and national parks.'], 'answer' => 3],
                ['text' => 'Road is designed for a speed of 80 km/h on a horizontal curve with a superelevation of 8%. If the coefficient of side friction is 0.1, Determine the minimum radius of the curve in meters required for safe vehicular movement.', 'options' => ['280', '340', '320', '179'], 'answer' => 0],
                ['text' => 'An existing road has a 200m long vertical curve, which connects an initial grade of +2.0% & a final grade of -3.0% intersecting at PVI station 2+100 an elevation of 2500. With these given parameters, which of the following is NOT true about the point of vertical curvature (PVC) and point of vertical tangency (PVT)?', 'options' => ['The station of PVC is 2+000', 'The elevation of PVC is 2498.0m', 'The Station of PVT is 2+200', 'The elevation of PVT is 2502.0m'], 'answer' => 3],
                ['text' => 'An existing road has a 200m long vertical curve which connects an initial grade of -2.0% & a final grade of +3.0% intersecting at PVI station 2+100 and elevation of 2500. With these given parameters, which of the following is NOT true about the point of vertical curvature (PVC) and point of vertical tangency (PVT)?', 'options' => ['The station of PVC is 2+000', 'The elevation of PVC is 2498.0m', 'The Station of PVT is 2+200', 'The elevation of PVT is 2503.0m'], 'answer' => 1],
                ['text' => 'The overhaul volume of 7200m3 is to be overhauled at an average overhaul distance of 2400m with a contract rate of 10 birr/(m3-km). What is the overhauling cost of the earthwork?', 'options' => ['172,800 birr', '17,280 birr', '172,800,000 birr', '72,000 birr'], 'answer' => 2],
                ['text' => 'Which is NOT the possible solution to improve safety at a given intersection?', 'options' => ['Separating the points of conflict', 'Increasing the area of conflict', 'Keeping it simple and visible', 'Reducing the points of conflict'], 'answer' => 1],
                ['text' => '______________ is defined as the excessive accumulated vertical deformation of pavement along the wheel path due to repeated traffic loading.', 'options' => ['Thermal cracking', 'Faulting failure', 'Fatigue cracking', 'Rutting'], 'answer' => 3],
                ['text' => 'A plate-loading test using a plate of 305mm diameter was performed on the surface of the subgrade. A total load of 40kN was applied & a deflection of 2.54mmm was measured. Assuming that the subgrade has a Poison’s ratio of 0.5, determine the elastic modulus of the subgrade. Use surface deflection, 𝝎𝒐 = 𝝅(𝟏ି𝒗𝟐)/𝟐𝑬 𝒒𝒂', 'options' => ['47.4 MPa', '32.4 MPa', '45.5 Mpa', '54.1 Mpa'], 'answer' => 2],
                ['text' => 'Which percentage of Aggregate Impact Test (AIT) is more suitable for surface-course construction if you’re a material engineer on a road project?', 'options' => ['10%', '35%', '22%', '40%'], 'answer' => 0],
                ['text' => 'The following diagram shows the aggregate gradation of different aggregates. Label letters b, c, and d, respectively.', 'options' => ['Uniformly graded, Gap graded, and Open-graded', 'Well-graded, Gap graded, and Open-graded', 'Uniformly graded, Gap graded, and well graded', 'Gap-graded, Open-graded, and uniformly graded'], 'answer' => 0],
                ['text' => 'Which construction sequences can be argued to be the convenient procedure from the upward sub-base layer?', 'options' => ['Prime coat, granular base, dense bituminous macadam, tack coat, and dense asphalt concrete', 'Granular base, prime coat, dense bituminous macadam, tack coat, and dense asphalt concrete', 'Tack coat, granular base, prime coat, dense bituminous macadam, and dense asphalt concrete', 'Granular base, tack coat, dense bituminous macadam, prime coat, and dense asphalt concrete'], 'answer' => 1],
                ['text' => 'What should be the number of cumulative equivalent standard axles (ESAs) that need to be considered in the structural design of this highway?', 'options' => ['9 Million', '3.8 Million', '15 Million', '33.28 Million'], 'answer' => 2],
                ['text' => 'During the cost-benefit analysis of Transport projects, financial analysis involves .......', 'options' => ['Analyzing projects from the perspective of social benefit as a whole.', 'Assessing disturbance to the wildlife and population displacement.', 'Measuring all the effects of the project on the cash flow', 'Analysis of ecological effects of projects on the topography'], 'answer' => 2],
                ['text' => 'Six vehicles pass a 300-m highway segment in periods of 10, 12, 10, 15, 12, and 15 seconds, respectively. The time mean speed, ut is_____________', 'options' => ['90 km/hr', '24.39 km/hr', '25 km/hr', '87.57 km/hr'], 'answer' => 0],
                ['text' => 'If the model that describes the relationship between space mean speed, us (in km/hr), and density, k (in veh/km) on a highway segment is given as us = 120 -3*k (Which of the following is NOT true about the model?', 'options' => ['Mean free speed is 120 km/hr', 'Jam density is 40 veh/km', 'Density at maximum flow is 20 veh/km', 'Maximum flow rate is 360 veh/hr'], 'answer' => 3],
                ['text' => 'The following values of PTSF and ATS have been determined based on the analysis of Two roadway segments. Segment 1: PTSF 35%, ATS 51 mi/h. Segment 2: PTSF 50%, ATS 56 mi/h. Determine the LOS if the roadway segments are Class I by using Table 1', 'options' => ['B and B', 'A and A', 'A and B', 'B and A'], 'answer' => 0],
                ['text' => 'Which of the following is not a category of Traffic markings?', 'options' => ['Vertical Markings', 'Transverse markings', 'Longitudinal markings', 'Object markers'], 'answer' => 0],
                ['text' => 'If the traffic volume on a highway in 2020 is 7981 vehicles per day, with a predicted annual growth rate of 5%. What will be the traffic volume (vehicles per day) in the year 2030?', 'options' => ['10,500', '13,000', '15,000', '12,000'], 'answer' => 1],
                ['text' => 'Which of the following test is used to measure the workability of concrete?', 'options' => ['Compacting Factor', 'Compressive strength test', 'Specific gravity and water absorption test', 'Fininess test'], 'answer' => 0],
                ['text' => 'Which of the following is the material has the highest strength weight ratio?', 'options' => ['Steel', 'Masonry', 'Concrete', 'Wood'], 'answer' => 0],
                ['text' => 'From the standpoint of the economy in cement for a given water cement ratio, which aggregate shape is preferable to use in concrete?', 'options' => ['Angular', 'Elongated', 'Flaky', 'Rounded'], 'answer' => 3],
                ['text' => 'Which one of the following cement type is used for the construction of Sewage and Water treatment plant?', 'options' => ['Sulphate Resisting Cement', 'Quick Setting Cement', 'Low Heat Cement', 'Rapid hardening Cement'], 'answer' => 0],
                ['text' => 'Which of the following is a technique used to prevent segregation in concrete making process?', 'options' => ['High water cement ratio', 'Expel entrapped air', 'Using gap graded aggregate', 'Throw concrete from a height'], 'answer' => 1],
                ['text' => 'Given the following information for Aggregates Weights: Wagg=1000, WOD=980.4, WSSD=1009.8, WSSD(in water)=652. The bulk specific gravity (SSD) of the aggregate is:', 'options' => ['2.74', '2.63', '2.51', '2.82'], 'answer' => 3],
                ['text' => 'A local swelling of a finished plastered wall.', 'options' => ['Cracking', 'Blistering', 'Dubbing', 'Hacking'], 'answer' => 1],
                ['text' => 'Which one of the following statement in NOT correct about building element.', 'options' => ['Combined footings are frequently used to support loads which are close to property line.', 'The primary function of floor is to provide a level surface with sufficient strength to support the imposed loads of people and furniture.', 'The location of door should be located on the center of the length of a wall.', 'Roofs are strong visual elements in a building and thus affect the aesthetic beauty of a building.'], 'answer' => 2],
                ['text' => 'Choose the best formwork type to be re used in large number for good finish.', 'options' => ['Aluminum', 'Plywood', 'Fiber glass', 'Steel'], 'answer' => 2],
                ['text' => 'After how many stairs is a landing provided in public residential places.', 'options' => ['18', '12', '20', '15'], 'answer' => 1],
                ['text' => 'Which drawing type is used to show the design materials, dimensions, and final appearance of the exterior of a building?', 'options' => ['Elevation plan', 'Floor plan', 'Site plan', 'Section plan'], 'answer' => 0],
                ['text' => 'Chose the recommended foundation type, where a large spacing between two columns creates a situation where a continuous footing is uneconomical due to the usage of large quantity of concrete.', 'options' => ['Combined footing', 'Strap footing', 'Mat foundation', 'Strip foundation'], 'answer' => 1],
                ['text' => 'Which one of the following is NOT one of the functions of management based on Henry Fayol’s classification?', 'options' => ['Leading', 'Actuating', 'Planning', 'Staffing'], 'answer' => 1],
                ['text' => 'Project X is expected to finish within 60 working days having a predetermined supervision at 30th day with a status of 50% completion. But the status of the project at 30th day is 40%. What will be the total project duration if the remaining work continues with the same progress?', 'options' => ['48 days', '75 days', '65 days', '70 days'], 'answer' => 1],
                ['text' => 'If D is the duration, ES and EF are the earliest start and finish, LS and LF are latest start and latest finish time, and TF and FF are total float and free float, then the following relation is NOT true.', 'options' => ['TFi = LSi – ESi', 'LFi= Min (LSi+1)', 'FFi = Max (ESi+1) - EFi', 'LSi= LFi -Di'], 'answer' => 2],
                ['text' => 'In quality management system the correct cycle to improve quality is?', 'options' => ['Plan-Check-Do-Act', 'Check-Plan-Do-Act', 'Plan-Do-Check-Act', 'Check-Plan-Act-Do'], 'answer' => 2],
                ['text' => 'Which step comes first in risk management process of construction projects', 'options' => ['Identify the risks', 'Analyze the risks', 'Treat the risks', 'Establish the context'], 'answer' => 3],
                ['text' => 'Which one of the following is true about safety risk?', 'options' => ['Safety risks affects people by exposure to hazard', 'In safety risk the results of an accident are immediate', 'Safety risk is often a hidden danger', 'Safety risks is often difficult to assess'], 'answer' => 1],
                ['text' => 'Chose the correct statement.', 'options' => ['The main difference between specification and drawing is that specification should generally show dimensions, extents, size, shape, and location of component parts.', 'Manufacturer’s specifications are intended to be used as reference standard in the construction of a project.', 'All dimensions should be measure to the nearest 0.01m.', 'Centre line method are suitable only when the cross sections of all walls are unequal'], 'answer' => 2],
                ['text' => 'In preparing cement concrete by volume the most commonly used size of the wooden box used to measure aggregate in Ethiopia is.', 'options' => ['35cm x 25cm x 40cm', '18cm x 40cm x 50cm', '40cm x 25cm x 30cm', '35cm x 30cm x 40cm'], 'answer' => 1],
                ['text' => 'How much volume of coarse aggregate in meter cube is needed if volume batching is used and the concrete mix ratio is 1:2:5 for one bag of cement?', 'options' => ['0.07', '0.105', '0.175', '0.35'], 'answer' => 2],
                ['text' => 'A Forman is supervising the concrete works in addition to masonry works, excavation and backfill by distributing his equivalent time to those tasks in a daily basis. How much is his utilization factor in concrete work?', 'options' => ['50%', '20%', '25%', '75%'], 'answer' => 2],
                ['text' => 'A concrete work consumes a daily labor cost of birr 18,000 and daily equipment cost of birr 15,000 including all overhead costs, profits and VAT. If the productivity for labor and equipment are 10 and 15 in cubic meters per day respectively, what will be the cost to fill 40 cubic meters of concrete?', 'options' => ['Birr 2,500', 'Birr 3,400', 'Birr 2,100', 'Birr 2,800'], 'answer' => 3],
                ['text' => 'Which one of the following element of contract describes the willingness of parties to enter in to a legally binding agreement?', 'options' => ['Consent', 'Capacity', 'Form', 'Object of contract.'], 'answer' => 0],
                ['text' => 'Laboratory test is conducted according to UCSC and it is found that more than 35% of materials is smaller than sieve #200 with liquid limit greater than 50. Which of the following describes the soil type correctly.', 'options' => ['MH', 'CL', 'ML', 'CH'], 'answer' => 0],
                ['text' => 'A clay layer 3.66m thick rests beneath a deposit of submerged sand is 7.92m thick the top of the sand is located 3.05m below the surface of a lake. The saturated unit weight of the sand is 19.62KN/m3. The total vertical pressure and the effective vertical pressure at mid height of the clay layer respectively;', 'options' => ['218.9 kN/m2 and 93.3 kN/m2', '2189 kN/m2 and 933 kN/m2', '21.89 kN/m2 and 9.33 N/m2', '2.189 kN/m2 and 0.933 kN/m2'], 'answer' => 0],
                ['text' => 'Predict the degree of saturation of 75 mm diameter and 150 mm high clay specimen with a mass of 1392.5g. When it is dried, the mass becomes 1196.5g. Assume the specific gravity of the soil grains is 2.70.', 'options' => ['18.06%', '89.5%', '80.6%', '76.05%'], 'answer' => 1],
                ['text' => 'Assume that the soil mass is 10cm, thick 5cm high, and 14cm long that the head loss is 12cm and that k=10-3 cm/s. what is the total seepage', 'options' => ['0.43cm3/s', '0.58cm3/s', '0.86cm3/s', '0.24cm3/s'], 'answer' => 0],
                ['text' => 'Of the following which one is not correct?', 'options' => ['The process by which an increase in stress causes water to flow out of the soil accompanied by volume reduction is referred to as consolidation.', 'Soils of very low permeability (clays of high plasticity), there may be significant consolidation during construction and application of load to the foundation.', 'Compaction does not involve any removal of water from the soil.', 'Consolidation is a process that occurs in clays and silts.'], 'answer' => 1],
                ['text' => 'A laboratory consolidation test on a normally consolidated clay showed the following results: Stress 140 -> 0.92, 212 -> 0.86. The specimen tested was 25.4 mm in thickness and drained on both sides. The expected maximum primary consolidation settlement in the field is:', 'options' => ['78.5 mm', '87.5 mm', '75.8 mm', '57.8 mm'], 'answer' => 1],
                ['text' => 'Which of the following is not true about stress in a soil from surface load.', 'options' => ['Stress decrease in depth', 'Stress increase in radius for constant depth', 'Stress decrease in radius for constant depth', 'Stress in a soil depends on poisons ratio of soil'], 'answer' => 1],
                ['text' => 'The most appropriate tri-axial test to assess the long-term stability of an excavated clay soil is', 'options' => ['Unconfined compression test', 'Consolidated drained test', 'Unconsolidated undrained test', 'Consolidated undrained test'], 'answer' => 1],
                ['text' => 'Terzaghi\'s general bearing capacity formula for a strip footing (C Nc + q Nq + 0.5 BγNγ) gives', 'options' => ['Safe bearing capacity', 'Net safe bearing capacity', 'Net ultimate bearing capacity', 'Ultimate bearing capacity'], 'answer' => 3],
                ['text' => 'What is the total active thrust on a vertical wall 5m high retaining a sand of unit weight 17 kN/m3 for which the effective angle of internal friction is 35o; the surface of the sand is horizontal and the water table is below the bottom of the wall.', 'options' => ['5.75kN/m', '75.5kN/m', '0.27kN/m', '57.5kN/m'], 'answer' => 3],
                ['text' => 'During stability evaluation, the term mobilized shear strength means:', 'options' => ['Shear strength', 'Applied shear strength', 'Maximum shear strength', 'Minimum shear strength'], 'answer' => 1],
                ['text' => 'The extent of exploration does not depends on:', 'options' => ['Importance of the project', 'Arrangement of the foundations', 'Complexity of soil stratification', 'Wind Speed'], 'answer' => 3],
                ['text' => 'Which of the following is true about sounding test?', 'options' => ['Substantially used method to estimate the in situ undrained shear strength', 'The methods are based on the principle that a soil exhibiting more resistance to the penetration of a standard device is more sound', 'The test is conducted in a pre-bored hole', 'Standard penetration test is very suitable for clay soil'], 'answer' => 1],
                ['text' => 'Mat foundation is selected in the following except when:', 'options' => ['Allowable bearing pressure is low', 'When individual column footing tend to overlap', 'Differential setting arising out of footings.', 'Allowable bearing capacity of soil is high'], 'answer' => 3],
                ['text' => 'Assume that undrained compressive strength of a soil in a site is 300kPa. It is proposed to construct a single story villa. What type of foundation has to be used?', 'options' => ['Isolated footing', 'Wall footing', 'Cantilever footing', 'Mat foundation'], 'answer' => 0],
                ['text' => 'Determine the dimensions of a square footing necessary to sustain an axial column load of 850kN as shown in Fig. below, if an allowable presumptive bearing pressure of 150kN/m2 is used.', 'options' => ['3.40m x 3.40m', '2m x 2m', '2.40m x 2.40m', '3m x 3m'], 'answer' => 2],
                ['text' => 'There are two phases in the design of a conventional retaining wall. From the following which one will fall under the second phase?', 'options' => ['Check for stability overturning failure', 'Determination of steel reinforcement', 'Check for bearing capacity failure', 'Check for the whole stability of structure'], 'answer' => 1],
                ['text' => 'One of the following is incorrect about the advantage of pier foundation.', 'options' => ['Bearing capacity can be increased by driving during installation.', 'Since no volume of soil is displaced, the problem of shifting and lifting of piles is eliminated.', 'Changes can be made in the design criteria during the progress of a job.', 'Construction equipment is normally mobile and construction can proceed rapidly'], 'answer' => 0],
                ['text' => 'The allowable working load on a pre-stressed concrete pile 21 m long that has been driven into sand is 502 kN. The pile is octagonal in shape with D = 356 mm. Skin resistance carries 350 kN of the allowable load, and point bearing carries the rest. Evaluate elastic shortening of the pile.', 'options' => ['3.35mm', '15.5mm', '0.84mm', '19.69mm'], 'answer' => 0],
                ['text' => 'One of the following is NOT categorized as best cell fill property for the construction of cellular coffer dam', 'options' => ['Is free-draining (large coefficient of permeability, k', 'Has a high angle of internal friction, ϕ', 'Contains small amounts of No. 200 sieve material—preferably less than 5 percent', 'Contains large of amounts of No. 200 sieve material—preferably greater than 5 percent'], 'answer' => 3],
                ['text' => '_______________ controls design of foundation on expansive soils.', 'options' => ['Settlement', 'Heave', 'Pre-consolidation pressure', 'Hydraulic conductivity'], 'answer' => 1],
                ['text' => 'One of the following is not remediation method for contaminated sites due to problems in geotechnical engineering.', 'options' => ['Providing vertical cut off', 'Stabilizing soil materials', 'Replacement of contaminated soil and waste', 'Decontamination of contam'], 'answer' => 1],
                ['text' => 'Civil engineering infrastructure development projects impacted greatly on the environment except:', 'options' => ['Flooding', 'Noise pollution', 'Increase in size of available land', 'Water pollution'], 'answer' => 2],
                ['text' => 'Which of the following type of dam is built in areas where the foundation is not strong enough to bear the weight of concrete?', 'options' => ['Rock-fill dam', 'Gravity dam', 'Earth dam', 'Arch dam'], 'answer' => 2],
                ['text' => 'A homogeneous earth fill dam has the distance from the focus to the directrix of seepage line (yo)=14.5m and Coefficient permeability of 1.5 x 10-5 m/sec. Determine the seepage passing through per unit length of the dam?', 'options' => ['18.8m3/day per meter', '18.8 m/day', '2.18x10-4 m3/sec', '20.8 m3/day per meter'], 'answer' => 0],
                ['text' => 'What is the discharge passing over a high ogee spillway with effective length of 30m and design head of 2.5m?', 'options' => ['301.94 m3/s', '305.63 m3/s', '302.89 m3/s', '304.37 m3/s'], 'answer' => 3],
                ['text' => 'Which of the following criteria has to be satisfied for no tension at any point on a gravity dam?', 'options' => ['The resultant of all the forces must always pass through the mid-point of the base of the dam', 'The resultant force for all conditions of loading must pass through the middle third of the base', 'The resultant of all the forces must pass through the upstream extremity of the middle third of the base', 'The resultant of all the forces must pass through the downstream extremity of the middle third of the base'], 'answer' => 1],
                ['text' => 'Which one is the correct sequence from the reservoir in the direction of the flow of water for the installation of a hydropower plant?', 'options' => ['Reservoir, Head Race Tunnel , surge tank, turbine, penstock', 'Reservoir, Head Race Tunnel, , surge tank, penstock , turbine', 'Reservoir, Head Race Tunnel , penstock, surge tank , turbine', 'Reservoir, Head Race Tunnel , surge tank, turbine , penstock'], 'answer' => 1],
                ['text' => 'Which of the following application Software is used to analyze and solve the factor of safety of embankment dams for slope stability and locate phreatic line through the body of the dam?', 'options' => ['Crop WAT', 'HEC-RAS', 'GeoSLOPE', 'ArcGIS'], 'answer' => 2],
                ['text' => 'A reservoir of glycerin has a mass of 1200Kg and a volume of 0.952m3. The glycerin weight (W); mass density (ρ); Specific weight (γ); and Specific gravity (Sg) respectively are______', 'options' => ['11,870N , 1161kg/m3 , 11.36KN/m3 , 1.36', '12,770N , 1361kg/m3 , 12.56KN/m3 , 1.16', '11,670N , 1061kg/m3 , 11.66KN/m3 , 1.36', '11,770N , 1261kg/m3 , 12.36KN/m3 , 1.26'], 'answer' => 3],
            ];

        $exam = Exam::where('exam_title', 'Civil Engineering Model Exit Exam 2 June 2023')->first();
        if (!$exam) {
            $this->command->error('Exam not found! Run CivilEngineeringModelExitExamSeeder first.');
            return;
        }

        // questions.topic_id is a required FK; prefer a Civil Engineering topic.
        $topicId = DB::table('topics')->where('topic_name', 'Civil Engineering')->value('id')
            ?? DB::table('topics')->min('id');
        if (!$topicId) {
            $this->command->error('No topics found - questions.topic_id is a required foreign key.');
            return;
        }

        DB::beginTransaction();
        try {
            // Idempotent: clear previous seed of this exam before re-inserting.
            $oldQuestionIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();

            $order = 1;
            $labels = ['a', 'b', 'c', 'd'];
            foreach ($questions as $q) {
                $qId = DB::table('questions')->insertGetId([
                    'topic_id' => $topicId,
                    'question_text' => $q['text'],
                    'question_type' => 'multiple_choice',
                    'points' => 1,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $i => $optText) {
                    DB::table('question_options')->insert([
                        'question_id' => $qId,
                        'option_label' => $labels[$i] ?? null,
                        'option_text' => $optText,
                        'is_correct' => ($i === $q['answer']) ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'exam_id' => $exam->id,
                    'question_id' => $qId,
                    'order_number' => $order++,
                ]);
            }

            DB::commit();
            $this->command->info('Seeded ' . count($questions) . ' questions for exam #' . $exam->id . '.');
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
