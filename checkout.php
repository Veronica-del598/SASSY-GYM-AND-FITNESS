<?php
session_start();
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'sassy_gym';

$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

if ($mysqli->connect_error) {
    die('Database connection failed: ' . $mysqli->connect_error);
}

$bookingId = (int)($_GET['booking_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookingId = (int)($_POST['booking_id'] ?? 0);
    $stmt = $mysqli->prepare('UPDATE bookings SET status = "confirmed" WHERE id = ?');
    $stmt->bind_param('i', $bookingId);
    if ($stmt->execute()) {
        $stmt->close();
        $mysqli->close();
        header('Location: success.php?booking_id=' . $bookingId);
        exit;
    }
    $error = 'Unable to confirm your booking. Please try again.';
} else {
    $error = null;
}

$stmt = $mysqli->prepare('SELECT client_name, client_email, trainer_name, membership_plan, session_date, session_time, status FROM bookings WHERE id = ?');
$stmt->bind_param('i', $bookingId);
$stmt->execute();
$stmt->bind_result($clientName, $clientEmail, $trainerName, $membershipPlan, $sessionDate, $sessionTime, $status);
$booking = $stmt->fetch() ? [
    'client_name' => $clientName,
    'client_email' => $clientEmail,
    'trainer_name' => $trainerName,
    'membership_plan' => $membershipPlan,
    'session_date' => $sessionDate,
    'session_time' => $sessionTime,
    'status' => $status,
] : null;
$stmt->close();
$mysqli->close();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | SASSY GYM AND FITNESS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="checkout-page">
    <main class="container checkout-shell">
        <section class="checkout-card reveal">
            <p class="eyebrow">Checkout</p>
            <h1 style="margin-top:0;font-size:clamp(2rem, 4vw, 2.8rem);">Complete your premium booking</h1>
            <p style="color:#d7d7d7;">Review your selected plan and session before confirming the booking.</p>

            <?php if ($booking): ?>
                <div class="checkout-summary">
                    <ul style="list-style:none;padding:0;margin:0;line-height:1.8;color:#f2f2f2;">
                        <li><strong>Client:</strong> <?php echo htmlspecialchars((string)($booking['client_name'] ?? '')); ?></li>
                        <li><strong>Email:</strong> <?php echo htmlspecialchars((string)($booking['client_email'] ?? '')); ?></li>
                        <li><strong>Membership Plan:</strong> <?php echo htmlspecialchars((string)($booking['membership_plan'] ?? '')); ?></li>
                        <li><strong>Trainer:</strong> <?php echo htmlspecialchars((string)($booking['trainer_name'] ?? '')); ?></li>
                        <li><strong>Date & Time:</strong> <?php echo htmlspecialchars((string)($booking['session_date'] ?? '')); ?> at <?php echo htmlspecialchars((string)($booking['session_time'] ?? '')); ?></li>
                        <li><strong>Status:</strong> <?php echo htmlspecialchars((string)($booking['status'] ?? 'pending')); ?></li>
                    </ul>
                </div>

                <form method="post" action="checkout.php" class="checkout-actions">
                    <input type="hidden" name="booking_id" value="<?php echo (int)$bookingId; ?>">
                    <button class="btn btn-primary" type="submit">Confirm Booking & Pay</button>
                    <a class="btn btn-secondary" href="index.html">Cancel</a>
                </form>
            <?php else: ?>
                <p style="color:#ffbf75;">No booking record was found for this session.</p>
                <a class="btn btn-primary" href="index.html">Back to Home</a>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <p style="color:#ffb27a;margin-top:1rem;"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
