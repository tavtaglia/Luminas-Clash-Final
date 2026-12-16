import { MongoClient } from 'mongodb';
import { readFile } from 'fs/promises';
import dotenv from 'dotenv';

dotenv.config();

const uri = process.env.MONGODB_URI;

async function importData() {
  console.log('📦 Importing data to MongoDB Atlas...\n');
  
  try {
    // Connect
    const client = new MongoClient(uri);
    await client.connect();
    console.log('✅ Connected to MongoDB Atlas\n');

    const db = client.db('luminas_clash');

    // Import Questions
    console.log('📝 Importing questions...');
    const questionsData = JSON.parse(
      await readFile('./sample-data/questions.json', 'utf-8')
    );
    
    const questionsCol = db.collection('questions');
    await questionsCol.deleteMany({}); // Clear existing
    const questionsResult = await questionsCol.insertMany(questionsData);
    console.log(`   ✅ ${questionsResult.insertedCount} questions imported`);

    // Count by difficulty
    const easyCount = await questionsCol.countDocuments({ difficulty: 'easy' });
    const mediumCount = await questionsCol.countDocuments({ difficulty: 'medium' });
    const hardCount = await questionsCol.countDocuments({ difficulty: 'hard' });
    console.log(`   - Easy: ${easyCount}`);
    console.log(`   - Medium: ${mediumCount}`);
    console.log(`   - Hard: ${hardCount}\n`);

    // Import Cards
    console.log('🃏 Importing cards...');
    const cardsData = JSON.parse(
      await readFile('./sample-data/cards.json', 'utf-8')
    );
    
    const cardsCol = db.collection('cards');
    await cardsCol.deleteMany({}); // Clear existing
    const cardsResult = await cardsCol.insertMany(cardsData);
    console.log(`   ✅ ${cardsResult.insertedCount} cards imported`);

    // Count by rarity
    const commonCount = await cardsCol.countDocuments({ rarity: 'common' });
    const legendaryCount = await cardsCol.countDocuments({ rarity: 'legendary' });
    console.log(`   - Common: ${commonCount}`);
    console.log(`   - Legendary: ${legendaryCount}\n`);

    await client.close();
    console.log('✅ Data import completed successfully!');
    
  } catch (error) {
    console.error('❌ Import failed!');
    console.error('Error:', error.message);
    process.exit(1);
  }
}

importData();
