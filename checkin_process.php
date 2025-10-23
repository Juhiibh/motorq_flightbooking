<?php
session_start();
include 'config.php';

if (!isset($_SESSION['staff_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $locker_type = $_POST['locker_type'];

    // Find first available locker of the given type (excluding maintenance)
    $stmt = $conn->prepare("
        SELECT id, locker_number 
        FROM lockers 
        WHERE locker_type = ? 
        AND status = 'Available' 
        LIMIT 1
    ");
    $stmt->bind_param("s", $locker_type);
    $stmt->execute();
    $result = $stmt->get_result();
    $locker = $result->fetch_assoc();

    if (!$locker) {
        echo "<script>alert('No available lockers of type $locker_type.'); window.history.back();</script>";
        exit();
    }

    $locker_id = $locker['id'];

    // Conflict handling: ensure no active session exists for this locker
    $conflictCheck = $conn->prepare("SELECT id FROM storage_sessions WHERE locker_id = ? AND status = 'Active' LIMIT 1");
    $conflictCheck->bind_param("i", $locker_id);
    $conflictCheck->execute();
    $conflictResult = $conflictCheck->get_result();

    if ($conflictResult->num_rows > 0) {
        echo "<script>alert('Locker is already in use. Please select another.'); window.history.back();</script>";
        exit();
    }

    // Create a new storage session
    $stmt2 = $conn->prepare("
        INSERT INTO storage_sessions (locker_id, checkin_time, status, payment_status) 
        VALUES (?, NOW(), 'Active', 'Pending')
    ");
    $stmt2->bind_param("i", $locker_id);
    $stmt2->execute();

    // Mark locker as occupied
    $conn->query("UPDATE lockers SET status = 'Occupied' WHERE id = $locker_id");

    echo "<script>alert('✅ Luggage Checked-In Successfully!\\nLocker Number: {$locker['locker_number']}'); 
    window.location.href = 'dashboard.php';</script>";
}
?>
