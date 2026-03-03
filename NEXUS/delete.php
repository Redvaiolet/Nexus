<?php
// fillimi i sesionit per te mbajtur te dhenat e perdoruesit
session_start();
// perfshirja e skedarit per lidhjen me databazen
include 'db.php';

// kontrolli nese perdoruesi eshte loguar dhe nese eshte admin
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// kontrolli nese ID-ja e produktit eshte dhene ne URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // pastrimi i te dhenave per te parandaluar sulmet SQL Injection
    $id = mysqli_real_escape_string($con, $id);

    // kerkesa per fshirjen e produktit nga databaza
    $kerkesa_sql = "DELETE FROM products WHERE id = $id";

    if (mysqli_query($con, $kerkesa_sql)) {
        // ridrejtimi ne listen e produkteve pas fshirjes me sukses
        header("Location: items.php");
        exit();
    } else {
        echo "Gabim gjate fshirjes se rekordit: " . mysqli_error($con);
    }
} else {
    // ridrejtimi nese nuk ka ID
    header("Location: items.php");
}
?>
