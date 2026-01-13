<?php
session_start();
include 'config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Lapangan Olahraga - Sistem Booking Modern</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="landing-page">
    <!-- Header -->
    <header>
        <div class="container">
            <h1>Reservasi Lapangan</h1>
            <nav class="main-nav">
                <a href="auth/login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="auth/register.php"><i class="fas fa-user-plus"></i> Register</a>
                <a href="#features"><i class="fas fa-info-circle"></i> Fitur</a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h2>Selamat Datang di<br>Sistem Reservasi Lapangan Olahraga Modern</h2>
                <p>Pesan lapangan olahraga favorit Anda dengan mudah dan cepat. Nikmati pengalaman booking yang inovatif dengan teknologi terkini.</p>
                <div class="hero-buttons">
                    <a href="auth/register.php" class="btn btn-primary">
                        <i class="fas fa-rocket"></i> Mulai Sekarang
                    </a>
                    <a href="#features" class="btn btn-secondary">
                        <i class="fas fa-eye"></i> Lihat Fitur
                    </a>
                </div>
            </div>
            <div class="hero-image">
                <div class="exercise-animation">
                    <i class="fas fa-running animate-run"></i>
                    <i class="fas fa-basketball-ball animate-bounce"></i>
                    <i class="fas fa-futbol animate-kick"></i>
                    <i class="fas fa-volleyball-ball animate-spike"></i>
                    <i class="fas fa-tennis-ball animate-serve"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features">
        <div class="container">
            <h3>Fitur Unggulan Kami</h3>
            <div class="feature-carousel">
                <div class="feature-track">
                    <div class="feature">
                        <img src="https://via.placeholder.com/200x150/FF6B35/FFFFFF?text=Booking+Mudah" alt="Booking Mudah">
                        <h4><i class="fas fa-calendar-check"></i> Booking Mudah</h4>
                        <p>Proses pemesanan cepat dan sederhana dengan antarmuka yang intuitif.</p>
                        <div class="feature-accent color1"></div>
                    </div>
                    <div class="feature">
                        <img src="https://via.placeholder.com/200x150/4CAF50/FFFFFF?text=Real-time+Availability" alt="Real-time Availability">
                        <h4><i class="fas fa-clock"></i> Real-time Availability</h4>
                        <p>Informasi ketersediaan lapangan secara langsung untuk menghindari konflik jadwal.</p>
                        <div class="feature-accent color2"></div>
                    </div>
                    <div class="feature">
                        <img src="https://via.placeholder.com/200x150/2196F3/FFFFFF?text=Mobile+Friendly" alt="Mobile Friendly">
                        <h4><i class="fas fa-mobile-alt"></i> Mobile Friendly</h4>
                        <p>Dioptimalkan untuk perangkat mobile, akses mudah dimana saja dan kapan saja.</p>
                        <div class="feature-accent color3"></div>
                    </div>
                    <div class="feature">
                        <img src="https://via.placeholder.com/200x150/FF9800/FFFFFF?text=Pembayaran+Aman" alt="Pembayaran Aman">
                        <h4><i class="fas fa-shield-alt"></i> Pembayaran Aman</h4>
                        <p>Transaksi terlindungi dengan enkripsi tinggi dan berbagai metode pembayaran.</p>
                        <div class="feature-accent color4"></div>
                    </div>
                    <div class="feature">
                        <img src="https://via.placeholder.com/200x150/9C27B0/FFFFFF?text=Notifikasi+Instant" alt="Notifikasi Instant">
                        <h4><i class="fas fa-bell"></i> Notifikasi Instant</h4>
                        <p>Notifikasi real-time untuk status booking, konfirmasi, dan pengingat jadwal.</p>
                        <div class="feature-accent color5"></div>
                    </div>
                    <div class="feature">
                        <img src="https://via.placeholder.com/200x150/607D8B/FFFFFF?text=Laporan+Lengkap" alt="Laporan Lengkap">
                        <h4><i class="fas fa-chart-line"></i> Laporan Lengkap</h4>
                        <p>Riwayat booking lengkap, statistik penggunaan, dan laporan detail untuk manajemen optimal.</p>
                        <div class="feature-accent color6"></div>
                    </div>
                    <!-- Duplicate features for seamless scrolling -->
                    <div class="feature">
                        <img src="https://via.placeholder.com/200x150/FF6B35/FFFFFF?text=Booking+Mudah" alt="Booking Mudah">
                        <h4><i class="fas fa-calendar-check"></i> Booking Mudah</h4>
                        <p>Proses pemesanan cepat dan sederhana dengan antarmuka yang intuitif.</p>
                        <div class="feature-accent color1"></div>
                    </div>
                    <div class="feature">
                        <img src="https://via.placeholder.com/200x150/4CAF50/FFFFFF?text=Real-time+Availability" alt="Real-time Availability">
                        <h4><i class="fas fa-clock"></i> Real-time Availability</h4>
                        <p>Informasi ketersediaan lapangan secara langsung untuk menghindari konflik jadwal.</p>
                        <div class="feature-accent color2"></div>
                    </div>
                    <div class="feature">
                        <img src="https://via.placeholder.com/200x150/2196F3/FFFFFF?text=Mobile+Friendly" alt="Mobile Friendly">
                        <h4><i class="fas fa-mobile-alt"></i> Mobile Friendly</h4>
                        <p>Dioptimalkan untuk perangkat mobile, akses mudah dimana saja dan kapan saja.</p>
                        <div class="feature-accent color3"></div>
                    </div>
                    <div class="feature">
                        <img src="https://via.placeholder.com/200x150/FF9800/FFFFFF?text=Pembayaran+Aman" alt="Pembayaran Aman">
                        <h4><i class="fas fa-shield-alt"></i> Pembayaran Aman</h4>
                        <p>Transaksi terlindungi dengan enkripsi tinggi dan berbagai metode pembayaran.</p>
                        <div class="feature-accent color4"></div>
                    </div>
                    <div class="feature">
                        <img src="https://via.placeholder.com/200x150/9C27B0/FFFFFF?text=Notifikasi+Instant" alt="Notifikasi Instant">
                        <h4><i class="fas fa-bell"></i> Notifikasi Instant</h4>
                        <p>Notifikasi real-time untuk status booking, konfirmasi, dan pengingat jadwal.</p>
                        <div class="feature-accent color5"></div>
                    </div>
                    <div class="feature">
                        <img src="https://via.placeholder.com/200x150/607D8B/FFFFFF?text=Laporan+Lengkap" alt="Laporan Lengkap">
                        <h4><i class="fas fa-chart-line"></i> Laporan Lengkap</h4>
                        <p>Riwayat booking lengkap, statistik penggunaan, dan laporan detail untuk manajemen optimal.</p>
                        <div class="feature-accent color6"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stat-card">
                <h3>Lapangan Tersedia</h3>
                <p>50+</p>
            </div>
            <div class="stat-card">
                <h3>Booking Bulanan</h3>
                <p>1000+</p>
            </div>
            <div class="stat-card">
                <h3>Pengguna Aktif</h3>
                <p>500+</p>
            </div>
            <div class="stat-card">
                <h3>Rating Kepuasan</h3>
                <p>4.8/5</p>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h3>Siap Memulai Petualangan Olahraga Anda?</h3>
                <p>Bergabunglah dengan ribuan pengguna yang telah mempercayai platform kami untuk kebutuhan olahraga mereka.</p>
                <div class="cta-buttons">
                    <a href="auth/register.php" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Daftar Sekarang
                    </a>
                    <a href="auth/login.php" class="btn btn-secondary">
                        <i class="fas fa-sign-in-alt"></i> Masuk
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4><i class="fas fa-futbol"></i> Reservasi Lapangan</h4>
                    <p>Sistem booking lapangan olahraga modern untuk kemudahan Anda.</p>
                </div>
                <div class="footer-section">
                    <h4>Link Cepat</h4>
                    <ul>
                        <li><a href="auth/login.php">Login</a></li>
                        <li><a href="auth/register.php">Register</a></li>
                        <li><a href="#features">Fitur</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Kontak</h4>
                    <p><i class="fas fa-envelope"></i> info@reservasilapangan.com</p>
                    <p><i class="fas fa-phone"></i> +62 81325230767</p>
                </div>
                <div class="footer-section">
                    <h4>Ikuti Kami</h4>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Reservasi Lapangan Olahraga. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>

</html>