<?php
session_start();

// Cek apakah user sudah login, jika belum arahkan kembali ke login.php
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
    <title>Explore Maluku - Destinasi Wisata Kepulauan Rempah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <div class="logo">
                    <h1>Explore Maluku</h1>
                </div>
                
                <!-- Desktop Menu -->
                <div class="nav-menu" id="navMenu">
                    <a href="#home" class="nav-link">Beranda</a>
                    <a href="#paket" class="nav-link">Destinasi</a>
                    <a href="#culinary" class="nav-link">Kuliner</a>
                    
                    <span class="nav-link" style="color: #191970;">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="logout.php" class="btn btn-primary">Log out</a>
                </div>

                <!-- Mobile menu button -->
                <button class="menu-toggle" id="menuToggle">
                    <span class="hamburger"></span>
                    <span class="hamburger"></span>
                    <span class="hamburger"></span>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobileMenu">
            <a href="#home" class="mobile-link">Beranda</a>
            <a href="#paket" class="mobile-link">Destinasi</a>
            <a href="#culinary" class="mobile-link">Kuliner</a>
            <span class="nav-link" style="color: #191970;">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="btn btn-primary">Log out</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1660207766758-a2e5985005ad?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx0cm9waWNhbCUyMGlzbGFuZCUyMHN1bnNldHxlbnwxfHx8fDE3NjM4ODMyMTB8MA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral" alt="Maluku Islands">
            <div class="hero-overlay"></div>
        </div>

        <div class="hero-content">
            <div class="hero-badge">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
                <span>Kepulauan Maluku, Indonesia</span>
            </div>
            
            <h1 class="hero-title">Temukan Surga Tersembunyi di Maluku</h1>
            
            <p class="hero-description">
                Jelajahi keindahan alam, kekayaan budaya, dan cita rasa kuliner khas dari Kepulauan Rempah
            </p>

            <div class="hero-buttons">
                <a href="paket.php" class="btn btn-primary btn-large">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    Rencanakan Perjalanan
                </a>
            </div>


        </div>
    </section>

    <!-- paket Section -->
    <section id="paket" class="paket">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Paket Wisata</div>
                <h2 class="section-title">Jelajahi Keindahan Maluku</h2>
                <p class="section-description">
                    Dari puncak gunung hingga dasar laut, dari situs prasejarah hingga pantai eksotis
                </p>
            </div>

            <div class="paket-grid">
                <!-- paket 1: Gunung Binaiya -->
                <div class="paket-card">
                    <div class="paket-image">
                        <img src="https://images.unsplash.com/photo-1711365100888-1fa2378ed4d4?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtb3VudGFpbiUyMHRyb3BpY2FsJTIwaW5kb25lc2lhfGVufDF8fHx8MTc2Mzg4MzIwOXww&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral" alt="Gunung Binaiya">
                        <span class="paket-category">Gunung</span>
                    </div>
                    <div class="paket-content">
                        <div class="paket-location">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            <span>Seram, Maluku Tengah</span>
                        </div>
                        <h3>Gunung Binaiya</h3>
                        <p>Gunung tertinggi di Maluku dengan ketinggian 3.027 mdpl. Pendakian menantang dengan pemandangan hutan hujan tropis yang memukau.</p>
                        <a href="gunungbinaiya.php" class="paket-link">
                            Lihat Detail
                            <span>→</span>
                        </a>
                    </div>
                </div>

                <!-- paket 2: Pantai Ora -->
                <div class="paket-card">
                    <div class="paket-image">
                        <img src="https://images.unsplash.com/photo-1725199228355-ffff41ed8e7e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtYWx1a3UlMjBiZWFjaCUyMGluZG9uZXNpYXxlbnwxfHx8fDE3NjM4ODMyMDl8MA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral" alt="Pantai Ora">
                        <span class="paket-category">Pantai</span>
                    </div>
                    <div class="paket-content">
                        <div class="paket-location">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            <span>Seram, Maluku Tengah</span>
                        </div>
                        <h3>Pantai Ora</h3>
                        <p>Surga tersembunyi dengan air laut jernih berwarna turquoise, terumbu karang indah, dan cottage di atas air yang eksotis.</p>
                        <a href="pantaiora.php" class="paket-link">
                            Lihat Detail
                            <span>→</span>
                        </a>
                    </div>
                </div>

                <!-- paket 3: Kepulauan Kei -->
                <div class="paket-card">
                    <div class="paket-image">
                        <img src="https://images.unsplash.com/photo-1719042575585-e9d866f43210?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjb3JhbCUyMHJlZWYlMjB1bmRlcndhdGVyfGVufDF8fHx8MTc2Mzg3MzUxMXww&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral" alt="Kepulauan Kei">
                        <span class="paket-category">Pantai</span>
                    </div>
                    <div class="paket-content">
                        <div class="paket-location">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            <span>Maluku Tenggara</span>
                        </div>
                        <h3>kepulauan Kei</h3>
                        <p>Kepulauan Kei adalah gugusan pulau indah di tenggara Maluku, Indonesia, terkenal dengan pasir putihnya yang sangat halus (seperti di Pantai Ngurbloat/Ngurtafur), air laut jernih dengan gradasi warna memukau, serta kekayaan budaya dan tradisi adat yang masih kental.</p>
                        <a href="kepulauankei.php" class="paket-link">
                            Lihat Detail
                            <span>→</span>
                        </a>
                    </div>
                </div>

                <!-- paket 4: Banda Neira -->
                <div class="paket-card">
                    <div class="paket-image">
                        <img src="https://siagabencana.com/wp-content/uploads/2023/11/banda_neira-1-1.jpg" alt="Banda Neira">
                        <span class="paket-category">Prasejarah</span>
                    </div>
                    <div class="paket-content">
                        <div class="paket-location">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            <span>Kepulauan Banda, Maluku Tengah</span>
                        </div>
                        <h3>Banda Neira</h3>
                        <p>Banda Neira adalah pulau sekaligus pusat administrasi di Kepulauan Banda, Maluku, terkenal sebagai pusat perdagangan pala dunia dengan sejarah kolonial Belanda yang kaya, tempat pengasingan tokoh nasional seperti Bung Hatta, serta keindahan alamnya yang memesona dengan laut biru jernih, gunung api, dan situs sejarah seperti Benteng Belgica</p>
                        <a href="bandaneira.php" class="paket-link">
                            Lihat Detail
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Culinary Section -->
    <section id="culinary" class="culinary">
        <div class="container">
            <div class="section-header">
                <div class="section-badge section-badge-orange">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"></path>
                        <path d="M5 3v4"></path>
                        <path d="M19 17v4"></path>
                        <path d="M3 5h4"></path>
                        <path d="M17 19h4"></path>
                    </svg>
                    Kuliner Khas
                </div>
                <h2 class="section-title">Cita Rasa Kepulauan Rempah</h2>
                <p class="section-description">
                    Rasakan kelezatan kuliner tradisional Maluku yang kaya akan rempah-rempah dan cita rasa autentik
                </p>
            </div>

            <!-- Featured Image -->
            <div class="culinary-featured">
                <img src="https://images.unsplash.com/photo-1680345576151-bbc497ba969e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxpbmRvbmVzaWFuJTIwdHJhZGl0aW9uYWwlMjBmb29kfGVufDF8fHx8MTc2MzgwNzA1NXww&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral" alt="Kuliner Maluku">
                <div class="culinary-featured-overlay"></div>
                <div class="culinary-featured-content">
                    <h3>Warisan Kuliner Nusantara</h3>
                    <p>Dari generasi ke generasi, kelezatan yang tak terlupakan</p>
                </div>
            </div>

            <!-- Culinary Grid -->
            <div class="culinary-grid">
                <!-- Item 1 -->
                <div class="culinary-card">
                    <div class="culinary-header">
                        <span class="culinary-category">Makanan Utama</span>
                    </div>
                    <h3>Papeda</h3>
                    <p>Makanan pokok khas Maluku yang terbuat dari sagu dengan tekstur kental dan lengket. Disajikan dengan kuah ikan kuning yang segar.</p>
                    <div class="culinary-footer">
                        <a href="papeda.php" class="culinary-link">Lihat Detail →</a>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="culinary-card">
                    <div class="culinary-header">
                        <span class="culinary-category">Makanan Utama</span>
                    </div>
                    <h3>Ikan Kuah Pala Banda</h3>
                    <p>Ikan segar yang dimasak dengan bumbu pala khas Banda. Cita rasa yang unik dan tidak dapat ditemukan di tempat lain.</p>
                    <div class="culinary-footer">
                        <a href="ikankuah.php" class="culinary-link">Lihat Detail →</a>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="culinary-card">
                    <div class="culinary-header">
                        <span class="culinary-category">Salad</span>
                    </div>
                    <h3>Kohu-Kohu</h3>
                    <p>Salad tradisional Maluku dengan campuran kacang panjang, tauge, parutan kelapa, dan ikan asap. Segar dan lezat.</p>
                    <div class="culinary-footer">
                        <a href="kohu-kohu.php" class="culinary-link">Lihat Detail →</a>
                    </div>
                </div>

                <!-- Item 4 -->
                <div class="culinary-card">
                    <div class="culinary-header">
                        <span class="culinary-category">Appetizer</span>
                    </div>
                    <h3>Gohu Ikan</h3>
                    <p>Sajian ikan mentah ala Maluku dengan bumbu khas termasuk cuka, cabai, dan tomat. Mirip sashimi dengan sentuhan lokal.</p>
                    <div class="culinary-footer">
                        <a href="Gohu-ikan.php" class="culinary-link">Lihat Detail →</a>
                    </div>
                </div>

                <!-- Item 5 -->
                <div class="culinary-card">
                    <div class="culinary-header">
                        <span class="culinary-category">Cemilan</span>
                    </div>
                    <h3>Sagu Lempeng</h3>
                    <p>Kue tradisional dari sagu yang renyah di luar dan lembut di dalam. Cocok sebagai camilan atau teman minum teh.</p>
                    <div class="culinary-footer">
                        <a href="Sagu-Lempeng.php" class="culinary-link">Lihat Detail →</a>
                    </div>
                </div>

                <!-- Item 6 -->
                <div class="culinary-card">
                    <div class="culinary-header">
                        <span class="culinary-category">Makanan Utama</span>
                    </div>
                    <h3>Ikan Asar</h3>
                    <p>Ikan bakar khas Maluku dengan bumbu rempah-rempah lokal. Aroma dan rasanya menggugah selera.</p>
                    <div class="culinary-footer">
                        <a href="Ikan-Asar.php" class="culinary-link">Lihat Detail →</a>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="cta-section" id="cta-section">
                <h3>Siap Menjelajahi Maluku?</h3>
                <p>Hubungi kami untuk paket wisata terbaik dan pengalaman tak terlupakan</p>
                <div class="cta-buttons">
                    <a href="https://www.instagram.com/kenz_.abnr?igsh=c3pwY3kwNGpnMzNw" class="btn-teal">Hubungi Travel Agent</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <!-- About -->
                <div class="footer-column">
                    <h3>Explore Maluku</h3>
                    <p>Destinasi wisata terbaik di Kepulauan Maluku. Jelajahi keindahan alam, budaya, dan kuliner khas.</p>
                    <div class="social-links">
                        <a href="#" class="social-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                            </svg>
                        </a>
                        <a href="https://www.instagram.com/faizzz_zzzzz?igsh=eW13NzExMWV1aG5r" class="social-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-column">
                    <h4>Link Cepat</h4>
                    <ul class="footer-links">
                        <li><a href="#home">Beranda</a></li>
                        <li><a href="#paket">Destinasi Wisata</a></li>
                        <li><a href="#culinary">Kuliner</a></li>
                    </ul>
                </div>

                <!-- paket -->
                <div class="footer-column">
                    <h4>Destinasi Populer</h4>
                    <ul class="footer-links">
                        <li><a href="pantaiora.php">Pantai Ora</a></li>
                        <li><a href="kepulauankei.php">Kepulauan Kei</a></li>
                        <li><a href="gunungbinaiya.php">Gunung Binaiya</a></li>
                        <li><a href="bandaneira.php">Banda Neira</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="footer-column">
                    <h4>Kontak Kami</h4>
                    <ul class="footer-contact">
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            <span>Jl. PM Noor Komp. Pondok Surya Indah Blok BE 4/1 Samarinda Utara, Kalimantan Timur</span>
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                            <span>+62 812 5378 6700</span>
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                            <span>islamezraramadhan@gmail.com</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>© 2025 Explore Maluku. All rights reserved.</p>
                <div class="footer-bottom-links">
                    <a href="kebijakanprivasi.php">Kebijakan Privasi</a>
                    <a href="syarat&kententuan.php">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>