<?php
// Fillimi i sesionit per te mbajtur te dhenat e perdoruesit
session_start();
// Perfshirja e skedarit per lidhjen me databazen
include 'db.php';

// Inicializimi i variablave per mesazhet e gabimit
$gabimi = '';

// Kontrolli nese forma eshte derguar me metoden POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Marrja e te dhenave nga forma e hyrjes
    $emri_perdoruesit = $_POST['username'];
    $fjalekalimi = $_POST['password'];

    // Pastrimi i te dhenave per te parandaluar sulmet SQL Injection
    // $con eshte variabla e lidhjes qe vjen nga db.php
    $emri_perdoruesit = mysqli_real_escape_string($con, $emri_perdoruesit);
    $fjalekalimi = mysqli_real_escape_string($con, $fjalekalimi);

    // Kerkimi i perdoruesit ne databaze me emrin dhe fjalekalimin e dhene
    $kerkesa_sql = "SELECT * FROM users WHERE username = '$emri_perdoruesit' AND password = '$fjalekalimi'";
    $rezultati = mysqli_query($con, $kerkesa_sql);
    $rreshti = mysqli_fetch_array($rezultati, MYSQLI_ASSOC);

    if ($rreshti) {
        // Kontrolli nese llogaria eshte e bllokuar
        if ($rreshti['status'] == 'blocked') {
            header("Location: bllokim.php");
            exit();
        }

        // Ruajtja e te dhenave ne sesion nese llogaria eshte e rregullt
        $_SESSION['username'] = $emri_perdoruesit;
        $_SESSION['role'] = $rreshti['role'];

        // Ridrejtimi ne faqen e duhur sipas rolit (admin ose vizitor)
        if ($rreshti['role'] == 'admin') {
            header("Location: items.php");
        } else {
            header("Location: home.php");
        }
        exit();
    } else {
        // Mesazhi i gabimit nese te dhenat nuk perputhen
        $gabimi = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Nexus Market</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/login.css">
</head>
<body>

<div class="form-container">
    <div class="logo logo-center">NEXUS <span>MARKET</span></div>
    
    <h2 style="text-align: center; margin-bottom: 1.5rem;">Login</h2>

    <?php if ($gabimi) echo "<p style='color: red; text-align: center; margin-bottom: 1rem;'>$gabimi</p>"; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="emri_perdoruesit">Username</label>
            <input type="text" id="emri_perdoruesit" name="username" required>
        </div>
        <div class="form-group">
            <label for="fjalekalimi">Password</label>
            <input type="password" id="fjalekalimi" name="password" required>
        </div>
        
        <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
        
        <div style="text-align: center; margin-top: 1rem;">
            <p>Don't have an account? <a href="signin.php" style="color: var(--primary); text-decoration: none; font-weight: 600;">Sign Up</a></p>
        </div>
    </form>
</div>

</body>
</html>

