<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuis - Luminas Clash</title>
    <!-- PANGGIL GLOBAL & KUIS CSS -->
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="kuis.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Valley+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body class="bg-gameplay">

    <!-- OVERLAY MENU PAUSE (HAMBURGER) -->
<div id="overlay-pause" class="overlay-sembunyi">
    <div class="pause-card">
        <h2>GAME PAUSED</h2>
        <div class="pause-menu-btns">
            <button onclick="resumeGame()">Continue</button>
            <button onclick="restartGame()">Restart</button>
            <button onclick="quitGame()">Quit Game</button>
        </div>
    </div>
</div>

    <!-- MAIN GAMEPLAY CONTAINER -->
    <div class="gameplay-wrapper">
        
        <!-- HEADER GAMEPLAY (Pause Button Garis 3) -->
        <div class="gameplay-header">
            <div class="btn-pause-trigger" onclick="pauseGame()">
                <div class="garis-hamburger"></div>
                <div class="garis-hamburger"></div>
                <div class="garis-hamburger"></div>
            </div>
        </div>

        <!-- STATUS PLAYER (HP & GLOW GILIRAN) -->
        <div class="area-status-player">
            <!-- Player 1 (Kiri) -->
            <div class="player-box p1-box" id="box-p1">
                <div class="avatar-circle">
                    <img src="avatar-cowok.png" id="img-p1" alt="Player 1">
                </div>
                <div class="player-info">
                    <div class="header-name">
                        <span class="player-name" id="name-p1">winwin</span>
                        <span class="badge-giliran" id="badge-p1">Giliran</span>
                    </div>
                    <div class="hp-bar-outer">
                        <div class="hp-bar-inner" id="hp-p1" style="width: 100%;"></div>
                    </div>
                    <span class="hp-text" id="text-hp-p1">HP 100%</span>
                </div>
            </div>

            <!-- Timer Lingkaran Tengah -->
            <div class="timer-circle" id="timer-box">
                <span id="angka-timer">20</span>
            </div>

            <!-- Player 2 (Kanan) -->
            <div class="player-box p2-box" id="box-p2">
                <div class="player-info align-right">
                    <div class="header-name flex-end">
                        <span class="badge-giliran" id="badge-p2" style="display: none;">Giliran</span>
                        <span class="player-name" id="name-p2">renjin</span>
                    </div>
                    <div class="hp-bar-outer">
                        <div class="hp-bar-inner" id="hp-p2" style="width: 100%;"></div>
                    </div>
                    <span class="hp-text" id="text-hp-p2">HP 100%</span>
                </div>
                <div class="avatar-circle">
                    <img src="avatar-cewek.png" id="img-p2" alt="Player 2">
                </div>
            </div>
        </div>

        <!-- KOTAK SOAL MAIN (Placeholder Siap Diisi Back-End) -->
        <div class="kotak-soal-main">
            <h2 id="teks-soal">Loading Soal...</h2>
        </div>

        <!-- PILIHAN JAWABAN GANDA -->
        <div class="container-opsi-jawaban">
            <button class="btn-opsi" id="opsi-A">
                <span class="label-opsi">A</span> 
                <span class="teks-opsi" id="teks-A">Pilihan A</span>
            </button>

            <button class="btn-opsi" id="opsi-B">
                <span class="label-opsi">B</span> 
                <span class="teks-opsi" id="teks-B">Pilihan B</span>
            </button>

            <button class="btn-opsi" id="opsi-C">
                <span class="label-opsi">C</span> 
                <span class="teks-opsi" id="teks-C">Pilihan C</span>
            </button>

            <button class="btn-opsi" id="opsi-D">
                <span class="label-opsi">D</span> 
                <span class="teks-opsi" id="teks-D">Pilihan D</span>
            </button>
        </div>

        <!-- PANEL KARTU & PROGRESS WIN -->
        <div class="panel-kartu-bottom">
            <div class="progress-win-section">
                <h4>Progress kartu</h4>
                <div class="indikator-win-dots">
                    <span class="dot-win"></span>
                    <span class="dot-win"></span>
                    <span class="dot-win"></span>
                </div>
                <p id="keterangan-turn">Giliran pemain dimulai. Pilih satu jawaban!</p>
            </div>

            <div class="slot-kartu-container">
                <div class="slot-kartu-item kosong"></div>
                <div class="slot-kartu-item kosong"></div>
                <div class="slot-kartu-item kosong"></div>
            </div>

            <button class="btn-gunakan-kartu" id="btn-pakai-kartu">Gunakan kartu</button>
        </div>

        <p class="footer-hint">Pilih jawaban sebelum waktu habis</p>
    </div>

    <script>
        // 1. Ambil Data Player Persistence dari SessionStorage
        let player1 = sessionStorage.getItem("player1_name") || "winwin";
        let player2 = sessionStorage.getItem("player2_name") || "renjin";
        let pemenangKoin = sessionStorage.getItem("giliranPertama") || player1;
        let pemainKalah = (pemenangKoin === player1) ? player2 : player1;

        // BACA PEMILIHAN KARAKTER DENGAN LOGIKA PENOLAKAN KEMBAR
        let charP1 = sessionStorage.getItem(`${pemenangKoin}_charName`) || "Cowok";
        let charP2 = sessionStorage.getItem(`${pemainKalah}_charName`);

        // Jika P2 belum terset/sama dengan P1, balikkan karakternya otomatis
        if (!charP2 || charP2 === charP1) {
            charP2 = (charP1 === "Cowok") ? "Cewek" : "Cowok";
        }

        document.getElementById("name-p1").innerText = pemenangKoin;
        document.getElementById("img-p1").src = (charP1 === "Cowok") ? "avatar-cowok.png" : "avatar-cewek.png";

        document.getElementById("name-p2").innerText = pemainKalah;
        document.getElementById("img-p2").src = (charP2 === "Cowok") ? "avatar-cowok.png" : "avatar-cewek.png";

        let giliranSaatIni = pemenangKoin;
        let timerVal = 20;
        let timerInterval = null;
        let isPaused = false;

        // 2. Fungsi Update UI Giliran
        function renderTurnUI() {
            const isP1Turn = (giliranSaatIni === pemenangKoin);
            document.getElementById("box-p1").classList.toggle("turn-active", isP1Turn);
            document.getElementById("box-p2").classList.toggle("turn-active", !isP1Turn);

            document.getElementById("badge-p1").style.display = isP1Turn ? "inline-block" : "none";
            document.getElementById("badge-p2").style.display = !isP1Turn ? "inline-block" : "none";

            document.getElementById("keterangan-turn").innerText = `Giliran ${giliranSaatIni} dimulai. Pilih satu jawaban!`;
        }

        // 3. Fungsi Hitung Mundur Timer 20s
        function startTimer() {
            clearInterval(timerInterval);
            timerVal = 20;
            document.getElementById("angka-timer").innerText = timerVal;

            timerInterval = setInterval(() => {
                if (!isPaused) {
                    timerVal--;
                    document.getElementById("angka-timer").innerText = timerVal;
                    
                    if (timerVal <= 0) {
                        clearInterval(timerInterval);
                        giliranSaatIni = (giliranSaatIni === pemenangKoin) ? pemainKalah : pemenangKoin;
                        renderTurnUI();
                        startTimer();
                    }
                }
            }, 1000);
        }

        // 4. Pause Menu System
        function pauseGame() {
            isPaused = true;
            document.getElementById("overlay-pause").classList.remove("overlay-sembunyi");
        }

        function resumeGame() {
            isPaused = false;
            document.getElementById("overlay-pause").classList.add("overlay-sembunyi");
        }

        function restartGame() { 
            window.location.reload(); 
        }

        function quitGame() { 
            window.location.href = 'Tes_TA.php'; 
        }

        // 5. EKSEKUSI SAAT DOM LOAD
        window.addEventListener("DOMContentLoaded", () => {
            renderTurnUI();
            startTimer();
        });
    </script>
</body>
</html>