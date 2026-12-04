/* Efek muncul halus saat kartu dan baris tabel masuk layar */
(function () {
  if (!('IntersectionObserver' in window)) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var pengamat = new IntersectionObserver(function (daftar) {
    daftar.forEach(function (item) {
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

  document.querySelectorAll('.konten > h1, #ringkasan > h2, .card').forEach(function (el) { pasang(el, 0); });
  document.querySelectorAll('.stat').forEach(function (el, i) { pasang(el, i); });
  document.querySelectorAll('tbody tr').forEach(function (el, i) { pasang(el, i); });
})();
