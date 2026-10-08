const fs = require('fs').promises;
const path = require('path');

// Assuming you are using a standard ORM or query builder.
// Replace `db` with your actual database client (e.g., knex, sequelize, prisma).
const db = require('./path/to/your/db/connection'); 

async function seedManagementExam() {
  try {
    const filePath = path.join(__dirname, 'management_exam_seeder.json');
    const data = await fs.readFile(filePath, 'utf8');
    const questions = JSON.parse(data);

    console.log(`Starting to seed ${questions.length} questions...`);

    for (const q of questions) {
      // MAPPING: Ensure these fields match your database schema
      await db('questions').insert({
        category: q.category,
        question_text: q.question,
        options: JSON.stringify(q.options), // Storing as JSON string
        correct_answer: q.correct_answer,
        explanation: q.explanation,
        blooms_level: q.blooms_level,
        created_at: new Date(),
        updated_at: new Date()
      });
      console.log(`Inserted: ${q.question.substring(0, 50)}...`);
    }

    console.log('Seeding completed successfully!');
  } catch (error) {
    console.error('Error seeding data:', error);
  } finally {
    // db.destroy(); // If using knex, close connection
  }
}

seedManagementExam();
