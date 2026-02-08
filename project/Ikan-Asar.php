<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ikan Kuah Pala Banda - Explore Maluku</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS Tambahan khusus halaman detail */
        .detail-header {
            padding-top: 120px;
            padding-bottom: 50px;
            background: #f9fafb;
        }
        .detail-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 3rem;
            margin-top: 2rem;
        }
        .main-image {
            width: 100%;
            border-radius: 1.5rem;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        }
        .info-card {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            border: 1px solid #e5e7eb;
            margin-bottom: 2rem;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-top: 1rem;
        }
        .info-item h4 { color: #6b7280; font-size: 0.875rem; margin-bottom: 0.25rem; }
        .info-item p { font-weight: 600; color: #111827; }

        @media (min-width: 1024px) {
            .detail-container { grid-template-columns: 1.5fr 1fr; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <div class="logo">
                    <a href="index.php"><h1>Explore Maluku</h1></a>
                </div>
                <div class="nav-menu">
                    <a href="index.php#home" class="nav-link">Beranda</a>
                    <a href="index.php#paket" class="nav-link">Destinasi</a>
                    <a href="index.php#culinary" class="nav-link">Kuliner</a>
                    <span class="nav-link" style="color: #191970;">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="logout.php" class="btn btn-primary">Log out</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="detail-header">
        <div class="container">
            <div class="section-badge">Kuliner khas Maluku</div>
            <h1 style="font-size: 3rem; color: #111827; margin-top: 1rem;">Ikan Asar</h1>
            <p style="color: #6b7280; display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
                Maluku, Indonesia
            </p>
        </div>
    </header>

    <main class="container" style="padding-bottom: 5rem;">
        <div class="detail-container">
            <div class="content-left">
                        <img src="https://assets.promediateknologi.id/crop/0x0:0x0/750x0/webp/photo/kulinear/2021/06/Captureeeee.png" alt="Ikan Asar" class="main-image">
                <div style="margin-top: 2rem;">
                    <h3>Tentang Kuliner</h3>
                    <p style="margin-top: 1rem;">
                      Ikan Asar adalah kuliner khas dari wilayah Maluku dan Papua yang diolah dengan teknik pengasapan tradisional dalam waktu lama. Berbeda dengan ikan bakar biasa, ikan yang digunakan umumnya adalah ikan cakalang, tuna, atau tongkol yang diletakkan di atas bara api hingga kering secara merata namun daging bagian dalamnya tetap lembap. Proses pengasapan ini tidak hanya berfungsi untuk mematangkan, tetapi juga bertindak sebagai pengawet alami sehingga ikan ini memiliki daya simpan yang lebih lama.
                    </p>
                    <p style="margin-top: 1rem;">
                      Ciri khas utama dari Ikan Asar adalah aroma asap (smoky) yang sangat kuat dan menggugah selera. Sensasi rasanya sangat gurih dengan tekstur daging yang padat dan kenyal, sehingga sangat nikmat disantap langsung bersama sambal colo-colo atau diolah kembali menjadi masakan bersantan. Karena cita rasanya yang otentik dan kemampuannya bertahan lama, Ikan Asar sering kali menjadi oleh-oleh favorit bagi para wisatawan yang berkunjung ke Ambon atau Jayapura.
                      </p>
                </div>
            </div>

            <div class="content-right">
                <div class="info-card">
                    <h3>Informasi Penting</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <h4>bahan Utama</h4>
                            <p>ikan cakalang, tuna, atau tongkol</p>
                        </div>
                        <div class="info-item">
                            <h4>Asal daerah</h4>
                            <p>Maluku, Ambon</p>
                        </div>
                        <div class="info-item">
                            <h4>Ciri Khas</h4>
                            <p>memasaknya dengan diasapi dalam waktu yang lama</p>
                        </div>
                        <div class="info-item">
                            <h4>Sensasi Rasa</h4>
                            <p>smoky</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container" style="text-align: center;">
            <p>© 2025 Explore Maluku. All rights reserved.</p>
            <a href="index.php" style="color: #5eead4; margin-top: 1rem; display: inline-block;">← Kembali ke Beranda</a>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>