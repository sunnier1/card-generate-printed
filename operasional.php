<?php
session_start();
require_once 'connect.php';

if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}

$pangkalan_id = (int)($_GET['id'] ?? 0);

/* =========================
   GET PANGKALAN
========================= */
$stmt = $conn->prepare("SELECT * FROM pangkalan WHERE pangkalan_id=?");
$stmt->execute([$pangkalan_id]);
$pangkalan = $stmt->fetch();

if (!$pangkalan) die("Pangkalan tidak ditemukan");

/* =========================
   GET NEAREST DATE
========================= */
$stmt = $conn->prepare("
    SELECT *
    FROM operasional_harian
    WHERE pangkalan_id = ?
    AND tanggal >= CURDATE()
    AND status='active'
    ORDER BY tanggal ASC
    LIMIT 1
");
$stmt->execute([$pangkalan_id]);
$operasional = $stmt->fetch();

if (!$operasional) {
?>
<h2>Belum ada jadwal operasional</h2>
<?php exit; }

$operasional_id = $operasional['id'];

/* =========================
   REKAP
========================= */
$stmt = $conn->prepare("
    SELECT 
        COUNT(*) total,
        SUM(jenis='beli') beli,
        SUM(jenis='antri') antri
    FROM transaksi
    WHERE operasional_id=?
");
$stmt->execute([$operasional_id]);
$rekap = $stmt->fetch();

$totalHarga =
    ($rekap['beli'] * 22000) +
    ($rekap['antri'] * 19000);

/* =========================
   HISTORY
========================= */
$stmt = $conn->prepare("
    SELECT t.*, k.nama, k.alamat, k.rt, k.rw
    FROM transaksi t
    LEFT JOIN kartu_antrian k 
        ON k.antrian_id = t.nomor_customer
    WHERE t.operasional_id = ?
    ORDER BY t.id DESC
");
$stmt->execute([$operasional_id]);
$history = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Operasional</title>

<style>
body{font-family:Poppins;background:#f4f6fb;padding:20px}
.grid{display:grid;grid-template-columns:2fr 1fr;gap:20px}
.box{background:#fff;padding:20px;border-radius:12px}
.row{display:flex;gap:10px;margin-bottom:10px}
table{width:100%;border-collapse:collapse}
td,th{padding:8px;border-bottom:1px solid #eee}
button{padding:10px;border:none;border-radius:6px;cursor:pointer}
.primary{background:#4f46e5;color:white}
</style>
</head>

<body>

<h2><?= $pangkalan['nama_pangkalan'] ?></h2>
<p><b><?= date('d F Y', strtotime($operasional['tanggal'])) ?></b></p>

<div class="grid">

<!-- LEFT -->
<div class="box">

<h3>Input Antrian</h3>

<div id="rows"></div>
<button onclick="addRow()">+ Tambah</button>

<hr>

<h4>Mode Instan</h4>
<input id="instanJumlah" placeholder="Jumlah">
<input id="instanNote" placeholder="Note">

<hr>

<p>Total: <b id="total">0</b></p>
<p>Harga: <b id="harga">0</b></p>

<button class="primary" onclick="submitData()">Simpan</button>

</div>

<!-- RIGHT -->
<div class="box">

<h3>Rekap</h3>

<p>Total: <?= $rekap['total'] ?? 0 ?></p>
<p>Beli: <?= $rekap['beli'] ?? 0 ?></p>
<p>Antri: <?= $rekap['antri'] ?? 0 ?></p>

<hr>

<p><b>Pendapatan</b></p>
<h2>Rp <?= number_format($totalHarga) ?></h2>

</div>

</div>

<!-- HISTORY -->
<div class="box" style="margin-top:20px">
<h3>Riwayat</h3>

<table>
<tr>
<th>Cust</th>
<th>Toko</th>
<th>Nama</th>
<th>Alamat</th>
<th>RT/RW</th>
<th>Waktu</th>
</tr>

<?php foreach($history as $h): ?>
<tr>
<td><?= $h['nomor_customer'] ?></td>
<td><?= $h['nomor_toko'] ?></td>
<td><?= $h['nama'] ?? '-' ?></td>
<td><?= $h['alamat'] ?? '-' ?></td>
<td><?= $h['rt'] ?>/<?= $h['rw'] ?></td>
<td><?= $h['created_at'] ?></td>
</tr>
<?php endforeach; ?>
</table>

</div>

<script>
let rows=[];

function addRow(){
    let i=rows.length;
    rows.push({kep:'',toko:''});

    document.getElementById('rows').insertAdjacentHTML('beforeend',`
    <div class="row">
        <input placeholder="Customer" oninput="rows[${i}].kep=this.value">
        <input placeholder="Toko" oninput="rows[${i}].toko=this.value">
    </div>`);
}

function hitung(){
    let total=0;
    let harga=0;

    rows.forEach(r=>{
        if(!r) return;

        if(r.kep==='' && r.toko==='') return;

        total++;

        if(r.kep==='') harga+=22000;
        else harga+=19000;
    });

    document.getElementById('total').innerText=total;
    document.getElementById('harga').innerText=harga.toLocaleString();
}

document.addEventListener('input',hitung);

function submitData(){
    fetch('simpan_antrian.php',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body:JSON.stringify({
            rows: rows,
            instanJumlah: instanJumlah.value,
            instanNote: instanNote.value,
            operasional_id: <?= $operasional_id ?>
        })
    })
    .then(r=>r.json())
    .then(res=>{
        alert(res.message);
        if(res.status) location.reload();
    });
}
</script>

</body>
</html>