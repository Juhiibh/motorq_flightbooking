<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Passenger Portal - Airport Luggage Storage</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Sticky Header -->
<nav class="navbar navbar-dark bg-dark sticky-top">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">✈️ Passenger Portal - Luggage Storage</span>
    </div>
</nav>

<div class="container mt-4">
    <h3>Check-in Your Luggage</h3>
    <p class="text-muted">This is a demo portal for passengers to simulate storage.</p>

    <form action="passenger_checkin.php" method="POST" class="p-4 bg-white shadow rounded">
        <div class="mb-3">
            <label class="form-label">Your Name</label>
            <input type="text" name="passenger_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Luggage Type</label>
            <select name="luggage_type" class="form-control" required>
                <option value="Small">Small</option>
                <option value="Medium">Medium</option>
                <option value="Large">Large</option>
                <option value="Special">Special/Fragile</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Contact Number</label>
            <input type="text" name="contact" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success w-100">Simulate Check-In</button>
    </form>
</div>

</body>
</html>
