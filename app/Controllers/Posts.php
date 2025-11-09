<?php
namespace App\Controllers;
use App\Models\PostsModel; // Ensure this matches the namespace and class name of your PostsModel

// Verify that the PostsModel class exists in the specified namespace

class Posts extends BaseController{

    public function homepage()
{
    $model = new PostsModel();
    $data['posts'] = $model->findAll(); // Fetch all posts

    // Debugging: Check if posts are retrieved
    log_message('info', 'Posts retrieved: ' . print_r($data['posts'], true));

    return view('posts/home', $data); // Load the home view from the 'posts' directory
}

    public function create()
{
    return view('posts/create');
}

public function store()
{
    // Get the request data
    $title = $this->request->getPost('title');
    $body = $this->request->getPost('body');
    $team = $this->request->getPost('team');

    // Load the model
    $model = new PostsModel(); // Use the imported PostsModel class

    // Save the post
    $model->save([
        'title' => $title,
        'body' => $body,
        'team' => $team,
        'created_at' => date('Y-m-d H:i:s'), // Automatically set the created_at timestamp
    ]);

    return redirect()->to('posts/home');
}

public function edit($id)
{
    $model = new PostsModel();
    $data['post'] = $model->find($id); // Fetch the post by ID
    return view('posts/edit', $data);
}

public function update($id)
{
    $model = new PostsModel();
    $model->update($id, [
        'title' => $this->request->getPost('title'),
        'body' => $this->request->getPost('body'),
        'team' => $this->request->getPost('team'),
    ]);

    return redirect()->to('posts/home');
}

public function delete($id)
{
    $model =  new PostsModel();
    $model->delete($id); // Delete the post by ID

    return redirect()->to('posts/home');
}
}
