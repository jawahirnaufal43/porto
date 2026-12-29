<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jawahir Naufal W | Portofolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Flex:opsz,wght@8..144,100..1000&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="pillnav.css">
  <style>
    :root {
      --bg: #050507;
      --bg-card: rgba(12, 12, 16, 0.88);
      --bg-nav: rgba(5, 5, 7, 0.82);
      --text: #ffffff;
      --text-secondary: #e2e8f0;
      --text-muted: #a1a1aa;
      --accent: #ffffff;
      --accent-soft: rgba(255, 255, 255, 0.12);
      --border: rgba(255, 255, 255, 0.18);
      --border-hover: rgba(255, 255, 255, 0.55);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }

    html { scroll-behavior: smooth; }

    body {
      position: relative;
      background-color: var(--bg);
      color: var(--text);
      line-height: 1.6;
      overflow-x: hidden;
    }

    /* ================= VARIABLE PROXIMITY ================= */
    .variable-proximity,
    .variable-proximity span {
      font-family: 'Roboto Flex', sans-serif !important;
    }

    .sr-only {
      position: absolute;
      width: 1px;
      height: 1px;
      padding: 0;
      margin: -1px;
      overflow: hidden;
      clip: rect(0, 0, 0, 0);
      white-space: nowrap;
      border: 0;
    }

    /* ================= FLUX LINES BACKGROUND ================= */
    .flux-lines-container {
      position: fixed;
      inset: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
      overflow: hidden;
      pointer-events: none;
    }

    .flux-lines-canvas {
      position: absolute;
      inset: 0;
      display: block;
      width: 100%;
      height: 100%;
    }

    .bg-overlay {
      position: fixed;
      inset: 0;
      background: rgba(5, 5, 7, 0.42);
      z-index: 0;
      pointer-events: none;
    }

    /* ================= LANYARD 3D (DIAM DI ATAS, BISA DITARIK SAMPAI BAWAH, TIDAK TERPOTONG, DI BELAKANG TEKS) ================= */
    .lanyard-wrapper {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 1;
      pointer-events: none;
    }

    .lanyard {
      position: relative;
      width: 100%;
      height: 100%;
      overflow: visible;
    }

    .lanyard-canvas {
      display: block;
      width: 100%;
      height: 100%;
      pointer-events: auto;
    }

    /* GESER PILLNAV SEDIKIT KE KIRI AGAR TIDAK MEPET LANYARD */
    .pill-nav-wrapper {
      position: relative;
      z-index: 10;
      padding-right: 340px;
    }

    @media (max-width: 1100px) {
      .lanyard-wrapper {
        opacity: 0.9;
      }
      .pill-nav-wrapper {
        padding-right: 220px;
      }
    }

    @media (max-width: 768px) {
      .lanyard-wrapper {
        display: none;
      }
      .pill-nav-wrapper {
        padding-right: 0;
      }
    }

    nav, header, section, footer {
      position: relative;
      z-index: 2;
    }

    /* BIAR KLIK DI AREA KOSONG HALAMAN TETAP BISA MENARIK KARTU LANYARD */
    .hero,
    section.container {
      pointer-events: none;
    }
    .hero .badge,
    .hero h1,
    .hero p,
    .hero .hero-buttons,
    .hero .hero-buttons a,
    .section-title,
    .timeline-item,
    .card,
    .contact-box,
    .contact-box a,
    footer {
      pointer-events: auto;
    }

    /* ================= NAVBAR ================= */
    nav:not(.pill-nav) {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 7%;
      background: var(--bg-nav);
      border-bottom: 1px solid var(--border);
      position: sticky;
      top: 0;
      z-index: 1000;
      backdrop-filter: blur(14px);
    }

    .logo {
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--text);
      text-decoration: none;
      letter-spacing: 0.5px;
    }

    .logo span {
      color: var(--text-muted);
      font-weight: 500;
    }

    .nav-links {
      list-style: none;
      display: flex;
      align-items: center;
      gap: 2rem;
    }

    .nav-links a {
      text-decoration: none;
      color: var(--text-muted);
      font-size: 0.95rem;
      font-weight: 500;
      transition: color 0.2s;
    }

    .nav-links a:hover,
    .nav-links a.active {
      color: var(--text);
    }

    .nav-cta {
      background: var(--accent);
      color: #050507 !important;
      padding: 0.5rem 1.25rem;
      border-radius: 6px;
      font-weight: 600 !important;
      transition: opacity 0.2s !important;
    }

    .nav-cta:hover {
      opacity: 0.88;
    }

    .menu-toggle {
      display: none;
      background: var(--bg-card);
      border: 1px solid var(--border);
      color: var(--text);
      font-size: 1.3rem;
      padding: 0.25rem 0.65rem;
      border-radius: 6px;
      cursor: pointer;
    }

    /* ================= LAYOUT UMUM ================= */
    .container {
      max-width: 1100px;
      margin: 0 auto;
      padding: 4.5rem 1.5rem;
    }

    .section-title {
      text-align: center;
      margin-bottom: 2.8rem;
    }

    .section-title span {
      display: inline-block;
      color: var(--text-secondary);
      background: rgba(12, 12, 16, 0.8);
      border: 1px solid var(--border);
      padding: 0.25rem 0.85rem;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1.4px;
      margin-bottom: 0.6rem;
    }

    .section-title h2 {
      font-size: 2.1rem;
      color: var(--text);
      text-shadow: 0 2px 16px rgba(0, 0, 0, 0.85);
    }

    /* ================= TOMBOL KEMBALI KE ATAS ================= */
    .back-to-top-wrap {
      text-align: center;
      margin-top: 2.5rem;
    }

    .btn-back-top {
      display: inline-block;
      padding: 0.55rem 1.3rem;
      font-size: 0.88rem;
      font-weight: 600;
      color: var(--text);
      background: rgba(12, 12, 16, 0.85);
      border: 1px solid var(--border-hover);
      border-radius: 999px;
      text-decoration: none;
      backdrop-filter: blur(8px);
      transition: all 0.2s;
      pointer-events: auto;
    }

    .btn-back-top:hover {
      background: rgba(255, 255, 255, 0.14);
      transform: translateY(-2px);
    }

    /* ================= HERO (DIGESER KE KIRI AGAR RAPI & TIDAK MEPET FOTO) ================= */
    .hero {
      text-align: left;
      padding: 7.5rem 420px 5rem 1.5rem;
      max-width: 1100px;
      margin: 0 auto;
    }

    .badge {
      display: inline-block;
      padding: 0.35rem 1.1rem;
      background: rgba(12, 12, 16, 0.85);
      color: var(--text);
      border: 1px solid var(--border-hover);
      border-radius: 999px;
      font-size: 0.85rem;
      font-weight: 600;
      margin-bottom: 1.5rem;
      backdrop-filter: blur(8px);
    }

    .hero h1 {
      font-size: clamp(2.2rem, 5vw, 3.6rem);
      line-height: 1.18;
      margin-bottom: 1.2rem;
      color: var(--text);
      text-shadow: 0 4px 24px rgba(0, 0, 0, 0.9);
      cursor: default;
    }

    .hero p {
      color: var(--text-secondary);
      font-size: 1.12rem;
      margin-bottom: 2.4rem;
      max-width: 600px;
      text-shadow: 0 2px 14px rgba(0, 0, 0, 0.95);
      cursor: default;
    }

    .hero-buttons {
      display: flex;
      justify-content: flex-start;
      gap: 1rem;
      flex-wrap: wrap;
    }

    .btn {
      display: inline-block;
      padding: 0.75rem 1.75rem;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.2s;
    }

    .btn-primary {
      background: var(--accent);
      color: #050507;
      border: 1px solid var(--accent);
    }

    .btn-primary:hover {
      background: #e4e4e7;
      transform: translateY(-2px);
    }

    .btn-outline {
      border: 1px solid var(--border-hover);
      color: var(--text);
      background: rgba(12, 12, 16, 0.85);
      backdrop-filter: blur(8px);
    }

    .btn-outline:hover {
      background: rgba(255, 255, 255, 0.14);
      transform: translateY(-2px);
    }

    /* ================= TIMELINE PENGALAMAN ================= */
    .timeline {
      max-width: 780px;
      margin: 0 auto;
      border-left: 2px solid var(--border-hover);
      padding-left: 2rem;
    }

    .timeline-item {
      position: relative;
      margin-bottom: 2rem;
      background: var(--bg-card);
      border: 1px solid var(--border);
      padding: 1.6rem;
      border-radius: 12px;
      backdrop-filter: blur(12px);
      transition: border-color 0.2s;
    }

    .timeline-item:hover {
      border-color: var(--border-hover);
    }

    .timeline-item::before {
      content: '';
      position: absolute;
      left: -2.55rem;
      top: 1.75rem;
      width: 14px;
      height: 14px;
      background: var(--text);
      border-radius: 50%;
      border: 3px solid var(--bg);
    }

    .timeline-period {
      display: inline-block;
      font-size: 0.78rem;
      color: var(--text);
      background: var(--accent-soft);
      border: 1px solid var(--border);
      padding: 0.2rem 0.7rem;
      border-radius: 4px;
      margin-bottom: 0.65rem;
      font-weight: 600;
    }

    .timeline-item h3 {
      font-size: 1.25rem;
      color: var(--text);
    }

    .timeline-item h4 {
      font-size: 0.95rem;
      color: var(--text-muted);
      font-weight: 500;
      margin-bottom: 0.7rem;
    }

    .timeline-item p {
      color: var(--text-secondary);
      font-size: 0.95rem;
    }

    /* ================= PROJECT ================= */
    .projects-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 1.6rem;
    }

    .card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 1.8rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: transform 0.2s, border-color 0.2s;
      backdrop-filter: blur(12px);
    }

    .card:hover {
      transform: translateY(-4px);
      border-color: var(--border-hover);
    }

    .card h3 {
      font-size: 1.25rem;
      color: var(--text);
      margin-bottom: 0.6rem;
    }

    .card p {
      color: var(--text-secondary);
      font-size: 0.95rem;
      margin-bottom: 1.2rem;
    }

    .tags {
      display: flex;
      flex-wrap: wrap;
      gap: 0.45rem;
      margin-bottom: 1.4rem;
    }

    .tag {
      background: var(--accent-soft);
      color: var(--text);
      border: 1px solid var(--border);
      font-size: 0.8rem;
      padding: 0.2rem 0.65rem;
      border-radius: 5px;
      font-weight: 500;
    }

    .card-link {
      color: var(--text);
      text-decoration: none;
      font-weight: 600;
      font-size: 0.95rem;
      display: inline-block;
      border-bottom: 1px solid var(--border-hover);
      padding-bottom: 2px;
      width: fit-content;
      transition: opacity 0.2s;
    }

    .card-link:hover {
      opacity: 0.75;
    }

    /* ================= KONTAK ================= */
    .contact-box {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 3.5rem 2rem;
      text-align: center;
      max-width: 720px;
      margin: 0 auto;
      backdrop-filter: blur(12px);
    }

    .contact-box .hero-buttons {
      justify-content: center;
    }

    .contact-box h2 {
      font-size: 2rem;
      color: var(--text);
    }

    .contact-box p {
      color: var(--text-secondary);
      margin: 0.8rem auto 2rem;
      max-width: 500px;
    }

    footer {
      text-align: center;
      padding: 2rem;
      border-top: 1px solid var(--border);
      color: var(--text-muted);
      font-size: 0.9rem;
      background: rgba(5, 5, 7, 0.85);
      backdrop-filter: blur(10px);
    }

    @media (max-width: 1100px) {
      .hero {
        padding: 7.5rem 310px 5rem 1.5rem;
      }
    }

    @media (max-width: 768px) {
      .menu-toggle { display: block; }
      .nav-links {
        display: none;
        flex-direction: column;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: rgba(12, 12, 16, 0.96);
        border-bottom: 1px solid var(--border);
        padding: 1.5rem;
        gap: 1.2rem;
      }
      .nav-links.active { display: flex; }
      .hero {
        text-align: center;
        padding: 6.5rem 1.5rem 4rem;
      }
      .hero p {
        margin-left: auto;
        margin-right: auto;
      }
      .hero-buttons {
        justify-content: center;
      }
      .timeline { padding-left: 1.5rem; }
      .timeline-item::before { left: -2.05rem; }
    }
  </style>
</head>
<body id="top">

  <!-- BACKGROUND FLUX LINES -->
  <div id="flux-bg" class="flux-lines-container"></div>
  <div class="bg-overlay"></div>

  <!-- LANYARD 3D (DIAM DI ATAS, BISA DITARIK SAMPAI BAWAH, DI BELAKANG TULISAN) -->
  <div class="lanyard-wrapper">
    <div id="lanyard-root" class="lanyard"></div>
  </div>

  <!-- NAVBAR PILLNAV -->
  <div class="pill-nav-wrapper" id="pill-nav-root"></div>

  <!-- HERO (HANYA KALIMAT INI YANG PAKAI VARIABLE PROXIMITY) -->
  <header class="hero" id="hero-proximity">
    <div class="badge">Sistem Informasi</div>
    <h1><span id="vp-heading">Halo, saya Jawahir Naufal W</span></h1>
    <p><span id="vp-bio">Mahasiswa / pelajar yang menekuni bidang Sistem Informasi dengan minat pada pengembangan web dan manajemen basis data, sembari aktif mengabdi sebagai imam dan pengajar qori.</span></p>
  </header>

  <!-- PENGALAMAN -->
  <section id="pengalaman" class="container">
    <div class="section-title">
      <span>Perjalanan</span>
      <h2>Pengalaman &amp; Aktivitas</h2>
    </div>
    <div class="timeline">
      <div class="timeline-item">
        <span class="timeline-period">2024 - Sekarang</span>
        <h3>Web Developer</h3>
        <h4>IKOPIN University</h4>
        <p>Merancang dan membangun website admisi/penerimaan mahasiswa baru untuk IKOPIN University agar proses pendaftaran lebih mudah dan terstruktur.</p>
      </div>
      <div class="timeline-item">
        <span class="timeline-period">2024 - Sekarang</span>
        <h3>Admin Server</h3>
        <h4>IKOPIN University</h4>
        <p>Mengelola dan memantau kebutuhan teknis server guna menjaga ketersediaan serta kelancaran akses sistem web dan database.</p>
      </div>
      <div class="timeline-item">
        <span class="timeline-period">2024</span>
        <h3>Web Developer</h3>
        <h4>Project Penjualan Motor Custom</h4>
        <p>Membangun website penjualan dan katalog motor custom untuk menampilkan produk secara rapi dan memudahkan calon pembeli.</p>
      </div>
      <div class="timeline-item">
        <span class="timeline-period">2024</span>
        <h3>Web Developer</h3>
        <h4>Sistem Informasi Sekolah</h4>
        <p>Mengembangkan website pembayaran sekolah online yang terintegrasi langsung dengan fitur pendaftaran siswa baru secara digital.</p>
      </div>
      <div class="timeline-item">
        <span class="timeline-period">2024</span>
        <h3>Web Developer</h3>
        <h4>Pesantren Al-Falah 2 Nagreg, Bandung</h4>
        <p>Membuat sistem pendaftaran santri baru secara online untuk memudahkan pendataan calon santri dan administrasi pesantren.</p>
      </div>
      <div class="timeline-item">
        <span class="timeline-period">2024</span>
        <h3>Kolaborator Web Game Developer</h3>
        <h4>Pesantren Al-Falah 2 Nagreg, Bandung</h4>
        <p>Berkolaborasi membangun game edukasi berbasis web tentang ilmu tajwid sebagai media belajar interaktif bagi santri.</p>
      </div>
    </div>
    <div class="back-to-top-wrap">
      <a href="#top" class="btn-back-top">&uarr; Kembali ke Atas</a>
    </div>
  </section>

  <!-- PROJECT -->
  <section id="project" class="container">
    <div class="section-title">
      <span>Karya</span>
      <h2>Project Pilihan</h2>
    </div>
    <div class="projects-grid">
      <div class="card">
        <div>
          <h3>Landing Page Produk</h3>
          <p>Desain halaman depan responsif dengan tampilan modern untuk HP dan desktop.</p>
          <div class="tags">
            <span class="tag">HTML</span>
            <span class="tag">CSS</span>
            <span class="tag">JS</span>
          </div>
        </div>
        <a href="https://github.com/username/landing-page" target="_blank" class="card-link">
          Lihat Project &rarr;
        </a>
      </div>
      <div class="card">
        <div>
          <h3>Aplikasi Catatan</h3>
          <p>Belajar menghubungkan PHP dan MySQL.</p>
          <div class="tags">
            <span class="tag">PHP</span>
            <span class="tag">MySQL</span>
          </div>
        </div>
        <a href="https://github.com/username/aplikasi-catatan" target="_blank" class="card-link">
          Lihat Project &rarr;
        </a>
      </div>
      <div class="card">
        <div>
          <h3>Website Pertama</h3>
          <p>Belajar HTML dan CSS dasar.</p>
          <div class="tags">
            <span class="tag">HTML</span>
            <span class="tag">CSS</span>
          </div>
        </div>
        <a href="https://github.com/username/website-pertama" target="_blank" class="card-link">
          Lihat Project &rarr;
        </a>
      </div>
    </div>
    <div class="back-to-top-wrap">
      <a href="#top" class="btn-back-top">&uarr; Kembali ke Atas</a>
    </div>
  </section>

  <!-- KONTAK -->
  <section id="kontak" class="container">
    <div class="contact-box">
      <h2>Mari Terhubung</h2>
      <p>Terbuka untuk diskusi seputar Sistem Informasi, belajar bareng, maupun kegiatan dakwah &amp; mengajar.</p>
      <div class="hero-buttons">
        <a href="https://instagram.com/jwaheeir__" target="_blank" class="btn btn-primary">
          Instagram @jwaheeir__
        </a>
        <a href="mailto:email.jawahir@example.com" class="btn btn-outline">Kirim Email</a>
      </div>
    </div>
    <div class="back-to-top-wrap">
      <a href="#top" class="btn-back-top">&uarr; Kembali ke Atas</a>
    </div>
  </section>

  <footer>
    <p>&copy; 2026 Jawahir Naufal W. Dibangun dengan PHP &amp; MySQL.</p>
  </footer>

  <!-- JALANKAN PILLNAV -->
  <script src="pillnav.js"></script>
  <script>
    initPillNav(document.getElementById('pill-nav-root'), {
      logoText: 'JN',
      logoHref: 'index.php',
      activeHref: 'index.php',
      items: [
        { label: 'Beranda', href: 'index.php' },
        { label: 'Profil', href: 'profil.php' },
        { label: 'Galeri', href: 'galeri.php' },
        { label: 'Pengalaman', href: 'index.php#pengalaman' },
        { label: 'Project', href: 'index.php#project' },
        { label: 'Kontak', href: 'index.php#kontak' }
      ]
    });
  </script>

  <!-- JALANKAN FLUX LINES -->
  <script src="fluxlines.js"></script>
  <script>
    initFluxLines(document.getElementById('flux-bg'), {
      colors: ["#ffffff", "#ffffff", "#ffffff"],
      glow: 2,
      rimWidth: 0.2,
      lineWidth: 1,
      flowDirection: "down",
      mouseInteraction: true,
      clickSwirl: true,
      speed: 0.5,
      scale: 1.6,
      turbulence: 1,
      fluidity: 0.1,
      sharpness: 2.5,
      shimmer: 1.5,
      mouseStrength: 1,
      mouseRadius: 0.35,
      intro: true,
      lightMode: false
    });
  </script>

  <!-- JALANKAN VARIABLE PROXIMITY LANGSUNG (TANPA FILE EKSTERNAL) -->
  <script>
    (function () {
      function applyVariableProximity(el, opts) {
        if (!el) return;
        const radius = opts.radius || 110;
        const fromW = opts.fromW || 300;
        const toW = opts.toW || 1000;
        const fromOpsz = opts.fromOpsz || 9;
        const toOpsz = opts.toOpsz || 40;
        const smoothing = opts.smoothing || 0.2;
        const scaleAmt = (opts.scale || 1) - 1;

        const text = el.textContent.trim().replace(/\s+/g, ' ');
        el.innerHTML = '';
        el.classList.add('variable-proximity');

        const letters = [];
        const words = text.split(' ');
        words.forEach((word, wi) => {
          const wSpan = document.createElement('span');
          wSpan.style.display = 'inline-block';
          wSpan.style.whiteSpace = 'nowrap';
          for (const ch of word) {
            const cSpan = document.createElement('span');
            cSpan.textContent = ch;
            cSpan.style.display = 'inline-block';
            cSpan.style.fontVariationSettings = `'wght' ${fromW}, 'opsz' ${fromOpsz}`;
            cSpan.style.fontWeight = fromW;
            cSpan.style.transformOrigin = '50% 80%';
            wSpan.appendChild(cSpan);
            letters.push(cSpan);
          }
          if (wi < words.length - 1) {
            const sp = document.createElement('span');
            sp.innerHTML = '&nbsp;';
            sp.style.display = 'inline-block';
            wSpan.appendChild(sp);
          }
          el.appendChild(wSpan);
        });

        const levels = new Array(letters.length).fill(0);
        const targets = new Array(letters.length).fill(0);
        let pointer = { x: -9999, y: -9999, active: false };
        let raf = 0;
        let lastTime = 0;

        function measure() {
          targets.fill(0);
          if (!pointer.active) return;
          for (let i = 0; i < letters.length; i++) {
            const r = letters[i].getBoundingClientRect();
            const d = Math.hypot(pointer.x - (r.left + r.width / 2), pointer.y - (r.top + r.height / 2));
            if (d < radius) {
              targets[i] = 1 - d / radius;
            }
          }
        }

        function tick(now) {
          raf = 0;
          const dt = lastTime ? Math.min(now - lastTime, 64) : 16;
          lastTime = now;
          measure();

          const ease = smoothing > 0 ? 1 - Math.exp(-dt / (smoothing * 400)) : 1;
          let moving = false;

          for (let i = 0; i < letters.length; i++) {
            const t = targets[i];
            let next = levels[i] + (t - levels[i]) * ease;
            if (Math.abs(t - next) < 0.003) next = t;
            else moving = true;
            levels[i] = next;

            const w = Math.round(fromW + (toW - fromW) * next);
            const o = (fromOpsz + (toOpsz - fromOpsz) * next).toFixed(1);
            letters[i].style.fontVariationSettings = `'wght' ${w}, 'opsz' ${o}`;
            letters[i].style.fontWeight = w;
            if (scaleAmt !== 0) {
              letters[i].style.transform = next > 0 ? `scale(${(1 + scaleAmt * next).toFixed(3)})` : '';
            }
          }

          if (moving) raf = requestAnimationFrame(tick);
          else lastTime = 0;
        }

        function wake() {
          if (!raf) raf = requestAnimationFrame(tick);
        }

        window.addEventListener('mousemove', e => {
          pointer.x = e.clientX;
          pointer.y = e.clientY;
          pointer.active = true;
          wake();
        }, { passive: true });

        window.addEventListener('touchmove', e => {
          if (e.touches[0]) {
            pointer.x = e.touches[0].clientX;
            pointer.y = e.touches[0].clientY;
            pointer.active = true;
            wake();
          }
        }, { passive: true });

        document.addEventListener('mouseleave', () => {
          pointer.active = false;
          wake();
        });
      }

      applyVariableProximity(document.getElementById('vp-heading'), {
        fromW: 400,
        toW: 1000,
        fromOpsz: 9,
        toOpsz: 40,
        radius: 110,
        smoothing: 0.2,
        scale: 1
      });

      applyVariableProximity(document.getElementById('vp-bio'), {
        fromW: 300,
        toW: 900,
        fromOpsz: 9,
        toOpsz: 40,
        radius: 110,
        smoothing: 0.2,
        scale: 1
      });
    })();
  </script>

  <!-- JALANKAN LANYARD 3D (KONVERSI DARI REACT + THREE.JS) -->
  <script type="module">
    import * as THREE from 'https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.js';

    const CARD_SIZES = { portrait: [1.6, 2.25], landscape: [2.25, 1.6] };
    const ANCHORS = { left: 0.27, center: 0.5, right: 0.83 };
    const THICKNESS = 0.018;
    const BEVEL = 0.007;
    const JOINTS = 4;
    const NODE_WEIGHT = 1 / 0.05;
    const MAX_STEP = 1 / 960;
    const ITERATIONS = 2;
    const SAMPLES = 72;
    const FOV = 24;
    const STRAP_WIDTH = 0.36;
    const RING_RADIUS = 0.095;
    const RING_TUBE = 0.0135;
    const EYELET_RADIUS = 0.036;
    const CLAMP_BODY = 0.15;
    const FACE_WIDTH = 1024;
    const FINISHES = {
      glossy: { roughness: 0.42, metalness: 0, clearcoat: 1, clearcoatRoughness: 0.06, foil: 0, anisotropy: 0 },
      matte: { roughness: 0.85, metalness: 0, clearcoat: 0, clearcoatRoughness: 0.6, foil: 0, anisotropy: 0 },
      holographic: { roughness: 0.3, metalness: 0, clearcoat: 1, clearcoatRoughness: 0.04, foil: 1, anisotropy: 0 },
      metallic: { roughness: 0.36, metalness: 0.75, clearcoat: 0.5, clearcoatRoughness: 0.18, foil: 0, anisotropy: 0.7 }
    };
    const BAND_COLUMNS = [0, 0.07, 0.93, 1];
    const BAND_BEND = [-0.95, -0.28, 0.28, 0.95];
    const FLIP_SPIN = 9;
    const METALS = {
      silver: { color: '#d9dce2', roughness: 0.16 },
      gold: { color: '#e4b965', roughness: 0.2 },
      graphite: { color: '#4d4f55', roughness: 0.28 }
    };

    const clamp = (value, min, max) => Math.min(max, Math.max(min, value));
    const mix = (a, b, t) => a + (b - a) * t;
    const parseColor = (value, fallback) => {
      try {
        const ctx = document.createElement('canvas').getContext('2d');
        if (!ctx) return fallback;
        ctx.fillStyle = '#000000';
        ctx.fillStyle = value;
        const resolved = ctx.fillStyle;
        if (resolved.startsWith('#')) {
          const n = parseInt(resolved.slice(1), 16);
          return [((n >> 16) & 255) / 255, ((n >> 8) & 255) / 255, (n & 255) / 255];
        }
        const parts = resolved.match(/[\d.]+/g);
        if (!parts || parts.length < 3) return fallback;
        return [Number(parts[0]) / 255, Number(parts[1]) / 255, Number(parts[2]) / 255];
      } catch {
        return fallback;
      }
    };
    const luminance = rgb => 0.2126 * rgb[0] + 0.7152 * rgb[1] + 0.0722 * rgb[2];
    const toCss = (rgb, alpha = 1) =>
      `rgba(${Math.round(rgb[0] * 255)}, ${Math.round(rgb[1] * 255)}, ${Math.round(rgb[2] * 255)}, ${alpha})`;
    const seeded = start => {
      let state = start >>> 0;
      return () => {
        state = (state + 0x6d2b79f5) >>> 0;
        let t = state;
        t = Math.imul(t ^ (t >>> 15), t | 1);
        t ^= t + Math.imul(t ^ (t >>> 7), t | 61);
        return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
      };
    };
    const traceRoundedRect = (path, x, y, width, height, radius) => {
      const r = Math.max(0, Math.min(radius, width / 2, height / 2));
      const k = r * 0.4477;
      path.moveTo(x + r, y);
      path.lineTo(x + width - r, y);
      path.bezierCurveTo(x + width - k, y, x + width, y + k, x + width, y + r);
      path.lineTo(x + width, y + height - r);
      path.bezierCurveTo(x + width, y + height - k, x + width - k, y + height, x + width - r, y + height);
      path.lineTo(x + r, y + height);
      path.bezierCurveTo(x + k, y + height, x, y + height - k, x, y + height - r);
      path.lineTo(x, y + r);
      path.bezierCurveTo(x, y + k, x + k, y, x + r, y);
    };
    const loadImage = (cache, url) => {
      if (!url) return Promise.resolve(null);
      const cached = cache.get(url);
      if (cached) return cached;
      const promise = new Promise(resolve => {
        const image = new Image();
        image.crossOrigin = 'anonymous';
        image.decoding = 'async';
        image.onload = () => resolve(image);
        image.onerror = () => resolve(null);
        image.src = url;
      });
      cache.set(url, promise);
      return promise;
    };
    const cardLayout = (orientation, cornerRadius) => {
      const [width, height] = CARD_SIZES[orientation] || CARD_SIZES.portrait;
      const radius = mix(0.03, Math.min(width, height) * 0.2, clamp(cornerRadius, 0, 1));
      const slot = { width: 0.34, height: 0.07, y: height / 2 - 0.13 };
      const ringY = height / 2 - 0.055;
      return { width, height, radius, slot, ringY, hangY: ringY + RING_RADIUS };
    };
    const buildCardGeometry = layout => {
      const { width, height, radius, slot } = layout;
      const outline = new THREE.Shape();
      traceRoundedRect(outline, -width / 2 + BEVEL, -height / 2 + BEVEL, width - BEVEL * 2, height - BEVEL * 2, Math.max(radius - BEVEL, 0.005));
      const hole = new THREE.Path();
      traceRoundedRect(hole, -slot.width / 2 - BEVEL, slot.y - slot.height / 2 - BEVEL, slot.width + BEVEL * 2, slot.height + BEVEL * 2, slot.height / 2 + BEVEL);
      outline.holes.push(hole);
      const body = new THREE.ExtrudeGeometry(outline, { depth: THICKNESS, bevelEnabled: true, bevelThickness: BEVEL, bevelSize: BEVEL, bevelSegments: 5, curveSegments: 24 });
      body.translate(0, 0, -THICKNESS / 2);
      const face = new THREE.ShapeGeometry(outline, 24);
      const position = face.getAttribute('position');
      const uv = face.getAttribute('uv');
      for (let i = 0; i < position.count; i++) {
        uv.setXY(i, (position.getX(i) + width / 2) / width, (position.getY(i) + height / 2) / height);
      }
      uv.needsUpdate = true;
      return { body, face };
    };
    const buildClampGeometry = width => {
      const shape = new THREE.Shape();
      const w = width * 1.16;
      traceRoundedRect(shape, -w / 2 + 0.014, -CLAMP_BODY / 2 + 0.014, w - 0.028, CLAMP_BODY - 0.028, 0.024);
      const geometry = new THREE.ExtrudeGeometry(shape, { depth: 0.02, bevelEnabled: true, bevelThickness: 0.014, bevelSize: 0.014, bevelSegments: 6, curveSegments: 10 });
      geometry.translate(0, 0, -0.01);
      return geometry;
    };
    const buildBandGeometry = count => {
      const columns = BAND_COLUMNS.length;
      const geometry = new THREE.BufferGeometry();
      geometry.setAttribute('position', new THREE.BufferAttribute(new Float32Array(count * columns * 3), 3));
      geometry.setAttribute('normal', new THREE.BufferAttribute(new Float32Array(count * columns * 3), 3));
      geometry.setAttribute('uv', new THREE.BufferAttribute(new Float32Array(count * columns * 2), 2));
      const index = [];
      for (let i = 0; i < count - 1; i++) {
        for (let c = 0; c < columns - 1; c++) {
          const a = i * columns + c;
          index.push(a, a + columns, a + 1, a + 1, a + columns, a + columns + 1);
        }
      }
      geometry.setIndex(index);
      return geometry;
    };
    const buildEnvironment = renderer => {
      const scene = new THREE.Scene();
      scene.background = new THREE.Color(0.035, 0.035, 0.04);
      const geometry = new THREE.PlaneGeometry(1, 1);
      const materials = [];
      const panel = (intensity, position, scale, rotation = 0) => {
        const material = new THREE.MeshBasicMaterial({ color: new THREE.Color(intensity, intensity, intensity), side: THREE.DoubleSide });
        materials.push(material);
        const mesh = new THREE.Mesh(geometry, material);
        mesh.position.set(...position);
        mesh.scale.set(scale[0], scale[1], 1);
        mesh.lookAt(0, 0, 0);
        mesh.rotateZ(rotation);
        scene.add(mesh);
      };
      panel(2.6, [0, 4.5, 8], [9, 4]);
      panel(6, [-5.5, 0.5, 7], [0.9, 14]);
      panel(4, [5, -0.5, 8], [0.6, 14]);
      panel(3.5, [0, -1, 9], [24, 0.35], Math.PI / 3);
      panel(2.5, [1, 2.5, 9], [24, 0.2], Math.PI / 3);
      panel(1.4, [0, 6, -6], [12, 4]);
      panel(0.5, [0, -7, 1], [16, 6]);
      panel(0.9, [8, 0, -2], [4, 10]);
      const pmrem = new THREE.PMREMGenerator(renderer);
      const target = pmrem.fromScene(scene, 0.035);
      pmrem.dispose();
      geometry.dispose();
      materials.forEach(m => m.dispose());
      return target;
    };
    const makeCanvasTexture = (canvas, anisotropy) => {
      const texture = new THREE.CanvasTexture(canvas);
      texture.colorSpace = THREE.SRGBColorSpace;
      texture.anisotropy = anisotropy;
      return texture;
    };
    const buildGrainTexture = () => {
      const size = 128;
      const canvas = document.createElement('canvas');
      canvas.width = size; canvas.height = size;
      const ctx = canvas.getContext('2d');
      if (!ctx) return new THREE.CanvasTexture(canvas);
      const random = seeded(7);
      const field = Float32Array.from({ length: size * size }, () => random());
      const height = (x, y) => {
        let sum = 0;
        for (let j = -1; j <= 1; j++) for (let i = -1; i <= 1; i++) sum += field[((y + j + size) % size) * size + ((x + i + size) % size)];
        return (sum / 9) * 1.6;
      };
      const image = ctx.createImageData(size, size);
      for (let y = 0; y < size; y++) {
        for (let x = 0; x < size; x++) {
          const nx = height((x - 1 + size) % size, y) - height((x + 1) % size, y);
          const ny = height(x, (y - 1 + size) % size) - height(x, (y + 1) % size);
          const length = Math.hypot(nx, ny, 1);
          const i = (y * size + x) * 4;
          image.data[i] = ((nx / length) * 0.5 + 0.5) * 255;
          image.data[i + 1] = ((ny / length) * 0.5 + 0.5) * 255;
          image.data[i + 2] = ((1 / length) * 0.5 + 0.5) * 255;
          image.data[i + 3] = 255;
        }
      }
      ctx.putImageData(image, 0, 0);
      const texture = new THREE.CanvasTexture(canvas);
      texture.wrapS = THREE.RepeatWrapping; texture.wrapT = THREE.RepeatWrapping;
      texture.repeat.set(5, 7);
      return texture;
    };
    const buildWeaveTexture = () => {
      const size = 128; const threads = 8;
      const random = seeded(19);
      const fiber = Float32Array.from({ length: size * size }, () => random());
      const profile = f => Math.sqrt(Math.max(0, 1 - 4 * f * f));
      const height = (x, y) => {
        const px = ((x % size) + size) % size; const py = ((y % size) + size) % size;
        const u = (px / size) * threads; const v = (py / size) * threads;
        const cu = Math.floor(u); const cv = Math.floor(v);
        const fu = u - cu - 0.5; const fv = v - cv - 0.5;
        const lift = (cu + cv) % 2 === 0;
        const warp = profile(fu) * (0.55 + 0.45 * Math.cos(fv * Math.PI * (lift ? 1 : 0.6)));
        const weft = profile(fv) * (0.55 + 0.45 * Math.cos(fu * Math.PI * (lift ? 0.6 : 1)));
        return (lift ? Math.max(warp, weft * 0.7) : Math.max(weft, warp * 0.7)) + fiber[py * size + px] * 0.08;
      };
      const data = new Uint8Array(size * size * 4);
      for (let y = 0; y < size; y++) {
        for (let x = 0; x < size; x++) {
          const nx = (height(x - 1, y) - height(x + 1, y)) * 1.6;
          const ny = (height(x, y - 1) - height(x, y + 1)) * 1.6;
          const length = Math.hypot(nx, ny, 1);
          const i = (y * size + x) * 4;
          data[i] = ((nx / length) * 0.5 + 0.5) * 255;
          data[i + 1] = ((ny / length) * 0.5 + 0.5) * 255;
          data[i + 2] = ((1 / length) * 0.5 + 0.5) * 255;
          data[i + 3] = 255;
        }
      }
      const texture = new THREE.DataTexture(data, size, size);
      texture.wrapS = THREE.RepeatWrapping; texture.wrapT = THREE.RepeatWrapping;
      texture.magFilter = THREE.LinearFilter; texture.minFilter = THREE.LinearMipmapLinearFilter;
      texture.generateMipmaps = true; texture.needsUpdate = true;
      return texture;
    };
    const drawFitted = (ctx, image, width, height, fit) => {
      const scale = (fit === 'contain' ? Math.min : Math.max)(width / image.width, height / image.height);
      const w = image.width * scale; const h = image.height * scale;
      ctx.drawImage(image, (width - w) / 2, (height - h) / 2, w, h);
    };
    const paintFace = (canvas, image, color, fit) => {
      const ctx = canvas.getContext('2d');
      if (!ctx) return;
      ctx.fillStyle = toCss(color);
      ctx.fillRect(0, 0, canvas.width, canvas.height);
      if (image) drawFitted(ctx, image, canvas.width, canvas.height, fit);
    };
    const paintStrap = (canvas, image, color) => {
      const across = 192;
      const along = image ? Math.max(64, Math.round((image.width / image.height) * across)) : across * 2;
      canvas.width = across; canvas.height = along;
      const ctx = canvas.getContext('2d');
      if (!ctx) return along / across;
      ctx.fillStyle = toCss(color);
      ctx.fillRect(0, 0, across, along);
      const ink = luminance(color) > 0.5 ? [0, 0, 0] : [1, 1, 1];
      ctx.fillStyle = toCss(ink, 0.05);
      for (let y = 0; y < along; y += 4) ctx.fillRect(0, y, across, 1);
      ctx.fillStyle = toCss(ink, 0.2);
      for (let y = 0; y < along; y += 14) {
        ctx.fillRect(across * 0.075, y, 2, 8);
        ctx.fillRect(across * 0.925 - 2, y, 2, 8);
      }
      return along / across;
    };

    const createSimulation = () => {
      const vectors = () => Array.from({ length: JOINTS + 1 }, () => new THREE.Vector3());
      return {
        nodes: vectors(), previous: vectors(), velocities: vectors(),
        lengths: new Float64Array(JOINTS), impulses: new Float64Array(JOINTS),
        rest: 1, anchor: new THREE.Vector3(),
        body: { position: new THREE.Vector3(), previous: new THREE.Vector3(), velocity: new THREE.Vector3(), quaternion: new THREE.Quaternion(), previousQuaternion: new THREE.Quaternion(), angular: new THREE.Vector3(), mass: 1, inverseInertia: new THREE.Vector3(1, 1, 1), hang: new THREE.Vector3() },
        grab: null, turn: 0, twist: 0, twistRaw: 0, calm: 0
      };
    };
    const scratch = { a: new THREE.Vector3(), b: new THREE.Vector3(), c: new THREE.Vector3(), d: new THREE.Vector3(), e: new THREE.Vector3(), f: new THREE.Vector3(), g: new THREE.Vector3(), pin: new THREE.Vector3(), q: new THREE.Quaternion(), r: new THREE.Quaternion() };
    const applyInverseInertia = (body, vector, out) => {
      scratch.r.copy(body.quaternion).invert();
      out.copy(vector).applyQuaternion(scratch.r);
      out.set(out.x * body.inverseInertia.x, out.y * body.inverseInertia.y, out.z * body.inverseInertia.z);
      return out.applyQuaternion(body.quaternion);
    };
    const rotateBody = (q, w) => {
      const { x: qx, y: qy, z: qz, w: qw } = q;
      q.x += 0.5 * (w.x * qw + w.y * qz - w.z * qy);
      q.y += 0.5 * (w.y * qw + w.z * qx - w.x * qz);
      q.z += 0.5 * (w.z * qw + w.x * qy - w.y * qx);
      q.w += 0.5 * (-w.x * qx - w.y * qy - w.z * qz);
      q.normalize();
    };
    const bodyWeight = (body, r, normal) => {
      const rn = scratch.c.crossVectors(r, normal);
      return 1 / body.mass + rn.dot(applyInverseInertia(body, rn, scratch.d));
    };
    const pushBody = (body, r, impulse) => {
      body.position.addScaledVector(impulse, 1 / body.mass);
      rotateBody(body.quaternion, applyInverseInertia(body, scratch.e.crossVectors(r, impulse), scratch.f));
    };
    const solveSegment = (sim, i, h, physics) => {
      const { nodes, body } = sim;
      const a = nodes[i]; const wa = i === 0 ? 0 : NODE_WEIGHT; const last = i === JOINTS - 1;
      const r = scratch.g; let b = nodes[i + 1];
      if (last) { r.copy(body.hang).applyQuaternion(body.quaternion); b = scratch.b.copy(body.position).add(r); }
      const delta = scratch.a.subVectors(b, a); const length = delta.length(); const stretch = length - sim.rest;
      if (stretch <= 0 || length < 1e-9) return;
      const normal = delta.divideScalar(length); const wb = last ? bodyWeight(body, r, normal) : NODE_WEIGHT;
      const rate = (length - sim.lengths[i]) / h;
      const tension = physics.hold * Math.tanh((physics.stiffness * stretch) / physics.hold) + physics.spring * stretch + physics.bandDamping * Math.max(0, rate);
      const room = tension * h * h - sim.impulses[i];
      if (room <= 0) return;
      const lambda = Math.min(stretch / (wa + wb), room);
      sim.impulses[i] += lambda;
      if (wa) a.addScaledVector(normal, lambda * wa);
      if (last) pushBody(body, r, normal.multiplyScalar(-lambda));
      else b.addScaledVector(normal, -lambda * wb);
    };
    const solvePin = (body, grab, target) => {
      const r = scratch.g.copy(grab.local).applyQuaternion(body.quaternion);
      const delta = scratch.a.copy(target).sub(body.position).sub(r);
      const distance = delta.length();
      if (distance < 1e-9) return;
      const normal = delta.divideScalar(distance);
      pushBody(body, r, normal.multiplyScalar(distance / bodyWeight(body, r, normal)));
    };
    const placeHanging = (sim, layout, intro) => {
      const { nodes, previous, velocities, body, anchor } = sim;
      nodes[0].copy(anchor);
      for (let i = 1; i <= JOINTS; i++) {
        nodes[i].copy(nodes[i - 1]);
        if (intro) nodes[i].x += sim.rest; else nodes[i].y -= sim.rest;
      }
      body.quaternion.identity();
      if (intro) body.quaternion.setFromAxisAngle(new THREE.Vector3(0, 0, 1), Math.PI / 2);
      body.hang.set(0, layout.hangY, 0);
      body.position.copy(nodes[JOINTS]).sub(scratch.a.copy(body.hang).applyQuaternion(body.quaternion));
      body.previous.copy(body.position); body.previousQuaternion.copy(body.quaternion);
      body.velocity.set(0, 0, 0); body.angular.set(0, 0, 0);
      for (let i = 0; i <= JOINTS; i++) { previous[i].copy(nodes[i]); velocities[i].set(0, 0, 0); }
      sim.lengths.fill(sim.rest); sim.turn = 0; sim.twist = 0; sim.twistRaw = 0; sim.calm = 0;
    };
    const configureSimulation = (sim, layout, length) => {
      sim.rest = length / JOINTS;
      const { width, height } = layout; const body = sim.body; const t = THICKNESS + BEVEL * 2;
      body.mass = 1;
      body.inverseInertia.set(12 / (height * height + t * t), 12 / (width * width + t * t), 12 / (width * width + height * height));
      body.hang.set(0, layout.hangY, 0);
    };
    const stepSimulation = (sim, dt, physics, time) => {
      const steps = Math.max(1, Math.ceil(dt / MAX_STEP - 1e-6));
      const h = dt / steps;
      const { nodes, previous, velocities, body } = sim;
      const windX = physics.breeze * (Math.sin(time * 0.53) * 0.7 + Math.sin(time * 1.31 + 1.7) * 0.3) * 3;
      const windZ = physics.breeze * Math.sin(time * 0.37 + 0.6) * 2;
      const grab = sim.grab; const pin = scratch.pin;
      const nodeDrag = Math.exp(-physics.nodeDrag * h);
      const linearDrag = Math.exp(-physics.linearDrag * h);
      const angularDrag = Math.exp(-physics.angularDrag * h);
      for (let s = 0; s < steps; s++) {
        for (let i = 1; i < JOINTS; i++) {
          const v = velocities[i]; v.y -= physics.gravity * h; v.x += windX * h; v.z += windZ * h;
          previous[i].copy(nodes[i]); nodes[i].addScaledVector(v, h);
        }
        body.previous.copy(body.position); body.previousQuaternion.copy(body.quaternion);
        const q = body.quaternion;
        if (grab) {
          const turn = scratch.q.copy(grab.rotation).multiply(scratch.r.copy(q).invert());
          if (turn.w < 0) turn.set(-turn.x, -turn.y, -turn.z, -turn.w);
          const torque = scratch.a.set(turn.x, turn.y, turn.z).multiplyScalar(2 * physics.grip);
          torque.addScaledVector(body.angular, -physics.gripDamping);
          body.angular.addScaledVector(applyInverseInertia(body, torque, scratch.b), h);
        }
        const up = scratch.a.set(0, 1, 0).applyQuaternion(q);
        const front = scratch.b.set(-up.x * up.z, -up.y * up.z, 1 - up.z * up.z);
        if (front.lengthSq() > 1e-3) {
          const facing = scratch.d.set(0, 0, 1).applyQuaternion(q);
          const raw = Math.atan2(scratch.e.crossVectors(front, facing).dot(up), front.dot(facing));
          let turned = raw - sim.twistRaw;
          if (turned > Math.PI) turned -= Math.PI * 2; else if (turned < -Math.PI) turned += Math.PI * 2;
          sim.twist += turned; sim.twistRaw = raw;
        }
        if (!grab) {
          const spin = body.angular.dot(up);
          body.angular.addScaledVector(up, (physics.twist * (sim.turn - sim.twist) - physics.twistDamping * spin) * h);
        }
        body.velocity.y -= physics.gravity * h; body.velocity.x += windX * 0.35 * h; body.velocity.z += windZ * 0.35 * h;
        body.position.addScaledVector(body.velocity, h);
        rotateBody(body.quaternion, scratch.f.copy(body.angular).multiplyScalar(h));
        sim.impulses.fill(0);
        if (grab) pin.lerpVectors(grab.from, grab.target, (s + 1) / steps);
        for (let iteration = 0; iteration < ITERATIONS; iteration++) {
          for (let i = 0; i < JOINTS; i++) solveSegment(sim, i, h, physics);
          if (grab) solvePin(body, grab, pin);
        }
        for (let i = 1; i < JOINTS; i++) {
          const v = velocities[i].subVectors(nodes[i], previous[i]).divideScalar(h).multiplyScalar(nodeDrag);
          v.multiplyScalar(1 / (1 + physics.nodeAir * v.length() * h));
        }
        body.velocity.subVectors(body.position, body.previous).divideScalar(h);
        const dq = scratch.q.copy(body.previousQuaternion).invert().premultiply(body.quaternion);
        body.angular.set(dq.x, dq.y, dq.z).multiplyScalar((2 / h) * (dq.w < 0 ? -1 : 1));
        const normal = scratch.a.set(0, 0, 1).applyQuaternion(body.quaternion);
        const across = body.velocity.dot(normal);
        const along = scratch.b.copy(body.velocity).addScaledVector(normal, -across);
        along.multiplyScalar(1 / (1 + physics.air * along.length() * h));
        body.velocity.copy(along).addScaledVector(normal, across / (1 + physics.broadside * Math.abs(across) * h)).multiplyScalar(linearDrag);
        body.angular.multiplyScalar(angularDrag / (1 + physics.spinAir * body.angular.length() * h));
        if (body.velocity.lengthSq() > 3600) body.velocity.setLength(60);
        if (body.angular.lengthSq() > 1600) body.angular.setLength(40);
        nodes[JOINTS].copy(body.hang).applyQuaternion(body.quaternion).add(body.position);
        for (let i = 0; i < JOINTS; i++) sim.lengths[i] = nodes[i].distanceTo(nodes[i + 1]);
      }
      if (grab) grab.from.copy(grab.target);
      let energy = body.velocity.lengthSq() + body.angular.lengthSq() * 0.3;
      for (let i = 1; i < JOINTS; i++) energy += velocities[i].lengthSq() * 0.05;
      sim.calm = energy < 2e-4 ? sim.calm + dt : 0;
    };

    const container = document.getElementById('lanyard-root');
    if (container) {
      const s = {
        frontImage: '20250328_191121.jpg',
        backImage: '20250328_191121.jpg',
        imageFit: 'cover',
        cardColor: '#ffffff',
        orientation: 'portrait',
        finish: 'glossy',
        cornerRadius: 0.3,
        size: 0.48,
        anchor: 'right',
        strapLength: 0.45,
        strapImage: null,
        strapColor: '#111111',
        strapWidth: 0.65,
        metal: 'silver',
        gravity: 1,
        damping: 0.5,
        elasticity: 0.5,
        breeze: 0.5,
        interactive: true,
        intro: true
      };

      const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
      renderer.setClearColor(0x000000, 0);
      renderer.outputColorSpace = THREE.SRGBColorSpace;
      renderer.toneMapping = THREE.NeutralToneMapping;
      renderer.toneMappingExposure = 1;
      const canvas = renderer.domElement;
      canvas.className = 'lanyard-canvas';
      container.appendChild(canvas);

      const anisotropy = Math.min(8, renderer.capabilities.getMaxAnisotropy());
      const scene = new THREE.Scene();
      const environment = buildEnvironment(renderer);
      scene.environment = environment.texture;
      const camera = new THREE.PerspectiveCamera(FOV, 1, 1, 120);
      const keyLight = new THREE.DirectionalLight(0xffffff, 1.6); keyLight.position.set(-2.5, 4, 6);
      const fillLight = new THREE.DirectionalLight(0xffffff, 0.35); fillLight.position.set(3, -1, 4);
      scene.add(keyLight, fillLight);

      const frontCanvas = document.createElement('canvas');
      const backCanvas = document.createElement('canvas');
      const strapCanvas = document.createElement('canvas');
      const frontTexture = makeCanvasTexture(frontCanvas, anisotropy);
      const backTexture = makeCanvasTexture(backCanvas, anisotropy);
      const strapTexture = makeCanvasTexture(strapCanvas, anisotropy);
      strapTexture.wrapS = THREE.ClampToEdgeWrapping; strapTexture.wrapT = THREE.RepeatWrapping;
      const grain = buildGrainTexture();
      const weave = buildWeaveTexture();

      const frontMaterial = new THREE.MeshPhysicalMaterial({ map: frontTexture, normalMap: grain, normalScale: new THREE.Vector2(0.06, 0.06) });
      const backMaterial = new THREE.MeshPhysicalMaterial({ map: backTexture, normalMap: grain, normalScale: new THREE.Vector2(0.06, 0.06) });
      const edgeMaterial = new THREE.MeshPhysicalMaterial();
      const metalMaterial = new THREE.MeshStandardMaterial({ metalness: 1 });
      const bandMaterial = new THREE.MeshPhysicalMaterial({ map: strapTexture, normalMap: weave, normalScale: new THREE.Vector2(0.7, 0.7), roughness: 0.68, sheen: 1, sheenRoughness: 0.42, sheenColor: new THREE.Color(0.32, 0.32, 0.34), side: THREE.DoubleSide });

      const layout = cardLayout(s.orientation, s.cornerRadius);
      const geom = buildCardGeometry(layout);
      const cardGroup = new THREE.Group();
      const bodyMesh = new THREE.Mesh(geom.body, edgeMaterial);
      const frontMesh = new THREE.Mesh(geom.face, frontMaterial);
      const backMesh = new THREE.Mesh(geom.face.clone(), backMaterial);
      // JARAK DIPERBESAR AGAR TIDAK Z-FIGHTING / BERGARIS-GARIS
      frontMesh.position.z = THICKNESS / 2 + BEVEL + 0.005;
      backMesh.rotation.y = Math.PI;
      backMesh.position.z = -(THICKNESS / 2 + BEVEL + 0.005);
      const ring = new THREE.Mesh(new THREE.TorusGeometry(RING_RADIUS, RING_TUBE, 18, 72), metalMaterial);
      ring.rotation.y = Math.PI / 2 - 0.7;
      ring.position.set(0, layout.ringY, 0);
      cardGroup.add(bodyMesh, frontMesh, backMesh, ring);
      scene.add(cardGroup);

      const bandGeometry = buildBandGeometry(SAMPLES);
      const band = new THREE.Mesh(bandGeometry, bandMaterial);
      band.frustumCulled = false;
      scene.add(band);

      const strapScale = STRAP_WIDTH * clamp(s.strapWidth, 0.4, 2);
      const clampGroup = new THREE.Group();
      const clampMesh = new THREE.Mesh(buildClampGeometry(strapScale), metalMaterial);
      clampMesh.position.y = EYELET_RADIUS + CLAMP_BODY / 2 - 0.004;
      const eyelet = new THREE.Mesh(new THREE.TorusGeometry(EYELET_RADIUS, 0.0105, 14, 40), metalMaterial);
      clampGroup.add(clampMesh, eyelet);
      scene.add(clampGroup);

      const finish = FINISHES[s.finish] || FINISHES.glossy;
      const cardRgb = parseColor(s.cardColor, [1, 1, 1]);
      [frontMaterial, backMaterial].forEach(m => {
        m.roughness = finish.roughness; m.metalness = finish.metalness;
        m.clearcoat = finish.clearcoat; m.clearcoatRoughness = finish.clearcoatRoughness;
      });
      edgeMaterial.color.setRGB(cardRgb[0] * 0.92, cardRgb[1] * 0.92, cardRgb[2] * 0.92, THREE.SRGBColorSpace);
      edgeMaterial.roughness = 0.35; edgeMaterial.clearcoat = 1; edgeMaterial.clearcoatRoughness = 0.08;
      const metalLook = METALS[s.metal] || METALS.silver;
      metalMaterial.color.set(metalLook.color); metalMaterial.roughness = metalLook.roughness;

      const tileRatio = paintStrap(strapCanvas, null, parseColor(s.strapColor, [0.07, 0.07, 0.07]));
      weave.repeat.set(2, 2 * tileRatio); strapTexture.needsUpdate = true;

      const fw = FACE_WIDTH; const fh = Math.round((FACE_WIDTH * layout.height) / layout.width);
      frontCanvas.width = fw; frontCanvas.height = fh;
      backCanvas.width = fw; backCanvas.height = fh;
      paintFace(frontCanvas, null, cardRgb, s.imageFit);
      paintFace(backCanvas, null, cardRgb, s.imageFit);
      frontTexture.needsUpdate = true; backTexture.needsUpdate = true;

      const imageCache = new Map();
      Promise.all([loadImage(imageCache, s.frontImage), loadImage(imageCache, s.backImage)]).then(([fImg, bImg]) => {
        paintFace(frontCanvas, fImg, cardRgb, s.imageFit);
        paintFace(backCanvas, bImg || fImg, cardRgb, s.imageFit);
        frontTexture.needsUpdate = true; backTexture.needsUpdate = true;
      });

      const sim = createSimulation();
      const controls = [];
      const mouth = new THREE.Vector3(); const tuck = new THREE.Vector3();
      const curve = new THREE.CatmullRomCurve3(controls, false, 'centripetal');
      const points = Array.from({ length: SAMPLES }, () => new THREE.Vector3());
      const sides = Array.from({ length: SAMPLES }, () => new THREE.Vector3());
      const bends = BAND_BEND.map(a => [Math.cos(a), Math.sin(a)]);
      const work = { tangent: new THREE.Vector3(), toCamera: new THREE.Vector3(), basis: new THREE.Matrix4(), up: new THREE.Vector3(), across: new THREE.Vector3(), facing: new THREE.Vector3(), end: new THREE.Vector3() };

      const frameView = () => {
        const vw = Math.max(1, container.clientWidth);
        const fullH = Math.max(1, document.documentElement.scrollHeight, container.clientHeight);
        const vh = Math.max(1, window.innerHeight);

        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.setSize(vw, fullH, false);

        const baseAspect = vw / vh;
        let baseViewHeight = layout.height / clamp(s.size, 0.15, 0.9);
        if (baseViewHeight * baseAspect < layout.width / 0.72) baseViewHeight = (layout.width / 0.72) / baseAspect;
        const viewWidth = baseViewHeight * baseAspect;

        const fullViewHeight = baseViewHeight * (fullH / vh);
        const camZ = fullViewHeight / 2 / Math.tan((FOV * Math.PI) / 360);
        const camY = -(fullViewHeight - baseViewHeight) / 2;

        camera.aspect = vw / fullH;
        camera.position.set(0, camY, camZ);
        camera.lookAt(0, camY, 0);
        camera.updateProjectionMatrix();

        const anchorX = ((ANCHORS[s.anchor] ?? 0.5) - 0.5) * viewWidth;
        const anchorY = baseViewHeight / 2 + 0.2;
        const cardTop = baseViewHeight / 2 - baseViewHeight * mix(0.12, 0.42, clamp(s.strapLength, 0, 1));
        const hangTop = cardTop + (layout.hangY - layout.height / 2);
        sim.anchor.set(anchorX, anchorY, 0);
        configureSimulation(sim, layout, anchorY - hangTop);
        sim.nodes[0].copy(sim.anchor); sim.previous[0].copy(sim.anchor);
      };

      const updateBand = () => {
        const hang = sim.nodes[JOINTS];
        const reach = EYELET_RADIUS + CLAMP_BODY + 0.05;
        let guide = JOINTS - 1;
        while (guide > 0 && sim.nodes[guide].distanceTo(hang) < reach * 1.1) guide--;
        const axis = work.up.subVectors(sim.nodes[guide], hang);
        if (axis.lengthSq() < 1e-8) axis.set(0, 1, 0).applyQuaternion(sim.body.quaternion);
        axis.normalize();
        mouth.copy(hang).addScaledVector(axis, reach);
        tuck.copy(hang).addScaledVector(axis, EYELET_RADIUS + CLAMP_BODY * 0.35);
        controls.length = 0;
        for (let i = 0; i <= guide; i++) controls.push(sim.nodes[i]);
        controls.push(mouth, tuck);
        curve.updateArcLengths();
        for (let i = 0; i < SAMPLES; i++) curve.getPointAt(i / (SAMPLES - 1), points[i]);
        const length = curve.getLength();
        const held = 1 - mouth.distanceTo(tuck) / Math.max(length, 0.001);
        const pos = bandGeometry.getAttribute('position');
        const nor = bandGeometry.getAttribute('normal');
        const uv = bandGeometry.getAttribute('uv');
        const cols = BAND_COLUMNS.length;
        const restLength = sim.rest * JOINTS;
        const repeats = restLength / (strapScale * tileRatio);
        const width = strapScale / Math.pow(Math.max(1, length / Math.max(restLength, 0.001)), 0.35);
        const { tangent, toCamera, across, facing } = work;
        for (let i = 0; i < SAMPLES; i++) {
          tangent.subVectors(points[Math.min(SAMPLES - 1, i + 1)], points[Math.max(0, i - 1)]);
          if (tangent.lengthSq() < 1e-12) tangent.set(0, -1, 0);
          tangent.normalize();
          toCamera.subVectors(camera.position, points[i]).normalize();
          const side = sides[i].crossVectors(toCamera, tangent);
          if (side.lengthSq() < 1e-10) side.copy(i > 0 ? sides[i - 1] : scratch.a.set(1, 0, 0));
          side.normalize();
          if (i > 0 && side.dot(sides[i - 1]) < 0) side.negate();
          const angle = -sim.twist * Math.pow(Math.min(1, i / (SAMPLES - 1) / held), 1.3);
          facing.crossVectors(tangent, side);
          across.copy(side).multiplyScalar(Math.cos(angle)).addScaledVector(facing, Math.sin(angle));
          facing.crossVectors(tangent, across);
          const p = points[i]; const v = (1 - i / (SAMPLES - 1)) * repeats;
          for (let c = 0; c < cols; c++) {
            const k = i * cols + c; const off = (BAND_COLUMNS[c] - 0.5) * width; const [bc, bs] = bends[c];
            pos.setXYZ(k, p.x + across.x * off, p.y + across.y * off, p.z + across.z * off);
            nor.setXYZ(k, facing.x * bc + across.x * bs, facing.y * bc + across.y * bs, facing.z * bc + across.z * bs);
            uv.setXY(k, BAND_COLUMNS[c], v);
          }
        }
        work.end.copy(across);
        pos.needsUpdate = true; nor.needsUpdate = true; uv.needsUpdate = true;
        across.copy(work.end).addScaledVector(axis, -work.end.dot(axis)).normalize();
        facing.crossVectors(across, axis).normalize();
        work.basis.makeBasis(across, axis, facing);
        clampGroup.quaternion.setFromRotationMatrix(work.basis);
        clampGroup.position.copy(hang);
      };

      const gravity = 40 * s.gravity; const weight = Math.max(gravity, 20);
      const physics = {
        gravity, hold: weight * mix(2.2, 5.5, s.elasticity), stiffness: weight * 10 * JOINTS,
        spring: weight * mix(0.1, 0.4, s.elasticity) * JOINTS, bandDamping: weight * mix(0.3, 0.08, s.elasticity) * JOINTS,
        linearDrag: 0.25 * Math.pow(16, s.damping), angularDrag: 0.5 * Math.pow(12, s.damping),
        air: 0.15, broadside: 0.5, spinAir: 0.03, nodeDrag: 2, nodeAir: 0.2,
        twist: 30, twistDamping: 3, grip: 40, gripDamping: 6, breeze: s.breeze
      };

      const raycaster = new THREE.Raycaster(); const pointer = new THREE.Vector2();
      let press = null; let hovering = false;
      const toPointer = e => {
        const r = canvas.getBoundingClientRect();
        pointer.set(((e.clientX - r.left) / r.width) * 2 - 1, -((e.clientY - r.top) / r.height) * 2 + 1);
        raycaster.setFromCamera(pointer, camera);
      };
      const pickCard = () => {
        cardGroup.updateMatrixWorld();
        return raycaster.intersectObjects([bodyMesh, frontMesh, backMesh], false)[0] || null;
      };
      canvas.addEventListener('pointerdown', e => {
        if (e.button > 0) return;
        toPointer(e); const hit = pickCard(); if (!hit) return;
        sim.grab = { local: hit.point.clone().sub(sim.body.position).applyQuaternion(sim.body.quaternion.clone().invert()), rotation: sim.body.quaternion.clone(), reach: hit.distance, from: hit.point.clone(), target: hit.point.clone() };
        press = { x: e.clientX, y: e.clientY, time: performance.now(), point: hit.point.clone() };
        canvas.setPointerCapture?.(e.pointerId); canvas.style.cursor = 'grabbing'; e.preventDefault();
      });
      canvas.addEventListener('pointermove', e => {
        toPointer(e);
        if (sim.grab) {
          if (press && Math.hypot(e.clientX - press.x, e.clientY - press.y) > 6) press = null;
          raycaster.ray.at(sim.grab.reach, sim.grab.target); return;
        }
        hovering = !!pickCard(); canvas.style.cursor = hovering ? 'grab' : '';
      });
      const release = e => {
        if (!sim.grab) return;
        sim.grab = null;
        if (press && e.type === 'pointerup' && performance.now() - press.time < 450) {
          const up = scratch.a.set(0, 1, 0).applyQuaternion(sim.body.quaternion);
          const dir = sim.turn > 0 ? -1 : 1;
          sim.turn = sim.turn === 0 ? Math.PI * dir : 0;
          sim.body.angular.addScaledVector(up, FLIP_SPIN * dir);
        }
        press = null; canvas.releasePointerCapture?.(e.pointerId);
        canvas.style.cursor = hovering ? 'grab' : '';
      };
      canvas.addEventListener('pointerup', release);
      canvas.addEventListener('pointercancel', release);

      frameView();
      placeHanging(sim, layout, s.intro);
      window.addEventListener('resize', frameView);
      window.addEventListener('load', frameView);

      let last = performance.now(); let time = 0;
      const animate = now => {
        requestAnimationFrame(animate);
        const dt = Math.min(1 / 30, Math.max(1 / 240, (now - last) / 1000));
        last = now; time += dt;
        stepSimulation(sim, dt, physics, time);
        cardGroup.position.copy(sim.body.position);
        cardGroup.quaternion.copy(sim.body.quaternion);
        updateBand();
        renderer.render(scene, camera);
      };
      requestAnimationFrame(animate);
    }
  </script>

</body>
</html>