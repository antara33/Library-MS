<?php

include("../db/connect.php");

$message = "";


if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $email = $_POST['email'];
    $password = $_POST['password'];

   
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

   
    if ($role == "Owner") {
        $check_owner = "SELECT * FROM Users WHERE role='Owner'";
        $result_owner = mysqli_query($conn, $check_owner);

        if (mysqli_num_rows($result_owner) > 0) {
            $message = "<p style='color:red;'>❌ Owner already exists! You cannot register another Owner.</p>";
        } else {
       
            $sql = "INSERT INTO Users (name, role, email, password) 
                    VALUES ('$name', '$role', '$email', '$hashed_password')";
            if (mysqli_query($conn, $sql)) {
                $message = "<p style='color:green;'>✅ Registration successful!</p>";
            } else {
                $message = "<p style='color:red;'>❌ Error: " . mysqli_error($conn) . "</p>";
            }
        }
    } else {
    
        $sql = "INSERT INTO Users (name, role, email, password) 
                VALUES ('$name', '$role', '$email', '$hashed_password')";
        if (mysqli_query($conn, $sql)) {
            $message = "<p style='color:green;'>✅ Registration successful!</p>";
        } else {
            $message = "<p style='color:red;'>❌ Error: " . mysqli_error($conn) . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: url('../images/library_bg.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .register-box {
            background: rgba(255, 255, 255, 0.9);
            padding: 25px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0px 4px 6px rgba(0,0,0,0.3);
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        label {
            float: left;
            font-weight: bold;
            margin-top: 10px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            width: 100%;
            margin-top: 15px;
            padding: 10px;
            background: #007bff;
            border: none;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .back-link {
            margin-top: 15px;
            display: block;
            color: #007bff;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .message {
            margin-bottom: 15px;
        }
        .login-links {
            margin-top: 15px;
        }
        .login-links a {
            display: block;
            margin: 5px 0;
            color: #007bff;
            text-decoration: none;
        }
        .login-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>User Registration</h2>
        
       
        <div class="message"><?php echo $message; ?></div>

        <?php if (strpos($message, "✅ Registration successful!") !== false) { ?>
            <div class="login-links">
                <p>👉 Login Now As:</p>
                <a href="login.php?role=User">👨‍🎓 Student / 👩‍🏫 Teacher Login</a>
                <a href="login.php?role=Admin">🛠️ Admin Login</a>
                <a href="login.php?role=Owner">👑 Owner Login</a>
            </div>
        <?php } ?>

        <form method="POST">
            <label>Name:</label>
            <input type="text" name="name" required>

            <label>Role:</label>
            <select name="role" required>
                <option value="Student">Student</option>
                <option value="Teacher">Teacher</option>
                <option value="Admin">Admin</option>
                <option value="Owner">Owner</option>
            </select>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <button type="submit" name="register">Register</button>
        </form>
        <a class="back-link" href="../index.php">⬅ Back to Home</a>
    </div>
</body>
</html>
