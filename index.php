<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Airport Luggage Storage System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!-- AOS for scroll animations -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"/>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
        }

        /* Hero section with luggage image */
        .hero-section {
            position: relative;
            height: 100vh;
            background: url('assets/luggage.png.png') center/cover no-repeat;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
            animation: zoomBg 20s ease-in-out infinite alternate;
        }

        /* Dark overlay for text visibility */
        .hero-section .overlay {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 1;
        }

        /* Content above overlay */
        .hero-section .container {
            position: relative;
            z-index: 2;
        }

        /* Zoom animation */
        @keyframes zoomBg {
            0% { background-size: 100%; }
            100% { background-size: 110%; }
        }

        .feature-icon {
            font-size: 40px;
            color: #0d6efd;
        }
        .policy-card {
            transition: transform 0.3s ease-in-out;
        }
        .policy-card:hover {
            transform: translateY(-10px);
        }
    </style>
</head>
<body>

<!-- Sticky Navbar -->
<nav class="navbar navbar-dark bg-dark sticky-top">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">✈️ Airport Luggage Storage System</span>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section d-flex align-items-center justify-content-center">
    <div class="overlay"></div>
    <div class="container text-center animate__animated animate__fadeIn">
        <h1 class="display-4 fw-bold">Secure & Efficient Luggage Storage</h1>
        <p class="lead">For both airport staff and passengers</p>
        <a href="login.php" class="btn btn-primary btn-lg m-2"><i class="fa-solid fa-user-tie"></i> Staff Portal</a>
        <a href="passenger.php" class="btn btn-success btn-lg m-2"><i class="fa-solid fa-suitcase-rolling"></i> Passenger Portal</a>
    </div>
</section>

<!-- Features -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-4">
            <h2 data-aos="fade-up">Our Features</h2>
            <p class="text-muted">Making luggage storage easier than ever</p>
        </div>
        <div class="row text-center">
            <div class="col-md-4" data-aos="fade-up">
                <i class="fa-solid fa-lock feature-icon"></i>
                <h5 class="mt-3">Secure Lockers</h5>
                <p>State-of-the-art lockers for all luggage types, ensuring safety & peace of mind.</p>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <i class="fa-solid fa-clock feature-icon"></i>
                <h5 class="mt-3">Hourly Billing</h5>
                <p>Pay only for the time you store, with transparent pricing.</p>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                <i class="fa-solid fa-chart-line feature-icon"></i>
                <h5 class="mt-3">Real-time Tracking</h5>
                <p>Track storage sessions and locker availability instantly.</p>
            </div>
        </div>
    </div>
</section>

<!-- Policies -->
<section class="bg-light py-5">
    <div class="container">
        <div class="row text-center mb-4">
            <h2 data-aos="fade-up">Our Policies</h2>
        </div>
        <div class="row">
            <div class="col-md-4" data-aos="zoom-in">
                <div class="card p-3 policy-card">
                    <h5>Max Storage Time</h5>
                    <p>Up to 24 hours storage per booking. Overstay alerts will be sent to staff.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="card p-3 policy-card">
                    <h5>Special Handling</h5>
                    <p>Fragile and special items stored in dedicated lockers with extra care.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="400">
                <div class="card p-3 policy-card">
                    <h5>Transparent Pricing</h5>
                    <p>₹100 (1 hr), ₹200 (3 hrs), ₹300 (6 hrs), ₹500/day max.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white text-center p-3">
    <small>© 2025 Airport Luggage Storage System | Designed for Hackathon Showcase</small>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init();
</script>

</body>
</html>
