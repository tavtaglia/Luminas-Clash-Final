// Mengambil data dari API Serverless Vercel (MongoDB Atlas)
let cachedGameData = null;

const CARD_IMAGE_MAP = {
  'time-freeze': 'time-freeze.png',
  'eliminator': 'eliminator.png',
  'shield': 'shield.png',
  'poison': 'poison.png',
  'healing': 'healing.png',
  'hp-restore': 'healing.png',
  'second-chance': 'shield.png',
  'chrono': 'chrono.png',
  'double-turn': 'chrono.png',
  'eclipse': 'eclipse.png',
  'judgment-eclipse': 'eclipse.png',
  'overheal': 'overheal.png',
  'mystic-oracle': 'overheal.png'
};

export function getCardImagePath(card) {
  const iconKey = (card && card.icon ? String(card.icon) : '').trim().toLowerCase();
  const mappedFile = CARD_IMAGE_MAP[iconKey];
  if (mappedFile) {
    return `/assets/images/CARD/${mappedFile}`;
  }
  if (iconKey) {
    return `/assets/images/CARD/${iconKey}.png`;
  }
  return '/assets/images/krt-blk-1.png';
}

export function resolveAvatarPath(rawAvatar, charName = '') {
  if (rawAvatar) {
    if (rawAvatar.startsWith('/assets/images/')) return rawAvatar;
    const filename = rawAvatar.split('/').pop();
    if (filename) return `/assets/images/${filename}`;
  }
  return charName === 'Cowok'
    ? '/assets/images/avatar-cowok.png'
    : '/assets/images/avatar-cewek.png';
}

export async function fetchGameData({ fresh = false } = {}) {
  if (cachedGameData && !fresh) return cachedGameData;
  const res = await fetch('/api/game-data', { cache: 'no-store' });
  if (!res.ok) throw new Error('Gagal memuat data dari server');
  const data = await res.json();
  if (data.status !== 'success') {
    throw new Error(data.message || 'Gagal mengambil data MongoDB');
  }
  cachedGameData = data;
  return data;
}

export async function getQuestions(limit = 30, level = '', { fresh = false } = {}) {
  const data = await fetchGameData({ fresh });
  let questions = data.questions || [];
  if (level) {
    const target = level.toLowerCase();
    questions = questions.filter(
      (q) => ((q.difficulty || q.level || '').toLowerCase() === target)
    );
  }
  return questions.slice(0, limit);
}

export async function getCards() {
  const data = await fetchGameData();
  return data.cards || [];
}

function shuffleArray(items) {
  const arr = [...items];
  for (let i = arr.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [arr[i], arr[j]] = [arr[j], arr[i]];
  }
  return arr;
}

export function formatQuestionsForQuiz(rawQuestions) {
  const labels = ['A', 'B', 'C', 'D'];
  return rawQuestions.map((row, idx) => {
    const pertanyaan = row.question_text || row.question || row.soal || '';
    const kunciAsli = String(row.correct_option || row.answer || row.correct_answer || 'A')
      .trim()
      .toUpperCase();

    const rawOptions = {
      A: row.option_a ?? '',
      B: row.option_b ?? '',
      C: row.option_c ?? '',
      D: row.option_d ?? ''
    };

    const teksJawabanBenar = rawOptions[kunciAsli] ?? rawOptions.A;
    const teksPilihan = shuffleArray(Object.values(rawOptions));

    let kunciBaru = 'A';
    const pilihanBaru = teksPilihan.map((teks, i) => {
      const opsi = labels[i];
      if (teks === teksJawabanBenar) {
        kunciBaru = opsi;
      }
      return { opsi, teks };
    });

    return {
      id: row._id || row.id || idx + 1,
      level: String(row.difficulty || row.level || 'easy').toLowerCase(),
      pertanyaan,
      kunci: kunciBaru,
      pilihan: pilihanBaru
    };
  });
}
