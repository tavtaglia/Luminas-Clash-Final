import { MongoClient } from 'mongodb';
import dotenv from 'dotenv';

// Load .env at module level
dotenv.config();

const uri = process.env.MONGODB_URI;
let cachedClient = null;

async function connectToDatabase() {
  if (cachedClient) return cachedClient;
  const client = new MongoClient(uri);
  await client.connect();
  cachedClient = client;
  return client;
}

export default async function handler(req, res) {
  try {
    const client = await connectToDatabase();
    const db = client.db('luminas_clash');

    const questionsCol = db.collection('questions');
    const cardsCol = db.collection('cards');

    // Sesuaikan nama field tingkat kesulitan di tabel questions (misal: difficulty / level)
    const easy = await questionsCol.aggregate([
      { $match: { difficulty: 'easy' } },
      { $sample: { size: 10 } }
    ]).toArray();

    const medium = await questionsCol.aggregate([
      { $match: { difficulty: 'medium' } },
      { $sample: { size: 10 } }
    ]).toArray();

    const hard = await questionsCol.aggregate([
      { $match: { difficulty: 'hard' } },
      { $sample: { size: 10 } }
    ]).toArray();

    // Ambil semua 8 kartu dari collection cards
    const cards = await cardsCol.find({}).toArray();

    res.status(200).json({
      status: 'success',
      questions: [...easy, ...medium, ...hard],
      cards: cards
    });
  } catch (error) {
    res.status(500).json({ status: 'error', message: error.message });
  }
}