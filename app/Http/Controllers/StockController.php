<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StockController extends Controller
{
    

    public function displayStock()
    {
        return view('admin.stock'); // Your stock page
    }
}
