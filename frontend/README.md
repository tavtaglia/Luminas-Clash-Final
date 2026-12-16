# Luminas Clash Frontend 🎨

Frontend game kuis edukatif 1v1 menggunakan **Vanilla JavaScript, HTML5, dan CSS3**.

---

## 📂 Struktur

```
frontend/
├── pages/              # HTML pages
│   ├── index.html      # Landing page
│   ├── input_nama.html # Input nama pemain
│   ├── pilih_chr.html  # Pilih karakter
│   ├── card_common.html # Ambil kartu common
│   ├── legend_card.html # Ambil kartu legendary
│   ├── kuis.html       # Game arena
│   └── hasil.html      # Hasil pertandingan
├── css/                # Stylesheets
├── js/                 # JavaScript modules
│   ├── api.js          # API calls
│   ├── logic.js        # Game logic
│   └── bgm.js          # Background music
└── assets/
    ├── images/         # Gambar (PNG/JPG)
    ├── audio/          # Audio files
    └── fonts/          # Font files
```

---

## 🎮 Flow Halaman

```
index.html (Landing)
    ↓
input_nama.html (Input Nama + Toss Coin)
    ↓
pilih_chr.html (Pilih Karakter)
    ↓
kuis.html (Main Game)
    ↓ (after 3 correct answers)
card_common.html (Ambil Kartu Common)
    ↓ (back to game)
kuis.html
    ↓ (after 6 or 12 correct streak)
legend_card.html (Ambil Kartu Legendary)
    ↓ (back to game)
kuis.html
    ↓ (game selesai)
hasil.html (Hasil Akhir)
```

---

## 🛠️ Tech Stack

- **HTML5** - Semantic structure
- **CSS3** - Custom animations & responsive design
- **Vanilla JavaScript (ES6)**
  - ES Modules (`import/export`)
  - Async/Await
  - Fetch API
  - sessionStorage (game state)
- **GSAP** - Scroll animations
- **Font Awesome** - Icons
- **Web Audio API** - Sound effects

---

## 🎯 Game Features

### Session Storage Keys:
```javascript
// Player data
sessionStorage.getItem("player1_name")
sessionStorage.getItem("player2_name")
sessionStorage.getItem("giliranPertama")
sessionStorage.getItem("giliranAktif")

// Player avatars
sessionStorage.getItem(`${playerName}_avatar`)
sessionStorage.getItem(`${playerName}_charName`)

// Game state
sessionStorage.getItem("hpPlayer")        // {player1: 100, player2: 80}
sessionStorage.getItem("totalBenar")      // {player1: 15, player2: 12}
sessionStorage.getItem("streakBeruntun")  // {player1: 3, player2: 0}
sessionStorage.getItem("indexSoal")       // current question index

// Card inventory
sessionStorage.getItem(`dek_${playerName}`)         // Array kartu aktif (max 3)
sessionStorage.getItem(`riwayat_dek_${playerName}`) // Array semua kartu yang pernah diambil

// BGM state
sessionStorage.getItem("luminas_muted")   // "true" / "false"
sessionStorage.getItem("luminas_bgm_time") // Current playback time
```

---

## 🎨 Custom Fonts

### Hafigde
- File: `assets/fonts/Hafigde.ttf` / `Hafigde.otf`
- Usage: Judul, button, badge

### Valley Sans (Plus Jakarta Sans)
- Google Fonts
- Usage: Body text, paragraf

---

## 🔊 Audio System

### Background Music
- File: `assets/audio/bgm_adventure.mp3`
- Control: Toggle button (bottom-right)
- State: Persisten via sessionStorage

### Sound Effects
- Menggunakan Web Audio API
- Oscillator-based tones
- Frequencies: 440Hz (normal), 880Hz (success), 180Hz (error)

---

## 📱 Responsive Design

- Mobile-first approach
- Breakpoints:
  - Desktop: `max-width: 1200px`
  - Tablet: `max-width: 860px`
  - Mobile: `max-width: 600px`

---

## ⚠️ Notes

**Path Updates Needed:**
Setelah restrukturisasi folder, path di HTML perlu update:
- CSS: `../css/global.css`
- JS: `../js/api.js`
- Images: `../assets/images/avatar.png`
- Audio: `../assets/audio/bgm.mp3`

---

## 🚀 Development

### Local Development
1. Gunakan **Live Server** (VS Code extension)
2. Atau serve static files dengan:
   ```bash
   npx serve frontend/pages
   ```

### Production Build
Tidak perlu build process - semua file sudah static!

---

**No frameworks. No build tools. Pure vanilla. 🍦**
