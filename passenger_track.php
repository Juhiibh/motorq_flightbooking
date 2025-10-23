<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Track Luggage - Passenger Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark sticky-top">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">Track My Luggage</span>
    </div>
</nav>

<div class="container mt-4">
    <h3>Enter Your Session ID</h3>
    <form action="passenger_status.php" method="GET" class="p-4 bg-white shadow rounded">
        <div class="mb-3">
            <label class="form-label">Session ID</label>
            <input type="text" name="session_id" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Check Status</button>
    </form>
</div>

</body>
</html>
