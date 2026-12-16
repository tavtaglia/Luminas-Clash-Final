// Logika data game (tanpa tampilan). Bisa dites tanpa frontend.
export const MAX_HAND = 5;

export function shuffle(arr) {
  const a = [...arr];
  for (let i = a.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [a[i], a[j]] = [a[j], a[i]];
  }
  return a;
}

// Acak pilihan jawaban, simpan jawaban benar sebagai TEKS.
export function prepareQuestion(q) {
  const options = [q.option_a, q.option_b, q.option_c, q.option_d];
  const correct = options['ABCD'.indexOf(q.correct_option)];
  return { id: q.id, text: q.question_text, options: shuffle(options), correct };
}

// Dua opsi salah untuk kartu Eliminator.
export function eliminateTwo(prepared) {
  return shuffle(prepared.options.filter(o => o !== prepared.correct)).slice(0, 2);
}

export const sameSet = (a, b) =>
  a.length === b.length && a.every(x => b.some(y => y.id === x.id));

// 3 kartu acak. Common: tidak boleh sama dengan tawaran terakhir. Legendary: dikecualikan.
export function drawOffer(cards, rarity, lastOffer = null) {
  const pool = cards.filter(c => c.rarity === rarity);
  let offer, tries = 0;
  do {
    offer = shuffle(pool).slice(0, 3);
    tries++;
  } while (rarity === 'common' && lastOffer && sameSet(offer, lastOffer) && tries < 10);
  return offer;
}

// Tangan maksimal 5, kartu kembar boleh. Penuh: ganti (replaceIndex) atau lewati.
export function takeCard(player, card, replaceIndex = null) {
  if (player.hand.length < MAX_HAND) { player.hand.push(card); return true; }
  if (replaceIndex !== null && replaceIndex >= 0 && replaceIndex < MAX_HAND) {
    player.hand[replaceIndex] = card; return true;
  }
  return false;
}
