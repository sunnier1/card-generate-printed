<?php
require __DIR__ . '/vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$conn = new mysqli("localhost", "root", "", "antrian");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if (isset($_POST['import'])) {

    $fileName = $_FILES['file']['tmp_name'];

    $spreadsheet = IOFactory::load($fileName);
    $sheetData = $spreadsheet->getActiveSheet()->toArray(); // ✅ BENAR

    // Mulai dari baris ke-2 (index 1) agar header tidak ikut
    for ($i = 1; $i < count($sheetData); $i++) {

        $row = $sheetData[$i];

        $nomor         = trim($row[0] ?? '');
        $nama          = trim($row[1] ?? '');
        $nik           = trim($row[2] ?? '');
        $tempat_lahir  = trim($row[3] ?? '');
        $jk = trim($row[4] ?? '');
        $alamat        = trim($row[5] ?? '');
        $rtrw         = trim($row[6] ?? '');

        // 🚫 Lewati baris kosong
        if ($nama == '' && $nik == '' && $nomor == '') {
            continue;
        }

        // 🚫 Lewati jika NIK kosong (biar tidak duplicate '')
        if ($nik == '') {
            continue;
        }

        $stmt = $conn->prepare("INSERT INTO sbk
            (nomor, nama, nik, tempat_lahir, jk, alamat, rtrw)
            VALUES (?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("sssssss",
            $nomor,
            $nama,
            $nik,
            $tempat_lahir,
            $jk,
            $alamat,
            $rtrw
        );

        $stmt->execute();
    }

    echo "<script>alert('Import data berhasil!'); window.location='kartu-sbk.php';</script>";
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Import Data Customer</title>
</head>
<body>

<h2>Import Data Excel ke Database</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file" accept=".xls,.xlsx" required>
    <button type="submit" name="import">Import Data</button>
</form>

</body>
</html>