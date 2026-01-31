<?php
session_start();
include("../../db/connect.php");


if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != "Student" && $_SESSION['role'] != "Teacher")) {
    header("Location: ../../authentication/login.php");
    exit();
}


$where = "1"; 
if (isset($_GET['search'])) {
    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);
    $filter = mysqli_real_escape_string($conn, $_GET['filter']);

    if (!empty($keyword)) {
        if ($filter == "title") {
            $where = "title LIKE '%$keyword%'";
        } elseif ($filter == "author") {
            $where = "author LIKE '%$keyword%'";
        } elseif ($filter == "category") {
            $where = "category LIKE '%$keyword%'";
        }
    }
}


$sql = "SELECT * FROM Book WHERE $where";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>📚 View All Books</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            padding: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .search-box {
            text-align: center;
            margin-bottom: 20px;
        }
        input, select, button {
            padding: 8px;
            margin: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            background: #007bff;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #007bff;
            color: white;
        }
        img {
            width: 60px;
            height: 80px;
            object-fit: cover;
        }
        .status-available { color: green; font-weight: bold; }
        .status-issued { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h2>📚 All Available Books</h2>

    
    <div class="search-box">
        <form method="GET">
            <input type="text" name="keyword" placeholder="Search..." value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
            <select name="filter">
                <option value="title" <?php if(isset($_GET['filter']) && $_GET['filter']=="title") echo "selected"; ?>>Title</option>
                <option value="author" <?php if(isset($_GET['filter']) && $_GET['filter']=="author") echo "selected"; ?>>Author</option>
                <option value="category" <?php if(isset($_GET['filter']) && $_GET['filter']=="category") echo "selected"; ?>>Category</option>
            </select>
            <button type="submit" name="search">Search</button>
        </form>
    </div>

   
    <table>
        <tr>
            <th>ID</th>
            <th>Cover</th>
            <th>Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Status</th>
        </tr>
        <?php if (mysqli_num_rows($result) > 0) { 
            while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['book_id']; ?></td>
                    <td>
                        <?php if (!empty($row['image'])) { ?>
                            <img src="../../images/<?php echo $row['image']; ?>" alt="Book Cover">
                        <?php } else { ?>
                            📘
                        <?php } ?>
                    </td>
                    <td><?php echo $row['title']; ?></td>
                    <td><?php echo $row['author']; ?></td>
                    <td><?php echo $row['category']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td class="status-<?php echo strtolower($row['status']); ?>">
                        <?php echo ucfirst($row['status']); ?>
                    </td>
                </tr>
        <?php } } else { ?>
            <tr>
                <td colspan="7">❌ No books found</td>
            </tr>
        <?php } ?>
    </table>

   
<div style="text-align:center; margin-top:20px;">
    <a href="user_dashboard.php" style="
        display:inline-block;
        padding:10px 20px;
        background:#5a6268;
        color:#fff;
        border-radius:6px;
        text-decoration:none;
        transition:0.3s;
    " onmouseover="this.style.background='#43494f';" onmouseout="this.style.background='#5a6268';">
        ⬅ Back to Dashboard
    </a>
</div>

</body>
</html>
