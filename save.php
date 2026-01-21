<?php
// simpan_foto.php

// Ambil data JSON yang dikirim melalui fetch
$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['image'])) {
    $img = $data['image'];
    
    // Hapus bagian header data:image/png;base64,
    $img = str_replace('data:image/png;base64,', '', $img);
    $img = str_replace(' ', '+', $img);
    
    // Decode base64 menjadi file gambar asli
    $fileData = base64_decode($img);
    
    // Buat nama file unik berdasarkan waktu
    $fileName = 'hasil/foto_' . date('Ymd_His') . '_' . uniqid() . '.png';
    
    // Simpan ke folder hasil
    if (file_put_contents($fileName, $fileData)) {
        echo json_encode(['status' => 'success', 'url' => $fileName]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan file.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan.']);
}
?>