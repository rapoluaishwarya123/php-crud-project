<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $content = $_POST['content'];

    if(empty($title) || empty($content)){
        echo "<p style='color:red; text-align:center;'>All fields are required!</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $content);

        if($stmt->execute()){
            echo "<p style='color:lightgreen; text-align:center;'>Post added successfully!</p>";
        } else {
            echo "<p style='color:red; text-align:center;'>Error: " . $stmt->error . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Post</title>

    <style>
    body {
        background-color: #0f172a;
        color: white;
        font-family: Arial, sans-serif;
        margin: 20px;
    }

    h2 {
        text-align: center;
        color: #38bdf8;
    }

    .form-container {
        background: #1e293b;
        padding: 20px;
        border-radius: 10px;
        width: 350px;
        margin: auto;
        box-shadow: 0 0 10px rgba(0,0,0,0.5);
    }

    input, textarea {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        margin-bottom: 15px;
        border-radius: 5px;
        border: none;
    }

    button {
        background-color: #38bdf8;
        color: white;
        padding: 8px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover {
        background-color: #0284c7;
    }
    </style>
</head>

<body>

<h2>Add Post</h2>

<div class="form-container">
    <form method="POST">
        Title:
        <input type="text" name="title">

        Content:
        <textarea name="content"></textarea>

        <button type="submit" name="submit">Add Post</button>
    </form>
</div>

</body>
</html>