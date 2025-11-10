<?php
require 'functions\autoload.php';

$db = new DB();
// $insert_msg = $db->insert("first time creating database", "this is the body of the first post", "samrose"); 
// echo $insert_msg;


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $error = [];
    $title = $_POST['title'];
    $body = $_POST['body'];
    $author = $_POST['author'];
    if (empty($title)) {
        $error[] = "Title is required";
    }
    if (empty($body)) {
        $error[] = "Body is required";
    }
    if (empty($author)) {
        $error[] = "Author is required";
    }
    if (count($error) > 0) {
        foreach ($error as $err) {
            echo "<p style='color:red;'>$err</p>";
        }
    }else {
        $db->insert($title, $body, $author);
        echo "<p style='color:green;'>Post was successfully created</p>";
    }
}
?>

<form action="" method="post">
    <input type="text" name="title" placeholder="Enter post title"> <br><br>
    <textarea name="body" placeholder="Enter post body"></textarea> <br><br>
    <input type="text" name="author" placeholder="Enter author name"> <br><br>
    <input type="submit" value="Submit">
</form>