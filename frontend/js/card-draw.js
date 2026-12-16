import { getCards, getCardImagePath } from '/js/api.js';

export function initCardDraw({
  rarity = 'common',
  itemClass = 'card-option-item',
  chimeFreqs = [523.25, 659.25, 783.99, 1046.50],
  chimeType = 'triangle',
  toastMessage = (name) => `Kartu ${name} ditambahkan!`
} = {}) {
  function playChime() {
    if (sessionStorage.getItem('luminas_muted') === 'true') return;
    const AudioCtx = window.AudioContext || window.webkitAudioContext;
    if (!AudioCtx) return;
    const ctx = new AudioCtx();
    chimeFreqs.forEach((freq, i) => {
      const osc = ctx.createOscillator();
      const gain = ctx.createGain();
      osc.type = chimeType;
      osc.frequency.setValueAtTime(freq, ctx.currentTime + i * 0.08);
      gain.gain.setValueAtTime(0.16, ctx.currentTime + i * 0.08);
      gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + i * 0.08 + 0.32);
      osc.connect(gain);
      gain.connect(ctx.destination);
      osc.start(ctx.currentTime + i * 0.08);
      osc.stop(ctx.currentTime + i * 0.08 + 0.32);
    });
  }

  function showCardToast(msg, callback) {
    const toast = document.getElementById('cardToast');
    toast.innerText = msg;
    toast.classList.add('show');
    setTimeout(() => {
      toast.classList.remove('show');
      if (callback) callback();
    }, 1300);
  }

  let selectedCardData = null;
  const pemainPenarik =
    sessionStorage.getItem('penarikKartu') ||
    sessionStorage.getItem('giliranAktif') ||
    'Player';
  const keyDek = `dek_${pemainPenarik}`;
  let currentInventory = JSON.parse(sessionStorage.getItem(keyDek) || '[]');

  async function loadCards() {
    try {
      const allCards = await getCards();
      const pool = allCards.filter(
        (card) => card.rarity && card.rarity.toLowerCase() === rarity.toLowerCase()
      );
      const shuffled = [...pool].sort(() => Math.random() - 0.5);
      const selectedCards = shuffled.slice(0, 3);

      const container = document.getElementById('cards-container');
      container.innerHTML = '';

      selectedCards.forEach((card) => {
        const gambarPNG = getCardImagePath(card);
        const cardDiv = document.createElement('div');
        cardDiv.className = itemClass;
        cardDiv.setAttribute('data-card', JSON.stringify(card));
        cardDiv.onclick = function () {
          window.selectCardOption(this);
        };
        cardDiv.innerHTML = `<img src="${gambarPNG}" alt="${card.name || 'Kartu'}" onerror="this.src='/assets/images/krt-blk-1.png'">`;
        container.appendChild(cardDiv);
      });

      playChime();
    } catch (error) {
      console.error('Error loading cards:', error);
      showCardToast('Gagal memuat kartu!', () => {
        window.location.href = 'kuis.html';
      });
    }
  }

  window.selectCardOption = function (element) {
    document.querySelectorAll('.card-option-item').forEach((card) => {
      card.classList.remove('selected');
    });
    element.classList.add('selected');
    selectedCardData = JSON.parse(element.getAttribute('data-card'));

    const btnConfirm = document.getElementById('btn-confirm-card');
    btnConfirm.classList.remove('disabled');
    btnConfirm.disabled = false;
  };

  function renderModalInventory() {
    const container = document.getElementById('existing-cards-container');
    container.innerHTML = '';
    currentInventory.forEach((card, index) => {
      const imgPath = getCardImagePath(card);
      container.innerHTML += `
        <div class="swap-card-box" onclick="confirmReplace(${index})">
          <span class="swap-label">Ganti Slot ${index + 1}</span>
          <img src="${imgPath}" alt="${card.name || 'Kartu'}" onerror="this.src='/assets/images/krt-blk-1.png'">
        </div>
      `;
    });
  }

  window.confirmCardSelection = function () {
    if (!selectedCardData) return;

    const keyRiwayat = `riwayat_dek_${pemainPenarik}`;
    const riwayatInventory = JSON.parse(sessionStorage.getItem(keyRiwayat) || '[]');
    riwayatInventory.push(selectedCardData);
    sessionStorage.setItem(keyRiwayat, JSON.stringify(riwayatInventory));

    currentInventory = JSON.parse(sessionStorage.getItem(keyDek) || '[]');
    if (currentInventory.length >= 3) {
      renderModalInventory();
      document.getElementById('modal-inventory-full').style.display = 'flex';
    } else {
      currentInventory.push(selectedCardData);
      sessionStorage.setItem(keyDek, JSON.stringify(currentInventory));
      showCardToast(toastMessage(selectedCardData.name), () => {
        window.location.href = 'kuis.html';
      });
    }
  };

  window.confirmReplace = function (slotIndex) {
    const kartuLama = currentInventory[slotIndex].name;
    currentInventory[slotIndex] = selectedCardData;
    sessionStorage.setItem(keyDek, JSON.stringify(currentInventory));
    document.getElementById('modal-inventory-full').style.display = 'none';
    showCardToast(`${kartuLama} diganti dengan ${selectedCardData.name}!`, () => {
      window.location.href = 'kuis.html';
    });
  };

  window.skipDrawSession = function () {
    window.location.href = 'kuis.html';
  };

  window.closeModal = function () {
    document.getElementById('modal-inventory-full').style.display = 'none';
  };

  window.addEventListener('DOMContentLoaded', loadCards);
}
