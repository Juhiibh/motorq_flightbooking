<?php
session_start();
include 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['staff_id'])) {
    header("Location: login.php");
    exit();
}

// Get locker statistics
$total_lockers = $conn->query("SELECT COUNT(*) as total FROM lockers")->fetch_assoc()['total'] ?? 0;
$available_lockers = $conn->query("SELECT COUNT(*) as total FROM lockers WHERE status='Available'")->fetch_assoc()['total'] ?? 0;
$occupied_lockers = $conn->query("SELECT COUNT(*) as total FROM lockers WHERE status='Occupied'")->fetch_assoc()['total'] ?? 0;
$maintenance_lockers = $conn->query("SELECT COUNT(*) as total FROM lockers WHERE status='Maintenance'")->fetch_assoc()['total'] ?? 0;

// Get all lockers
$lockers = $conn->query("SELECT * FROM lockers");

// Overstay alerts (> 6 hours)
// Overstay alerts (> 1 hour 30 minutes)
$max_minutes = 90;
$overstay = $conn->query("
    SELECT s.*, l.locker_number 
    FROM storage_sessions s
    JOIN lockers l ON s.locker_id = l.id
    WHERE s.status = 'Active' 
    AND TIMESTAMPDIFF(MINUTE, s.checkin_time, NOW()) > $max_minutes
");


// Revenue reports
$total_revenue = $conn->query("SELECT SUM(billing_amount) as total FROM storage_sessions WHERE status='Completed'")->fetch_assoc()['total'] ?? 0;
$hourly_revenue = $conn->query("SELECT SUM(billing_amount) as total FROM storage_sessions WHERE status='Completed' AND billing_amount < 500")->fetch_assoc()['total'] ?? 0;
$daypass_revenue = $conn->query("SELECT SUM(billing_amount) as total FROM storage_sessions WHERE status='Completed' AND billing_amount = 500")->fetch_assoc()['total'] ?? 0;

// Locker utilization
$utilization = $conn->query("
    SELECT l.locker_number, COUNT(s.id) as usage_count
    FROM lockers l
    LEFT JOIN storage_sessions s ON l.id = s.locker_id
    GROUP BY l.locker_number
    ORDER BY usage_count DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Airport Luggage Storage</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <!-- AOS Animation -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"/>

    <style>
        body { background-color: #fef9f4; font-family: 'Segoe UI', sans-serif; }
        .stat-card { padding: 20px; border-radius: 20px; color: white; }
        .bg-soft-blue { background: linear-gradient(135deg, #89CFF0, #4682B4); }
        .bg-soft-green { background: linear-gradient(135deg, #98FB98, #3CB371); }
        .bg-soft-red { background: linear-gradient(135deg, #FF7F7F, #B22222); }
        .bg-soft-yellow { background: linear-gradient(135deg, #FFD580, #DAA520); }
        table { background-color: white; border-radius: 15px; overflow: hidden; }
        th { background-color: #343a40; color: white; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark shadow">
    <div class="container-fluid">
        <span class="navbar-brand">✈️ Airport Luggage Storage</span>
        <span class="text-white">
            Welcome, <?php echo $_SESSION['staff_name']; ?> |
            <a href="logout.php" class="btn btn-sm btn-warning">Logout</a>
        </span>
    </div>
</nav>

<div class="container mt-4">
<?php if (isset($_SESSION['message'])) { ?>
    <div class="alert alert-success"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
<?php } ?>
<?php if (isset($_SESSION['error'])) { ?>
    <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php } ?>

<!-- Stats Cards -->
<div class="row g-4 text-center">
    <div class="col-md-3" data-aos="zoom-in">
        <div class="stat-card bg-soft-blue"><h4><?php echo $total_lockers; ?></h4><p>Total Lockers</p></div>
    </div>
    <div class="col-md-3" data-aos="zoom-in" data-aos-delay="100">
        <div class="stat-card bg-soft-green"><h4><?php echo $available_lockers; ?></h4><p>Available</p></div>
    </div>
    <div class="col-md-3" data-aos="zoom-in" data-aos-delay="200">
        <div class="stat-card bg-soft-red"><h4><?php echo $occupied_lockers; ?></h4><p>Occupied</p></div>
    </div>
    <div class="col-md-3" data-aos="zoom-in" data-aos-delay="300">
        <div class="stat-card bg-soft-yellow"><h4><?php echo $maintenance_lockers; ?></h4><p>Maintenance</p></div>
    </div>
</div>

<div class="mt-5">
    <a href="app_checkin.php" class="btn btn-success btn-lg w-100 mb-3">📦 Luggage Check-In</a>
    <a href="app_checkout.php" class="btn btn-danger btn-lg w-100 mb-3">📤 Luggage Check-Out</a>
    <a href="app_analytics.php" class="btn btn-primary btn-lg w-100">📊 Analytics & Reports</a>
</div>

<!-- Add Locker Form -->
<div class="mt-5" data-aos="fade-right">
    <h4>➕ Add New Locker</h4>
    <form action="add_locker.php" method="POST" class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Luggage Type</label>
            <select name="locker_type" class="form-control" required>
                <option value="">--Select--</option>
                <option value="Small">Small</option>
                <option value="Medium">Medium</option>
                <option value="Large">Large</option>
                <option value="Special">Special</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="Available">Available</option>
                <option value="Occupied">Occupied</option>
                <option value="Maintenance">Maintenance</option>
            </select>
        </div>
        <div class="col-md-4 align-self-end">
            <button type="submit" class="btn btn-primary w-100">Add Locker</button>
        </div>
    </form>
    <small class="text-muted">⚡ Locker number will be auto-generated.</small>
</div>

<!-- Locker Table -->
<div class="mt-5" data-aos="fade-up">
    <h4 class="mb-3">All Lockers</h4>
    <div class="row mb-3">
        <div class="col-md-4">
            <select id="lockerTypeFilter" class="form-select">
                <option value="">All Types</option>
                <option value="Small">Small</option>
                <option value="Medium">Medium</option>
                <option value="Large">Large</option>
                <option value="Special">Special</option>
            </select>
        </div>
        <div class="col-md-4">
            <input type="text" id="lockerSearch" class="form-control" placeholder="Search by Locker Number...">
        </div>
    </div>
    <table class="table table-bordered" id="lockersTable">
        <thead><tr><th>Locker Number</th><th>Type</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            <?php if ($lockers->num_rows > 0) {
                while ($row = $lockers->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['locker_number']; ?></td>
                        <td><?php echo $row['locker_type']; ?></td>
                        <td>
                            <?php
                                if ($row['status'] === 'Available') echo '<span class="badge bg-success">Available</span>';
                                elseif ($row['status'] === 'Occupied') echo '<span class="badge bg-danger">Occupied</span>';
                                else echo '<span class="badge bg-warning text-dark">Maintenance</span>';
                            ?>
                        </td>
                        <td>
                            <?php if ($row['status'] === 'Available') { ?>
                                <a href="set_maintenance.php?id=<?php echo $row['id']; ?>&status=Maintenance" class="btn btn-warning btn-sm" title="Set to Maintenance">🛠</a>
                            <?php } elseif ($row['status'] === 'Maintenance') { ?>
                                <a href="set_maintenance.php?id=<?php echo $row['id']; ?>&status=Available" class="btn btn-success btn-sm" title="Make Available">✅</a>
                            <?php } else { ?>
                                <button class="btn btn-secondary btn-sm" title="Cannot change maintenance while occupied" disabled>🔒</button>
                            <?php } ?>
                        </td>
                    </tr>
            <?php } } ?>
        </tbody>
    </table>
</div>

<div class="mt-5">
    <a href="app_overstay.php" class="btn btn-warning btn-lg w-100 mb-3">
        ⚠ Overstay (Over 1 hr 30 mins) & Detailed Reports
    </a>
</div>


<?php
// Revenue Reports
$todayRevenue = $conn->query("
    SELECT SUM(billing_amount) as total 
    FROM storage_sessions 
    WHERE DATE(checkout_time) = CURDATE() AND status = 'Completed'
")->fetch_assoc()['total'] ?? 0;

$monthRevenue = $conn->query("
    SELECT SUM(billing_amount) as total 
    FROM storage_sessions 
    WHERE MONTH(checkout_time) = MONTH(CURDATE()) 
    AND YEAR(checkout_time) = YEAR(CURDATE()) 
    AND status = 'Completed'
")->fetch_assoc()['total'] ?? 0;

$totalRevenue = $conn->query("
    SELECT SUM(billing_amount) as total 
    FROM storage_sessions 
    WHERE status = 'Completed'
")->fetch_assoc()['total'] ?? 0;

$hourlyRevenue = $conn->query("
    SELECT HOUR(checkout_time) as hour, SUM(billing_amount) as total
    FROM storage_sessions
    WHERE DATE(checkout_time) = CURDATE() AND status = 'Completed'
    GROUP BY HOUR(checkout_time)
    ORDER BY hour
");

$topLockers = $conn->query("
    SELECT l.locker_number, COUNT(s.id) as usage_count
    FROM lockers l
    JOIN storage_sessions s ON l.id = s.locker_id
    GROUP BY l.locker_number
    ORDER BY usage_count DESC
    LIMIT 5
");

$peakHours = $conn->query("
    SELECT HOUR(checkin_time) as hour, COUNT(id) as total_checkins
    FROM storage_sessions
    GROUP BY HOUR(checkin_time)
    ORDER BY total_checkins DESC
    LIMIT 5
");
?>

</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
AOS.init({ duration: 800, once: true });

document.addEventListener("DOMContentLoaded", function() {
    const typeFilter = document.getElementById("lockerTypeFilter");
    const searchInput = document.getElementById("lockerSearch");
    const tableRows = document.querySelectorAll("#lockersTable tbody tr");
    function filterTable() {
        const typeValue = typeFilter.value.toLowerCase();
        const searchValue = searchInput.value.toLowerCase();
        tableRows.forEach(row => {
            const lockerNum = row.cells[0].textContent.toLowerCase();
            const lockerType = row.cells[1].textContent.toLowerCase();
            const matchesType = typeValue === "" || lockerType === typeValue;
            const matchesSearch = lockerNum.includes(searchValue);
            row.style.display = (matchesType && matchesSearch) ? "" : "none";
        });
    }
    typeFilter.addEventListener("change", filterTable);
    searchInput.addEventListener("keyup", filterTable);
});
</script>
</body>
</html>
