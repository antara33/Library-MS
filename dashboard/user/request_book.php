<?php
session_start();
include("../../db/connect.php");

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != "Student" && $_SESSION['role'] != "Teacher")) {
    header("Location: ../../authentication/login.php");
    exit();
}

$message = "";
$user_id = $_SESSION['user_id'];
$date = date("Y-m-d");


if (isset($_GET['book_id'], $_GET['quantity'])) {
    $book_id = $_GET['book_id'];
    $quantity = intval($_GET['quantity']);


    $check_sql = "SELECT * FROM Book_Request 
                  WHERE user_id='$user_id' AND book_id='$book_id' AND status='pending'";
    $check_res = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_res) > 0) {
        $message = "<p style='color:red;'>⚠️ You already requested this book. Wait for admin approval.</p>";
    } else {
    
        $sql = "INSERT INTO Book_Request (user_id, book_id, quantity, status, request_date) 
                VALUES ('$user_id', '$book_id', '$quantity', 'pending', '$date')";
        if (mysqli_query($conn, $sql)) {
            $message = "<p style='color:green;'>✅ Book request sent successfully!</p>";
        } else {
            $message = "<p style='color:red;'>❌ Error: " . mysqli_error($conn) . "</p>";
        }
    }
}


$sql = "SELECT * FROM Book WHERE status='available'";
$result = mysqli_query($conn, $sql);


$issued_books = [];
$issued_sql = "SELECT book_id FROM issue WHERE user_id='$user_id' AND return_date IS NULL";
$res_issued = mysqli_query($conn, $issued_sql);
while ($row = mysqli_fetch_assoc($res_issued)) {
    $issued_books[$row['book_id']] = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Request Books</title>
    <style>
        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%); padding: 20px; }
        h2 { text-align: center; color:#333; margin-bottom:20px; }
        .message { text-align: center; margin: 15px 0; }

        table { border-collapse: collapse; width: 95%; margin: auto; background: white; box-shadow: 0 4px 8px rgba(0,0,0,0.2); border-radius: 8px; overflow: hidden; }
        th { background: #007bff; color: white; padding: 12px; }
        td { padding: 10px; text-align: center; border-bottom: 1px solid #ddd; }
        tr:hover { background: #f1f1f1; }
        img { width: 60px; height: 80px; object-fit: cover; border-radius: 4px; }
        input[type=number] { width: 60px; padding: 5px; border-radius: 4px; border:1px solid #ccc; text-align: center; }
        a.btn, button.btn { display: inline-block; padding: 6px 12px; border-radius: 5px; background: #28a745; color: white; text-decoration: none; border: none; cursor: pointer; }
        a.btn:hover, button.btn:hover { background: #218838; }
        .return-btn { background: #ffc107; color: #000; }
        .return-btn:hover { background: #e0a800; }
        .back-btn { display: block; width: 200px; margin: 20px auto; text-align: center; padding: 10px; background: #007bff; color: white; text-decoration: none; border-radius: 6px; }
        .back-btn:hover { background: #0056b3; }
        form { margin:0; }
    </style>
</head>
<body>

<h2>📚 Request a Book</h2>
<div class="message"><?php echo $message; ?></div>

<?php if (mysqli_num_rows($result) > 0) { ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Cover</th>
            <th>Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Action</th>
            <th>Return</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['book_id']; ?></td>
                <td>
                    <?php if (!empty($row['image'])) { ?>
                        <img src="../../images/<?php echo $row['image']; ?>" alt="Book">
                    <?php } else { ?>
                        <img src="../../images/default_book.png" alt="Default">
                    <?php } ?>
                </td>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['author']; ?></td>
                <td><?php echo $row['category']; ?></td>
                <td>
                    <form method="get">
                        <input type="hidden" name="book_id" value="<?php echo $row['book_id']; ?>">
                        <input type="number" name="quantity" value="1" min="1" max="<?php echo $row['quantity']; ?>">
                </td>
                <td>
                        <button type="submit" class="btn">📩 Request</button>
                    </form>
                </td>
                <td>
                    <?php if (isset($issued_books[$row['book_id']])) { ?>
                        <a href="return_book.php?book_id=<?php echo $row['book_id']; ?>" class="btn return-btn">Return</a>
                    <?php } else { echo '-'; } ?>
                </td>
            </tr>
        <?php } ?>
    </table>
<?php } else { ?>
    <p style="text-align:center; color:red;">⚠️ No available books found.</p>
<?php } ?>

<a href="user_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>

</body>
</html>
