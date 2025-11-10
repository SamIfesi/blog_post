<?php

require "functions/autoload.php";
$db = new DB();
$all_posts = $db->readAll();

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    echo $_GET['post'];
}
// $json_posts = json_encode($all_posts);

// foreach ($all_posts as $post) {
//     echo "<h2>" . htmlspecialchars($post->title) . "</h2><br>";
//     echo "<p>" . "<br>" . (htmlspecialchars($post->body)) . "</p><br>";
//     echo "<h4>By " . htmlspecialchars($post->author) . "</h4><br>";
// }