<?php
session_start();
include("../../db/connect.php");


if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "Owner") {
    header("Location: ../../authentication/login.php");
    exit();
}


$total_books = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Book"))['total'];
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Users"))['total'];
$total_admins = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Users WHERE role='Admin'"))['total'];
$pending_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Book_Request WHERE status='pending'"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Owner Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            margin: 0;
            padding: 0;
        }
        .navbar {
            background: #007bff;
            padding: 15px;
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
        h2 {
            text-align: center;
            margin: 20px;
        }
        .cards {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            text-align: center;
            width: 200px;
        }
        .card h3 {
            margin: 10px 0;
            color: #007bff;
        }
    </style>
</head>
<body>
  
   <div class="navbar">
    <a href="owner_dashboard.php">🏠 Dashboard</a>
    <a href="manage_admins.php">🛠️ Manage Admins</a>
    <a href="view_users.php">👥 View Users</a>
    <a href="../admin/view_books.php">📚 View Books</a>
    <a href="../../authentication/logout.php">🚪 Logout</a>
</div>


    <h2>👑 Welcome, Owner <?php echo $_SESSION['name']; ?>!</h2>

<div class="cards">
    <div class="card" style="background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); color:white;">
        <h3><?php echo $total_books; ?></h3>
        <p>Total Books</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color:white;">
        <h3><?php echo $total_users; ?></h3>
        <p>Total Users</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%); color:white;">
        <h3><?php echo $total_admins; ?></h3>
        <p>Total Admins</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%); color:white;">
        <h3><?php echo $pending_requests; ?></h3>
        <p>Pending Requests</p>
    </div>
</div>

</body>
</html>
