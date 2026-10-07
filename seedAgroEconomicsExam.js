const fs = require('fs').promises;
const path = require('path');
// Adjust the path to your actual database connection file
const db = require('./db'); // Ensure this file exists and exports your DB connection

async function seedAgroEconomicsExam() {
  try {
    const filePath = path.join(__dirname, 'data', 'agro_economics_questions.json');
    const data = await fs.readFile(filePath, 'utf8');
    const questions = JSON.parse(data);

    console.log(`Starting to seed ${questions.length} Agro Economics questions...`);

    for (const q of questions) {
      await db('questions').insert({
        category: q.category,
        question_text: q.question,
        options: JSON.stringify(q.options),
        correct_answer: q.correct_answer,
        explanation: q.explanation,
        blooms_level: q.blooms_level,
        created_at: new Date(),
        updated_at: new Date()
      });
      console.log(`Inserted: ${q.question.substring(0, 50)}...`);
    }

    console.log('Seeding Agro Economics questions completed successfully!');
  } catch (error) {
    console.error('Error seeding data:', error);
  } finally {
    // db.destroy(); // Uncomment if using Knex to close connection
  }
}

seedAgroEconomicsExam();
