    <?php
    session_start();
    require_once 'connect.php';

    if (!isset($_SESSION['loggedin'])) {
        header('Location: login.php');
        exit;
    }

    $pangkalan_id = (int)($_GET['id'] ?? 0);

    /* === DATA PANGKALAN === */
    $stmt = $conn->prepare("SELECT * FROM pangkalan WHERE pangkalan_id=?");
    $stmt->execute([$pangkalan_id]);
    $pangkalan = $stmt->fetch();
    if (!$pangkalan) die('Pangkalan tidak ditemukan');

    /* === TANGGAL AKTIF (TERDEKAT & BELUM LEWAT) === */
    $stmt = $conn->prepare("
        SELECT tanggal_id, tanggal_antrian
        FROM tanggal_antrian
        WHERE pangkalan = ?
        AND tanggal_antrian >= CURDATE()
        ORDER BY tanggal_antrian ASC
        LIMIT 1
    ");
    $stmt->execute([$pangkalan_id]);
    $tanggalAktif = $stmt->fetch();

    /* === JIKA TIDAK ADA JADWAL === */
    if (!$tanggalAktif) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
    <meta charset="UTF-8">
    <title>Belum Ada Jadwal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
    body{
        font-family:Poppins;
        background:linear-gradient(135deg,#f4f6fb,#e8ecff);
        display:flex;
        align-items:center;
        justify-content:center;
        height:100vh;
        margin:0
    }
    .empty-box{
        background:#fff;
        padding:50px;
        border-radius:20px;
        text-align:center;
        box-shadow:0 20px 40px rgba(0,0,0,.15);
        max-width:400px
    }
    .empty-box h1{
        font-size:26px;
        color:#333;
        margin-bottom:10px
    }
    .empty-box p{
        color:#777;
        font-size:16px
    }
    .empty-icon{
        font-size:70px;
        margin-bottom:20px
    }

    </style>
    </head>
    <body>

    <div class="empty-box">
        <div class="empty-icon">📅</div>
        <h1>Belum Ada Jadwal Antrian</h1>
        <p>Silakan tambahkan tanggal antrian terlebih dahulu untuk pangkalan ini.</p>
    </div>

    </body>
    </html>
    <?php
    exit;
    }

    /* === REKAP DETAIL === */
    $stmt = $conn->prepare("
        SELECT
            COUNT(*) AS total_semua,

            SUM(CASE 
                WHEN nomor_antrian_kepemilikan IS NULL THEN 1 
                ELSE 0 
            END) AS total_beli,

            SUM(CASE 
                WHEN nomor_antrian_kepemilikan IS NOT NULL THEN 1 
                ELSE 0 
            END) AS total_antri,

            SUM(CASE 
                WHEN nomor_antrian_kepemilikan IS NULL THEN 22000
                ELSE 19000
            END) AS total_harga,

            SUM(CASE 
                WHEN nomor_antrian_kepemilikan IS NULL THEN 22000
                ELSE 0
            END) AS total_harga_beli,

            SUM(CASE 
                WHEN nomor_antrian_kepemilikan IS NOT NULL THEN 19000
                ELSE 0
            END) AS total_harga_antri

        FROM antrian
        WHERE tgl_antrian = ?
        AND PANGKALAN = ?
    ");
    $stmt->execute([
        $tanggalAktif['tanggal_antrian'],
        $pangkalan_id
    ]);
    $rekap = $stmt->fetch();

    ?>
    <!DOCTYPE html>
    <html>
    <head>
    <meta charset="UTF-8">
    <title>Daftar Antrian</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
    .notif{
        position:fixed;
        top:20px;
        right:20px;
        min-width:260px;
        padding:16px 22px;
        border-radius:12px;
        font-weight:600;
        color:#fff;
        box-shadow:0 10px 30px rgba(0,0,0,.25);
        opacity:0;
        transform:translateY(-20px);
        transition:.4s ease;
        z-index:9999;
    }
    .notif.show{
        opacity:1;
        transform:translateY(0);
    }
    .notif.success{
        background:linear-gradient(135deg,#22c55e,#16a34a);
    }
    .notif.error{
        background:linear-gradient(135deg,#ef4444,#b91c1c);
    }
    .btn-list{
        position:absolute;
        top:20px;
        right:20px;
        background:#4f46e5;
        color:#fff;
        padding:10px 18px;
        border-radius:10px;
        text-decoration:none;
        font-weight:600;
        box-shadow:0 6px 16px rgba(79,70,229,.4);
        transition:.2s
    }
    .btn-list:hover{
        background:#4338ca;
        transform:translateY(-2px)
    }

    body{font-family:Poppins;background:#f4f6fb;padding:20px}
    .grid{display:grid;grid-template-columns:2fr 1fr;gap:20px}
    .box{background:#fff;padding:20px;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,.1)}
    .row{display:flex;gap:10px;margin-bottom:10px}
    input,button{padding:10px;border-radius:6px;border:1px solid #ccc}
    button{
        background:#4cee43;
        border:none;
        font-weight:600;
        cursor:pointer
    }
    table{width:100%;border-collapse:collapse;margin-top:10px}
    td,th{border-bottom:1px solid #eee;padding:8px}
    .badge{
        display:inline-block;
        padding:6px 12px;
        background:#e8f5e9;
        color:#2e7d32;
        border-radius:20px;
        font-weight:600
    }
    .amount-wrapper{
    display:flex;
    align-items:center;
    gap:10px;
    }

    .amount{
        font-size:18px;
        font-weight:700;
        transition:.3s ease;
    }

    .amount.hidden{
        filter: blur(8px);
        user-select:none;
    }

    .eye-btn{
        background:#f1f5f9;
        border:none;
        border-radius:50%;
        width:36px;
        height:36px;
        cursor:pointer;
        font-size:18px;
        display:flex;
        align-items:center;
        justify-content:center;
    }
    .eye-btn:hover{
        background:#e2e8f0;
    }

    </style>
    </head>
    <body>
        <a href="scan-input.php" class="logout"><i class="fas fa-sign-out-alt"></i> Scan</a>
    <div id="notif" class="notif"></div>

    <a href="list-antrian.php?id=<?= $pangkalan_id ?>" class="btn-list">
        📋 Lihat Daftar Antrian
    </a>

    <h2><?= $pangkalan['nama_pangkalan'] ?> – <?= $pangkalan['desa'] ?></h2>

    <div class="grid">

    <!-- ================= FORM ================= -->
    <div class="box">
    <h3>Input Antrian</h3>

    <div id="rows"></div>
    <button type="button" onclick="addRow()">+ Tambah Antrian</button>

    <hr>

    <h4>Mode Instan</h4>
    <input type="number" id="instanJumlah" placeholder="Jumlah">
    <input type="text" id="instanNote" placeholder="Note wajib">

    <hr>
    <p>Total Antrian: <b id="totalAntrian">0</b></p>
    <p>Total Harga: <b>Rp <span id="totalHarga">0</span></b></p>

    <button onclick="submitData()">Simpan</button>
    </div>

    <!-- ================= INFO + REKAP ================= -->
    <div class="box">
    <h3>Tanggal Aktif</h3>
    <p class="badge"><?= date('d F Y', strtotime($tanggalAktif['tanggal_antrian'])) ?></p>
    <hr>
    <h4>Rekap Hari Ini</h4>

    <p>Total Antrian: <b><?= $rekap['total_semua'] ?? 0 ?></b></p>

    <hr>

    <p><b>Total:</b></p>

    <div class="amount-wrapper">
        <span id="totalHargaValue" class="amount hidden">
            Rp <?= number_format($rekap['total_harga'] ?? 0) ?>
        </span>

        <button class="eye-btn" onclick="toggleAmount()" type="button">
            👁️
        </button>
    </div>


    </div>

    </div>

<script>
    let rows = [];

    function addRow(){
        const i = rows.length;

        rows.push({ kep: '', toko: '' });

        document.getElementById('rows').insertAdjacentHTML('beforeend',`
        <div class="row" id="row-${i}">
            <input type="number" placeholder="No Kepemilikan"
                oninput="set(${i},'kep',this.value)">

            <input type="number" placeholder="No Toko"
                oninput="set(${i},'toko',this.value)">

            <button type="button" onclick="removeRow(${i})"
                style="background:#ef4444;color:white;border:none;padding:10px 14px;">
                ✖
            </button>
        </div>`);
    }
    function removeRow(i){
        rows[i] = null; // tandai terhapus
        const el = document.getElementById('row-'+i);
        if(el) el.remove();
        hitung();
    }


    function set(i,k,v){
        rows[i][k] = v;
        hitung();
    }

    function hitung(){
        let total = 0, count = 0;

        rows.forEach(r=>{
            if(!r) return;

            const kep = r.kep?.toString().trim();
            const toko = r.toko?.toString().trim();

            // HARUS dua-duanya terisi
            if(kep === '' || toko === '') return;

            count++;

            total += (parseInt(kep) === 0) ? 22000 : 19000;
        });

        const j = parseInt(instanJumlah.value || 0);
        if(j > 0){
            count += j;
            total += j * 22000;
        }

        totalAntrian.innerText = count;
        totalHarga.innerText = total.toLocaleString();
    }


    /* =====================
    NOTIFIKASI
    ===================== */
    function showNotif(msg, type='success', duration=8000){
        const n = document.getElementById('notif');
        n.className = `notif ${type}`;
        n.innerText = msg;
        n.classList.add('show');

        setTimeout(()=>{
            n.classList.remove('show');
        }, duration);
    }
    /* =====================
    TOGGLE AMOUNT */
    let isHidden = true;

    function toggleAmount(){
        const amount = document.getElementById('totalHargaValue');
        const btn = event.currentTarget;

        isHidden = !isHidden;

        if(isHidden){
            amount.classList.add('hidden');
            btn.innerText = '👁️';
        }else{
            amount.classList.remove('hidden');
            btn.innerText = '🙈';
        }
    }


    /* =====================
    SUBMIT
    ===================== */
    function submitData(){
        const btn = event.target;

        /* === VALIDASI FRONTEND === */
        const validManual = rows.some(r =>
            r.kep !== undefined && r.toko !== undefined && r.kep !== '' && r.toko !== ''
        );

        const instanQty = parseInt(instanJumlah.value || 0);

        if(!validManual && instanQty <= 0){
            showNotif("Silahkan isi data nomor antrian!", "error", 5000);
            return;
        }

        if(instanQty > 0 && instanNote.value.trim() === ''){
            showNotif("Note wajib diisi untuk mode instan", "error", 5000);
            return;
        }

        btn.innerHTML = "Menyimpan...";
        btn.disabled = true;

        const cleanRows = rows.filter(r =>
            r &&
            r.kep !== undefined &&
            r.toko !== undefined &&
            r.kep.toString().trim() !== '' &&
            r.toko.toString().trim() !== ''
        );

        fetch('simpan-antrian.php',{
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body:JSON.stringify({
                rows: cleanRows, // ✅ HANYA YANG VALID
                instanJumlah: instanQty,
                instanNote: instanNote.value,
                tanggal: "<?= $tanggalAktif['tanggal_antrian'] ?>",
                pangkalan_id: <?= (int)$pangkalan_id ?>
            })
        })
        .then(r => r.json())
        .then(res => {
            if(res.status){
                showNotif(res.message, 'success', 8000);
                setTimeout(()=>location.reload(),1500);
            }else{
                showNotif(res.message, 'error', 8000);
            }
        })
        .catch(()=>{
            showNotif("Gagal menghubungi server", "error", 8000);
        })
        .finally(()=>{
            btn.innerHTML = "<div style='color:white;'>Selesai!</div>";
            btn.disabled = false;
        });
    }

    document.addEventListener('input', hitung);
</script>

    </body>
    </html>
