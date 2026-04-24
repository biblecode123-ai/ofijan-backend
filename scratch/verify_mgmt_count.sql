SELECT e.id, e.exam_title, COUNT(q.id) as total_questions
FROM exams e
LEFT JOIN questions q ON q.exam_id = e.id
WHERE e.exam_title = 'Management Exit Exam 2018'
GROUP BY e.id;
