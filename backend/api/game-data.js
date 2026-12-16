import { MongoClient } from 'mongodb';
import dotenv from 'dotenv';

// Load .env for local development (Vercel dashboard injects env vars in production)
dotenv.config();

let cachedClient = null;

async function connectToDatabase() {
  const uri = process.env.MONGODB_URI;
  if (!uri) {
    throw new Error('MONGODB_URI environment variable is not configured');
  }
  if (cachedClient) return cachedClient;
  const client = new MongoClient(uri);
  await client.connect();
  cachedClient = client;
  return client;
}

async function sampleQuestionsByDifficulty(questionsCol, difficulty, size = 10) {
  const docs = await questionsCol.aggregate([
    { $match: { $or: [{ difficulty }, { level: difficulty }] } },
    { $sample: { size } }
  ]).toArray();

  return docs.map((q) => ({
    ...q,
    difficulty: (q.difficulty || q.level || difficulty).toLowerCase(),
    level: (q.level || q.difficulty || difficulty).toLowerCase()
  }));
}

export default async function handler(req, res) {
  if (typeof res.setHeader === 'function') {
    res.setHeader('Cache-Control', 'no-store');
  }

  if (req.method === 'OPTIONS') {
    return res.status(200).end();
  }

  try {
    const client = await connectToDatabase();
    const db = client.db('luminas_clash');

    const questionsCol = db.collection('questions');
    const cardsCol = db.collection('cards');

    const [easy, medium, hard, cards] = await Promise.all([
      sampleQuestionsByDifficulty(questionsCol, 'easy', 10),
      sampleQuestionsByDifficulty(questionsCol, 'medium', 10),
      sampleQuestionsByDifficulty(questionsCol, 'hard', 10),
      cardsCol.find({}).toArray()
    ]);

    return res.status(200).json({
      status: 'success',
      questions: [...easy, ...medium, ...hard],
      cards
    });
  } catch (error) {
    return res.status(500).json({ status: 'error', message: error.message });
  }
}
