<?php
include 'db.php';
$posts = $collection->find();
?>

<h2>Simple Blog Application</h2>
<a href="add.php">Add New Post</a>
<hr>

<?php foreach ($posts as $post): ?>
    <h3><?php echo $post['title']; ?></h3>
    <p><?php echo $post['content']; ?></p>
    <small><?php echo $post['created_at']; ?></small><br>
    <a href="delete.php?id=<?php echo $post['_id']; ?>">Delete</a>
    <hr>
<?php endforeach; ?>
