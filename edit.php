<?php
require "functions/autoload.php";
$db = new DB();

$all_posts = $db->readAll();

if ($_SERVER['REQUEST_METHOD'] == 'GET' && !isset($_GET['post'])) {
    // header("Location: post.php");
    exit("404 page not found");
    die();
}
$post_id = $_GET['post'];
$post = $db->show($post_id);

if (!$post) {
    // header("Location: post.php");
    exit("404 page not found");
    die();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post <?php echo $post->title; ?></title>
</head>

<body>
 <h1>hello world</h1>
</body>

</html>