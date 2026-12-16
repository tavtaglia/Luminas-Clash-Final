import { MongoClient } from 'mongodb';
import dotenv from 'dotenv';

// Load environment variables
dotenv.config();

const uri = process.env.MONGODB_URI;

async function testConnection() {
  console.log('🔍 Testing MongoDB Atlas connection...\n');
  
  try {
    // Connect to MongoDB
    const client = new MongoClient(uri);
    await client.connect();
    console.log('✅ Successfully connected to MongoDB Atlas!\n');

    // Get database
    const db = client.db('luminas_clash');
    console.log('📊 Database: luminas_clash\n');

    // Check collections
    const collections = await db.listCollections().toArray();
    console.log('📁 Collections found:');
    collections.forEach(col => {
      console.log(`   - ${col.name}`);
    });
    console.log('');

    // Count documents in questions collection
    const questionsCol = db.collection('questions');
    const questionsCount = await questionsCol.countDocuments();
    console.log(`📝 Questions: ${questionsCount} documents`);

    // Count by difficulty
    const easyCount = await questionsCol.countDocuments({ difficulty: 'easy' });
    const mediumCount = await questionsCol.countDocuments({ difficulty: 'medium' });
    const hardCount = await questionsCol.countDocuments({ difficulty: 'hard' });
    
    console.log(`   - Easy: ${easyCount}`);
    console.log(`   - Medium: ${mediumCount}`);
    console.log(`   - Hard: ${hardCount}`);
    console.log('');

    // Count documents in cards collection
    const cardsCol = db.collection('cards');
    const cardsCount = await cardsCol.countDocuments();
    console.log(`🃏 Cards: ${cardsCount} documents`);

    // Count by rarity
    const commonCount = await cardsCol.countDocuments({ rarity: 'common' });
    const legendaryCount = await cardsCol.countDocuments({ rarity: 'legendary' });
    
    console.log(`   - Common: ${commonCount}`);
    console.log(`   - Legendary: ${legendaryCount}`);
    console.log('');

    // Sample question
    const sampleQuestion = await questionsCol.findOne();
    if (sampleQuestion) {
      console.log('📖 Sample Question:');
      console.log(`   ${sampleQuestion.question_text}`);
      console.log(`   Difficulty: ${sampleQuestion.difficulty}`);
      console.log('');
    }

    // Sample card
    const sampleCard = await cardsCol.findOne();
    if (sampleCard) {
      console.log('🎴 Sample Card:');
      console.log(`   ${sampleCard.name} (${sampleCard.rarity})`);
      console.log(`   ${sampleCard.description}`);
      console.log('');
    }

    // Close connection
    await client.close();
    console.log('✅ Connection test completed successfully!');
    
  } catch (error) {
    console.error('❌ Connection test failed!');
    console.error('Error:', error.message);
    process.exit(1);
  }
}

// Run test
testConnection();
