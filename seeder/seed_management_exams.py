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

# Data transformed from the 2017 Management Exam
data = [
    {
        'q': 'ABC Company wants to differentiate its brand by delivering a product that competitors are unable to offer the difference. Such differentiation criteria are?',
        'c': 'Management', 'ch': '2017 Exam', 't': 'Strategic Management',
        'opts': [('a', 'Distinctive'), ('b', 'Profitable'), ('c', 'Communicable'), ('d', 'Affordable')],
        'ans': 'a', 'expl': 'A differentiation criterion must be distinctive.', 'bloom': 'Comprehension', 'diff': 'Moderate', 'type': 'Conceptual'
    },
    {
        'q': 'While conducting human resource planning, if a surplus of employee is expected what is activity of human resource planners?',
        'c': 'Management', 'ch': '2017 Exam', 't': 'HR Planning',
        'opts': [('a', 'Reducing working hours or job sharing'), ('b', 'Hiring temporary employees'), ('c', 'Reducing turnover'), ('d', 'Subcontracting')],
        'ans': 'a', 'expl': 'Options for surplus include reduced hours, job sharing.', 'bloom': 'Application', 'diff': 'Moderate', 'type': 'Conceptual'
    },
    # ... I will populate more from the provided data ...
]

def seed():
    conn = sqlite3.connect('management_exams.db')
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
            cursor.execute("INSERT INTO question_options (question_id, option_label, option_text) VALUES (?, ? , ?)", (question_id, label, text))
        
    conn.commit()
    conn.close()
    print("Management exam database seeded successfully.")

if __name__ == '__main__':
    seed()
