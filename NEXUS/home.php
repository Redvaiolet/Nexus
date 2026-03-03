<?php
// Fillimi i sesionit per te mbajtur te dhenat e perdoruesit
session_start();
// Perfshirja e skedarit per lidhjen me databazen
include 'db.php';

// Marrja e produkteve nga databaza
$kerkesa_sql = "SELECT * FROM products ORDER BY id DESC";
$rezultati = mysqli_query($con, $kerkesa_sql);
$produktet = [];
if (mysqli_num_rows($rezultati) > 0) {
    while($rreshti = mysqli_fetch_assoc($rezultati)) {
        $produktet[] = $rreshti;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Market | Premium Electronics</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

    <!-- header -->
    <header>
        <div class="logo"><a href="home.php" style="text-decoration: none; color: inherit;">NEXUS <span>MARKET</span></a></div>
        
        <nav style="display: flex; gap: 1rem;">
            <a href="home.php" style="text-decoration: none; color: var(--text-dark); font-weight: 500;">Home</a>
            <a href="about_us.php" style="text-decoration: none; color: var(--text-dark); font-weight: 500;">About Us</a>
            <a href="contact_us.php" style="text-decoration: none; color: var(--text-dark); font-weight: 500;">Contact Us</a>
        </nav>

        <div class="search-bar">
            <input type="text" id="search-input" placeholder="Search products..." onkeyup="aplikacioni.filtroProduktet()">
        </div>

        <div class="nav-icons">
            <?php if(isset($_SESSION['username'])): ?>
                <span>Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="login.php" class="btn btn-outline" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; text-decoration: none;">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; text-decoration: none;">Login</a>
            <?php endif; ?>

            <div class="cart-icon-wrap" onclick="aplikacioni.shfaqFshihShporten()">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <div class="cart-badge" id="cart-count">0</div>
            </div>
        </div>
    </header>

    <!-- shop view -->
    <div id="shop-view">
        <div class="hero">
            <h1>Upgrade Your Lifestyle</h1>
            <p>Premium electronics, shipping worldwide.</p>
        </div>

        <div class="container">
            <div class="shop-layout">

                <!-- sidebar per kategorite -->
                <aside class="category-sidebar">
                    <div class="cat-title">Categories</div>
                    <ul class="cat-list" id="category-list">
                        <!-- kategoria e produkteve injektohet nga JS -->
                    </ul>
                </aside>

                <!-- produktet ne formen grid -->
                <main>
                    <div class="product-grid" id="product-grid">
                        <!-- produktet injektohen nga JS -->
                    </div>
                </main>

            </div>
        </div>
    </div>

    <!-- cart sidebar -->
    <div class="cart-overlay" onclick="aplikacioni.shfaqFshihShporten()"></div>
    <div class="cart-sidebar">
        <div class="cart-header">
            <h3>Your Cart</h3>
            <button class="btn-outline" style="padding:4px 8px; border-radius:4px;" onclick="aplikacioni.shfaqFshihShporten()">✕ Close</button>
        </div>
        <div class="cart-items" id="cart-items">
            <!-- produketet e shportes injektohen nga JS  (dmth te lexuara nga JS ku vete JS i lexon nga PHP (DB) ) -->
        </div>
        <div class="cart-footer">
            <div class="summary-row"><span>Subtotal</span><span id="cart-subtotal">$0.00</span></div>
            <a href="check_out.php" class="btn btn-primary" style="display: flex; justify-content: center; text-decoration: none; width: 100%;">
                Proceed to Checkout →
            </a>
        </div>
    </div>

    <!-- toast -->
    <div class="toast" id="toast">
        <span style="font-size:1.2rem;">✓</span> <span id="toast-msg">Item added to cart!</span>
    </div>

    <footer style="background: var(--secondary); color: white; text-align: center; padding: 2rem;">
        &copy; <?php echo date("Y"); ?> Nexus Market. All rights reserved.
    </footer>

    <script>
        // perdorimi i PHP per te kaluar te dhenat te JS nga PHP (DB)
        const teDhenatProdukteve = <?php echo json_encode($produktet); ?>;
    </script>
    <script src="JS/home.js?v=<?php echo time(); ?>"></script>
</body>
</html>
