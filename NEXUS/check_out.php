<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Nexus Market</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    
    <!-- Header -->
    <header>
        <div class="logo"><a href="home.php" style="text-decoration: none; color: inherit;">NEXUS <span>MARKET</span></a></div>
        
        <nav style="display: flex; gap: 1rem;">
            <a href="home.php" style="text-decoration: none; color: var(--text-dark); font-weight: 500;">Home</a>
            <a href="about_us.php" style="text-decoration: none; color: var(--text-dark); font-weight: 500;">About Us</a>
            <a href="contact_us.php" style="text-decoration: none; color: var(--text-dark); font-weight: 500;">Contact Us</a>
        </nav>

        <div class="search-bar">
            <input type="text" id="search-input" placeholder="Search products..." disabled>
        </div>

        <div class="nav-icons">
            <?php if(isset($_SESSION['username'])): ?>
                <span>Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="login.php" class="btn btn-outline" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; text-decoration: none;">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; text-decoration: none;">Login</a>
            <?php endif; ?>

            <div class="cart-icon-wrap" style="opacity: 0.5; cursor: not-allowed;">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <div class="cart-badge" style="display:none;">0</div>
            </div>
        </div>
    </header>

    <div id="checkout-view" class="container">
        <h2 style="margin: 2rem 0; font-size: 2rem; display:flex; align-items:center; gap:10px;">
            Secure Checkout
        </h2>
        <form id="checkout-form" onsubmit="kryejPorosine(event)">
            <div class="checkout-container">
                <!-- Majtas: Forma -->
                <div class="checkout-card">
                    <h3 style="margin-bottom: 1.5rem;">Shipping Information</h3>
                    <div class="form-row">
                        <div class="form-group"><label>First Name</label><input type="text" placeholder="John" required></div>
                        <div class="form-group"><label>Last Name</label><input type="text" placeholder="Doe" required></div>
                    </div>
                    <div class="form-group"><label>Email Address</label><input type="email" placeholder="john@example.com" required>
                    </div>
                    <div class="form-group"><label>Address</label><input type="text" placeholder="123 Tech Street" required></div>
                    <div class="form-row">
                        <div class="form-group"><label>City</label><input type="text" placeholder="New York" required></div>
                        <div class="form-group"><label>Zip Code</label><input type="text" placeholder="10001" required></div>
                    </div>

                    <h3 style="margin-top: 2rem; margin-bottom: 1.5rem;">Payment Details</h3>
                    <div class="form-group"><label>Card Number</label><input type="text" placeholder="0000 0000 0000 0000" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label>Expiry</label><input type="text" placeholder="MM/YY" required></div>
                        <div class="form-group"><label>CVC</label><input type="text" placeholder="123" required></div>
                    </div>

                    <div style="text-align: center; margin-top: 2rem;">
                        <a href="home.php" class="btn btn-primary" style="text-decoration: none; padding: 0.8rem 2.5rem; display: inline-block; font-weight: 600;">Back</a>
                    </div>
                </div>

                <!-- Djathtas: Permbledhja e Porosise -->
                <div class="checkout-card" style="height: fit-content;">
                    <h3 style="margin-bottom: 1.5rem;">Order Summary</h3>
                    <div id="checkout-items-list">
                        <!-- Artikujt shtohen ketu via JS -->
                    </div>
                    <hr style="margin: 1rem 0; border-color: #e2e8f0;">
                    <div class="summary-row"><span>Subtotal</span><span id="checkout-subtotal">$0.00</span></div>
                    <div class="summary-row"><span>Tax (8%)</span><span id="checkout-tax">$0.00</span></div>
                    <div class="total-row"><span>Total</span><span id="checkout-total">$0.00</span></div>
                    <button type="submit" class="btn btn-primary checkout-btn" id="pay-btn">
                        Pay & Place Order
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Mesazhi i Suksesit (i fshehur ne fillim) -->
    <div id="success-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center; z-index:1000;">
        <div style="background:white; padding:2rem; border-radius:12px; text-align:center; max-width:400px;">
            <h2 style="color:green; margin-bottom:1rem;">Order Placed!</h2>
            <p>Thank you for your purchase.</p>
            <button class="btn btn-primary" style="margin-top:1.5rem;" onclick="window.location.href='home.php'">Back to Home</button>
        </div>
    </div>

    <script src="JS/checkout.js?v=<?php echo time(); ?>"></script>
    
</body>
</html>
