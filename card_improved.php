<?php
$conn = new mysqli("localhost", "root", "", "antrian");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kartu Antrian Pangkalan</title>
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>

<style>
@page {
  size: A4 portrait;
  margin: 8mm;
}

body {
  margin: 0;
  font-family: Arial, sans-serif;
}

.sheet {
  display: grid;
  grid-template-columns: repeat(3, auto);
  gap: 8mm;
  justify-content: center;
}

/* ===== KARTU VERTIKAL ===== */
.card {
  width: 5.4cm;
  height: 8.56cm;
  border-radius: 12px;
  overflow: hidden;
  position: relative;
  border: 1.5px solid #222;
  background: transparent;
  box-sizing: border-box;
}

.card::after {
  content: "";
  position: absolute;
  top:1.8cm;
  left:0;
  right:0;
  bottom:0;
  background-image: url('assets/logo.png');
  background-size: 1.8cm; /* Lebih kecil biar lebih rapat */
  background-repeat: repeat;
  background-position: center;
  opacity: 0.28; /* DITINGKATKAN BIAR KELIHATAN */
  filter: brightness(0.6) contrast(1.4); /* Biar logo lebih tegas */
  z-index: 0;
  pointer-events: none;
}



/* WATERMARK */
.watermark {
  position: absolute;
  top: 68%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 60%;
  opacity: 0.30; /* Lebih kelihatan */
  filter: brightness(0.7) contrast(1.5);
  z-index: 1000;
  pointer-events: none;
}



/* ISI */
.content {
  position: relative;
  z-index: 2;
  padding: 8px;
  display: flex;
  flex-direction: column;
  height: 100%;
  color: #111;
  font-weight: bold ;
}

/* HEADER */
.header {
  text-align: center;
}

.logo {
  height: 36px;
  margin-bottom: 4px;
}

.title {
  font-size: 12px;
  font-weight: bold;
  letter-spacing: 1px;
}

.line {
  border-top: 2px solid #000;
  margin: 6px 0;
}

/* DATA */
.info {
  font-size: 9.5px;
  line-height: 1.4;
  display: grid;
  grid-template-columns: 60px 1fr; /* lebar label & isi */
  column-gap: 4px;
  margin-bottom: 2px;
}

.label {
  font-weight: bold;
}

/* NOMOR BESAR */
.number-area {
  text-align: center;
  margin: auto 0;
}

.big-number {
  font-size: 58px;
  font-weight: 900;
  letter-spacing: 4px;
  color: #000;
  border:solid 2px #000;
  margin: auto 0;
  border-radius:8px;
  background-color: #fff;
}

/* BARCODE */
.barcode-wrap {
  margin-top: auto;
  padding-bottom: 8px;
  text-align: center;
}

svg {
  width: 100%;
  height: 42px;
}

.warning {
  font-size: 7.5px;
  text-align: center;
  color: #990202;
  font-weight: 800;
  margin-top: 2px;
  padding-top: 2px;
  background-color: #fff;
}
</style>
</head>
<body>

<div class="sheet">

<?php
$result = $conn->query("SELECT * FROM pb ORDER BY id ASC");
$no = 1;

while ($row = $result->fetch_assoc()) {

    $antrian = str_pad($row['nomor_antrian'], 3, '0', STR_PAD_LEFT);
    $kode_barcode = "WPB" . $antrian;

    echo "
    <div class='card'>
        <div class='watermark'>
          <img src='assets/ub_logo.png' style='width:100%;'>
        </div>


        <div class='content'>
            <div class='header'>
                <p class='title'>Desa Parit Baru</p>
                <div class='title'>PANGKALAN HARIADI</div>
            </div>

            <div class='line'></div>

            <div class='info'><div class='label'>Nama</div><div>: {$row['nama']}</div></div>
            <div class='info'><div class='label'>NIK</div><div>: {$row['nik']}</div></div>
            <div class='info'><div class='label'>Gender</div><div style='font-size:8px'>: {$row['jenis_kelamin']}</div></div>
            <div class='info'><div class='label'>Pekerjaan</div><div style='font-size:8px'>: {$row['pekerjaan']}</div></div>
            <div class='info'><div class='label'>Alamat</div><div>: DUSUN {$row['alamat']}</div></div>
            <div class='info'><div class='label'>RT/RW</div><div>: {$row['rt_rw']}</div></div>


            <div class='number-area'>
                <div class='big-number'>{$antrian}</div>
            </div>
            <div class='warning'>
                Jangan dipinjamkan! Pangkalan akan menarik kartu yang dipinjamkan!!
            </div>
            <div class='barcode-wrap'>
                <svg id='bc{$no}'></svg>
            </div>
        </div>
    </div>

    <script>
      JsBarcode('#bc{$no}', '{$kode_barcode}', {
        format: 'CODE128',
        displayValue: false,
        width: 1,
        height: 42,
        margin: 0
      });
    </script>
    ";

    $no++;
}
?>

</div>

</body>
</html>
