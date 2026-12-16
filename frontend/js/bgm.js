document.addEventListener("DOMContentLoaded", () => {
    const bgm = document.querySelector("audio");
    const toggleBtn = document.getElementById("musicToggleBtn");
    const musicIcon = document.getElementById("musicIcon");

    if (!bgm) return;

    // mendeteksi halaman saat ini
    const path = window.location.pathname.toLowerCase();
    const isQuizOrCardPage =
        path.includes("kuis.php") ||
        path.includes("card_common.php") ||
        path.includes("legend_card.php");

    // Volume lebih pelan (0.14) saat di halaman kuis & halaman kartu serta volume normal (0.38) untuk landing page, lobby, dan halaman hasil.
    const targetVolume = isQuizOrCardPage ? 0.14 : 0.38;
    bgm.volume = targetVolume;

    // melanjutkan posisi detik lagu dari halaman sebelumnya
    const savedTime = parseFloat(sessionStorage.getItem("luminas_bgm_time"));
    if (!isNaN(savedTime) && savedTime > 0) {
        bgm.currentTime = savedTime;
    }

    let isMuted = sessionStorage.getItem("luminas_muted") === "true";
    bgm.muted = isMuted;

    function updateIcon() {
        if (!musicIcon) return;
        if (bgm.muted) {
            musicIcon.className = "fa-solid fa-volume-xmark";
        } else {
            musicIcon.className = "fa-solid fa-volume-high";
        }
    }

    updateIcon();

    const playPromise = bgm.play();
    if (playPromise !== undefined) {
        playPromise.catch(() => {
            const unlockAudio = () => {
                if (!bgm.muted) {
                    bgm.volume = targetVolume;
                    bgm.play().catch(() => {});
                }
                document.removeEventListener("pointerdown", unlockAudio);
                document.removeEventListener("keydown", unlockAudio);
            };
            document.addEventListener("pointerdown", unlockAudio, { once: true });
            document.addEventListener("keydown", unlockAudio, { once: true });
        });
    }

    // tombol mute / unmute
    if (toggleBtn) {
        toggleBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            bgm.muted = !bgm.muted;
            sessionStorage.setItem("luminas_muted", bgm.muted);
            if (!bgm.muted && bgm.paused) {
                bgm.volume = targetVolume;
                bgm.play().catch(() => {});
            }
            updateIcon();
        });
    }

    const saveTime = () => {
        if (!bgm.paused) {
            sessionStorage.setItem("luminas_bgm_time", bgm.currentTime);
        }
    };

    setInterval(saveTime, 500);
    window.addEventListener("beforeunload", saveTime);
    window.addEventListener("pagehide", saveTime);
});