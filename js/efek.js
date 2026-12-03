/* Efek muncul halus saat kartu dan baris tabel masuk layar */
(function () {
  if (!('IntersectionObserver' in window)) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const sudahTampil = new Set();

  const pengamat = new IntersectionObserver((daftar) => {
    daftar.forEach((item) => {
      if (!item.isIntersecting) return;
      item.target.classList.add('tampil');
      pengamat.unobserve(item.target);
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

  function pasang(el, urutan) {
    if (el.dataset.efek) return;
    el.dataset.efek = '1';
    el.classList.add('muncul');
    el.style.setProperty('--tunda', Math.min(urutan, 8) * 70 + 'ms');
    pengamat.observe(el);
  }

  /* Judul, kartu statistik, dan panel */
  document.querySelectorAll('.konten > h1, #ringkasan > h2, .card').forEach((el) => pasang(el, 0));
  document.querySelectorAll('.stat').forEach((el, i) => pasang(el, i));

  /* Baris tabel: hanya baris baru yang dianimasikan, supaya
     tidak berkedip saat mencari, memfilter, atau mengubah status */
  const tbody = document.getElementById('tbody');
  if (!tbody) return;

  function barisBaru() {
    let urutan = 0;
    tbody.querySelectorAll('tr').forEach((tr) => {
      const penanda = tr.querySelector('[data-id]');
      const id = penanda ? penanda.dataset.id : null;
      if (id && sudahTampil.has(id)) return;
      if (id) sudahTampil.add(id);
      pasang(tr, urutan++);
    });
  }

  barisBaru();
  new MutationObserver(barisBaru).observe(tbody, { childList: true });
})();