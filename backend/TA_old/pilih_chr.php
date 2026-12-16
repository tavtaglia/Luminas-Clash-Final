<?php
session_start();

// Proteksi: Jika belum input nama, kembalikan ke input_nama.php
if (!isset($_SESSION['player1_name']) || !isset($_SESSION['player2_name'])) {
    header("Location: input_nama.php");
    exit();
}

$p1 = $_SESSION['player1_name'];
$p2 = $_SESSION['player2_name'];
$pemenangKoin = $_SESSION['giliranPertama'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Karakter - Luminas Clash</title>
    <!-- PANGGIL GLOBAL & PILIH CHR CSS -->
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="pilih_chr.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Valley+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body class="bg-utama">

    <!-- OVERLAY BLUR & COUNTDOWN (Muncul pas tombol diklik) -->
    <div id="overlay-countdown" class="overlay-sembunyi">
        <h1 id="angka-countdown">3</h1>
    </div>

    <!-- WADAH HALAMAN PILIH KARAKTER -->
    <div class="Karakter center-pilih" id="konten-utama">
        <!-- Judul dengan Dekorasi Garis & Bintang -->
        <div class="judul-wrapper">
            <div class="garis-dekorasi kiri"></div>
            <h1>PILIH KARAKTER</h1>
            <div class="garis-dekorasi kanan"></div>
        </div>

        <!-- Pill Badge Pemenang Koin -->
        <div class="badge-pemenang">
        <span id="label-pemenang">PEMENANG KOIN: <?php echo strtoupper(htmlspecialchars($pemenangKoin)); ?></span>
        </div>

        <!-- Container Kartu Karakter -->
        <div class="container-pilih-char">
            <!-- Karakter 1 (Cowok) -->
            <div class="kartu-char" id="char-cowok" onclick="pilihKarakter('Cowok', 'krt-blk-1.png')">
                <div class="bingkai-foto">
                    <img src="avatar-cowok.png" alt="Karakter Cowok">
                </div>
                <div class="info-char">
                    <h2>FROSTEN</h2>
                    <div class="garis-pembatas"><span>✦</span></div>
                    <p>Frost Warden</p>
                </div>
            </div>

            <!-- Karakter 2 (Cewek) -->
            <div class="kartu-char" id="char-cewek" onclick="pilihKarakter('Cewek', 'krt-org-kl.png')">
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

        <!-- TOMBOL START GAME (Awalnya tersembunyi) -->
        <div class="btn-box" id="box-tombol-start" style="display: none; margin-top: 25px;">
            <button onclick="mulaiPermainan()">START</button>
        </div>
    </div>

    <script>
        // 1. Ambil data dari sessionStorage
        let player1 = sessionStorage.getItem("player1_name") || "Challenger 1";
        let player2 = sessionStorage.getItem("player2_name") || "Challenger 2";
        let pemenangKoin = sessionStorage.getItem("giliranPertama") || player1;
        let pemainKalah = (pemenangKoin === player1) ? player2 : player1;

        const labelPemenang = document.getElementById("label-pemenang");
        const boxTombol = document.getElementById("box-tombol-start");

        labelPemenang.innerText = `PEMENANG KOIN: ${pemenangKoin.toUpperCase()}`;

        // 2. Fungsi Klik Kartu Karakter
        function pilihKarakter(namaChar, gambarChar) {
            // Reset efek pilihan sebelumnya
            document.getElementById("char-cowok").classList.remove("char-selected");
            document.getElementById("char-cewek").classList.remove("char-selected");

            let idDipilih = (namaChar === 'Cowok') ? 'char-cowok' : 'char-cewek';
            let charSisa = (namaChar === 'Cowok') ? 'Cewek' : 'Cowok';
            let gambarSisa = (namaChar === 'Cowok') ? 'krt-org-kl.png' : 'krt-blk-1.png';

            // Beri glow ke kartu yang dipilih Challenger 1
            document.getElementById(idDipilih).classList.add("char-selected");

            // Simpan sementara pilihan masing-masing player
            sessionStorage.setItem(`${pemenangKoin}_charName`, namaChar);
            sessionStorage.setItem(`${pemenangKoin}_avatar`, gambarChar);

            sessionStorage.setItem(`${pemainKalah}_charName`, charSisa);
            sessionStorage.setItem(`${pemainKalah}_avatar`, gambarSisa);

            // Munculkan Tombol Start Game di bawah
            boxTombol.style.display = "block";
        }

        // 3. Fungsi Hitung Mundur & Blur Screen
        function mulaiPermainan() {
            const overlay = document.getElementById("overlay-countdown");
            const angkaEl = document.getElementById("angka-countdown");

            // Tampilkan Overlay Blur
            overlay.classList.remove("overlay-sembunyi");

            let hitungan = 3;
            angkaEl.innerText = hitungan;

            let timer = setInterval(() => {
                hitungan--;
                if (hitungan > 0) {
                    angkaEl.innerText = hitungan;
                    // Re-trigger animasi zoom per angka
                    angkaEl.style.animation = 'none';
                    angkaEl.offsetHeight; // trigger reflow
                    angkaEl.style.animation = 'zoomAngka 0.8s ease-in-out';
                } else {
                    clearInterval(timer);
                    window.location.href = 'kuis.php';
                }
            }, 1000);
        }
    </script>
</body>
</html>