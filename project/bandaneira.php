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
    <title>Banda Neira - Explore Maluku</title>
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
            <div class="section-badge">Prasejarah</div>
            <h1 style="font-size: 3rem; color: #111827; margin-top: 1rem;">Banda Neira</h1>
            <p style="color: #6b7280; display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
                Kepulauan Banda, Maluku Tengah
            </p>
        </div>
    </header>

    <main class="container" style="padding-bottom: 5rem;">
        <div class="detail-container">
            <div class="content-left">
                        <img src="https://siagabencana.com/wp-content/uploads/2023/11/banda_neira-1-1.jpg" alt="Banda Neira">                
                <div style="margin-top: 2rem;">
                    <h3>Tentang Destinasi</h3>
                    <p style="margin-top: 1rem;">
                        Banda Neira adalah sebuah pulau ikonik di Kepulauan Banda, Maluku, yang dikenal sebagai salah satu titik paling bersejarah dalam peta perdagangan dunia. Pulau ini merupakan pusat dari "Kepulauan Rempah" karena dahulu merupakan satu-satunya tempat di dunia di mana pohon pala tumbuh secara alami, yang membuatnya menjadi rebutan bangsa-bangsa Eropa seperti Portugis, Inggris, dan Belanda selama berabad-abad.
                    </p>
                    <p style="margin-top: 1rem;">
                        Banda Neira bukan sekadar titik kecil di peta Maluku, melainkan sebuah fragmen sejarah dunia yang terbungkus dalam keindahan alam yang luar biasa puitis. Sebagai pusat perdagangan pala yang pernah menjadi satu-satunya sumber rempah berharga tersebut di dunia, pulau ini menyimpan sisa-sisa kejayaan sekaligus kepedihan masa kolonial melalui arsitektur yang masih tegak berdiri, seperti Benteng Belgica yang megah dan Istana Mini yang ikonik. Di balik tembok-tembok tuanya, tersimpan pula memori perjuangan bangsa melalui rumah pengasingan para pendiri bangsa, Mohammad Hatta dan Sutan Syahrir, yang menjadikan pulau ini tempat perenungan intelektual selama masa pembuangan mereka. 
                    </p>
                    <p style="margin-top: 1rem;">
                        Secara visual, Banda Neira menawarkan kontras yang memukau; perairan biru kristal yang tenang bersanding dengan kegagahan Gunung Api Banda yang menjulang, sementara di bawah permukaan lautnya, ekosistem terumbu karang yang tumbuh subur di atas aliran lava lama menawarkan pengalaman snorkeling dan menyelam yang tiada duanya. Aroma rempah yang sesekali tercium di udara, dipadukan dengan ketenangan hidup masyarakat lokal yang jauh dari hiruk-pikuk kota besar, menciptakan atmosfer nostalgia yang mendalam, seolah waktu berhenti berputar di sudut Kepulauan Banda ini, menjadikan setiap langkah di jalannya sebagai perjalanan melintasi ruang dan waktu.
                    </p>
                </div>
            </div>

            <div class="content-right">
                <div class="info-card">
                    <h3>Informasi Penting</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <h4>Waktu Terbaik</h4>
                            <p>September - Desember</p>
                        </div>
                        <div class="info-item">
                            <h4>Akses Transportasi</h4>
                            <p>Kapal PELNI, Kapal Cepat</p>
                        </div>
                        <div class="info-item">
                            <h4>Daya Tarik Utama</h4>
                            <p>Benteng Belgica & Snorkeling Lava Flow</p>
                        </div>
                        <div class="info-item">
                            <h4>Status Wilayah</h4>
                            <p>Kawasan Warisan Budaya & Konservasi laut</p>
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