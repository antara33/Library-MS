<?php

session_start();
include("../../db/connect.php");


if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "Admin") {
    header("Location: ../../authentication/login.php");
    exit();
}


$total_books = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Book"))['total'];
$available_books = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Book WHERE status='available'"))['total'];
$issued_books = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Book WHERE status='issued'"))['total'];
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Users WHERE role IN ('Student','Teacher')"))['total'];
$pending_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Book_Request WHERE status='pending'"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            flex-wrap: wrap;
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
        .chart-container {
            width: 600px;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
   
    <div class="navbar">
        <a href="admin_dashboard.php">🏠 Dashboard</a>
        <a href="view_books.php">📚 View Books</a>
        <a href="add_book.php">➕ Add Book</a>
        <a href="manage_requests.php">📩 Manage Requests</a>
        <a href="issued_books.php">📦 Issued Books</a>
        <a href="../../authentication/logout.php">🚪 Logout</a>
    </div>

    <h2>🛠️ Welcome, Admin <?php echo $_SESSION['name']; ?>!</h2>


<div class="cards">
    <div class="card" style="background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); color:white;">
        <h3><?php echo $total_books; ?></h3>
        <p>Total Books</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #00c6ff 0%, #0072ff 100%); color:white;">
        <h3><?php echo $available_books; ?></h3>
        <p>Available Books</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%); color:white;">
        <h3><?php echo $issued_books; ?></h3>
        <p>Issued Books</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color:white;">
        <h3><?php echo $total_users; ?></h3>
        <p>Total Users</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%); color:white;">
        <h3><?php echo $pending_requests; ?></h3>
        <p>Pending Requests</p>
    </div>
</div>


<div class="chart-container">
    <canvas id="summaryChart"></canvas>
</div>

<script>
    const ctx = document.getElementById('summaryChart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Total Books', 'Available Books', 'Issued Books', 'Total Users', 'Pending Requests'],
            datasets: [{
                label: 'Summary',
                data: [
                    <?php echo $total_books; ?>, 
                    <?php echo $available_books; ?>, 
                    <?php echo $issued_books; ?>, 
                    <?php echo $total_users; ?>, 
                    <?php echo $pending_requests; ?>
                ],
                backgroundColor: [
                    '#6a11cb',  // Total Books
                    '#00c6ff',  // Available Books
                    '#ff416c',  // Issued Books
                    '#43e97b',  // Total Users
                    '#f7971e'   // Pending Requests
                ],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'right'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.raw;
                        }
                    }
                }
            }
        }
    });
</script>


</body>
</html>
