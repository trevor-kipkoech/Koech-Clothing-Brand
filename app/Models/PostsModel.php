<?php

namespace App\Models;

use CodeIgniter\Model;

class PostsModel extends Model
{
    protected $table = 'posts'; // The name of your database table
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'body', 'team', 'created_at']; // Updated fields
}