<?php

namespace App\Http\Controllers;

use App\Models\Filde;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $fildes = Filde::get();
        return view('index',compact('fildes'));
    }
}
