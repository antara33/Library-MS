<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library - Intro</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            width: 100%;
            background: url('images/library_bg2.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-shadow: 2px 2px 5px black;
        }

        .left {
            width: 50%;
            padding: 50px;
        }
        .left h2 {
            font-size: 2.2em;
            margin-bottom: 15px;
        }
        .left ul {
            font-size: 1.2em;
            line-height: 1.8;
        }

        .right {
            width: 30%;
            text-align: right;
            padding: 30px;
        }
        .right h3 {
            margin-bottom: 15px;
        }
        .right a {
            display: block;
            margin: 8px 0;
            padding: 10px;
            background: rgba(0,123,255,0.9);
            text-decoration: none;
            color: white;
            border-radius: 6px;
            font-weight: bold;
            text-align: center;
        }
        .right a:hover {
            background: rgba(0,86,179,0.9);
        }
    </style>
</head>
<body>
  
    <div class="left">
        <h2>⏰ Opening Time</h2>
        <p>Saturday - Thursday: 9:00 AM - 6:00 PM</p>
        <p>Friday: Closed</p>

        <h2>📌 What We Provide</h2>
        <ul>
            <li>Wide range of academic & non-academic books</li>
            <li>Digital library access</li>
            <li>Book issue & return system</li>
        </ul>
    </div>

    
    <div class="right">
        <h3> Continue as:</h3>
        <a href="authentication/login.php?role=Owner">👑 Owner Login</a>
        <a href="authentication/login.php?role=Admin">🛠️ Admin Login</a>
        <a href="authentication/login.php?role=User">👨‍🎓 User Login</a>
        <a href="authentication/register.php">➕ Register New User</a>
    </div>
</body>
</html>
