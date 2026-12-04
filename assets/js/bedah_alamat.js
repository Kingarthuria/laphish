// LaPhish, bedah alamat di beranda.
// Hanya MEMBACA struktur sebuah alamat di peramban: bagian mana yang menentukan pemilik situs.
// Tidak mengirim apa pun ke server dan tidak menilai aman atau tidaknya sebuah situs.
// Untuk mengetahui apakah sebuah tautan pernah dilaporkan, gunakan halaman Cek.
(function () {
  var form = document.getElementById('bedahForm');
  if (!form) return;

  var input = document.getElementById('bedahInput');
  var out = document.getElementById('bedahUrl');
  var verdict = document.getElementById('bedahVonis');
  var chips = Array.prototype.slice.call(document.querySelectorAll('.lp-chip'));

  // Akhiran domain bertingkat (kampus.ac.id, situs.co.uk) dan layanan hosting (nama.github.io).
  // Daftarnya hanya ada di PHP (AKHIRAN_DOMAIN di includes/helpers.php) dan dikirim lewat atribut data-akhiran.
  var AKHIRAN = { bertingkat: [], hosting: [] };
  try {
    var dariHalaman = JSON.parse(form.closest('[data-akhiran]').getAttribute('data-akhiran'));
    AKHIRAN.bertingkat = dariHalaman.bertingkat || [];
    AKHIRAN.hosting = dariHalaman.hosting || [];
  } catch (e) { /* tanpa daftar: pemilik = dua label terakhir */ }

  // Layanan bersama (Google, pemendek tautan, media sosial): siapa pun bisa membuat tautan di sana, jadi domainnya
  // diberi label "layanan bersama", bukan "pemilik situs". Daftarnya hanya ada di PHP (LAYANAN_BERSAMA), dikirim lewat
  // atribut data-layanan-bersama. Sama dengan label_domain() di PHP.
  var BERSAMA = [];
  try {
    BERSAMA = JSON.parse(form.closest('[data-layanan-bersama]').getAttribute('data-layanan-bersama')) || [];
  } catch (e) { /* tanpa daftar: semua domain diberi label pemilik situs atau akun hosting */ }

  // Sama dengan domain_pemilik() di PHP: akhiran terpanjang yang cocok, lalu satu label di kirinya.
  function domainPemilik(labels) {
    for (var k = Math.min(3, labels.length - 1); k >= 2; k--) {
      var akhiran = labels.slice(-k).join('.').toLowerCase();
      if (AKHIRAN.hosting.indexOf(akhiran) !== -1) return { n: k + 1, hosting: true };
      if (AKHIRAN.bertingkat.indexOf(akhiran) !== -1) return { n: k + 1, hosting: false };
    }
    return { n: Math.min(2, labels.length), hosting: false };
  }

  // Tampilan "defanged" seperti di halaman Cek: titik menjadi [.] dan http menjadi hxxp.
  function defang(text) {
    return text.replace(/^http/i, 'hxxp').replace(/\./g, '[.]');
  }

  // Bentuk defanged: titik sebagai [.], (.), {.}, [dot], atau (dot), "://" sebagai [://] atau [:]//, dan hxxp di awal
  // (juga setelah tanda < atau kutip). Sama dengan refang() dan BENTUK_DEFANG di PHP.
  function refang(s) {
    return s.replace(/\[\.\]|\(\.\)|\{\.\}|\[dot\]|\(dot\)/gi, '.').replace(/\[:\/\/\]/g, '://').replace(/\[:\]/g, ':')
      .replace(/^([<"']*)hxxp/i, '$1http');
  }

  // Pembungkus < dan kutip di awal, lalu tanda baca yang ikut tersalin di akhir alamat (dari akhir kalimat):
  // . , ; : ! " ' > dan ) tanpa pasangan (. Sama dengan buang_tanda_akhir() di PHP.
  function buangTandaAkhir(s) {
    s = s.replace(/^[<"']+/, '');
    while (s && ('.,;:!"\'>'.indexOf(s.slice(-1)) !== -1 || (s.slice(-1) === ')' && s.indexOf('(') === -1))) {
      s = s.slice(0, -1);
    }
    return s;
  }

  // Alamat email polos (nama@domain, tanpa https:// dan tanpa jalur) bukan tautan. Sama dengan pesan_url_mirip_email()
  // di PHP, sehingga beranda dan Cek sama-sama menolaknya. Beranda tidak punya pilihan jenis, jadi petunjuknya
  // mengarah ke halaman Cek.
  var PESAN_EMAIL = 'Ini terlihat seperti alamat email. Untuk mengecek email, buka halaman Cek dan pilih jenis Email. Jika ini tautan, tulis lengkap dengan https://.';
  function miripEmail(raw) {
    var v = refang(raw).trim();
    var m = v.match(/<([^<>]*)>\s*$/); // "Nama" <alamat>: yang diperiksa alamat di dalam <...>
    if (m) v = m[1].trim();
    return /^(mailto:)?[^\s\/\\?#@:<>"']+@[^\s\/\\?#@:<>"']+$/i.test(v.replace(/^["']+|["']+$/g, ''));
  }

  // Nomor telepon (hanya angka, spasi, +, -, dan tanda kurung, 8 sampai 15 angka) juga bukan tautan. Titik tidak
  // termasuk, agar alamat IP tetap dibedah. Sama dengan pesan_url_mirip_nomor() di PHP.
  var PESAN_NOMOR = 'Ini terlihat seperti nomor telepon. Untuk mengecek nomor, buka halaman Cek dan pilih jenis Nomor.';
  function miripNomor(raw) {
    var v = buangTandaAkhir(raw.trim());
    var angka = v.replace(/\D/g, '').length;
    return /^\+?[\d\s()-]+$/.test(v) && angka >= 8 && angka <= 15;
  }

  function parse(raw) {
    var s = buangTandaAkhir(refang(raw.trim()));
    if (!s) return null;
    // Garis miring terbalik (\) sebelum ? atau # dibaca peramban sebagai /, sama dengan garis_miring_url() di PHP.
    // Tanpa ini, https://situs-jahat.example\@kampus.ac.id tampak milik kampus.ac.id.
    var tanya = s.search(/[?#]/);
    s = (tanya === -1 ? s : s.slice(0, tanya)).replace(/\\/g, '/') + (tanya === -1 ? '' : s.slice(tanya));
    var scheme = '';
    var m = s.match(/^([a-z][a-z0-9+.-]*):\/\//i);
    if (m) { scheme = m[0]; s = s.slice(m[0].length); }
    var cut = s.search(/[\/?#]/);
    var host = cut === -1 ? s : s.slice(0, cut);
    var rest = cut === -1 ? '' : s.slice(cut);

    // Bagian sebelum @ adalah nama pengguna, bukan alamat situs. Peramban mengabaikannya saat memilih situs.
    var at = host.lastIndexOf('@');
    var userinfo = at === -1 ? '' : host.slice(0, at + 1);
    host = host.slice(at + 1);
    var pm = host.match(/:\d+$/);
    var port = pm ? pm[0] : '';
    host = host.replace(/:\d+$/, '');

    // Huruf non-Latin (misalnya "а" Kiril yang mirip "a") diubah ke punycode (xn--...) oleh peramban sendiri,
    // sama seperti normalize_indicator() di PHP, sehingga alamat tiruan terlihat berbeda dari aslinya.
    if (/[^\x00-\x7F]/.test(host)) {
      try { host = new URL('http://' + host).hostname; } catch (e) { return null; }
    }

    if (!/^[a-z0-9.-]+$/i.test(host) || host.indexOf('.') === -1) return null;
    var labels = host.split('.');
    if (labels.some(function (l) { return l === ''; })) return null;

    var isIp = /^\d+(\.\d+){3}$/.test(host);
    var milik = isIp ? { n: labels.length, hosting: false } : domainPemilik(labels);
    var n = milik.n;
    var domain = labels.slice(-n).join('.');
    var sub = labels.slice(0, -n).join('.');
    return { scheme: scheme, userinfo: userinfo, sub: sub ? sub + '.' : '', domain: domain, hosting: milik.hosting, port: port, rest: rest, isIp: isIp };
  }

  function segment(text, label, cls) {
    var d = document.createElement('div');
    d.className = 'lp-seg ' + cls;
    var c = document.createElement('code');
    c.textContent = defang(text);
    var l = document.createElement('small');
    l.textContent = label;
    d.appendChild(c);
    d.appendChild(l);
    return d;
  }

  function render(raw) {
    out.textContent = '';
    var p = parse(raw);
    // Satu-satunya teks di bawah alamat: pesan bila masukan berbentuk email, nomor, atau belum berupa alamat. Selain itu cukup bagian-bagian alamatnya.
    verdict.textContent = '';
    if (miripEmail(raw)) {
      verdict.textContent = PESAN_EMAIL;
      return;
    }
    if (miripNomor(raw)) {
      verdict.textContent = PESAN_NOMOR;
      return;
    }
    if (!p) {
      verdict.textContent = 'Tautan belum lengkap. Contoh: https://nama-situs.com/halaman';
      return;
    }
    if (p.scheme) out.appendChild(segment(p.scheme, 'protokol', 'dim'));
    if (p.userinfo) out.appendChild(segment(p.userinfo, 'sebelum @: diabaikan', 'dim'));
    if (p.sub) out.appendChild(segment(p.sub, 'subdomain: bebas dibuat', 'dim'));
    // Sama dengan label_domain() di PHP. Alamat IP tidak punya nama domain, jadi tidak diberi label pemilik situs.
    var labelDomain = p.isIp ? 'alamat IP: tanpa nama domain'
      : BERSAMA.indexOf(p.domain.toLowerCase()) !== -1 ? 'domain: layanan bersama, siapa pun bisa membuat tautan'
      : (p.hosting ? 'domain: akun hosting, bebas didaftar' : 'domain: pemilik situs');
    out.appendChild(segment(p.domain, labelDomain, 'key'));
    if (p.port) out.appendChild(segment(p.port, 'port', 'dim'));
    if (p.rest) out.appendChild(segment(p.rest, 'jalur', 'dim'));
    // Layar sempit: alamat bisa digeser, jadi geser otomatis agar bagian domain langsung terlihat.
    var key = out.querySelector('.lp-seg.key');
    out.scrollLeft = 0;
    if (key && out.scrollWidth > out.clientWidth) {
      out.scrollLeft = Math.max(0, key.offsetLeft - (out.clientWidth - key.offsetWidth) / 2);
    }
  }

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    chips.forEach(function (c) { c.setAttribute('aria-pressed', 'false'); });
    render(input.value);
  });

  chips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      chips.forEach(function (c) { c.setAttribute('aria-pressed', String(c === chip)); });
      input.value = chip.getAttribute('data-url');
      render(input.value);
    });
  });

  render(input.value);
})();
