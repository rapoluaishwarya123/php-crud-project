<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

// Check if ID is passed
if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Prepared statement for security
    $stmt = $conn->prepare("DELETE FROM posts WHERE id=?");
    $stmt->bind_param("i", $id);

    if($stmt->execute()){
        header("Location: index.php");
        exit();
    } else {
        echo "Error deleting: " . $stmt->error;
    }
} else {
    echo "No ID received";
}
?>