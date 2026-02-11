<?php
namespace App\Controllers;

class PageController extends BaseController
{
    public function login()
    {
        return view('login');
    }

    public function feed()
    {
        return view('feed');
    }
}