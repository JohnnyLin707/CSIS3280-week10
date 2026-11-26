<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index(){
        $viewData = [];
        $viewData['title'] = 'Home Page - CSIS 3280 Online Store';
        return view('home.index')->with('viewData',$viewData);
    }

    public function about(){
        $viewData = [];
        $viewData['title'] = 'About Us Page - CSIS 3280 Online Store';
        $viewData['subtitle'] = 'About Us';
        $viewData['description'] = 'This is the about page of our online store demo';
        $viewData['author'] = 'Bambang Sarif';
        return view('home.about')->with('viewData',$viewData);
    }
}
