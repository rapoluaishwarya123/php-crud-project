<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

$limit = 3;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$search = "";
$where = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
    $where = "WHERE title LIKE '%$search%' OR content LIKE '%$search%'";
}

$result = $conn->query("SELECT * FROM posts $where LIMIT $start, $limit");

$total_result = $conn->query("SELECT COUNT(*) as total FROM posts $where");
$total_row = $total_result->fetch_assoc();
$total_pages = ceil($total_row['total'] / $limit);
?>

<!DOCTYPE html>
<html>
<head>
<title>All Posts</title>

<style>
body {
    background-color: #0f172a;
    color: white;
    font-family: Arial;
    margin: 20px;
}

h2 {
    text-align: center;
    color: #38bdf8;
}

.post {
    background: #1e293b;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 15px;
    width: 60%;
    margin: auto;
    box-shadow: 0 0 10px rgba(0,0,0,0.5);
}

.search-box {
    text-align: center;
    margin-bottom: 20px;
}

input {
    padding: 8px;
    border-radius: 5px;
    border: none;
}

button {
    padding: 8px 12px;
    border-radius: 5px;
    border: none;
    background-color: #38bdf8;
    color: white;
}

a {
    text-decoration: none;
    padding: 5px 10px;
    border-radius: 5px;
    margin-right: 5px;
    color: white;
}

.edit-btn { background-color: #22c55e; }
.delete-btn { background-color: #ef4444; }

.pagination {
    text-align: center;
    margin-top: 20px;
}
</style>
</head>

<body>

<h2>All Posts</h2>

<!-- 🔍 SEARCH BAR -->
<div class="search-box">
    <form method="GET">
        <input type="text" name="search" placeholder="Search..." value="<?php echo $search; ?>">
        <button type="submit">Search</button>
    </form>
</div>

<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()) {
?>
    <div class="post">
        <h3><?php echo $row['title']; ?></h3>
        <p><?php echo $row['content']; ?></p>

        <a class="edit-btn" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
        <a class="delete-btn" href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
    </div>
<?php
    }
} else {
    echo "<p style='text-align:center;'>No posts found</p>";
}
?>

<!-- 📄 PAGINATION -->
<div class="pagination">
<?php for($i=1; $i<=$total_pages; $i++) { ?>
    <a href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>">
        <?php echo $i; ?>
    </a>
<?php } ?>
</div>

</body>
</html>