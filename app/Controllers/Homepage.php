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
    //mens pages
    public function men(){
        return view('frontend/men/men');
    }
    public function mencaps(){
        return view('frontend/men/caps');
    }
    public function menhoodies(){
        return view('frontend/men/hoodies');
    }
    public function menjackets(){
        return view('frontend/men/jackets');
    }
    public function mentshirts(){
        return view('frontend/men/t-shirts');
    }
    public function mensneakers(){
        return view('frontend/men/sneakers');
    }
 //womens pages

    public function women(){
        return view('frontend/women/women');
    }

    public function womensneakers(){
        return view('frontend/women/sneakers');
    }

    public function womenjackets(){
        return view('frontend/women/jackets');
    }


    public function womentshirts(){
        return view('frontend/women/t-shirts');
    }


    public function womencaps(){
        return view('frontend/women/caps');
    }

    public function womenhandbags(){
        return view('frontend/women/handbags');
    }

    public function womendresses(){
        return view('frontend/women/dresses');
    }



    //kids pages

    public function kids(){
        return view('frontend/kids/kids');
    
    }
    public function kidssneakers(){
        return view('frontend/kids/sneakers');
    
    }
    public function kidscoats(){
        return view('frontend/kids/coats');
    
    }
    public function kidstshirts(){
        return view('frontend/kids/t-shirts');
    
    }
    public function kidshoodies(){
        return view('frontend/kids/hoodies');
    
    }
    public function kidscaps(){
        return view('frontend/kids/caps');
    
    }
    public function kidsToys(){
        return view('frontend/kids/Toys');
    
    }

    //offers page

    public function offers(){
        return view('frontend/offers/offers');
    }

}