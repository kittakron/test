// ================= countdown =================
function initCountdown(examDateIso) {
  const el = document.getElementById('countdown');
  if (!el) return;
  function render() {
    const target = new Date(examDateIso).getTime();
    const diff = Math.max(0, target - Date.now());
    const d = Math.floor(diff / 86400000);
    const h = Math.floor((diff % 86400000) / 3600000);
    const m = Math.floor((diff % 3600000) / 60000);
    const s = Math.floor((diff % 60000) / 1000);
    const boxes = [[d, 'วัน'], [h, 'ชั่วโมง'], [m, 'นาที'], [s, 'วินาที']];
    el.innerHTML = boxes.map(([v, l]) =>
      `<div class="count-box"><div class="num">${String(v).padStart(2, '0')}</div><div class="lab">${l}</div></div>`
    ).join('');
  }
  render();
  setInterval(render, 1000);
}

// ================= FAQ accordion =================
document.addEventListener('click', function (evt) {
  const q = evt.target.closest('.faq-q');
  if (q) {
    q.closest('.faq-item').classList.toggle('open');
  }
});

// ================= registration fee total =================
document.addEventListener('change', function (evt) {
  if (evt.target.classList && evt.target.classList.contains('subj-check')) {
    const checks = document.querySelectorAll('.subj-check:checked');
    let total = 0;
    checks.forEach(c => total += Number(c.dataset.fee));
    const el = document.getElementById('feeTotalDisplay');
    if (el) el.textContent = total + ' ฿';
  }
});
