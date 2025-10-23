<?php
session_start();
include 'config.php';

// Validate input
if (!isset($_POST['locker_type']) || !isset($_POST['status'])) {
    $_SESSION['message'] = "❌ Please fill all fields.";
    header("Location: dashboard.php");
    exit();
}

$locker_type = $_POST['locker_type'];
$status = $_POST['status'];

// Fetch the last locker number
$result = $conn->query("SELECT locker_number FROM lockers ORDER BY id DESC LIMIT 1");

if ($result && $result->num_rows > 0) {
    $last_locker = $result->fetch_assoc()['locker_number'];

    // Extract numeric part from locker number (T1-L05 → 5)
    preg_match('/L(\d+)/', $last_locker, $matches);
    $next_number = isset($matches[1]) ? intval($matches[1]) + 1 : 1;
} else {
    $next_number = 1; // First locker
}

// Format locker number (T1-L01, T1-L02, etc.)
$locker_number = "T1-L" . str_pad($next_number, 2, '0', STR_PAD_LEFT);

// Insert new locker
$stmt = $conn->prepare("INSERT INTO lockers (locker_number, locker_type, status) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $locker_number, $locker_type, $status);

if ($stmt->execute()) {
    $_SESSION['message'] = "✅ Locker $locker_number added successfully!";
} else {
    $_SESSION['message'] = "❌ Failed to add locker.";
}

header("Location: dashboard.php");
exit();
?>
