<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pertandingan - Luminas Clash</title>
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="hasil.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .btn-music-toggle {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(23, 49, 0, 0.9);
            border: 2px solid #FFDA00;
            color: #FFDA00;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 9999;
        }
    </style>
</head>

<body class="bg-hasil-page">

    <div class="hasil-container">
        <div class="winner-header">
            <div class="crown-icon">
                <svg width="42" height="34" viewBox="0 0 24 20" fill="#FFDA00" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 16L3 5L8.5 10L12 4L15.5 10L21 5L19 16H5Z" stroke="#1B4000" stroke-width="2" stroke-linejoin="round" />
                </svg>
            </div>

            <h1 class="winner-title" id="teks-pemenang-utama">Memuat Hasil...</h1>
            <p class="match-stats-info" id="stats-total-soal">30 Soal Pertandingan</p>
        </div>

        <div class="players-result-grid">
            <div class="player-card" id="card-p1">
                <div class="avatar-wrapper" id="wrapper-avatar-p1">
                    <img id="img-p1" src="avatar-cowok.png" alt="Player 1 Avatar">
                </div>

                <h2 class="player-name" id="name-p1">Challenger 1</h2>
                <span class="badge-status" id="badge-p1">Menang</span>

                <div class="score-board">
                    <div class="score-item">
                        <span class="score-number" id="benar-p1">0</span>
                        <span class="score-label">BENAR</span>
                    </div>
                    <div class="score-item">
                        <span class="score-number" id="salah-p1">0</span>
                        <span class="score-label">SALAH</span>
                    </div>
                </div>

                <div class="hp-section">
                    <div class="hp-header">
                        <span class="hp-title">Sisa HP</span>
                        <span class="hp-percent" id="text-hp-p1">100%</span>
                    </div>
                    <div class="hp-bar-bg">
                        <div class="hp-bar-fill" id="bar-hp-p1" style="width: 100%;"></div>
                    </div>
                </div>

                <div class="cards-inventory-used" id="inventory-p1"></div>
            </div>

            <div class="player-card" id="card-p2">
                <div class="avatar-wrapper" id="wrapper-avatar-p2">
                    <img id="img-p2" src="avatar-cewek.png" alt="Player 2 Avatar">
                </div>

                <h2 class="player-name" id="name-p2">Challenger 2</h2>
                <span class="badge-status" id="badge-p2">Kalah</span>

                <div class="score-board">
                    <div class="score-item">
                        <span class="score-number" id="benar-p2">0</span>
                        <span class="score-label">BENAR</span>
                    </div>
                    <div class="score-item">
                        <span class="score-number" id="salah-p2">0</span>
                        <span class="score-label">SALAH</span>
                    </div>
                </div>

                <div class="hp-section">
                    <div class="hp-header">
                        <span class="hp-title">Sisa HP</span>
                        <span class="hp-percent" id="text-hp-p2">0%</span>
                    </div>
                    <div class="hp-bar-bg">
                        <div class="hp-bar-fill" id="bar-hp-p2" style="width: 0%;"></div>
                    </div>
                </div>

                <div class="cards-inventory-used" id="inventory-p2"></div>
            </div>
        </div>

        <div class="hasil-actions-row">
            <button onclick="mainLagi()" class="btn-hasil btn-main-lagi">Main lagi</button>
            <button onclick="keMenuUtama()" class="btn-hasil btn-menu-utama">Menu utama</button>
        </div>
    </div>

    <audio id="bgMusic" loop preload="auto">
        <source src="audio/bgm_adventure.mp3" type="audio/mpeg">
    </audio>
    <button class="btn-music-toggle" id="musicToggleBtn" title="Toggle Backsound">
        <i class="fa-solid fa-volume-high" id="musicIcon"></i>
    </button>
    <script src="bgm.js"></script>

    <script>
        function playVictoryFanfare() {
            if (sessionStorage.getItem("luminas_muted") === "true") return;
            const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            const notes = [523.25, 659.25, 783.99, 1046.50, 783.99, 1046.50];
            const times = [0, 0.14, 0.28, 0.42, 0.65, 0.8];

            notes.forEach((freq, idx) => {
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'triangle';
                osc.frequency.setValueAtTime(freq, audioCtx.currentTime + times[idx]);
                gain.gain.setValueAtTime(0.2, audioCtx.currentTime + times[idx]);
                gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + times[idx] + 0.45);
                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(audioCtx.currentTime + times[idx]);
                osc.stop(audioCtx.currentTime + times[idx] + 0.45);
            });
        }

        window.addEventListener("DOMContentLoaded", () => {
            playVictoryFanfare();

            let p1Name = sessionStorage.getItem("player1_name") || sessionStorage.getItem("p1_name") || "Player 1";
            let p2Name = sessionStorage.getItem("player2_name") || sessionStorage.getItem("p2_name") || "Player 2";

            let pemenangKoin = sessionStorage.getItem("giliranPertama") || p1Name;
            let pemainKalah = (pemenangKoin === p1Name) ? p2Name : p1Name;

            let avatarP1 = sessionStorage.getItem(`${pemenangKoin}_avatar`) ||
                (sessionStorage.getItem(`${pemenangKoin}_charName`) === "Cowok" ? "avatar-cowok.png" : "avatar-cewek.png");

            let avatarP2 = sessionStorage.getItem(`${pemainKalah}_avatar`) ||
                (sessionStorage.getItem(`${pemainKalah}_charName`) === "Cowok" ? "avatar-cowok.png" : "avatar-cewek.png");

            let hpP1 = parseInt(sessionStorage.getItem("hp_p1"));
            if (isNaN(hpP1)) hpP1 = JSON.parse(sessionStorage.getItem("hpPlayer") || "{}")[pemenangKoin] || 0;

            let hpP2 = parseInt(sessionStorage.getItem("hp_p2"));
            if (isNaN(hpP2)) hpP2 = JSON.parse(sessionStorage.getItem("hpPlayer") || "{}")[pemainKalah] || 0;

            let totalBenarObj = JSON.parse(sessionStorage.getItem("totalBenar") || "{}");
            let benarP1 = totalBenarObj[pemenangKoin] || 0;
            let benarP2 = totalBenarObj[pemainKalah] || 0;

            let indexSoalTerakhir = parseInt(sessionStorage.getItem("indexSoal")) || 30;
            document.getElementById("stats-total-soal").innerText = `${indexSoalTerakhir} Soal Selesai Pertandingan`;

            let totalMainP1 = Math.ceil(indexSoalTerakhir / 2);
            let totalMainP2 = Math.floor(indexSoalTerakhir / 2);
            let salahP1 = Math.max(0, totalMainP1 - benarP1);
            let salahP2 = Math.max(0, totalMainP2 - benarP2);

            document.getElementById("name-p1").innerText = pemenangKoin;
            document.getElementById("img-p1").src = avatarP1;

            document.getElementById("name-p2").innerText = pemainKalah;
            document.getElementById("img-p2").src = avatarP2;

            document.getElementById("benar-p1").innerText = benarP1;
            document.getElementById("salah-p1").innerText = salahP1;
            document.getElementById("text-hp-p1").innerText = `${hpP1}%`;
            document.getElementById("bar-hp-p1").style.width = `${Math.min(100, hpP1)}%`;

            document.getElementById("benar-p2").innerText = benarP2;
            document.getElementById("salah-p2").innerText = salahP2;
            document.getElementById("text-hp-p2").innerText = `${hpP2}%`;
            document.getElementById("bar-hp-p2").style.width = `${Math.min(100, hpP2)}%`;

            const cardP1 = document.getElementById("card-p1");
            const cardP2 = document.getElementById("card-p2");
            const badgeP1 = document.getElementById("badge-p1");
            const badgeP2 = document.getElementById("badge-p2");
            const teksPemenang = document.getElementById("teks-pemenang-utama");

            if (hpP1 > hpP2) {
                teksPemenang.innerText = `${pemenangKoin} Menang!`;
                cardP1.className = "player-card winner-card";
                badgeP1.className = "badge-status badge-winner";
                badgeP1.innerText = "Menang";

                cardP2.className = "player-card loser-card";
                badgeP2.className = "badge-status badge-loser";
                badgeP2.innerText = "Kalah";
            } else if (hpP2 > hpP1) {
                teksPemenang.innerText = `${pemainKalah} Menang!`;
                cardP2.className = "player-card winner-card";
                badgeP2.className = "badge-status badge-winner";
                badgeP2.innerText = "Menang";

                cardP1.className = "player-card loser-card";
                badgeP1.className = "badge-status badge-loser";
                badgeP1.innerText = "Kalah";
            } else {
                teksPemenang.innerText = "Pertandingan Seri!";
                cardP1.className = "player-card winner-card";
                cardP2.className = "player-card winner-card";
                badgeP1.className = "badge-status badge-winner";
                badgeP1.innerText = "Seri";
                badgeP2.className = "badge-status badge-winner";
                badgeP2.innerText = "Seri";
            }

            renderPillsKartu(pemenangKoin, "inventory-p1");
            renderPillsKartu(pemainKalah, "inventory-p2");
        });

        function renderPillsKartu(namaPemain, containerId) {
            let keyRiwayat = `riwayat_dek_${namaPemain}`;
            let keyDekAktif = `dek_${namaPemain}`;

            let inventory = JSON.parse(sessionStorage.getItem(keyRiwayat) || "[]");
            if (inventory.length === 0) {
                inventory = JSON.parse(sessionStorage.getItem(keyDekAktif) || "[]");
            }

            let container = document.getElementById(containerId);
            if (!container) return;
            container.innerHTML = "";

            if (inventory.length === 0) {
                container.innerHTML = '<span class="card-pill" style="opacity: 0.6;">Tidak ada kartu</span>';
                return;
            }

            inventory.forEach(kartu => {
                let pill = document.createElement("span");
                if (kartu.dipakai) {
                    pill.className = "card-pill dipakai";
                    pill.innerText = (kartu.name || "Kartu") + " (Terpakai)";
                } else {
                    pill.className = "card-pill";
                    pill.innerText = kartu.name || "Kartu";
                }
                container.appendChild(pill);
            });
        }

        function mainLagi() {
            let p1 = sessionStorage.getItem("player1_name") || "Player 1";
            let p2 = sessionStorage.getItem("player2_name") || "Player 2";

            sessionStorage.removeItem("hpPlayer");
            sessionStorage.removeItem("totalBenar");
            sessionStorage.removeItem("streakBeruntun");
            sessionStorage.removeItem("indexSoal");
            sessionStorage.removeItem("giliranAktif");
            sessionStorage.removeItem("shieldAktif");
            sessionStorage.removeItem("doubleTurnPlayer");
            sessionStorage.removeItem("judgmentEclipseAktif");
            sessionStorage.removeItem("penarikKartu");
            sessionStorage.removeItem("soal_babak_ini");

            sessionStorage.removeItem(`dek_${p1}`);
            sessionStorage.removeItem(`dek_${p2}`);
            sessionStorage.removeItem(`riwayat_dek_${p1}`);
            sessionStorage.removeItem(`riwayat_dek_${p2}`);

            window.location.href = "kuis.php";
        }

        function keMenuUtama() {
            const savedBgmTime = sessionStorage.getItem("luminas_bgm_time");
            const savedMuted = sessionStorage.getItem("luminas_muted");

            sessionStorage.clear();

            if (savedBgmTime) sessionStorage.setItem("luminas_bgm_time", savedBgmTime);
            if (savedMuted) sessionStorage.setItem("luminas_muted", savedMuted);

            window.location.href = "Tes_TA.php";
        }
    </script>
</body>

</html>