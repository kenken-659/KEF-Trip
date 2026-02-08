<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Maluku - Destinasi Wisata Kepulauan Rempah</title>
    <link rel="stylesheet" href="style.css">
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
     <section id="paket" class="paket">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Paket Wisata</div>
                <h2 class="section-title">Pilih Paket Mu Sekarang</h2>
                <p class="section-description">
                    Dari puncak gunung hingga dasar laut, dari situs prasejarah hingga pantai eksotis
                </p>
            </div>

            <div class="paket-grid">
                <!-- paket 1: Open Trip -->
                <div class="paket-card">
                    <div class="paket-image">
                        <img src="https://asianitinerary.com/wp-content/uploads/2022/09/main-qimg-c89f60be381606a3b0577fb85bda66d6-lq.jpeg" alt="Solo Trip">
                    <div class="paket-price-tag">Rp2.500.000</div>
                    </div>
                    <div class="paket-content">
                        <h3>Open Trip</h3>
                        <p>Jelajahi destinasi impian, dapatkan pengalaman baru, dan bertemu orang-orang baru yang akan menjadi keluarga dalam perjalanan.</p>
                        <a href="Solotrip.php" class="paket-link">
                            Lihat Paket
                            <span>→</span>
                        </a>
                    </div>
                </div>

                <!-- paket 2: Couple Trip -->
                <div class="paket-card">
                    <div class="paket-image">
                        <img src="https://res.cloudinary.com/worldpackers/image/upload/c_fill,f_auto,q_auto,w_1024/v1/guides/article_cover/mlev4ob8jhsmgmdq9cqn?_a=BACAGSGT" alt="Couple Trip">
                        <div class="paket-price-tag">Rp4.500.000</div>
                    </div>
                    <div class="paket-content">
                      
                        <h3>Couple Trip</h3>
                        <p>"The Romantic Getaway" Perjalanan ini dirancang khusus untuk kita berdua—mencari ketenangan di balik hiruk-pikuk kota. Mulai dari kopi pagi dengan pemandangan pegunungan hingga makan malam di bawah bintang-bintang. Mari buat bab baru dalam cerita kita.</p>
                        <a href="coupletrip.php" class="paket-link">
                            Lihat Paket
                            <span>→</span>
                        </a>
                    </div>
                </div>

                <!-- paket 3: Triplet Trip -->
                <div class="paket-card">
                    <div class="paket-image">
                        <img src="https://media.istockphoto.com/id/932750734/photo/three-male-friends-on-a-road-trip-using-a-tablet-computer.jpg?s=612x612&w=0&k=20&c=ksFdUrJ62yf5wipekSX7BqathgUQi6zwYOzvmqO7EW0=" alt="Trio Trip">
                        <div class="paket-price-tag">Rp6.000.000</div>
                    </div>
                    <div class="paket-content">
                        <h3>Triplet Trip</h3>
                        <p>"The Trio Expedition" Misi: Bertahan hidup dari jadwal padat, mencoba semua kuliner lokal, dan memastikan tidak ada yang tertinggal di bandara. Mari kita buat memori yang bakal kita bahas sampai tua nanti!</p>
                        <a href="triplettrip.php" class="paket-link">
                            Lihat Paket
                            <span>→</span>
                        </a>
                    </div>
                </div>

                <!-- paket 4: Family Trip -->
                <div class="paket-card">
                    <div class="paket-image">
                        <img src="https://incatravel.co.id/wp-content/uploads/2025/04/Family-Travel.jpg" alt="Family Trip">
                        <div class="paket-price-tag">Rp8.500.000</div>
                    </div>
                    <div class="paket-content">
                        <h3>Family Trip</h3>
                        <p>Sejauh apa pun kita melangkah, keluarga adalah tempat pulang yang paling indah. Liburan kali ini adalah cara kita merayakan kebersamaan.</p>
                        <a href="familytrip.php" class="paket-link">
                            Lihat Paket
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>