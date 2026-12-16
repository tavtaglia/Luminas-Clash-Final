<?php
session_start();
require_once 'koneksi.php';

$query = "SELECT * FROM cards WHERE LOWER(rarity) = 'legendary' ORDER BY RAND() LIMIT 3";
$result = mysqli_query($koneksi, $query);

$cards_drawn = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $cards_drawn[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Legendary! - Luminas Clash</title>
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="card.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .center-card-toast {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.85);
            background: rgba(23, 49, 0, 0.96);
            border: 3px solid #FFDA00;
            color: #FAF3D2;
            padding: 18px 34px;
            border-radius: 20px;
            font-family: 'Hafigde', sans-serif !important;
            font-size: 1.25rem;
            text-align: center;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.7);
            z-index: 99999;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.25s ease, transform 0.3s ease;
        }
        .center-card-toast.show {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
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
</head>

<body class="bg-legend-card">

    <div id="cardToast" class="center-card-toast"></div>

    <div class="common-card-wrapper">
        <div class="header-draw-row">
            <h1 class="title-draw title-legendary">LEGENDARY!</h1>
            <button class="btn-skip-draw" onclick="skipDrawSession()" title="Lewati & Lanjut ke Kuis">
                &#8594;
            </button>
        </div>

        <p class="subtitle-draw">Selamat! Kamu berhak memilih 1 Kartu Legendary</p>

        <div class="cards-selection-wrapper">
            <?php foreach ($cards_drawn as $card):
                $gambarPNG = !empty($card['icon']) ? 'CARD/' . $card['icon'] . '.png' : 'krt-blk-1.png';
            ?>
                <div class="card-option-item card-legendary-item"
                    data-card='<?php echo htmlspecialchars(json_encode($card), ENT_QUOTES, 'UTF-8'); ?>'
                    onclick="selectCardOption(this)">
                    <img src="<?php echo htmlspecialchars($gambarPNG); ?>" alt="<?php echo htmlspecialchars($card['name']); ?>">
                </div>
            <?php endforeach; ?>
        </div>

        <button id="btn-confirm-card" class="btn-ambil-kartu disabled" onclick="confirmCardSelection()" disabled>
            Ambil kartu
        </button>

        <p class="footer-draw-hint">Kartu disimpan dan dipakai 1 kali saat giliranmu</p>
    </div>

    <div id="modal-inventory-full" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <button class="btn-close-modal" onclick="closeModal()" title="Batal">&times;</button>

            <h2 class="modal-title">INVENTORY PENUH!</h2>
            <p class="modal-subtitle">Slot kartumu sudah 3/3. Klik 1 kartu lama di bawah untuk langsung menggantinya:</p>

            <div class="existing-cards-grid" id="existing-cards-container"></div>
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
        function playLegendaryChime() {
            if (sessionStorage.getItem("luminas_muted") === "true") return;
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            [523.25, 659.25, 783.99, 1046.50, 1318.51].forEach((freq, i) => {
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(freq, ctx.currentTime + i * 0.08);
                gain.gain.setValueAtTime(0.18, ctx.currentTime + i * 0.08);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + i * 0.08 + 0.35);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(ctx.currentTime + i * 0.08);
                osc.stop(ctx.currentTime + i * 0.08 + 0.35);
            });
        }

        window.addEventListener("DOMContentLoaded", playLegendaryChime);

        function showCardToast(msg, callback) {
            const toast = document.getElementById("cardToast");
            toast.innerText = msg;
            toast.classList.add("show");
            setTimeout(() => {
                toast.classList.remove("show");
                if (callback) callback();
            }, 1300);
        }

        let selectedCardData = null;
        let pemainPenarik = sessionStorage.getItem("penarikKartu") || sessionStorage.getItem("giliranAktif") || "Player";
        let keyDek = `dek_${pemainPenarik}`;
        let currentInventory = JSON.parse(sessionStorage.getItem(keyDek) || "[]");

        function selectCardOption(element) {
            document.querySelectorAll('.card-option-item').forEach(card => {
                card.classList.remove('selected');
            });

            element.classList.add('selected');
            selectedCardData = JSON.parse(element.getAttribute('data-card'));

            const btnConfirm = document.getElementById('btn-confirm-card');
            btnConfirm.classList.remove('disabled');
            btnConfirm.disabled = false;
        }

        function confirmCardSelection() {
            if (!selectedCardData) return;

            let pemainPenarik = sessionStorage.getItem("penarikKartu") || sessionStorage.getItem("giliranAktif");
            let keyDek = `dek_${pemainPenarik}`;
            let keyRiwayat = `riwayat_dek_${pemainPenarik}`;

            let riwayatInventory = JSON.parse(sessionStorage.getItem(keyRiwayat) || "[]");
            riwayatInventory.push(selectedCardData);
            sessionStorage.setItem(keyRiwayat, JSON.stringify(riwayatInventory));

            let currentInventory = JSON.parse(sessionStorage.getItem(keyDek) || "[]");
            if (currentInventory.length >= 3) {
                renderModalInventory();
                document.getElementById('modal-inventory-full').style.display = 'flex';
            } else {
                currentInventory.push(selectedCardData);
                sessionStorage.setItem(keyDek, JSON.stringify(currentInventory));
                showCardToast(`Kartu Legendary ${selectedCardData.name} diperoleh!`, () => {
                    window.location.href = 'kuis.php';
                });
            }
        }

        function renderModalInventory() {
            const container = document.getElementById('existing-cards-container');
            container.innerHTML = "";

            currentInventory.forEach((card, index) => {
                let imgPath = card.icon ? 'CARD/' + card.icon + '.png' : 'krt-blk-1.png';
                container.innerHTML += `
                <div class="swap-card-box" onclick="confirmReplace(${index})">
                    <span class="swap-label">Ganti Slot ${index + 1}</span>
                    <img src="${imgPath}" alt="${card.name}">
                </div>
            `;
            });
        }

        function confirmReplace(slotIndex) {
            let kartuLama = currentInventory[slotIndex].name;
            currentInventory[slotIndex] = selectedCardData;
            sessionStorage.setItem(keyDek, JSON.stringify(currentInventory));
            document.getElementById('modal-inventory-full').style.display = 'none';
            showCardToast(`${kartuLama} diganti dengan ${selectedCardData.name}!`, () => {
                window.location.href = 'kuis.php';
            });
        }

        function skipDrawSession() {
            window.location.href = 'kuis.php';
        }

        function closeModal() {
            document.getElementById('modal-inventory-full').style.display = 'none';
        }
    </script>
</body>

</html>