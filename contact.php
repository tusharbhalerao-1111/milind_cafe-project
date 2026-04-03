<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Milind Cafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #ff6347; --dark: #2c3e50; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; }
        .navbar { background: var(--dark) !important; padding: 15px 0; }
        .navbar-brand { color: var(--primary) !important; font-size: 1.8rem; font-weight: bold; }
        .nav-link { color: white !important; margin-right: 15px; }
        .nav-link:hover { color: var(--primary) !important; }
        .contact-header {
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

    <div class="contact-header">
        <div class="container">
            <h1>Contact Us</h1>
            <p class="lead">Get in touch with us</p>
        </div>
    </div>

    <div class="container my-5">
        <div class="row">
            <div class="col-md-6">
                <h2>Contact Information</h2>
                <div class="card p-4">
                    <p><i class="fas fa-map-marker-alt text-primary"></i> <strong>Address:</strong> milindcafe Nagsenvana, Chhawni, Aurangabad 431002, Maharashtra</p>
                    <p><i class="fas fa-phone text-primary"></i> <strong>Phone:</strong> +91 9373491929</p>
                    <p><i class="fas fa-envelope text-primary"></i> <strong>Email:</strong> info@milindcafe.com</p>
                    <p><i class="fas fa-clock text-primary"></i> <strong>Hours:</strong> 9:00 AM - 10:00 PM</p>
                </div>
            </div>
            <div class="col-md-6">
                <h2>Send Message</h2>
                <form>
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Your Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" placeholder="Your Email" required>
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control" rows="5" placeholder="Your Message" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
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