// Mengambil data dari API Serverless Vercel (MongoDB Atlas)
let cachedGameData = null;
const SEEN_STORAGE_KEY = 'luminas_seen_questions_v1';
let memorySeenFallback = { easy: [], medium: [], hard: [] };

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

export function shuffleArray(items) {
  const arr = [...items];
  for (let i = arr.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [arr[i], arr[j]] = [arr[j], arr[i]];
  }
  return arr;
}

function readSeenMap() {
  try {
    const raw = localStorage.getItem(SEEN_STORAGE_KEY);
    if (!raw) return { easy: [], medium: [], hard: [] };
    const parsed = JSON.parse(raw);
    return {
      easy: Array.isArray(parsed.easy) ? parsed.easy.map(String) : [],
      medium: Array.isArray(parsed.medium) ? parsed.medium.map(String) : [],
      hard: Array.isArray(parsed.hard) ? parsed.hard.map(String) : []
    };
  } catch {
    return { ...memorySeenFallback };
  }
}

function writeSeenMap(seenMap) {
  memorySeenFallback = seenMap;
  try {
    localStorage.setItem(SEEN_STORAGE_KEY, JSON.stringify(seenMap));
  } catch {
    // Ignore storage quota or private-mode errors
  }
}

export function getAllSeenQuestionIds() {
  const seen = readSeenMap();
  return [...new Set([...seen.easy, ...seen.medium, ...seen.hard])];
}

export function resetSeenLevels(levels = []) {
  if (!Array.isArray(levels) || levels.length === 0) return;
  const seen = readSeenMap();
  for (const lvl of levels) {
    const key = String(lvl || '').toLowerCase();
    if (key in seen) {
      seen[key] = [];
    }
  }
  writeSeenMap(seen);
}

export function markQuestionAsSeen(question) {
  if (!question) return;
  const id = question._id || question.id;
  if (!id) return;
  const level = String(question.level || question.difficulty || 'easy').toLowerCase();
  const seen = readSeenMap();
  const bucket = seen[level] || [];
  const idStr = String(id);
  if (!bucket.includes(idStr)) {
    bucket.push(idStr);
    seen[level] = bucket;
    writeSeenMap(seen);
  }
}

export async function fetchGameData({ fresh = false, excludeSeen = true } = {}) {
  if (cachedGameData && !fresh) return cachedGameData;

  const excludeIds = fresh && excludeSeen ? getAllSeenQuestionIds() : [];
  const res = await fetch(`/api/game-data?t=${Date.now()}`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    cache: 'no-store',
    body: JSON.stringify({ excludeIds })
  });

  if (!res.ok) throw new Error('Gagal memuat data dari server');
  const data = await res.json();
  if (data.status !== 'success') {
    throw new Error(data.message || 'Gagal mengambil data MongoDB');
  }

  if (data.poolInfo && Array.isArray(data.poolInfo.resetLevels) && data.poolInfo.resetLevels.length > 0) {
    resetSeenLevels(data.poolInfo.resetLevels);
  }

  cachedGameData = data;
  return data;
}

export async function getQuestions(limit = 30, level = '', { fresh = false } = {}) {
  const data = await fetchGameData({ fresh, excludeSeen: true });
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
