<?php
$conn = new mysqli("localhost", "root", "", "list_customer");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$success = $error = "";

if (isset($_POST['simpan'])) {

    $nomor_antrian = trim($_POST['nomor_antrian']);
    $nama          = trim($_POST['nama']);
    $nik           = trim($_POST['nik']);
    $tempat_lahir  = trim($_POST['tempat_lahir']);
    $jenis_kelamin = trim($_POST['jenis_kelamin']);
    $alamat        = trim($_POST['alamat']);
    $pekerjaan     = trim($_POST['pekerjaan']);
    $rt_rw         = trim($_POST['rt_rw']);
    $nomor_KK      = trim($_POST['nomor_KK']);

    try {
        $stmt = $conn->prepare("
            INSERT INTO lpg_data
            (nomor_antrian, nama, nik, tempat_lahir, jenis_kelamin, alamat, pekerjaan, rt_rw, nomor_KK)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "sssssssss",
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
        $success = "Data berhasil disimpan";
    } catch (mysqli_sql_exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Input Manual Data LPG</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>


<div class="container">
<h2>Input Manual Data LPG</h2>

<div class="nav">
    <a href="list-data.php">📋 List Data</a>
    <a href="input-import.php">📥 Import Excel</a>
</div>

<form method="POST">
    <input name="nomor_antrian" placeholder="Nomor Antrian">
    <input name="nama" placeholder="Nama" required>
    <input name="nik" placeholder="NIK (16 digit)" required>
    <input name="tempat_lahir" placeholder="Tempat Lahir">

    <select name="jenis_kelamin">
        <option value="">-- Jenis Kelamin --</option>
        <option>Laki-laki</option>
        <option>Perempuan</option>
    </select>

    <textarea name="alamat" placeholder="Alamat"></textarea>
    <input name="pekerjaan" placeholder="Pekerjaan">
    <input name="rt_rw" placeholder="RT/RW">
    <input name="nomor_KK" placeholder="Nomor KK (16 digit)" required>

    <button name="simpan">💾 Simpan</button>
</form>
</div>

<?php if($success): ?>
<script>showToast("<?= $success ?>","success")</script>
<?php endif; ?>

<?php if($error): ?>
<script>showToast("<?= $error ?>","error")</script>
<?php endif; ?>


<p align="center">
    <a href="list-data.php">Lihat Data</a><br>
    <a href="input-import.php">Import Data Excel</a>
</p>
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
