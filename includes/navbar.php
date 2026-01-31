<?php

?>

<style>
    .navbar {
        background: #007bff;
        padding: 10px;
        text-align: center;
    }
    .navbar a {
        color: white;
        text-decoration: none;
        margin: 0 15px;
        font-weight: bold;
    }
    .navbar a:hover {
        text-decoration: underline;
    }
</style>

<div class="navbar">
    <?php if ($_SESSION['role'] == "Owner") { ?>
        <a href="../owner/owner_dashboard.php">🏠 Owner Dashboard</a>
    <?php } elseif ($_SESSION['role'] == "Admin") { ?>
        <a href="../admin/admin_dashboard.php">🏠 Admin Dashboard</a>
    <?php } else { ?>
        <a href="../user/user_dashboard.php">🏠 User Dashboard</a>
    <?php } ?>

    
    <a href="../../authentication/logout.php">🚪 Logout</a>
</div>
