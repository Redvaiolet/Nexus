<?php
// Fillimi i sesionit per te mbajtur te dhenat e perdoruesit
session_start();
// Perfshirja e skedarit per lidhjen me databazen
include 'db.php';

// Inicializimi i variablave per mesazhet e gabimit dhe suksesit
$suksesi = '';
$gabimi = '';

// Kontrolli nese forma eshte derguar me metoden POST dhe butoni 'send_msg' eshte shtypur
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_msg'])) {
    // Kontrolli nese perdoruesi eshte loguar
    if (!isset($_SESSION['username'])) {
        $gabimi = "Please register or log in to your account to send a message.";
    } else {
        $emri_perdoruesit = $_SESSION['username'];
        $teksti_mesazhit = mysqli_real_escape_string($con, $_POST['message']);
        
        // Marrja e ID-se se perdoruesit nga databaza
        $rezultati_perdoruesit = mysqli_query($con, "SELECT id FROM users WHERE username = '$emri_perdoruesit'");
        $te_dhenat_perdoruesit = mysqli_fetch_assoc($rezultati_perdoruesit);
        $id_perdoruesit = $te_dhenat_perdoruesit['id'];

        // Ruajtja e mesazhit ne tabelen 'messages'
        $kerkesa_sql = "INSERT INTO messages (user_id, message_text) VALUES ('$id_perdoruesit', '$teksti_mesazhit')";
        if (mysqli_query($con, $kerkesa_sql)) {
            $suksesi = "Message sent successfully!";
            
            // Ridrejtimi automatik pas 2 sekondash
            echo "<script>
                setTimeout(function() {
                    window.location.href = 'contact_us.php';
                }, 2000);
            </script>";
        } else {
            $gabimi = "Error sending message.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Nexus Market</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

    <!-- Header -->
    <header>
        <div class="logo"><a href="home.php" style="text-decoration:none; color:inherit;">NEXUS <span>MARKET</span></a></div>
        <nav style="display: flex; gap: 1rem;">
            <a href="home.php" style="text-decoration: none; color: var(--text-dark); font-weight: 500;">Home</a>
            <a href="about_us.php" style="text-decoration: none; color: var(--text-dark); font-weight: 500;">About Us</a>
            <a href="contact_us.php" style="text-decoration: none; color: var(--primary); font-weight: 600;">Contact Us</a>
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

    <div class="container" style="max-width: 800px; margin-top: 3rem;">
        <h1 style="text-align: center; margin-bottom: 0.5rem;">Get in Touch</h1>
        <p style="text-align: center; color: var(--text-gray); margin-bottom: 2rem;">We'd love to hear from you. Fill out the form below.</p>

        <?php if ($gabimi) echo "<p style='color: red; text-align: center; margin-bottom: 1rem;'>$gabimi</p>"; ?>
        <?php if ($suksesi) echo "<p style='color: green; text-align: center; margin-bottom: 1rem;'>$suksesi</p>"; ?>

        <div class="checkout-card">
            <form action="contact_us.php" method="POST">
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label for="message">Your Message</label>
                    <textarea name="message" id="message" rows="6" style="width: 100%; padding: 1rem; border: 1px solid #cbd5e1; border-radius: 8px; font-family: inherit; font-size: 1rem; outline: none; transition: border-color 0.2s;" placeholder="How can we help you?" required></textarea>
                </div>

                <button type="submit" name="send_msg" class="btn btn-primary" style="width: 100%; padding: 1.2rem; font-size: 1.1rem; font-weight: 600;">Send Message</button>
            </form>
        </div>
        
        <?php if(!isset($_SESSION['username'])): ?>
            <p style="text-align: center; margin-top: 1.5rem; color: var(--text-gray); font-size: 0.9rem;">
                Need an account? <a href="signin.php" style="color: var(--primary); font-weight: 600;">Sign up here</a>
            </p>
        <?php endif; ?>
    </div>

    <footer style="background: var(--secondary); color: white; text-align: center; padding: 2rem; margin-top: 9rem;">
        &copy; <?php echo date("Y"); ?> Nexus Market. All rights reserved.
    </footer>

</body>
</html>
