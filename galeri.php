<?php
include 'koneksi.php';

$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) {
  mkdir($uploadDir, 0777, true);
}

$pesan = '';
$tipePesan = '';

// ================= HAPUS DATA =================
if (isset($_GET['hapus'])) {
  $id = (int) $_GET['hapus'];
  $q = mysqli_query($conn, "SELECT file_path FROM galeri WHERE id = $id");
  if ($row = mysqli_fetch_assoc($q)) {
    if (!empty($row['file_path']) && file_exists($row['file_path']) && strpos($row['file_path'], 'uploads/') === 0) {
      unlink($row['file_path']);
    }
    mysqli_query($conn, "DELETE FROM galeri WHERE id = $id");
    $pesan = 'Item berhasil dihapus.';
    $tipePesan = 'sukses';
  }
}

// ================= TAMBAH / EDIT DATA =================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_galeri'])) {
  $id    = isset($_POST['id']) ? (int) $_POST['id'] : 0;
  $judul = mysqli_real_escape_string($conn, trim($_POST['judul']));
  $link  = mysqli_real_escape_string($conn, trim($_POST['link'] ?? ''));

  $allowedImg = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
  $allowedVid = ['mp4', 'webm', 'mov', 'ogg'];
  $allowedAll = array_merge($allowedImg, $allowedVid);

  $filePathBaru = '';
  $tipeBaru = '';
  $adaUpload = isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK;

  if ($adaUpload) {
    $ext = strtolower(pathinfo($_FILES['media']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedAll)) {
      $pesan = 'Format file tidak didukung! Gunakan JPG, PNG, WEBP, GIF, MP4, WEBM, atau MOV.';
      $tipePesan = 'error';
    } else {
      $tipeBaru = in_array($ext, $allowedVid) ? 'video' : 'gambar';
      $namaFile = time() . '_' . uniqid() . '.' . $ext;
      $tujuan = $uploadDir . $namaFile;
      if (move_uploaded_file($_FILES['media']['tmp_name'], $tujuan)) {
        $filePathBaru = mysqli_real_escape_string($conn, $tujuan);
      } else {
        $pesan = 'Gagal mengunggah file ke folder uploads/.';
        $tipePesan = 'error';
      }
    }
  }

  if ($tipePesan !== 'error') {
    if ($id > 0) {
      // MODE EDIT
      if ($adaUpload && $filePathBaru !== '') {
        $qLama = mysqli_query($conn, "SELECT file_path FROM galeri WHERE id = $id");
        if ($lama = mysqli_fetch_assoc($qLama)) {
          if (!empty($lama['file_path']) && file_exists($lama['file_path']) && strpos($lama['file_path'], 'uploads/') === 0) {
            unlink($lama['file_path']);
          }
        }
        mysqli_query($conn, "UPDATE galeri SET judul='$judul', tipe='$tipeBaru', file_path='$filePathBaru', link='$link' WHERE id=$id");
      } else {
        mysqli_query($conn, "UPDATE galeri SET judul='$judul', link='$link' WHERE id=$id");
      }
      $pesan = 'Data galeri berhasil diperbarui!';
      $tipePesan = 'sukses';
    } else {
      // MODE TAMBAH
      if ($filePathBaru === '') {
        $pesan = 'Pilih file foto atau video terlebih dahulu.';
        $tipePesan = 'error';
      } else {
        mysqli_query($conn, "INSERT INTO galeri (judul, tipe, file_path, link) VALUES ('$judul', '$tipeBaru', '$filePathBaru', '$link')");
        $pesan = 'Foto/Video berhasil ditambahkan ke galeri!';
        $tipePesan = 'sukses';
      }
    }
  }
}

// ================= AMBIL DATA DARI DATABASE =================
$qGaleri = mysqli_query($conn, "SELECT * FROM galeri ORDER BY id DESC");
$dataGaleri = [];
while ($row = mysqli_fetch_assoc($qGaleri)) {
  $dataGaleri[] = $row;
}

// Data untuk Drift Wall (pakai data DB, kalau masih kosong tampilkan contoh bawaan)
$wallItems = [];
if (count($dataGaleri) > 0) {
  foreach ($dataGaleri as $g) {
    $wallItems[] = [
      'image' => $g['file_path'],
      'title' => $g['judul'],
      'tipe'  => $g['tipe'],
      'href'  => $g['link']
    ];
  }
} else {
  $wallItems = [
    ["image" => "https://picsum.photos/id/1015/600/400", "title" => "Web Admisi IKOPIN University", "tipe" => "gambar", "href" => ""],
    ["image" => "https://picsum.photos/id/1025/600/400", "title" => "Admin Server IKOPIN", "tipe" => "gambar", "href" => ""],
    ["image" => "https://picsum.photos/id/1039/600/400", "title" => "Web Penjualan Motor Custom", "tipe" => "gambar", "href" => ""],
    ["image" => "https://picsum.photos/id/1043/600/400", "title" => "Pembayaran Sekolah Online", "tipe" => "gambar", "href" => ""],
    ["image" => "https://picsum.photos/id/1044/600/400", "title" => "Pendaftaran Al-Falah 2 Nagreg", "tipe" => "gambar", "href" => ""],
    ["image" => "https://picsum.photos/id/1050/600/400", "title" => "Game Edukasi Tajwid Web", "tipe" => "gambar", "href" => ""],
    ["image" => "https://picsum.photos/id/1062/600/400", "title" => "Dashboard Database MySQL", "tipe" => "gambar", "href" => ""],
    ["image" => "https://picsum.photos/id/1069/600/400", "title" => "Monitoring Server & Jaringan", "tipe" => "gambar", "href" => ""],
    ["image" => "https://picsum.photos/id/1074/600/400", "title" => "Tampilan Katalog Motor", "tipe" => "gambar", "href" => ""],
    ["image" => "https://picsum.photos/id/1080/600/400", "title" => "Form Pendaftaran Santri", "tipe" => "gambar", "href" => ""],
    ["image" => "https://picsum.photos/id/1084/600/400", "title" => "Antarmuka Game Tajwid", "tipe" => "gambar", "href" => ""],
    ["image" => "https://picsum.photos/id/106/600/400", "title" => "Pengembangan Sistem Web", "tipe" => "gambar", "href" => ""],
    ["image" => "https://picsum.photos/id/110/600/400", "title" => "Dokumentasi Project", "tipe" => "gambar", "href" => ""],
    ["image" => "https://picsum.photos/id/133/600/400", "title" => "Preview Aplikasi", "tipe" => "gambar", "href" => ""],
    ["image" => "https://picsum.photos/id/164/600/400", "title" => "Arsip Karya", "tipe" => "gambar", "href" => ""]
  ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Galeri &amp; Bukti Project | Jawahir Naufal W</title>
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
      --border: rgba(255, 255, 255, 0.18);
      --border-hover: rgba(255, 255, 255, 0.55);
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

    /* ================= HEADER HALAMAN ================= */
    .page-header {
      text-align: center;
      padding: 3.5rem 1.5rem 2rem;
      max-width: 760px;
      margin: 0 auto;
    }

    .page-header span {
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
      margin-bottom: 0.8rem;
    }

    .page-header h1 {
      font-size: clamp(2rem, 4vw, 2.8rem);
      color: var(--text);
      margin-bottom: 0.6rem;
    }

    .page-header p {
      color: var(--text-muted);
      font-size: 1rem;
      margin-bottom: 1.4rem;
    }

    .btn-action {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      background: #ffffff;
      color: #050507;
      border: none;
      padding: 0.65rem 1.4rem;
      border-radius: 999px;
      font-weight: 600;
      font-size: 0.92rem;
      cursor: pointer;
      transition: transform 0.2s, opacity 0.2s;
    }

    .btn-action:hover {
      transform: translateY(-2px);
      opacity: 0.9;
    }

    .alert {
      max-width: 900px;
      margin: 0 auto 1.5rem;
      padding: 0.85rem 1.2rem;
      border-radius: 10px;
      font-size: 0.92rem;
      text-align: center;
    }

    .alert.sukses {
      background: rgba(34, 197, 94, 0.16);
      border: 1px solid rgba(34, 197, 94, 0.5);
      color: #86efac;
    }

    .alert.error {
      background: rgba(239, 68, 68, 0.16);
      border: 1px solid rgba(239, 68, 68, 0.5);
      color: #fca5a5;
    }

    /* ================= DRIFT WALL CSS ================= */
    .wall-wrapper {
      width: 100%;
      max-width: 1400px;
      height: 600px;
      margin: 0 auto 3.5rem;
      position: relative;
      border-top: 1px solid var(--border);
      border-bottom: 1px solid var(--border);
    }

    .drift-wall {
      position: relative;
      width: 100%;
      height: 100%;
      overflow: hidden;
      perspective: var(--dw-perspective, 1200px);
      perspective-origin: 50% 50%;
      --dw-tile-w: 200px;
      --dw-tile-h: 132px;
      --dw-gap: 18px;
      --dw-radius: 14px;
      --dw-lift: 64px;
      --dw-dim: 0.55;
      --dw-gray: 0;
      --dw-overlay: #0b0b0c;
      --dw-edge: 40%;
      -webkit-mask-image:
        radial-gradient(ellipse 78% 82% at 50% 46%, #000 var(--dw-edge), transparent 100%),
        linear-gradient(to top, #000 var(--dw-edge), transparent 100%);
      -webkit-mask-composite: source-in;
      mask-image:
        radial-gradient(ellipse 78% 82% at 50% 46%, #000 var(--dw-edge), transparent 100%),
        linear-gradient(to top, #000 var(--dw-edge), transparent 100%);
      mask-composite: intersect;
    }

    .drift-wall__plane {
      position: absolute;
      top: 50%;
      left: 50%;
      display: flex;
      flex-direction: row;
      transform-style: preserve-3d;
      cursor: pointer;
      transform-origin: 50% 50%;
      will-change: transform;
    }

    .drift-wall__col {
      position: relative;
      width: calc(var(--dw-tile-w) + var(--dw-gap));
      transform-style: preserve-3d;
    }

    .drift-wall__track {
      display: flex;
      flex-direction: column;
      will-change: transform;
      transform-style: preserve-3d;
    }

    .drift-wall__tile {
      position: relative;
      display: block;
      width: 100%;
      height: calc(var(--dw-tile-h) + var(--dw-gap));
      flex: 0 0 auto;
      outline: none;
      transform-style: preserve-3d;
    }

    .drift-wall__inner {
      position: absolute;
      inset: calc(var(--dw-gap) / 2);
      display: block;
      border-radius: var(--dw-radius);
      overflow: hidden;
      background: #0b0b12;
      opacity: var(--dw-dim);
      transform: translateZ(0);
      pointer-events: none;
      transition:
        transform 0.42s cubic-bezier(0.22, 1, 0.36, 1),
        opacity 0.42s cubic-bezier(0.22, 1, 0.36, 1),
        box-shadow 0.42s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .drift-wall__tile img,
    .drift-wall__tile video {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      filter: grayscale(var(--dw-gray)) saturate(0.92);
      transition: filter 0.42s cubic-bezier(0.22, 1, 0.36, 1);
      user-select: none;
      -webkit-user-drag: none;
    }

    .drift-wall__overlay {
      position: absolute;
      inset: 0;
      background: var(--dw-overlay);
      opacity: 0.42;
      pointer-events: none;
      transition: opacity 0.42s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .drift-wall__tile.is-active .drift-wall__inner,
    .drift-wall__tile:focus-visible .drift-wall__inner {
      opacity: 1;
      transform: translateZ(var(--dw-lift));
      box-shadow: 0 24px 60px -18px rgba(0, 0, 0, 0.7);
    }

    .drift-wall__tile.is-active img,
    .drift-wall__tile.is-active video,
    .drift-wall__tile:focus-visible img,
    .drift-wall__tile:focus-visible video {
      filter: grayscale(0) saturate(1.05);
    }

    .drift-wall__tile.is-active .drift-wall__overlay,
    .drift-wall__tile:focus-visible .drift-wall__overlay {
      opacity: 0;
    }

    .drift-wall__tile:focus-visible .drift-wall__inner {
      box-shadow:
        0 24px 60px -18px rgba(0, 0, 0, 0.7),
        0 0 0 2px rgba(255, 255, 255, 0.9);
    }

    /* ================= KELOLA GALERI (CRUD) ================= */
    .manage-section {
      max-width: 1180px;
      width: 100%;
      margin: 0 auto 4rem;
      padding: 0 1.5rem;
    }

    .manage-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
      gap: 1rem;
    }

    .manage-header h2 { font-size: 1.4rem; }

    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 1.3rem;
    }

    .gallery-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 14px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: border-color 0.2s, transform 0.2s;
    }

    .gallery-card:hover {
      border-color: var(--border-hover);
      transform: translateY(-2px);
    }

    .media-box {
      position: relative;
      width: 100%;
      height: 170px;
      background: #0d0d12;
      cursor: pointer;
      overflow: hidden;
    }

    .media-box img,
    .media-box video {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .badge-tipe {
      position: absolute;
      top: 10px;
      left: 10px;
      background: rgba(5, 5, 7, 0.78);
      border: 1px solid var(--border);
      color: #fff;
      font-size: 0.72rem;
      padding: 0.2rem 0.6rem;
      border-radius: 999px;
      text-transform: uppercase;
      font-weight: 600;
    }

    .card-body {
      padding: 1rem;
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 0.8rem;
    }

    .card-body h3 {
      font-size: 1rem;
      color: var(--text);
      word-break: break-word;
    }

    .card-actions {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
    }

    .btn-sm {
      flex: 1;
      text-align: center;
      padding: 0.42rem 0.6rem;
      border-radius: 8px;
      font-size: 0.82rem;
      font-weight: 600;
      border: 1px solid var(--border);
      background: transparent;
      color: var(--text);
      text-decoration: none;
      cursor: pointer;
      transition: background 0.2s;
    }

    .btn-sm:hover { background: rgba(255, 255, 255, 0.12); }
    .btn-sm.hapus { border-color: rgba(239, 68, 68, 0.45); color: #fca5a5; }
    .btn-sm.hapus:hover { background: rgba(239, 68, 68, 0.18); }

    /* ================= MODAL FORM & PREVIEW ================= */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.78);
      backdrop-filter: blur(8px);
      z-index: 2000;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }

    .modal-backdrop.show { display: flex; }

    .modal-box {
      background: #101016;
      border: 1px solid var(--border);
      border-radius: 16px;
      width: 100%;
      max-width: 480px;
      padding: 1.8rem;
      position: relative;
    }

    .modal-box.preview-box { max-width: 820px; padding: 1rem; }
    .modal-box h3 { margin-bottom: 1.2rem; font-size: 1.25rem; }

    .modal-close {
      position: absolute;
      top: 14px;
      right: 16px;
      background: none;
      border: none;
      color: var(--text-muted);
      font-size: 1.4rem;
      cursor: pointer;
    }

    .modal-close:hover { color: #fff; }

    .form-group { margin-bottom: 1rem; }
    .form-group label { display: block; font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 0.35rem; }
    .form-group input[type="text"],
    .form-group input[type="url"],
    .form-group input[type="file"] {
      width: 100%;
      padding: 0.6rem 0.85rem;
      border-radius: 8px;
      border: 1px solid var(--border);
      background: #07070a;
      color: #fff;
      font-size: 0.92rem;
    }

    .form-hint { font-size: 0.76rem; color: var(--text-muted); margin-top: 0.3rem; }

    .preview-content img,
    .preview-content video {
      width: 100%;
      max-height: 75vh;
      object-fit: contain;
      border-radius: 10px;
      background: #000;
    }

    /* ================= FOOTER ================= */
    footer {
      margin-top: auto;
      text-align: center;
      padding: 2rem;
      border-top: 1px solid var(--border);
      color: var(--text-muted);
      font-size: 0.9rem;
      background: rgba(5, 5, 7, 0.85);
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
      .wall-wrapper { height: 480px; }
    }

    @media (prefers-reduced-motion: reduce) {
      .drift-wall__plane,
      .drift-wall__track {
        will-change: auto;
      }
    }
  </style>
</head>
<body>

  <!-- NAVBAR PILLNAV (REACT -> VANILLA JS) -->
  <div class="pill-nav-wrapper" id="pill-nav-root"></div>

  <!-- HEADER -->
  <header class="page-header">
    <span>Dokumentasi</span>
    <h1>Galeri &amp; Bukti Project</h1>
    <p>Arahkan kursor ke salah satu gambar untuk menyorot dan menghentikan sementara kolom tersebut.</p>
    <button class="btn-action" onclick="bukaModalTambah()">+ Tambah Foto / Video</button>
  </header>

  <?php if ($pesan !== '') : ?>
    <div class="alert <?= $tipePesan; ?>"><?= htmlspecialchars($pesan); ?></div>
  <?php endif; ?>

  <!-- DRIFT WALL -->
  <div class="wall-wrapper">
    <div id="drift-wall-root" class="drift-wall" role="group" aria-label="Drifting wall of tiles"></div>
  </div>

  <!-- DAFTAR KELOLA GALERI (EDIT & HAPUS) -->
  <section class="manage-section">
    <div class="manage-header">
      <h2>Kelola Galeri (<?= count($dataGaleri); ?> Item)</h2>
      <button class="btn-action" onclick="bukaModalTambah()">+ Upload Baru</button>
    </div>

    <?php if (count($dataGaleri) === 0) : ?>
      <p style="color: var(--text-muted); text-align: center; padding: 2rem 0;">Belum ada foto atau video yang diunggah. Klik tombol <strong>+ Tambah Foto / Video</strong> di atas.</p>
    <?php else : ?>
      <div class="gallery-grid">
        <?php foreach ($dataGaleri as $item) : ?>
          <div class="gallery-card">
            <div class="media-box" onclick='bukaPreview(<?= json_encode($item["file_path"]); ?>, <?= json_encode($item["tipe"]); ?>, <?= json_encode($item["judul"]); ?>)'>
              <span class="badge-tipe"><?= $item['tipe'] === 'video' ? 'Video' : 'Foto'; ?></span>
              <?php if ($item['tipe'] === 'video') : ?>
                <video src="<?= htmlspecialchars($item['file_path']); ?>" muted loop onmouseover="this.play()" onmouseout="this.pause()"></video>
              <?php else : ?>
                <img src="<?= htmlspecialchars($item['file_path']); ?>" alt="<?= htmlspecialchars($item['judul']); ?>">
              <?php endif; ?>
            </div>
            <div class="card-body">
              <h3><?= htmlspecialchars($item['judul']); ?></h3>
              <div class="card-actions">
                <?php if (!empty($item['link'])) : ?>
                  <a href="<?= htmlspecialchars($item['link']); ?>" target="_blank" class="btn-sm">Link</a>
                <?php endif; ?>
                <button class="btn-sm" onclick='bukaModalEdit(<?= (int)$item["id"]; ?>, <?= json_encode($item["judul"]); ?>, <?= json_encode($item["link"]); ?>)'>Edit</button>
                <a href="galeri.php?hapus=<?= (int)$item['id']; ?>" class="btn-sm hapus" onclick="return confirm('Yakin ingin menghapus item ini?')">Hapus</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <!-- MODAL TAMBAH / EDIT -->
  <div class="modal-backdrop" id="modalForm">
    <div class="modal-box">
      <button class="modal-close" onclick="tutupModal('modalForm')">&times;</button>
      <h3 id="modalTitle">Tambah Foto / Video</h3>
      <form action="galeri.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" id="inputId" value="0">
        <div class="form-group">
          <label for="inputJudul">Judul / Keterangan</label>
          <input type="text" name="judul" id="inputJudul" placeholder="Contoh: Demo Web IKOPIN" required>
        </div>
        <div class="form-group">
          <label for="inputLink">Link Project (Opsional)</label>
          <input type="url" name="link" id="inputLink" placeholder="https://...">
        </div>
        <div class="form-group">
          <label for="inputMedia">File Foto atau Video</label>
          <input type="file" name="media" id="inputMedia" accept="image/*,video/*">
          <div class="form-hint" id="fileHint">Format: JPG, PNG, WEBP, GIF, MP4, WEBM, MOV.</div>
        </div>
        <button type="submit" name="simpan_galeri" class="btn-action" style="width: 100%; justify-content: center;">Simpan</button>
      </form>
    </div>
  </div>

  <!-- MODAL PREVIEW -->
  <div class="modal-backdrop" id="modalPreview" onclick="tutupModal('modalPreview')">
    <div class="modal-box preview-box" onclick="event.stopPropagation()">
      <button class="modal-close" onclick="tutupModal('modalPreview')">&times;</button>
      <h3 id="previewTitle" style="padding: 0.25rem 2rem 0.75rem 0.25rem; font-size: 1.05rem;"></h3>
      <div class="preview-content" id="previewContent"></div>
    </div>
  </div>

  <footer>
    <p>&copy; 2026 Jawahir Naufal W. Dibangun dengan PHP &amp; MySQL.</p>
  </footer>

  <!-- SCRIPT MODAL CRUD -->
  <script>
    function bukaModalTambah() {
      document.getElementById('modalTitle').textContent = 'Tambah Foto / Video';
      document.getElementById('inputId').value = '0';
      document.getElementById('inputJudul').value = '';
      document.getElementById('inputLink').value = '';
      document.getElementById('inputMedia').value = '';
      document.getElementById('inputMedia').required = true;
      document.getElementById('fileHint').textContent = 'Wajib pilih file. Format: JPG, PNG, WEBP, GIF, MP4, WEBM, MOV.';
      document.getElementById('modalForm').classList.add('show');
    }

    function bukaModalEdit(id, judul, link) {
      document.getElementById('modalTitle').textContent = 'Edit Item Galeri';
      document.getElementById('inputId').value = id;
      document.getElementById('inputJudul').value = judul;
      document.getElementById('inputLink').value = link || '';
      document.getElementById('inputMedia').value = '';
      document.getElementById('inputMedia').required = false;
      document.getElementById('fileHint').textContent = 'Kosongkan jika tidak ingin mengganti foto/video.';
      document.getElementById('modalForm').classList.add('show');
    }

    function bukaPreview(src, tipe, judul) {
      document.getElementById('previewTitle').textContent = judul;
      const box = document.getElementById('previewContent');
      if (tipe === 'video') {
        box.innerHTML = `<video src="${src}" controls autoplay></video>`;
      } else {
        box.innerHTML = `<img src="${src}" alt="${judul}">`;
      }
      document.getElementById('modalPreview').classList.add('show');
    }

    function tutupModal(id) {
      document.getElementById(id).classList.remove('show');
      if (id === 'modalPreview') {
        document.getElementById('previewContent').innerHTML = '';
      }
    }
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
      const activeHref = 'galeri.php';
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

  <!-- SCRIPT DRIFT WALL (VANILLA JS - SUPPORT FOTO & VIDEO) -->
  <script>
    (function () {
      const items = <?= json_encode($wallItems, JSON_UNESCAPED_SLASHES); ?>;

      const config = {
        columns: 5,
        tileWidth: 200,
        tileHeight: 132,
        gap: 18,
        tilt: 16,
        turn: -14,
        perspective: 1200,
        depth: 120,
        speed: 42,
        direction: 'up',
        variance: 0.45,
        parallax: 0.6,
        lift: 64,
        fade: 0.6,
        dim: 0.55,
        overlayColor: '#0b0b0c',
        radius: 14,
        roll: 0,
        pauseOnHover: false,
        grayscale: false
      };

      const container = document.getElementById('drift-wall-root');
      if (!container) return;

      const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (reduced) container.classList.add('drift-wall--reduced');

      // Set CSS Variables
      container.style.setProperty('--dw-tile-w', config.tileWidth + 'px');
      container.style.setProperty('--dw-tile-h', config.tileHeight + 'px');
      container.style.setProperty('--dw-gap', config.gap + 'px');
      container.style.setProperty('--dw-radius', config.radius + 'px');
      container.style.setProperty('--dw-perspective', config.perspective + 'px');
      container.style.setProperty('--dw-lift', config.lift + 'px');
      container.style.setProperty('--dw-dim', config.dim);
      container.style.setProperty('--dw-gray', config.grayscale ? 1 : 0);
      container.style.setProperty('--dw-overlay', config.overlayColor);
      container.style.setProperty('--dw-edge', Math.max(0, (1 - config.fade) * 100) + '%');

      const columnFactor = (index, variance) => {
        const pseudo = ((index * 0.6180339887 + 0.35) % 1) * 2 - 1;
        return 1 + variance * pseudo;
      };

      // Bagi item ke kolom
      const columnItems = Array.from({ length: config.columns }, () => []);
      items.forEach((item, i) => columnItems[i % config.columns].push(item));
      for (let c = 0; c < columnItems.length; c++) {
        if (!columnItems[c].length) columnItems[c] = items.slice(0, 1);
      }

      const containerHeight = container.clientHeight || 600;
      const unit = config.tileHeight + config.gap;
      const columnMeta = columnItems.map(col => {
        const copyHeight = Math.max(unit, col.length * unit);
        const copies = Math.max(2, Math.ceil((containerHeight * 1.6) / copyHeight) + 1);
        return { copyHeight, copies };
      });

      const dirSign = config.direction === 'up' ? 1 : -1;
      const baseVelocities = columnItems.map((_, c) => {
        const altSign = c % 2 === 0 ? 1 : -1;
        return config.speed * columnFactor(c, config.variance) * dirSign * altSign;
      });

      const offsets = columnMeta.map((meta, c) => meta.copyHeight * ((c * 0.37) % 1));
      const velocities = columnItems.map(() => 0);

      // Build DOM
      const plane = document.createElement('div');
      plane.className = 'drift-wall__plane';
      const tracks = [];

      columnItems.forEach((col, c) => {
        const colDiv = document.createElement('div');
        colDiv.className = 'drift-wall__col';

        const track = document.createElement('div');
        track.className = 'drift-wall__track';
        tracks.push(track);

        for (let copyIndex = 0; copyIndex < columnMeta[c].copies; copyIndex++) {
          col.forEach((item, itemIndex) => {
            const id = `${c}-${copyIndex}-${itemIndex}`;
            const el = item.href ? document.createElement('a') : document.createElement('div');
            el.className = 'drift-wall__tile';
            el.dataset.tileId = id;
            el.dataset.col = c;
            if (item.href) {
              el.href = item.href;
              el.target = '_blank';
              el.rel = 'noreferrer noopener';
            } else {
              el.tabIndex = 0;
              el.setAttribute('role', 'button');
              el.setAttribute('aria-label', item.title || 'tile');
              el.addEventListener('click', () => bukaPreview(item.image, item.tipe || 'gambar', item.title || ''));
            }

            const inner = document.createElement('span');
            inner.className = 'drift-wall__inner';

            if (item.tipe === 'video') {
              const vid = document.createElement('video');
              vid.src = item.image;
              vid.muted = true;
              vid.loop = true;
              vid.autoplay = true;
              vid.playsInline = true;
              inner.appendChild(vid);
            } else {
              const img = document.createElement('img');
              img.src = item.image;
              img.alt = item.title || '';
              img.loading = 'lazy';
              img.decoding = 'async';
              img.draggable = false;
              inner.appendChild(img);
            }

            const overlay = document.createElement('span');
            overlay.className = 'drift-wall__overlay';
            overlay.setAttribute('aria-hidden', 'true');

            inner.appendChild(overlay);
            el.appendChild(inner);

            el.addEventListener('focus', () => activate(id, c));
            el.addEventListener('blur', release);

            track.appendChild(el);
          });
        }

        colDiv.appendChild(track);
        plane.appendChild(colDiv);
      });

      container.appendChild(plane);

      // Interaksi
      let hoveredCol = -1;
      let wallHovered = false;
      let activeId = null;
      let activeEl = null;
      const pointer = { x: 0, y: 0 };
      const pointerDamped = { x: 0, y: 0 };

      function activate(id, colIndex, tileEl) {
        if (activeEl) activeEl.classList.remove('is-active');
        activeId = id;
        hoveredCol = colIndex;
        activeEl = tileEl || container.querySelector(`[data-tile-id="${id}"]`);
        if (activeEl) activeEl.classList.add('is-active');
      }

      function release() {
        if (activeEl) activeEl.classList.remove('is-active');
        activeId = null;
        activeEl = null;
        hoveredCol = -1;
      }

      container.addEventListener('pointerenter', () => { wallHovered = true; });
      container.addEventListener('pointerleave', () => {
        wallHovered = false;
        pointer.x = 0;
        pointer.y = 0;
        release();
      });

      container.addEventListener('pointermove', e => {
        const rect = container.getBoundingClientRect();
        if (config.parallax > 0 && !reduced) {
          pointer.x = (e.clientX - rect.left) / rect.width - 0.5;
          pointer.y = (e.clientY - rect.top) / rect.height - 0.5;
        }
        const hit = document.elementFromPoint(e.clientX, e.clientY);
        const tile = hit && hit.closest ? hit.closest('[data-tile-id]') : null;
        if (!tile) return;
        const id = tile.dataset.tileId;
        if (id === activeId) return;
        activate(id, Number(tile.dataset.col), tile);
      });

      function applyPlaneTransform(px, py) {
        plane.style.transform =
          `translate(-50%, -50%) scale(1.18) ` +
          `rotateX(${config.tilt + py}deg) rotateY(${config.turn + px}deg) rotateZ(${config.roll}deg) ` +
          `translateZ(${-config.depth}px)`;
      }

      let lastTs = null;
      function animate(ts) {
        if (lastTs === null) lastTs = ts;
        const dt = Math.min(0.05, Math.max(0, ts - lastTs) / 1000);
        lastTs = ts;

        const maxTilt = config.parallax * 8;
        const targetX = pointer.x * maxTilt;
        const targetY = -pointer.y * maxTilt;
        const damp = 1 - Math.exp(-dt / 0.12);
        pointerDamped.x += (targetX - pointerDamped.x) * damp;
        pointerDamped.y += (targetY - pointerDamped.y) * damp;
        applyPlaneTransform(pointerDamped.x, pointerDamped.y);

        if (!reduced) {
          for (let c = 0; c < tracks.length; c++) {
            const meta = columnMeta[c];
            const paused = wallHovered && config.pauseOnHover;
            const factor = paused || hoveredCol === c ? 0 : 1;
            const target = baseVelocities[c] * factor;

            const ease = 1 - Math.exp(-dt / (target === 0 ? 0.16 : 0.28));
            velocities[c] += (target - velocities[c]) * ease;
            let next = offsets[c] + velocities[c] * dt;
            next = ((next % meta.copyHeight) + meta.copyHeight) % meta.copyHeight;
            offsets[c] = next;

            tracks[c].style.transform = `translate3d(0, ${-next}px, 0)`;
          }
        } else {
          for (let c = 0; c < tracks.length; c++) {
            tracks[c].style.transform = `translate3d(0, ${-offsets[c]}px, 0)`;
          }
        }

        requestAnimationFrame(animate);
      }

      requestAnimationFrame(animate);
    })();
  </script>

</body>
</html>