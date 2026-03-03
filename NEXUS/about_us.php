<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Nexus Market</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

    <!-- Header -->
    <header>
        <div class="logo"><a href="home.php" style="text-decoration:none; color:inherit;">NEXUS <span>MARKET</span></a></div>
        <nav style="display: flex; gap: 1rem;">
            <a href="home.php" style="text-decoration: none; color: var(--text-dark); font-weight: 500;">Home</a>
            <a href="about_us.php" style="text-decoration: none; color: var(--primary); font-weight: 600;">About Us</a>
            <a href="contact_us.php" style="text-decoration: none; color: var(--text-dark); font-weight: 500;">Contact Us</a>
        </nav>
        <div class="nav-icons">
            <?php if(isset($_SESSION['username'])): ?>
                <span>Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="login.php" class="btn btn-outline" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; text-decoration: none;">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; text-decoration: none;">Login</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="about-hero">
        <h1>About Nexus Market</h1>
        <p>Your premium destination for top-tier electronics.</p>
    </div>

    <div class="content">
        <h2>Our Mission</h2>
        <p>At Nexus Market, we believe that technology should enhance your life, not complicate it. That's why we curate only the best electronics from top brands around the globe. Whether you're a gamer, a photographer, or just someone who appreciates quality tech, we have something for you.</p>

        <h2>Why Choose Us?</h2>
        <ul>
            <li><strong>Quality Assurance:</strong> Every product is verified for authenticity and performance.</li>
            <li><strong>Fast Shipping:</strong> We partner with leading logistics providers to get your gear to you fast.</li>
            <li><strong>Customer Support:</strong> Our dedicated team is here to help you with any questions or issues.</li>
        </ul>

        <h2 style="margin-top: 2rem;">Our Story</h2>
        <p>Founded in 2023, Nexus Market started as a small project by tech enthusiasts. Today, we serve thousands of customers worldwide, maintaining our commitment to quality and customer satisfaction.</p>
    </div>

    <footer style="background: var(--secondary); color: white; text-align: center; padding: 2rem;">
        &copy; <?php echo date("Y"); ?> Nexus Market. All rights reserved.
    </footer>

</body>
</html>
