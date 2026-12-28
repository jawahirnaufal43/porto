<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil &amp; Data Diri | Jawahir Naufal W</title>
  <link rel="stylesheet" href="pillnav.css">
  <style>
    :root {
      --bg: #080510;
      --bg-card: rgba(14, 10, 26, 0.86);
      --bg-nav: rgba(8, 5, 16, 0.82);
      --text: #ffffff;
      --text-secondary: #e2e8f0;
      --text-muted: #c4b5fd;
      --accent: #f0abfc;
      --accent-soft: rgba(255, 159, 252, 0.14);
      --border: rgba(255, 159, 252, 0.22);
      --border-hover: rgba(255, 159, 252, 0.6);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }

    body {
      background-color: var(--bg);
      color: var(--text);
      line-height: 1.6;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      overflow-x: hidden;
    }

    /* ================= MOLTEN METAL BACKGROUND ================= */
    .molten-metal-container {
      position: fixed;
      inset: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
      overflow: hidden;
      pointer-events: none;
    }

    .molten-metal-canvas {
      position: absolute;
      inset: 0;
      display: block;
      width: 100%;
      height: 100%;
    }

    .bg-overlay {
      position: fixed;
      inset: 0;
      background: rgba(8, 5, 16, 0.35);
      z-index: 0;
      pointer-events: none;
    }

    nav, main, footer {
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

    .logo span { color: var(--accent); }

    .nav-links {
      list-style: none;
      display: flex;
      align-items: center;
      gap: 2rem;
    }

    .nav-links a {
      text-decoration: none;
      color: var(--text-secondary);
      font-size: 0.95rem;
      font-weight: 500;
      transition: color 0.2s;
    }

    .nav-links a:hover,
    .nav-links a.active { color: var(--accent); }

    .nav-cta {
      background: var(--text);
      color: #080510 !important;
      padding: 0.5rem 1.25rem;
      border-radius: 6px;
      font-weight: 600 !important;
      transition: opacity 0.2s !important;
    }

    .nav-cta:hover { opacity: 0.88; }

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

    /* ================= KONTEN UTAMA ================= */
    .container {
      max-width: 960px;
      width: 100%;
      margin: 0 auto;
      padding: 4rem 1.5rem;
      flex: 1;
    }

    .back-link {
      display: inline-block;
      color: var(--text);
      background: var(--bg-card);
      border: 1px solid var(--border);
      padding: 0.45rem 1rem;
      border-radius: 8px;
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 500;
      margin-bottom: 1.8rem;
      backdrop-filter: blur(10px);
      transition: border-color 0.2s;
    }

    .back-link:hover { border-color: var(--border-hover); }

    /* WRAPPER BERDAMPINGAN UNTUK PROFILE HEADER & SPOTLIGHT CARD */
    .profile-top-row {
      display: grid;
      grid-template-columns: 1.5fr 1fr;
      gap: 1.5rem;
      align-items: stretch;
      margin-bottom: 2.2rem;
    }

    .profile-header {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 2.5rem;
      margin-bottom: 0;
      backdrop-filter: blur(14px);
    }

    .badge {
      display: inline-block;
      padding: 0.3rem 0.95rem;
      background: var(--accent-soft);
      color: var(--accent);
      border: 1px solid var(--border);
      border-radius: 999px;
      font-size: 0.85rem;
      font-weight: 600;
      margin-bottom: 0.9rem;
    }

    .profile-header h1 {
      font-size: 2.3rem;
      margin-bottom: 0.8rem;
      color: var(--text);
    }

    .profile-header p {
      color: var(--text-secondary);
      font-size: 1.05rem;
    }

    /* ================= SPOTLIGHT CARD CSS ================= */
    .spotlight-card {
      position: relative;
      isolation: isolate;
      overflow: hidden;
      padding: 1.75rem;
      border-radius: 1.75rem;
      background-color: var(--spotlight-card-surface);
      box-shadow: var(--spotlight-card-shadow);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 1.25rem;
    }

    .sc-top {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
    }

    .sc-avatar {
      width: 68px;
      height: 68px;
      border-radius: 50%;
      object-fit: cover;
      object-position: center 22%;
      filter: grayscale(100%) contrast(1.08);
      border: 1px solid rgba(255, 255, 255, 0.12);
    }

    .sc-icon-btn {
      background: transparent;
      border: none;
      color: rgba(255, 255, 255, 0.65);
      cursor: pointer;
      padding: 4px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: color 0.2s;
    }

    .sc-icon-btn:hover {
      color: #ffffff;
    }

    .sc-identity h3 {
      font-size: 1.65rem;
      font-weight: 700;
      color: #ffffff;
      line-height: 1.2;
      margin: 0;
    }

    .sc-identity p {
      color: #9ca3af;
      font-size: 0.98rem;
      margin-top: 0.35rem;
    }

    .sc-tags {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
    }

    .sc-tag {
      background: rgba(255, 255, 255, 0.08);
      color: #e5e7eb;
      padding: 0.3rem 0.78rem;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: 500;
      border: 1px solid rgba(255, 255, 255, 0.06);
    }

    .sc-stats {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 0.5rem;
      text-align: center;
      margin: 0.25rem 0;
    }

    .sc-stat-val {
      font-size: 1.1rem;
      font-weight: 700;
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.3rem;
    }

    .sc-stat-label {
      font-size: 0.82rem;
      color: #9ca3af;
      margin-top: 0.2rem;
    }

    .sc-actions {
      display: flex;
      align-items: center;
      gap: 0.65rem;
      margin-top: 0.25rem;
    }

    .sc-btn-primary {
      flex: 1;
      text-align: center;
      background: rgba(255, 255, 255, 0.09);
      color: #ffffff;
      border: 1px solid rgba(255, 255, 255, 0.08);
      padding: 0.82rem 1.25rem;
      border-radius: 999px;
      font-weight: 600;
      font-size: 0.95rem;
      cursor: pointer;
      text-decoration: none;
      transition: background 0.2s, transform 0.2s;
    }

    .sc-btn-primary:hover {
      background: rgba(255, 255, 255, 0.16);
      transform: translateY(-1px);
    }

    .sc-btn-bookmark {
      width: 48px;
      height: 48px;
      flex-shrink: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.07);
      border: 1px solid rgba(255, 255, 255, 0.08);
      color: #e5e7eb;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: background 0.2s, color 0.2s;
    }

    .sc-btn-bookmark:hover {
      background: rgba(255, 255, 255, 0.15);
      color: #ffffff;
    }

    .spotlight-card__light,
    .spotlight-card__grain,
    .spotlight-card__border,
    .spotlight-card__edge {
      position: absolute;
      inset: 0;
      border-radius: inherit;
      pointer-events: none;
    }

    .spotlight-card__light,
    .spotlight-card__grain {
      z-index: -1;
      opacity: 0;
    }

    .spotlight-card__grain {
      background-size: 160px 160px;
      mix-blend-mode: overlay;
    }

    .spotlight-card__border,
    .spotlight-card__edge {
      z-index: 1;
      padding: 1px;
      -webkit-mask:
        linear-gradient(#000 0 0) content-box,
        linear-gradient(#000 0 0);
      -webkit-mask-composite: xor;
      mask:
        linear-gradient(#000 0 0) content-box exclude,
        linear-gradient(#000 0 0);
    }

    .spotlight-card__border {
      background: var(--spotlight-card-border);
    }

    .spotlight-card__edge {
      opacity: 0;
    }

    .section-heading {
      font-size: 1.25rem;
      margin: 2.2rem 0 1rem;
      color: var(--text);
      text-shadow: 0 2px 12px rgba(0, 0, 0, 0.85);
    }

    .detail-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 1.2rem;
    }

    .info-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      padding: 1.5rem;
      border-radius: 12px;
      backdrop-filter: blur(14px);
      transition: border-color 0.2s, transform 0.2s;
    }

    .info-card:hover {
      border-color: var(--border-hover);
      transform: translateY(-2px);
    }

    .info-card small {
      color: var(--accent);
      font-size: 0.8rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.8px;
    }

    .info-card p {
      margin-top: 0.4rem;
      font-size: 1.03rem;
      font-weight: 500;
      color: var(--text);
    }

    .info-card a {
      color: var(--text);
      text-decoration: none;
      border-bottom: 1px solid var(--border-hover);
      padding-bottom: 2px;
    }

    .info-card a:hover { color: var(--accent); }

    .skills-list {
      display: flex;
      flex-wrap: wrap;
      gap: 0.7rem;
    }

    .skill-pill {
      background: var(--bg-card);
      border: 1px solid var(--border);
      color: var(--text);
      padding: 0.55rem 1.15rem;
      border-radius: 8px;
      font-size: 0.9rem;
      font-weight: 600;
      backdrop-filter: blur(10px);
    }

    footer {
      text-align: center;
      padding: 2rem;
      border-top: 1px solid var(--border);
      color: var(--text-secondary);
      font-size: 0.9rem;
      background: rgba(8, 5, 16, 0.85);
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
        background: rgba(14, 10, 26, 0.96);
        border-bottom: 1px solid var(--border);
        padding: 1.5rem;
        gap: 1.2rem;
      }
      .nav-links.active { display: flex; }
      .profile-top-row { grid-template-columns: 1fr; }
      .profile-header { padding: 1.8rem; }
    }
  </style>
</head>
<body>

  <!-- BACKGROUND MOLTEN METAL -->
  <div id="molten-bg" class="molten-metal-container"></div>
  <div class="bg-overlay"></div>

  <!-- NAVBAR PILLNAV (REACT -> VANILLA JS) -->
  <div class="pill-nav-wrapper" id="pill-nav-root"></div>

  <!-- Konten Halaman Profil -->
  <main class="container">
    <a href="index.php" class="back-link">&larr; Kembali ke Beranda</a>

    <!-- BARIS ATAS: PROFILE HEADER + SPOTLIGHT CARD BERSEBELAHAN -->
    <div class="profile-top-row">
      <div class="profile-header">
        <div class="badge">Sistem Informasi</div>
        <h1>Jawahir Naufal W</h1>
        <p>Mahasiswa / pelajar yang menekuni bidang Sistem Informasi dengan minat pada pengembangan web dan manajemen basis data, sembari aktif mengabdi sebagai imam dan pengajar qori.</p>
      </div>

      <div
        class="spotlight-card"
        data-spotlight
        style="
          --spotlight-card-surface: #111111;
          --spotlight-card-border: rgba(255, 255, 255, 0.08);
          --spotlight-card-shadow: 0 24px 48px -24px rgba(0, 0, 0, 0.6);
        "
      >
        <span class="spotlight-card__light" aria-hidden="true"></span>
        <span class="spotlight-card__grain" aria-hidden="true"></span>

        <!-- Foto & Ikon Share -->
        <div class="sc-top">
          <img
            src="20250328_191121.jpg"
            alt="Jawahir Naufal W"
            class="sc-avatar"
          >
          <button class="sc-icon-btn" type="button" aria-label="Bagikan">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/>
              <polyline points="16 6 12 2 8 6"/>
              <line x1="12" y1="2" x2="12" y2="15"/>
            </svg>
          </button>
        </div>

        <!-- Nama & Role -->
        <div class="sc-identity">
          <h3>Jawahir Naufal W</h3>
          <p>Web Developer</p>
        </div>

        <!-- Tags -->
        <div class="sc-tags">
          <span class="sc-tag">VS Code</span>
          <span class="sc-tag">Claude</span>
          <span class="sc-tag">React</span>
        </div>

        <!-- Statistik -->
        <div class="sc-stats">
          <div>
            <div class="sc-stat-val">&#9733; 4.5</div>
            <div class="sc-stat-label">Rating</div>
          </div>
          <div>
            <div class="sc-stat-val">$15K+</div>
            <div class="sc-stat-label">Earned</div>
          </div>
          <div>
            <div class="sc-stat-val">$80/hr</div>
            <div class="sc-stat-label">Rate</div>
          </div>
        </div>

        <!-- Tombol Bawah -->
        <div class="sc-actions">
          <a href="index.php#kontak" class="sc-btn-primary">Get in touch</a>
          <button class="sc-btn-bookmark" type="button" aria-label="Simpan">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>
            </svg>
          </button>
        </div>

        <span class="spotlight-card__border" aria-hidden="true"></span>
        <span class="spotlight-card__edge" aria-hidden="true"></span>
      </div>
    </div>

    <h2 class="section-heading">Data Diri</h2>
    <div class="detail-grid">
      <div class="info-card">
        <small>Nama Lengkap</small>
        <p>Jawahir Naufal W</p>
      </div>
      <div class="info-card">
        <small>Bidang Keahlian</small>
        <p>Sistem Informasi</p>
      </div>
      <div class="info-card">
        <small>Usia</small>
        <p>18 Tahun</p>
      </div>
      <div class="info-card">
        <small>Hobi &amp; Aktivitas</small>
        <p>Imam, Mengajar Qori, Baca Al-Qur&#039;an</p>
      </div>
      <div class="info-card">
        <small>Status</small>
        <p>Fokus Memperbaiki Diri &amp; Dekat dengan Allah</p>
      </div>
      <div class="info-card">
        <small>Instagram</small>
        <p>
          <a href="https://instagram.com/jwaheeir__" target="_blank">
            @jwaheeir__ &nearr;
          </a>
        </p>
      </div>
    </div>

    <h2 class="section-heading">Fokus &amp; Keahlian</h2>
    <div class="skills-list">
      <span class="skill-pill">Sistem Informasi</span>
      <span class="skill-pill">PHP &amp; MySQL</span>
      <span class="skill-pill">HTML &amp; CSS</span>
      <span class="skill-pill">Manajemen Basis Data</span>
      <span class="skill-pill">Pengajaran Qori &amp; Tajwid</span>
    </div>
  </main>

  <footer>
    <p>&copy; 2026 Jawahir Naufal W. Dibangun dengan PHP &amp; MySQL.</p>
  </footer>

  <!-- SCRIPT SPOTLIGHT CARD (KONVERSI DARI REACT) -->
  <script>
    (function () {
      const clamp = (value, min, max) => Math.min(max, Math.max(min, value));
      const falloff = (color, softness) => {
        const soft = clamp(softness, 0, 1);
        const core = (1 - soft) ** 1.5 * 0.85;
        const stop = (alpha, at) =>
          `color-mix(in srgb, ${color} ${(alpha * 100).toFixed(2)}%, transparent) ${(at * 100).toFixed(2)}%`;
        const list = [stop(1, 0)];
        for (let i = 0; i <= 14; i++) {
          const t = core + ((1 - core) * i) / 14;
          const g = (t - core) / (1 - core);
          const smooth = 1 - g * g * (3 - 2 * g);
          const glow = Math.exp(-4.6 * g * g) * (1 - g ** 6);
          list.push(stop(smooth + (glow - smooth) * soft, t));
        }
        return list.join(', ');
      };

      const settings = {
        shape: 'circle',
        fill: falloff('#ffffff', 0.7),
        edge: falloff('#ffffff', 1),
        size: 240,
        intensity: 0.15,
        borderGlow: 0.6,
        proximity: 80,
        smoothing: 0.3,
        ambient: false,
        flare: true,
        grain: 0
      };

      document.querySelectorAll('[data-spotlight]').forEach(root => {
        const light = root.querySelector('.spotlight-card__light');
        const edge = root.querySelector('.spotlight-card__edge');
        if (!light || !edge) return;

        const reduce = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches ?? false;
        const state = { x: 0, y: 0, presence: 0, flare: 0, pressed: false };
        const pointer = { x: 0, y: 0, active: false };
        const drawn = { light: '', edge: '' };
        let raf = 0;
        let last = 0;

        const gradient = (size, x, y, stops) =>
          `radial-gradient(circle ${size.toFixed(1)}px at ${x.toFixed(1)}px ${y.toFixed(1)}px, ${stops})`;

        const paint = () => {
          const size = settings.size * (1 + 0.2 * state.flare);
          const boost = 1 + 0.7 * state.flare;
          const fill = gradient(size, state.x, state.y, settings.fill);
          const rim = gradient(size * 0.6, state.x, state.y, settings.edge);
          if (fill !== drawn.light) { drawn.light = fill; light.style.background = fill; }
          if (rim !== drawn.edge) { drawn.edge = rim; edge.style.background = rim; }
          light.style.opacity = String(Math.min(1, state.presence * settings.intensity * boost));
          edge.style.opacity = String(Math.min(1, state.presence * settings.borderGlow * boost));
        };

        const tick = now => {
          raf = 0;
          const dt = Math.min(0.05, Math.max(0.001, (now - last) / 1000));
          last = now;
          const rect = root.getBoundingClientRect();
          let tx = state.x, ty = state.y, target = 0;

          if (pointer.active) {
            tx = pointer.x - rect.left;
            ty = pointer.y - rect.top;
            const gap = Math.hypot(Math.max(0, -tx, tx - rect.width), Math.max(0, -ty, ty - rect.height));
            if (gap === 0) target = 1;
            else if (settings.proximity > 0) target = Math.max(0, 1 - gap / settings.proximity) ** 2;
          }

          if (state.presence < 0.02 && target > 0) { state.x = tx; state.y = ty; }
          const follow = reduce ? 1 : 1 - Math.exp(-dt / (0.015 + settings.smoothing * 0.22));
          state.x += (tx - state.x) * follow;
          state.y += (ty - state.y) * follow;
          const fade = reduce ? 1 : 1 - Math.exp(-dt / (target > state.presence ? 0.1 : 0.32));
          state.presence += (target - state.presence) * fade;
          if (Math.abs(target - state.presence) < 0.002) state.presence = target;

          const press = state.pressed && settings.flare && !reduce ? 1 : 0;
          state.flare += (press - state.flare) * (1 - Math.exp(-dt / (press ? 0.05 : 0.28)));
          if (Math.abs(press - state.flare) < 0.002) state.flare = press;

          paint();
          const moving = Math.abs(tx - state.x) > 0.1 || Math.abs(ty - state.y) > 0.1;
          if (moving || state.presence !== target || state.flare !== press) {
            raf = requestAnimationFrame(tick);
          }
        };

        const wake = () => {
          if (raf) return;
          last = performance.now();
          raf = requestAnimationFrame(tick);
        };

        window.addEventListener('pointermove', e => {
          pointer.x = e.clientX; pointer.y = e.clientY; pointer.active = true;
          wake();
        });
        document.addEventListener('pointerout', e => {
          if (!e.relatedTarget) { pointer.active = false; wake(); }
        });
        root.addEventListener('pointerdown', e => {
          pointer.x = e.clientX; pointer.y = e.clientY; pointer.active = true;
          state.pressed = true; wake();
        });
        window.addEventListener('pointerup', e => {
          if (e.pointerType !== 'mouse') pointer.active = false;
          if (state.pressed || e.pointerType !== 'mouse') { state.pressed = false; wake(); }
        });
        window.addEventListener('scroll', () => { if (pointer.active || state.presence > 0) wake(); }, { capture: true, passive: true });
      });
    })();
  </script>

  <!-- SCRIPT PILLNAV (KONVERSI DARI REACT) -->
  <script>
    (function () {
      const rootEl = document.getElementById('pill-nav-root');
      if (!rootEl) return;

      const items = [
        { label: 'Beranda', href: 'index.php' },
        { label: 'Profil', href: 'profil.php' },
        { label: 'Galeri', href: 'galeri.php' },
        { label: 'Pengalaman', href: 'index.php#pengalaman' },
        { label: 'Project', href: 'index.php#project' },
        { label: 'Kontak', href: 'index.php#kontak' }
      ];
      const activeHref = 'profil.php';
      const activeIndex = items.findIndex(item => item.href === activeHref);
      const bounce = 0.3;
      const EASE_OUT = 'cubic-bezier(0.22, 1, 0.36, 1)';
      const clamp = (v, min, max) => Math.min(max, Math.max(min, v));

      const nav = document.createElement('nav');
      nav.className = 'pill-nav';
      nav.setAttribute('data-layout', 'split');
      nav.setAttribute('data-items', 'pill');
      nav.setAttribute('aria-label', 'Main');
      Object.assign(nav.style, {
        '--pn-surface': 'rgba(38, 35, 46, 0.66)',
        '--pn-solid': '#26232e',
        '--pn-edge': 'rgba(255, 255, 255, 0.08)',
        '--pn-rim': 'rgba(255, 255, 255, 0.07)',
        '--pn-shadow': '0 22px 44px -20px rgba(0, 0, 0, 0.8), 0 6px 16px -8px rgba(0, 0, 0, 0.5)',
        '--pn-text': 'rgba(244, 244, 245, 0.64)',
        '--pn-strong': '#f4f4f5',
        '--pn-pill': 'linear-gradient(180deg, #ffffff 0%, #ebebf0 100%)',
        '--pn-pill-ink': '#121016',
        '--pn-pill-shadow': 'inset 0 1px 0 rgba(255, 255, 255, 0.9), 0 6px 16px -6px rgba(0, 0, 0, 0.6)',
        '--pn-dot': '#f4f4f5',
        '--pn-ring': 'rgba(244, 244, 245, 0.55)',
        '--pn-row-hover': 'rgba(255, 255, 255, 0.06)',
        '--pn-tile': 'linear-gradient(180deg, #3a3644 0%, #27242f 100%)',
        '--pn-tile-rim': 'inset 0 0 0 1px rgba(255, 255, 255, 0.07), inset 0 1px 0 rgba(255, 255, 255, 0.12), 0 4px 10px -4px rgba(0, 0, 0, 0.7)',
        '--pn-h': '44px',
        '--pn-pad': '4px',
        '--pn-inner': '36px',
        '--pn-x': '16px',
        '--pn-font': '14px',
        '--pn-gap': '8px',
        '--pn-mark': '22px',
        '--pn-blur': 'blur(20px) saturate(1.6)'
      });

      // Logo
      const logoSpan = document.createElement('span');
      logoSpan.className = 'pill-nav__logo pill-nav__surface';
      logoSpan.innerHTML = `
        <a href="index.php" class="pill-nav__logo-link" aria-label="Beranda">
          <span class="pill-nav__mark">JN</span>
        </a>
        <span class="pill-nav__rim"></span>
      `;
      nav.appendChild(logoSpan);

      // Bar
      const bar = document.createElement('div');
      bar.className = 'pill-nav__bar pill-nav__surface';
      const track = document.createElement('div');
      track.className = 'pill-nav__track';
      const ul = document.createElement('ul');
      ul.className = 'pill-nav__list';

      const slotEls = items.map((item, i) => {
        const li = document.createElement('li');
        li.className = 'pill-nav__slot';
        const a = document.createElement('a');
        a.href = item.href;
        a.className = 'pill-nav__item';
        if (i === activeIndex) a.setAttribute('aria-current', 'page');
        a.innerHTML = `
          <span class="pill-nav__fill" aria-hidden="true"></span>
          <span class="pill-nav__face">${item.label}</span>
          <span class="pill-nav__face-alt" aria-hidden="true">${item.label}</span>
        `;
        li.appendChild(a);
        ul.appendChild(li);
        return li;
      });

      const dot = document.createElement('span');
      dot.className = 'pill-nav__dot';
      dot.setAttribute('aria-hidden', 'true');

      track.appendChild(ul);
      track.appendChild(dot);
      bar.appendChild(track);
      const barRim = document.createElement('span');
      barRim.className = 'pill-nav__rim';
      bar.appendChild(barRim);
      nav.appendChild(bar);

      rootEl.appendChild(nav);

      // Animasi hover fill & dot spring
      const rects = [];
      const state = { dotX: 0, dotVelocity: 0, dotAlpha: 0, hover: -1 };
      let raf = 0;
      let last = 0;

      function measure() {
        slotEls.forEach((slot, i) => {
          rects[i] = { left: slot.offsetLeft, width: slot.offsetWidth };
          const reach = Math.ceil(2 * Math.sqrt((slot.offsetWidth / 2) ** 2 + slot.offsetHeight ** 2)) + 2;
          slot.style.setProperty('--pn-fill', reach + 'px');
        });
      }

      function sync() {
        slotEls.forEach((slot, i) => {
          const hovered = state.hover === i;
          slot.toggleAttribute('data-lit', hovered);
          slot.toggleAttribute('data-hover', hovered);
        });
        nav.toggleAttribute('data-dot-lit', state.hover >= 0 && state.hover === activeIndex);
      }

      function tick(now) {
        raf = 0;
        const dt = last ? Math.min(0.05, (now - last) / 1000) : 1 / 60;
        last = now;
        const dotTarget = rects[activeIndex];
        let busy = false;

        if (dotTarget) {
          const center = dotTarget.left + dotTarget.width / 2;
          if (state.dotAlpha < 0.02) {
            state.dotX = center;
            state.dotVelocity = 0;
          }
          const k = 360;
          const steps = Math.ceil(dt / (1 / 240));
          const h = dt / steps;
          for (let i = 0; i < steps; i++) {
            state.dotVelocity += (-k * (state.dotX - center) - 2 * (1 - 0.5 * bounce) * Math.sqrt(k) * state.dotVelocity) * h;
            state.dotX += state.dotVelocity * h;
          }
          state.dotAlpha += (1 - state.dotAlpha) * (1 - Math.exp(-dt / 0.1));
          if (Math.abs(state.dotX - center) > 0.05 || Math.abs(state.dotVelocity) > 0.5 || state.dotAlpha < 0.999) {
            busy = true;
          }
        }
        const pull = clamp(Math.abs(state.dotVelocity) / 700, 0, 2.2);
        dot.style.transform = `translate3d(${state.dotX}px, 0, 0) scaleX(${1 + pull})`;
        dot.style.opacity = `${state.dotAlpha}`;

        if (busy) raf = requestAnimationFrame(tick);
      }

      function wake() {
        if (!raf) {
          last = 0;
          raf = requestAnimationFrame(tick);
        }
      }

      slotEls.forEach((slot, i) => {
        slot.addEventListener('pointerenter', e => {
          if (e.pointerType === 'touch') return;
          state.hover = i;
          sync();
        });
      });

      track.addEventListener('pointerleave', () => {
        state.hover = -1;
        sync();
      });

      const mark = logoSpan.querySelector('.pill-nav__mark');
      logoSpan.querySelector('.pill-nav__logo-link').addEventListener('pointerenter', e => {
        if (e.pointerType === 'touch' || mark.getAnimations().length) return;
        mark.animate([{ transform: 'rotate(0deg)' }, { transform: 'rotate(360deg)' }], {
          duration: 900,
          easing: 'cubic-bezier(0.65, 0, 0.25, 1)'
        });
      });

      measure();
      sync();
      wake();
      window.addEventListener('resize', () => { measure(); wake(); });
      document.fonts?.ready?.then(() => { measure(); wake(); });

      // Intro animation
      if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        logoSpan.animate([{ opacity: 0, transform: 'scale(0.6)' }, { opacity: 1, transform: 'scale(1)' }], {
          duration: 700, easing: 'cubic-bezier(0.34, 1.56, 0.64, 1)', fill: 'backwards'
        });
        const w = bar.offsetWidth, h = bar.offsetHeight;
        bar.animate([
          { clipPath: `inset(0px ${Math.max(0, w - h)}px 0px 0px round ${h / 2}px)` },
          { clipPath: `inset(0px 0px 0px 0px round ${h / 2}px)` }
        ], { duration: 760, delay: 90, easing: EASE_OUT, fill: 'backwards' });
        slotEls.forEach((slot, i) => {
          slot.animate([{ opacity: 0, transform: 'translateX(-10px)' }, { opacity: 1, transform: 'translateX(0)' }], {
            duration: 560, delay: 200 + i * 50, easing: EASE_OUT, fill: 'backwards'
          });
        });
      }
    })();
  </script>

  <!-- JALANKAN MOLTEN METAL -->
  <script src="moltenmetal.js"></script>
  <script>
    initMoltenMetal(document.getElementById('molten-bg'), {
      colors: ["#5227FF", "#FF9FFC"],
      coreColor: "#FFFFFF",
      speed: 0.35,
      scale: 4,
      detail: 3,
      glow: 1.6,
      thickness: 1,
      haze: 0.75,
      mouseInteraction: true,
      flareOnClick: true,
      lightMode: false,
      swirl: 1,
      turbulence: 0.2,
      brightness: 1.3,
      colorMode: "molten",
      rotation: 0,
      offsetX: 0,
      offsetY: 0,
      grain: 0.05,
      opacity: 1,
      drift: 0.3,
      intro: true,
      mouseStrength: 0.5,
      paused: false
    });
  </script>

</body>
</html>