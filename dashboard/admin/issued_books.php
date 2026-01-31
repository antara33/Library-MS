<?php

session_start();
include("../../db/connect.php");


if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "Admin") {
    header("Location: ../../authentication/login.php");
    exit();
}


if (isset($_GET['return'])) {
    $issue_id = $_GET['return'];

   
    $issue_sql = "SELECT * FROM Issue WHERE issue_id='$issue_id'";
    $issue_res = mysqli_query($conn, $issue_sql);
    $issue = mysqli_fetch_assoc($issue_res);

    if ($issue) {
        $book_id = $issue['book_id'];
        $return_date = $issue['return_date'];
        $today = date("Y-m-d");

        
        $fine = 0;
        if ($today > $return_date) {
            $days_late = (strtotime($today) - strtotime($return_date)) / (60 * 60 * 24);
            $fine = $days_late * 10;
        }

      
        mysqli_query($conn, "
            UPDATE Issue 
            SET fine_amount='$fine', actual_return='$today'
            WHERE issue_id='$issue_id'
        ");

       
        $q_res = mysqli_query($conn, "SELECT quantity FROM Book WHERE book_id='$book_id'");
        $q_data = mysqli_fetch_assoc($q_res);
        $new_qty = $q_data['quantity'] + 1;

        mysqli_query($conn, "UPDATE Book SET quantity='$new_qty', status='available' WHERE book_id='$book_id'");

        echo "<p style='color:blue; text-align:center;'>📘 Book returned successfully! Fine = ৳$fine</p>";
    }
}


$issued_books = mysqli_query($conn, "
    SELECT i.issue_id, u.name, b.title, i.issue_date, i.return_date, i.fine_amount
    FROM Issue i
    JOIN Users u ON i.user_id = u.user_id
    JOIN Book b ON i.book_id = b.book_id
    WHERE i.actual_return IS NULL
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Issued Books - Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
             background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            padding: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        table {
            border-collapse: collapse;
            width: 95%;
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
        a.return-btn {
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            background: #28a745;
        }
        a.return-btn:hover { background: #218838; }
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
    <h2>📦 Issued Books (Return Option)</h2>

    <?php if (mysqli_num_rows($issued_books) > 0) { ?>
        <table>
            <tr>
                <th>Issue ID</th>
                <th>User</th>
                <th>Book</th>
                <th>Issued Date</th>
                <th>Return Date</th>
                <th>Fine</th>
                <th>Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($issued_books)) { ?>
            <tr>
                <td><?php echo $row['issue_id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['issue_date']; ?></td>
                <td><?php echo $row['return_date']; ?></td>
                <td><?php echo $row['fine_amount']; ?> ৳</td>
                <td>
                    <a href="issued_books.php?return=<?php echo $row['issue_id']; ?>" class="return-btn">↩ Return</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <p style="text-align:center; color:red;">⚠️ No issued books found.</p>
    <?php } ?>

    <a href="admin_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</body>
</html>
