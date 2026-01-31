<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library Management System</title>
    <style>
        body {
    margin: 0;
    padding: 0;
    height: 100vh;
    width: 100%;
    background: url('images/library_bg3.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: Arial, sans-serif;
    color: white;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.7);
}

        h1 {
            font-size: 3em;
            text-align: center;
        }
        p {
            font-size: 1.2em;
            text-align: center;
        }
    </style>
</head>
<body>
    <div>
        <h1> Welcome to the Wisdom Hall</h1>
        <p>Press any key to continue...</p>
    </div>

    <script>
      
        document.addEventListener("keydown", function () {
            window.location.href = "intro.php";
        });
    </script>
</body>
</html>
