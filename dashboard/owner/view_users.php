<?php

session_start();
include("../../db/connect.php");


if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "Owner") {
    header("Location: ../../authentication/login.php");
    exit();
}


if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];

    $check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT role FROM Users WHERE user_id='$delete_id'"));
    if ($check && $check['role'] != "Owner") {
        mysqli_query($conn, "DELETE FROM Users WHERE user_id='$delete_id'");
        header("Location: view_users.php");
        exit();
    }
}


$sql = "SELECT user_id, name, role, email FROM Users ORDER BY role, name";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Users</title>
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
            box-shadow: 0px 4px 6px rgba(0,0,0,0.2);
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
        .btn {
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-weight: bold;
        }
        .delete { background: #dc3545; }
        .delete:hover { background: #a71d2a; }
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
    <h2>👥 All Users</h2>

    <?php if (mysqli_num_rows($result) > 0) { ?>
        <table>
            <tr>
                <th>User ID</th>
                <th>Name</th>
                <th>Role</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['user_id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['role']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td>
                        <?php if ($row['role'] != "Owner") { ?>
                            <a href="view_users.php?delete=<?php echo $row['user_id']; ?>" 
                               class="btn delete" 
                               onclick="return confirm('Are you sure you want to delete this user?');">🗑 Delete</a>
                        <?php } else { ?>
                            👑 Owner
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <p style="text-align:center; color:red;">⚠️ No users found.</p>
    <?php } ?>

    <a href="owner_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</body>
</html>
