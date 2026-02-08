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
            <h1 style="font-size: 3rem; color: #111827; margin-top: 1rem;">Sagu Lempeng</h1>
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
                    <img src="https://image.popbela.com/post/20250113/09f62157bb04ef3c1bd35812d4c9492f.png" alt="Sagu Lempeng" class="main-image">
                <div style="margin-top: 2rem;">
                    <h3>Tentang Kuliner</h3>
                    <p style="margin-top: 1rem;">
                      Sagu lempeng adalah camilan tradisional yang sangat identik dengan kebudayaan masyarakat di wilayah Maluku dan Papua. Makanan ini berbahan dasar tepung sagu murni yang diolah dengan cara dibakar menggunakan cetakan khusus dari tanah liat yang disebut forna. Karena proses pengolahannya yang dipanaskan hingga benar-benar kering dan keras, sagu lempeng dikenal sebagai makanan yang sangat awet dan tahan lama, sehingga sering dijadikan bekal bagi para nelayan atau petani saat pergi bekerja.
                    </p>
                    <p style="margin-top: 1rem;">
                   Ciri khas utama dari sagu lempeng terletak pada tampilannya yang berbentuk lempengan padat berwarna cokelat kemerahan dengan tekstur yang sangat keras. Karena teksturnya yang kokoh tersebut, cara penyajian yang paling populer adalah dengan menyajikannya bersama teh panas atau kopi. Masyarakat setempat biasanya mencelupkan lempengan sagu ke dalam minuman hangat agar teksturnya melunak sebelum disantap, menciptakan kombinasi camilan yang sederhana namun sangat mengenyangkan
                    </p>
                    <p style="margin-top: 1rem;">
                    Sensasi rasa sagu lempeng cenderung tawar dan gurih alami, mencerminkan rasa asli dari pohon sagu yang menjadi makanan pokok masyarakat Indonesia Timur. Namun, seiring perkembangannya, banyak juga ditemui variasi rasa yang mencampurkan gula merah atau parutan kelapa ke dalam adonannya untuk memberikan sentuhan manis dan aroma yang lebih harum. Sagu lempeng bukan sekadar kudapan, melainkan simbol ketahanan pangan dan warisan kuliner yang masih dijaga kelestariannya hingga saat ini.
                    </p>
                </div>
            </div>

            <div class="content-right">
                <div class="info-card">
                    <h3>Informasi Penting</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <h4>bahan Utama</h4>
                            <p>Tepung Sagu, parutan kelapa atau gula merah</p>
                        </div>
                        <div class="info-item">
                            <h4>Asal daerah</h4>
                            <p>Maluku dan Papua.</p>
                        </div>
                        <div class="info-item">
                            <h4>penyajian Khas</h4>
                            <p>dicetak menggunakan alat khusus dari tanah liat yang disebut forna</p>
                        </div>
                        <div class="info-item">
                            <h4>tekstur</h4>
                            <p>Keras, Padat & Kering</p>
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