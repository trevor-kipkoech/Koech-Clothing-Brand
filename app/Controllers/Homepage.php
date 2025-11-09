<?php
namespace App\Controllers;
use CodeIgniter\Controller;

class Homepage extends BaseController
{
    public function home(){
        return view('frontend/home');
    }
    public function shop(){
        return view('frontend/shop');
    }

    public function login(){
        return view('frontend/login');
    }

    public function signup(){
        return view('frontend/signup');
    }
    public function cart(){
        return view('frontend/cart');
    }
}