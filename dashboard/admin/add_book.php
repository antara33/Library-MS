<?php
session_start();
include("../../db/connect.php");


if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "Admin") {
    header("Location: ../../authentication/login.php");
    exit();
}

$message = "";


if (isset($_POST['add_book'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $status = $_POST['status'];
    $quantity = $_POST['quantity'];

 
    $image_name = "";
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . basename($_FILES['image']['name']); // unique file name
        $target_path = "../../images/" . $image_name;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            $message = "<p style='color:red;'>❌ Image upload failed!</p>";
            $image_name = "";
        }
    }

   
    $sql = "INSERT INTO Book (title, author, category, status, image, quantity)
            VALUES ('$title', '$author', '$category', '$status', '$image_name', '$quantity')";

    if (mysqli_query($conn, $sql)) {
        $message = "<p style='color:green;'>✅ Book added successfully!</p>";
    } else {
        $message = "<p style='color:red;'>❌ Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            width: 400px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            display: block;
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
            padding: 10px;
            margin-top: 15px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .message { text-align: center; margin-top: 10px; }
        .back-btn {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #007bff;
            text-decoration: none;
        }
        .back-btn:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>➕ Add New Book</h2>
        <div class="message"><?php echo $message; ?></div>
        <form method="POST" enctype="multipart/form-data">
            <label>Title:</label>
            <input type="text" name="title" required>

            <label>Author:</label>
            <input type="text" name="author" required>

            <label>Category:</label>
            <input type="text" name="category" required>

            <label>Status:</label>
            <select name="status">
                <option value="available">Available</option>
                <option value="issued">Issued</option>
            </select>

            <label>Quantity:</label>
            <input type="number" name="quantity" min="1" value="1" required>

            <label>Book Cover Image:</label>
            <input type="file" name="image" accept="image/*">

            <button type="submit" name="add_book">Add Book</button>
        </form>
        <a href="admin_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
    </div>
</body>
</html>
