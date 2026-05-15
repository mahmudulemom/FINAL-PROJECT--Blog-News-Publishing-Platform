 <?php

session_start();

include "config/database.php";

$id = $_GET['id'];


// COMMENT INSERT

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $comment = trim($_POST['comment']);

    if($comment != ""){

        $user_id = $_SESSION['user_id'];

        $article_id = $id;

        $sql_comment = "INSERT INTO comments(article_id, user_id, body)
                        VALUES(?,?,?)";

        $stmt_comment = mysqli_prepare($conn, $sql_comment);

        mysqli_stmt_bind_param(
            $stmt_comment,
            "iis",
            $article_id,
            $user_id,
            $comment
        );

        mysqli_stmt_execute($stmt_comment);
    }
}



// ARTICLE DETAILS

$sql = "SELECT * FROM articles WHERE id=?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$article = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Article Details</title>
</head>
<body>

<a href="index.php">Back</a>

<h1>
    <?php echo $article['title']; ?>
</h1>

<p>
    By <?php echo $article['author_name']; ?>
</p>

<hr>

<p>
    <?php echo $article['body']; ?>
</p>

<hr>

<h3>Add Comment</h3>

<form method="POST">

    <textarea name="comment" rows="5" cols="50"></textarea>

    <br><br>

    <button type="submit">Post Comment</button>

</form>
<hr>

<h3>Comments</h3>

<?php

$sql_comments = "
SELECT comments.*, users.name
FROM comments
JOIN users
ON comments.user_id = users.id
WHERE article_id = ?
ORDER BY comments.id DESC
";

$stmt_comments = mysqli_prepare($conn, $sql_comments);

mysqli_stmt_bind_param($stmt_comments, "i", $id);

mysqli_stmt_execute($stmt_comments);

$result_comments = mysqli_stmt_get_result($stmt_comments);

while($comment = mysqli_fetch_assoc($result_comments)){

?>

<div style="border:1px solid gray; padding:10px; margin-bottom:10px;">

    <strong>
        <?php echo $comment['name']; ?>
    </strong>

    <br><br>

    <?php echo $comment['body']; ?>

</div>

<?php
}
?>
</body>
</html>