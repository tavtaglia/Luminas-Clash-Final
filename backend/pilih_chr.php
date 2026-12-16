<?php
session_start();

$p1 = isset($_SESSION['player1_name']) ? $_SESSION['player1_name'] : (isset($_GET['p1']) ? $_GET['p1'] : '');
$p2 = isset($_SESSION['player2_name']) ? $_SESSION['player2_name'] : (isset($_GET['p2']) ? $_GET['p2'] : '');
$pemenangKoin = isset($_SESSION['giliranPertama']) ? $_SESSION['giliranPertama'] : (isset($_GET['pemenang']) ? $_GET['pemenang'] : $p1);

if (!empty($p1)) $_SESSION['player1_name'] = $p1;
if (!empty($p2)) $_SESSION['player2_name'] = $p2;
if (!empty($pemenangKoin)) $_SESSION['giliranPertama'] = $pemenangKoin;
?>

<style>
.badge-pemenang,
.badge-pemenang-koin,
#label-pemenang,
.container-pemenang,
.container-pemenang *,
div[class*="pemenang"] {
    font-family: 'Hafigde', sans-serif !important;
    font-weight: bold !important;
    letter-spacing: 1.5px;
}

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

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Karakter - Luminas Clash</title>
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="pilih_chr.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Valley+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body class="bg-utama">

    <div id="overlay-countdown" class="overlay-sembunyi">
        <h1 id="angka-countdown">3</h1>
    </div>

    <div class="Karakter center-pilih" id="konten-utama">
        <div class="judul-wrapper">
            <div class="garis-dekorasi kiri"></div>
            <h1>PILIH KARAKTER</h1>
            <div class="garis-dekorasi kanan"></div>
        </div>

        <div class="badge-pemenang">
            <span id="label-pemenang">PEMENANG KOIN: <?php echo strtoupper(htmlspecialchars($pemenangKoin)); ?></span>
        </div>

        <div class="container-pilih-char">
            <div class="kartu-char" id="char-cowok" onclick="pilihKarakter('Cowok', 'avatar-cowok.png')">
                <div class="bingkai-foto">
                    <img src="avatar-cowok.png" alt="Karakter Cowok">
                </div>
                <div class="info-char">
                    <h2>FROSTEN</h2>
                    <div class="garis-pembatas"><span>✦</span></div>
                    <p>Frost Warden</p>
                </div>
            </div>

            <div class="kartu-char" id="char-cewek" onclick="pilihKarakter('Cewek', 'avatar-cewek.png')">
                <div class="bingkai-foto">
                    <img src="avatar-cewek.png" alt="Karakter Cewek">
                </div>
                <div class="info-char">
                    <h2>SYLVARIA</h2>
                    <div class="garis-pembatas"><span>✦</span></div>
                    <p>Verdant Weaver</p>
                </div>
            </div>
        </div>

        <div class="btn-box" id="box-tombol-start" style="display: none; margin-top: 25px;">
            <button onclick="mulaiPermainan()">START</button>
        </div>
    </div>

    <!-- BACKSOUND TERPUSAT -->
    <audio id="bgMusic" loop preload="auto">
        <source src="audio/bgm_adventure.mp3" type="audio/mpeg">
    </audio>
    <button class="btn-music-toggle" id="musicToggleBtn" title="Toggle Backsound">
        <i class="fa-solid fa-volume-high" id="musicIcon"></i>
    </button>
    <script src="bgm.js"></script>

    <script>
        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        let audioCtx = null;

        function ensureAudioCtx() {
            if (!audioCtx) audioCtx = new AudioContextClass();
            if (audioCtx.state === 'suspended') audioCtx.resume();
        }

        function playTone(freq, type = 'sine', duration = 0.25) {
            if (sessionStorage.getItem("luminas_muted") === "true") return;
            ensureAudioCtx();
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            osc.type = type;
            osc.frequency.setValueAtTime(freq, audioCtx.currentTime);
            gain.gain.setValueAtTime(0.15, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + duration);
            osc.connect(gain);
            gain.connect(audioCtx.destination);
            osc.start();
            osc.stop(audioCtx.currentTime + duration);
        }

        let player1 = "<?php echo addslashes($p1); ?>" || sessionStorage.getItem("player1_name") || "Challenger 1";
        let player2 = "<?php echo addslashes($p2); ?>" || sessionStorage.getItem("player2_name") || "Challenger 2";
        let pemenangKoin = "<?php echo addslashes($pemenangKoin); ?>" || sessionStorage.getItem("giliranPertama") || player1;
        let pemainKalah = (pemenangKoin === player1) ? player2 : player1;

        const labelPemenang = document.getElementById("label-pemenang");
        const boxTombol = document.getElementById("box-tombol-start");

        if (labelPemenang && pemenangKoin) {
            labelPemenang.innerText = `PEMENANG KOIN: ${pemenangKoin.toUpperCase()}`;
        }

        function pilihKarakter(namaChar, gambarChar) {
            playTone(540, 'triangle', 0.25);
            document.getElementById("char-cowok").classList.remove("char-selected");
            document.getElementById("char-cewek").classList.remove("char-selected");

            let idDipilih = (namaChar === 'Cowok') ? 'char-cowok' : 'char-cewek';
            let charSisa = (namaChar === 'Cowok') ? 'Cewek' : 'Cowok';
            let gambarSisa = (namaChar === 'Cowok') ? 'avatar-cewek.png' : 'avatar-cowok.png';

            document.getElementById(idDipilih).classList.add("char-selected");

            sessionStorage.setItem(`${pemenangKoin}_charName`, namaChar);
            sessionStorage.setItem(`${pemenangKoin}_avatar`, gambarChar);

            sessionStorage.setItem(`${pemainKalah}_charName`, charSisa);
            sessionStorage.setItem(`${pemainKalah}_avatar`, gambarSisa);

            boxTombol.style.display = "block";
        }

        function mulaiPermainan() {
            const overlay = document.getElementById("overlay-countdown");
            const angkaEl = document.getElementById("angka-countdown");

            sessionStorage.removeItem("hpPlayer");
            sessionStorage.removeItem("winCount");
            sessionStorage.removeItem("totalBenar");
            sessionStorage.removeItem("streakBeruntun");
            sessionStorage.removeItem("indexSoal");
            sessionStorage.removeItem("giliranAktif");
            sessionStorage.removeItem("soal_babak_ini");

            overlay.classList.remove("overlay-sembunyi");

            let hitungan = 3;
            angkaEl.innerText = hitungan;
            angkaEl.style.animation = 'zoomAngka 0.8s ease-in-out';
            playTone(440, 'sine', 0.2);

            let timer = setInterval(() => {
                hitungan--;

                if (hitungan > 0) {
                    angkaEl.innerText = hitungan;
                    angkaEl.style.animation = 'none';
                    angkaEl.offsetHeight;
                    angkaEl.style.animation = 'zoomAngka 0.8s ease-in-out';
                    playTone(440, 'sine', 0.2);
                } else if (hitungan === 0) {
                    angkaEl.innerText = "GAME START!";
                    angkaEl.style.fontSize = "3.5rem";
                    angkaEl.style.animation = 'none';
                    angkaEl.offsetHeight;
                    angkaEl.style.animation = 'zoomAngka 0.8s ease-in-out';
                    playTone(880, 'triangle', 0.45);
                } else {
                    clearInterval(timer);
                    window.location.href = 'kuis.php';
                }
            }, 900);
        }
    </script>
</body>

</html>