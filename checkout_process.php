<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $session_id = $_POST['session_id'];

    // 1. Get session & locker info
    $session = $conn->prepare("
        SELECT s.id, s.checkin_time, s.locker_id, l.locker_number 
        FROM storage_sessions s
        JOIN lockers l ON s.locker_id = l.id
        WHERE s.id = ? AND s.status = 'Active'
    ");
    $session->bind_param("i", $session_id);
    $session->execute();
    $session_result = $session->get_result();

    if ($session_result->num_rows === 0) {
        die("❌ Session not found or already checked out!");
    }
    $session_data = $session_result->fetch_assoc();

    $locker_id = $session_data['locker_id'];
    $locker_number = $session_data['locker_number'];

    // 2. Calculate duration & billing
    $checkin_time = new DateTime($session_data['checkin_time']);
    $checkout_time = new DateTime();
    $interval = $checkin_time->diff($checkout_time);
    $hours = $interval->h + ($interval->days * 24);
    if ($interval->i > 0) { 
        $hours += 1; // round up partial hours
    }

    // Overstay detection
    $overstay = ($hours > 6) ? "⚠ Overstay Alert: Luggage stored for more than 6 hours!" : "";

    // Fee table
    if ($hours <= 1) {
        $billing_amount = 100;
    } elseif ($hours <= 3) {
        $billing_amount = 200;
    } elseif ($hours <= 6) {
        $billing_amount = 300;
    } else {
        $billing_amount = 500; // Max per day
    }

    // 3. Update session & locker
    $update_session = $conn->prepare("
        UPDATE storage_sessions 
        SET checkout_time = ?, status = 'Completed', payment_status = 'Completed', billing_amount = ? 
        WHERE id = ?
    ");
    $checkout_time_str = $checkout_time->format('Y-m-d H:i:s');
    $update_session->bind_param("sdi", $checkout_time_str, $billing_amount, $session_id);
    $update_session->execute();

    $update_locker = $conn->prepare("UPDATE lockers SET status = 'Available' WHERE id = ?");
    $update_locker->bind_param("i", $locker_id);
    $update_locker->execute();

    // 4. Show receipt
    echo "<h2>✅ Luggage Checked Out Successfully</h2>";
    echo "<p><strong>Locker Number:</strong> {$locker_number}</p>";
    echo "<p><strong>Check-in Time:</strong> {$checkin_time->format('Y-m-d H:i:s')}</p>";
    echo "<p><strong>Check-out Time:</strong> {$checkout_time->format('Y-m-d H:i:s')}</p>";
    echo "<p><strong>Total Duration:</strong> {$hours} hour(s)</p>";
    echo "<p><strong>Billing Amount:</strong> ₹{$billing_amount}</p>";
    if ($overstay) {
        echo "<p style='color:red; font-weight:bold;'>$overstay</p>";
    }
    echo "<a href='dashboard.php'>⬅ Back to Dashboard</a>";
}
?>
