<?php
require __DIR__ . '/vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$conn = new mysqli("localhost", "root", "", "list_customer");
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

        $nomor_antrian = trim($row[0] ?? '');
        $nama          = trim($row[1] ?? '');
        $nik           = trim($row[2] ?? '');
        $tempat_lahir  = trim($row[3] ?? '');
        $jenis_kelamin = trim($row[4] ?? '');
        $alamat        = trim($row[5] ?? '');
        $pekerjaan     = trim($row[6] ?? '');
        $rt_rw         = trim($row[7] ?? '');
        $nomor_KK      = trim($row[8] ?? '');

        // 🚫 Lewati baris kosong
        if ($nama == '' && $nik == '' && $nomor_antrian == '') {
            continue;
        }

        // 🚫 Lewati jika NIK kosong (biar tidak duplicate '')
        if ($nik == '') {
            continue;
        }

        $stmt = $conn->prepare("INSERT INTO lpg_data
            (nomor_antrian, nama, nik, tempat_lahir, jenis_kelamin, alamat, pekerjaan, rt_rw, nomor_KK)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("sssssssss",
            $nomor_antrian,
            $nama,
            $nik,
            $tempat_lahir,
            $jenis_kelamin,
            $alamat,
            $pekerjaan,
            $rt_rw,
            $nomor_KK
        );

        $stmt->execute();
    }

    header("Location:list-data.php?imported=1");
    exit;
}
?>


<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/style.css">
    <title>Import Data Customer</title>
</head>
<body>

<div class="container">
<h2>Import Data Excel</h2>

<div class="nav">
    <a href="list-data.php">📋 List Data</a>
    <a href="input-manual.php">➕ Input Manual</a>
</div>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file" required>
    <button name="import">📥 Import</button>
</form>
</div>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file" accept=".xls,.xlsx" required>
    <button type="submit" name="import">Import Data</button>
</form>
<div id="toast" class="toast"></div>
<script>
function showToast(msg,type='success'){
    let t=document.getElementById('toast');
    t.textContent=msg;
    t.className='toast show '+type;
    setTimeout(()=>t.className='toast',3000);
}
</script>

</body>
</html>