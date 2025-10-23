<?php
session_start();
include 'config.php';

if (!isset($_SESSION['staff_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $locker_id = intval($_GET['id']);
    $new_status = $_GET['status'];

    // Get current status
    $locker = $conn->prepare("SELECT status FROM lockers WHERE id = ?");
    $locker->bind_param("i", $locker_id);
    $locker->execute();
    $result = $locker->get_result();

    if ($result->num_rows === 0) {
        $_SESSION['error'] = "Locker not found.";
        header("Location: dashboard.php");
        exit();
    }

    $locker_data = $result->fetch_assoc();
    $current_status = $locker_data['status'];

    // Prevent changing occupied lockers to maintenance
    if ($current_status === 'Occupied' && $new_status === 'Maintenance') {
        $_SESSION['error'] = "Cannot set an occupied locker to maintenance.";
        header("Location: dashboard.php");
        exit();
    }

    // Only allow valid status changes
    if (
        ($current_status === 'Available' && $new_status === 'Maintenance') ||
        ($current_status === 'Maintenance' && $new_status === 'Available')
    ) {
        $update = $conn->prepare("UPDATE lockers SET status = ? WHERE id = ?");
        $update->bind_param("si", $new_status, $locker_id);
        $update->execute();

        $_SESSION['message'] = "Locker status updated successfully.";
    } else {
        $_SESSION['error'] = "Invalid locker status change.";
    }
}

header("Location: dashboard.php");
exit();
?>
