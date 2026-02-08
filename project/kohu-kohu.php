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
    <title>Papeda - Explore Maluku</title>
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
            <h1 style="font-size: 3rem; color: #111827; margin-top: 1rem;">Kohu-kohu</h1>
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
                        <img src="https://cdn.yummy.co.id/content-images/images/20201115/wHDhm46YewwrUcFFjk264oRKbpg0PurN-31363035343431313038d41d8cd98f00b204e9800998ecf8427e.jpg?x-oss-process=image/resize,w_388,h_388,m_fixed,x-oss-process=image/format,webp" alt="Kohu-kohu" class="main-image">
                <div style="margin-top: 2rem;">
                    <h3>Tentang Kuliner</h3>
                    <p style="margin-top: 1rem;">
                        Kohu-kohu adalah salah satu mutiara kuliner dari Kepulauan Maluku, sering disebut sebagai "salad" atau "urap" versi timur Indonesia. Keunikan Kohu-kohu terletak pada perpaduan bahan-bahannya yang segar, menciptakan simfoni rasa dan tekstur yang tak terlupakan. Berbeda dengan urap Jawa yang umumnya dominan sayuran, Kohu-kohu tampil beda dengan kehadiran ikan asar (ikan asap) atau ikan cakalang yang disuwir, menjadikannya hidangan yang kaya protein sekaligus mencerminkan kekayaan hasil laut Maluku. Selain ikan, isiannya juga meliputi beragam sayuran seperti kacang panjang, taoge, mentimun, dan daun kemangi yang menambah kesegaran.
                    </p>
                    <p style="margin-top: 1rem;">
                      Penyajian Kohu-kohu secara tradisional pun memiliki ciri khas yang kuat. Di Maluku, hidangan ini jarang sekali disantap bersama nasi putih. Sebaliknya, Kohu-kohu menjadi pelengkap sempurna untuk kasbi (singkong) rebus, ubi, atau bahkan papeda, yang merupakan sumber karbohidrat utama masyarakat setempat. Sensasi menyantap Kohu-kohu bersama singkong rebus menghadirkan pengalaman kuliner yang otentik dan membumi, memungkinkan setiap elemen rasa, mulai dari gurihnya kelapa dan ikan hingga segarnya sayuran dan asamnya jeruk nipis, untuk benar-benar menonjol.
                    </p>
                    <p style="margin-top: 1rem;">
                       Perpaduan bahan-bahan tersebut menghasilkan tekstur Kohu-kohu yang sangat kompleks dan memanjakan lidah. Anda akan merasakan renyahnya sayuran mentah seperti mentimun dan taoge, disusul dengan lembutnya suwiran ikan dan gurihnya parutan kelapa. Bumbu yang kaya rempah seperti cabai, bawang, kencur, dan terasi, diimbangi dengan perasan jeruk nipis atau lemon cui, menciptakan rasa segar, pedas, dan asam yang harmonis. Tak heran, Kohu-kohu bukan sekadar makanan, melainkan representasi kehangatan dan kekayaan budaya kuliner Maluku yang patut dicoba dan dilestarikan.
                    </p>
                </div>
            </div>

            <div class="content-right">
                <div class="info-card">
                    <h3>Informasi Penting</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <h4>bahan Utama</h4>
                            <p>Ikan asar, Kelapa Parut</p>
                        </div>
                        <div class="info-item">
                            <h4>Asal daerah</h4>
                            <p>Ambon dan Maluku Utara</p>
                        </div>
                        <div class="info-item">
                            <h4>penyajian Khas</h4>
                            <p>Ubi Rebus, Keladi, & Kasbi Rebus</p>
                        </div>
                        <div class="info-item">
                            <h4>tekstur</h4>
                            <p>Lembut & Gurih</p>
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