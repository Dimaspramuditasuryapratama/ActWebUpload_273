<?php
header('Content-Type: application/json');

$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

/* ═══════════════════════════════════════
   ACTION: upload
═══════════════════════════════════════ */
if ($action === 'upload') {
    if (!isset($_FILES['file'])) {
        echo json_encode(['success' => false, 'message' => 'Tidak ada file yang dikirim.']);
        exit;
    }

    $file        = $_FILES['file'];
    $allowedMime = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    $maxSize     = 500 * 1024; // 500 KB

    // Validasi tipe
    if (!in_array($file['type'], $allowedMime)) {
        echo json_encode(['success' => false, 'message' => 'Format tidak didukung. Gunakan JPG, JPEG, PNG, atau GIF.']);
        exit;
    }

    // Validasi ukuran
    if ($file['size'] > $maxSize) {
        echo json_encode(['success' => false, 'message' => 'Ukuran file melebihi 500KB. Ukuran Anda: ' . round($file['size'] / 1024, 1) . ' KB.']);
        exit;
    }

    // Validasi ekstensi
    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed  = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($ext, $allowed)) {
        echo json_encode(['success' => false, 'message' => 'Ekstensi file tidak diizinkan.']);
        exit;
    }

    // Simpan file
    $newName = uniqid('img_', true) . '.' . $ext;
    $dest    = $uploadDir . $newName;

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        echo json_encode([
            'success' => true,
            'message' => 'File berhasil diunggah!',
            'file'    => [
                'original' => $file['name'],
                'stored'   => $newName,
                'size'     => $file['size'],
                'type'     => strtoupper($ext),
                'url'      => 'uploads/' . $newName,
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan file ke server.']);
    }
    exit;
}

/* ═══════════════════════════════════════
   ACTION: list
═══════════════════════════════════════ */
if ($action === 'list') {
    $files      = [];
    $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];

    foreach (glob($uploadDir . '*') as $path) {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt)) continue;

        $files[] = [
            'stored'   => basename($path),
            'size'     => filesize($path),
            'type'     => strtoupper($ext),
            'url'      => 'uploads/' . basename($path),
            'uploaded' => date('d/m/Y H:i', filemtime($path)),
        ];
    }

    // Urutkan terbaru
    usort($files, fn($a, $b) => filemtime($uploadDir . $b['stored']) <=> filemtime($uploadDir . $a['stored']));

    echo json_encode(['success' => true, 'files' => $files]);
    exit;
}

/* ═══════════════════════════════════════
   ACTION: delete
═══════════════════════════════════════ */
if ($action === 'delete') {
    $filename = basename($_POST['filename'] ?? '');
    $path     = $uploadDir . $filename;

    if ($filename && file_exists($path)) {
        unlink($path);
        echo json_encode(['success' => true, 'message' => 'File berhasil dihapus.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'File tidak ditemukan.']);
    }
    exit;
}

/* ═══════════════════════════════════════
   DEFAULT
═══════════════════════════════════════ */
echo json_encode(['success' => false, 'message' => 'Aksi tidak dikenal.']);
