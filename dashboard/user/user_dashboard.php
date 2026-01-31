<?php
session_start();
include("../../db/connect.php");

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != "Student" && $_SESSION['role'] != "Teacher")) {
    header("Location: ../../authentication/login.php");
    exit();
}

include("../../includes/navbar.php");

$user_id = $_SESSION['user_id'];


$total_books = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM book"))['total'];
$issued_books = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM issue WHERE user_id='$user_id'"))['total'];
$returned_books = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM issue WHERE user_id='$user_id' AND return_date IS NOT NULL"))['total'];


$sql_accepted = "SELECT br.request_id, b.book_id, b.title, b.author, b.category, b.quantity, i.issue_date, i.return_date
                 FROM book_request br
                 JOIN book b ON br.book_id = b.book_id
                 LEFT JOIN issue i ON br.book_id = i.book_id AND br.user_id = i.user_id
                 WHERE br.user_id = '$user_id' AND br.status = 'accepted'";
$result_accepted = mysqli_query($conn, $sql_accepted);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="../../css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin:0;
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
        }
        h2 {margin:20px 0; text-align:center; color:#333;}

        .dashboard-container { display: flex; gap: 30px; max-width: 1200px; margin: 30px auto; }
        .sidebar { width: 250px; background:#fff; border:1px solid #ddd; border-radius:8px; padding:20px; box-shadow:0 2px 6px rgba(0,0,0,0.05);}
        .sidebar h3 { text-align:center; margin-bottom:15px; color:#6a1b9a; }
        .sidebar ul { list-style:none; padding:0; }
        .sidebar ul li { margin:10px 0; }
        .sidebar ul li a { display:block; padding:10px 15px; background:#fff; border:1px solid #ddd; border-radius:6px; text-decoration:none; color:#333; transition:0.3s; }
        .sidebar ul li a:hover { background:#6a1b9a; color:#fff; }

        .main-content { flex:1; }

       
        .cards { display:flex; gap:20px; flex-wrap:wrap; justify-content:center; margin-bottom:30px; }
        .card { flex:1; min-width:180px; border-radius:12px; padding:25px; text-align:center; box-shadow:0 8px 20px rgba(0,0,0,0.15); transition: transform 0.3s; color:white; }
        .card:hover { transform: translateY(-5px); }
        .card i { font-size:40px; margin-bottom:10px; display:block; }
        .card h3 { margin:5px 0; font-size:26px; font-weight:bold; }
        .card p { margin:0; font-size:16px; }

        .card.books { background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); }
        .card.issued { background: linear-gradient(135deg, #00c6ff 0%, #0072ff 100%); }
        .card.returned { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }

       
        .accepted-cards { display:flex; flex-wrap:wrap; gap:20px; justify-content:flex-start; }
        .accepted-card { background:#fff; border-radius:12px; padding:20px; box-shadow:0 4px 15px rgba(0,0,0,0.1); width:calc(33.33% - 20px); transition: transform 0.3s; }
        .accepted-card:hover { transform: translateY(-5px); }
        .accepted-card h4 { margin:0 0 10px; font-size:18px; color:#6a1b9a; }
        .accepted-card p { margin:5px 0; font-size:14px; color:#333; }
        .accepted-card a.return-btn { display:inline-block; margin-top:10px; padding:6px 12px; background:#5a6268; color:#fff; border-radius:4px; text-decoration:none; font-size:14px; }
        .accepted-card a.return-btn:hover { background:#43494f; }

        @media(max-width:900px) {
            .accepted-card { width:calc(50% - 20px); }
        }
        @media(max-width:600px) {
            .accepted-card { width:100%; }
        }
    </style>
</head>
<body>

<h2>👋 Welcome <?php echo $_SESSION['name']; ?> (<?php echo $_SESSION['role']; ?>)</h2>

<div class="dashboard-container">
    
    <div class="sidebar">
        <h3>📌 Menu</h3>
        <ul>
            <li><a href="my_profile.php">👤 My Profile</a></li>
            <li><a href="view_books.php">📚 View All Books</a></li>
            <li><a href="request_book.php">📩 Request Book</a></li>
            <li><a href="check_fines.php">💰 Check My Fines</a></li>
        </ul>
    </div>


    <div class="main-content">
        
        <div class="cards">
            <div class="card books">
                <i>📚</i>
                <h3><?php echo $total_books; ?></h3>
                <p>Books Listed</p>
            </div>
            <div class="card issued">
                <i>📖</i>
                <h3><?php echo $issued_books; ?></h3>
                <p>Issued Books</p>
            </div>
            <div class="card returned">
                <i>✅</i>
                <h3><?php echo $returned_books; ?></h3>
                <p>Returned Books</p>
            </div>
        </div>

        
        <h3>📖 Accepted Book Requests</h3>
        <div class="accepted-cards">
            <?php if(mysqli_num_rows($result_accepted) > 0) {
                while($row = mysqli_fetch_assoc($result_accepted)) { ?>
                    <div class="accepted-card">
                        <h4><?php echo $row['title']; ?></h4>
                        <p><strong>Author:</strong> <?php echo $row['author']; ?></p>
                        <p><strong>Category:</strong> <?php echo $row['category']; ?></p>
                        <p><strong>Quantity:</strong> <?php echo $row['quantity']; ?></p>
                        <p><strong>Issue Date:</strong> <?php echo $row['issue_date'] ?? 'Not issued yet'; ?></p>
                        <p><strong>Return Date:</strong> <?php echo $row['return_date'] ?? '-'; ?></p>
                        <?php if(empty($row['return_date'])) { ?>
                            <a href="return_book.php?book_id=<?php echo $row['book_id']; ?>" class="return-btn">Return</a>
                        <?php } else { echo '<p><em>Returned</em></p>'; } ?>
                    </div>
            <?php } } else { ?>
                <p>No accepted requests yet</p>
            <?php } ?>
        </div>
    </div>
</div>

</body>
</html> 