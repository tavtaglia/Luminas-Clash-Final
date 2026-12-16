// Mengambil data dari API Serverless Vercel (MongoDB Atlas)
let cachedGameData = null;

async function fetchGameData() {
  if (cachedGameData) return cachedGameData;
  const res = await fetch('/api/game-data');
  if (!res.ok) throw new Error('Gagal memuat data dari server');
  const data = await res.json();
  if (data.status !== 'success') {
    throw new Error(data.message || 'Gagal mengambil data MongoDB');
  }
  cachedGameData = data;
  return data;
}

export async function getQuestions(limit = 30, level = '') {
  const data = await fetchGameData();
  let questions = data.questions || [];
  if (level) {
    questions = questions.filter((q) => q.level === level);
  }
  return questions.slice(0, limit);
}

export async function getCards() {
  const data = await fetchGameData();
  return data.cards || [];
}
