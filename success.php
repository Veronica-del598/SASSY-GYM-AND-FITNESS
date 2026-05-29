<?php
$bookingId = (int)($_GET['booking_id'] ?? 0);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Success | SASSY GYM AND FITNESS</title>
    <link rel="stylesheet" href="style.css">
    <meta http-equiv="refresh" content="4;url=index.html">
</head>
<body style="min-height:100vh;background:linear-gradient(180deg,#050505 0%, #0b0b0b 100%);color:#fff;display:grid;place-items:center;">
    <main class="container" style="max-width:820px;text-align:center;">
        <section class="glass-card reveal" style="padding:2rem;border-radius:32px;">
            <p class="eyebrow">Booking Confirmed</p>
            <h1 style="margin-top:0;font-size:clamp(2.2rem, 5vw, 3rem);">Your session is reserved successfully.</h1>
            <p style="color:#e6e6e6;line-height:1.8;">The booking has been confirmed and your membership plan is now linked to the session. You will be redirected to the home page shortly.</p>
            <p style="color:#ffbf75;">Booking ID: <?php echo (int)$bookingId; ?></p>
            <a class="btn btn-primary" href="index.html">Go to Home</a>
        </section>
    </main>
</body>
</html>
