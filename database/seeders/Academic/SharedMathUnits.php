<?php

namespace Database\Seeders\Academic;

trait SharedMathUnits
{
    public function getSharedUnits1to5(): array
    {
        return [
            [
                'title' => 'Unit 1: Sequences and Series',
                'description' => 'Sequences, arithmetic and geometric progressions, sigma notation, infinite series, and applications.',
                'topics' => [
                    [
                        'name' => '1.1 Sequences',
                        'description' => 'Fundamental concepts of sequences.',
                        'subtopics' => [
                            ['name' => '1.1.1 Definition of a Sequence', 'content' => 'A sequence as an ordered list of numbers following a specific pattern or rule, including finite and infinite sequences.'],
                            ['name' => '1.1.2 Recursion Formulas and General Terms', 'content' => 'Defining sequences using recursive formulas (a_n+1 in terms of a_n) and explicit/general term formulas (a_n in terms of n).'],
                        ],
                    ],
                    [
                        'name' => '1.2 Arithmetic Sequences and Geometric Sequences',
                        'description' => 'Properties of AP and GP.',
                        'subtopics' => [
                            ['name' => '1.2.1 Properties and Common Difference of Arithmetic Progressions', 'content' => 'Arithmetic sequences with constant common difference d, general term a_n = a_1 + (n-1)d, and properties.'],
                            ['name' => '1.2.2 Properties and Common Ratio of Geometric Progressions', 'content' => 'Geometric sequences with constant common ratio r, general term a_n = a_1 * r^(n-1), and properties.'],
                        ],
                    ],
                    [
                        'name' => '1.3 The Sigma Notation and Partial Sums',
                        'description' => 'Summation notation and series formulas.',
                        'subtopics' => [
                            ['name' => '1.3.1 Sigma (Σ) Notation Properties', 'content' => 'Using sigma notation for compact representation of sums, index manipulation, and linearity properties.'],
                            ['name' => '1.3.2 Formula for the Sum of Arithmetic and Geometric Series', 'content' => 'S_n = n/2(2a_1 + (n-1)d) for AP and S_n = a_1(1-r^n)/(1-r) for GP.'],
                        ],
                    ],
                    [
                        'name' => '1.4 Infinite Series',
                        'description' => 'Convergence and divergence of infinite series.',
                        'subtopics' => [
                            ['name' => '1.4.1 Convergence and Divergence Criteria', 'content' => 'Conditions under which an infinite series converges to a finite sum or diverges.'],
                            ['name' => '1.4.2 Sum of an Infinite Geometric Series (|r|<1)', 'content' => 'S = a_1/(1-r) when |r| < 1, and conditions for convergence.'],
                        ],
                    ],
                    [
                        'name' => '1.5 Applications of Sequences and Series',
                        'description' => 'Real-world applications of sequences and series in finance, science, and everyday problems.',
                        'subtopics' => [
                            ['name' => 'Compound Interest and Annuities', 'content' => 'Using geometric sequences and series to model compound interest, savings plans, and loan payments.'],
                            ['name' => 'Growth and Decay Models', 'content' => 'Population growth, radioactive decay, and depreciation modeled using geometric progressions.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 2: Introduction to Limits and Continuity',
                'description' => 'Limits of sequences and functions, continuity, and their foundational role in calculus.',
                'topics' => [
                    [
                        'name' => '2.1 Limits of Sequences of Numbers',
                        'description' => 'Understanding convergence of number sequences.',
                        'subtopics' => [
                            ['name' => '2.1.1 Convergence of Number Sequences', 'content' => 'A sequence converges if its terms approach a unique finite limit as n approaches infinity.'],
                            ['name' => '2.1.2 Upper and Lower Bounds', 'content' => 'Bounded sequences, supremum and infimum, and the Monotone Convergence Theorem.'],
                        ],
                    ],
                    [
                        'name' => '2.2 Limits of Functions',
                        'description' => 'Formal and intuitive understanding of function limits.',
                        'subtopics' => [
                            ['name' => '2.2.1 Intuitive and Formal Definition of a Limit', 'content' => 'The epsilon-delta definition of a limit and intuitive graphical interpretation.'],
                            ['name' => '2.2.2 One-Sided Limits (Left-hand and Right-hand)', 'content' => 'Left-hand limit (x→c⁻) and right-hand limit (x→c⁺) and their relationship to the two-sided limit.'],
                            ['name' => '2.2.3 Basic Limit Theorems and Indeterminate Forms (0/0, ∞/∞)', 'content' => 'Sum, product, quotient, and composition rules for limits; handling indeterminate forms.'],
                            ['name' => '2.2.4 Limits at Infinity and Infinite Limits', 'content' => 'Behavior of functions as x→∞ or x→-∞, and vertical asymptotes.'],
                        ],
                    ],
                    [
                        'name' => '2.3 Continuity of a Function',
                        'description' => 'When and why functions are continuous.',
                        'subtopics' => [
                            ['name' => '2.3.1 Definition of Continuity at a Point and on an Interval', 'content' => 'A function is continuous at c if lim(x→c) f(x) = f(c); continuity on closed intervals.'],
                            ['name' => '2.3.2 Properties of Continuous Functions', 'content' => 'Intermediate Value Theorem, Extreme Value Theorem, and algebra of continuous functions.'],
                        ],
                    ],
                    [
                        'name' => '2.4 Exercises on Applications of Limits',
                        'description' => 'Practical problems involving limits in real-world contexts.',
                        'subtopics' => [
                            ['name' => 'Applied Limit Problems', 'content' => 'Solving word problems involving instantaneous velocity, area approximation, and limiting behavior.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 3: Introduction to Differential Calculus',
                'description' => 'Derivatives, differentiation rules, and their foundational concepts.',
                'topics' => [
                    [
                        'name' => '3.1 Introduction to Derivatives',
                        'description' => 'The concept and definition of the derivative.',
                        'subtopics' => [
                            ['name' => '3.1.1 Rates of Change and the Slopes of Tangent Lines', 'content' => 'Average rate of change as slope of secant line, instantaneous rate of change as slope of tangent.'],
                            ['name' => '3.1.2 Definition of the Derivative of a Function', 'content' => 'f\'(x) = lim(h→0) [f(x+h) - f(x)]/h as the limit of the difference quotient.'],
                        ],
                    ],
                    [
                        'name' => '3.2 Derivatives of Some Functions',
                        'description' => 'Standard differentiation formulas.',
                        'subtopics' => [
                            ['name' => '3.2.1 Derivatives of Polynomial, Rational, and Power Functions', 'content' => 'Power rule, sum rule, and derivatives of rational functions using algebraic simplification.'],
                            ['name' => '3.2.2 Derivatives of Trigonometric, Exponential, and Logarithmic Functions', 'content' => 'Derivatives of sin x, cos x, tan x, e^x, ln x, and their applications.'],
                        ],
                    ],
                    [
                        'name' => '3.3 Derivatives of Combinations and Compositions of Functions',
                        'description' => 'Advanced differentiation rules.',
                        'subtopics' => [
                            ['name' => '3.3.1 Product Rule and Quotient Rule', 'content' => '(fg)\' = f\'g + fg\' and (f/g)\' = (f\'g - fg\')/g².'],
                            ['name' => '3.3.2 The Chain Rule for Composite Functions', 'content' => 'd/dx f(g(x)) = f\'(g(x)) · g\'(x) for differentiating composite functions.'],
                            ['name' => '3.3.3 Higher-Order Derivatives', 'content' => 'Second, third, and nth derivatives and their notation (f\'\', f\'\'\', f^(n)).'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 4: Applications of Differential Calculus',
                'description' => 'Using derivatives to find extrema, optimize, and solve rate problems.',
                'topics' => [
                    [
                        'name' => '4.1 Extreme Values of Functions',
                        'description' => 'Finding local and global maxima and minima.',
                        'subtopics' => [
                            ['name' => '4.1.1 Critical Points, Local Maxima, and Local Minima', 'content' => 'Critical points where f\'(x) = 0 or f\'(x) is undefined; identifying local extrema.'],
                            ['name' => '4.1.2 The First and Second Derivative Tests', 'content' => 'First derivative test using sign changes; second derivative test using concavity.'],
                        ],
                    ],
                    [
                        'name' => '4.2 Minimization and Maximization Problems (Optimization)',
                        'description' => 'Solving real-world optimization problems.',
                        'subtopics' => [
                            ['name' => '4.2.1 Real-World Word Problems (Finding Optimal Dimensions, Max Revenue)', 'content' => 'Setting up equations from word problems, finding critical points, and verifying max/min using derivatives.'],
                        ],
                    ],
                    [
                        'name' => '4.3 Rate of Change',
                        'description' => 'Related rates and applications.',
                        'subtopics' => [
                            ['name' => '4.3.1 Related Rates Problems', 'content' => 'Differentiating with respect to time to relate rates of change of multiple variables in applied contexts.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 5: Introduction to Integral Calculus',
                'description' => 'Antiderivatives, integration techniques, definite integrals, and the Fundamental Theorem.',
                'topics' => [
                    [
                        'name' => '5.1 Integration as a Reverse Process of Differentiation',
                        'description' => 'Antiderivatives and indefinite integrals.',
                        'subtopics' => [
                            ['name' => '5.1.1 Antiderivatives and Indefinite Integrals', 'content' => 'The concept of antiderivatives, indefinite integral notation, and the constant of integration.'],
                            ['name' => '5.1.2 Basic Integration Formulas', 'content' => 'Integration formulas derived from differentiation rules: power rule, trigonometric, exponential, and logarithmic integrals.'],
                        ],
                    ],
                    [
                        'name' => '5.2 Techniques of Integration',
                        'description' => 'Methods for evaluating integrals.',
                        'subtopics' => [
                            ['name' => '5.2.1 Integration by Substitution (U-Substitution)', 'content' => 'Changing variables to simplify integrals using the chain rule in reverse.'],
                            ['name' => '5.2.2 Integration by Parts', 'content' => '∫u dv = uv - ∫v du, choosing u and dv strategically for products of functions.'],
                        ],
                    ],
                    [
                        'name' => '5.3 Definite Integrals, Area, and the Fundamental Theorem of Calculus',
                        'description' => 'Connecting differentiation and integration.',
                        'subtopics' => [
                            ['name' => '5.3.1 Evaluation of Definite Integrals', 'content' => 'Computing definite integrals using antiderivatives and the Fundamental Theorem of Calculus.'],
                            ['name' => '5.3.2 Area Under a Curve', 'content' => 'Using definite integrals to find areas between curves and the x-axis.'],
                        ],
                    ],
                    [
                        'name' => '5.4 Applications of Integral Calculus',
                        'description' => 'Practical uses of integration.',
                        'subtopics' => [
                            ['name' => 'Area Between Curves', 'content' => 'Finding the area enclosed between two functions using definite integrals.'],
                            ['name' => 'Displacement and Distance from Velocity', 'content' => 'Using integration of velocity functions to find displacement and total distance traveled.'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
