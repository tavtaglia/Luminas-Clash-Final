# LUMINAS CLASH 🎮⚔️

**Knowledge is Your Greatest Weapon.**

Game kuis edukatif 1v1 berbasis web dengan sistem kartu strategi.

---

## 📂 Struktur Project

```
luminas-clash/
├── frontend/                # 🎨 Frontend Files
│   ├── pages/              # HTML pages (5 files)
│   │   ├── index.html      # Landing page (Tes_TA.php converted)
│   │   ├── input_nama.html # Player name input
│   │   ├── pilih_chr.html  # Character selection
│   │   ├── card_common.html # Common card draw
│   │   ├── legend_card.html # Legendary card draw
│   │   ├── kuis.html       # Main game/quiz
│   │   └── hasil.html      # Game results
│   ├── css/                # Stylesheets (8 files)
│   │   ├── global.css
│   │   ├── landing.css
│   │   ├── input_nama.css
│   │   ├── pilih_chr.css
│   │   ├── card.css
│   │   ├── kuis.css
│   │   └── hasil.css
│   ├── js/                 # JavaScript modules
│   │   ├── api.js          # API fetch wrapper
│   │   ├── logic.js        # Game logic
│   │   └── bgm.js          # Background music control
│   └── assets/             # Static assets
│       ├── images/         # PNG/JPG images + CARD folder
│       ├── audio/          # Background music & SFX
│       └── fonts/          # Custom fonts (Hafigde, etc)
│
├── backend/                # ⚙️ Backend Files
│   ├── api/                # Vercel Serverless Functions
│   │   └── game-data.js    # MongoDB API endpoint
│   └── .env                # Environment variables (MongoDB URI)
│
├── .gitignore              # Git ignore (node_modules, .env)
├── package.json            # Dependencies
└── README.md               # This file
```

---

## 🛠️ Tech Stack

### **Frontend:**
- **HTML5** - Semantic markup
- **CSS3** - Custom styling (no framework)
- **Vanilla JavaScript (ES6)** - Modular architecture
- **GSAP** - Scroll animations
- **Font Awesome 6.4.2** - Icons
- **Web Audio API** - Sound effects & BGM

### **Backend:**
- **Node.js** - Vercel Serverless Functions
- **MongoDB** - Database (MongoDB Atlas)
- **MongoDB Driver** - Database client (v7.10.0)

---

## 🚀 Setup & Installation

### 1. Install Dependencies
```bash
npm install
```

### 2. Configure Environment Variables
Buat file `backend/.env`:
```env
MONGODB_URI=mongodb+srv://username:password@cluster.mongodb.net/luminas_clash?retryWrites=true&w=majority
```

### 3. Database Collections

**Collection: `questions`**
```json
{
  "question_text": "Pertanyaan?",
  "option_a": "Pilihan A",
  "option_b": "Pilihan B",
  "option_c": "Pilihan C",
  "option_d": "Pilihan D",
  "correct_option": "A",
  "difficulty": "easy" // easy | medium | hard
}
```

**Collection: `cards`**
```json
{
  "name": "Time Freeze",
  "rarity": "common", // common | legendary
  "effect_code": "time_freeze",
  "value": 10,
  "description": "Menghentikan waktu sementara",
  "icon": "time-freeze"
}
```

---

## 🎮 Cara Main

1. **Input Nama** - Masukkan nama 2 pemain
2. **Toss Coin** - Sistem lempar koin untuk giliran pertama
3. **Pilih Karakter** - Pemenang koin pilih karakter dulu
4. **Battle Arena** - Jawab 30 soal bergantian (3 level: Easy → Medium → Hard)
5. **Gunakan Kartu** - Kartu didapat setelah streak jawaban benar
6. **Pemenang** - Pemain dengan HP tersisa terbanyak menang!

---

## 📦 Deployment (Vercel)

### Deploy ke Vercel:
```bash
# Install Vercel CLI
npm install -g vercel

# Login
vercel login

# Deploy
vercel
```

### Konfigurasi Vercel:
- **Build Command:** (kosongkan - static site)
- **Output Directory:** `frontend/pages`
- **Environment Variables:** Tambahkan `MONGODB_URI` di Vercel dashboard

---

## 🔧 Development

### Run Local (Frontend)
Buka `frontend/pages/index.html` di browser atau gunakan Live Server.

### Test API Endpoint
```bash
# Jalankan Vercel dev server
vercel dev
```

---

## 📝 Notes

- **Migration Status:** ⚠️ Project sedang migrasi dari PHP+MySQL ke Node.js+MongoDB
- **PHP Files:** File `.php` lama masih ada di root (akan dihapus setelah migrasi selesai)
- **Frontend Path:** Semua path di HTML perlu update ke struktur folder baru

---

## 👥 Credits

**Game Design & Development**
- Full-stack custom built
- No frameworks used (vanilla all the way! 🎉)

---

## 📄 License

ISC License

---

**Built with ❤️ for educational purposes**
