<?php
session_start();
include 'config.php';

if (!isset($_SESSION['staff_id'])) {
    header("Location: login.php");
    exit();
}

// Today's revenue
$todayRevenue = $conn->query("
    SELECT SUM(billing_amount) as total 
    FROM storage_sessions 
    WHERE payment_status='Completed' 
    AND DATE(checkout_time) = CURDATE()
")->fetch_assoc()['total'] ?? 0;

// This month's revenue
$monthRevenue = $conn->query("
    SELECT SUM(billing_amount) as total 
    FROM storage_sessions 
    WHERE payment_status='Completed' 
    AND MONTH(checkout_time) = MONTH(CURDATE()) 
    AND YEAR(checkout_time) = YEAR(CURDATE())
")->fetch_assoc()['total'] ?? 0;

// Total revenue
$totalRevenue = $conn->query("
    SELECT SUM(billing_amount) as total 
    FROM storage_sessions 
    WHERE payment_status='Completed'
")->fetch_assoc()['total'] ?? 0;

// Hourly revenue for today
$hourlyToday = $conn->query("
    SELECT HOUR(checkout_time) as hour, SUM(billing_amount) as total
    FROM storage_sessions
    WHERE payment_status='Completed' 
    AND DATE(checkout_time) = CURDATE()
    GROUP BY HOUR(checkout_time)
    ORDER BY hour
")->fetch_all(MYSQLI_ASSOC);

// Top 5 most used lockers
$topLockers = $conn->query("
    SELECT lockers.locker_number, COUNT(storage_sessions.id) as usage_count
    FROM storage_sessions
    JOIN lockers ON storage_sessions.locker_id = lockers.id
    GROUP BY lockers.locker_number
    ORDER BY usage_count DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Peak check-in hours (all time)
$peakHours = $conn->query("
    SELECT HOUR(checkin_time) as hour, COUNT(*) as count
    FROM storage_sessions
    GROUP BY HOUR(checkin_time)
    ORDER BY count DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>📊 Analytics & Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2>📊 Analytics & Reports</h2>
    <hr>

    <!-- Revenue Cards -->
    <div class="row text-center mb-4">
        <div class="col-md-4">
            <div class="card bg-success text-white p-3">
                <h5>Today's Revenue</h5>
                <h3>₹<?php echo number_format($todayRevenue, 2); ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white p-3">
                <h5>This Month's Revenue</h5>
                <h3>₹<?php echo number_format($monthRevenue, 2); ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-dark text-white p-3">
                <h5>Total Revenue</h5>
                <h3>₹<?php echo number_format($totalRevenue, 2); ?></h3>
            </div>
        </div>
    </div>

    <!-- Hourly Revenue -->
    <h4>💰 Hourly Revenue (Today)</h4>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Hour</th>
                <th>Total Revenue</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($hourlyToday as $h): ?>
                <tr>
                    <td><?php echo $h['hour'] . ":00"; ?></td>
                    <td>₹<?php echo number_format($h['total'], 2); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Top 5 Lockers -->
    <h4>🔝 Top 5 Most Used Lockers</h4>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Locker Number</th>
                <th>Usage Count</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($topLockers as $locker): ?>
                <tr>
                    <td><?php echo $locker['locker_number']; ?></td>
                    <td><?php echo $locker['usage_count']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Peak Hours -->
    <h4>⏰ Peak Check-In Hours</h4>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Hour</th>
                <th>Check-Ins</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($peakHours as $p): ?>
                <tr>
                    <td><?php echo $p['hour'] . ":00"; ?></td>
                    <td><?php echo $p['count']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary mt-4">⬅ Back to Dashboard</a>
</div>

</body>
</html>
