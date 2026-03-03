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
$gabimi = '';
$suksesi = '';
$emri_perdoruesit = $_SESSION['username'];

// Menaxhimi i veprimeve (Fshij, Blloko, Aktivizo)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $veprimi = $_GET['action']; //marrim vetem perdoruesit me rolin vizitor (mbrojme adminin nga fshirja)

    if ($veprimi === 'delete') {
        // Fshirja e mesazheve te perdoruesit ne fillim (per shkak te lidhjes)
        mysqli_query($con, "DELETE FROM messages WHERE user_id = '$id'");
        $kerkesa_sql = "DELETE FROM users WHERE id = '$id'";
        if (mysqli_query($con, $kerkesa_sql)) {
            $suksesi = "User deleted successfully.";
        } else {
            $gabimi = "Error deleting user: " . mysqli_error($con);
        }
    } elseif ($veprimi === 'block') {
        // Bllokimi i llogarise
        $kerkesa_sql = "UPDATE users SET status = 'blocked' WHERE id = '$id'";
        if (mysqli_query($con, $kerkesa_sql)) {
            $suksesi = "User blocked successfully.";
        } else {
            $gabimi = "Error blocking user.";
        }
    } elseif ($veprimi === 'activate') {
        // Aktivizimi i llogarise
        $kerkesa_sql = "UPDATE users SET status = 'active' WHERE id = '$id'";
        if (mysqli_query($con, $kerkesa_sql)) {
            $suksesi = "User activated successfully.";
        } else {
            $gabimi = "Error activating user.";
        }
    }
}

// Marrja e perdoruesve (vetem vizitoret) te renditur sipas ID-se
$kerkesa_sql = "SELECT id, username, password, role, status FROM users WHERE role = 'visitor' ORDER BY id ASC";
$rezultati = mysqli_query($con, $kerkesa_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Nexus Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/vizitoret.css">
</head>
<body>

    <header>
        <div class="logo">NEXUS <span>ADMIN</span></div>
        <div class="nav-icons" style="gap: 2rem;">
            <span>Welcome, <?php echo htmlspecialchars($emri_perdoruesit); ?></span>
            <a href="login.php" class="btn btn-outline" style="padding: 0.5rem 1.2rem;">Logout</a>
        </div>
    </header>

    <div class="container admin-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>User Management</h1>
            <div style="display: flex; gap: 10px;">
                <a href="items.php" class="btn btn-outline">Back to Products</a>
                 <a href="mesazhet.php" class="btn btn-primary">Messages</a>
            </div>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($rezultati) > 0): ?>
                        <?php while($perdoruesi = mysqli_fetch_assoc($rezultati)): ?>
                        <tr>
                            <td><?php echo $perdoruesi['id']; ?></td>
                            <td><?php echo htmlspecialchars($perdoruesi['username']); ?></td>
                            <td><?php echo htmlspecialchars($perdoruesi['password']); ?></td>
                            <td><?php echo ucfirst($perdoruesi['role']); ?></td>
                            <td>
                                <?php if($perdoruesi['status'] == 'active'): ?>
                                    <span style="color: #22c55e; font-weight: 600;">Active</span>
                                <?php else: ?>
                                    <span style="color: #ef4444; font-weight: 600;">Blocked</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($perdoruesi['status'] == 'active'): ?>
                                    <a href="vizitoret.php?action=block&id=<?php echo $perdoruesi['id']; ?>" class="btn-sm btn-block">Block</a>
                                <?php else: ?>
                                    <a href="vizitoret.php?action=activate&id=<?php echo $perdoruesi['id']; ?>" class="btn-sm btn-activate">Activate</a>
                                <?php endif; ?>
                                <a href="vizitoret.php?action=delete&id=<?php echo $perdoruesi['id']; ?>" class="btn-sm btn-delete" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align:center;">No visitors found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>

