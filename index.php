<?php
include 'koneksi.php';

// Ambil data profil
$q_profil = mysqli_query($conn, "SELECT * FROM profil LIMIT 1");
$profil = mysqli_fetch_assoc($q_profil);

// Ambil data pengalaman
$q_pengalaman = mysqli_query($conn, "SELECT * FROM pengalaman ORDER BY id ASC");

// Ambil data project
$q_project = mysqli_query($conn, "SELECT * FROM project ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($profil['nama']); ?> | Portofolio</title>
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

    nav, header, section, footer {
      position: relative;
      z-index: 1;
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

    /* ================= HERO ================= */
    .hero {
      text-align: center;
      padding: 7.5rem 1.5rem 5rem;
      max-width: 860px;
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
      font-size: clamp(2.2rem, 5vw, 3.8rem);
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
      text-shadow: 0 2px 14px rgba(0, 0, 0, 0.95);
      cursor: default;
    }

    .hero-buttons {
      display: flex;
      justify-content: center;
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
      .timeline { padding-left: 1.5rem; }
      .timeline-item::before { left: -2.05rem; }
    }
  </style>
</head>
<body>

  <!-- BACKGROUND FLUX LINES -->
  <div id="flux-bg" class="flux-lines-container"></div>
  <div class="bg-overlay"></div>

  <!-- NAVBAR PILLNAV -->
  <div class="pill-nav-wrapper" id="pill-nav-root"></div>

  <!-- HERO (HANYA KALIMAT INI YANG PAKAI VARIABLE PROXIMITY) -->
  <header class="hero" id="hero-proximity">
    <div class="badge"><?= htmlspecialchars($profil['gelar_keahlian']); ?></div>
    <h1><span id="vp-heading">Halo, saya <?= htmlspecialchars($profil['nama']); ?></span></h1>
    <p><span id="vp-bio"><?= htmlspecialchars($profil['bio']); ?></span></p>
    <div class="hero-buttons">
      <a href="profil.php" class="btn btn-primary">Lihat Data Diri</a>
      <a href="#project" class="btn btn-outline">Daftar Project</a>
      <a href="galeri.php" class="btn btn-outline">Galeri Bukti</a>
    </div>
  </header>

  <!-- PENGALAMAN -->
  <section id="pengalaman" class="container">
    <div class="section-title">
      <span>Perjalanan</span>
      <h2>Pengalaman &amp; Aktivitas</h2>
    </div>
    <div class="timeline">
      <?php while ($exp = mysqli_fetch_assoc($q_pengalaman)) : ?>
        <div class="timeline-item">
          <span class="timeline-period"><?= htmlspecialchars($exp['periode']); ?></span>
          <h3><?= htmlspecialchars($exp['posisi']); ?></h3>
          <h4><?= htmlspecialchars($exp['instansi']); ?></h4>
          <p><?= htmlspecialchars($exp['deskripsi']); ?></p>
        </div>
      <?php endwhile; ?>
    </div>
  </section>

  <!-- PROJECT -->
  <section id="project" class="container">
    <div class="section-title">
      <span>Karya</span>
      <h2>Project Pilihan</h2>
    </div>
    <div class="projects-grid">
      <?php while ($row = mysqli_fetch_assoc($q_project)) : ?>
        <div class="card">
          <div>
            <h3><?= htmlspecialchars($row['judul']); ?></h3>
            <p><?= htmlspecialchars($row['deskripsi']); ?></p>
            <div class="tags">
              <?php
                $tags = explode(',', $row['teknologi']);
                foreach ($tags as $tag) :
              ?>
                <span class="tag"><?= htmlspecialchars(trim($tag)); ?></span>
              <?php endforeach; ?>
            </div>
          </div>
          <a href="<?= htmlspecialchars($row['link_demo']); ?>" target="_blank" class="card-link">
            Lihat Project &rarr;
          </a>
        </div>
      <?php endwhile; ?>
    </div>
  </section>

  <!-- KONTAK -->
  <section id="kontak" class="container">
    <div class="contact-box">
      <h2>Mari Terhubung</h2>
      <p>Terbuka untuk diskusi seputar Sistem Informasi, belajar bareng, maupun kegiatan dakwah &amp; mengajar.</p>
      <div class="hero-buttons">
        <a href="https://instagram.com/<?= htmlspecialchars($profil['ig']); ?>" target="_blank" class="btn btn-primary">
          Instagram @<?= htmlspecialchars($profil['ig']); ?>
        </a>
        <a href="mailto:email.jawahir@example.com" class="btn btn-outline">Kirim Email</a>
      </div>
    </div>
  </section>

  <footer>
    <p>&copy; 2026 <?= htmlspecialchars($profil['nama']); ?>. Dibangun dengan PHP &amp; MySQL.</p>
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

</body>
</html>