<?php
require_once 'connect.php';

// Proteksi halaman
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Ambil data admin
$stmt = $conn->prepare("SELECT full_name FROM users WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$admin = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #4cee43;
            --dark: #1c3b1b;
            --light: #f4f6fb;
            --card: #ffffff;
            --text: #2b2d42;
            --logout: #ff4b5c;
        }

        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            background: var(--light);
            color: var(--text);
        }

        .container {
            padding: 30px;
        }

        h1 {
            margin-bottom: 10px;
        }

        .welcome {
            color: #555;
            margin-bottom: 30px;
        }

        /* ===== Cards ===== */
        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .card {
            background: var(--card);
            border-radius: 16px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 30px rgba(0,0,0,0.12);
        }

        .card i {
            font-size: 2.6rem;
            margin-bottom: 15px;
        }

        .card h3 {
            margin: 0;
            font-size: 1.1rem;
        }

        .card p {
            color: #777;
            margin-top: 8px;
            font-size: 0.9rem;
        }

        .logout {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: var(--logout);
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease;
        }
        .ant {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: var(--dark);
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        /* Icon warna unik */
        .icon-1 { color: #3a86ff; }
        .icon-2 { color: #ff9e00; }
        .icon-3 { color: #8338ec; }
        .icon-4 { color: #ff006e; }

        /* ===== Responsive ===== */
        @media (max-width: 1024px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div style="display:flex; align-items:center; justify-content:space-between; text-align:center;">
        <div class="header">
            <h1>Dashboard</h1>
            <p class="welcome">Selamat datang, <strong><?= htmlspecialchars($admin['full_name']) ?></strong></p>
        </div>
        <a href="tanggal-antrian.php" class="ant"><i class="fas fa-calendar-alt"></i> Kelola Tanggal Antrian</a>
    </div>
    <div class="cards">
        <a href="operasional.php?id=1" class="card">
            <i class="fas fa-gas-pump icon-1"></i>
            <h3>Pangkalan Anton Sujarwo</h3>
            <p>Desa Harapan</p>
        </a>
        
        <a href="operasional.php?id=2" class="card">
            <i class="fas fa-industry icon-2"></i>
            <h3>Pangkalan Ofendi</h3>
            <p>Desa Sebatuan</p>
        </a>
        
        <a href="operasional.php?id=3" class="card">
            <i class="fas fa-warehouse icon-3"></i>
            <h3>Pangkalan Hariadi</h3>
            <p>Desa Parit Baru</p>
        </a>
        
        <a href="operasional.php?id=4" class="card">
            <i class="fas fa-map-location-dot icon-4"></i>
            <h3>Pangkalan Saari</h3>
            <p>Desa Serumpun</p>
        </a>
    </div>

    <br>
    <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

</body>
</html>
