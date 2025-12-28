<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $collection->insertOne([
        'title' => $_POST['title'],
        'content' => $_POST['content'],
        'created_at' => date("Y-m-d H:i:s")
    ]);

    header("Location: index.php");
}
?>

<h2>Add Blog Post</h2>

<form method="POST">
    <input type="text" name="title" placeholder="Enter title" required><br><br>
    <textarea name="content" placeholder="Enter content" required></textarea><br><br>
    <button type="submit" name="submit">Add Post</button>
</form>
