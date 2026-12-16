<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- PANGGIL GLOBAL & INPUT NAMA CSS -->
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="input_nama.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Valley+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <title>Input Nama - Luminas Clash</title>
</head>
<body class="bg-utama">
    <div class="center halaman-input">
        <h3>SUMMON THE CHALLENGERS</h3>
        
        <!-- DITAMBAHKAN: Element teks Loading (Awalnya tersembunyi) -->
        <p id="teks-loading" class="teks-loading-sembunyi">Loading<span class="titik-animasi"></span></p>

        <div class="grup-input">
            <input type="text" id="player1" class="kotak-nama" placeholder="Challengers 1">
            <input type="text" id="player2" class="kotak-nama" placeholder="Challengers 2">
        </div>
        
        <button id="btn-toss" onclick="lemparKoin()">TOSS COIN</button>

        <img id="koin" src="koin 1.png" class="koin-visual" style="margin-top: -10px;" alt="Koin Luminas">
    </div>

   <script>
    let intervalLoading; // Variabel penampung interval animasi titik-titik

    function lemparKoin() {
        let koin = document.getElementById("koin");
        let kotakP1 = document.getElementById("player1");
        let kotakP2 = document.getElementById("player2");
        let teksLoading = document.getElementById("teks-loading");
        
        let p1 = kotakP1.value || "Challenger 1";
        let p2 = kotakP2.value || "Challenger 2";
        
        // Simpan nama pemain ke sessionStorage
        sessionStorage.setItem("player1_name", p1);
        sessionStorage.setItem("player2_name", p2);

        // 1. Reset animasi, glow lama, dan sembunyikan loading jika di-toss ulang
        koin.classList.remove("animasi-putar");
        kotakP1.classList.remove("pemenang-glow");
        kotakP2.classList.remove("pemenang-glow");
        teksLoading.classList.add("teks-loading-sembunyi");
        clearInterval(intervalLoading);
        
        // 2. Mulai animasi lempar koin
        setTimeout(function() {
            koin.classList.add("animasi-putar");
        }, 10);

        let acak = 0; 

        // 3. Acak Koin saat di udara (detik ke-1)
        setTimeout(function() {
            acak = Math.floor(Math.random() * 2); 
            
            if (acak === 0) {
                koin.src = "koin 1.png"; 
                sessionStorage.setItem("giliranPertama", p1);
            } else {
                koin.src = "koin 2.png"; 
                sessionStorage.setItem("giliranPertama", p2);
            }
        }, 1000); 

        // 4. Pemenang ditentukan & Glow Emas Muncul (Detik ke-2)
        setTimeout(function() {
            if (acak === 0) {
                kotakP1.classList.add("pemenang-glow"); 
            } else {
                kotakP2.classList.add("pemenang-glow"); 
            }

            // --- DITAMBAHKAN: Munculkan Teks Loading ---
            teksLoading.classList.remove("teks-loading-sembunyi");
            
            // Animasi titik-titik berkedip
            let titikEl = document.querySelector(".titik-animasi");
            let count = 0;
            intervalLoading = setInterval(() => {
                count = (count % 3) + 1;
                titikEl.innerText = ".".repeat(count);
            }, 500);

            setTimeout(function() {
                window.location.href = 'pilih_chr.php';
            }, 4000); 

        }, 2000); 
    }
</script>
</body>
</html>