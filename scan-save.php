<?php
require_once 'connect.php';

$data = json_decode(file_get_contents("php://input"), true);
$kode = strtoupper(trim($data['kode'] ?? ''));
if ($kode === '') {
    echo json_encode(['status'=>false,'message'=>'Kode kosong']);
    exit;
}

/* =====================
DETEKSI PREFIX
===================== */
$prefix = substr($kode, 0, 2);

$pangkalanMap = [
    'PB' => 3, // Hariadi
    'SB' => 2  // Ofendi
];

if (!isset($pangkalanMap[$prefix])) {
    echo json_encode(['status'=>false,'message'=>'Kode tidak dikenali']);
    exit;
}

$pangkalan_id = $pangkalanMap[$prefix];

/* =====================
AMBIL TANGGAL AKTIF
===================== */
$stmt = $conn->prepare("
    SELECT tanggal_id 
    FROM tanggal_antrian
    WHERE pangkalan = ?
    AND tanggal_antrian >= CURDATE()
    ORDER BY tanggal_antrian ASC
    LIMIT 1
");
$stmt->execute([$pangkalan_id]);
$tgl = $stmt->fetch();

if (!$tgl) {
    echo json_encode(['status'=>false,'message'=>'Tidak ada jadwal hari ini']);
    exit;
}

/* =====================
SIMPAN SCAN
===================== */
try {
    $stmt = $conn->prepare("
        INSERT INTO scan_antrian
        (nomor_antrian, tanggal_id, pangkalan_id)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$kode, $tgl['tanggal_id'], $pangkalan_id]);

    echo json_encode([
        'status'=>true,
        'message'=>"✔ Scan tersimpan ($kode)"
    ]);

} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo json_encode([
            'status'=>false,
            'message'=>"⚠ Sudah discan hari ini"
        ]);
    } else {
        echo json_encode([
            'status'=>false,
            'message'=>"Gagal menyimpan"
        ]);
    }
}
