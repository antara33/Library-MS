<?php
session_start();
include("../../db/connect.php");


if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != "Admin" && $_SESSION['role'] != "Owner")) {
    header("Location: ../../authentication/login.php");
    exit();
}


$message = "";

if (!isset($_GET['id'])) {
    header("Location: view_books.php");
    exit();
}
$book_id = $_GET['id'];


$sql = "SELECT * FROM Book WHERE book_id='$book_id'";
$result = mysqli_query($conn, $sql);
$book = mysqli_fetch_assoc($result);

if (!$book) {
    die("❌ Book not found!");
}


if (isset($_POST['update_book'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $status = $_POST['status'];
    $quantity = $_POST['quantity'];
    $image_name = $book['image']; 

   
    if (!empty($_FILES['image']['name'])) {
      
        if (!empty($book['image']) && file_exists("../../images/".$book['image'])) {
            unlink("../../images/".$book['image']);
        }

       
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $target_path = "../../images/" . $image_name;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            $message = "<p style='color:red;'>❌ Image upload failed!</p>";
            $image_name = $book['image']; 
        }
    }

    
    $update_sql = "UPDATE Book 
                   SET title='$title', author='$author', category='$category', 
                       status='$status', quantity='$quantity', image='$image_name' 
                   WHERE book_id='$book_id'";

    if (mysqli_query($conn, $update_sql)) {
        $message = "<p style='color:green;'>✅ Book updated successfully!</p>";
        
        $result = mysqli_query($conn, "SELECT * FROM Book WHERE book_id='$book_id'");
        $book = mysqli_fetch_assoc($result);
    } else {
        $message = "<p style='color:red;'>❌ Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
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
        h2 { text-align: center; margin-bottom: 20px; }
        label { font-weight: bold; display: block; margin-top: 10px; }
        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        img {
            width: 80px;
            height: 100px;
            margin-top: 10px;
            display: block;
        }
        button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover { background: #218838; }
        .message { text-align: center; margin-top: 10px; }
        .back-btn {
            display: block; text-align: center; margin-top: 15px;
            color: #007bff; text-decoration: none;
        }
        .back-btn:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>✏ Edit Book</h2>
        <div class="message"><?php echo $message; ?></div>
        <form method="POST" enctype="multipart/form-data">
            <label>Title:</label>
            <input type="text" name="title" value="<?php echo $book['title']; ?>" required>

            <label>Author:</label>
            <input type="text" name="author" value="<?php echo $book['author']; ?>" required>

            <label>Category:</label>
            <input type="text" name="category" value="<?php echo $book['category']; ?>" required>

            <label>Status:</label>
            <select name="status">
                <option value="available" <?php if ($book['status']=="available") echo "selected"; ?>>Available</option>
                <option value="issued" <?php if ($book['status']=="issued") echo "selected"; ?>>Issued</option>
            </select>

            <label>Quantity:</label>
            <input type="number" name="quantity" value="<?php echo $book['quantity']; ?>" min="1" required>

            <label>Book Cover Image:</label>
            <?php if (!empty($book['image'])) { ?>
                <img src="../../images/<?php echo $book['image']; ?>" alt="Current Cover">
            <?php } ?>
            <input type="file" name="image" accept="image/*">

            <button type="submit" name="update_book">Update Book</button>
        </form>
        <a href="view_books.php" class="back-btn">⬅ Back to All Books</a>
    </div>
</body>
</html>
