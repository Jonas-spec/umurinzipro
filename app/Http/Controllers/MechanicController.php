<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MechanicController extends Controller
{
    public function index()
    {
        return view('mechanic.index'); 
    }

     public function dashboard()
    {
        return view('mechanic.index'); // create this Blade file
    }
}
