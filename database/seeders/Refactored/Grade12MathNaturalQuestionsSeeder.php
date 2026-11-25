<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade12MathNaturalQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'ESSLCE MATHEMATICS SIMULATED EXAM';
        $examId = DB::table('exams')->where('exam_title', $examTitle)->value('id');
        if (! $examId) {
            $this->command->error("Exam '$examTitle' not found. Run Grade12MathNaturalExamSeeder first.");
            return;
        }

        $createdBy = 1;
        $now = now();

        $topicId = DB::table('topics')->where('topic_name', 'Mathematics (Natural)')->value('id');
        if (! $topicId) {
            $topicId = DB::table('topics')->insertGetId([
                'topic_name' => 'Mathematics (Natural)',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $questions = [
            [
                'text' => 'Consider the matrix $A=\\begin{pmatrix}-1&2&1\\\\3&4&2\\\\1&1&5\\end{pmatrix}$. Then which of the following statements is true about the minor of the entries of A?',
                'type' => 'multiple_choice',
                'answer' => 'The cofactor of 4 is -6',
                'options' => [
                    ['text' => 'The cofactor of 3 is 9', 'correct' => false],
                    ['text' => 'The cofactor of 4 is -6', 'correct' => true],
                    ['text' => 'The minor of 4 is 6', 'correct' => false],
                    ['text' => 'The minor of 3 is -9', 'correct' => false],
                ],
            ],
            [
                'text' => 'What is the average rate of change of $y=f(x)$ with respect to $x$ on the interval $[a, b]$?',
                'type' => 'multiple_choice',
                'answer' => '\\frac{f(b)-f(a)}{b-a}',
                'options' => [
                    ['text' => '\\frac{f(b)-f(a)}{b-a}', 'correct' => true],
                    ['text' => '\\frac{b-a}{f(b)-f(a)}', 'correct' => false],
                    ['text' => '\\frac{2}{f(b)+f(a)}', 'correct' => false],
                    ['text' => '\\frac{f(a)+f(b)}{2}', 'correct' => false],
                ],
            ],
            [
                'text' => 'This pdf was prepared by @NextGen_12 (telegram channel)',
                'type' => 'multiple_choice',
                'answer' => 'Join our channel and get everything you need immediately',
                'options' => [
                    ['text' => 'Join our channel and get everything you need immediately', 'correct' => true],
                    ['text' => 'Informations that are not shared by others but only with us (get them)', 'correct' => false],
                    ['text' => 'Last year TOP scorers will be message', 'correct' => false],
                    ['text' => 'Please share our channel to other', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which one of the following relations is a function?',
                'type' => 'multiple_choice',
                'answer' => 'R = \\{(x, y): x, y \\in \\mathbb{R} \\text{ and } y=x^{2}\\}',
                'options' => [
                    ['text' => 'R = \\{(x, y): x, y \\in \\mathbb{R} \\text{ and } y^{2}=x\\}', 'correct' => false],
                    ['text' => 'R = \\{(x, y): |y|=x\\}', 'correct' => false],
                    ['text' => 'R = \\{(x, y): x, y \\in \\mathbb{R} \\text{ and } y=x^{2}\\}', 'correct' => true],
                    ['text' => 'R = \\{(x, y): y^{4}=x\\}', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which one of the following is the decomposition of the rational expression $\\frac{3x^{2}+5x-1}{(x+2)(x+1)^{2}}$ as a sum of partial fractions?',
                'type' => 'multiple_choice',
                'answer' => '\\frac{1}{x+2}+\\frac{2}{x+1}-\\frac{3}{(x+1)^{2}}',
                'options' => [
                    ['text' => '\\frac{2}{x+2}+\\frac{3}{x+1}+\\frac{1}{(x+1)^{2}}', 'correct' => false],
                    ['text' => '\\frac{3}{x+2}-\\frac{3}{(x+1)^{2}}', 'correct' => false],
                    ['text' => '\\frac{1}{x+2}+\\frac{2}{x+1}-\\frac{3}{(x+1)^{2}}', 'correct' => true],
                    ['text' => '\\frac{5}{x+2}+\\frac{4}{(x+1)^{2}}', 'correct' => false],
                ],
            ],
            [
                'text' => 'A farmer having a total capital of Birr 400,000 bought oxen and sheep to be engaged. An ox costs him Birr 60,000 and a sheep Birr 5,000. After some time of caring, he sold each ox at Birr 65,000 and each sheep at Birr 6,000. Which one of the following is a representation of the problem in order to maximize his profit, assuming that each ox and sheep can be sold in a uniform price where x is the number of oxen and y is the number of sheep?',
                'type' => 'multiple_choice',
                'answer' => 'Z(x,y)=5000x+1000y subject to x+y\\le35, 12x+y\\le80, x\\ge0, y\\ge0',
                'options' => [
                    ['text' => 'Z(x,y)=6000x+5000y subject to x+y\\le35, 12x+y\\le80, x\\ge0, y\\ge0', 'correct' => false],
                    ['text' => 'Z(x,y)=60000x+5000y subject to x+y\\le35, 12x+y\\le80, x\\ge0, y\\ge0', 'correct' => false],
                    ['text' => 'Z(x,y)=5000x+1000y subject to x+y\\le35, 12x+y\\le800, x\\ge0, y\\ge0', 'correct' => false],
                    ['text' => 'Z(x,y)=5000x+1000y subject to x+y\\le35, 12x+y\\le80, x\\ge0, y\\ge0', 'correct' => true],
                ],
            ],
            [
                'text' => 'Consider the quadrilateral ABCD where $A=(0,0), B=(-1,1), C=(0,2)$ and $D=(1,1)$. Then which one of the following is true?',
                'type' => 'multiple_choice',
                'answer' => 'BC is parallel to AD',
                'options' => [
                    ['text' => 'CD is perpendicular to AB', 'correct' => false],
                    ['text' => 'BC is parallel to AD', 'correct' => true],
                    ['text' => 'CD is perpendicular to BC', 'correct' => false],
                    ['text' => 'AB is parallel to CD', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which one of the following sets is the solution of $\\log_{3}x+\\log_{3}(x-2)=1$?',
                'type' => 'multiple_choice',
                'answer' => '\\{3\\}',
                'options' => [
                    ['text' => '\\{-1,3\\}', 'correct' => false],
                    ['text' => '\\{3\\}', 'correct' => true],
                    ['text' => '\\{2\\}', 'correct' => false],
                    ['text' => '\\{0,2\\}', 'correct' => false],
                ],
            ],
            [
                'text' => 'What is the coefficient of $x^{3}y^{4}$ in the expansion of $(x-2y)^{7}$?',
                'type' => 'multiple_choice',
                'answer' => '560',
                'options' => [
                    ['text' => '35', 'correct' => false],
                    ['text' => '70', 'correct' => false],
                    ['text' => '560', 'correct' => true],
                    ['text' => '-280', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which one of the following equations represents a line that passes through the points $(2,-1)$ and $(-3, 4)$?',
                'type' => 'multiple_choice',
                'answer' => 'x+y-1=0',
                'options' => [
                    ['text' => 'x+y-1=0', 'correct' => true],
                    ['text' => 'x+y+1=0', 'correct' => false],
                    ['text' => 'x-y-1=0', 'correct' => false],
                    ['text' => 'x-y+1=0', 'correct' => false],
                ],
            ],
            [
                'text' => 'Consider the greatest integer function defined by $f(x)=\\lfloor x-1\\rfloor$. Then which of the following sets is the domain of f?',
                'type' => 'multiple_choice',
                'answer' => 'The set of real numbers',
                'options' => [
                    ['text' => 'The set of rational numbers', 'correct' => false],
                    ['text' => 'The set of integers', 'correct' => false],
                    ['text' => 'The set of real numbers', 'correct' => true],
                    ['text' => 'The set of natural numbers', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which one of the following is a source of cash loan?',
                'type' => 'multiple_choice',
                'answer' => 'Investors involved in home construction for a community',
                'options' => [
                    ['text' => 'Non-government organization to alleviate public problems', 'correct' => false],
                    ['text' => 'Investors involved in home construction for a community', 'correct' => true],
                    ['text' => 'Group of investors committed in drilling out underground water', 'correct' => false],
                    ['text' => 'A money line groups investing on health improvement sectors', 'correct' => false],
                ],
            ],
            [
                'text' => 'Consider the data: 11, 13, 15, 17, 19, 21. Which one of the following is mean deviation from the mean?',
                'type' => 'multiple_choice',
                'answer' => '3',
                'options' => [
                    ['text' => '4', 'correct' => false],
                    ['text' => '3.5', 'correct' => false],
                    ['text' => '4.5', 'correct' => false],
                    ['text' => '3', 'correct' => true],
                ],
            ],
            [
                'text' => 'Consider the figure where ABCD is a rectangle. Which one of the following vectors is equal to $\\vec{AB}+\\vec{CD}+\\vec{BC}$?',
                'type' => 'multiple_choice',
                'answer' => '\\vec{AD}',
                'options' => [
                    ['text' => '\\vec{CD}', 'correct' => false],
                    ['text' => '\\vec{AC}', 'correct' => false],
                    ['text' => '\\vec{AD}', 'correct' => true],
                    ['text' => '\\vec{BD}', 'correct' => false],
                ],
            ],
            [
                'text' => 'Given the functions $f(x)=ax^{2}$ and $g(x)=ax^{2}+c,$ for $a<0$ and $c>0.$ Then which of the following statements is true about the graph of f and g?',
                'type' => 'multiple_choice',
                'answer' => 'The graph of f is a downward parabola, and the graph of g is obtained from that of f by lifting it upward by c units',
                'options' => [
                    ['text' => 'The graph of f is upward parabola, and the graph of g is obtained from that of f by lifting it downward by c units', 'correct' => false],
                    ['text' => 'The graph of f is a downward parabola, and the graph of g is obtained from that of f by shifting it to the right by c units', 'correct' => false],
                    ['text' => 'The graph of f is an upward parabola, and the graph of g is obtained from that of f by lifting it upward by c units', 'correct' => false],
                    ['text' => 'The graph of f is a downward parabola, and the graph of g is obtained from that of f by lifting it upward by c units', 'correct' => true],
                ],
            ],
            [
                'text' => 'Consider the test results of 20 students: 13, 14, 14, 15, 19, 18, 13, 15, 16, 16, 17, 18, 15, 13, 14, 16, 14, 18, 16, 16. Which one of the following numbers is the mode of the above data?',
                'type' => 'multiple_choice',
                'answer' => '16',
                'options' => [
                    ['text' => '16', 'correct' => true],
                    ['text' => '15', 'correct' => false],
                    ['text' => '14', 'correct' => false],
                    ['text' => '18', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which one of the following is NOT a power function?',
                'type' => 'multiple_choice',
                'answer' => 'f(x)=3^{x}',
                'options' => [
                    ['text' => 'f(x)=x^{3}', 'correct' => false],
                    ['text' => 'f(x)=3^{x}', 'correct' => true],
                    ['text' => 'f(x)=4x^{-6}', 'correct' => false],
                    ['text' => 'f(x)=7x^{\\frac{-1}{3}}', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which one of the following statements is true about the given numbers and points on the number line?',
                'type' => 'multiple_choice',
                'answer' => 'There is a one-to-one correspondence between the set of real numbers and points on the number line',
                'options' => [
                    ['text' => 'There is a one-to-one correspondence between the set of natural numbers and points on the number line', 'correct' => false],
                    ['text' => 'There is a one-to-one correspondence between the set of rational numbers and points on the number line', 'correct' => false],
                    ['text' => 'There is a one-to-one correspondence between the set of irrational numbers and points on the number line', 'correct' => false],
                    ['text' => 'There is a one-to-one correspondence between the set of real numbers and points on the number line', 'correct' => true],
                ],
            ],
            [
                'text' => 'In the figure below, let $m(\\angle DAC)=15^{\\circ}$ and $m(\\text{arc } BC)=70^{\\circ}$. Then what is the measure of arc CD?',
                'type' => 'multiple_choice',
                'answer' => '40^{\\circ}',
                'options' => [
                    ['text' => '42.5^{\\circ}', 'correct' => false],
                    ['text' => '55^{\\circ}', 'correct' => false],
                    ['text' => '30^{\\circ}', 'correct' => false],
                    ['text' => '40^{\\circ}', 'correct' => true],
                ],
            ],
            [
                'text' => 'Which of the following statements defines a circle?',
                'type' => 'multiple_choice',
                'answer' => 'It is the set of points in a plane each of which is equidistant from a fixed point in the plane',
                'options' => [
                    ['text' => 'It is the set of points in a plane formed by the intersection of two secants in the plane', 'correct' => false],
                    ['text' => 'It is the set of points in a space formed by the intersection of two secants in the space', 'correct' => false],
                    ['text' => 'It is the set of points in a space each of which is equidistant from a fixed point in the space', 'correct' => false],
                    ['text' => 'It is the set of points in a plane each of which is equidistant from a fixed point in the plane', 'correct' => true],
                ],
            ],
            [
                'text' => 'Given the problem: Maximize $Z=3x+y$ subject to: $x+y\\ge2, y+2x\\le4, y\\ge1, x\\ge0.$ Which one of the following is the maximum value of Z?',
                'type' => 'multiple_choice',
                'answer' => '5.5',
                'options' => [
                    ['text' => '2', 'correct' => false],
                    ['text' => '5.5', 'correct' => true],
                    ['text' => '4', 'correct' => false],
                    ['text' => '5.8', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which one of the following is true about definite integrals?',
                'type' => 'multiple_choice',
                'answer' => '\\int_{a}^{b}(f(x)+g(x))dx=\\int_{a}^{b}f(x)dx+\\int_{a}^{b}g(x)dx',
                'options' => [
                    ['text' => '\\int_{-a}^{a}f(x)dx=0, a\\ne0', 'correct' => false],
                    ['text' => '\\int_{a}^{b}(f(x)+g(x))dx=\\int_{a}^{b}f(x)dx+\\int_{a}^{b}g(x)dx', 'correct' => true],
                    ['text' => '\\int_{a}^{c}f(x)dx=\\int_{b}^{c}f(x)dx', 'correct' => false],
                    ['text' => '\\int_{a}^{b}(f(x)-g(x))dx=\\int_{b}^{a}(g(x)-f(x))dx', 'correct' => false],
                ],
            ],
            [
                'text' => 'Consider the right-angled triangle $\\triangle ABC$ below, where $AC=5$ cm and $BC=4$ cm. Then which one of the following is the length of BD (altitude)?',
                'type' => 'multiple_choice',
                'answer' => '2.4 cm',
                'options' => [
                    ['text' => '5.76 cm', 'correct' => false],
                    ['text' => '2.4 cm', 'correct' => true],
                    ['text' => '5 cm', 'correct' => false],
                    ['text' => '7 cm', 'correct' => false],
                ],
            ],
            [
                'text' => 'Let $r_{1}$ and $r_{2}$ be the roots of the quadratic equation $2x^{2}+3x-4=0.$ Then which one of the following is equal to $\\frac{1}{r_{1}^{2}}+\\frac{1}{r_{2}^{2}}$?',
                'type' => 'multiple_choice',
                'answer' => '\\frac{25}{16}',
                'options' => [
                    ['text' => '\\frac{3}{4}', 'correct' => false],
                    ['text' => '\\frac{25}{16}', 'correct' => true],
                    ['text' => '\\frac{3}{16}', 'correct' => false],
                    ['text' => '\\frac{1}{4}', 'correct' => false],
                ],
            ],
            [
                'text' => 'A spherical ball has diameter 30 cm. Then what is its surface area (in $\\text{cm}^{2}$)?',
                'type' => 'multiple_choice',
                'answer' => '900\\pi',
                'options' => [
                    ['text' => '3600\\pi', 'correct' => false],
                    ['text' => '1000\\pi', 'correct' => false],
                    ['text' => '900\\pi', 'correct' => true],
                    ['text' => '600\\pi', 'correct' => false],
                ],
            ],
            [
                'text' => 'Consider the graph of a polynomial function below (having roots at $x = -1, 0, 1$). Which one of the following functions represents the graph?',
                'type' => 'multiple_choice',
                'answer' => 'f(x)=x^{3}-x',
                'options' => [
                    ['text' => 'f(x)=x^{3}+x+1', 'correct' => false],
                    ['text' => 'f(x)=x^{3}-x+1', 'correct' => false],
                    ['text' => 'f(x)=x^{3}-x', 'correct' => true],
                    ['text' => 'f(x)=x^{3}+x^{2}', 'correct' => false],
                ],
            ],
            [
                'text' => 'What is the transpose of the matrix $M=\\begin{pmatrix}1&2&1\\\\0&-1&3\\\\2&1&5\\end{pmatrix}$?',
                'type' => 'multiple_choice',
                'answer' => '\\begin{pmatrix}1&0&2\\\\2&-1&1\\\\1&3&5\\end{pmatrix}',
                'options' => [
                    ['text' => '\\begin{pmatrix}1&0&2\\\\2&-1&1\\\\1&3&5\\end{pmatrix}', 'correct' => true],
                    ['text' => '\\begin{pmatrix}1&2&1\\\\2&-1&3\\\\0&1&5\\end{pmatrix}', 'correct' => false],
                    ['text' => '\\begin{pmatrix}2&1&5\\\\0&-1&3\\\\1&2&1\\end{pmatrix}', 'correct' => false],
                    ['text' => '\\begin{pmatrix}1&2&2\\\\0&-1&1\\\\1&3&5\\end{pmatrix}', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which one of the following sets is the domain of the rational function $f(x)=\\frac{x^{3}+x^{2}}{x^{4}+2x^{2}-3}$?',
                'type' => 'multiple_choice',
                'answer' => '\\mathbb{R}\\backslash\\{-1,1\\}',
                'options' => [
                    ['text' => '\\mathbb{R}\\backslash\\{1\\}', 'correct' => false],
                    ['text' => '\\mathbb{R}\\backslash\\{-1,1\\}', 'correct' => true],
                    ['text' => '\\mathbb{R}\\backslash\\{-3,1\\}', 'correct' => false],
                    ['text' => '\\mathbb{R}\\backslash\\{-1,1,-3\\}', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which of the following statements is true in borrowing money?',
                'type' => 'multiple_choice',
                'answer' => 'Borrowing money involves an agreement to repay the principal amount along with accrued interest',
                'options' => [
                    ['text' => 'The borrower only pays back the principal amount', 'correct' => false],
                    ['text' => 'The lender assumes no risk when giving out a loan', 'correct' => false],
                    ['text' => 'Borrowing money involves an agreement to repay the principal amount along with accrued interest', 'correct' => true],
                    ['text' => 'Collateral is always required for any type of financial borrowing', 'correct' => false],
                ],
            ],
            [
                'text' => 'Let $f(x)=\\frac{2x+1}{x-1}$. Which of the following equations is the equation of the tangent line to the graph of f at $(2, f(2))$?',
                'type' => 'multiple_choice',
                'answer' => '3x+y=11',
                'options' => [
                    ['text' => '3x+y=11', 'correct' => true],
                    ['text' => 'y-3x=-1', 'correct' => false],
                    ['text' => 'x+3y=17', 'correct' => false],
                    ['text' => '3x-y=1', 'correct' => false],
                ],
            ],
            [
                'text' => 'What is the measure of each interior angle of a regular polygon with 15 sides?',
                'type' => 'multiple_choice',
                'answer' => '156^{\\circ}',
                'options' => [
                    ['text' => '144^{\\circ}', 'correct' => false],
                    ['text' => '150^{\\circ}', 'correct' => false],
                    ['text' => '156^{\\circ}', 'correct' => true],
                    ['text' => '162^{\\circ}', 'correct' => false],
                ],
            ],
            [
                'text' => 'Let $f(x)=x^{3}+4x$ and $g(x)=3x^{3}-x^{2}.$ What is the derivative of $(f+g)(x)$?',
                'type' => 'multiple_choice',
                'answer' => '12x^{2}-2x+4',
                'options' => [
                    ['text' => '12x^{2}-2x+4', 'correct' => true],
                    ['text' => '4x^{3}-x^{2}+4x', 'correct' => false],
                    ['text' => '12x^{2}-x+4', 'correct' => false],
                    ['text' => '9x^{2}-2x+4', 'correct' => false],
                ],
            ],
            [
                'text' => 'Let $A=\\{x\\in\\mathbb{R}:x^{3}-x=0\\}$ and $B=\\{x\\in\\mathbb{Z}:-1\\le x<3\\}$. What is the relative complement of B with respect to A (i.e., $A\\backslash B$)?',
                'type' => 'multiple_choice',
                'answer' => '\\emptyset',
                'options' => [
                    ['text' => '\\{2\\}', 'correct' => false],
                    ['text' => '\\{0,1\\}', 'correct' => false],
                    ['text' => '\\emptyset', 'correct' => true],
                    ['text' => '\\{-1,0,1\\}', 'correct' => false],
                ],
            ],
            [
                'text' => 'Given the set $B=\\{\\emptyset, \\{-2,0\\}\\}$, what is the power set of B?',
                'type' => 'multiple_choice',
                'answer' => '\\{\\emptyset, \\{\\emptyset\\}, \\{\\{-2,0\\}\\}, \\{\\emptyset, \\{-2,0\\}\\}\\}',
                'options' => [
                    ['text' => '\\{\\emptyset, \\{-2,0\\}\\}', 'correct' => false],
                    ['text' => '\\{\\emptyset, \\{\\emptyset\\}, \\{\\{-2,0\\}\\}, \\{\\emptyset, \\{-2,0\\}\\}\\}', 'correct' => true],
                    ['text' => '\\{\\{\\emptyset\\}, \\{\\{-2,0\\}\\}\\}', 'correct' => false],
                    ['text' => '\\{\\emptyset, \\{-2\\}, \\{0\\}, \\{2\\}\\}', 'correct' => false],
                ],
            ],
            [
                'text' => 'What is the simplified form of $\\log_{16}(4)-\\log_{2}(\\sqrt{12.5})+\\log_{0.5}(2)$?',
                'type' => 'multiple_choice',
                'answer' => '-\\log_{2}(5)',
                'options' => [
                    ['text' => '\\log_{2}(5)', 'correct' => false],
                    ['text' => '1-\\log_{2}(5)', 'correct' => false],
                    ['text' => '-\\log_{2}(5)', 'correct' => true],
                    ['text' => '0', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which statement is true about the graphs of the exponential functions $f(x)=a^{x}$ and $g(x)=(\\frac{1}{a})^{x},$ where $a > 1$?',
                'type' => 'multiple_choice',
                'answer' => 'They are reflections of each other across the y-axis',
                'options' => [
                    ['text' => 'They are reflections of each other across the x-axis', 'correct' => false],
                    ['text' => 'They are reflections of each other across the y-axis', 'correct' => true],
                    ['text' => 'They never intersect each other', 'correct' => false],
                    ['text' => 'Both functions are monotonically increasing', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which of the following statements is NOT true about the mean of a given data set?',
                'type' => 'multiple_choice',
                'answer' => 'It must always be one of the actual data values present in the set',
                'options' => [
                    ['text' => 'It is highly affected by extreme values (outliers)', 'correct' => false],
                    ['text' => 'The sum of the deviations of the items from the mean is always zero', 'correct' => false],
                    ['text' => 'It must always be one of the actual data values present in the set', 'correct' => true],
                    ['text' => 'It uses every value in the data set for its calculation', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which one of the following numbers is an irrational number?',
                'type' => 'multiple_choice',
                'answer' => '\\pi',
                'options' => [
                    ['text' => '3.14159 (terminating)', 'correct' => false],
                    ['text' => '\\sqrt{16}', 'correct' => false],
                    ['text' => '\\frac{22}{7}', 'correct' => false],
                    ['text' => '\\pi', 'correct' => true],
                ],
            ],
            [
                'text' => 'What is the area of the parallelogram spanned by the vectors $\\vec{u}=\\hat{i}-2\\hat{j}+\\hat{k}$ and $\\vec{v}=2\\hat{i}+2\\hat{j}-\\hat{k}$?',
                'type' => 'multiple_choice',
                'answer' => '3\\sqrt{5}',
                'options' => [
                    ['text' => '\\sqrt{14}', 'correct' => false],
                    ['text' => '3\\sqrt{5}', 'correct' => true],
                    ['text' => '9', 'correct' => false],
                    ['text' => '\\sqrt{35}', 'correct' => false],
                ],
            ],
            [
                'text' => 'What is the fundamental period of the function $f(x)=\\sin(x)$?',
                'type' => 'multiple_choice',
                'answer' => '2\\pi',
                'options' => [
                    ['text' => '\\pi/2', 'correct' => false],
                    ['text' => '\\pi', 'correct' => false],
                    ['text' => '2\\pi', 'correct' => true],
                    ['text' => '4\\pi', 'correct' => false],
                ],
            ],
            [
                'text' => 'What is the simplified form of the expression $(\\sqrt{45}+\\frac{1}{\\sqrt{5}})(\\sqrt{5}-\\sqrt{20})$?',
                'type' => 'multiple_choice',
                'answer' => '-16',
                'options' => [
                    ['text' => '16', 'correct' => false],
                    ['text' => '-16', 'correct' => true],
                    ['text' => '8', 'correct' => false],
                    ['text' => '-8', 'correct' => false],
                ],
            ],
            [
                'text' => 'In statistical sampling, if a population is divided into homogeneous groups and a random sample is drawn from each group, this method is known as:',
                'type' => 'multiple_choice',
                'answer' => 'Stratified sampling',
                'options' => [
                    ['text' => 'Simple random sampling', 'correct' => false],
                    ['text' => 'Cluster sampling', 'correct' => false],
                    ['text' => 'Stratified sampling', 'correct' => true],
                    ['text' => 'Systematic sampling', 'correct' => false],
                ],
            ],
            [
                'text' => 'A mathematics exam contains 10 multiple-choice questions and 3 short-answer questions. According to the multiplication principle, how many ways can a student select exactly one multiple-choice question and exactly one short-answer question to solve first?',
                'type' => 'multiple_choice',
                'answer' => '30',
                'options' => [
                    ['text' => '13', 'correct' => false],
                    ['text' => '30', 'correct' => true],
                    ['text' => '10^{3}', 'correct' => false],
                    ['text' => '\\binom{13}{2}', 'correct' => false],
                ],
            ],
            [
                'text' => 'A translation vector maps $(0,0)$ to the point $(-2, 4)$. Under this same translation, what is the image of the point $(3, 1)$?',
                'type' => 'multiple_choice',
                'answer' => '(1,5)',
                'options' => [
                    ['text' => '(5, -3)', 'correct' => false],
                    ['text' => '(1,5)', 'correct' => true],
                    ['text' => '(-6,4)', 'correct' => false],
                    ['text' => '(-5,3)', 'correct' => false],
                ],
            ],
            [
                'text' => 'If the initial point of a vector is $A(2,-1,4)$ and the terminal point is $B(4,3,2)$, what is the position vector $\\vec{AB}$?',
                'type' => 'multiple_choice',
                'answer' => '\\langle2,4,-2\\rangle',
                'options' => [
                    ['text' => '\\langle-2,-4,2\\rangle', 'correct' => false],
                    ['text' => '\\langle6,2,6\\rangle', 'correct' => false],
                    ['text' => '\\langle2,4,-2\\rangle', 'correct' => true],
                    ['text' => '\\langle8,-3,8\\rangle', 'correct' => false],
                ],
            ],
            [
                'text' => 'Let vector $\\vec{u}$ have an initial point at $(1, 2)$ and a terminal point at $(-3, 6)$. What are the components of the vector $-\\frac{1}{2}\\vec{u}$?',
                'type' => 'multiple_choice',
                'answer' => '\\langle2,-2\\rangle',
                'options' => [
                    ['text' => '\\langle2,-2\\rangle', 'correct' => true],
                    ['text' => '\\langle-2,2\\rangle', 'correct' => false],
                    ['text' => '\\langle4,-4\\rangle', 'correct' => false],
                    ['text' => '\\langle1,-1\\rangle', 'correct' => false],
                ],
            ],
            [
                'text' => 'Consider the rational function $f(x)=\\frac{x^{2}-4}{x-2}$. The domain of f is the set of all real numbers EXCEPT:',
                'type' => 'multiple_choice',
                'answer' => '2',
                'options' => [
                    ['text' => '-2', 'correct' => false],
                    ['text' => '2', 'correct' => true],
                    ['text' => '0', 'correct' => false],
                    ['text' => 'The domain is all real numbers', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which of the following properties of matrices and scalar multiplication r is TRUE for any two matrices A and B of the same dimension?',
                'type' => 'multiple_choice',
                'answer' => 'r(A+B)=rA+rB',
                'options' => [
                    ['text' => 'r(AB)=(rA)(rB)', 'correct' => false],
                    ['text' => 'r(A+B)=rA+rB', 'correct' => true],
                    ['text' => '(A+B)^{T}=A^{T}-B^{T}', 'correct' => false],
                    ['text' => '\\det(A+B)=\\det(A)+\\det(B)', 'correct' => false],
                ],
            ],
            [
                'text' => 'If A is a $3\\times3$ square matrix, which of the following is always true about its transpose $A^{T}$?',
                'type' => 'multiple_choice',
                'answer' => '\\det(A^{T})=\\det(A)',
                'options' => [
                    ['text' => '\\det(A^{T})=-\\det(A)', 'correct' => false],
                    ['text' => '\\det(A^{T})=\\frac{1}{\\det(A)}', 'correct' => false],
                    ['text' => '\\det(A^{T})=\\det(A)', 'correct' => true],
                    ['text' => 'A^{T}=A^{-1}', 'correct' => false],
                ],
            ],
            [
                'text' => 'Let A be an invertible $3\\times3$ square matrix with determinant $|A|=4.$ What is the determinant of $2(A^{-1})$?',
                'type' => 'multiple_choice',
                'answer' => '2',
                'options' => [
                    ['text' => '\\frac{1}{2}', 'correct' => false],
                    ['text' => '2', 'correct' => true],
                    ['text' => '8', 'correct' => false],
                    ['text' => '\\frac{1}{4}', 'correct' => false],
                ],
            ],
            [
                'text' => 'What is the solution set for the radical equation $\\sqrt{x^{2}+3x}=2$?',
                'type' => 'multiple_choice',
                'answer' => '\\{1,-4\\}',
                'options' => [
                    ['text' => '\\{1,-4\\}', 'correct' => true],
                    ['text' => '\\{1,4\\}', 'correct' => false],
                    ['text' => '\\{-1,4\\}', 'correct' => false],
                    ['text' => '\\{-1,-4\\}', 'correct' => false],
                ],
            ],
            [
                'text' => 'Using logarithm rules, which expression is equivalent to $\\log_{3}(9x^{2})$?',
                'type' => 'multiple_choice',
                'answer' => '2+2\\log_{3}(x)',
                'options' => [
                    ['text' => '2\\log_{3}(3x)', 'correct' => false],
                    ['text' => '2+2\\log_{3}(x)', 'correct' => true],
                    ['text' => '9\\log_{3}(x^{2})', 'correct' => false],
                    ['text' => '3+2\\log_{3}(x)', 'correct' => false],
                ],
            ],
            [
                'text' => 'Given the exponential functions $f(x)=2^{x}$ and $g(x)=0.5^{x}$ which statement describes their monotonicity?',
                'type' => 'multiple_choice',
                'answer' => 'f(x) is increasing and g(x) is decreasing',
                'options' => [
                    ['text' => 'Both functions are increasing', 'correct' => false],
                    ['text' => 'Both functions are decreasing', 'correct' => false],
                    ['text' => 'f(x) is decreasing and g(x) is increasing', 'correct' => false],
                    ['text' => 'f(x) is increasing and g(x) is decreasing', 'correct' => true],
                ],
            ],
            [
                'text' => 'In an arithmetic progression, the first term is 11 and the common difference is -13. What is the sum of the first 7 terms?',
                'type' => 'multiple_choice',
                'answer' => '-196',
                'options' => [
                    ['text' => '-28', 'correct' => false],
                    ['text' => '-196', 'correct' => true],
                    ['text' => '-67', 'correct' => false],
                    ['text' => '196', 'correct' => false],
                ],
            ],
            [
                'text' => 'In a geometric sequence, the first term is $g_{1}=2$ and the fifth term is $g_{5}=8$ (assume the common ratio is positive). What is the value of the 13th term ($g_{13}$)?',
                'type' => 'multiple_choice',
                'answer' => '128',
                'options' => [
                    ['text' => '32', 'correct' => false],
                    ['text' => '64', 'correct' => false],
                    ['text' => '128', 'correct' => true],
                    ['text' => '256', 'correct' => false],
                ],
            ],
            [
                'text' => 'The infinite repeating decimal $0.373737...$ can be expressed as which rational fraction in lowest terms?',
                'type' => 'multiple_choice',
                'answer' => '\\frac{37}{99}',
                'options' => [
                    ['text' => '\\frac{37}{100}', 'correct' => false],
                    ['text' => '\\frac{37}{99}', 'correct' => true],
                    ['text' => '\\frac{37}{90}', 'correct' => false],
                    ['text' => '\\frac{1}{3}', 'correct' => false],
                ],
            ],
            [
                'text' => 'According to the properties of integration, which of the following is equivalent to $\\int(3f(x)-g(x))dx$?',
                'type' => 'multiple_choice',
                'answer' => '\\int3f(x)dx-\\int g(x)dx',
                'options' => [
                    ['text' => '3\\int f(x)dx \\cdot \\int g(x)dx', 'correct' => false],
                    ['text' => '\\int3f(x)dx-\\int g(x)dx', 'correct' => true],
                    ['text' => '3(\\int f(x)dx-\\int g(x)dx)', 'correct' => false],
                    ['text' => '\\int f(x)dx-3\\int g(x)dx', 'correct' => false],
                ],
            ],
            [
                'text' => 'Three vertices of a parallelogram ABCD are $A(0,0), B(5,0),$ and $C(7,4).$ If AD is parallel to BC, what are the coordinates of vertex D?',
                'type' => 'multiple_choice',
                'answer' => '(2,4)',
                'options' => [
                    ['text' => '(2,4)', 'correct' => true],
                    ['text' => '(-2,4)', 'correct' => false],
                    ['text' => '(12, 4)', 'correct' => false],
                    ['text' => '(2,-4)', 'correct' => false],
                ],
            ],
            [
                'text' => 'If $\\alpha$ and $\\beta$ are complementary angles $(\\alpha+\\beta=90^{\\circ})$, which of the following trigonometric relations is always true?',
                'type' => 'multiple_choice',
                'answer' => '\\sin(\\alpha)=\\cos(\\beta)',
                'options' => [
                    ['text' => '\\sin(\\alpha)=\\sin(\\beta)', 'correct' => false],
                    ['text' => '\\tan(\\alpha)=\\tan(\\beta)', 'correct' => false],
                    ['text' => '\\sin(\\alpha)=\\cos(\\beta)', 'correct' => true],
                    ['text' => '\\sec(\\alpha)=\\cos(\\beta)', 'correct' => false],
                ],
            ],
            [
                'text' => 'In descriptive statistics, the third decile ($D_{3}$) corresponds to which percentile?',
                'type' => 'multiple_choice',
                'answer' => '30th percentile',
                'options' => [
                    ['text' => '3rd percentile', 'correct' => false],
                    ['text' => '30th percentile', 'correct' => true],
                    ['text' => '33rd percentile', 'correct' => false],
                    ['text' => '70th percentile', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which one of the following statements defines a matrix?',
                'type' => 'multiple_choice',
                'answer' => 'A matrix is a rectangular array of numbers',
                'options' => [
                    ['text' => 'A matrix is a rectangular array of numbers', 'correct' => true],
                    ['text' => 'A matrix is a vertical array of letters', 'correct' => false],
                    ['text' => 'A matrix is a horizontal array of letters', 'correct' => false],
                    ['text' => 'A matrix is a circular array of numbers', 'correct' => false],
                ],
            ],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'topic_id' => $topicId,
                'question_text' => $q['text'],
                'question_type' => $q['type'],
                'answer' => $q['answer'],
                'approved' => 1,
                'points' => 1,
                'order_number' => $order,
                'created_by' => $createdBy,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('exam_questions')->insertOrIgnore([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'order_number' => $order,
                'points' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($q['options'] as $opt) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_text' => $opt['text'],
                    'is_correct' => $opt['correct'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $order++;
        }

        $this->command->info("Seeded " . count($questions) . " questions for '$examTitle'.");
    }
}
