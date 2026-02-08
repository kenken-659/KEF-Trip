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
            <h1 style="font-size: 3rem; color: #111827; margin-top: 1rem;">Gohu Ikan</h1>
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
                    <img src="https://asset.kompas.com/crops/fUNrqQY_ABvACl9yoim-ESb6QWo=/0x948:2304x2484/1200x800/data/photo/2020/09/14/5f5eda757474c.jpg" alt="Gohu Ikan Maluku" class="main-image">
                <div style="margin-top: 2rem;">
                    <h3>Tentang Kuliner</h3>
                    <p style="margin-top: 1rem;">
                       Gohu Ikan adalah kuliner ikonik asal Ternate, Maluku Utara, yang sering dijuluki sebagai "Sashimi Ternate". Hidangan ini menggunakan bahan utama daging ikan tuna atau cakalang segar yang dipotong dadu dan disajikan tanpa melalui proses pemanggangan atau penggorengan. Kesegaran ikan menjadi kunci utama, di mana daging ikan hanya dibumbui dengan garam dan perasan jeruk nipis untuk menetralkan aroma amis sekaligus memberikan rasa asam yang segar.
                    </p>
                    <p style="margin-top: 1rem;">
                     Keunikan Gohu Ikan terletak pada teknik pengolahannya yang menggunakan minyak kelapa panas. Setelah ikan dicampur dengan irisan bawang merah, cabai rawit, dan kemangi, seluruh bahan tersebut disiram dengan minyak panas untuk mengeluarkan aroma rempah yang kuat. Sebagai sentuhan akhir, taburan kacang kenari sangrai atau kacang tanah tumbuk ditambahkan untuk memberikan tekstur renyah dan rasa gurih yang kontras dengan kelembutan daging ikan.
                    </p>
                    <p style="margin-top: 1rem;">
                      Secara tradisional, Gohu Ikan dinikmati sebagai lauk pendamping panganan lokal seperti kasbi (singkong) rebus, pisang rebus, atau ubi. Perpaduan antara tekstur ikan yang kenyal, pedasnya cabai, serta segarnya lemon cui menciptakan sensasi rasa yang unik dan meledak di mulut. Hingga kini, Gohu Ikan tetap menjadi simbol kekayaan maritim Maluku Utara yang digemari karena cita rasanya yang sehat dan alami.
                    </p>
                </div>
            </div>

            <div class="content-right">
                <div class="info-card">
                    <h3>Informasi Penting</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <h4>bahan Utama</h4>
                            <p>ikan tuna atau ikan cakalang, Bumbu Rendaman & Iris</p>
                        </div>
                        <div class="info-item">
                            <h4>Asal daerah</h4>
                            <p>Ternate, Maluku Utara</p>
                        </div>
                        <div class="info-item">
                            <h4>penyajian Khas</h4>
                            <p>Pisang rebus, Ubi & Keladi</p>
                        </div>
                        <div class="info-item">
                            <h4>tekstur</h4>
                            <p>Lembut & Kenyal</p>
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