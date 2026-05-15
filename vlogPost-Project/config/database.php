<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "blog_platform"
);

if(!$conn){
    die("Connection failed");
}
?>