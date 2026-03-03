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

// Marrja e ID-se se produktit nga URL
if (!isset($_GET['id'])) {
    header("Location: items.php");
    exit();
}

$id = $_GET['id'];
$id = mysqli_real_escape_string($con, $id); // pastrimi i te dhenave per te parandaluar sulmet SQL Injection

// Marrja e te dhenave ekzistuese te produktit nga databaza
$pyetja = "SELECT * FROM products WHERE id = $id";
$rezultati = mysqli_query($con, $pyetja);
$produkti = mysqli_fetch_array($rezultati);

if (!$produkti) {
    echo "Product not found!";
    exit();
}

// Menaxhimi i perditesimit (Update)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Marrja e te dhenave te reja nga forma
    $emri = mysqli_real_escape_string($con, $_POST['name']);
    $kategoria = mysqli_real_escape_string($con, $_POST['category']);
    $cmimi = $_POST['price'];
    $vleresimi = $_POST['rating'];
    $url_imazhit = mysqli_real_escape_string($con, $_POST['image']);
    $stoku = $_POST['stock'];
    $imazhi = $url_imazhit; // Perdoret URL si vlere e parazgjedhur

    // Menaxhimi i ngarkimit te skedarit te ri (File Upload)
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        //Qojme foton ne folderin images qe te shfaqet ne faqen web ku secila foto 
        //ka emrin e vet dhe nuk ngaterrohet me te tjerat
        $direktoria_synuar = "images/";
        if (!is_dir($direktoria_synuar)) { // kontrolli nese ekziston folderi images
            mkdir($direktoria_synuar, 0777, true); // krijimi i folderit images nqs nuk ekziston
        }
        
        //Pergatisim foton e re qe do te ruhet ne folderin images duke shtuar prapashtesen time() 
        //Qe emrin e ri te skedarit eshte unik dhe mbeshtet nje format te lejuar jpg,jpeg,png,gif
        $emri_skedarit = time() . "_" . basename($_FILES["product_image"]["name"]);
        $skedari_synuar = $direktoria_synuar . $emri_skedarit;
        $lloji_skedarit_imazh = strtolower(pathinfo($skedari_synuar, PATHINFO_EXTENSION));
        $vargu_prapashtesave = array("jpg", "jpeg", "png", "gif");

        //Ketu bejme bashkimin e parashteses (time() - per te bere emrin unik) + prapashteses se re (basename) + llojin e skedarit (pathinfo) + foton vet (move_uploaded_file)
        if (in_array($lloji_skedarit_imazh, $vargu_prapashtesave)) {
            if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $skedari_synuar)) {
                $imazhi = $skedari_synuar;
            } else {
                $gabimi = "Sorry, there was an error uploading your file.";
            }
        } else {
            $gabimi = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        }
    }

    // Validimi i te dhenave para perditesimit nqs te dhenat jane te vlefshme
    if (!$gabimi) {
        if ($stoku < 0) {
            $gabimi = "Stock cannot be negative.";
        } elseif ($vleresimi < 0 || $vleresimi > 5) {
            $gabimi = "Rating must be between 0 and 5.";
        } else {
            // Perditesimi i te dhenave ne databaze
            $kerkesa_sql = "UPDATE products SET name='$emri', category='$kategoria', price='$cmimi', rating='$vleresimi', image='$imazhi', stock='$stoku' WHERE id=$id";
            
            if (mysqli_query($con, $kerkesa_sql)) {
                // Ridrejtimi ne listen e produkteve pas suksesit
                header("Location: items.php");
                exit();
            } else {
                $gabimi = "Error updating product: " . mysqli_error($con);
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
    <title>Edit Product - Nexus Market</title>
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
        <h2 style="margin-bottom: 1.5rem; text-align: center;">Edit Product</h2>
        
        <?php if ($gabimi) echo "<p style='color: red; text-align: center; margin-bottom: 1rem;'>$gabimi</p>"; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label for="emri">Product Name</label>
                <input type="text" id="emri" name="name" value="<?php echo htmlspecialchars($produkti['name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="kategoria">Category</label>
                <input type="text" id="kategoria" name="category" value="<?php echo htmlspecialchars($produkti['category']); ?>" required>
            </div>
            
            <div class="row" style="display: flex; gap: 1rem;">
                <div class="form-group" style="flex: 1;">
                    <label for="cmimi">Price ($)</label>
                    <input type="number" step="0.01" id="cmimi" name="price" value="<?php echo htmlspecialchars($produkti['price']); ?>" required>
                </div>
                
                <div class="form-group" style="flex: 1;">
                    <label for="vleresimi">Rating (0-5)</label>
                    <input type="number" step="0.1" min="0" max="5" id="vleresimi" name="rating" value="<?php echo htmlspecialchars($produkti['rating']); ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="stoku">Stock Quantity</label>
                <input type="number" min="0" id="stoku" name="stock" value="<?php echo htmlspecialchars($produkti['stock']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="url_imazhit">Image URL (Optional)</label>
                <input type="text" id="url_imazhit" name="image" value="<?php echo htmlspecialchars($produkti['image']); ?>" placeholder="https://shembull.com/imazhi.jpg">
            </div>

            <div class="form-group">
                <label for="imazh_skedar">Or Upload Image</label>
                <input type="file" id="imazh_skedar" name="product_image" accept="image/*" style="padding: 0.5rem; border: 1px dashed #cbd5e1; background: #f8fafc; cursor: pointer;">
                <p style="font-size: 0.8rem; color: #64748b; margin-top: 5px;">Current image: <?php echo htmlspecialchars($produkti['image']); ?></p>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Save Changes</button>
        </form>
    </div>

</body>
</html>

