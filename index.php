<?php
session_start();
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// local hosting
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'sassy_gym_db';

// infinite hosting
// $dbHost = 'sql210.infinityfree.com';
// $dbUser = 'if0_42046969';
// $dbPass = 'sassygym4353';
// $dbName = 'sassy_gym_db';


$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($mysqli->connect_error) {
    die('Database connection failed: ' . $mysqli->connect_error);
}
$feedback = null;

if (isset($_GET['action']) && $_GET['action'] === 'plans_json') {
    $result = $mysqli->query('SELECT name, price FROM memberships ORDER BY id');
    $plans = [];
    while ($row = $result->fetch_assoc()) {
        $plans[] = ['name' => $row['name'], 'price' => '$' . number_format((float)$row['price'], 2)];
    }
    header('Content-Type: application/json');
    echo json_encode($plans);
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'availability_json') {
    $stmt = $mysqli->prepare('SELECT t.name, t.specialization, a.available_date, a.available_time FROM trainers t JOIN trainer_availability a ON a.trainer_id = t.id WHERE a.is_booked = 0 ORDER BY t.name, a.available_date, a.available_time');
    $stmt->execute();
    $result = $stmt->get_result();
    $trainers = [];
    while ($row = $result->fetch_assoc()) {
        if (!isset($trainers[$row['name']])) {
            $trainers[$row['name']] = ['name' => $row['name'], 'specialization' => $row['specialization'], 'availability' => []];
        }
        $dateKey = $row['available_date'];
        if (!isset($trainers[$row['name']]['availability'][$dateKey])) {
            $trainers[$row['name']]['availability'][$dateKey] = ['date' => $dateKey, 'times' => []];
        }
        $trainers[$row['name']]['availability'][$dateKey]['times'][] = $row['available_time'];
    }
    $output = [];
    foreach ($trainers as $trainer) {
        $trainer['availability'] = array_values($trainer['availability']);
        $output[] = $trainer;
    }
    header('Content-Type: application/json');
    echo json_encode($output);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'book') {
        $name = trim($_POST['name'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $phone = trim($_POST['phone'] ?? '');
        $trainer = trim($_POST['trainer'] ?? '');
        $membershipPlan = trim($_POST['membership_plan'] ?? '');
        $sessionDate = $_POST['session_date'] ?? '';
        $sessionTime = $_POST['session_time'] ?? '';
        $notes = trim($_POST['notes'] ?? '');

        if ($name && $email && $phone && $trainer && $membershipPlan && $sessionDate && $sessionTime) {
            $availabilityStmt = $mysqli->prepare('SELECT id FROM trainer_availability WHERE trainer_id = (SELECT id FROM trainers WHERE name = ?) AND available_date = ? AND available_time = ? AND is_booked = 0 LIMIT 1');
            $availabilityStmt->bind_param('sss', $trainer, $sessionDate, $sessionTime);
            $availabilityStmt->execute();
            $availabilityStmt->bind_result($availabilityId);
            if ($availabilityStmt->fetch()) {
                $availabilityStmt->close();
                $insert = $mysqli->prepare('INSERT INTO bookings (user_id, client_name, client_email, client_phone, trainer_name, membership_plan, session_date, session_time, notes, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, "pending", NOW())');
                $userId = !empty($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
                $insert->bind_param('issssssss', $userId, $name, $email, $phone, $trainer, $membershipPlan, $sessionDate, $sessionTime, $notes);
                if ($insert->execute()) {
                    $bookingId = $insert->insert_id;
                    $update = $mysqli->prepare('UPDATE trainer_availability SET is_booked = 1 WHERE id = ?');
                    $update->bind_param('i', $availabilityId);
                    $update->execute();
                    $update->close();
                    $insert->close();
                    header('Location: checkout.php?booking_id=' . $bookingId);
                    exit;
                }
                $insert->close();
                $feedback = ['type' => 'error', 'message' => 'Booking could not be completed. Please try again.'];
            } else {
                $availabilityStmt->close();
                $feedback = ['type' => 'error', 'message' => 'That trainer slot is no longer available. Please pick another date or time.'];
            }
        } else {
            $feedback = ['type' => 'error', 'message' => 'Please complete all booking fields before submitting.'];
        }
    }

    if ($action === 'confirm_checkout') {
        $bookingId = (int)($_POST['booking_id'] ?? 0);
        $stmt = $mysqli->prepare('UPDATE bookings SET status = "confirmed" WHERE id = ?');
        $stmt->bind_param('i', $bookingId);
        if ($stmt->execute()) {
            header('Location: index.php?action=success&booking_id=' . $bookingId);
            exit;
        }
        $feedback = ['type' => 'error', 'message' => 'Your checkout could not be confirmed. Please try again.'];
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
if (isset($_GET['action']) && $_GET['action'] === 'checkout') {
    header('Location: checkout.php?booking_id=' . (int)($_GET['booking_id'] ?? 0));
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'success') {
    header('Location: success.php?booking_id=' . (int)($_GET['booking_id'] ?? 0));
    exit;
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
