<?php
session_start();
include 'config.php';

if (!isset($_SESSION['staff_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>📦 Luggage Check-In</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2>📦 Luggage Check-In</h2>
    <hr>

    <form action="checkin_process.php" method="POST" class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Select Locker Type</label>
            <select name="locker_type" class="form-control" required>
                <option value="">--Select--</option>
                <option value="Small">Small</option>
                <option value="Medium">Medium</option>
                <option value="Large">Large</option>
                <option value="Special">Special</option>
            </select>
        </div>
        <div class="col-md-4 align-self-end">
            <button type="submit" class="btn btn-success w-100">Check-In Luggage</button>
        </div>
    </form>

    <a href="dashboard.php" class="btn btn-secondary mt-4">⬅ Back to Dashboard</a>
</div>

</body>
</html>
