<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EthiopianAirlinesExamSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'Ethiopian Airline written exams';
        $createdBy = 1; // admin

        $existing = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existing) {
            $this->command->info("Exam '$examTitle' already exists. Skipping.");
            return;
        }

        $examId = DB::table('exams')->insertGetId([
            'exam_title' => $examTitle,
            'description' => 'Ethiopian Airline written exams including 40 math questions.',
            'category_id' => 3, // Assuming Grade 12-natural or general
            'created_by' => $createdBy,
            'is_active' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        $questions = [
            ['text' => 'Which number or numbers are equal to their own square?', 'answer' => '0 and 1', 'explanation' => 'x = x², x² - x = 0, x(x - 1) = 0, so x = 0 or x = 1'],
            ['text' => 'Which number or numbers are equal to half of their square?', 'answer' => '0 and 2', 'explanation' => 'x = x²/2, 2x = x², x² - 2x = 0, x(x - 2) = 0, so x = 0 or x = 2'],
            ['text' => 'Which number or numbers are equal to one-quarter of their square?', 'answer' => '0 and 4', 'explanation' => 'x = x²/4, 4x = x², x² - 4x = 0, x(x - 4) = 0, so x = 0 or x = 4'],
            ['text' => 'A car travels from A to B at a speed of 40 miles per hour. It then returns from B to A using the same road at a speed of 60 miles per hour. What is the average speed for the entire round trip?', 'answer' => '48 miles per hour', 'explanation' => 'Avg speed = Total Distance / Total Time. Let distance = D. Time = D/40 + D/60 = D/24. Avg = 2D / (D/24) = 48 mph.'],
            ['text' => 'Tom travels at 60 miles per hour going to a neighboring city and at 50 miles per hour coming back using the same road. He spends a total of 5 hours traveling to the city and back. What is the distance from Tom\'s house to the city? Round your answer to the nearest mile.', 'answer' => '136 miles', 'explanation' => 'D/60 + D/50 = 5 => 11D/300 = 5 => D = 1500/11 ≈ 136.36.'],
            ['text' => 'At 11:00 AM, John starts driving along a highway at a constant speed of 50 miles per hour. Fifteen minutes later, Jimmy starts driving along the same highway in the same direction at a constant speed of 65 miles per hour. At what time will Jimmy catch up with John?', 'answer' => '12:05 PM', 'explanation' => 'John headstart = 50 * 0.25 = 12.5 miles. Catch-up speed = 65 - 50 = 15 mph. Time = 12.5/15 = 5/6 hours (50 mins). 11:15 + 50 mins = 12:05.'],
            ['text' => 'Find the equation of the line that contains the point (-4, 5) and is perpendicular to the line: 5x - 3y = 4', 'answer' => '3x + 5y = 13', 'explanation' => 'Original slope = 5/3. Perpendicular slope = -3/5. y - 5 = -3/5(x + 4) => 5y - 25 = -3x - 12 => 3x + 5y = 13.'],
            ['text' => 'A rectangular field has an area of 300 square meters and a perimeter of 80 meters. What are the length and width of the field?', 'answer' => '30 meters by 10 meters', 'explanation' => 'L+W = 40, LW=300. (L-W)² = (L+W)² - 4LW = 1600 - 1200 = 400. L-W = 20. 2L=60, L=30, W=10.'],
            ['text' => 'Find the area of a trapezoid whose parallel sides are 12 cm and 23 cm respectively.', 'answer' => '17.5 * height square centimeters', 'explanation' => 'Area = 1/2 * (12 + 23) * height = 17.5 * height.'],
            ['text' => 'A rectangular garden has a length of 100 meters and a width of 50 meters. A square swimming pool is constructed inside the garden. The remaining area not occupied by the pool is equal to one-half of the area of the rectangular garden. Find the length of one side of the swimming pool.', 'answer' => '50 meters', 'explanation' => 'Total Area = 5000. Pool Area = 2500. Side = sqrt(2500) = 50.'],
            ['text' => 'ABC is an equilateral triangle with a side length of 50 cm. BH is perpendicular to AC, and MN is parallel to AC. Find the area of triangle BMN if the length of MN is 12 cm.', 'answer' => '36√3 square centimeters', 'explanation' => 'Ratio of sides = 12/50 = 6/25. Ratio of areas = (6/25)² = 36/625. Area(ABC) = (sqrt(3)/4)*50² = 625√3. Area(BMN) = (36/625)*625√3 = 36√3.'],
            ['text' => 'The height of water in a cylindrical container with a radius of 5 cm is 10 cm. Peter puts a stone with a complicated shape inside the container. The water level rises to 13.2 cm. What is the volume of the stone in cubic centimeters?', 'answer' => '80π cubic centimeters', 'explanation' => 'Volume = πr²h. Displaced height = 13.2 - 10 = 3.2. Volume = π * 5² * 3.2 = π * 25 * 3.2 = 80π.'],
            ['text' => 'A square has all its vertices on a circle. The area of the square is 400 square centimeters. What is the area of the circle?', 'answer' => '200π square centimeters', 'explanation' => 'Side = 20. Diagonal = 20√2 (diameter of circle). Radius = 10√2. Area = πr² = π(10√2)² = 200π.'],
            ['text' => 'The numbers 2, 3, 5 and x have an average of 4. What is x?', 'answer' => '6', 'explanation' => '(2+3+5+x)/4 = 4 => 10+x = 16 => x = 6.'],
            ['text' => 'The numbers x, y, z and w have an average of 25. The average of x, y and z is 27. Find w.', 'answer' => '19', 'explanation' => 'Total(x,y,z,w) = 100. Total(x,y,z) = 81. w = 100 - 81 = 19.'],
            ['text' => 'Find x, y and z so that the numbers 41, 46, x, y and z have a mean of 50 and a mode of 45.', 'answer' => '45, 45 and 73', 'explanation' => 'Total = 250. x+y+z = 250 - 41 - 46 = 163. Mode 45 implies at least two are 45. x=45, y=45. z = 163 - 90 = 73.'],
            ['text' => 'A is a constant. Find A such that the equation: 2x + 1 = 2A + 3(x + A) has a solution at x = 2.', 'answer' => 'A = -1/5', 'explanation' => '2(2) + 1 = 2A + 3(2+A) => 5 = 2A + 6 + 3A => 5 = 5A + 6 => 5A = -1 => A = -1/5.'],
            ['text' => 'One liter is equal to one cubic decimeter, and one liter of water weighs one kilogram. What is the weight of water contained in a cylindrical container with a radius of 50 cm and a height of 1 meter?', 'answer' => '250π kilograms', 'explanation' => 'r=0.5m, h=1m. Vol = π * 0.5² * 1 = 0.25π m³ = 250π liters = 250π kg.'],
            ['text' => 'In the figure, triangle ABC is an isosceles right triangle. AM is perpendicular to BC and MN is perpendicular to AC. Find the ratio of the area of triangle MNC to the area of triangle ABC.', 'answer' => '1/4', 'explanation' => 'Similar triangles with side ratio 1:2. Area ratio = (1/2)² = 1/4.'],
            ['text' => 'Pump A can fill a tank in 4 hours. Pump B can fill the same tank in 6 hours. Both pumps start at 8:00 AM. One hour later, pump B breaks down and takes one hour to repair. When will the tank be full? Round your answer to the nearest minute.', 'answer' => '10:48 AM', 'explanation' => 'Combined rate = 5/12. 1st hr filled 5/12. A works alone 2nd hr filled 1/4=3/12. Total 8/12=2/3 filled. Remaining 1/3. Combined rate restarts at 10AM. Time = (1/3)/(5/12) = 4/5 hr = 48 mins.'],
            ['text' => 'Are the lines with equations 2x + y = 2 and x - 2y = 0 parallel, perpendicular, or neither?', 'answer' => 'Perpendicular', 'explanation' => 'Slope1 = -2, Slope2 = 1/2. -2 * 1/2 = -1. Perpendicular.'],
            ['text' => 'What are the dimensions of a square whose perimeter and area have the same numerical value?', 'answer' => '4 meters by 4 meters', 'explanation' => '4s = s², s=4.'],
            ['text' => 'Find the dimensions of a rectangle whose length is 3 meters more than its width and whose perimeter is equal in numerical value to its area.', 'answer' => '6 meters by 3 meters', 'explanation' => 'L=W+3. P=2(2W+3) = 4W+6. A=W(W+3) = W²+3W. W²+3W = 4W+6 => W²-W-6=0 => (W-3)(W+2)=0. W=3, L=6.'],
            ['text' => 'Find the circumference of a circular disk whose area is 100π square centimeters.', 'answer' => '20π centimeters', 'explanation' => 'πr² = 100π, r=10. C = 2πr = 20π.'],
            ['text' => 'A semicircle with an area of 50π square centimeters is inscribed inside a rectangle. The diameter of the semicircle coincides with the length of the rectangle. Find the area of the rectangle.', 'answer' => '200 square centimeters', 'explanation' => '1/2 πr² = 50π, r²=100, r=10. D=20. L=20, W=10. Area = 20*10 = 200.'],
            ['text' => 'The area of a trapezoid is given by: A = 1/2 * (a + b) * h. If h = 1/2 * b and a = 1/3 * b, what is the value of b when a = 26?', 'answer' => '78', 'explanation' => 'a = b/3. 26 = b/3, b=78.'],
            ['text' => 'Using the same trapezoid formula, what is the value of h if a = 6? What is the area of the trapezoid?', 'answer' => 'h = 9, Area = 108 square units', 'explanation' => 'a=b/3=6, b=18. h=b/2=9. Area = 1/2(6+18)*9 = 108.'],
            ['text' => 'Two girls agree to go on a road trip. They travel (x + 5) km on the first day. On the second day, they travel 2 km more than half of the distance traveled on the first day. On the third day, they travel 3 times as far as they did on the second day. If they traveled 5,000 km in total, find x.', 'answer' => '1659', 'explanation' => 'D1 = x+5. D2 = (x+5)/2 + 2. D3 = 3*((x+5)/2 + 2). Total = D1+D2+D3=5000. Solved for x.'],
            ['text' => 'A rectangle has the following sides. One side must have an odd integer length. Find the perimeter.', 'answer' => 'Cannot be determined from the extracted question.', 'explanation' => 'Missing side length information.'],
            ['text' => 'From rectangle DEFG, the square ABCD is removed, leaving an area of 92 square units. If AE is 4 units and GC is 8 units, use a polynomial expression to find the original area of rectangle DEFG.', 'answer' => 'Cannot be determined reliably without the original figure.', 'explanation' => 'Missing figure for geometric context.'],
            ['text' => 'Given the symmetric shape shown in the figure, the perimeter is 77 units. Find the area of the shape.', 'answer' => 'Cannot be determined without the figure.', 'explanation' => 'Missing figure for geometric context.'],
            ['text' => 'Find an odd three-digit number such that: All three digits are different. The digits add up to 15. The difference between the first two digits equals the difference between the last two digits. The hundreds digit is greater than the sum of the tens and ones digits.', 'answer' => '951', 'explanation' => '951 is odd. 9+5+1=15. 9-5=4, 5-1=4. 9 > 5+1. Satisfied.'],
            ['text' => 'A real estate agent received a 6% commission on the selling price of a house. If his commission was 8,880 dollars, what was the selling price of the house?', 'answer' => '148,000 dollars', 'explanation' => '0.06P = 8880 => P = 148000.'],
            ['text' => 'An electric motor makes 3,000 revolutions per minute. How many degrees does it rotate in one second?', 'answer' => '18,000 degrees', 'explanation' => '3000 revs/60sec = 50 revs/sec. 50 * 360 = 18000.'],
            ['text' => 'The area of a rectangular field is 300 square meters and its perimeter is 70 meters. Find the length and width of the rectangle.', 'answer' => '20 meters by 15 meters', 'explanation' => 'L+W=35, LW=300. (L-W)²=35²-1200=1225-1200=25. L-W=5. 2L=40, L=20, W=15.'],
            ['text' => 'If a tire rotates at 400 revolutions per minute when a car is traveling at 72 km/h, what is the circumference of the tire?', 'answer' => '3 meters', 'explanation' => '72km/h = 1200m/min. 1200m / 400 revs = 3m/rev.'],
            ['text' => 'In a shop, the cost of 4 shirts, 4 pairs of trousers and 2 hats is 560 dollars. The cost of 9 shirts, 9 pairs of trousers and 6 hats is 1,290 dollars. What is the total cost of 1 shirt, 1 pair of trousers and 1 hat?', 'answer' => '150 dollars', 'explanation' => '4(S+T)+2H=560, 9(S+T)+6H=1290. Let X=S+T. 4X+2H=560, 9X+6H=1290. 12X+6H=1680. 3X=390, X=130. 4(130)+2H=560, 2H=40, H=20. X+H=130+20=150.'],
            ['text' => 'Four children have some toys. The first child has one-tenth of the toys. The second child has 12 more toys than the first. The third child has one more toy than the first. The fourth child has twice as many toys as the third. How many toys are there in total?', 'answer' => '30 toys', 'explanation' => 'C1=T/10, C2=T/10+12, C3=T/10+1, C4=2*(T/10+1). Total=4*T/10 + 13 + T/10*2 + 2 = T. T = T/2 + 15. T=30.'],
            ['text' => 'A class has an average mark of 70 on an exam. The average of students who scored below 60 is 50. The average of students who scored 60 or more is 75. If there are 20 students in the class, how many students scored below 60?', 'answer' => '4 students', 'explanation' => '50x + 75(20-x) = 1400 => 50x + 1500 - 75x = 1400 => 25x=100 => x=4.'],
            ['text' => 'It takes a boat 3 hours to travel downstream from point A to point B and 5 hours to travel upstream from B to A. How long would it take the same boat to travel from A to B in still water?', 'answer' => '3 hours 45 minutes', 'explanation' => 'D=3(v+c), D=5(v-c). v+c=D/3, v-c=D/5. 2v=8D/15, v=4D/15. Time = D/v = 15/4 = 3.75 hrs.'],
            ['text' => 'An airplane flies against the wind from A to B in 8 hours. The same airplane returns from B to A, in the same direction as the wind, in 7 hours. Find the ratio of the speed of the airplane in still air to the speed of the wind.', 'answer' => '15 : 1', 'explanation' => 'v-w=D/8, v+w=D/7. 2v=15D/56, v=15D/112. 2w=D/56, w=D/112. Ratio v/w = 15.'],
        ];

        foreach ($questions as $index => $q) {
            $qId = DB::table('questions')->insertGetId([
                'question_text' => $q['text'],
                'explanation' => $q['explanation'],
                'question_type' => 'short_answer',
                'created_by' => $createdBy,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            DB::table('question_options')->insert([
                'question_id' => $qId,
                'option_text' => $q['answer'],
                'is_correct' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $qId,
                'order_number' => $index + 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        $this->command->info("Seeded exam '$examTitle' with " . count($questions) . " questions.");
    }
}
