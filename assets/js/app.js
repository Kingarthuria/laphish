// LaPhish: skrip kecil untuk interaksi halaman.
// Formulir tetap bisa dikirim tanpa JavaScript; skrip ini hanya mempermudah.

// Dialog konfirmasi untuk form hapus (NFR-10).
// Pemakaian: <form method="post" data-confirm="Hapus kategori ini?">
// Setelah disetujui, form diberi konfirmasi=1: server hanya menghapus jika tanda ini ada (hapus_dikonfirmasi() di
// includes/helpers.php). Tanpa JavaScript, tanda yang sama datang dari kotak centang "Ya, hapus" di <noscript>.
document.addEventListener('submit', function (event) {
  var form = event.target;
  var message = form.getAttribute('data-confirm');
  if (!message) return;
  if (!window.confirm(message)) {
    event.preventDefault();
    return;
  }
  if (!form.querySelector('input[name="konfirmasi"]')) {
    var tanda = document.createElement('input');
    tanda.type = 'hidden';
    tanda.name = 'konfirmasi';
    tanda.value = '1';
    form.appendChild(tanda);
  }
});

// Form POST hanya dikirim sekali. Klik ganda saat jawaban server belum datang (koneksi lambat)
// sebelumnya membuat dua laporan atau dua baris riwayat status. Kiriman kedua dibatalkan dan tombolnya
// diredupkan. Dipasang setelah dialog konfirmasi, jadi form yang batal dihapus tetap bisa dikirim lagi.
document.addEventListener('submit', function (event) {
  var form = event.target;
  if (event.defaultPrevented || (form.getAttribute('method') || '').toLowerCase() !== 'post') return;
  if (form.hasAttribute('data-terkirim')) {
    event.preventDefault();
    return;
  }
  form.setAttribute('data-terkirim', '');
  form.querySelectorAll('[type="submit"]').forEach(function (tombol) {
    tombol.classList.add('disabled');
    tombol.setAttribute('aria-disabled', 'true');
  });
});
// Halaman yang dibuka lagi lewat tombol Kembali bisa diambil dari cache peramban: buka lagi kuncinya.
window.addEventListener('pageshow', function (event) {
  if (!event.persisted) return;
  document.querySelectorAll('form[data-terkirim]').forEach(function (form) {
    form.removeAttribute('data-terkirim');
    form.querySelectorAll('[type="submit"]').forEach(function (tombol) {
      tombol.classList.remove('disabled');
      tombol.removeAttribute('aria-disabled');
    });
  });
});

// Tombol salin kode tiket di halaman Laporan terkirim. Pemakaian: <button data-salin="id-sumber" data-salin-status="id-status" hidden>
// navigator.clipboard hanya ada di HTTPS atau localhost; di HTTP biasa dipakai cara lama (execCommand).
// Jika keduanya gagal, kode dipilih otomatis agar tinggal ditekan Ctrl+C.
document.querySelectorAll('[data-salin]').forEach(function (tombol) {
  var sumber = document.getElementById(tombol.getAttribute('data-salin'));
  var status = document.getElementById(tombol.getAttribute('data-salin-status'));
  if (!sumber) return;
  var teksAwal = tombol.textContent;
  tombol.hidden = false;

  function lapor(pesan) {
    if (status) status.textContent = pesan;
  }
  function caraLama(teks) {
    var area = document.createElement('textarea');
    area.value = teks;
    area.setAttribute('readonly', '');
    area.style.position = 'fixed';
    area.style.opacity = '0';
    document.body.appendChild(area);
    area.select();
    var ok = false;
    try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
    area.remove();
    return ok;
  }
  tombol.addEventListener('click', function () {
    var teks = sumber.textContent.trim();
    function berhasil() {
      tombol.textContent = 'Tersalin';
      lapor('Kode tiket sudah disalin.');
      setTimeout(function () { tombol.textContent = teksAwal; }, 2000);
    }
    function gagal() {
      var pilihan = window.getSelection();
      var rentang = document.createRange();
      rentang.selectNodeContents(sumber);
      pilihan.removeAllRanges();
      pilihan.addRange(rentang);
      lapor('Kode tidak bisa disalin otomatis. Kode sudah dipilih: tekan Ctrl+C, atau tahan lalu pilih Salin di ponsel.');
    }
    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(teks).then(berhasil, function () { if (caraLama(teks)) { berhasil(); } else { gagal(); } });
    } else if (caraLama(teks)) {
      berhasil();
    } else {
      gagal();
    }
  });
});

// Teks bantuan yang mengikuti pilihan dropdown (deskripsi kategori di formulir lapor).
document.querySelectorAll('select[data-help-target]').forEach(function (select) {
  var target = document.getElementById(select.getAttribute('data-help-target'));
  function update() {
    var option = select.options[select.selectedIndex];
    if (target && option) target.textContent = option.getAttribute('data-desc') || '';
  }
  select.addEventListener('change', update);
  update();
});

// Tombol mata di kolom kata sandi: tampilkan atau sembunyikan isinya.
// Pemakaian: <button type="button" data-lihat-sandi="id-kolom">
document.querySelectorAll('[data-lihat-sandi]').forEach(function (button) {
  var field = document.getElementById(button.getAttribute('data-lihat-sandi'));
  var icon = button.querySelector('i');
  if (!field) return;
  button.addEventListener('click', function () {
    var show = field.type === 'password';
    field.type = show ? 'text' : 'password';
    button.setAttribute('aria-pressed', String(show));
    button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    if (icon) icon.className = 'bi ' + (show ? 'bi-eye-slash' : 'bi-eye');
    field.focus();
  });
});

// Halaman Cek dan form Tambah indikator admin: petunjuk (#cekHint) dan contoh isian (#value) mengikuti jenis yang
// dipilih (URL, email, atau nomor). Di Cek petunjuknya di atas formulir, di form admin teks bantuan di bawah kolom nilai.
(function () {
  var select = document.querySelector('select[data-cek-petunjuk]');
  var hint = document.getElementById('cekHint');
  var field = document.getElementById('value');
  if (!select || !hint || !field) return;
  function update() {
    var option = select.options[select.selectedIndex];
    if (!option) return;
    hint.textContent = option.getAttribute('data-hint') || '';
    field.placeholder = option.getAttribute('data-placeholder') || '';
  }
  select.addEventListener('change', update);
  update();
})();

// Detail laporan: kotak centang "Tandai juga indikator" hanya tampil saat status Valid atau Tidak valid dipilih,
// dan labelnya menyebut hasil penandaannya. Tanpa JavaScript, kotak centang tetap tampil dengan label umum.
(function () {
  var wadah = document.querySelector('[data-ikut-indikator]');
  var select = document.getElementById('status');
  if (!wadah || !select) return;
  var kotak = wadah.querySelector('input');
  var label = wadah.querySelector('label');
  var jumlah = wadah.getAttribute('data-ikut-indikator');
  var hasil = { valid: 'Phishing', tidak_valid: 'Bukan phishing' };
  function update() {
    var tanda = hasil[select.value];
    wadah.hidden = !tanda;
    if (!tanda) { kotak.checked = false; return; }
    label.textContent = 'Tandai juga ' + jumlah + ' indikator "Belum" sebagai ' + tanda;
  }
  select.addEventListener('change', update);
  update();
})();

// Alamat yang dibedah (hasil Cek) di layar sempit bisa digeser; geser otomatis agar bagian domain langsung terlihat.
document.querySelectorAll('.lp-url').forEach(function (box) {
  var key = box.querySelector('.lp-seg.key');
  if (key && box.scrollWidth > box.clientWidth) {
    box.scrollLeft = Math.max(0, key.offsetLeft - (box.clientWidth - key.offsetWidth) / 2);
  }
});

// Baris indikator di formulir lapor: tambah dan hapus, maksimal sesuai data-max.
(function () {
  var rows = document.getElementById('indicatorRows');
  var addBtn = document.getElementById('addIndicator');
  var counter = document.getElementById('indicatorCount');
  if (!rows || !addBtn) return;
  var max = parseInt(rows.getAttribute('data-max'), 10) || 5;

  function refresh() {
    var all = rows.querySelectorAll('.indicator-row');
    if (counter) counter.textContent = all.length;
    addBtn.disabled = all.length >= max;
    all.forEach(function (row, i) {
      var btn = row.querySelector('.remove-indicator');
      if (btn) btn.classList.toggle('invisible', i === 0);
    });
  }

  // Contoh isian (placeholder) mengikuti jenis yang dipilih pada baris itu.
  function updatePlaceholder(row) {
    var select = row.querySelector('select');
    var option = select && select.options[select.selectedIndex];
    var input = row.querySelector('input');
    if (option && input && option.getAttribute('data-placeholder')) input.placeholder = option.getAttribute('data-placeholder');
  }
  rows.addEventListener('change', function (event) {
    var row = event.target.closest('.indicator-row');
    if (row && event.target.tagName === 'SELECT') updatePlaceholder(row);
  });

  addBtn.addEventListener('click', function () {
    var all = rows.querySelectorAll('.indicator-row');
    if (all.length >= max) return;
    var clone = all[0].cloneNode(true);
    // Baris pertama bisa sedang ditandai salah oleh server: tanda dan pesannya jangan ikut tersalin.
    clone.querySelectorAll('.invalid-feedback').forEach(function (el) { el.remove(); });
    clone.querySelectorAll('.is-invalid').forEach(function (el) {
      el.classList.remove('is-invalid');
      el.removeAttribute('aria-invalid');
      el.removeAttribute('aria-describedby');
    });
    clone.querySelector('input').value = '';
    clone.querySelector('select').selectedIndex = 0;
    updatePlaceholder(clone);
    rows.appendChild(clone);
    refresh();
    clone.querySelector('input').focus();
  });

  rows.addEventListener('click', function (event) {
    var btn = event.target.closest('.remove-indicator');
    if (!btn) return;
    var all = rows.querySelectorAll('.indicator-row');
    if (all.length > 1) btn.closest('.indicator-row').remove();
    refresh();
  });

  refresh();
})();

// Menu admin di layar kecil: sidebar menjadi laci yang dibuka lewat tombol, ditutup lewat tombol tutup,
// klik di luar laci, atau tombol Escape. Tanpa JavaScript, sidebar tetap tampil biasa di atas isi.
(function () {
  var buka = document.getElementById('lpMenuBtn');
  var laci = document.getElementById('lpSide');
  if (!buka || !laci) return;
  var root = document.documentElement;

  function atur(terbuka, kembalikanFokus) {
    root.classList.toggle('lp-menu-buka', terbuka);
    buka.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
    buka.setAttribute('aria-label', terbuka ? 'Tutup menu' : 'Buka menu');
    if (terbuka) {
      var tutup = laci.querySelector('.lp-side-tutup');
      if (tutup) tutup.focus();
    } else if (kembalikanFokus) {
      buka.focus();
    }
  }

  document.querySelectorAll('[data-lp-menu]').forEach(function (el) {
    el.addEventListener('click', function () {
      atur(!root.classList.contains('lp-menu-buka'), true);
    });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && root.classList.contains('lp-menu-buka')) atur(false, true);
  });
  // Bila layar dilebarkan sampai sidebar tampil tetap, pastikan laci dianggap tertutup.
  window.matchMedia('(min-width: 768px)').addEventListener('change', function (e) {
    if (e.matches) atur(false, false);
  });
})();
