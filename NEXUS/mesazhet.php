<?php
// Fillimi i sesionit per te mbajtur te dhenat e perdoruesit
session_start();
// Perfshirja e skedarit per lidhjen me databazen
include 'db.php';

// Kontrolli nese perdoruesi eshte admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Inicializimi i variablave
$suksesi = '';
$gabimi = '';
$emri_perdoruesit = $_SESSION['username'];

// Menaxhimi i veprimit te fshirjes
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $kerkesa_sql = "DELETE FROM messages WHERE id = '$id'";
    if (mysqli_query($con, $kerkesa_sql)) {
        $suksesi = "Message deleted successfully.";
    } else {
        $gabimi = "Error deleting message.";
    }
}

// Marrja e mesazheve bashke me emrin e vizitorit
$kerkesa_sql = "SELECT m.id, m.message_text, u.username 
        FROM messages m 
        JOIN users u ON m.user_id = u.id 
        ORDER BY m.id DESC";
$rezultati = mysqli_query($con, $kerkesa_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Nexus Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/mesazhet.css">
</head>
<body>

    <header style="margin-top: 0 !important;">
        <div class="logo">NEXUS <span>ADMIN</span></div>
        <div class="nav-icons" style="gap: 2rem;">
            <span>Welcome, <?php echo htmlspecialchars($emri_perdoruesit); ?></span>
            <a href="login.php" class="btn btn-outline" style="padding: 0.5rem 1.2rem;">Logout</a>
        </div>
    </header>

    <div class="container admin-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Visitor Messages</h1>
            <div style="display: flex; gap: 10px;">
                <a href="vizitoret.php" class="btn btn-outline">Back to Users</a>
                <a href="items.php" class="btn btn-outline">Back to Products</a>
            </div>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Visitor Name</th>
                        <th>Message</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($rezultati) > 0): ?>
                        <?php while($mesazhi = mysqli_fetch_assoc($rezultati)): ?>
                        <tr>
                            <td><?php echo $mesazhi['id']; ?></td>
                            <td style="font-weight: 500; color: var(--secondary);"><?php echo htmlspecialchars($mesazhi['username']); ?></td>
                            <td style="text-align: left; max-width: 500px;"><?php echo htmlspecialchars($mesazhi['message_text']); ?></td>
                            <td>
                                <a href="mesazhet.php?action=delete&id=<?php echo $mesazhi['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this message?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align:center;">No messages found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>

