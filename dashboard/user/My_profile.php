<?php
session_start();
include("../../db/connect.php");


if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ["User","Student","Teacher"])) {
    header("Location: ../../authentication/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];


$stmt = $conn->prepare("SELECT name, email, role FROM Users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "User not found!";
    exit();
}


$message = "";
if (isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if ($name == "" || $email == "") {
        $message = "Please fill all fields.";
    } else {
        $stmt = $conn->prepare("UPDATE Users SET name=?, email=? WHERE user_id=?");
        $stmt->bind_param("ssi", $name, $email, $user_id);
        if ($stmt->execute()) {
            $message = "Profile updated successfully!";
            $user['name'] = $name;
            $user['email'] = $email;
        } else {
            $message = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
             background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            padding: 20px;
        }
        .profile-box {
            background: white;
            width: 400px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.2);
            text-align: center;
        }
        h2 {
            color: #007bff;
            margin-bottom: 20px;
        }
        input[type="text"], input[type="email"] {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .btn {
            margin-top: 15px;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn:hover {
            background: #0056b3;
        }
        .message {
            margin-top: 10px;
            color: green;
        }
        .back-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 15px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
        .back-btn:hover {
            background: #5a6268;
        }
        .readonly {
            background: #e9ecef;
        }
    </style>
</head>
<body>
    <div class="profile-box">
        <h2>👤 My Profile</h2>

        <?php if($message != "") echo "<div class='message'>$message</div>"; ?>

        <form method="POST">
            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required><br>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required><br>
            <input type="text" value="<?php echo htmlspecialchars($user['role']); ?>" class="readonly" readonly><br>
            <button type="submit" name="update" class="btn">💾 Update Profile</button>
        </form>

        <a href="user_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
    </div>
</body>
</html>
