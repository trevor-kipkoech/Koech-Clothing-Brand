<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"] {
            background: #333;
            color: #fff;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 4px;
        }
        input[type="submit"]:hover {
            background: #555;
        }
    </style>
</head>
<body>
<p><a href="/posts/create">Create a New Post</a></p>
<h2>Create a New Post</h2>
<form method="POST" action="/posts/store">
    <input type="text" name="title" placeholder="Post Title" required>
    <textarea name="body" rows="10" placeholder="Post Content" required></textarea>
    <input type="text" name="team" placeholder="Team" required>
    <input type="submit" value="Create Post">
</form>

</body>
</html>