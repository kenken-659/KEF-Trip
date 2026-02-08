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
    <title>Syarat & Ketentuan | Nama Travel Agent Anda</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.8;
            color: #444;
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px;
            background-color: #f9f9f9;
        }
        .container {
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 { color: #2c3e50; text-align: center; margin-bottom: 30px; border-bottom: 3px solid #e74c3c; display: inline-block; width: 100%; padding-bottom: 10px; }
        h2 { color: #e74c3c; margin-top: 25px; font-size: 1.4em; }
        p, ul { margin-bottom: 20px; }
        li { margin-bottom: 10px; }
        .highlight { font-weight: bold; color: #2c3e50; }
        .footer { font-size: 0.85em; color: #95a5a6; margin-top: 40px; text-align: center; border-top: 1px solid #eee; padding-top: 20px; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" style="color:black;">← Kembali ke Beranda</a>
    <h1>Syarat & Ketentuan</h1>
    <p>Selamat datang di <strong>KEF TRIP</strong>. Dengan memesan layanan kami, Anda dianggap telah membaca, memahami, dan menyetujui seluruh persyaratan di bawah ini.</p>

    <h2>1. Pemesanan & Pembayaran</h2>
    <ul>
        <li>Pemesanan dianggap sah setelah pelanggan menerima konfirmasi tertulis dan melakukan pembayaran uang muka (<span class="highlight">Down Payment</span>) sesuai ketentuan.</li>
        <li>Pelunasan wajib dilakukan paling lambat <strong>14 hari</strong> sebelum tanggal keberangkatan.</li>
        <li>Kegagalan pelunasan tepat waktu dapat mengakibatkan pembatalan pesanan secara sepihak oleh agen tanpa pengembalian uang muka.</li>
    </ul>

    <h2>2. Harga & Perubahan Tarif</h2>
    <p>Harga paket wisata dapat berubah sewaktu-waktu apabila terjadi fluktuasi kurs mata uang asing, kenaikan harga tiket maskapai, atau tarif akomodasi sebelum deposit dibayarkan.</p>

    <h2>3. Kebijakan Pembatalan (Cancellation)</h2>
    <ul>
        <li>Pembatalan oleh pelanggan akan dikenakan biaya administrasi dan penalti sesuai dengan kebijakan maskapai serta hotel mitra kami.</li>
        <li><span class="highlight">H-30 keberangkatan:</span> Pengembalian dana 75% dari total biaya.</li>
        <li><span class="highlight">H-14 keberangkatan:</span> Pengembalian dana 50% dari total biaya.</li>
        <li><span class="highlight">Kurang dari H-7:</span> Tidak ada pengembalian dana (Non-refundable).</li>
    </ul>

    <h2>4. Tanggung Jawab & Batasan</h2>
    <p>Kami tidak bertanggung jawab atas kerugian atau biaya tambahan yang disebabkan oleh keterlambatan pesawat, pemogokan, bencana alam (Force Majeure), atau perubahan jadwal dari pihak ketiga. Pelanggan sangat disarankan untuk memiliki <strong>Asuransi Perjalanan</strong>.</p>

    <h2>5. Dokumen Perjalanan</h2>
    <p>Pelanggan bertanggung jawab penuh atas keabsahan dokumen perjalanan pribadi seperti Paspor (masa berlaku minimal 6 bulan), Visa, dan dokumen kesehatan yang diperlukan.</p>

    <h2>6. Hukum yang Berlaku</h2>
    <p>Syarat dan ketentuan ini diatur berdasarkan hukum yang berlaku di Republik Indonesia.</p>

    <div class="footer">
        <p>&copy; 2025 [Nama Travel Agent Anda]. Seluruh hak cipta dilindungi.</p>
        <p>Hubungi kami untuk pertanyaan lebih lanjut melalui WhatsApp atau Email resmi kami.</p>
    </div>
</div>

</body>
</html>