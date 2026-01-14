<?php

namespace App\Http\Controllers;

use App\Models\ContentFilde;
use App\Models\Filde;
use Illuminate\Http\Request;

class FildeController extends Controller
{
    public function index()
    {
        $fildes = Filde::get();
        return view('fildes',compact('fildes'));
    }



  public function show($id)
{
    $filde = Filde::with('content')->findOrFail($id);

    return view('filde', compact('filde'));
}
}
