<?php
session_start();
include("../../db/connect.php");


if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "Owner") {
    header("Location: ../../authentication/login.php");
    exit();
}

$message = "";


if (isset($_POST['add_admin'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);


    $check = mysqli_query($conn, "SELECT * FROM Users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = "<p class='error'>❌ Email already exists!</p>";
    } else {
        $sql = "INSERT INTO Users (name, role, email, password) 
                VALUES ('$name', 'Admin', '$email', '$hashed_password')";
        if (mysqli_query($conn, $sql)) {
            $message = "<p class='success'>✅ New Admin added successfully!</p>";
        } else {
            $message = "<p class='error'>❌ Error: " . mysqli_error($conn) . "</p>";
        }
    }
}


if (isset($_GET['remove'])) {
    $admin_id = $_GET['remove'];
    mysqli_query($conn, "DELETE FROM Users WHERE user_id='$admin_id' AND role='Admin'");
    header("Location: manage_admins.php");
    exit();
}


$admins = mysqli_query($conn, "SELECT user_id, name, email FROM Users WHERE role='Admin'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Admins</title>
    <style>
        body {
            font-family: Arial, sans-serif;
          background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            margin: 0; padding: 20px;
        }
        h2 { text-align: center; margin-bottom: 20px; color: #333; }
        .container {
            display: flex; justify-content: center; gap: 30px;
            max-width: 1100px; margin: auto;
        }
       
        .table-box {
            flex: 2; background: white; padding: 20px;
            border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        table {
            border-collapse: collapse; width: 100%;
        }
        th, td {
            padding: 12px; text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #007bff; color: white;
        }
        tr:hover { background: #f9f9f9; }
        .remove-btn {
            padding: 6px 12px; border-radius: 5px;
            text-decoration: none; color: white;
            background: #dc3545;
        }
        .remove-btn:hover { background: #c82333; }
        
        .form-box {
            flex: 1; background: white; padding: 20px;
            border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            height: fit-content;
        }
        label { display: block; margin-top: 10px; font-weight: bold; text-align: left; }
        input {
            width: 100%; padding: 8px; margin-top: 5px;
            border: 1px solid #ccc; border-radius: 6px;
        }
        button {
            margin-top: 15px; width: 100%;
            padding: 10px; background: #007bff;
            border: none; color: white; border-radius: 6px;
            cursor: pointer;
        }
        button:hover { background: #0056b3; }
        .success { text-align: center; color: green; margin-bottom: 10px; }
        .error { text-align: center; color: red; margin-bottom: 10px; }
        .back-btn {
            display: block; width: 220px; margin: 30px auto 0 auto;
            text-align: center; padding: 10px;
            background: #007bff; color: white;
            text-decoration: none; border-radius: 6px;
        }
        .back-btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h2>👨‍💼 Manage Admins</h2>

    
    <?php echo $message; ?>

    <div class="container">
        
        <div class="table-box">
            <h3>📋 All Admins</h3>
            <table>
                <tr>
                    <th>Admin ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($admins)) { ?>
                <tr>
                    <td><?php echo $row['user_id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td>
                        <a href="manage_admins.php?remove=<?php echo $row['user_id']; ?>" 
                           class="remove-btn" onclick="return confirm('Are you sure you want to remove this admin?');">❌ Remove</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>

      
        <div class="form-box">
            <h3>➕ Add New Admin</h3>
            <form method="POST">
                <label>Name:</label>
                <input type="text" name="name" required>

                <label>Email:</label>
                <input type="email" name="email" required>

                <label>Password:</label>
                <input type="password" name="password" required>
                <button type="submit" name="add_admin"> Add New Admin</button>
            </form>
        </div>
    </div>

    <a href="owner_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</body>
</html>
