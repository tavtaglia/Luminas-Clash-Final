import { randomInt } from 'node:crypto';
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

function fisherYatesShuffle(items) {
  const arr = [...items];
  for (let i = arr.length - 1; i > 0; i--) {
    const j = randomInt(0, i + 1);
    [arr[i], arr[j]] = [arr[j], arr[i]];
  }
  return arr;
}

function parseExcludeIds(req) {
  let raw = [];

  if (req && req.body) {
    let body = req.body;
    if (typeof body === 'string') {
      try {
        body = JSON.parse(body);
      } catch {
        body = {};
      }
    }
    if (Array.isArray(body.excludeIds)) {
      raw = raw.concat(body.excludeIds);
    } else if (typeof body.excludeIds === 'string') {
      raw = raw.concat(body.excludeIds.split(','));
    }
  }

  if (req && req.query && req.query.exclude) {
    raw = raw.concat(String(req.query.exclude).split(','));
  }

  return new Set(
    raw
      .map((v) => String(v || '').trim())
      .filter(Boolean)
  );
}

async function resolveCollection(db, primaryName, fallbackName) {
  const primary = db.collection(primaryName);
  const count = await primary.estimatedDocumentCount();
  if (count > 0) return primary;
  return db.collection(fallbackName);
}

async function sampleQuestionsByDifficulty(questionsCol, difficulty, size = 10, excludeSet = new Set()) {
  const allDocs = await questionsCol
    .find({ $or: [{ level: difficulty }, { difficulty }] })
    .toArray();

  const unseen = [];
  const seen = [];

  for (const doc of allDocs) {
    const objectIdStr = doc._id ? String(doc._id) : '';
    const customIdStr = doc.id !== undefined && doc.id !== null ? String(doc.id) : '';
    const isExcluded =
      (objectIdStr && excludeSet.has(objectIdStr)) ||
      (customIdStr && excludeSet.has(customIdStr));

    if (isExcluded) {
      seen.push(doc);
    } else {
      unseen.push(doc);
    }
  }

  const shuffledUnseen = fisherYatesShuffle(unseen);
  let picked = shuffledUnseen.slice(0, size);
  let wrapped = false;

  if (picked.length < size) {
    wrapped = true;
    const shuffledSeen = fisherYatesShuffle(seen);
    picked = [...picked, ...shuffledSeen.slice(0, size - picked.length)];
  }

  const normalized = picked.map((q) => ({
    ...q,
    difficulty: String(q.difficulty || q.level || difficulty).toLowerCase(),
    level: String(q.level || q.difficulty || difficulty).toLowerCase()
  }));

  return {
    questions: normalized,
    totalInLevel: allDocs.length,
    unseenBeforePick: unseen.length,
    wrapped
  };
}

export default async function handler(req, res) {
  if (typeof res.setHeader === 'function') {
    res.setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, proxy-revalidate');
    res.setHeader('Pragma', 'no-cache');
    res.setHeader('Expires', '0');
  }

  if (req && req.method === 'OPTIONS') {
    return res.status(200).end();
  }

  try {
    const client = await connectToDatabase();
    const db = client.db('luminas_clash');

    const questionsCol = await resolveCollection(db, 'question', 'questions');
    const cardsCol = await resolveCollection(db, 'card', 'cards');
    const excludeSet = parseExcludeIds(req);

    const [easyRes, mediumRes, hardRes, cards] = await Promise.all([
      sampleQuestionsByDifficulty(questionsCol, 'easy', 10, excludeSet),
      sampleQuestionsByDifficulty(questionsCol, 'medium', 10, excludeSet),
      sampleQuestionsByDifficulty(questionsCol, 'hard', 10, excludeSet),
      cardsCol.find({}).toArray()
    ]);

    const resetLevels = [];
    if (easyRes.wrapped) resetLevels.push('easy');
    if (mediumRes.wrapped) resetLevels.push('medium');
    if (hardRes.wrapped) resetLevels.push('hard');

    return res.status(200).json({
      status: 'success',
      questions: [...easyRes.questions, ...mediumRes.questions, ...hardRes.questions],
      cards,
      poolInfo: {
        totalQuestions: easyRes.totalInLevel + mediumRes.totalInLevel + hardRes.totalInLevel,
        perLevel: {
          easy: { total: easyRes.totalInLevel, unseenBeforePick: easyRes.unseenBeforePick },
          medium: { total: mediumRes.totalInLevel, unseenBeforePick: mediumRes.unseenBeforePick },
          hard: { total: hardRes.totalInLevel, unseenBeforePick: hardRes.unseenBeforePick }
        },
        resetLevels
      }
    });
  } catch (error) {
    return res.status(500).json({ status: 'error', message: error.message });
  }
}
