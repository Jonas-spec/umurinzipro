<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SalesController extends Controller
{
    // Display sales page
    public function index()
    {
        return view('admin.sales'); 
    }

    public function managerSales()
    {
        return view('manager.sales');
    }
}
