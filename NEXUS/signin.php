<?php
// Fillimi i sesionit per te mbajtur te dhenat e perdoruesit
session_start();
// Perfshirja e skedarit per lidhjen me databazen
include 'db.php';

// Inicializimi i variablave per mesazhet e gabimit dhe suksesit
$gabimi = '';
$suksesi = '';

// Kontrolli nese forma eshte derguar me metoden POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Marrja e te dhenave nga forma e regjistrimit
    $emri_perdoruesit = $_POST['username'];
    $fjalekalimi = $_POST['password'];
    $konfirmo_fjalekalimin = $_POST['confirm_password'];

    // Kontrolli nese fjalekalimet perputhen me njeri-tjetrin
    if ($fjalekalimi !== $konfirmo_fjalekalimin) {
        $gabimi = "Passwords do not match!";
    } else {
        // Pastrimi i te dhenave per te parandaluar sulmet SQL Injection
        // $con eshte variabla e lidhjes qe vjen nga db.php
        $emri_perdoruesit = mysqli_real_escape_string($con, $emri_perdoruesit);
        $fjalekalimi = mysqli_real_escape_string($con, $fjalekalimi);

        // Kontrolli nese ky emer perdoruesi ekziston ne databaze
        $pyetje_kontrolli = "SELECT * FROM users WHERE username='$emri_perdoruesit'";
        $rezultati_kontrollit = mysqli_query($con, $pyetje_kontrolli);

        if (mysqli_num_rows($rezultati_kontrollit) > 0) {
            $gabimi = "Username already taken!";
        } else {
            // Shtimi i perdoruesit te ri ne tabelen 'users'
            // Emrat e kolonave (username, password, role) mbeten njesoj si ne DB
            $kerkesa_sql = "INSERT INTO users (username, password, role) VALUES ('$emri_perdoruesit', '$fjalekalimi', 'visitor')";
            
            if (mysqli_query($con, $kerkesa_sql)) {
                // Ruajtja e te dhenave ne sesion pas regjistrimit me sukses
                $_SESSION['username'] = $emri_perdoruesit;
                $_SESSION['role'] = 'visitor';
                $suksesi = "Registration successful!";
                
                // Ridrejtimi automatik ne faqen kryesore pas 2 sekondash
                echo "<script>
                    setTimeout(function() {
                        window.location.href = 'home.php';
                    }, 2000);
                </script>";
            } else {
                $gabimi = "Error during registration: " . mysqli_error($con);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Nexus Market</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/signin.css">
</head>
<body>

<div class="form-container">
    <div class="logo logo-center">NEXUS <span>MARKET</span></div>
    
    <h2 style="text-align: center; margin-bottom: 1.5rem;">Sign Up</h2>

    <?php if ($gabimi) echo "<p style='color: red; text-align: center; margin-bottom: 1rem;'>$gabimi</p>"; ?>
    <?php if ($suksesi) echo "<p style='color: green; text-align: center; margin-bottom: 1rem;'>$suksesi</p>"; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="emri_perdoruesit">Username</label>
            <input type="text" id="emri_perdoruesit" name="username" required>
        </div>
        <div class="form-group">
            <label for="fjalekalimi">Password</label>
            <input type="password" id="fjalekalimi" name="password" required>
        </div>
        <div class="form-group">
            <label for="konfirmo_fjalekalimin">Confirm Password</label>
            <input type="password" id="konfirmo_fjalekalimin" name="confirm_password" required>
        </div>
        
        <button type="submit" class="btn btn-primary" style="width: 100%;">Create Account</button>
        
        <div style="text-align: center; margin-top: 1rem;">
            <a href="login.php" class="btn btn-outline" style="width: 100%; display: inline-block;">Back to Login</a>
        </div>
    </form>
</div>

</body>
</html>
