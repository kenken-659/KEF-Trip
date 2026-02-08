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
    <title>Pantai Ora - Explore Maluku</title>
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
            <div class="section-badge">Pantai</div>
            <h1 style="font-size: 3rem; color: #111827; margin-top: 1rem;">Pantai Ora</h1>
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
                <img src="https://images.unsplash.com/photo-1725199228355-ffff41ed8e7e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtYWx1a3UlMjBiZWFjaCUyMGluZG9uZXNpYXxlbnwxfHx8fDE3NjM4ODMyMDl8MA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral" alt="Pantai Ora" class="main-image">
                
                <div style="margin-top: 2rem;">
                    <h3>Tentang Destinasi</h3>
                    <p style="margin-top: 1rem;">
                        Pantai Ora merupakan destinasi wisata eksotis di pesisir utara Pulau Seram, Maluku Tengah, yang sering dijuluki sebagai "Maladewa-nya Indonesia" karena keindahan resor terapung di atas air laut yang sangat jernih.
                    </p>
                    <p style="margin-top: 1rem;">
                        Terletak di antara Desa Saleman dan Desa Sawai, pantai ini menawarkan panorama yang dramatis berupa perpaduan hamparan pasir putih, taman laut yang dipenuhi terumbu karang warna-warni, serta latar belakang tebing batu gamping (karst) Hatupia yang menjulang tinggi dan diselimuti hutan tropis rimbun dari Taman Nasional Manusela. Karena lokasinya yang tersembunyi, Pantai Ora memberikan suasana ketenangan yang sempurna bagi para pelancong yang ingin menikmati aktivitas snorkeling tepat di depan kamar penginapan, menyusuri sungai-sungai asri, atau sekadar menikmati keindahan burung-burung endemik Maluku di alam liar. Meski memerlukan perjalanan yang cukup panjang dari Kota Ambon melalui jalur laut dan darat, pesona alamnya yang murni menjadikannya tempat relaksasi paling favorit, terutama bagi para pendaki yang baru saja menaklukkan Gunung Binaiya.
                    </p>
                </div>
            </div>

            <div class="content-right">
                <div class="info-card">
                    <h3>Informasi Penting</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <h4>Daya Tarik Utama</h4>
                            <p>Terumbu Karang & tebing Karst</p>
                        </div>
                        <div class="info-item">
                            <h4>Lokasi</h4>
                            <p>Desa Salimen dan Desa Sawai</p>
                        </div>
                        <div class="info-item">
                            <h4>Waktu/Durasi Stay </h4>
                            <p>3-2 Hari</p>
                        </div>
                        <div class="info-item">
                            <h4>Aktivitas atau Suasana</h4>
                            <p>Snorkeling dan Relaksasi</p>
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