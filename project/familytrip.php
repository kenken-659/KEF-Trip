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
    <title>Triplet Trip - Explore Maluku</title>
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
                    <a href="paket.php" class="nav-link">Kembali</a>
                    <span class="nav-link" style="color: #191970;">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="logout.php" class="btn btn-primary">Log out</a>
                </div>
            </div>
        </div>
    </nav>
    <main class="container" style="margin-top: 100px; margin-bottom: 50px;">
        <div class="photo-grid">
            <div class="photo-main">
                <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=1200" alt="Main">
                <div class="paket-price-tag">Rp3.450.000</div>
            </div>
            <div class="photo-sub"><img src="https://images.unsplash.com/photo-1559128010-7c1ad6e1b6a5?auto=format&fit=crop&w=600"></div>
            <div class="photo-sub"><img src="https://images.unsplash.com/photo-1505881502353-a1986add3762?auto=format&fit=crop&w=600"></div>
            <div class="photo-sub"><img src="https://images.unsplash.com/photo-1589308078059-be1415eab4c3?auto=format&fit=crop&w=600"></div>
            <div class="photo-sub"><img src="https://images.unsplash.com/photo-1544918877-460635b6d13e?auto=format&fit=crop&w=600"></div>
        </div>

        <div class="booking-layout">
            <div class="main-info">
                <div class="section-badge">Family Trip</div>
                <h1 style="margin: 10px 0;">Family Trip Maluku: Eksplorasi Banda Neira</h1>
                <div class="location-label">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <span>Banda Neira, Maluku Tengah</span>
                </div>
                
                <hr style="margin: 25px 0; border: 0; border-top: 1px solid #eee;">
                
                <h3>Deskripsi Perjalanan</h3>
                <p style="color: #666; margin-top: 10px;">Nikmati pengalaman tak terlupakan mengunjungi benteng bersejarah Belgica dan menyelam di laut biru Maluku. Paket ini dirancang untuk kenyamanan maksimal bagi para pelancong mandiri.</p>
                
                <h3 style="margin-top: 30px;">Fasilitas Termasuk</h3>
                <ul style="margin-top: 10px; color: #666; padding-left: 20px;">
                    <li>Penginapan Homestay Lokal 7 Malam</li>
                    <li>Transportasi Antar Pulau</li>
                    <li>Pemandu Wisata Lokal</li>
                    <li>Makan 3x Sehari</li>
                    <li>Alat Snorkeling</li>
                </ul>
            </div>

            <aside class="side-booking">
                <div class="floating-card">
                    <div class="card-price">
                        <span class="amount">Rp3.450.000</span>
                        <span class="unit">/ paket</span>
                    </div>
                    
                    <form action="proses.php" method="POST">
                        <div class="form-group">
                            <label>Tanggal Keberangkatan</label>
                            <input type="date" name="tanggal" required>
                        </div>
                        <div class="form-group">
                            <label>Jumlah Peserta</label>
                            <input type="number" name="jumlah" value="1" min="1">
                        </div>
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <input type="text" name="deskripsi" placeholder="Masukkan deskripsi">
                        </div>
                        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 15px; margin-top: 10px;">
                            Pesan Sekarang
                        </button>
                    </form>
                    
                    <p style="font-size: 12px; color: #999; text-align: center; margin-top: 15px;">
                        Kebijakan pembatalan tersedia 24 jam sebelum hari H.
                    </p>
                </div>
            </aside>
        </div>
    </main>

    <footer class="footer" style="background: #111827; color: white; padding: 40px 0; text-align: center; margin-top: 50px;">
        <p>&copy; 2026 Explore Maluku. All rights reserved.</p>
    </footer>
   
    <script src="script.js"></script>
</body>
</html>
<?php