</section>
  <footer class="app-footer">© <?= date('Y') ?> Konservasi Energi <span>•</span> Sistem checklist konservasi energi</footer>
</main>
</div>

<!-- Modal konfirmasi (dipakai form yang punya atribut data-confirm) -->
<div class="modal fade" id="modalKonfirmasi" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content border-0 shadow">
      <div class="modal-body text-center p-4">
        <div class="confirm-emoji">🗑️</div>
        <h5 class="fw-bold mt-2">Konfirmasi</h5>
        <p class="text-secondary mb-4" id="modalKonfirmasiTeks">Yakin?</p>
        <div class="d-flex gap-2 justify-content-center">
          <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-danger px-4" id="modalKonfirmasiYa">Ya, hapus</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
  /* ---- Menu samping di layar kecil ---- */
  var body = document.body;
  var toggle = document.getElementById('menuToggle');
  var backdrop = document.getElementById('sidebarBackdrop');
  if (toggle) toggle.addEventListener('click', function () { body.classList.toggle('sidebar-open'); });
  if (backdrop) backdrop.addEventListener('click', function () { body.classList.remove('sidebar-open'); });

  /* ---- Konfirmasi hapus lewat Bootstrap Modal ---- */
  var modalEl = document.getElementById('modalKonfirmasi');
  var modal = (window.bootstrap && modalEl) ? new bootstrap.Modal(modalEl) : null;
  var pending = null;
  document.addEventListener('submit', function (ev) {
    var f = ev.target;
    if (!f.matches || !f.matches('form[data-confirm]')) return;
    var pesan = f.getAttribute('data-confirm');
    if (!modal) { if (!window.confirm(pesan)) ev.preventDefault(); return; }
    ev.preventDefault();
    pending = f;
    document.getElementById('modalKonfirmasiTeks').textContent = pesan;
    modal.show();
  });
  var ya = document.getElementById('modalKonfirmasiYa');
  if (ya) ya.addEventListener('click', function () {
    if (!pending) return;
    var f = pending; pending = null;
    modal.hide();
    f.submit();
  });

  /* ---- Pencarian + pagination otomatis untuk <table class="js-table"> ---- */
  document.querySelectorAll('table.js-table').forEach(function (tbl) {
    var tbody = tbl.tBodies[0];
    if (!tbody) return;
    var size = parseInt(tbl.getAttribute('data-page-size') || '10', 10);
    var items = Array.prototype.slice.call(tbody.rows)
      .filter(function (r) { return !(r.cells.length === 1 && r.cells[0].colSpan > 1); })
      .map(function (r) { return { r: r, t: r.textContent.toLowerCase() }; });
    if (!items.length) return;

    var wrap = tbl.closest('.table-responsive') || tbl;
    var tools = document.createElement('div');
    tools.className = 'table-tools no-print';
    tools.innerHTML = '<div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span>' +
                      '<input type="search" class="form-control" placeholder="Cari data di tabel ini..."></div>';
    wrap.parentNode.insertBefore(tools, wrap);
    var foot = document.createElement('div');
    foot.className = 'no-print';
    wrap.parentNode.insertBefore(foot, wrap.nextSibling);

    var input = tools.querySelector('input');
    var page = 1;

    function li(label, p, dis, act) {
      return '<li class="page-item' + (dis ? ' disabled' : '') + (act ? ' active' : '') + '">' +
             '<a class="page-link" href="#" data-p="' + p + '">' + label + '</a></li>';
    }

    function render() {
      var q = input.value.trim().toLowerCase();
      var cocok = items.filter(function (it) { return !q || it.t.indexOf(q) !== -1; });
      var pages = Math.max(1, Math.ceil(cocok.length / size));
      if (page > pages) page = pages;
      items.forEach(function (it) { it.r.style.display = 'none'; });
      var awal = (page - 1) * size;
      cocok.slice(awal, awal + size).forEach(function (it) { it.r.style.display = ''; });

      var info = cocok.length
        ? 'Menampilkan ' + (awal + 1) + '–' + Math.min(awal + size, cocok.length) + ' dari ' + cocok.length + ' data'
        : 'Tidak ada data yang cocok 🔍';
      var h = '<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">' +
              '<small class="text-secondary">' + info + '</small>';
      if (pages > 1) {
        var s = Math.max(1, page - 2), e = Math.min(pages, s + 4);
        s = Math.max(1, e - 4);
        h += '<ul class="pagination pagination-sm mb-0">' + li('«', page - 1, page === 1, false);
        for (var i = s; i <= e; i++) h += li(i, i, false, i === page);
        h += li('»', page + 1, page === pages, false) + '</ul>';
      }
      foot.innerHTML = h + '</div>';
    }

    input.addEventListener('input', function () { page = 1; render(); });
    foot.addEventListener('click', function (ev) {
      var a = ev.target.closest('a[data-p]');
      if (!a) return;
      ev.preventDefault();
      if (a.parentNode.classList.contains('disabled')) return;
      page = parseInt(a.getAttribute('data-p'), 10);
      render();
    });
    render();
  });

  /* ---- Notifikasi sukses hilang sendiri ---- */
  document.querySelectorAll('.alert-success').forEach(function (el) {
    setTimeout(function () {
      el.style.transition = 'opacity .5s';
      el.style.opacity = '0';
      setTimeout(function () { el.remove(); }, 500);
    }, 6000);
  });
})();
</script>
</body>
</html>
