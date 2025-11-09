<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .post {
            border: 1px solid #ccc;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
        }
        .post h2 {
            margin: 0 0 10px;
        }
        .post p {
            margin: 5px 0;
        }
        a {
            text-decoration: none;
            color: #007BFF;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h1>All Posts</h1>
<p><a href="/posts/create">Create a New Post</a></p>

<?php foreach ($posts as $post): ?>
    <div class="post">
        <h2><?= esc($post['title']) ?></h2>
        <p><?= esc($post['body']) ?></p>
        <p><strong>Team: </strong><?= esc($post['team']) ?></p>
        <p><a href="/posts/edit/<?= $post['id'] ?>">Edit</a> | 
           <a href="/posts/delete/<?= $post['id'] ?>" onclick="return confirm('Are you sure you want to delete this post?');">Delete</a>
        </p>
    </div>
<?php endforeach; ?>

</body>
</html>