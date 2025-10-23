<?php
session_start();
include 'config.php';

if (!isset($_SESSION['staff_id'])) {
    header("Location: login.php");
    exit();
}

// Overstay limit in minutes (1 hr 30 mins = 90 minutes)
$max_minutes = 90;

// Overstay Alerts (> 1 hr 30 mins)
$overstays = $conn->query("
    SELECT s.id, l.locker_number, s.checkin_time, TIMESTAMPDIFF(MINUTE, s.checkin_time, NOW()) as minutes_stayed
    FROM storage_sessions s
    JOIN lockers l ON s.locker_id = l.id
    WHERE s.status = 'Active' 
    AND TIMESTAMPDIFF(MINUTE, s.checkin_time, NOW()) > $max_minutes
");

// All active (occupied) lockers with duration
$occupiedLockers = $conn->query("
    SELECT s.id, l.locker_number, s.checkin_time, TIMESTAMPDIFF(MINUTE, s.checkin_time, NOW()) as minutes_stayed
    FROM storage_sessions s
    JOIN lockers l ON s.locker_id = l.id
    WHERE s.status = 'Active'
    ORDER BY s.checkin_time ASC
");

// Revenue report
$totalRevenue = $conn->query("
    SELECT SUM(billing_amount) as total 
    FROM storage_sessions 
    WHERE payment_status = 'Completed'
")->fetch_assoc()['total'] ?? 0;

$hourlyRevenue = $conn->query("
    SELECT SUM(billing_amount) as total 
    FROM storage_sessions 
    WHERE payment_status = 'Completed' 
    AND checkout_time IS NOT NULL 
    AND TIMESTAMPDIFF(MINUTE, checkin_time, checkout_time) <= $max_minutes
")->fetch_assoc()['total'] ?? 0;

$dayPassRevenue = $conn->query("
    SELECT SUM(billing_amount) as total 
    FROM storage_sessions 
    WHERE payment_status = 'Completed' 
    AND TIMESTAMPDIFF(MINUTE, checkin_time, checkout_time) > $max_minutes
")->fetch_assoc()['total'] ?? 0;

// Locker utilization (all lockers)
$lockerUtilization = $conn->query("
    SELECT l.locker_number, COUNT(s.id) as usage_count
    FROM lockers l
    LEFT JOIN storage_sessions s ON s.locker_id = l.id
    GROUP BY l.locker_number
    ORDER BY usage_count DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>⚠ Overstay Alerts & Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <!-- Overstay Alerts -->
    <h2>⚠ Overstay Alerts (Over 1 hr 30 mins)</h2>
    <hr>
    <?php if ($overstays->num_rows > 0): ?>
        <table class="table table-bordered">
            <thead class="table-danger">
                <tr>
                    <th>Locker Number</th>
                    <th>Check-In Time</th>
                    <th>Time Stayed</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $overstays->fetch_assoc()): 
                    $hours = floor($row['minutes_stayed'] / 60);
                    $minutes = $row['minutes_stayed'] % 60;
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['locker_number']); ?></td>
                        <td><?php echo htmlspecialchars($row['checkin_time']); ?></td>
                        <td><?php echo "{$hours} hr {$minutes} min"; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-success">✅ No overstays detected</div>
    <?php endif; ?>

    <!-- All Occupied Lockers -->
  <?php
// Recently checked out luggage sessions (last 7 days)
$recentCheckouts = $conn->query("
    SELECT s.id, l.locker_number, s.checkin_time, s.checkout_time,
           TIMESTAMPDIFF(MINUTE, s.checkin_time, s.checkout_time) as minutes_stayed
    FROM storage_sessions s
    JOIN lockers l ON s.locker_id = l.id
    WHERE s.status = 'Completed' 
      AND s.checkout_time >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    ORDER BY s.checkout_time DESC
");
?>

<!-- Recently Checked-Out Luggage -->
<h2 class="mt-5">🧳 Recently Checked-Out Luggage (Last 7 Days)</h2>
<hr>
<?php if ($recentCheckouts->num_rows > 0): ?>
    <table class="table table-bordered">
        <thead class="table-success">
            <tr>
                <th>Locker Number</th>
                <th>Check-In Time</th>
                <th>Check-Out Time</th>
                <th>Duration</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $recentCheckouts->fetch_assoc()):
                $hours = floor($row['minutes_stayed'] / 60);
                $minutes = $row['minutes_stayed'] % 60;
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['locker_number']); ?></td>
                    <td><?php echo htmlspecialchars($row['checkin_time']); ?></td>
                    <td><?php echo htmlspecialchars($row['checkout_time']); ?></td>
                    <td><?php echo "{$hours} hr {$minutes} min"; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <div class="alert alert-info">No recent checkouts in the last 7 days.</div>
<?php endif; ?>


    <!-- Revenue Report -->
    <h2 class="mt-5">📊 Revenue Report</h2>
    <hr>
    <p><strong>Total Revenue:</strong> ₹<?php echo number_format($totalRevenue, 2); ?></p>
    <p><strong>Hourly Revenue (≤ 1.5 hrs):</strong> ₹<?php echo number_format($hourlyRevenue, 2); ?></p>
    <p><strong>Day Pass Revenue (> 1.5 hrs):</strong> ₹<?php echo number_format($dayPassRevenue, 2); ?></p>

    <!-- Locker Utilization -->
    <h2 class="mt-5">📦 Locker Utilization</h2>
    <hr>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Locker</th>
                <th>Usage Count</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($locker = $lockerUtilization->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($locker['locker_number']); ?></td>
                    <td><?php echo htmlspecialchars($locker['usage_count']); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary mt-4">⬅ Back to Dashboard</a>
</div>

</body>
</html>
