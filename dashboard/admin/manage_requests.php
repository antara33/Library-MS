<?php

session_start();
include("../../db/connect.php");


if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "Admin") {
    header("Location: ../../authentication/login.php");
    exit();
}


if (isset($_GET['approve'])) {
    $req_id = $_GET['approve'];

    
    $sql = "SELECT * FROM Book_Request WHERE request_id='$req_id'";
    $res = mysqli_query($conn, $sql);
    $req = mysqli_fetch_assoc($res);

    if ($req) {
        $book_id = $req['book_id'];
        $user_id = $req['user_id'];
        $issue_date = date("Y-m-d");

       
        mysqli_query($conn, "INSERT INTO Issue (book_id, user_id, issue_date, return_date, fine_amount) 
                            VALUES ('$book_id', '$user_id', '$issue_date', NULL, 0)");

       
        $q_res = mysqli_query($conn, "SELECT quantity FROM Book WHERE book_id='$book_id'");
        $q_data = mysqli_fetch_assoc($q_res);
        $new_qty = $q_data['quantity'] - 1;

        if ($new_qty <= 0) {
            mysqli_query($conn, "UPDATE Book SET quantity=0, status='issued' WHERE book_id='$book_id'");
        } else {
            mysqli_query($conn, "UPDATE Book SET quantity='$new_qty' WHERE book_id='$book_id'");
        }

        
        mysqli_query($conn, "UPDATE Book_Request SET status='approved' WHERE request_id='$req_id'");
    }

    header("Location: manage_requests.php");
    exit();
}

if (isset($_GET['reject'])) {
    $req_id = $_GET['reject'];
    mysqli_query($conn, "UPDATE Book_Request SET status='rejected' WHERE request_id='$req_id'");
    header("Location: manage_requests.php");
    exit();
}


$sql = "SELECT r.request_id, u.name, u.role, b.title, r.request_date 
        FROM Book_Request r
        JOIN Users u ON r.user_id = u.user_id
        JOIN Book b ON r.book_id = b.book_id
        WHERE r.status='pending'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Requests - Admin</title>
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
            text-align: center;
        }
        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background: #f1f1f1;
        }
        .btn {
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-weight: bold;
        }
        .approve { background: #28a745; }
        .approve:hover { background: #218838; }
        .reject { background: #dc3545; }
        .reject:hover { background: #c82333; }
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
    <h2>📩 Pending Book Requests</h2>

    <?php if (mysqli_num_rows($result) > 0) { ?>
        <table>
            <tr>
                <th>Request ID</th>
                <th>User</th>
                <th>Role</th>
                <th>Book</th>
                <th>Request Date</th>
                <th>Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['request_id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['role']; ?></td>
                    <td><?php echo $row['title']; ?></td>
                    <td><?php echo $row['request_date']; ?></td>
                    <td>
                        <a href="manage_requests.php?approve=<?php echo $row['request_id']; ?>" class="btn approve">✅ Approve</a>
                        <a href="manage_requests.php?reject=<?php echo $row['request_id']; ?>" class="btn reject" onclick="return confirm('Are you sure you want to reject this request?');">❌ Reject</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <p style="text-align:center; color:red;">⚠️ No pending requests found.</p>
    <?php } ?>

    <a href="admin_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</body>
</html>
