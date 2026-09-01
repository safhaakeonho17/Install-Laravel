<?php

namespace App\Http\Controllers;

use App\Models\Route;
use Illuminate\Http\Request;

class RouteController extends Controller
{
   
    public function index()
    {
        return view('viewd.index');
    }
    public function form()
    {
        return view('viewd.form');
    }
    public function data()
    {
        return view('viewd.data');
    }
    public function welcome()
    {
        return view('viewd.welcome');
    }
}