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

// Marrja e emrit te perdoruesit nga sesioni
$emri_perdoruesit = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Nexus Market</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/style.css">
    <style>
        th, td { text-align: center !important; }
    </style>
</head>
<body>

    <!-- Header -->
    <header>
        <div class="logo">NEXUS <span>ADMIN</span></div>
        <div class="nav-icons">
            <span>Welcome, <?php echo htmlspecialchars($emri_perdoruesit); ?></span>
            <a href="login.php" class="btn btn-outline" style="text-decoration: none;">Logout</a>
        </div>
    </header>

    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin: 2rem 0;">
            <h1 style="font-size: 2rem;">Product Management</h1>
            <div style="display: flex; gap: 10px;">
                <a href="vizitoret.php" class="btn btn-outline" style="text-decoration: none;">Users</a>
                <a href="add.php"><button class="btn btn-primary">Add New Product</button></a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Rating</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Marrja e te gjithe produkteve nga databaza
                $pyetja = "SELECT * FROM products ORDER BY id ASC";
                $rezultati = mysqli_query($con, $pyetja);

                if (mysqli_num_rows($rezultati) > 0) {
                    while ($rreshti = mysqli_fetch_array($rezultati)) {
                        echo "<tr>";
                        echo "<td>" . $rreshti['id'] . "</td>";
                        echo "<td><img src='" . $rreshti['image'] . "' alt='prod' style='width: 50px; height: 50px; object-fit: cover; border-radius: 4px;'></td>";
                        echo "<td>" . $rreshti['name'] . "</td>";
                        echo "<td>" . $rreshti['category'] . "</td>";
                        echo "<td>$" . $rreshti['price'] . "</td>";
                        echo "<td>" . $rreshti['rating'] . "</td>";
                        echo "<td>" . $rreshti['stock'] . "</td>";
                        echo "<td>
                                <a href='edit.php?id=" . $rreshti['id'] . "' class='btn btn-outline' style='padding: 0.4rem 0.8rem; font-size: 0.8rem; margin-right: 0.5rem;'>Edit</a>
                                <a href='delete.php?id=" . $rreshti['id'] . "' class='btn btn-danger' style='padding: 0.4rem 0.8rem; font-size: 0.8rem;' onclick=\"return confirm('Are you sure you want to delete this product?')\">Delete</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8' style='text-align:center;'>No products found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>
             
