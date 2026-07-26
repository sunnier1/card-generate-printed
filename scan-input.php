<?php
require_once 'connect.php';
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}

$pangkalan_id = (int)($_GET['id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Scan Antrian</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body{
    font-family:Poppins;
    background:#f4f6fb;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.box{
    background:#fff;
    padding:40px;
    border-radius:16px;
    box-shadow:0 20px 40px rgba(0,0,0,.15);
    text-align:center;
}
input{
    width:300px;
    padding:15px;
    font-size:20px;
    text-align:center;
}
.status{
    margin-top:15px;
    font-weight:bold;
}
.success{color:green}
.error{color:red}
</style>
</head>
<body>

<div class="box">
    <h2>📷 Scan Barcode</h2>
    <input type="text" id="barcode" autofocus placeholder="Scan di sini">
    <div id="status" class="status"></div>
</div>

<script>
const input = document.getElementById('barcode');
const status = document.getElementById('status');

input.addEventListener('change', () => {
    fetch('scan-save.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ kode: input.value })
    })
    .then(r => r.json())
    .then(res => {
        status.className = 'status ' + (res.status ? 'success' : 'error');
        status.innerText = res.message;
        input.value = '';
        input.focus();
    });
});
</script>

</body>
</html>
