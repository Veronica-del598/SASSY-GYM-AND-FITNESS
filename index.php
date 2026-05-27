<?php
session_start();
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'sassy_gym_db';
$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($mysqli->connect_error) {
    die('Database connection failed: ' . $mysqli->connect_error);
}
$feedback = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'register') {
        $name = trim($_POST['full_name'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';
        $membership = trim($_POST['membership'] ?? 'Starter Plan');
        if ($name && $email && $password) {
            $stmt = $mysqli->prepare('SELECT id FROM users WHERE email = ?');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows === 0) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $insert = $mysqli->prepare('INSERT INTO users (full_name, email, password_hash, membership_type, registered_at) VALUES (?, ?, ?, ?, NOW())');
                $insert->bind_param('ssss', $name, $email, $hash, $membership);
                if ($insert->execute()) {
                    $_SESSION['registered'] = true;
                    $feedback = ['type' => 'success', 'message' => 'Registration complete. Confirmation email simulated successfully.'];
                } else {
                    $feedback = ['type' => 'error', 'message' => 'Registration failed. Please try again.'];
                }
                $insert->close();
            } else {
                $feedback = ['type' => 'error', 'message' => 'This email is already registered. Please login or use another address.'];
            }
            $stmt->close();
        } else {
            $feedback = ['type' => 'error', 'message' => 'Please complete all required registration fields.'];
        }
    }
    if ($action === 'login') {
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';
        if ($email && $password) {
            $stmt = $mysqli->prepare('SELECT id, full_name, password_hash FROM users WHERE email = ?');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $stmt->bind_result($userId, $fullName, $hash);
            if ($stmt->fetch() && password_verify($password, $hash)) {
                $_SESSION['user_id'] = $userId;
                $_SESSION['user_name'] = $fullName;
                $feedback = ['type' => 'success', 'message' => 'Login successful. Welcome back to SASSY GYM AND FITNESS!'];
            } else {
                $feedback = ['type' => 'error', 'message' => 'Email or password is incorrect.'];
            }
            $stmt->close();
        } else {
            $feedback = ['type' => 'error', 'message' => 'Please provide a valid email and password.'];
        }
    }
    if ($action === 'book') {
        $name = trim($_POST['name'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $phone = trim($_POST['phone'] ?? '');
        $trainer = trim($_POST['trainer'] ?? '');
        $sessionDate = $_POST['session_date'] ?? '';
        $sessionTime = $_POST['session_time'] ?? '';
        if ($name && $email && $phone && $trainer && $sessionDate && $sessionTime) {
            $userId = $_SESSION['user_id'] ?? null;
            $insert = $mysqli->prepare('INSERT INTO bookings (user_id, client_name, client_email, client_phone, trainer_name, session_date, session_time, notes, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, "confirmed", NOW())');
            $insert->bind_param('isssssss', $userId, $name, $email, $phone, $trainer, $sessionDate, $sessionTime, $_POST['notes']);
            if ($insert->execute()) {
                $feedback = ['type' => 'success', 'message' => 'Booking confirmed. Your premium session is reserved.'];
            } else {
                $feedback = ['type' => 'error', 'message' => 'Booking could not be completed. Please try again in a moment.'];
            }
            $insert->close();
        } else {
            $feedback = ['type' => 'error', 'message' => 'Please complete all booking fields before submitting.'];
        }
    }
    if ($action === 'contact') {
        $name = trim($_POST['name'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $phone = trim($_POST['phone'] ?? '');
        $messageText = trim($_POST['message'] ?? '');
        if ($name && $email && $messageText) {
            $insert = $mysqli->prepare('INSERT INTO contact_messages (name, email, phone, message, submitted_at) VALUES (?, ?, ?, ?, NOW())');
            $insert->bind_param('ssss', $name, $email, $phone, $messageText);
            if ($insert->execute()) {
                $feedback = ['type' => 'success', 'message' => 'Message sent. Our team will reach out to you soon.'];
            } else {
                $feedback = ['type' => 'error', 'message' => 'Unable to deliver your message. Please try again.'];
            }
            $insert->close();
        } else {
            $feedback = ['type' => 'error', 'message' => 'Please fill in all required contact fields.'];
        }
    }
}
$feedbackScript = '';
if ($feedback) {
    $message = addslashes($feedback['message']);
    $type = addslashes($feedback['type']);
    $feedbackScript = "<script>window.pageFeedback = {type: '$type', message: '$message'};</script>";
}
$html = file_get_contents('index.html');
if ($html !== false) {
    echo str_replace('<!-- FEEDBACK_SCRIPT -->', $feedbackScript, $html);
} else {
    echo '<p>Unable to load website content.</p>';
}
$mysqli->close();
