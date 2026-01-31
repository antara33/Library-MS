<?php
session_start();
include("../../db/connect.php");


if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != "Admin" && $_SESSION['role'] != "Owner")) {
    header("Location: ../../authentication/login.php");
    exit();
}


if (isset($_GET['delete'])) {
    $book_id = $_GET['delete'];

 
    $img_sql = "SELECT image FROM Book WHERE book_id='$book_id'";
    $img_res = mysqli_query($conn, $img_sql);
    $img = mysqli_fetch_assoc($img_res);

    if (!empty($img['image']) && file_exists("../../images/" . $img['image'])) {
        unlink("../../images/" . $img['image']); 
    }

    mysqli_query($conn, "DELETE FROM Book WHERE book_id='$book_id'");
    header("Location: view_books.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Books - Admin/Owner</title>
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
        img {
            width: 60px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
        }
        a.btn {
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
        }
        .edit { background: #28a745; }
        .edit:hover { background: #218838; }
        .delete { background: #dc3545; }
        .delete:hover { background: #c82333; }
        .back-btn {
            display: block;
            width: 220px;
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
    <h2>📚 All Books</h2>

    <?php
    $sql = "SELECT * FROM Book";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Cover</th><th>Title</th><th>Author</th><th>Category</th><th>Status</th><th>Quantity</th><th>Actions</th></tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['book_id'] . "</td>";

            if (!empty($row['image'])) {
                echo "<td><img src='../../images/" . $row['image'] . "' alt='Book'></td>";
            } else {
                echo "<td><img src='../../images/default_book.png' alt='Default'></td>";
            }

            echo "<td>" . $row['title'] . "</td>";
            echo "<td>" . $row['author'] . "</td>";
            echo "<td>" . $row['category'] . "</td>";
            echo "<td>" . $row['status'] . "</td>";
            echo "<td>" . $row['quantity'] . "</td>";
            echo "<td>
                    <a href='edit_book.php?id=" . $row['book_id'] . "' class='btn edit'>✏ Edit</a> 
                    <a href='view_books.php?delete=" . $row['book_id'] . "' class='btn delete' onclick=\"return confirm('Are you sure you want to delete this book?');\">🗑 Delete</a>
                  </td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='text-align:center;'>⚠️ No books found in database.</p>";
    }
    ?>

    <?php if ($_SESSION['role'] == "Admin") { ?>
        <a href="admin_dashboard.php" class="back-btn">⬅ Back to Admin Dashboard</a>
    <?php } elseif ($_SESSION['role'] == "Owner") { ?>
        <a href="../owner/owner_dashboard.php" class="back-btn">⬅ Back to Owner Dashboard</a>
    <?php } ?>
</body>
</html>
