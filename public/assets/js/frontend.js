/* Progressive enhancement only: server remains the source of truth. No network calls or answer keys. */
(() => {
  'use strict';
  function initDeck(deck) {
    const cards = [...deck.querySelectorAll('[data-card]')];
    const status = deck.querySelector('[data-deck-status]');
    const controls = deck.querySelector('.lh-deck-controls');
    const prev = deck.querySelector('[data-deck-prev]');
    const next = deck.querySelector('[data-deck-next]');
    if (!cards.length || !controls || !status || !prev || !next) return;
    let index = 0;
    const visited = new Set();
    const announce = () => { status.textContent = `Kartu ${index + 1} dari ${cards.length} · ${visited.size} sudah dibalik`; };
    const show = (i, focus = false) => {
      index = Math.max(0, Math.min(cards.length - 1, i));
      cards.forEach((card, j) => { card.hidden = j !== index; if (j !== index) card.open = false; });
      prev.disabled = index === 0;
      next.disabled = index === cards.length - 1;
      announce();
      if (focus) cards[index].querySelector('summary')?.focus();
    };
    cards.forEach((card, i) => card.addEventListener('toggle', () => {
      if (card.open) visited.add(i);
      const label = card.querySelector('.lh-flip-label');
      if (label) label.textContent = card.open ? 'Tutup kartu ↻' : 'Balik kartu ↻';
      announce();
    }));
    prev.addEventListener('click', () => show(index - 1, true));
    next.addEventListener('click', () => show(index + 1, true));
    deck.querySelector('[data-deck-reset]')?.addEventListener('click', () => {
      visited.clear(); cards.forEach(card => { card.open = false; }); show(0, true);
    });
    controls.hidden = false; show(0);
  }
  function initMatching(form) {
    const fallback = form.querySelector('.lh-match-fallback');
    const game = form.querySelector('.lh-match-game');
    const status = form.querySelector('[data-match-status]');
    const selects = [...form.querySelectorAll('select[data-pair]')];
    const left = [...form.querySelectorAll('[data-match-left]')];
    const right = [...form.querySelectorAll('[data-match-right]')];
    const submit = form.querySelector('button[type="submit"]');
    if (!fallback || !game || !status || !submit || !selects.length || left.length !== selects.length || !right.length) return;
    const byLeft = new Map(selects.map(s => [s.dataset.pair, s]));
    if (left.some(b => !byLeft.has(b.dataset.matchLeft))) return;
    let chosen = null;
    const clearResult = () => { const result = form.querySelector('[data-matching-result]'); if (result) result.hidden = true; };

    function refresh(message) {
      const used = new Set(selects.map(s => s.value).filter(Boolean));
      left.forEach(b => {
        const s = byLeft.get(b.dataset.matchLeft);
        b.setAttribute('aria-pressed', String(chosen === b.dataset.matchLeft));
        b.dataset.paired = String(Boolean(s.value));
        const label = b.querySelector('[data-pair-label]');
        if (label) label.textContent = s.value ? `Dipilih: ${s.selectedOptions[0].textContent}` : 'Belum dipasangkan';
      });
      right.forEach(b => { b.dataset.paired = String(used.has(b.dataset.matchRight)); });
      submit.disabled = used.size !== selects.length;
      status.textContent = `${message || ''} ${used.size} dari ${selects.length} pasangan dipilih.`.trim();
    }
    left.forEach(b => b.addEventListener('click', () => {
      chosen = b.dataset.matchLeft;
      refresh('Sekarang pilih pasangan di kanan.');
    }));
    right.forEach(b => b.addEventListener('click', () => {
      if (chosen === null) { refresh('Pilih satu kartu di kiri dahulu.'); return; }
      const s = byLeft.get(chosen);
      // One-to-one mapping. Reassigning a right card frees its previous left card.
      const value = b.dataset.matchRight;
      if (![...s.options].some(o => o.value === value)) return;
      selects.forEach(other => { if (other !== s && other.value === value) other.value = ''; });
      s.value = value; chosen = null; clearResult(); refresh('Pasangan dicatat.');
    }));
    game.querySelector('[data-match-reset]')?.addEventListener('click', () => {
      selects.forEach(s => { s.value = ''; }); chosen = null; clearResult(); refresh('Pasangan diulang.');
    });
    form.addEventListener('submit', event => {
      const values = selects.map(s => s.value);
      if (values.some(v => !v) || new Set(values).size !== values.length) {
        event.preventDefault(); refresh('Lengkapi semua pasangan unik sebelum memeriksa.');
      }
    });
    // Hidden select fields still submit the original pairs[ID] contract.
    selects.forEach(s => { s.required = false; });
    fallback.hidden = true; game.hidden = false; refresh(selects.some(s=>s.value) ? 'Pasangan sebelumnya ditampilkan.' : 'Pilih kartu di kiri.');
  }
  document.querySelectorAll('[data-password-toggle]').forEach(button => {
    const field = document.getElementById(button.getAttribute('aria-controls'));
    if (!field || field.type !== 'password') return;
    const label = button.querySelector('[data-password-label]');
    const slash = button.querySelector('[data-eye-slash]');
    const original = button.getAttribute('aria-label') || 'Tampilkan password';
    const setVisible = visible => {
      field.type = visible ? 'text' : 'password';
      button.setAttribute('aria-pressed', String(visible));
      button.setAttribute('aria-label', visible ? original.replace('Tampilkan','Sembunyikan') : original);
      if (label) label.textContent = visible ? 'Tutup' : 'Lihat';
      if (slash) slash.toggleAttribute('hidden', !visible);
    };
    button.hidden = false;
    button.addEventListener('click', () => setVisible(field.type === 'password'));
    field.form?.addEventListener('submit', () => setVisible(false));
    window.addEventListener('pagehide', () => setVisible(false));
  });
  const feedback = document.querySelector('[data-lh-feedback]');
  if (feedback) {
    feedback.focus({preventScroll:true});
    feedback.scrollIntoView({block:'start'});
  }
  // Do not show an old score as if it applied to edited answers.
  document.querySelectorAll('.lh-practice-questions input[type=radio]').forEach(input=>input.addEventListener('change',()=>{
    const result=document.getElementById('quick-check-result');if(result)result.hidden=true;
  }));
  document.querySelectorAll('[data-lh-deck]').forEach(initDeck);
  document.querySelectorAll('form[data-lh-matching]').forEach(initMatching);
  // Preserve original server-backed autosave semantics and version freshness via full redirect.
  document.querySelectorAll('form[data-lh-autosave]').forEach(form => {
    form.querySelectorAll('input[type=radio]').forEach(r => r.addEventListener('change', () => {
      if (typeof form.requestSubmit === 'function') form.requestSubmit();
    }));
  });
})();
