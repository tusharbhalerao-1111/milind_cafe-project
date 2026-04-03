<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Milind Cafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #ff6347; --dark: #2c3e50; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; }
        .navbar { background: var(--dark) !important; padding: 15px 0; }
        .navbar-brand { color: var(--primary) !important; font-size: 1.8rem; font-weight: bold; }
        .nav-link { color: white !important; margin-right: 15px; }
        .nav-link:hover { color: var(--primary) !important; }
        .about-header {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=1200');
            background-size: cover;
            background-position: center;
            padding: 100px 0;
            color: white;
            text-align: center;
        }
        footer { background: var(--dark); color: white; padding: 30px 0; margin-top: 50px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-mug-hot"></i> Milind Cafe</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin/login.php">Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="about-header">
        <div class="container">
            <h1>About Milind Cafe</h1>
            <p class="lead">Serving Delicious Food Since 2020</p>
        </div>
    </div>

    <div class="container my-5">
        <div class="row">
            <div class="col-md-6">
                <h2>Our Story</h2>
                <p>Milind Cafe was founded with a simple mission: to serve delicious, high-quality food at affordable prices. We believe that great food brings people together.</p>
                <p>Our chefs use only the freshest ingredients to create authentic Indian dishes that satisfy your taste buds.</p>
            </div>
            <div class="col-md-6">
                <h2>Our Values</h2>
                <ul>
                    <li><i class="fas fa-check-circle text-success"></i> Fresh Ingredients</li>
                    <li><i class="fas fa-check-circle text-success"></i> Quality Service</li>
                    <li><i class="fas fa-check-circle text-success"></i> Affordable Prices</li>
                    <li><i class="fas fa-check-circle text-success"></i> Fast Delivery</li>
                </ul>
            </div>
        </div>
    </div>

    <footer class="text-center">
        <div class="container">
            <h4><i class="fas fa-mug-hot"></i> Milind Cafe</h4>
            <p>milindcafe Nagsenvana, Chhawni, Aurangabad 431002, Maharashtra</p>
            <p>&copy; 2026 Milind Cafe. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>