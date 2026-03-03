<?php
// Fillimi i sesionit per te mbajtur te dhenat e perdoruesit
session_start();
// Perfshirja e skedarit per lidhjen me databazen
include 'db.php';

// Kontrolli nese perdoruesi eshte i loguar dhe nese eshte admin
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Inicializimi i variablave
$gabimi = '';
$emri_perdoruesit = $_SESSION['username'];

// Kontrolli nese forma eshte derguar me metoden POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Marrja e te dhenave nga forma
    $emri = mysqli_real_escape_string($con, $_POST['name']);
    $kategoria = mysqli_real_escape_string($con, $_POST['category']);
    $cmimi = $_POST['price'];
    $vleresimi = $_POST['rating'];
    $url_imazhit = mysqli_real_escape_string($con, $_POST['image']);
    $stoku = $_POST['stock'];
    $imazhi = $url_imazhit; // Perdoret URL si vlere e parazgjedhur

    // Menaxhimi i ngarkimit te skedarit (File Upload)
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $direktoria_synuar = "images/";
        // Krijimi i direktorise nese nuk ekziston
        if (!is_dir($direktoria_synuar)) {
            mkdir($direktoria_synuar, 0777, true);
        }
        
        // Gjenerimi i nje emri unik per skedarin
        $emri_skedarit = time() . "_" . basename($_FILES["product_image"]["name"]);
        $skedari_synuar = $direktoria_synuar . $emri_skedarit;
        $lloji_skedarit_imazh = strtolower(pathinfo($skedari_synuar, PATHINFO_EXTENSION));
        $vargu_prapashtesave = array("jpg", "jpeg", "png", "gif");

        // Kontrolli i llojit te skedarit
        if (in_array($lloji_skedarit_imazh, $vargu_prapashtesave)) {
            // Levizja e skedarit ne direktorine e caktuar
            if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $skedari_synuar)) {
                $imazhi = $skedari_synuar;
            } else {
                $gabimi = "Sorry, there was an error uploading your file.";
            }
        } else {
            $gabimi = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        }
    }

    // Validimi i te dhenave para ruajtjes ne databaze
    if (!$gabimi) {
        if ($stoku < 0) {
            $gabimi = "Stock cannot be negative.";
        } elseif ($vleresimi < 0 || $vleresimi > 5) {
            $gabimi = "Rating must be between 0 and 5.";
        } else {
            // Ruajtja e produktit te ri ne databaze
            $kerkesa_sql = "INSERT INTO products (name, category, price, rating, image, stock) VALUES ('$emri', '$kategoria', '$cmimi', '$vleresimi', '$imazhi', '$stoku')";
            
            if (mysqli_query($con, $kerkesa_sql)) {
                // Ridrejtimi ne listen e produkteve pas suksesit
                header("Location: items.php");
                exit();
            } else {
                $gabimi = "Error adding product: " . mysqli_error($con);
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
    <title>Add Product - Nexus Market</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

    <!-- Header -->
    <header>
        <div class="logo">NEXUS <span>ADMIN</span></div>
        <div class="nav-icons">
            <span>Welcome, <?php echo htmlspecialchars($emri_perdoruesit); ?></span>
            <a href="items.php" class="btn btn-primary" style="text-decoration: none;">Back to Dashboard</a>
        </div>
    </header>

    <div class="form-container">
        <h2 style="margin-bottom: 1.5rem; text-align: center;">Add New Product</h2>
        
        <?php if ($gabimi) echo "<p style='color: red; text-align: center; margin-bottom: 1rem;'>$gabimi</p>"; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label for="emri">Product Name</label>
                <input type="text" id="emri" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="kategoria">Category</label>
                <input type="text" id="kategoria" name="category" required>
            </div>
            
            <div class="row" style="display: flex; gap: 1rem;">
                <div class="form-group" style="flex: 1;">
                    <label for="cmimi">Price ($)</label>
                    <input type="number" step="0.01" id="cmimi" name="price" required>
                </div>
                
                <div class="form-group" style="flex: 1;">
                    <label for="vleresimi">Rating (0-5)</label>
                    <input type="number" step="0.1" min="0" max="5" id="vleresimi" name="rating" required>
                </div>
            </div>

            <div class="form-group">
                <label for="stoku">Stock Quantity</label>
                <input type="number" min="0" id="stoku" name="stock" required>
            </div>
            
            <div class="form-group">
                <label for="url_imazhit">Image URL (Optional)</label>
                <input type="text" id="url_imazhit" name="image" placeholder="https://shembull.com/imazhi.jpg">
            </div>

            <div class="form-group">
                <label for="imazh_skedar">Or Upload Image</label>
                <input type="file" id="imazh_skedar" name="product_image" accept="image/*" style="padding: 0.5rem; border: 1px dashed #cbd5e1; background: #f8fafc; cursor: pointer;">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Add Product</button>
        </form>
    </div>

</body>
</html>

