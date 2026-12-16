<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="landing.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <title>LUMINAS CLASH</title>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <style>
        html { scroll-behavior: smooth; }

        @font-face {
            font-family: 'Hafigde';
            src: url('fonts/Hafigde.ttf') format('truetype'),
                url('fonts/Hafigde.otf') format('opentype'),
                url('Hafigde.ttf') format('truetype'),
                url('Hafigde.otf') format('opentype');
            font-weight: normal;
            font-style: normal;
        }

        @font-face {
            font-family: 'Valley Sans';
            src: local('Plus Jakarta Sans');
        }

        .teks-hafigde-transisi,
        .about-story h3,
        .center h3,
        .btn-play,
        header h1,
        .center h1 {
            font-family: 'Hafigde', 'Valley Sans', sans-serif !important;
        }

        .teks-secondary-transisi,
        body,
        p,
        nav a {
            font-family: 'Valley Sans', 'Plus Jakarta Sans', sans-serif !important;
        }

        .scroll-wrapper {
            position: relative;
            overflow: hidden;
        }

        .scroll-wrapper::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 220px;
            background: linear-gradient(
                to bottom,
                rgba(27, 45, 19, 0) 0%,
                rgba(27, 45, 19, 0.25) 35%,
                rgba(27, 45, 19, 0.65) 68%,
                rgba(27, 45, 19, 0.92) 88%,
                #1b2d13 100%
            );
            pointer-events: none;
            z-index: 8;
        }

        .scroll-cue-indicator {
            position: absolute;
            bottom: 195px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 12;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            pointer-events: none;
            animation: floatScrollCue 2s ease-in-out infinite;
        }

        .scroll-cue-indicator::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 460px;
            height: 115px;
            background: radial-gradient(
                ellipse at center,
                rgba(255, 244, 179, 0.35) 0%,
                rgba(255, 232, 115, 0.14) 50%,
                rgba(255, 218, 0, 0) 78%
            );
            filter: blur(14px);
            z-index: -1;
            pointer-events: none;
        }

        .scroll-cue-text {
            color: #2b5606;
            font-family: 'Valley Sans', 'Plus Jakarta Sans', sans-serif !important;
            font-size: 1.08rem;
            letter-spacing: 3px;
            font-weight: 800;
            -webkit-text-stroke: 0.4px #2b5606;
            text-shadow:
                0 0 22px rgba(255, 242, 150, 0.65),
                0 0 42px rgba(255, 228, 92, 0.35);
        }

        .scroll-cue-arrow {
            font-size: 1.85rem;
            color: #2b5606;
            filter:
                drop-shadow(0 0 12px rgba(255, 230, 90, 0.95))
                drop-shadow(0 0 26px rgba(255, 218, 0, 0.7));
            animation: arrowBounce 1.4s ease-in-out infinite;
        }

        @keyframes floatScrollCue {
            0%, 100% { transform: translate(-50%, 0); }
            50% { transform: translate(-50%, -6px); }
        }

        @keyframes arrowBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(7px); }
        }

        #page-transition-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 99999;
            display: flex;
            justify-content: center;
            align-items: center;
            pointer-events: none;
            overflow: hidden;
        }

        #page-transition-overlay.active { pointer-events: all; }

        .svg-curtain {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            fill: #173100;
        }

        .section-htp-wrapper {
            width: 100%;
            padding: 65px 0 55px 0;
            margin-top: 0 !important;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 15;
            background: linear-gradient(
                180deg,
                #1b2d13 0%,
                rgba(27, 45, 19, 0.85) 10%,
                rgba(27, 45, 19, 0.42) 24%,
                rgba(27, 45, 19, 0.14) 45%,
                rgba(34, 48, 32, 0.55) 86%,
                #253523 100%
            );
        }

        .htp-main-title {
            font-family: 'Hafigde', 'Valley Sans', sans-serif !important;
            font-size: 3.2rem;
            color: #FAF3D2;
            letter-spacing: 3px;
            text-align: center;
            margin: 15px 0 32px 0;
            position: relative;
            z-index: 25;
            text-shadow:
                0 4px 14px rgba(0, 0, 0, 0.75),
                0 0 22px rgba(255, 218, 0, 0.35);
        }

        .htp-scroll-wrapper {
            margin-top: 0;
            margin-bottom: 0;
            width: 90%;
            max-width: 820px;
            position: relative;
            z-index: 20;
            filter: drop-shadow(0 20px 30px rgba(0, 0, 0, 0.65));
        }

        .scroll-roller-top,
        .scroll-roller-bottom {
            height: 40px;
            background: linear-gradient(180deg, #6e3914 0%, #47220a 50%, #291204 100%);
            border: 3px solid #1a0a02;
            border-radius: 20px;
            position: relative;
            z-index: 30;
            box-shadow: inset 0 3px 5px rgba(255, 255, 255, 0.3), 0 8px 16px rgba(0, 0, 0, 0.6);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 6px;
            box-sizing: border-box;
        }

        .scroll-roller-top::before, .scroll-roller-top::after,
        .scroll-roller-bottom::before, .scroll-roller-bottom::after {
            content: '';
            width: 26px;
            height: 26px;
            background: radial-gradient(circle at 35% 35%, #fff8bd 0%, #ffd700 40%, #b8860b 80%, #422d00 100%);
            border-radius: 50%;
            border: 2px solid #1a0a02;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.6), inset -2px -2px 4px rgba(0, 0, 0, 0.5);
        }

        .scroll-content {
            background: #e6ce9c;
            background-image:
                linear-gradient(to bottom,
                    rgba(35, 16, 4, 0.7) 0px,
                    rgba(35, 16, 4, 0.25) 15px,
                    transparent 40px,
                    transparent calc(100% - 40px),
                    rgba(35, 16, 4, 0.25) calc(100% - 15px),
                    rgba(35, 16, 4, 0.7) 100%
                ),
                linear-gradient(to right,
                    #8c5d2e 0%,
                    #c4a06c 3%,
                    #e6ce9c 10%,
                    #f5e9ce 50%,
                    #e6ce9c 90%,
                    #c4a06c 97%,
                    #8c5d2e 100%
                );
            border-left: 4px solid #734d24;
            border-right: 4px solid #734d24;
            padding: 40px 45px;
            color: #3b2312;
            box-sizing: border-box;
            position: relative;
            z-index: 10;
            margin-top: -15px;
            margin-bottom: -15px;
            border-radius: 8px;
            box-shadow:
                inset 16px 0 20px -10px rgba(50, 25, 5, 0.4),
                inset -16px 0 20px -10px rgba(50, 25, 5, 0.4);
        }

        .scroll-section {
            border-bottom: 2px dashed #a68356;
            padding-bottom: 25px;
            margin-bottom: 25px;
        }

        .scroll-section:last-child {
            border-bottom: none;
            padding-bottom: 0;
            margin-bottom: 0;
        }

        .scroll-section-title {
            font-family: 'Hafigde', sans-serif !important;
            font-size: 1.85rem;
            color: #2b1704;
            margin: 0 0 12px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 2px solid #5c3317;
            padding-bottom: 6px;
            text-shadow: 1px 1px 0px rgba(255, 235, 205, 0.7);
        }

        .scroll-text {
            font-size: 1.02rem;
            line-height: 1.65;
            margin: 0 0 12px 0;
            color: #3b2312;
        }

        .scroll-text strong {
            color: #1a4d1a;
            font-weight: 800;
        }

        .scroll-box {
            background: rgba(139, 69, 19, 0.07);
            border: 2px solid #8b4513;
            border-radius: 12px;
            padding: 12px 16px;
            margin: 10px 0;
            box-shadow: inset 0 0 8px rgba(139, 69, 19, 0.08);
        }

        .scroll-box strong {
            font-family: 'Hafigde', sans-serif !important;
            font-size: 1.08rem;
            color: #2b1704;
            display: block;
            margin-bottom: 4px;
        }

        .scroll-box p {
            margin: 0;
            font-size: 0.93rem;
            line-height: 1.5;
            color: #4a2e16;
        }

        .rule-list { padding-left: 20px; margin: 10px 0; }
        .rule-list li { margin-bottom: 8px; font-size: 0.98rem; }

        .badge-inline {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 8px;
            font-weight: 800;
            font-size: 0.85rem;
            font-family: 'Hafigde', sans-serif !important;
            letter-spacing: 1px;
        }

        .b-easy { background: #184c1b; color: #fff; }
        .b-medium { background: #d4a000; color: #173100; }
        .b-hard { background: #a0201e; color: #fff; }

        .card-grid-info {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
            margin-top: 10px;
        }

        .card-item-desc {
            background: rgba(255, 248, 220, 0.85);
            border: 2px solid #8b4513;
            border-radius: 12px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
        }

        .card-img-thumb {
            width: 45px;
            height: auto;
            max-height: 65px;
            object-fit: contain;
            flex-shrink: 0;
            filter: drop-shadow(0 3px 5px rgba(0, 0, 0, 0.3));
        }

        .card-item-text h4 {
            margin: 0;
            font-family: 'Hafigde', sans-serif !important;
            font-size: 1.1rem;
            color: #2b1704;
        }

        .card-item-text p {
            margin: 2px 0 0 0;
            font-size: 0.88rem;
            line-height: 1.4;
            color: #4a2e16;
        }

        .banner-welcome {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px double #8b4513;
            padding-bottom: 16px;
        }

        .banner-welcome h1 {
            font-family: 'Hafigde', sans-serif !important;
            font-size: 2.8rem;
            color: #2b1704;
            margin: 0 0 6px 0;
            letter-spacing: 3px;
        }

        .banner-welcome p {
            font-size: 1.1rem;
            color: #5c3317;
            margin: 0;
            font-weight: 600;
        }

        .btn-mulai-bawah {
            background-color: #FFDA00;
            color: #173100;
            border: 3px solid #173100;
            border-radius: 20px;
            padding: 10px 24px;
            font-family: 'Hafigde', sans-serif !important;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            transition: transform 0.2s, background-color 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-mulai-bawah:hover {
            transform: scale(1.05);
            background-color: #ffe44d;
        }

        .section-sambungan {
            position: relative;
            min-height: auto !important;
            height: auto !important;
            padding-top: 45px !important;
            padding-bottom: 110px !important;
            margin-top: -2px !important;
            margin-bottom: 0 !important;
        }

        .section-sambungan::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 110px;
            background: linear-gradient(to bottom, #253523 0%, rgba(37, 53, 35, 0.7) 45%, rgba(37, 53, 35, 0) 100%);
            pointer-events: none;
            z-index: 1;
        }

        .section-sambungan::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 160px;
            background: linear-gradient(to bottom, rgba(31, 44, 29, 0) 0%, rgba(31, 44, 29, 0.78) 55%, #1f2c1d 100%);
            pointer-events: none;
            z-index: 1;
        }

        .section-sambungan .seksi-about {
            position: relative;
            z-index: 2;
            min-height: auto !important;
            padding-bottom: 10px !important;
        }

        .about-story {
            max-width: 850px;
            margin: 20px auto 0 auto;
            text-align: center;
            padding: 0 20px;
        }

        .about-story p {
            font-size: 1.2rem;
            line-height: 1.8;
            color: #FAF3D2;
            margin-bottom: 15px;
            opacity: 0.92;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .about-story p strong { color: #FFDA00; font-weight: 700; }

        .about-story .highlight-role {
            display: inline-block;
            background: rgba(255, 218, 0, 0.15);
            color: #FFDA00;
            padding: 2px 10px;
            border-radius: 6px;
            border: 1px solid rgba(255, 218, 0, 0.3);
            font-weight: 600;
        }

        .luminas-footer {
            position: relative;
            z-index: 20;
            background: linear-gradient(180deg, #1f2c1d 0%, #1a2618 45%, #131d12 100%);
            color: #FAF3D2;
            padding: 45px 24px 30px 24px;
            margin-top: -2px;
        }

        .footer-grid {
            max-width: 1140px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.3fr 0.8fr 1.4fr;
            gap: 40px;
            padding-bottom: 32px;
            border-bottom: 1px solid rgba(250, 243, 210, 0.14);
        }

        .footer-brand h2 {
            font-family: 'Hafigde', sans-serif !important;
            font-size: 2.3rem;
            color: #FFDA00;
            letter-spacing: 3px;
            margin: 0 0 8px 0;
            text-shadow: 0 3px 10px rgba(0, 0, 0, 0.35);
        }

        .footer-tagline {
            font-family: 'Hafigde', sans-serif !important;
            font-size: 1rem;
            color: #FFDA00;
            letter-spacing: 1.5px;
            margin: 0 0 12px 0;
            opacity: 0.92;
        }

        .footer-brand p {
            font-size: 0.96rem;
            line-height: 1.7;
            color: rgba(250, 243, 210, 0.86);
            margin: 0 0 18px 0;
        }

        .footer-badge-realm {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 218, 0, 0.12);
            border: 1px solid rgba(255, 218, 0, 0.35);
            color: #FFDA00;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
        }

        .footer-col h4 {
            font-family: 'Hafigde', sans-serif !important;
            font-size: 1.4rem;
            color: #FFDA00;
            letter-spacing: 1.5px;
            margin: 0 0 16px 0;
        }

        .footer-nav-list { list-style: none; padding: 0; margin: 0; }
        .footer-nav-list li { margin-bottom: 11px; }

        .footer-nav-list a {
            color: rgba(250, 243, 210, 0.88);
            text-decoration: none;
            font-size: 0.98rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .footer-nav-list a:hover { color: #FFDA00; transform: translateX(5px); }

        .architect-contact-list { display: flex; flex-direction: column; gap: 10px; }

        .architect-card {
            background: rgba(250, 243, 210, 0.05);
            border: 1px solid rgba(255, 218, 0, 0.22);
            border-radius: 12px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: border-color 0.25s ease, background 0.25s ease, transform 0.2s ease;
        }

        .architect-card:hover {
            border-color: #FFDA00;
            background: rgba(255, 218, 0, 0.1);
            transform: translateY(-2px);
        }

        .architect-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(255, 218, 0, 0.16);
            color: #FFDA00;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .architect-info { display: flex; flex-direction: column; }

        .architect-role {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #FFDA00;
            font-weight: 700;
        }

        .architect-email {
            font-size: 0.94rem;
            color: #FAF3D2;
            text-decoration: none;
            font-weight: 500;
            margin-top: 2px;
        }

        .architect-email:hover { color: #FFDA00; text-decoration: underline; }

        .footer-bottom {
            max-width: 1140px;
            margin: 20px auto 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            font-size: 0.9rem;
            color: rgba(250, 243, 210, 0.75);
        }

        .btn-scroll-top {
            background: rgba(255, 218, 0, 0.14);
            border: 1.5px solid #FFDA00;
            color: #FFDA00;
            padding: 7px 16px;
            border-radius: 20px;
            font-size: 0.88rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all 0.25s ease;
        }

        .btn-scroll-top:hover { background: #FFDA00; color: #173100; }

        .btn-music-toggle {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: rgba(23, 49, 0, 0.9);
            border: 2px solid #FFDA00;
            color: #FFDA00;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 9999;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .btn-music-toggle:hover {
            transform: scale(1.1);
            background: #FFDA00;
            color: #173100;
        }

        @media (max-width: 860px) {
            .footer-grid { grid-template-columns: 1fr; gap: 28px; }
            .scroll-content { padding: 30px 22px; }
            .htp-main-title { font-size: 2.3rem; }
        }
    </style>
</head>

<body class="bg-utama">

    <header>
        <h1>LUMINAS CLASH</h1>
        <nav>
            <a href="#how-to-play">How to play</a>
            <a href="#about-us">About us</a>
            <a href="#contact">Contact</a>
        </nav>
    </header>

    <div class="scroll-wrapper" id="play">
        <div class="center">
            <h1><strong>LUMINAS CLASH</strong></h1>
            <h3>Knowledge is Your Greatest Weapon.</h3>
            <div class="btn-box">
                <button class="btn-play" id="btn-play-trigger">PLAY NOW !!</button>
            </div>
        </div>

        <img class="karakter-orang" src="orang aja.png" alt="Karakter">

        <div class="scroll-cue-indicator" id="scrollCueBox">
            <span class="scroll-cue-text">Scroll Down to Awaken Arena</span>
            <i class="fa-solid fa-angles-down scroll-cue-arrow"></i>
        </div>
    </div>

    <section class="section-htp-wrapper" id="how-to-play">
        <h2 class="htp-main-title">HOW TO PLAY</h2>

        <div class="htp-scroll-wrapper">
            <div class="scroll-roller-top"></div>

            <div class="scroll-content">
                <div class="banner-welcome">
                    <h1>LUMINAS CLASH</h1>
                    <p>Battle Guide : Panduan untuk memulai pertarungan.</p>
                </div>

                <div class="scroll-section">
                    <h2 class="scroll-section-title">1. Pertarungan 1 vs 1</h2>
                    <p class="scroll-text">
                        Selamat datang di Arena <strong>LUMINAS CLASH</strong>, para Challenger!<br>
                        <strong>LUMINAS CLASH</strong> merupakan permainan kuis edukatif yang mempertemukan Challenger dalam pertarungan adu pengetahuan. Challenger akan bergantian menjawab pertanyaan, menjaga HP, dan menggunakan kartu untuk mendapatkan keunggulan.
                    </p>

                    <div class="scroll-box">
                        <strong>Toss Coin (Lempar Koin)</strong>
                        <p>Masukkan nama kedua Challenger terlebih dahulu. Lalu sistem akan melakukan lemparan koin secara acak untuk menentukan siapa yang mendapat giliran pertama dalam permainan.</p>
                    </div>

                    <div class="scroll-box">
                        <strong>Pemilihan Karakter</strong>
                        <p>Setelah lemparan koin selesai, Challenger yang mendapat kesempatan pertama dapat memilih karakter terlebih dahulu. Tersedia dua karakter yang bisa dipilih:</p>
                        <ul style="margin: 6px 0 0 0; padding-left: 20px;">
                            <li><strong>Frosten — Penyihir es.</strong></li>
                            <li><strong>Sylvaria — Penjaga hutan.</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="scroll-section">
                    <h2 class="scroll-section-title">2. Petualangan 30 Soal Berjenjang</h2>
                    <p class="scroll-text">
                        Permainan terdiri dari 30 pertanyaan yang dibagi menjadi tiga tingkat kesulitan:
                    </p>

                    <ul class="rule-list">
                        <li><span class="badge-inline b-easy">EASY</span> <strong>(Soal 1–10):</strong> Tingkat awal untuk menguji pengetahuan dasar.</li>
                        <li><span class="badge-inline b-medium">MEDIUM</span> <strong>(Soal 11–20):</strong> Tantangan dengan tingkat kesulitan yang lebih tinggi.</li>
                        <li><span class="badge-inline b-hard">HARD</span> <strong>(Soal 21–30):</strong> Tingkat akhir yang menguji kemampuan Challenger dalam menjawab pertanyaan.</li>
                    </ul>

                    <div class="scroll-box">
                        <strong style="color: #a0201e;">Batas Waktu: 20 Detik</strong>
                        <p>Setiap Challenger memiliki waktu 20 detik untuk menjawab setiap pertanyaan. Pastikan jawaban diberikan sebelum waktu habis.</p>
                    </div>
                </div>

                <div class="scroll-section">
                    <h2 class="scroll-section-title">3. HP & Dampak Jawaban</h2>
                    <p class="scroll-text">
                        Setiap Challenger memulai permainan dengan <strong>100% HP.</strong> Ketepatan jawaban akan memengaruhi kondisi HP dan perkembangan permainan.
                    </p>

                    <div class="scroll-box" style="border-color: #184c1b; background: rgba(24, 76, 27, 0.08);">
                        <strong style="color: #184c1b;">Jawaban Benar</strong>
                        <p>Jawaban benar akan menambah jumlah jawaban benar secara beruntun dan membantu Challenger memperoleh kartu. Setelah menjawab, giliran berpindah kepada lawan.</p>
                    </div>

                    <div class="scroll-box" style="border-color: #a0201e; background: rgba(160, 32, 30, 0.08);">
                        <strong style="color: #a0201e;">Jawaban Salah atau Waktu Habis</strong>
                        <p>Jawaban salah atau waktu yang habis akan mengurangi HP Challenger sebesar 10%. Selain itu, jumlah jawaban benar beruntun akan kembali menjadi 0.</p>
                    </div>
                </div>

                <div class="scroll-section">
                    <h2 class="scroll-section-title">4. Koleksi Kartu</h2>
                    <p class="scroll-text">
                        Kartu dapat digunakan untuk membantu Challenger atau mengubah jalannya pertarungan. Challenger dapat memperoleh kartu melalui pencapaian jawaban benar beruntun.
                    </p>

                    <div class="scroll-box">
                        <strong>1. Common Card</strong>
                        <p>Challenger berhak memilih satu dari tiga Common Card setelah mencapai 3 jawaban benar.</p>
                    </div>

                    <div class="scroll-box" style="border-color: #b89865; background: rgba(255, 218, 0, 0.12);">
                        <strong>2. Legendary Card</strong>
                        <p>Challenger dapat memperoleh Legendary Card setelah mencapai 6 atau 12 jawaban benar beruntun tanpa melakukan kesalahan.</p>
                    </div>

                    <p class="scroll-text" style="font-size: 0.9rem; font-style: italic;">
                        Challenger hanya dapat menyimpan maksimal 3 kartu. Jika kapasitas penuh, Challenger harus mengganti salah satu kartu yang tersimpan untuk mengambil kartu baru.
                    </p>
                </div>

                <div class="scroll-section">
                    <h2 class="scroll-section-title">5. Kekuatan Common Card</h2>

                    <div class="card-grid-info">
                        <div class="card-item-desc">
                            <img src="CARD/time-freeze.png" alt="Time Freeze" class="card-img-thumb">
                            <div class="card-item-text">
                                <h4>Time Freeze</h4>
                                <p>Menghentikan sementara waktu pada pertanyaan yang sedang berlangsung.</p>
                            </div>
                        </div>

                        <div class="card-item-desc">
                            <img src="CARD/eliminator.png" alt="Eliminator" class="card-img-thumb">
                            <div class="card-item-text">
                                <h4>Eliminator</h4>
                                <p>Menghilangkan dua pilihan jawaban yang salah.</p>
                            </div>
                        </div>

                        <div class="card-item-desc">
                            <img src="CARD/shield.png" alt="Shield" class="card-img-thumb">
                            <div class="card-item-text">
                                <h4>Shield</h4>
                                <p>Melindungi Challenger dari serangan lawan atau menghindari pengurangan HP akibat jawaban salah.</p>
                            </div>
                        </div>

                        <div class="card-item-desc">
                            <img src="CARD/poison.png" alt="Poison" class="card-img-thumb">
                            <div class="card-item-text">
                                <h4>Poison</h4>
                                <p>Mengurangi HP lawan melalui efek racun.</p>
                            </div>
                        </div>

                        <div class="card-item-desc">
                            <img src="CARD/healing.png" alt="Healing" class="card-img-thumb">
                            <div class="card-item-text">
                                <h4>Healing</h4>
                                <p>Mengembalikan sebagian HP Challenger.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="scroll-section">
                    <h2 class="scroll-section-title">6. Kekuatan Legendary Card</h2>

                    <div class="card-grid-info">
                        <div class="card-item-desc legendary">
                            <img src="CARD/chrono.png" alt="Chrono Hijack" class="card-img-thumb">
                            <div class="card-item-text">
                                <h4>Chrono Hijack</h4>
                                <p>Melewati giliran lawan sehingga Challenger dapat menjawab dua pertanyaan secara berturut-turut.</p>
                            </div>
                        </div>

                        <div class="card-item-desc legendary">
                            <img src="CARD/eclipse.png" alt="Judgment Eclipse" class="card-img-thumb">
                            <div class="card-item-text">
                                <h4>Judgment Eclipse</h4>
                                <p>Menggandakan serangan HP lawan ketika Challenger menjawab dengan benar sekaligus memulihkan HP Challenger.</p>
                            </div>
                        </div>

                        <div class="card-item-desc legendary">
                            <img src="CARD/overheal.png" alt="Over Heal" class="card-img-thumb">
                            <div class="card-item-text">
                                <h4>Over Heal</h4>
                                <p>Memulihkan HP hingga 100%. Jika HP sudah penuh, kartu ini dapat meningkatkan HP hingga 120%.</p>
                            </div>
                        </div>
                    </div>

                    <div class="scroll-box" style="margin-top: 15px;">
                        <strong>Cara Menggunakan Kartu:</strong>
                        <p>Sebelum memilih jawaban (A, B, C, atau D), pilih kartu yang ingin digunakan dari bagian penyimpanan kartu di bawah layar. Setelah kartu terpilih dan ditandai dengan garis emas, tekan tombol "Gunakan Kartu" untuk mengaktifkan efeknya.</p>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 25px;">
                    <a href="#play" class="btn-mulai-bawah">
                        <i class="fa-solid fa-play"></i> MULAI PERMAINAN
                    </a>
                </div>
            </div>

            <div class="scroll-roller-bottom"></div>
        </div>
    </section>

    <section class="section-sambungan" id="about-us">
        <div class="seksi-about">
            <h2>ABOUT US</h2>

            <div class="container-kartu">
                <div class="kartu-wrapper" id="kartu1">
                    <div class="kartu-inner">
                        <div class="kartu-depan">
                            <img src="krt-blk-1.png" alt="Kartu Belakang 1">
                        </div>
                        <div class="kartu-belakang">
                            <img src="krt-org-kl.png" alt="Orang KL">
                        </div>
                    </div>
                </div>

                <div class="kartu-wrapper" id="kartu2">
                    <div class="kartu-inner">
                        <div class="kartu-depan">
                            <img src="krt-blk-2.png" alt="Kartu Belakang 2">
                        </div>
                        <div class="kartu-belakang">
                            <img src="krt-org-rj.png" alt="Orang RJ">
                        </div>
                    </div>
                </div>

                <div class="kartu-wrapper" id="kartu3">
                    <div class="kartu-inner">
                        <div class="kartu-depan">
                            <img src="krt-blk-3.png" alt="Kartu Belakang 3">
                        </div>
                        <div class="kartu-belakang">
                            <img src="krt-org-bt.png" alt="Orang BT">
                        </div>
                    </div>
                </div>
            </div>

            <div class="about-story" id="aboutStoryText">
                <p>
                    Forged from a shared passion for intellect and competition, <strong>LUMINAS CLASH</strong> was brought to life by three creative minds united under a single vision: transforming standard trivia into an intense, visually captivating arena of pure strategy. We believe that every answer is a blade strike, and every fleeting second is a test of glory.
                </p>
                <p>
                    Behind this realm stand three master architects. A <span class="highlight-role">Backend Developer</span> orchestrating complex logic, question banks, and seamless data flow; a <span class="highlight-role">UI/UX Designer</span> carving out the dark-fantasy aesthetic, 3D card concepts, and immersive visuals; and a <span class="highlight-role">Frontend Developer</span> breathing life into every fluid SVG transition, smooth interaction, and dynamic scroll effect.
                </p>
                <p>
                    Harmonizing precise code, striking artwork, and sharp game mechanics, <strong>LUMINAS CLASH</strong> transcends conventional quiz games. Step into the battleground—and prove that your intellect is the ultimate weapon!
                </p>
            </div>
        </div>
    </section>

    <footer class="luminas-footer" id="contact">
        <div class="footer-grid">
            <div class="footer-brand">
                <h2>LUMINAS CLASH</h2>
                <div class="footer-tagline">"Knowledge is Your Greatest Weapon."</div>
                <p>
                    Where sharp intellect meets tactical card mastery. Step into the enchanted forest arena, challenge your rival in 30 tiered trials, and prove your wisdom under pressure.
                </p>
                <div class="footer-badge-realm">
                    <i class="fa-solid fa-shield-halved"></i> 1 vs 1 Tactical Quiz Arena
                </div>
            </div>

            <div class="footer-col">
                <h4>EXPLORE REALM</h4>
                <ul class="footer-nav-list">
                    <li><a href="#play"><i class="fa-solid fa-chevron-right"></i> Arena Gate</a></li>
                    <li><a href="#how-to-play"><i class="fa-solid fa-chevron-right"></i> How to Play</a></li>
                    <li><a href="#about-us"><i class="fa-solid fa-chevron-right"></i> About Us</a></li>
                    <li><a href="input_nama.php"><i class="fa-solid fa-chevron-right"></i> Enter Battle Now</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>THE THREE ARCHITECTS</h4>
                <div class="architect-contact-list">
                    <div class="architect-card">
                        <div class="architect-icon"><i class="fa-solid fa-server"></i></div>
                        <div class="architect-info">
                            <span class="architect-role">Kalila as Backend Developer</span>
                            <a href="mailto:25051214015@mhs.unesa.ac.id" class="architect-email">25051214015@mhs.unesa.ac.id</a>
                        </div>
                    </div>

                    <div class="architect-card">
                        <div class="architect-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                        <div class="architect-info">
                            <span class="architect-role">Bintang as UI/UX Designer</span>
                            <a href="mailto:25051214018@mhs.unesa.ac.id" class="architect-email">25051214018@mhs.unesa.ac.id</a>
                        </div>
                    </div>

                    <div class="architect-card">
                        <div class="architect-icon"><i class="fa-solid fa-code"></i></div>
                        <div class="architect-info">
                            <span class="architect-role">Renjine Frontend Developer</span>
                            <a href="mailto:25051214033@mhs.unesa.ac.id" class="architect-email">25051214033@mhs.unesa.ac.id</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; 2026 <strong>LUMINAS CLASH</strong>. Forged by Three Creative Minds. All Rights Reserved.</span>
            <a href="#play" class="btn-scroll-top">
                <i class="fa-solid fa-arrow-up"></i> Back to Top
            </a>
        </div>
    </footer>

    <div class="wadah-daun" id="wadahDaun"></div>

    <div id="page-transition-overlay">
        <svg class="svg-curtain" viewBox="0 0 100 100" preserveAspectRatio="none">
            <path id="curtain-path" d="M 0 100 Q 50 100 100 100 L 100 100 Q 50 100 0 100 Z" fill="#173100" />
        </svg>

        <div class="transition-content" id="transition-content-box" style="position: relative; z-index: 2; text-align: center; opacity: 0; transform: translateY(30px) scale(0.95);">
            <h2 class="teks-hafigde-transisi" style="font-size: 3.8rem; color: #FFDA00; letter-spacing: 4px; margin: 0 0 12px 0; text-shadow: 0 10px 30px rgba(0,0,0,0.4);">LUMINAS CLASH</h2>
            <p class="teks-secondary-transisi" style="font-size: 1.15rem; color: #FAF3D2; letter-spacing: 3px; margin: 0; font-weight: 700; opacity: 0.9;">PREPARING YOUR ARENA...</p>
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
        const wadah = document.getElementById('wadahDaun');
        for (let i = 0; i < 15; i++) {
            const daun = document.createElement('div');
            daun.classList.add('daun');
            const ukuran = Math.random() * 20 + 20;
            daun.style.width = `${ukuran}px`;
            daun.style.height = `${ukuran}px`;
            daun.style.left = `${Math.random() * 100}%`;
            daun.style.animationDuration = `${Math.random() * 5 + 5}s`;
            daun.style.animationDelay = `${Math.random() * 5}s`;
            wadah.appendChild(daun);
        }

        gsap.registerPlugin(ScrollTrigger);

        let tl = gsap.timeline({
            scrollTrigger: {
                trigger: ".scroll-wrapper",
                start: "top top",
                end: "+=150%",
                scrub: 1,
                pin: true
            }
        });

        tl
            .to("#scrollCueBox", { opacity: 0, y: 15, duration: 0.25 }, 0)
            .to(".center h1", { scale: 0.75, y: -70, duration: 1 }, 0)
            .to(".center h3", { y: -70, duration: 1 }, 0)
            .to(".karakter-orang", { y: "0%", duration: 1 }, 0)
            .to(".btn-play", { opacity: 1, y: 0, duration: 0.8 }, 0.3);

        let tlKartu = gsap.timeline({
            scrollTrigger: {
                trigger: "#about-us",
                start: "top 50%",
                toggleActions: "play none none none"
            }
        });

        tlKartu
            .to("#kartu1", { x: -380, duration: 1.5, ease: "power2.out" })
            .to("#kartu3", { x: 380, duration: 1.5, ease: "power2.out" }, "<")
            .to("#kartu1", { duration: 0.5, onComplete: () => document.getElementById("kartu1").classList.add("flipped") }, "+=0.6")
            .to("#kartu2", { duration: 0.5, onComplete: () => document.getElementById("kartu2").classList.add("flipped") }, "+=0.5")
            .to("#kartu3", { duration: 0.5, onComplete: () => document.getElementById("kartu3").classList.add("flipped") }, "+=0.5")
            .from("#aboutStoryText p", {
                opacity: 0,
                y: 30,
                duration: 1,
                stagger: 0.3,
                ease: "power2.out"
            }, "-=0.2");

        document.addEventListener("DOMContentLoaded", () => {
            const btnPlay = document.getElementById("btn-play-trigger");
            const overlay = document.getElementById("page-transition-overlay");
            const curtainPath = document.getElementById("curtain-path");
            const contentBox = document.getElementById("transition-content-box");

            if (btnPlay && curtainPath) {
                btnPlay.addEventListener("click", (e) => {
                    e.preventDefault();
                    overlay.classList.add("active");

                    const curveObj = { topQ: 100, bottomY: 100 };
                    let tlPlay = gsap.timeline();

                    tlPlay
                        .to(btnPlay, { scale: 0.94, duration: 0.2, ease: "power2.out", yoyo: true, repeat: 1 })
                        .to(curveObj, {
                            topQ: -20,
                            bottomY: 0,
                            duration: 1.2,
                            ease: "power3.inOut",
                            onUpdate: () => {
                                curtainPath.setAttribute(
                                    "d",
                                    `M 0 ${curveObj.bottomY} Q 50 ${curveObj.topQ} 100 ${curveObj.bottomY} L 100 100 L 0 100 Z`
                                );
                            }
                        })
                        .to(curtainPath, {
                            attr: { d: "M 0 0 Q 50 0 100 0 L 100 100 L 0 100 Z" },
                            duration: 1.0,
                            ease: "power1.out"
                        }, "-=0.3")
                        .to(contentBox, {
                            opacity: 1,
                            y: 0,
                            scale: 1,
                            duration: 1.5,
                            ease: "power2.out",
                            onComplete: () => {
                                setTimeout(() => {
                                    window.location.href = "input_nama.php";
                                }, 1500);
                            }
                        }, "-=0.5");
                });
            }
        });
    </script>
</body>

</html>