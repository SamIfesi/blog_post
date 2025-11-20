<?php

require "functions/autoload.php";
$db = new DB();
$all_posts = $db->readAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POSTs FROM DATABASE</title>
</head>

<body>
    <div class="container">
        <table>
            <thead>
                <tr>
                    <th>NO</th>
                    <th>Title</th>
                    <th>Body</th>
                    <th>Author</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $count = 1;
                foreach ($all_posts as $post):
                ?>
                    <tr>
                        <td><?php echo $count ?></td>
                        <td><?php echo $post->title ?></td>
                        <td><?php echo $post->body ?></td>
                        <td><?php echo $post->author ?></td>
                        <td><a href="edit.php?post=<?php echo $post->id; ?>">Edit</a></td>
                    </tr>
                <?php
                    $count++;
                endforeach;
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>