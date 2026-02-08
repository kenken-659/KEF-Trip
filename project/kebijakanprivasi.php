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
    <title>Kebijakan Privasi | Nama Travel Agent Anda</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        h2 { color: #2980b9; margin-top: 25px; }
        p { margin-bottom: 15px; }
        .footer { font-size: 0.8em; color: #7f8c8d; margin-top: 50px; border-top: 1px solid #eee; padding-top: 20px; }
    </style>
</head>
<body>
    <a href="index.php" style="color: black;">← Kembali ke Beranda</a>
    <h1>Kebijakan Privasi</h1>
    <p>Terakhir diperbarui: 30 Desember 2025</p>

    <p>Di <strong>KEF TRIP</strong>, kami sangat menghargai privasi Anda. Kebijakan Privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi pribadi Anda saat menggunakan situs web kami.</p>

    <h2>1. Informasi yang Kami Kumpulkan</h2>
    <p>Kami mengumpulkan informasi yang Anda berikan secara langsung kepada kami saat melakukan pemesanan, termasuk namun tidak terbatas pada:</p>
    <ul>
        <li>Nama lengkap dan informasi kontak (email, nomor telepon).</li>
        <li>Data identitas (nomor paspor atau NIK) untuk keperluan reservasi.</li>
        <li>Rincian pembayaran dan preferensi perjalanan.</li>
    </ul>

    <h2>2. Penggunaan Informasi</h2>
    <p>Informasi yang kami kumpulkan digunakan untuk:</p>
    <ul>
        <li>Memproses reservasi tiket pesawat, hotel, dan paket wisata.</li>
        <li>Mengirimkan konfirmasi pemesanan dan update perjalanan.</li>
        <li>Menyediakan layanan bantuan pelanggan (Customer Service).</li>
        <li>Memenuhi kewajiban hukum dan peraturan yang berlaku.</li>
    </ul>

    <h2>3. Pengungkapan kepada Pihak Ketiga</h2>
    <p>Kami dapat membagikan data Anda kepada mitra pihak ketiga (seperti maskapai penerbangan, hotel, atau penyedia asuransi) semata-mata untuk tujuan penyelesaian layanan perjalanan yang Anda pesan.</p>

    <h2>4. Keamanan Data</h2>
    <p>Kami menerapkan langkah-langkah keamanan teknis dan organisasional untuk melindungi data pribadi Anda dari akses yang tidak sah, kehilangan, atau penyalahgunaan.</p>

    <h2>5. Hak Anda</h2>
    <p>Anda memiliki hak untuk mengakses, memperbaiki, atau meminta penghapusan data pribadi Anda yang ada pada sistem kami dengan menghubungi layanan pelanggan kami.</p>

    <div class="footer">
        <p>&copy; 2025 [Nama Travel Agent Anda]. Semua hak dilindungi undang-undang.</p>
        <p>Kontak Hubungi: support@namatravel.com</p>
    </div>

</body>
</html>