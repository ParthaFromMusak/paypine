<?php
error_reporting(E_ALL);
ini_set('display_errors', 0); // Turned off for production safety

include "admin/db.php";

if (!isset($_GET['q'])) {
    die("Invalid request.");
}

$hashid = $_GET['q'];

// Securely fetch order details
$query = "SELECT * from custom_ad_credit_orders where order_hash = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $hashid);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Payment link not found.");
}

$data = $result->fetch_assoc();

// Status Redirection Logic
if ($data['order_status'] == "0") {
    header("Location: https://example.com/myOtherPage.php");
    exit;
} elseif ($data['order_status'] == "2") {
    header("Location: https://example2.com/myOtherPage.php");
    exit;
}

// Mobile Detection Function
function isMobile() {
    return preg_match('/(android|iphone|ipod|blackberry|windows phone)/i', $_SERVER['HTTP_USER_AGENT']);
}

// UPI Configuration
$upi_vpa = "h789m09006.ibz@icici";
$payee_name = "H789 Media and Tech Pvt Ltd";
$amount = number_format($data['total_amount'], 2, '.', '');
$transaction_note = $data['order_hash'];
// Standard UPI URI format
$upi_url = "upi://pay?pa={$upi_vpa}&pn=" . urlencode($payee_name) . "&am={$amount}&cu=INR&tn=" . urlencode($transaction_note);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Payment for <?= htmlspecialchars($data['business_name']) ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');

        :root {
            --primary: #4F46E5;
            --primary-dark: #3730A3;
            --bg-soft: #F8FAFC;
            --text-main: #1E293B;
            --text-muted: #64748B;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #EEF2FF;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--text-main);
        }

        /* Sticky Timer */
        .timer-bar {
            position: fixed;
            top: 0;
            width: 100%;
            background: #10B981;
            color: white;
            text-align: center;
            padding: 10px;
            font-weight: 700;
            z-index: 1000;
            font-size: 14px;
            transition: background 0.5s ease;
        }

        /* Card Container */
        .checkout-card {
            width: 95%;
            max-width: 420px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin: 60px 15px 100px 15px;
            position: relative;
        }

        /* Big QR Section at Top */
        .qr-header {
            background: #fff;
            padding: 40px 20px 30px 20px;
            text-align: center;
            border-bottom: 1px dashed #E2E8F0;
        }

        #qrcode {
            display: inline-block;
            padding: 15px;
            background: white;
            border: 8px solid #F1F5F9;
            border-radius: 20px;
        }

        #qrcode img {
            width: 220px !important; /* Forces Big QR */
            height: 220px !important;
        }

        .qr-label {
            margin-top: 15px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--text-muted);
            font-weight: 700;
        }

        /* Body Details */
        .card-content {
            padding: 30px 24px;
            text-align: center;
        }

        .biz-name {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .order-info {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 25px;
        }

        .amount-box {
            background: #F8FAFC;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid #E2E8F0;
        }

        .amount-label {
            display: block;
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 5px;
        }

        .amount-value {
            font-size: 32px;
            font-weight: 800;
            color: var(--primary);
        }

        /* Payment Buttons */
        .pay-btn {
            background: var(--primary);
            color: white;
            border: none;
            width: 100%;
            padding: 18px;
            font-size: 18px;
            font-weight: 700;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4);
        }

        .pay-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* Mobile Fixed Button */
        @media (max-width: 768px) {
            .mobile-fixed-action {
                position: fixed;
                bottom: 0;
                left: 0;
                width: 100%;
                background: white;
                padding: 15px;
                box-shadow: 0 -10px 20px rgba(0,0,0,0.05);
                z-index: 1000;
            }
            .mobile-fixed-action .pay-btn {
                border-radius: 12px;
            }
        }

        /* Timeout Overlay */
        #timeout-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            z-index: 9999;
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
        }

        .reload-link {
            background: #F59E0B;
            color: #000;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 700;
            text-decoration: none;
            margin-top: 20px;
        }

        .payment-logos {
            margin-top: 20px;
            opacity: 0.5;
            max-width: 180px;
        }
    </style>
</head>
<body>

    <div class="timer-bar" id="timerwrapper">
        <span id="timer">Session expires in: 10:00</span>
    </div>

    <div id="timeout-overlay">
        <h2>⌛ Session Expired</h2>
        <p>This payment request has timed out for security.</p>
        <a href="?q=<?= $data['order_hash'] ?>" class="reload-link">Refresh to Pay</a>
    </div>

    <main class="checkout-card" id="cardbody">
        <!-- TOP: BIG QR CODE -->
        <div class="qr-header">
            <div id="qrcode"></div>
            <div class="qr-label">Scan to pay with any UPI app</div>
        </div>

        <!-- MIDDLE: Order Details -->
        <div class="card-content">
            <div class="biz-name"><?= htmlspecialchars($data['business_name']) ?></div>
            <div class="order-info">
                Purchasing <b><?= $data['selected_units'] ?> Units</b> (<?= $data['total_credits'] ?> Credits)
            </div>

            <div class="amount-box">
                <span class="amount-label">TOTAL PAYABLE</span>
                <span class="amount-value">₹<?= number_format($data['total_amount'], 2) ?></span>
            </div>

            <!-- DESKTOP BUTTON -->
            <?php if (!isMobile()): ?>
                <button class="pay-btn" onclick="payWithUPI()">Pay Now</button>
            <?php endif; ?>

            <img src="https://res.cloudinary.com/parthasaha/image/upload/v1740595832/paymentprocess/IMA-Trivandrum-payments.png" class="payment-logos" alt="UPI Methods">
        </div>
    </main>

    <!-- MOBILE FIXED BUTTON -->
    <?php if (isMobile()): ?>
        <div class="mobile-fixed-action">
            <button class="pay-btn" onclick="payWithUPI()">🚀 Open UPI App to Pay</button>
        </div>
    <?php endif; ?>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        // 1. Generate QR Code
        const upiString = "<?= $upi_url ?>";
        new QRCode(document.getElementById("qrcode"), {
            text: upiString,
            width: 256,
            height: 256,
            colorDark: "#1E293B",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });

        // 2. UPI Payment Handler
        function payWithUPI() {
            window.location.href = upiString;
        }

        // 3. Optimized Countdown Timer
        function startCountdown(duration) {
            let timer = duration, minutes, seconds;
            const display = document.querySelector('#timer');
            const wrapper = document.querySelector('#timerwrapper');
            const overlay = document.querySelector('#timeout-overlay');
            const card = document.querySelector('#cardbody');

            const countdownInterval = setInterval(function () {
                minutes = parseInt(timer / 60, 10);
                seconds = parseInt(timer % 60, 10);

                minutes = minutes < 10 ? "0" + minutes : minutes;
                seconds = seconds < 10 ? "0" + seconds : seconds;

                display.textContent = "Session expires in: " + minutes + ":" + seconds;

                // Warning state at 1 minute
                if (timer <= 60) {
                    wrapper.style.background = "#EF4444";
                }

                if (--timer < 0) {
                    clearInterval(countdownInterval);
                    overlay.style.display = "flex";
                    card.style.filter = "blur(10px)";
                    document.querySelector('.mobile-fixed-action').style.display = "none";
                }
            }, 1000);
        }

        // Start 10-minute timer
        window.onload = function () {
            startCountdown(10 * 60);
        };
    </script>
</body>
</html>