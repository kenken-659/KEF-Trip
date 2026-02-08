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
    <title>Gunung Binaiya - Explore Maluku</title>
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
            <div class="section-badge">Gunung</div>
            <h1 style="font-size: 3rem; color: #111827; margin-top: 1rem;">Gunung Binaiya</h1>
            <p style="color: #6b7280; display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
                Pulau Seram, Maluku Tengah
            </p>
        </div>
    </header>

    <main class="container" style="padding-bottom: 5rem;">
        <div class="detail-container">
            <div class="content-left">
                <img src="https://images.unsplash.com/photo-1711365100888-1fa2378ed4d4?q=80&w=1080" alt="Gunung Binaiya" class="main-image">
                
                <div style="margin-top: 2rem;">
                    <h3>Tentang Destinasi</h3>
                    <p style="margin-top: 1rem;">
                        Gunung Binaiya adalah puncak tertinggi di Pulau Seram, Provinsi Maluku, menjulang setinggi 3.027 meter di atas permukaan laut. Terletak di jantung Taman Nasional Manusela, gunung ini memiliki karakteristik medan yang unik berupa batuan karst (kapur) yang tajam, menjadikannya berbeda dari mayoritas gunung berapi di Indonesia karena jalur pendakiannya yang tidak memiliki sumber air yang konsisten di ketinggian tertentu.
                    </p>
                    <p style="margin-top: 1rem;">
                        Pendakian Binaiya dikenal sebagai salah satu trek "Seven Summits" Indonesia (mewakili kepulauan Maluku) yang paling menantang karena dimulai dari ketinggian 0 mdpl (pantai) hingga mencapai puncak. Selama perjalanan, pendakian akan melewati berbagai ekosistem, mulai dari hutan pantai, hutan hujan tropis, hingga hutan sub-alpin yang unik.
                    </p>
                    <p style="margin-top: 1rem;">
                        Perjalanan menuju puncaknya sering disebut sebagai salah satu trek paling berat di tanah air, bukan hanya karena ketinggiannya, melainkan karena pendaki harus memulai perjalanan dari ketinggian yang sangat rendah (hampir sejajar dengan permukaan laut) dan harus melewati rangkaian pegunungan yang membuat jalur terasa terus "naik-turun" sebelum mencapai puncak utama. Selama ekspedisi yang biasanya memakan waktu 6 hingga 8 hari melalui jalur Desa Piliana di selatan atau Desa Kanikeh di utara, pendaki akan disuguhi pemandangan alam yang sangat kontras, mulai dari hutan hujan tropis yang lebat, penyeberangan sungai-sungai besar, hingga hutan sub-alpin yang dipenuhi pohon pakis purba. Selain tantangan fisik, Gunung Binaiya juga sangat kental dengan nilai spiritual dan adat masyarakat lokal Suku Huaulu, di mana setiap pendaki diwajibkan mengikuti ritual adat dan mematuhi berbagai pantangan sebagai bentuk penghormatan terhadap alam serta leluhur yang diyakini bersemayam di puncak tertinggi Maluku tersebut.
                    </p>
                </div>
            </div>

            <div class="content-right">
                <div class="info-card">
                    <h3>Informasi Penting</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <h4>Ketinggian</h4>
                            <p>3.027 MDPL</p>
                        </div>
                        <div class="info-item">
                            <h4>Lokasi</h4>
                            <p>Desa Kanikeh/Huaulu</p>
                        </div>
                        <div class="info-item">
                            <h4>Durasi Trek</h4>
                            <p>6-8 Hari</p>
                        </div>
                        <div class="info-item">
                            <h4>Kesulitan</h4>
                            <p>Sangat Sulit</p>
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