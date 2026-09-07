import sqlite3

def init_db(cursor):
    cursor.executescript('''
        CREATE TABLE IF NOT EXISTS courses (id INTEGER PRIMARY KEY, name TEXT UNIQUE);
        CREATE TABLE IF NOT EXISTS chapters (id INTEGER PRIMARY KEY, course_id INTEGER, name TEXT, FOREIGN KEY(course_id) REFERENCES courses(id));
        CREATE TABLE IF NOT EXISTS topics (id INTEGER PRIMARY KEY, chapter_id INTEGER, name TEXT, FOREIGN KEY(chapter_id) REFERENCES chapters(id));
        CREATE TABLE IF NOT EXISTS questions (
            id INTEGER PRIMARY KEY,
            topic_id INTEGER,
            question_text TEXT,
            correct_answer TEXT,
            explanation TEXT,
            bloom_level TEXT,
            difficulty TEXT,
            question_type TEXT,
            data_quality_flag TEXT,
            FOREIGN KEY(topic_id) REFERENCES topics(id)
        );
        CREATE TABLE IF NOT EXISTS question_options (
            id INTEGER PRIMARY KEY,
            question_id INTEGER,
            option_label TEXT,
            option_text TEXT,
            FOREIGN KEY(question_id) REFERENCES questions(id)
        );
    ''')

data = [
    {'q': 'Select the incorrect combination regarding peculiar features of soil.', 'c': 'Geotechnical Engineering', 'ch': 'Introduction to Soil Mechanics', 't': 'Soil as an engineering material', 'opts': [('a', 'Particulate material'), ('b', 'Multi-phase material'), ('c', 'Stress-dependent stiffness (fixed)'), ('d', 'Memory capacity')], 'ans': 'c', 'expl': 'Soil stiffness is not fixed.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'Which statement is correct regarding field identification of soils?', 'c': 'Geotechnical Engineering', 'ch': 'Soil Classification', 't': 'Field identification of soils', 'opts': [('a', 'Organic material color/odor'), ('b', 'Silt shaking test'), ('c', 'Dry strength test'), ('d', 'Plasticity thread')], 'ans': 'a', 'expl': 'Organic soils identified by color/odor.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'Select the incorrect statement regarding infiltration, percolation, and seepage.', 'c': 'Geotechnical Engineering', 'ch': 'Seepage through Soils', 't': 'Groundwater flow', 'opts': [('a', 'Infiltration def'), ('b', 'Percolation def'), ('c', 'Seepage def'), ('d', 'Seepage is one directional only')], 'ans': 'd', 'expl': 'Seepage is not necessarily one-directional.', 'bloom': 'Understand', 'diff': 'Easy–Moderate', 'type': 'Conceptual'},
    {'q': 'Which statement is not true regarding soil improvement through compaction?', 'c': 'Geotechnical Engineering', 'ch': 'Soil Compaction', 't': 'Laboratory and field compaction', 'opts': [('a', 'Lifts in road construction'), ('b', 'Modified Proctor development'), ('c', 'Moisture distribution (fresh sample only)'), ('d', 'Wet side preference')], 'ans': 'c', 'expl': 'Fresh sample does not guarantee moisture distribution.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'Determine the seepage loss through the dam...', 'c': 'Geotechnical Engineering', 'ch': 'Seepage Through Soils', 't': 'Seepage through earth dams', 'opts': [('a', '0.5'), ('b', '4'), ('c', '14'), ('d', '150')], 'ans': 'None', 'expl': 'Figure required.', 'bloom': 'Apply', 'diff': 'Moderate–Hard', 'type': 'Numerical', 'flag': 'Figure required'},
    {'q': 'Which statement is correct regarding bulbs of pressure?', 'c': 'Geotechnical Engineering', 'ch': 'Stress Distribution in Soil', 't': 'Vertical stress distribution', 'opts': [('a', 'Constructed by equal vertical pressure'), ('b', 'Depth of soil affected'), ('c', 'Small foundations overlapping'), ('d', 'All are correct')], 'ans': 'd', 'expl': 'All statements are correct.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'What are the factors of safety against slope failure (Earth vs Moon)?', 'c': 'Geotechnical Engineering', 'ch': 'Slope Stability', 't': 'Infinite slopes', 'opts': [('a', '2.5 & 0.4'), ('b', '2.5 & 1'), ('c', '1.56 & 1.56'), ('d', '1.56 & 0.26')], 'ans': 'c', 'expl': 'Ratio remains unchanged.', 'bloom': 'Apply', 'diff': 'Moderate', 'type': 'Numerical'},
    {'q': 'Select the incorrect combination of settlement component and cause.', 'c': 'Geotechnical Engineering', 'ch': 'Compressibility and Consolidation', 't': 'Settlement of soils', 'opts': [('a', 'Immediate'), ('b', 'Primary'), ('c', 'Secondary (induced by primary)'), ('d', 'Secondary (plastic adjustment)')], 'ans': 'c', 'expl': 'Secondary is distinct, not induced by primary.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'Select the incorrect statement (General Concepts).', 'c': 'Geotechnical Engineering', 'ch': 'Consolidation, Compaction & Shear Strength', 't': 'Soil behavior and testing', 'opts': [('a', 'Elastic analysis'), ('b', 'Consolidation/Compaction (reversed roles)'), ('c', 'Direct shear test'), ('d', 'Rankine/Coulomb')], 'ans': 'b', 'expl': 'Reversed loading descriptions.', 'bloom': 'Analyze', 'diff': 'Hard', 'type': 'Conceptual'},
    {'q': 'Which statement is not true in relation to soil failure criterion?', 'c': 'Geotechnical Engineering', 'ch': 'Shear Strength of Soils', 't': 'Soil failure criteria', 'opts': [('a', 'Tresca (undrained)'), ('b', 'Mohr-Coulomb (drained)'), ('c', 'Tresca definition'), ('d', 'Mohr-Coulomb (max normal or shear alone)')], 'ans': 'd', 'expl': 'Depends on relationship, not alone.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'Drained shear box parameters?', 'c': 'Geotechnical Engineering', 'ch': 'Shear Strength of Soils', 't': 'Direct shear test', 'opts': [('a', 'Cu'), ('b', 'C'), ('c', 'phi_u'), ('d', 'phi')], 'ans': 'None', 'expl': 'Figure required.', 'bloom': 'Apply', 'diff': 'Moderate', 'type': 'Numerical', 'flag': 'Figure required'},
    {'q': 'Drained triaxial test on clay...', 'c': 'Geotechnical Engineering', 'ch': 'Shear Strength of Soils', 't': 'Triaxial testing', 'opts': [('a', 'sigma1'), ('b', 'phi'), ('c', 'sigma_f'), ('d', 'T_f')], 'ans': 'c', 'expl': 'Inconsistent data.', 'bloom': 'Analyze', 'diff': 'Hard', 'type': 'Numerical', 'flag': 'Inconsistent data'},
    {'q': 'Which statement is incorrect regarding soil modulus?', 'c': 'Geotechnical Engineering', 'ch': 'Soil Elasticity', 't': 'Soil modulus', 'opts': [('a', 'Shear G'), ('b', 'Bulk K'), ('c', 'Young E=G+K'), ('d', 'Subgrade')], 'ans': 'c', 'expl': 'Incorrect relationship.', 'bloom': 'Analyze', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'Select modified ultimate bearing equation.', 'c': 'Foundation Engineering', 'ch': 'Bearing Capacity', 't': 'Ultimate bearing capacity', 'opts': [('a', 'EqA'), ('b', 'EqB'), ('c', 'EqC'), ('d', 'EqD')], 'ans': 'None', 'expl': 'Figure required.', 'bloom': 'Apply', 'diff': 'Hard', 'type': 'Numerical', 'flag': 'Figure required'},
    {'q': 'Which statement is true regarding borehole investigation?', 'c': 'Geotechnical Engineering', 'ch': 'Site Investigation', 't': 'Subsurface investigation', 'opts': [('a', 'Number/spacing'), ('b', 'Depth'), ('c', 'Distribution'), ('d', 'All true')], 'ans': 'd', 'expl': 'All statements true.', 'bloom': 'Understand', 'diff': 'Easy–Moderate', 'type': 'Conceptual'},
    {'q': 'What is the (N1)60 value for the soil?', 'c': 'Geotechnical Engineering', 'ch': 'Site Investigation', 't': 'SPT', 'opts': [('a', '15'), ('b', '19'), ('c', '26'), ('d', '60')], 'ans': 'b', 'expl': 'Energy correction.', 'bloom': 'Apply', 'diff': 'Moderate', 'type': 'Numerical', 'flag': 'Requires specific formula check'},
    {'q': 'What is the smallest isolated square footing size?', 'c': 'Foundation Engineering', 'ch': 'Bearing Capacity', 't': 'Shallow foundations', 'opts': [('a', '1m'), ('b', '1.5m'), ('c', '2m'), ('d', '2.5m')], 'ans': 'b', 'expl': 'Bearing calculation.', 'bloom': 'Apply', 'diff': 'Hard', 'type': 'Numerical'},
    {'q': 'Rank field tests in decreasing suitability for pile design.', 'c': 'Foundation Engineering', 'ch': 'Pile Foundations', 't': 'Pile design investigation', 'opts': [('a', '4-1-3-2'), ('b', '4-3-1-2'), ('c', '3-4-2-1'), ('d', '4-2-3-1')], 'ans': 'b', 'expl': 'Ranking based on direct suitability.', 'bloom': 'Analyze', 'diff': 'Moderate', 'type': 'Ranking'},
    {'q': 'What is the ultimate bearing capacity of the concrete pile?', 'c': 'Foundation Engineering', 'ch': 'Pile Foundations', 't': 'Pile capacity', 'opts': [('a', '1100'), ('b', '650'), ('c', '1420'), ('d', '1225')], 'ans': 'c', 'expl': 'Qb + Qs calculation.', 'bloom': 'Apply', 'diff': 'Moderate', 'type': 'Numerical'},
    {'q': 'Which of the following is not correct about a pile group?', 'c': 'Foundation Engineering', 'ch': 'Pile Foundations', 't': 'Pile groups', 'opts': [('a', 'Capacity != n*Qsingle'), ('b', 'Densification'), ('c', 'Efficiency > 1'), ('d', 'None')], 'ans': 'd', 'expl': 'All are potentially correct.', 'bloom': 'Analyze', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'Which road safety measure has the biggest global impact?', 'c': 'Transportation Engineering', 'ch': 'Highway & Road Safety', 't': 'Safe System Approach', 'opts': [('A', 'Road safety education'), ('B', 'Advertisements'), ('C', 'Monitoring alcohol'), ('D', 'Design of safe systems')], 'ans': 'd', 'expl': 'Safe System approach is most effective.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'A highway segment is considered to have Level of Service (LOS) F whenever:', 'c': 'Transportation Engineering', 'ch': 'Traffic Flow & Level of Service', 't': 'Highway Capacity and LOS', 'opts': [('A', 'V/c > 1'), ('B', 'v/c < 1'), ('C', 'v = c'), ('D', 'a and c')], 'ans': 'a', 'expl': 'Demand exceeds capacity.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'A link travel time function relates travel time and:', 'c': 'Transportation Engineering', 'ch': 'Traffic Assignment / Transportation Networks', 't': 'Link Performance Functions', 'opts': [('A', 'Link volume'), ('B', 'Link cost'), ('C', 'Level of service'), ('D', 'None')], 'ans': 'a', 'expl': 'Function of traffic volume.', 'bloom': 'Understand', 'diff': 'Easy–Moderate', 'type': 'Conceptual'},
    {'q': 'Which of the following is the most widely used traffic count procedure?', 'c': 'Transportation Engineering', 'ch': 'Traffic Volume Studies', 't': 'Traffic Counting Methods', 'opts': [('A', 'One month, 24-hour count'), ('B', '7-day, 24-hour count'), ('C', '7-day, 2-day/5-day split'), ('D', '7-day, 2-day/5-day split 16h')], 'ans': 'b', 'expl': 'Representative for design.', 'bloom': 'Remember', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'Highway curves are divided into two broader classes:', 'c': 'Highway Engineering', 'ch': 'Highway Geometric Design', 't': 'Horizontal & Vertical Alignment', 'opts': [('A', 'Reverse and simple'), ('B', 'Crust and spiral'), ('C', 'Horizontal and vertical'), ('D', 'Compound and sag')], 'ans': 'c', 'expl': 'Horizontal and vertical alignment.', 'bloom': 'Remember', 'diff': 'Easy', 'type': 'Conceptual'},
    {'q': 'Raising the outer edge of a horizontal curve is called:', 'c': 'Highway Engineering', 'ch': 'Horizontal Alignment', 't': 'Superelevation', 'opts': [('A', 'Widening'), ('B', 'Simple curve'), ('C', 'Superelevation'), ('D', 'All above')], 'ans': 'c', 'expl': 'Superelevation definition.', 'bloom': 'Remember', 'diff': 'Easy', 'type': 'Conceptual'},
    {'q': 'The fundamental factor in the selection of pavement type is:', 'c': 'Highway Engineering', 'ch': 'Pavement Design', 't': 'Pavement Type Selection', 'opts': [('a', 'Climatic condition'), ('b', 'Type and intensity of traffic'), ('c', 'Sub-grade soil and drainage conditions'), ('d', 'Availability of funds')], 'ans': 'b', 'expl': 'Traffic is fundamental.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'Pavement is said to be flexible if it contains:', 'c': 'Highway Engineering', 'ch': 'Pavement Types and Components', 't': 'Flexible Pavements', 'opts': [('a', 'Water bound macadam surface'), ('b', 'Stabilized soil base'), ('c', 'Bitumen-bound stone layer'), ('d', 'All the above')], 'ans': 'd', 'expl': 'Materials listed can occur in flexible pavement.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'Design of flexible pavements is based on:', 'c': 'Highway Engineering', 'ch': 'Flexible Pavement Design', 't': 'Pavement Design Methods', 'opts': [('a', 'Mathematical analysis'), ('b', 'Empirical formula'), ('c', 'A compromise of pure theory and pure empirical formula'), ('d', 'None of these')], 'ans': 'c', 'expl': 'Combines theoretical and empirical principles.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'The binder normally used in flexible pavement construction is:', 'c': 'Highway Engineering', 'ch': 'Bituminous Materials', 't': 'Bitumen as Pavement Binder', 'opts': [('a', 'Cement'), ('b', 'Lime'), ('c', 'Bitumen'), ('d', 'None of the above')], 'ans': 'c', 'expl': 'Bitumen is the conventional binder.', 'bloom': 'Remember', 'diff': 'Easy', 'type': 'Conceptual'},
    {'q': 'A residential zone primarily originates:', 'c': 'Transportation Engineering', 'ch': 'Transportation Planning', 't': 'Trip Generation', 'opts': [('a', 'Trip production'), ('b', 'Trip attraction'), ('c', 'Neither'), ('d', 'Both')], 'ans': 'a', 'expl': 'Residential areas primarily produce trips.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'What is the CBR value of the soil sample (2.54 mm penetration load = 0.69 MPa, Standard load = 6.9 MPa)?', 'c': 'Highway Engineering', 'ch': 'Pavement Materials', 't': 'California Bearing Ratio (CBR)', 'opts': [('a', '8%'), ('b', '11%'), ('c', '10%'), ('d', '12%')], 'ans': 'c', 'expl': 'CBR = (0.69/6.9)*100 = 10%.', 'bloom': 'Apply', 'diff': 'Moderate', 'type': 'Numerical'},
    {'q': 'Which of the following can be shown on a site plan drawing?', 'c': 'Construction / Building Technology', 'ch': 'Construction Drawings', 't': 'Site Plan', 'opts': [('a', 'Survey beacon'), ('b', 'Site orientation'), ('c', 'Utilities'), ('d', 'All of the above')], 'ans': 'd', 'expl': 'All listed items can be shown.', 'bloom': 'Understand', 'diff': 'Easy', 'type': 'Conceptual'},
    {'q': 'Which one of the following is part of a stair?', 'c': 'Building Construction', 'ch': 'Building Components', 't': 'Staircases', 'opts': [('a', 'Stringer'), ('b', 'Landing'), ('c', 'Baluster'), ('d', 'All of the above')], 'ans': 'd', 'expl': 'All are parts of a stair assembly.', 'bloom': 'Remember', 'diff': 'Easy', 'type': 'Conceptual'},
    {'q': 'Consultant responsibility NOT:', 'c': 'Construction Management', 'ch': 'Roles and Responsibilities', 't': 'Consultant Roles', 'opts': [('A', 'Issue certification'), ('B', 'Prepare contract documents'), ('C', 'Resolve disputes'), ('D', 'Post-occupancy repair')], 'ans': 'd', 'expl': 'Post-occupancy repair is not a core responsibility.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'NOT an advantage of quantity surveying:', 'c': 'Quantity Surveying', 'ch': 'Functions of QS', 't': 'QS Responsibilities', 'opts': [('A', 'Certify payments'), ('B', 'Handling variations'), ('C', 'Procedures for testing'), ('D', 'Accurate tenders')], 'ans': 'c', 'expl': 'Testing/acceptance is engineering/QA.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'Advantage of prefabricated system compared with cast-in-situ:', 'c': 'Construction Methods', 'ch': 'Prefabrication', 't': 'Prefab Advantages', 'opts': [('A', 'Less formwork'), ('B', 'More time efficient'), ('C', 'Very heavy'), ('D', 'A & B')], 'ans': 'd', 'expl': 'Less formwork and time efficient.', 'bloom': 'Understand', 'diff': 'Easy–Moderate', 'type': 'Conceptual'},
    {'q': 'Formwork failure cannot be caused by:', 'c': 'Construction Methods', 'ch': 'Formwork', 't': 'Formwork Failure', 'opts': [('A', 'Improper shoring'), ('B', 'Poor concrete control'), ('C', 'Negligence'), ('D', 'None')], 'ans': 'd', 'expl': 'All listed can cause failure.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'Which term describes the sequence of phases through which a project progresses?', 'c': 'Project Management', 'ch': 'Project Life Cycle', 't': 'Life Cycle Stages', 'opts': [('A', 'Project management'), ('B', 'Manager life cycle'), ('C', 'Project management life cycle'), ('D', 'Project organization')], 'ans': 'c', 'expl': 'Standard PM terminology.', 'bloom': 'Remember', 'diff': 'Easy', 'type': 'Conceptual'},
    {'q': 'Document for customer describing project deliverables:', 'c': 'Project Management', 'ch': 'Project Initiation', 't': 'Scope', 'opts': [('A', 'Info Systems Plan'), ('B', 'Statement of Work'), ('C', 'Mission Statement'), ('D', 'Baseline Plan')], 'ans': 'b', 'expl': 'SOW defines work/deliverables.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'Contract for whole work for total sum:', 'c': 'Construction Contracts', 'ch': 'Types of Contracts', 't': 'Contract Types', 'opts': [('A', 'Item rate'), ('B', 'Lump sum'), ('C', 'Cost plus fixed'), ('D', 'Cost plus %')], 'ans': 'b', 'expl': 'Lump sum is fixed price.', 'bloom': 'Remember', 'diff': 'Easy', 'type': 'Conceptual'},
    {'q': 'First step in construction planning:', 'c': 'Construction Management', 'ch': 'Construction Planning', 't': 'Planning Steps', 'opts': [('A', 'Establish objectives'), ('B', 'Determine budget'), ('C', 'Select team'), ('D', 'Inspect deliverables')], 'ans': 'a', 'expl': 'Objectives come first.', 'bloom': 'Remember', 'diff': 'Easy', 'type': 'Conceptual'},
    {'q': 'Test NOT appropriate for concrete workability:', 'c': 'Concrete Technology', 'ch': 'Fresh Concrete', 't': 'Workability', 'opts': [('A', 'Slump'), ('B', 'Soundness'), ('C', 'Compaction factor'), ('D', 'Vebe time')], 'ans': 'b', 'expl': 'Soundness is not workability test.', 'bloom': 'Understand', 'diff': 'Easy', 'type': 'Conceptual'},
    {'q': 'Consultant liability for misrepresentation depends on:', 'c': 'Construction Contracts', 'ch': 'Professional Liability', 't': 'Liability', 'opts': [('A', 'Responsible for costs'), ('B', 'Indemnification'), ('C', 'Indemnification'), ('D', 'Site instructions')], 'ans': 'a', 'expl': 'Depends on negligence/contract.', 'bloom': 'Analyze', 'diff': 'Hard', 'type': 'Conceptual'},
    {'q': 'Factors affecting cost estimation:', 'c': 'Construction Management', 'ch': 'Cost Estimation', 't': 'Cost Estimation Factors', 'opts': [('A', 'Subsurface condition'), ('B', 'Bid evaluation method'), ('C', 'Location'), ('D', 'All')], 'ans': 'd', 'expl': 'All listed factors influence cost.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'Quality Assurance (QA) is:', 'c': 'Construction Management', 'ch': 'Quality Management', 't': 'QA vs QC', 'opts': [('A', 'Satisfaction measurement'), ('B', 'Identifying defects'), ('C', 'Systematic process to ensure quality'), ('D', 'Corrective tool')], 'ans': 'c', 'expl': 'QA is process-oriented/preventive.', 'bloom': 'Understand', 'diff': 'Easy–Moderate', 'type': 'Conceptual'},
    {'q': 'Portion of dam in contact with ground on downstream side:', 'c': 'Hydraulic Structures', 'ch': 'Gravity Dam Terminology', 't': 'Dam Terminology', 'opts': [('A', 'Crest'), ('B', 'Toe'), ('C', 'Heel'), ('D', 'Foot')], 'ans': 'b', 'expl': 'Downstream contact point is the toe.', 'bloom': 'Remember', 'diff': 'Easy', 'type': 'Conceptual'},
    {'q': 'Arrangement near top of dam for excess water:', 'c': 'Hydraulic Structures', 'ch': 'Spillways', 't': 'Dam Components', 'opts': [('A', 'Sluiceway'), ('B', 'Spillway'), ('C', 'Gallery'), ('D', 'Abutment')], 'ans': 'b', 'expl': 'Spillway conveys excess water.', 'bloom': 'Remember', 'diff': 'Easy', 'type': 'Conceptual'},
    {'q': 'Storage below bottom of lowest sluiceway:', 'c': 'Water Resources Engineering', 'ch': 'Reservoir Storage', 't': 'Storage Types', 'opts': [('A', 'Dead storage'), ('B', 'Surcharge'), ('C', 'Live'), ('D', 'Useful')], 'ans': 'a', 'expl': 'Dead storage is below lowest outlet.', 'bloom': 'Understand', 'diff': 'Easy', 'type': 'Conceptual'},
    {'q': 'Doubling drainage basin area (Rational Method, Q=CIA) results in peak discharge:', 'c': 'Hydrology', 'ch': 'Rational Method', 't': 'Peak Runoff', 'opts': [('A', '2x'), ('B', 'Half'), ('C', 'Same'), ('D', '1.5x')], 'ans': 'a', 'expl': 'Q is proportional to A.', 'bloom': 'Apply', 'diff': 'Easy–Moderate', 'type': 'Numerical'},
    {'q': 'Seepage endangers earth dam on pervious foundation due to piping, which depends on:', 'c': 'Dam Engineering', 'ch': 'Seepage', 't': 'Piping', 'opts': [('A', 'Height'), ('B', 'Quantity'), ('C', 'Exit gradient'), ('D', 'Total storage')], 'ans': 'c', 'expl': 'Piping depends on exit gradient.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'For full reservoir, maximum compressive stress in gravity dam is produced at:', 'c': 'Dam Engineering', 'ch': 'Gravity Dams', 't': 'Stress Distribution', 'opts': [('A', 'Heel'), ('B', 'Toe'), ('C', 'Middle third'), ('D', 'Center of base')], 'ans': 'b', 'expl': 'Toe experiences highest compressive stress.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'Hydrograph is plot of:', 'c': 'Hydrology', 'ch': 'Runoff', 't': 'Hydrographs', 'opts': [('A', 'Rainfall intensity vs time'), ('B', 'Cumulative rainfall vs time'), ('C', 'Discharge vs time'), ('D', 'Cumulative runoff vs time')], 'ans': 'c', 'expl': 'Discharge vs time.', 'bloom': 'Remember', 'diff': 'Easy', 'type': 'Conceptual'},
    {'q': 'Earthquake-resistant design principles:', 'c': 'Structural Engineering', 'ch': 'Seismic Design', 't': 'Principles', 'opts': [('A', 'Simplicity/symmetry'), ('B', 'Energy dissipation'), ('C', 'Bidirectional resistance'), ('D', 'All')], 'ans': 'd', 'expl': 'All principles are important.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'Concrete cover is provided to ensure the following EXCEPT:', 'c': 'Reinforced Concrete Design', 'ch': 'Reinforcement Detailing', 't': 'Concrete Cover', 'opts': [('A', 'Bond forces'), ('B', 'Corrosion protection'), ('C', 'Flexural resistance'), ('D', 'Fire resistance')], 'ans': 'c', 'expl': 'Cover is not primarily for flexural resistance.', 'bloom': 'Understand', 'diff': 'Easy–Moderate', 'type': 'Conceptual'},
    {'q': 'Bridge piers transfer:', 'c': 'Bridge Engineering', 'ch': 'Bridge Substructure', 't': 'Piers', 'opts': [('A', 'Loads to foundation'), ('B', 'Clearance'), ('C', 'Foundation influences'), ('D', 'All')], 'ans': 'd', 'expl': 'All factors must be considered.', 'bloom': 'Understand', 'diff': 'Easy–Moderate', 'type': 'Conceptual'},
    {'q': 'Bridge selection criteria:', 'c': 'Bridge Engineering', 'ch': 'Bridge Type Selection', 't': 'Selection', 'opts': [('A', 'Geometric'), ('B', 'Functional'), ('C', 'Economy'), ('D', 'All')], 'ans': 'd', 'expl': 'All listed are selection factors.', 'bloom': 'Understand', 'diff': 'Easy', 'type': 'Conceptual'},
    {'q': 'To make a designed RC section ductile:', 'c': 'Reinforced Concrete Design', 'ch': 'Ductility and Reinforcement Detailing', 't': 'Ductility', 'opts': [('A', 'Concrete grade'), ('B', 'Amount of reinforcement'), ('C', 'Detailing'), ('D', 'All')], 'ans': 'd', 'expl': 'All factors influence ductility.', 'bloom': 'Understand', 'diff': 'Moderate', 'type': 'Conceptual'},
    {'q': 'Thickened flat slab over supporting column:', 'c': 'Reinforced Concrete Design', 'ch': 'Flat Slab Design', 't': 'Drop panels', 'opts': [('A', 'Capital'), ('B', 'Drop panel'), ('C', 'Column head'), ('D', 'None')], 'ans': 'b', 'expl': 'Drop panel is thickened slab.', 'bloom': 'Remember', 'diff': 'Easy', 'type': 'Conceptual'},
    {'q': 'RC advantages:', 'c': 'Reinforced Concrete Design', 'ch': 'Properties of RC', 't': 'Advantages', 'opts': [('A', 'Monolithic'), ('B', 'Many shapes'), ('C', 'Little maintenance'), ('D', 'All')], 'ans': 'd', 'expl': 'RC has many advantages.', 'bloom': 'Understand', 'diff': 'Easy', 'type': 'Conceptual'},
    {'q': 'In an RC section:', 'c': 'Reinforced Concrete Design', 'ch': 'Reinforcement Details', 't': 'Reinforcement Placement', 'opts': [('A', 'Steel only tension'), ('B', 'No compression steel'), ('C', 'Steel can be provided in both tension and compression'), ('D', 'None')], 'ans': 'c', 'expl': 'Reinforcement can be in both zones.', 'bloom': 'Understand', 'diff': 'Easy', 'type': 'Conceptual'},
]

def seed():
    conn = sqlite3.connect('civil_exams.db')
    cursor = conn.cursor()
    init_db(cursor)
    
    for item in data:
        # Get or create course
        cursor.execute("INSERT OR IGNORE INTO courses (name) VALUES (?)", (item['c'],))
        cursor.execute("SELECT id FROM courses WHERE name = ?", (item['c'],))
        course_id = cursor.fetchone()[0]
        
        # Get or create chapter
        cursor.execute("INSERT OR IGNORE INTO chapters (course_id, name) VALUES (?, ?)", (course_id, item['ch']))
        cursor.execute("SELECT id FROM chapters WHERE name = ? AND course_id = ?", (item['ch'], course_id))
        chapter_id = cursor.fetchone()[0]
        
        # Get or create topic
        cursor.execute("INSERT OR IGNORE INTO topics (chapter_id, name) VALUES (?, ?)", (chapter_id, item['t']))
        cursor.execute("SELECT id FROM topics WHERE name = ? AND chapter_id = ?", (item['t'], chapter_id))
        topic_id = cursor.fetchone()[0]
        
        # Insert question
        cursor.execute("""
            INSERT INTO questions (topic_id, question_text, correct_answer, explanation, bloom_level, difficulty, question_type)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        """, (topic_id, item['q'], item['ans'], item['expl'], item['bloom'], item['diff'], item['type']))
        question_id = cursor.lastrowid
        
        # Insert options
        for label, text in item['opts']:
            cursor.execute("INSERT INTO question_options (question_id, option_label, option_text) VALUES (?, ?, ?)", (question_id, label, text))
        
    conn.commit()
    conn.close()
    print("Database seeded successfully.")
    
except Exception as e:
    print(f"Error: {e}")
    
if __name__ == '__main__':
    try:
        seed()
    except Exception as e:
        print(f"Main Error: {e}")
