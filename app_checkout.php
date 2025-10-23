<?php
session_start();
include 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['staff_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all active storage sessions
$active_sessions = $conn->query("
    SELECT s.id as session_id, l.locker_number, s.checkin_time 
    FROM storage_sessions s
    JOIN lockers l ON s.locker_id = l.id
    WHERE s.status = 'Active'
    ORDER BY s.checkin_time ASC
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>📤 Luggage Check-Out</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3 class="mb-4">📤 Luggage Check-Out</h3>

    <?php if ($active_sessions->num_rows > 0) { ?>
        <form action="checkout_process.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Select Active Luggage</label>
                <select name="session_id" class="form-control" required>
                    <option value="">-- Select Luggage to Check-Out --</option>
                    <?php while ($row = $active_sessions->fetch_assoc()) { ?>
                        <option value="<?php echo $row['session_id']; ?>">
                            ID: <?php echo $row['session_id']; ?> - Locker: <?php echo $row['locker_number']; ?> - Checked in at: <?php echo $row['checkin_time']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit" class="btn btn-danger w-100">Check-Out Selected Luggage</button>
        </form>
    <?php } else { ?>
        <div class="alert alert-success">✅ No active luggage found!</div>
    <?php } ?>

    <a href="dashboard.php" class="btn btn-secondary mt-3">⬅ Back to Dashboard</a>
</div>

</body>
</html>
