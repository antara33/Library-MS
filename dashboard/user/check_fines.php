<?php

session_start();
include("../../db/connect.php");


if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != "Student" && $_SESSION['role'] != "Teacher")) {
    header("Location: ../../authentication/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];


$sql = "SELECT i.issue_id, b.title, i.issue_date, i.return_date, i.fine_amount, i.actual_return
        FROM Issue i
        JOIN Book b ON i.book_id = b.book_id
        WHERE i.user_id='$user_id'
        ORDER BY i.issue_date DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Fines</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            border-collapse: collapse;
            width: 90%;
            margin: auto;
            background: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            border-radius: 8px;
            overflow: hidden;
        }
        th {
            background: #007bff;
            color: white;
            padding: 12px;
        }
        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background: #f1f1f1;
        }
        .pending { color: red; font-weight: bold; }
        .returned { color: green; font-weight: bold; }
        h3 {
            text-align: center;
            margin-top: 20px;
        }
        .back-btn {
            display: block;
            width: 200px;
            margin: 20px auto;
            text-align: center;
            padding: 10px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
        .back-btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h2>💰 My Fines & Issued Books</h2>

    <?php 
    if (mysqli_num_rows($result) > 0) {
        $total_fine = 0;
        echo "<table>";
        echo "<tr>
                <th>Issue ID</th>
                <th>Book</th>
                <th>Issue Date</th>
                <th>Return Date</th>
                <th>Status</th>
                <th>Fine</th>
              </tr>";
        while ($row = mysqli_fetch_assoc($result)) { 
            $total_fine += $row['fine_amount'];
            echo "<tr>";
            echo "<td>".$row['issue_id']."</td>";
            echo "<td>".$row['title']."</td>";
            echo "<td>".$row['issue_date']."</td>";
            echo "<td>".$row['return_date']."</td>";
            echo "<td>";
            if ($row['actual_return'] == NULL) {
                echo "<span class='pending'>⏳ Not Returned</span>";
            } else {
                echo "<span class='returned'>✅ Returned on ".$row['actual_return']."</span>";
            }
            echo "</td>";
            echo "<td>".$row['fine_amount']." ৳</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "<h3>👉 Total Fine = ".$total_fine." ৳</h3>";
    } else {
        echo "<p style='text-align:center; color:red;'>⚠️ No issued books found.</p>";
    }
    ?>

    <a href="user_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</body>
</html>
