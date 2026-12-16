# Luminas Clash Backend 🔧

Backend API menggunakan **Node.js Serverless Functions** dan **MongoDB Atlas**.

---

## 📂 Struktur

```
backend/
├── api/
│   └── game-data.js    # Endpoint untuk fetch questions & cards
├── .env                # MongoDB connection string
├── .gitignore
├── package.json
└── README.md
```

---

## 🚀 Setup

### 1. Install Dependencies
```bash
cd backend
npm install
```

### 2. Configure Environment
Buat file `.env`:
```env
MONGODB_URI=mongodb+srv://user:pass@cluster.mongodb.net/luminas_clash?retryWrites=true&w=majority
```

### 3. Test Locally
```bash
npm run dev
```

Akses: `http://localhost:3000/api/game-data`

---

## 📡 API Endpoint

### `GET /api/game-data`

**Response:**
```json
{
  "status": "success",
  "questions": [
    {
      "question_text": "...",
      "option_a": "...",
      "option_b": "...",
      "option_c": "...",
      "option_d": "...",
      "correct_option": "A",
      "difficulty": "easy"
    }
  ],
  "cards": [
    {
      "name": "Time Freeze",
      "rarity": "common",
      "effect_code": "time_freeze",
      "value": 10,
      "description": "...",
      "icon": "time-freeze"
    }
  ]
}
```

---

## 🗄️ Database Schema

### Collection: `questions`
- 10 soal `difficulty: "easy"`
- 10 soal `difficulty: "medium"`
- 10 soal `difficulty: "hard"`

### Collection: `cards`
- Common cards (rarity: "common")
- Legendary cards (rarity: "legendary")

---

## 🔐 Security

- ⚠️ **JANGAN commit file `.env`** ke Git
- ✅ Gunakan environment variables di Vercel dashboard
- ✅ MongoDB connection menggunakan SSL/TLS

---

## 🚢 Deployment

```bash
npm run deploy
```

Set environment variable `MONGODB_URI` di Vercel dashboard.
