<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Daftar Berkas Terunggah</title>
  <link rel="stylesheet" href="styles.css"/>
</head>
<body>

<!-- Toast -->
<div id="toast-container"></div>

<!-- Download Confirm Modal -->
<div class="overlay" id="dlOverlay">
  <div class="modal">
    <h3>⬇ Konfirmasi Unduh</h3>
    <img id="dlImg" src="" alt="preview"/>
    <div class="meta">
      Nama file: <span id="dlName"></span><br/>
      Ukuran: <span id="dlSize"></span><br/>
      Tipe: <span id="dlType"></span>
    </div>
    <div class="modal-btns">
      <button class="btn btn-secondary" onclick="closeModal()">Batal</button>
      <button class="btn btn-success" onclick="confirmDownload()">⬇ Unduh Sekarang</button>
    </div>
  </div>
</div>

<!-- Header -->
<div style="text-align:center;width:100%;max-width:860px;">
  <div style="display:inline-flex;align-items:center;gap:6px;background:#dbeafe;color:#2563eb;
              font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;
              padding:4px 14px;border-radius:999px;margin-bottom:10px;">
    📂 Manajemen Berkas
  </div>
  <h2 style="font-size:24px;font-weight:800;color:#1e293b;margin-bottom:4px;">Daftar Berkas Terunggah</h2>
  <p class="subtitle">Kelola semua gambar yang telah diunggah</p>
</div>

<!-- Stats -->
<div class="stats-row" id="statsRow">
  <div class="stat-card"><div class="val" id="statCount">—</div><div class="lbl">Total Berkas</div></div>
  <div class="stat-card"><div class="val" id="statSize">—</div><div class="lbl">Total Ukuran</div></div>
  <div class="stat-card"><div class="val" id="statTypes">—</div><div class="lbl">Format</div></div>
</div>

<!-- File List Card -->
<div class="container wide">
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <h2 style="margin:0;">📋 Daftar Berkas</h2>
    <a href="index.html" class="btn btn-primary" style="width:auto;padding:10px 20px;font-size:13px;">
      ⬆ Unggah File Baru
    </a>
  </div>

  <div id="fileList">
    <div class="empty-state"><div class="icon">⏳</div><p>Memuat data…</p></div>
  </div>
</div>

<script>
  let currentDl = null;

  /* ── Load file list ─────────────────── */
  async function loadFiles() {
    try {
      const res  = await fetch('upload.php?action=list');
      const data = await res.json();

      if (!data.success || data.files.length === 0) {
        document.getElementById('fileList').innerHTML =
          `<div class="empty-state">
            <div class="icon">🗂️</div>
            <p>Belum ada berkas yang diunggah.</p>
          </div>`;
        document.getElementById('statCount').textContent = '0';
        document.getElementById('statSize').textContent  = '0 KB';
        document.getElementById('statTypes').textContent = '—';
        return;
      }

      const files     = data.files;
      const totalSize = files.reduce((a, f) => a + f.size, 0);
      const types     = [...new Set(files.map(f => f.type))].join(', ');

      document.getElementById('statCount').textContent = files.length;
      document.getElementById('statSize').textContent  = fmtSize(totalSize);
      document.getElementById('statTypes').textContent = types;

      const rows = files.map(f => `
        <tr>
          <td><img class="thumb" src="${f.url}" alt="${f.stored}" onerror="this.src='data:image/svg+xml,<svg xmlns=\\'http://www.w3.org/2000/svg\\'><rect width=\\'48\\' height=\\'48\\' fill=\\'%23f1f5f9\\'/></svg>'"/></td>
          <td>
            <div style="font-weight:700;font-size:13px;max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${f.stored}</div>
            <div style="font-size:11px;color:#94a3b8;margin-top:2px;">${f.uploaded ?? ''}</div>
          </td>
          <td><span class="type-badge">${f.type}</span></td>
          <td>${fmtSize(f.size)}</td>
          <td>
            <div class="actions-cell">
              <button class="btn btn-success" onclick="openDownload('${f.url}','${f.stored}',${f.size},'${f.type}')">
                ⬇ Unduh
              </button>
              <button class="btn btn-danger" onclick="deleteFile('${f.stored}')">
                🗑 Hapus
              </button>
            </div>
          </td>
        </tr>
      `).join('');

      document.getElementById('fileList').innerHTML = `
        <div style="overflow-x:auto;">
          <table class="file-table">
            <thead>
              <tr>
                <th>Pratinjau</th>
                <th>Nama Berkas</th>
                <th>Tipe</th>
                <th>Ukuran</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>${rows}</tbody>
          </table>
        </div>
      `;
    } catch {
      document.getElementById('fileList').innerHTML =
        '<div class="empty-state"><div class="icon">⚠️</div><p>Gagal memuat data dari server.</p></div>';
    }
  }

  /* ── Delete ─────────────────────────── */
  async function deleteFile(stored) {
    if (!confirm('Hapus berkas "' + stored + '"?')) return;
    const fd = new FormData();
    fd.append('action', 'delete');
    fd.append('filename', stored);

    try {
      const res  = await fetch('upload.php', { method:'POST', body: fd });
      const data = await res.json();
      toast(data.success ? 'success' : 'error', (data.success ? '🗑 ' : '✗ ') + data.message);
      if (data.success) loadFiles();
    } catch {
      toast('error', '✗ Gagal terhubung ke server.');
    }
  }

  /* ── Download modal ─────────────────── */
  function openDownload(url, name, size, type) {
    currentDl = { url, name };
    document.getElementById('dlImg').src   = url;
    document.getElementById('dlName').textContent = name;
    document.getElementById('dlSize').textContent = fmtSize(size);
    document.getElementById('dlType').textContent = type;
    document.getElementById('dlOverlay').classList.add('show');
  }

  function closeModal() {
    document.getElementById('dlOverlay').classList.remove('show');
    currentDl = null;
  }

  function confirmDownload() {
    if (!currentDl) return;
    const a = document.createElement('a');
    a.href     = currentDl.url;
    a.download = currentDl.name;
    a.click();
    toast('info', '⬇ Mengunduh ' + currentDl.name);
    closeModal();
  }

  document.getElementById('dlOverlay').addEventListener('click', e => {
    if (e.target === document.getElementById('dlOverlay')) closeModal();
  });

  /* ── Toast ──────────────────────────── */
  function toast(type, msg) {
    const c  = document.getElementById('toast-container');
    const el = document.createElement('div');
    el.className   = 'toast ' + type;
    el.textContent = msg;
    c.appendChild(el);
    setTimeout(() => {
      el.style.animation = 'slideOut .3s ease both';
      setTimeout(() => el.remove(), 300);
    }, 3200);
  }

  function fmtSize(b) {
    if (b < 1024) return b + ' B';
    if (b < 1024*1024) return (b/1024).toFixed(1) + ' KB';
    return (b/1024/1024).toFixed(2) + ' MB';
  }

  loadFiles();
</script>
</body>
</html>
