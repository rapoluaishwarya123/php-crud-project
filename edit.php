<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

// Check if ID is present
if(isset($_GET['id'])){
    $id = $_GET['id'];
} else {
    die("ID not found");
}

// Update logic
if(isset($_POST['update'])){
    $title = $_POST['title'];
    $content = $_POST['content'];

    // Validation
    if(empty($title) || empty($content)){
        echo "All fields are required!";
    } else {
        // Prepared Statement
        $stmt = $conn->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
        $stmt->bind_param("ssi", $title, $content, $id);
        $stmt->execute();

        header("Location: index.php");
        exit();
    }
}

// Fetch existing data
$stmt = $conn->prepare("SELECT * FROM posts WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<h2>Edit Post</h2>

<form method="POST">
    Title: <input type="text" name="title" value="<?php echo $row['title']; ?>"><br><br>
    Content: <textarea name="content"><?php echo $row['content']; ?></textarea><br><br>
    <button type="submit" name="update">Update</button>
</form>