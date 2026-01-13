<?php
session_start();
include 'config/koneksi.php';
include 'includes/booking_functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit;
}

// Static booking details as per user request
$booking_details = [
    'nama_lapangan' => 'batmiton',
    'tanggal' => '2026-01-10',
    'jam_mulai' => '11:05',
    'jam_selesai' => '12:00',
    'total_harga' => 17,
    'metode_pembayaran' => 'DANA'
];

// Format date and time
$date = new DateTime($booking_details['tanggal']);
$formatted_date = $date->format('l, d F Y');
$time_range = $booking_details['jam_mulai'] . ' - ' . $booking_details['jam_selesai'] . ' WIB';

// Get payment details
$payment_details = getPaymentDetails($booking_details['metode_pembayaran']);

// Static payment deadline
$payment_deadline = '11 January 2026, 06:36 WIB';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rincian Reservasi - Sistem Reservasi Lapangan Olahraga</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            animation: slideInUp 0.8s ease-out;
        }

        .reservation-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            margin-bottom: 30px;
            animation: fadeInScale 0.6s ease-out;
        }

        .header-section {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        .header-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            animation: bounceIn 0.8s ease-out;
        }

        .header-title {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .header-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            font-weight: 400;
        }

        .content-section {
            padding: 40px 30px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .detail-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.8) 0%, rgba(255, 255, 255, 0.6) 100%);
            border-radius: 16px;
            padding: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            animation: slideInLeft 0.7s ease-out;
        }

        .detail-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        .detail-card:nth-child(2) {
            animation: slideInRight 0.7s ease-out;
        }

        .detail-card:nth-child(3) {
            animation: slideInLeft 0.8s ease-out;
        }

        .detail-icon {
            font-size: 2rem;
            color: #4f46e5;
            margin-bottom: 15px;
            display: block;
        }

        .detail-label {
            font-size: 0.9rem;
            color: #6b7280;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .detail-value {
            font-size: 1.4rem;
            font-weight: 600;
            color: #1f2937;
            line-height: 1.4;
        }

        .price-highlight {
            color: #059669;
            font-size: 1.6rem;
            font-weight: 700;
        }

        .payment-section {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-radius: 20px;
            padding: 35px;
            margin-bottom: 30px;
            border: 2px solid #f59e0b;
            animation: fadeInUp 0.9s ease-out;
        }

        .payment-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #92400e;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .payment-method {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .method-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .method-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .method-name {
            font-size: 1.2rem;
            font-weight: 600;
            color: #065f46;
        }

        .method-details {
            color: #374151;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .payment-guide {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 12px;
            padding: 20px;
        }

        .guide-title {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .guide-steps {
            list-style: none;
            padding: 0;
        }

        .guide-steps li {
            padding: 8px 0;
            padding-left: 25px;
            position: relative;
            color: #4b5563;
            line-height: 1.5;
        }

        .guide-steps li::before {
            content: counter(step);
            counter-increment: step;
            position: absolute;
            left: 0;
            top: 8px;
            width: 18px;
            height: 18px;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .guide-steps {
            counter-reset: step;
        }

        .deadline-section {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border-radius: 16px;
            padding: 25px;
            border: 2px solid #dc2626;
            margin-bottom: 30px;
            animation: pulse 2s infinite;
        }

        .deadline-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #991b1b;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .deadline-time {
            font-size: 1.2rem;
            font-weight: 600;
            color: #7f1d1d;
        }

        .deadline-warning {
            color: #991b1b;
            font-style: italic;
            margin-top: 10px;
            font-size: 0.9rem;
        }

        .confirmation-section {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.7) 100%);
            border-radius: 20px;
            padding: 35px;
            border: 2px solid #e5e7eb;
            animation: fadeInUp 1s ease-out;
        }

        .confirmation-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 20px;
            text-align: center;
        }

        .confirmation-form {
            max-width: 500px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: rgba(255, 255, 255, 0.9);
            color: #4b5563;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .back-btn:hover {
            background: white;
            transform: translateX(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }

            50% {
                opacity: 1;
                transform: scale(1.05);
            }

            70% {
                transform: scale(0.9);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.8;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            .header-section {
                padding: 30px 20px;
            }

            .header-title {
                font-size: 1.8rem;
            }

            .content-section {
                padding: 25px 20px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .payment-section,
            .confirmation-section {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header Section -->
        <div class="reservation-card">
            <div class="header-section">
                <i class="fas fa-receipt header-icon"></i>
                <h1 class="header-title">Rincian Reservasi</h1>
                <p class="header-subtitle">Silakan periksa ulang rincian reservasi Anda sebelum melanjutkan pembayaran</p>
            </div>

            <div class="content-section">
                <!-- Details Grid -->
                <div class="detail-grid">
                    <div class="detail-card">
                        <i class="fas fa-map-marker-alt detail-icon"></i>
                        <div class="detail-label">Lapangan Olahraga</div>
                        <div class="detail-value"><?php echo htmlspecialchars($booking_details['nama_lapangan']); ?></div>
                    </div>

                    <div class="detail-card">
                        <i class="fas fa-calendar-alt detail-icon"></i>
                        <div class="detail-label">Tanggal Bermain</div>
                        <div class="detail-value"><?php echo $formatted_date; ?></div>
                    </div>

                    <div class="detail-card">
                        <i class="fas fa-clock detail-icon"></i>
                        <div class="detail-label">Waktu Bermain</div>
                        <div class="detail-value"><?php echo $time_range; ?></div>
                    </div>

                    <div class="detail-card">
                        <i class="fas fa-money-bill-wave detail-icon"></i>
                        <div class="detail-label">Total Pembayaran</div>
                        <div class="detail-value price-highlight">Rp <?php echo number_format($booking_details['total_harga'], 0, ',', '.'); ?></div>
                    </div>
                </div>

                <!-- Payment Instructions -->
                <div class="payment-section">
                    <h3 class="payment-title">
                        <i class="fas fa-credit-card"></i>
                        Instruksi Pembayaran
                    </h3>
                    <p class="payment-subtitle">Silakan ikuti panduan berikut untuk menyelesaikan pembayaran dengan aman</p>

                    <div class="payment-method">
                        <div class="method-header">
                            <div class="method-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div class="method-name"><?php echo htmlspecialchars($payment_details['type']); ?></div>
                        </div>
                        <div class="method-details"><?php echo htmlspecialchars($payment_details['note']); ?></div>

                        <div class="payment-guide">
                            <div class="guide-title">
                                <i class="fas fa-list-check"></i>
                                Panduan Pembayaran
                            </div>
                            <ol class="guide-steps">
                                <?php
                                $instructions = explode("\n", $payment_details['instructions']);
                                foreach ($instructions as $instruction) {
                                    $instruction = trim($instruction);
                                    if (!empty($instruction)) {
                                        echo "<li>" . htmlspecialchars($instruction) . "</li>";
                                    }
                                }
                                ?>
                            </ol>
                        </div>
                    </div>
                </div>

                <!-- Payment Deadline -->
                <div class="deadline-section">
                    <h4 class="deadline-title">
                        <i class="fas fa-exclamation-triangle"></i>
                        Batas Waktu Pembayaran
                    </h4>
                    <div class="deadline-time"><?php echo $payment_deadline; ?></div>
                    <div class="deadline-warning">
                        Reservasi akan otomatis dibatalkan apabila pembayaran tidak diterima dalam batas waktu yang telah ditentukan.
                    </div>
                </div>

                <!-- Payment Confirmation -->
                <div class="confirmation-section">
                    <h3 class="confirmation-title">Konfirmasi Pembayaran</h3>
                    <p style="text-align: center; color: #6b7280; margin-bottom: 30px;">
                        Masukkan detail pembayaran Anda untuk menyelesaikan reservasi
                    </p>

                    <form class="confirmation-form" action="user/payment.php" method="POST">
                        <input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>">

                        <div class="form-group">
                            <label class="form-label" for="payment_method">
                                <i class="fas fa-wallet"></i> Metode Pembayaran
                            </label>
                            <select class="form-input" id="payment_method" name="payment_method" required>
                                <option value="">Pilih Metode Pembayaran</option>
                                <option value="Cash" <?php echo ($booking_details['metode_pembayaran'] == 'Cash') ? 'selected' : ''; ?>>Cash</option>
                                <option value="DANA" <?php echo ($booking_details['metode_pembayaran'] == 'DANA') ? 'selected' : ''; ?>>DANA</option>
                                <option value="GoPay" <?php echo ($booking_details['metode_pembayaran'] == 'GoPay') ? 'selected' : ''; ?>>GoPay</option>
                                <option value="OVO" <?php echo ($booking_details['metode_pembayaran'] == 'OVO') ? 'selected' : ''; ?>>OVO</option>
                                <option value="Transfer Bank" <?php echo ($booking_details['metode_pembayaran'] == 'Transfer Bank') ? 'selected' : ''; ?>>Transfer Bank</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="transaction_id">
                                <i class="fas fa-hashtag"></i> ID Transaksi / Nomor Referensi
                            </label>
                            <input type="text" class="form-input" id="transaction_id" name="transaction_id"
                                placeholder="Masukkan ID transaksi atau nomor referensi" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="payment_amount">
                                <i class="fas fa-dollar-sign"></i> Jumlah Pembayaran
                            </label>
                            <input type="number" class="form-input" id="payment_amount" name="payment_amount"
                                value="<?php echo $booking_details['total_harga']; ?>" readonly>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="notes">
                                <i class="fas fa-sticky-note"></i> Catatan (Opsional)
                            </label>
                            <textarea class="form-input" id="notes" name="notes" rows="3"
                                placeholder="Tambahkan catatan jika diperlukan"></textarea>
                        </div>

                        <button type="submit" class="btn-submit" name="confirm_payment">
                            <i class="fas fa-check-circle"></i>
                            Konfirmasi Pembayaran
                        </button>
                    </form>
                </div>

                <!-- Back Button -->
                <div style="text-align: center;">
                    <a href="user/dashboard.php" class="back-btn">
                        <i class="fas fa-arrow-left"></i>
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add some interactive enhancements
        document.addEventListener('DOMContentLoaded', function() {
            // Animate cards on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observe all detail cards
            document.querySelectorAll('.detail-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });

            // Form validation enhancement
            const form = document.querySelector('.confirmation-form');
            const submitBtn = document.querySelector('.btn-submit');

            form.addEventListener('input', function() {
                const isValid = form.checkValidity();
                submitBtn.style.opacity = isValid ? '1' : '0.6';
            });

            // Initial check
            submitBtn.style.opacity = form.checkValidity() ? '1' : '0.6';
        });
    </script>
</body>

</html>