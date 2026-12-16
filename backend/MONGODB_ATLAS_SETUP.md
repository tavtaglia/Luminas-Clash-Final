# MongoDB Atlas Setup Guide 🗄️

Backend Luminas Clash menggunakan **MongoDB Atlas** (Cloud Database).

---

## 🔐 Current Configuration

**Connection String:**
```
mongodb+srv://kalilaaayasmine_db_user:mpccaerrNyNVR8PN@luminasclash.ubm2fvi.mongodb.net/luminas_clash?retryWrites=true&w=majority
```

**Database:** `luminas_clash`  
**Cluster:** `luminasclash.ubm2fvi.mongodb.net`  
**User:** `kalilaaayasmine_db_user`

---

## 📊 Database Schema

### Collection: `questions`

**Fields:**
```json
{
  "_id": ObjectId("..."),
  "question_text": "Apa ibukota Indonesia?",
  "option_a": "Jakarta",
  "option_b": "Bandung",
  "option_c": "Surabaya",
  "option_d": "Medan",
  "correct_option": "A",
  "difficulty": "easy"  // "easy" | "medium" | "hard"
}
```

**Required Documents:**
- Minimal 10 soal dengan `difficulty: "easy"`
- Minimal 10 soal dengan `difficulty: "medium"`
- Minimal 10 soal dengan `difficulty: "hard"`

**Total:** Minimal 30 soal

---

### Collection: `cards`

**Fields:**
```json
{
  "_id": ObjectId("..."),
  "name": "Time Freeze",
  "rarity": "common",  // "common" | "legendary"
  "effect_code": "time_freeze",
  "value": 10,
  "description": "Menghentikan waktu sementara pada pertanyaan",
  "icon": "time-freeze"
}
```

**Required Documents:**
- Minimal 5 kartu dengan `rarity: "common"`
- Minimal 3 kartu dengan `rarity: "legendary"`

**Card List:**

#### Common Cards:
1. **Time Freeze** - Hentikan timer
2. **Eliminator** - Hilangkan 2 jawaban salah
3. **Shield** - Lindungi dari pengurangan HP
4. **Second Chance** - Jawab ulang soal
5. **HP Restore** - Pulihkan HP

#### Legendary Cards:
1. **Judgment Eclipse** - Skip giliran lawan
2. **Double Turn** - Main 2x berturut-turut
3. **Mystic Oracle** - Lihat jawaban benar

---

## 🚀 Setup MongoDB Atlas

### 1. Akses MongoDB Atlas Dashboard
URL: https://cloud.mongodb.com/

**Login menggunakan:**
- Email: (email yang sudah terdaftar)
- Password: (password yang sudah diset)

### 2. Navigasi ke Cluster
1. Pilih cluster **luminasclash**
2. Klik **"Browse Collections"**
3. Pilih database **luminas_clash**

### 3. Import Sample Data

#### Import Questions:
```bash
# Gunakan MongoDB Compass atau mongoimport
mongoimport --uri "mongodb+srv://kalilaaayasmine_db_user:mpccaerrNyNVR8PN@luminasclash.ubm2fvi.mongodb.net/luminas_clash" --collection questions --file questions.json --jsonArray
```

#### Import Cards:
```bash
mongoimport --uri "mongodb+srv://kalilaaayasmine_db_user:mpccaerrNyNVR8PN@luminasclash.ubm2fvi.mongodb.net/luminas_clash" --collection cards --file cards.json --jsonArray
```

---

## 📝 Sample Data Files

### `questions.json` (Sample)
```json
[
  {
    "question_text": "Apa ibukota Indonesia?",
    "option_a": "Jakarta",
    "option_b": "Bandung",
    "option_c": "Surabaya",
    "option_d": "Medan",
    "correct_option": "A",
    "difficulty": "easy"
  },
  {
    "question_text": "Siapa penemu lampu pijar?",
    "option_a": "Albert Einstein",
    "option_b": "Thomas Edison",
    "option_c": "Nikola Tesla",
    "option_d": "Isaac Newton",
    "correct_option": "B",
    "difficulty": "medium"
  },
  {
    "question_text": "Berapa hasil dari integral x^2 dx?",
    "option_a": "x^3/3 + C",
    "option_b": "2x + C",
    "option_c": "x^2/2 + C",
    "option_d": "x^3 + C",
    "correct_option": "A",
    "difficulty": "hard"
  }
]
```

### `cards.json` (Sample)
```json
[
  {
    "name": "Time Freeze",
    "rarity": "common",
    "effect_code": "time_freeze",
    "value": 10,
    "description": "Menghentikan waktu sementara pada pertanyaan yang sedang berlangsung",
    "icon": "time-freeze"
  },
  {
    "name": "Eliminator",
    "rarity": "common",
    "effect_code": "eliminator",
    "value": 15,
    "description": "Menghilangkan dua pilihan jawaban yang salah",
    "icon": "eliminator"
  },
  {
    "name": "Shield",
    "rarity": "common",
    "effect_code": "shield",
    "value": 20,
    "description": "Melindungi dari serangan lawan atau pengurangan HP",
    "icon": "shield"
  },
  {
    "name": "Judgment Eclipse",
    "rarity": "legendary",
    "effect_code": "judgment_eclipse",
    "value": 50,
    "description": "Skip giliran lawan sekali",
    "icon": "judgment-eclipse"
  }
]
```

---

## 🔧 Test Connection

### Test dari Backend:
```bash
cd backend
node test-connection.js
```

### Test API Endpoint:
```bash
# Install Vercel CLI
npm install -g vercel

# Run local dev server
cd backend
vercel dev

# Test endpoint
curl http://localhost:3000/api/game-data
```

---

## 🔐 Security Best Practices

### 1. Network Access
- **Whitelist IP:** 0.0.0.0/0 (Allow from anywhere) - untuk Vercel
- Atau tambahkan IP spesifik di MongoDB Atlas → Network Access

### 2. Database User
- Username: `kalilaaayasmine_db_user`
- Role: **readWrite** on `luminas_clash` database

### 3. Environment Variables
⚠️ **JANGAN commit file `.env` ke Git!**

Tambahkan di `.gitignore`:
```
.env
.env.local
.env.production
```

---

## 🚢 Deployment ke Vercel

### 1. Set Environment Variable
Di Vercel Dashboard:
1. Buka project settings
2. Navigate ke **Environment Variables**
3. Tambahkan:
   - **Key:** `MONGODB_URI`
   - **Value:** `mongodb+srv://kalilaaayasmine_db_user:mpccaerrNyNVR8PN@luminasclash.ubm2fvi.mongodb.net/luminas_clash?retryWrites=true&w=majority`

### 2. Deploy
```bash
cd backend
vercel --prod
```

---

## 📊 Monitoring & Logs

### MongoDB Atlas Dashboard:
- **Metrics:** Monitor database performance
- **Logs:** View query logs
- **Alerts:** Setup alerts untuk downtime

### Vercel Dashboard:
- **Function Logs:** View API request logs
- **Analytics:** Monitor API usage

---

## 🐛 Troubleshooting

### Error: "Authentication failed"
✅ Cek username & password di connection string  
✅ Pastikan user ada di Database Access

### Error: "Network timeout"
✅ Cek Network Access whitelist  
✅ Pastikan IP 0.0.0.0/0 sudah ditambahkan

### Error: "Database not found"
✅ Pastikan database name `luminas_clash` sudah dibuat  
✅ Cek di MongoDB Atlas → Browse Collections

### Error: "Collection is empty"
✅ Import sample data menggunakan mongoimport  
✅ Atau tambah manual via MongoDB Compass

---

## 📚 Resources

- **MongoDB Atlas Docs:** https://docs.atlas.mongodb.com/
- **MongoDB Node.js Driver:** https://www.mongodb.com/docs/drivers/node/current/
- **Vercel Serverless Functions:** https://vercel.com/docs/functions/serverless-functions

---

**Status:** ✅ Backend sudah terkonfigurasi dengan MongoDB Atlas  
**Next Step:** Import sample data ke collections
