 <?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include "config/database.php";

$sql = "SELECT * FROM articles WHERE status='published' ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Homepage</title>
</head>
<body>

<h2>Welcome <?php echo $_SESSION['name']; ?></h2>

<a href="logout.php">Logout</a>

<hr>

<h2>Latest Articles</h2>

<?php

while($article = mysqli_fetch_assoc($result)){

?>

<div style="border:1px solid black; padding:15px; margin-bottom:20px;">

    <h3>
        <?php echo $article['title']; ?>
    </h3>

    <p>
        <?php echo substr($article['body'],0,100); ?>
    </p>

    <small>
        Author: <?php echo $article['author_name']; ?>
    </small>

    <br><br>

    <a href="article.php?id=<?php echo $article['id']; ?>">
        Read More
    </a>

</div>

<?php
}
?>

</body>
</html>